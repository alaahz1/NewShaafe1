<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient_appointment".
 * 
 */
class PatientAppointmentMedicine extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'patient_appointment_medicine';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            
            [['appointment_id'], 'integer'],
            [['name', 'dose', 'form', 'created_at', 'route', 'frequency', 'dispense', 'validity', 'refill'], 'safe'],
            [['appointment_id'], 'exist', 'skipOnError' => true, 'targetClass' => PatientAppointment::className(), 'targetAttribute' => ['appointment_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'appointment_id' => 'Appointment ID',
            'name' => 'Name',
            'dose' => 'Dose',
            'form' => 'Form',
            'route' => 'Route',
            'frequency' => 'Frequency',
            'dispense' => 'Dispense',
            'validity' => 'Validity',
            'refill' => 'Refill',
            'created_at' => 'Created At',            
        ];
    }

    /**
     * @inheritdoc
     */
    public static function find() {
        return new \common\models\query\PatientAppointmentMedicineQuery(get_called_class());
    }
   
    
    public function getAppointment() {
        return $this->hasOne(PatientAppointment::className(), ['id' => 'appointment_id']);
    }

    
}
