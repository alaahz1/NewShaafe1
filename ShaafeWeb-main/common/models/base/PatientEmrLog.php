<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient_emr_log".
 *
 * @property integer $id
 * @property integer $patient_id
 * @property string $data
 * @property string $created_at
 * @property string $updated_at
 */
class PatientEmrLog extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'patient_emr_log';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['patient_id', 'data', 'created_at', 'updated_at'], 'required'],
            [['patient_id'], 'integer'],
            [['data'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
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
            'data' => 'Data',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\PatientEmrLogQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\PatientEmrLogQuery(get_called_class());
    }
}
