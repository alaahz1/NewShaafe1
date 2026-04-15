<?php

namespace common\models;

use Yii;


class PatientEmrUser extends base\PatientEmrUser
{
   

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'data', 'sent_data', 'emr_type'], 'required'],
            [['user_id'], 'integer'],
            [['data', 'sent_data', 'emr_type'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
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
            // [
            //     'class' => \api\components\LoggableBehavior::className(),
            //     'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
            //     'ignorePrimaryKey' => true, // default false
            //     'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
            //     'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
            // ]
        ];
    }

    
}
