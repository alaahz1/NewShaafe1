<?php
namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient_appointment_insurance".
 *
 * @property integer $id
 * @property integer $patient_appointment_id
 * @property string $company_name
 * @property string $subscriber_id
 * @property string $subscriber_relationship
 * @property string $social_security_number
 * @property string $created_at
 *
 * @property PatientAppointment $patientAppointment
 */
class PatientAppointmentInsurance extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'patient_appointment_insurance';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['patient_appointment_id'], 'integer'],
            [['created_at'], 'safe'],
            [['company_name'], 'string', 'max' => 100],
            [['subscriber_id', 'subscriber_relationship'], 'string', 'max' => 50],
            [['social_security_number'], 'string', 'max' => 9],
            [['patient_appointment_id'], 'exist', 'skipOnError' => true, 'targetClass' => PatientAppointment::className(), 'targetAttribute' => ['patient_appointment_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'patient_appointment_id' => 'Patient Appointment ID',
            'company_name' => 'Company Name',
            'subscriber_id' => 'Subscriber ID',
            'subscriber_relationship' => 'Subscriber Relationship',
            'social_security_number' => 'Social Security Number',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatientAppointment()
    {
        return $this->hasOne(PatientAppointment::className(), ['id' => 'patient_appointment_id']);
    }
}
