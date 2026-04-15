<?php

namespace common\models;

use Yii;
use api\components\Utility;


class EprescribeLog extends base\EprescribeLog
{
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['resource_id','resource_type'], 'required'],
            [['resource_id'], 'integer'],
            [['resource_type', 'data', 'sent_data'], 'string'],
            [['created_at', 'updated_at', 'data', 'sent_data'], 'safe'],
        ];
    }


    public function behaviors() {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'value' => \api\components\Utility::getCurrentTimeZone('UTC'),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                ],
            ],
            [
                'class' => \api\components\LoggableBehavior::className(),
                'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
                'ignorePrimaryKey' => true, // default false
                'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
                'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
            ]
        ];
    }
    
}
