<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient_appointment_payment".
 *
 * @property integer $id
 * @property integer $patient_appointment_id
 * @property string $transaction_id
 * @property double $amount
 * @property string $status
 * @property string $created_at
 *
 * @property PatientAppointment $patientAppointment
 */
class PatientAppointmentPayment extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'patient_appointment_payment';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['patient_appointment_id'], 'integer'],
            [['amount'], 'number'],
            [['created_at'], 'safe'],
            [['transaction_id'], 'string', 'max' => 50],
            [['status'], 'string', 'max' => 120],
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
            'transaction_id' => 'Transaction ID',
            'amount' => 'Amount',
            'status' => 'Status',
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
