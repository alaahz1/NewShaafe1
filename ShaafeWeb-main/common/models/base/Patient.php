<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient".
 *
 * @property integer $id
 * @property integer $user_id
 * @property integer $clinic_id
 * @property string $send_message_on
 * @property string $created_at
 * @property string $updated_at
 */
class Patient extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'patient';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'clinic_id'], 'integer'],
            [['send_message_on'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            [['clinic_id'], 'exist', 'skipOnError' => true, 'targetClass' => Clinic::className(), 'targetAttribute' => ['clinic_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'clinic_id' => 'Clinic ID',
            'send_message_on' => 'Send Message On',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'easy_script_id' => 'Easy Script Id',
        ];
    }
    /**
     * @return \yii\db\ActiveQuery
     */
    public static function find() {
        return new \common\models\query\PatientQuery(get_called_class());
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClinic()
    {
        return $this->hasOne(Clinic::className(), ['id' => 'clinic_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser() {
        return \common\models\User::find()->where(['id' => $this->user_id])->one();
        //return $this->hasOne(User::className(), ['id' => 'user_id']);                  
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser0() {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatientAppointments()
    {
        return $this->hasMany(PatientAppointment::className(), ['patient_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatientFiles()
    {
        return $this->hasMany(PatientFiles::className(), ['patient_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatientDependent()
    {
        return $this->hasMany(PatientDependent::className(), ['patient_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatientInsurances()
    {
        return $this->hasMany(PatientInsurance::className(), ['patient_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatientQuestionnaires()
    {
        return $this->hasMany(PatientQuestionnaire::className(), ['patient_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatientSurveyFeedbacks()
    {
        return $this->hasMany(PatientSurveyFeedback::className(), ['patient_id' => 'id']);
    }

}
