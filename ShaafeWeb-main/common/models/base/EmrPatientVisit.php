<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "emr_patient_visit".
 *
 * @property integer $id
 * @property string $request
 * @property string $response
 * @property string $created_at
 * @property string $updated_at
 */
class EmrPatientVisit extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'emr_patient_visit';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['request', 'response'], 'string'],
            [['created_at', 'updated_at'], 'required'],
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
            'request' => 'Request',
            'response' => 'Response',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\EmrPatientVisitQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\EmrPatientVisitQuery(get_called_class());
    }
}
