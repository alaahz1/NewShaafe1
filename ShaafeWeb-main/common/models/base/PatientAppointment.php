<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient_appointment".
 *
 * @property integer $id
 * @property integer $doctor_schedule_id
 * @property integer $patient_id
 * @property integer $doctor_id
 * @property string $code
 * @property string $date
 * @property string $mode
 * @property string $start_time
 * @property string $end_time
 * @property string $timezone
 * @property string $utc_start_time
 * @property string $utc_end_time
 * @property string $reason_of_visit
 * @property string $created_at
 * @property integer $created_by
 * @property string $created_by_type
 * @property string $status
 *
 * @property Message[] $messages
 * @property DoctorSchedule $doctorSchedule
 * @property Patient $patient
 * @property Doctor $doctor
 * @property PatientAppointmentInsurance[] $patientAppointmentInsurances
 * @property PatientAppointmentPayment[] $patientAppointmentPayments
 */
class PatientAppointment extends \yii\db\ActiveRecord {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'patient_appointment';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['patient_id', 'doctor_id', 'created_by'], 'integer'],
            [['date', 'start_time', 'end_time', 'utc_start_time', 'utc_end_time', 'created_at', 'entered_by','is_prescription'], 'safe'],
            [['timezone', 'utc_start_time', 'utc_end_time', 'created_by', 'created_by_type'], 'required'],
            [['reason_of_visit', 'status'], 'string'],
            [['code'], 'string', 'max' => 100],
            [['mode'], 'string', 'max' => 50],
            [['timezone', 'created_by_type'], 'string', 'max' => 250],
//            [['doctor_schedule_id'], 'exist', 'skipOnError' => true, 'targetClass' => DoctorSchedule::className(), 'targetAttribute' => ['doctor_schedule_id' => 'id']],
            [['patient_id'], 'exist', 'skipOnError' => true, 'targetClass' => Patient::className(), 'targetAttribute' => ['patient_id' => 'id']],
            [['doctor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Doctor::className(), 'targetAttribute' => ['doctor_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
//            'doctor_schedule_id' => 'Doctor Schedule ID',
            'patient_id' => 'Patient ID',
            'doctor_id' => 'Doctor ID',
            'code' => 'Code',
            'date' => 'Date',
            'mode' => 'Mode',
            'start_time' => 'Start Time',
            'end_time' => 'End Time',
            'timezone' => 'Timezone',
            'utc_start_time' => 'Utc Start Time',
            'utc_end_time' => 'Utc End Time',
            'reason_of_visit' => 'Reason Of Visit',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'created_by_type' => 'Created By Type',
            'entered_by' => 'Entered By',
            'status' => 'Status',
            'is_prescription' => 'Is Prescription'
        ];
    }

    /**
     * @inheritdoc
     */
    public static function find() {
        return new \common\models\query\PatientAppointmentQuery(get_called_class());
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMessages() {
        return $this->hasMany(Message::className(), ['appointment_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
//    public function getDoctorSchedule()
//    {
//        return $this->hasOne(DoctorSchedule::className(), ['id' => 'doctor_schedule_id']);
//    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatient() {
        return $this->hasOne(Patient::className(), ['id' => 'patient_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClinic() {
        return $this->hasOne(Clinic::className(), ['id' => 'clinic_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctor() {
        return $this->hasOne(Doctor::className(), ['id' => 'doctor_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatientAppointmentInsurances() {
        return $this->hasMany(PatientAppointmentInsurance::className(), ['patient_appointment_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatientAppointmentPayments() {
        return $this->hasMany(PatientAppointmentPayment::className(), ['patient_appointment_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatientAppointmentMedicine() {
        return $this->hasMany(PatientAppointmentMedicine::className(), ['appointment_id' => 'id']);
    }

    public function getPatientAppointmentRadiology() {
        return $this->hasMany(PatientAppointmentRadiology::className(), ['appointment_id' => 'id']);
    }

    public function getPatientAppointmentLabTest() {
        return $this->hasMany(PatientAppointmentLabTest::className(), ['appointment_id' => 'id']);
    }

}
