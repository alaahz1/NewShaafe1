<?php

namespace common\models;

use Yii;
//use lisi4ok\auditlog\behaviors\LoggableBehavior;
use api\components\Utility;
use yii\data\SqlDataProvider;
use yii\helpers\ArrayHelper;

class CartDoctors extends base\CartDoctors {

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['cart_id', 'doctor_id'], 'required'],
            [['cart_id', 'doctor_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['cart_id'], 'exist', 'skipOnError' => true, 'targetClass' => Cart::className(), 'targetAttribute' => ['cart_id' => 'id']],
            [['doctor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Doctor::className(), 'targetAttribute' => ['doctor_id' => 'id']],
        ];
    }

    public function behaviors() {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                # insert utc time in created_at and updated_at 
                'value' => Utility::getCurrentTimeZone('UTC'),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => 'updated_at',
                ],
            ],
            [
                'class' => \api\components\LoggableBehavior::className(),
                'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
                'ignorePrimaryKey' => true, // default false
                'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
                'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
            ]
        ];
    }

    public function fields() {
        $fields1 = parent::fields();
        $fields = [
            'doctor' => function ($model) {
                return $model->doctor;
            },
        ];
        return ArrayHelper::merge($fields1, $fields);
    }

    /**
     * @descH fun() for add a doctor in cart 
     * @param type $params {clinic_id ,doctor_id, cart_id}
     * @return boolean
     */
    public static function addDoctorInCart($params) {
        if (isset($params['alldoctor']) && !empty($params['alldoctor'])) {
            /**
             * if alldoctor is set than add all doctors of clinic in cart
             */
            return self::addAllDocotorInCart($params);
        }

        if (!empty($params['cart_id']) && !empty($params['clinic_id']) && !empty($params['doctor_id'])) {
            $alreadyAdded = self::find()->byCart($params['cart_id'])->byDoctor($params['doctor_id'])->byClinic($params['clinic_id'])->one();
            if ($alreadyAdded && $params['is_checked'] == false) {
                return $alreadyAdded->delete();
            } else {
                if($alreadyAdded){
                    return false;
                } 
                $model = new CartDoctors();
                $model->cart_id = $params['cart_id'];
                $model->clinic_id = $params['clinic_id'];
                $model->doctor_id = $params['doctor_id'];
                if ($model->save(false)) {
                    return true;
                }
                return false;
            }
        }
        return Utility::apiError(201, 'invalid_params');
    }

    /**
     * @descH funtion will use to add all doctor of a clinic in a cart
     * @param type $params {clinic_id, cart_id}
     * @return boolean
     */
