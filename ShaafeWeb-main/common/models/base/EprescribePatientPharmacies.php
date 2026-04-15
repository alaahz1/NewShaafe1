<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "eprescribe_patient_pharmacies".
 *
 * @property integer $id
 * @property integer $patient_id
 * @property integer $pharmacy_id
 * @property string $pharmacy_details
 *
 * @property Patient $patient
 */
class EprescribePatientPharmacies extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'eprescribe_patient_pharmacies';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['patient_id', 'pharmacy_id', 'pharmacy_details'], 'required'],
            [['patient_id', 'pharmacy_id'], 'integer'],
            [['pharmacy_details'], 'string'],
            [['patient_id'], 'exist', 'skipOnError' => true, 'targetClass' => Patient::className(), 'targetAttribute' => ['patient_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'patient_id' => 'Patient ID',
            'pharmacy_id' => 'Pharmacy ID',
            'pharmacy_details' => 'Pharmacy Details',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatient()
    {
        return $this->hasOne(Patient::className(), ['id' => 'patient_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\EprescribePatientPharmaciesQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\EprescribePatientPharmaciesQuery(get_called_class());
    }
}
