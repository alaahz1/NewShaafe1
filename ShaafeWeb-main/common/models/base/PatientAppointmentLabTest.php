<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient_appointment".
 * 
 */
class PatientAppointmentLabTest extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'patient_appointment_lab_test';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            
            [['appointment_id','lab_test_id'], 'integer'],
            [['other','created_at'], 'safe'],
            [['appointment_id'], 'exist', 'skipOnError' => true, 'targetClass' => PatientAppointment::className(), 'targetAttribute' => ['appointment_id' => 'id']],
            [['lab_test_id'], 'exist', 'skipOnError' => true, 'targetClass' => LabTest::className(), 'targetAttribute' => ['lab_test__id' => 'id']],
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
            'lab_test_id' => 'Lab Test ID',
            'other' => 'Name',
            'created_at' => 'Created At',            
        ];
    }

    /**
     * @inheritdoc
     */
    public static function find() {
        return new \common\models\query\PatientAppointmentLabTestQuery(get_called_class());
    }
    
    public function getLabTest() {
        return $this->hasOne(LabTest::className(), ['id' => 'lab_test_id']);
    }
    
    public function getAppointment() {
        return $this->hasOne(PatientAppointment::className(), ['id' => 'appointment_id']);
    }

    
}
