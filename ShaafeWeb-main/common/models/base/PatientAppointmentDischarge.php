<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient_appointment_discharge".
 *
 * @property integer $id
 * @property integer $appointment_id
 * @property integer $discharge_id
 * @property string $created_at
 *
 * @property PatientAppointment $appointment
 * @property DischargeSummary $discharge
 */
class PatientAppointmentDischarge extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'patient_appointment_discharge';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['appointment_id', 'discharge_id'], 'integer'],
            [['created_at'], 'safe'],
            [['appointment_id'], 'exist', 'skipOnError' => true, 'targetClass' => PatientAppointment::className(), 'targetAttribute' => ['appointment_id' => 'id']],
            [['discharge_id'], 'exist', 'skipOnError' => true, 'targetClass' => DischargeSummary::className(), 'targetAttribute' => ['discharge_id' => 'id']],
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
            'discharge_id' => 'Discharge ID',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAppointment()
    {
        return $this->hasOne(PatientAppointment::className(), ['id' => 'appointment_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDischarge()
    {
        return $this->hasOne(DischargeSummary::className(), ['id' => 'discharge_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\PatientAppointmentDischargeQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\PatientAppointmentDischargeQuery(get_called_class());
    }
}
