<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "eprescribe_log".
 *
 * @property integer $id
 * @property integer $patient_id
 * @property string $data
 * @property string $sent_data
 * @property string $created_at
 * @property string $updated_at
 */
class EprescribeLog extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'eprescribe_log';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['resource_id', 'resource_type', 'data', 'sent_data', 'created_at', 'updated_at'], 'required'],
            [['resource_id'], 'integer'],
            [['resource_type', 'data', 'sent_data'], 'string'],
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
            'resource_id' => 'Resource Id',
            'resource_type' => 'Resource Type',
            'data' => 'Data',
            'sent_data' => 'Sent Data',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\EprescribeLogQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\EprescribeLogQuery(get_called_class());
    }
}