//    public static function addAllDocotorInCart($params) {
//        if (!empty($params['cart_id']) && !empty($params['clinic_id'])) {
//            $clinicId = $params['clinic_id'];
//            $sql = "SELECT dc.doctor_id as id
//                    FROM doctor_clinics AS dc
//                     JOIN doctor AS d ON dc.doctor_id = d.id
//                    JOIN `doctor_license` AS dl ON d.id = dl.doctor_id
//                    WHERE dc.clinic_id = $clinicId AND dl.expiration_date >='".date('Y-m-d')."'
//                ";
//            $doctors = \Yii::$app->db->createCommand($sql)->queryAll();
//            if (!empty($doctors)) {
//                foreach ($doctors as $value) {
//                    $alreadyAdded = self::find()->byCart($params['cart_id'])->byDoctor($value['id'])->byClinic($params['clinic_id'])->one();
//                    if(!empty($alreadyAdded) && $params['is_all_doctor_select']==false){
//                       $alreadyAdded->delete(); 
//                    }
//                    if (empty($alreadyAdded)) {
//                        $model = new CartDoctors();
//                        $model->cart_id = $params['cart_id'];
//                        $model->clinic_id = $params['clinic_id'];
//                        $model->doctor_id = $value['id'];
//                        $model->save(false);
//                    }
//                }
//                return true;
//            }
//        }
//        return Utility::apiError(201, 'invalid_params');
//    }
    public static function addAllDocotorInCart($params) {
        if (!empty($params['cart_id']) && !empty($params['clinic_id']) && !empty($params['all_selected_doctor'])) {
            $doctors = $params['all_selected_doctor'];
            if (!empty($doctors)) {
                foreach ($doctors as $value) {
                    $alreadyAdded = self::find()->byCart($params['cart_id'])->byDoctor($value)->byClinic($params['clinic_id'])->one();

                    if (!empty($alreadyAdded)) {

                        if ($params['is_all_doctor_select'] == false) {
                            $alreadyAdded->delete();
                        }
                    } else {
                        if (empty($alreadyAdded)) {
                            $model = new CartDoctors();
                            $model->cart_id = $params['cart_id'];
                            $model->clinic_id = $params['clinic_id'];
                            $model->doctor_id = $value;
                            $model->save(false);
                        }
                    }
                }
                return true;
            }
        }
        return Utility::apiError(201, 'invalid_params');
    }

    public static function getCartDoctors($params) {
        $clinicId = '';
        if (\yii::$app->user->identity->user_role === 'patient') {
            $patient = Patient::find()->byUserId(\yii::$app->user->id)->one();
            $clinicId = $patient->clinic_id;
        } else {
            $clinicId = $params['clinic_id'];
        }
        $sql = "SELECT DISTINCT dc.doctor_id ,d.is_online,d.title,dc.cart_id,dc.clinic_id,CONCAT(u.first_name,' ',u.last_name) as name,u.username,u.profile_picture,d.degree           
                    FROM cart_doctors AS dc
                    JOIN doctor AS d ON dc.doctor_id = d.id
                    JOIN `user` AS u ON d.user_id = u.id                    
                    WHERE dc.clinic_id ='" . $clinicId . "' AND dc.cart_id ='" . $params['cart_id'] . "' ORDER BY d.is_online=1 DESC
                ";
        $totalCount = Yii::$app->db
                ->createCommand("SELECT COUNT(dc.doctor_id)
                    FROM cart_doctors AS dc
                    JOIN doctor AS d ON dc.doctor_id = d.id
                    JOIN `user` AS u ON d.user_id = u.id                    
                    WHERE dc.clinic_id ='" . $clinicId . "' AND dc.cart_id ='" . $params['cart_id'] . "'")
                ->queryScalar();
        $dataProvider = new SqlDataProvider([
            'sql' => $sql,
            'totalCount' => (int) $totalCount,
            'sort' => false,
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);
        if (!empty($dataProvider)) {
            $mainArray = [];
            foreach ($dataProvider->getModels() as $value) {
                $data = [];
                $data['cart_id'] = $value['cart_id'];
                $data['clinic_id'] = $value['clinic_id'];
                $data['degree'] = $value['degree'];
                $data['doctor_id'] = $value['doctor_id'];
                $data['name'] = $value['name'];
                $data['title'] = $value['title'];
                $data['username'] = $value['username'];
                $data['is_online'] = $value['is_online'];
                $data['profile_picture'] = \api\components\Utility::checkProfileImageExist($value['profile_picture']);
                ;
                $data['speciality'] = DoctorSpeciality::getDoctorSpecialityName($value['doctor_id']);
                $mainArray[] = $data;
            }
            $dataProvider->setModels($mainArray);
        }
        return $dataProvider;
    }
    /**
     * @descH fun() will check is any one doctor is online in this cart
     * fun() also check if aptient have already pending request or cart then it will return an erro
     * @param type $post patient id it is optional
     * $param cart_id required
     * @return boolean
     */
   public static function checkIsAnyDoctorOnline($post) {
        $clinicId = '';
        $patientId = '';
        $cartId = '';
        if (isset($post['cart_id']) && !empty($post['cart_id'])) {
            $cartId = $post['cart_id'];
        }
        if (\yii::$app->user->identity->user_role === 'patient') {
            $patientDetail = Patient::find()->byUserId(\yii::$app->user->id)->one();
            $patientId = $patientDetail->id;
            $clinicId = $patientDetail->clinic_id;
        } else if (\yii::$app->user->identity->user_role === 'nurse') {
            $nurseDetail = NurseClinics::find()->byNurse(\yii::$app->user->id)->one();
            $clinicId = $nurseDetail->clinic_id;
            if (isset($post['patient_id']) && !empty($post['patient_id'])) {
                $patientId = $post['patient_id'];
            }
        }
        if (!empty($patientId)) {
            $currentDateTime = Utility::getCurrentTimeZone('UTC');
            $isPendingApp = PatientAppointment::find()
                    ->byPatientId($patientId)
                    ->byStatus('pending')
                    ->byBookingType('cart')
                    ->byCartId($cartId)
                    ->andWhere('utc_end_time > :date and utc_end_time != :utc_end_time', ['date' => $currentDateTime,'utc_end_time'=>'0000-00-00 00:00:00'])
                    ->one();
            if (!empty($isPendingApp)) {
                return Utility::apiError('201', "already_pending_appointment");
            }
        }
        if (!empty($cartId)) {
            $query = self::find()->byCart($cartId)->byClinic($clinicId)->byDoctorOnline()->all();
            if (!empty($query)) {
                return true;
            }
            return Utility::apiError('201', "no_doctor_online"); 
        }
        return Utility::apiError('201', "no_doctor_online");
    }
    
    public static function CheckDoctorInCart($post,$userId){
        $doctor = Doctor::find()->byUserId($userId)->one();
        if(!empty($doctor)){
            if(isset($post['cart_id']) && !empty($post['cart_id'])){
                $isDoctorCart = self::find()->byCart($post['cart_id'])->byDoctor($doctor->id)->one();
                if(!empty($isDoctorCart)){
                    return true;
                }
                return false;
            }
            return false;
        }
        return false;
    }

}
