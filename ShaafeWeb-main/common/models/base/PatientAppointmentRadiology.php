<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient_appointment".
 * 
 */
class PatientAppointmentRadiology extends \yii\db\ActiveRecord {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'patient_appointment_radiology';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['appointment_id', 'radiology_id'], 'integer'],
            [['other'], 'safe'],
            [['appointment_id'], 'exist', 'skipOnError' => true, 'targetClass' => PatientAppointment::className(), 'targetAttribute' => ['appointment_id' => 'id']],
            [['radiology_id'], 'exist', 'skipOnError' => true, 'targetClass' => Radiology::className(), 'targetAttribute' => ['radiology_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'appointment_id' => 'Appointment ID',
            'radiology_id' => 'Radiology ID',
            'other' => 'Name',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @inheritdoc
     */
    public static function find() {
        return new \common\models\query\PatientAppointmentRadiologyQuery(get_called_class());
    }

    public function getRadiology() {
        return $this->hasOne(Radiology::className(), ['id' => 'radiology_id']);
    }
    
    public function getAppointment() {
        return $this->hasOne(PatientAppointment::className(), ['id' => 'appointment_id']);
    }

}
