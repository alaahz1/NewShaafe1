<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient_insurance".
 *
 * @property integer $id
 * @property integer $patient_id
 * @property string $company_name
 * @property string $subscriber_id
 * @property string $subscriber_relationship
 * @property string $social_security_number
 * @property string $created_at
 *
 * @property Patient $patient
 */
class PatientInsurance extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'patient_insurance';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['patient_id'], 'integer'],
            [['created_at'], 'safe'],
            [['company_name', 'subscriber_id', 'subscriber_relationship'], 'string', 'max' => 50],
            [['social_security_number'], 'string', 'max' => 9]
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
    public function getPatient()
    {
        return $this->hasOne(Patient::className(), ['id' => 'patient_id']);
    }
}
