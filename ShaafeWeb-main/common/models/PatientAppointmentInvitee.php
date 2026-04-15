<?php

namespace common\models;

use Yii;
use api\components\Utility;

/**
 * This is the model class for table "patient_appointment_invitee".
 *
 * @property integer $id
 * @property integer $appointment_id
 * @property integer $invitee_id
 * @property string $created_at
 *
 * @property PatientAppointment $appointment
 * @property User $invitee
 */
class PatientAppointmentInvitee extends \yii\db\ActiveRecord {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'patient_appointment_invitee';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['appointment_id', 'invitee_id'], 'integer'],
            [['created_at','invitee_number'], 'safe'],
            [['appointment_id'], 'exist', 'skipOnError' => true, 'targetClass' => PatientAppointment::className(), 'targetAttribute' => ['appointment_id' => 'id']],
            [['invitee_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['invitee_id' => 'id']],
        ];
    }

    public function behaviors() {
        return [
            [
                'class' => \api\components\LoggableBehavior::className(),
                'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
                'ignorePrimaryKey' => true, // default false
                'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
                'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
            ]
        ];
    }



    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'appointment_id' => 'Appointment ID',
            'invitee_id' => 'Invitee ID',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAppointment() {
        return $this->hasOne(PatientAppointment::className(), ['id' => 'appointment_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getInvitee() {
        //return $this->hasOne(User::className(), ['id' => 'invitee_id']);
        return \common\models\User::find()->where(['id' => $this->invitee_id])->one();
    }

    /**
     * @inheritdoc
     * @return \common\models\query\PatientAppointmentInviteeQuery the active query used by this AR class.
     */
    public static function find() {
        return new \common\models\query\PatientAppointmentInviteeQuery(get_called_class());
    }

    public static function saveEmailInvitee($post) {
        
        // to check up to two invitee can be invited for one appointment
        $invitee_number=1;
        if(isset($post['appointment_id']) && !empty($post['appointment_id'])){
            
            $inviteeCount = PatientAppointmentInvitee::find()->where(['appointment_id' => $post['appointment_id']])->all();
            if (count($inviteeCount) == 2) {
                return Utility::apiError(201, 'can_invite_upto_2');
            }
            
            if(count($inviteeCount) == 1){
                $invitee_number=2;
            }            
            
        }
        
        // to check if invitee has already been invited or not 
        if (isset($post['invitee_id']) && !empty($post['invitee_id'])) {
            $findInvitee = PatientAppointmentInvitee::find()
                            ->where(['appointment_id' => $post['appointment_id']])
                            ->andFilterWhere(['AND', ['in', 'invitee_id', $post['invitee_id']]])->all();

            if (!empty($findInvitee)) {
                return Utility::apiError(201, 'invitee_already_invited');
            }
        }
        if (count($post['invitee_id']) == 2) {
            $i=1;
            foreach ($post['invitee_id'] as $invitee) {
                $model = new PatientAppointmentInvitee;
                $model->appointment_id = $post['appointment_id'];
                $model->invitee_id = $invitee;
                $model->invitee_number = $i;
                // $model->load($post, '');
                $model->save();
                $i++;
                self::sendEmailToInvitee($model, $post['meetingCode']);
            }
            return true;
        } else {
            
            if (isset($post['email']) && !empty($post['email'])) {                
                if(\yii::$app->user->identity->user_role=='doctor'){
                    if(\yii::$app->user->identity->email == $post['email']){
                       return Utility::apiError(201, 'try_diffrent_email');
                    }
                }
                $userData = User::find()->where('email =:email and user_role =:user_role', ['email' => $post['email'], 'user_role' => 'guest'])->one();
                if(isset($userData->id)){
                    $post['invitee_id'] = array($userData->id);
                }else{                
                    $user = User::createDoctorInviteEmail($post,1);
                    if (!empty($user)) {
                        $model = new PatientAppointmentInvitee;
                        $model->appointment_id = $post['appointment_id'];
                        $model->invitee_id = $user->id;
                        $model->invitee_number = $invitee_number;
                        $model->save();
                        self::sendEmailToInvitee($model, $post['meetingCode']);
                    }
                }
            }
            if (!empty($post['invitee_id']) && count($post['invitee_id']) == 1) {
                foreach ($post['invitee_id'] as $invitee) {
                    $model = new PatientAppointmentInvitee;
                    $model->appointment_id = $post['appointment_id'];
                    $model->invitee_id = $invitee;
                    $model->invitee_number = $invitee_number;
                    $model->save();
                }
                self::sendEmailToInvitee($model, $post['meetingCode']);
            }
            return true;
        }
    }

    public static function sendEmailToInvitee($model, $meetingCode) {
//            $model->created_at ;
//            $d=mktime($model->created_at);
//            echo "Created date is " . date("m-d-Y", $model->created_at);
//            echo "The time is " . date("h:i:sa",$model->created_at);
//            $date = date("m-d-Y", $d);

        $invite_url = \Yii::$app->urlManager->createAbsoluteUrl('invite/' . $meetingCode . '?email=' . $model->invitee->email);
        // localhost/careclix/invite/589c67f6403a0?email=sudhirp@neuronsolutions.com
        // $invite_url = Utility::websiteLink();
        $template = \common\models\EmailTemplate::find()->byTitle('invite_email')->one();
        $logo = Utility::clinicTemplateLogo();
        $title='';
        if(isset($model->appointment->doctor->title)) {
            $title = ucfirst($model->appointment->doctor->title);
        }
        $data = ['{%logo%}' => $logo,
            '{%invitee%}' => ucfirst($model->invitee->username),  
            '{%invite_link%}' => $invite_url,
            '{%title%}' => $title,
            '{%doctor_last_name%}' => ucfirst($model->appointment->doctor->user->last_name),
            '{%clinic_name%}' => $model->appointment->patient->clinic->clinic_name,
            '{%doctor_first_name%}' => ucfirst($model->appointment->doctor->user->first_name)];
        //'{%date%}'=>$date];
        $content = Utility::changeValues($data, $template->content);
        $to = $model->invitee->email;
        $sender_email = $model->appointment->doctor->user->email;
        Utility::sendEmail($to, $sender_email, '', "Email Invite", $content);
    }
}
