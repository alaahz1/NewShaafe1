<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "doctor".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $title
 * @property string $medical_school
 * @property string $website
 * @property string $residency
 * @property string $fellowship
 * @property integer $speciality_id
 * @property string $degree
 * @property string $npi_number
 * @property integer $reason_for_visit
 * @property integer $update_questionnaire
 * @property string $payment_mode
 * @property string $mode_of_appointment
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
 * @property integer $is_insurance_accept
 * @property User $user
 * @property Speciality $specialty
 * @property DoctorClinics[] $doctorClinics
 * @property DoctorLicense[] $doctorLicenses
 */
class Doctor extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'doctor';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'speciality_id', 'reason_for_visit', 'update_questionnaire', 'is_insurance_accept'], 'integer'],
            [['payment_mode', 'status'], 'string'],
            [['created_at', 'updated_at','npi_number','signature'], 'safe'],
            [['title', 'website', 'degree'], 'string', 'max' => 50],
            [['medical_school', 'residency', 'fellowship'], 'string', 'max' => 100],
            [['npi_number'], 'string', 'max' => 10],
            [['mode_of_appointment'], 'string', 'max' => 150],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            [['speciality_id'], 'exist', 'skipOnError' => true, 'targetClass' => Speciality::className(), 'targetAttribute' => ['speciality_id' => 'id']],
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
            'title' => 'Title',
            'medical_school' => 'Medical School',
            'website' => 'Website',
            'residency' => 'Residency',
            'fellowship' => 'Fellowship',
            'speciality_id' => 'Speciality ID',
            'degree' => 'Degree',
            'npi_number' => 'Npi Number',
            'reason_for_visit' => 'Reason For Visit',
            'update_questionnaire' => 'Update Questionnaire',
            'payment_mode' => 'Payment Mode',
            'mode_of_appointment' => 'Mode Of Appointment',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'is_insurance_accept' => 'Is Insurance Accept',
            'easy_script_status' => "Easy Script Status",
            'easy_script_uname' => "Easy Script Username",
            'easy_script_pass' => "Easy Script Password",
            'signature' => "Signature",
        ];
    }
    
    /**
     * @inheritdoc
     */        
    public static function find() {
        return new \common\models\query\DoctorQuery(get_called_class());
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return \common\models\User::find()->where(['id' => $this->user_id])->one();
        //return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSpeciality()
    {
        return $this->hasOne(Speciality::className(), ['id' => 'speciality_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctorClinics()
    {
        return $this->hasMany(DoctorClinics::className(), ['doctor_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctorInviteEmails()
    {
        return $this->hasMany(DoctorInviteEmail::className(), ['doctor_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctorLicenses()
    {
        return $this->hasMany(DoctorLicense::className(), ['doctor_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctorQuestionnaires()
    {
        return $this->hasMany(DoctorQuestionnaire::className(), ['doctor_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctorReasonOfVisits()
    {
        return $this->hasMany(DoctorReasonOfVisit::className(), ['doctor_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctorSchedules()
    {
        return $this->hasMany(DoctorSchedule::className(), ['doctor_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctorSpecialities()
    {
        return $this->hasMany(DoctorSpeciality::className(), ['doctor_id' => 'id']);
    }
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctorLanguages()
    {
        return $this->hasMany(DoctorLanguage::className(), ['doctor_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctorWaitingRooms()
    {
        return $this->hasMany(DoctorWaitingRoom::className(), ['doctor_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatientAppointments()
    {
        return $this->hasMany(PatientAppointment::className(), ['doctor_id' => 'id']);
    }
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctorReiews()
    {
        return $this->hasMany(ReviewRating::className(), ['doctor_id' => 'id']);
    }
}
