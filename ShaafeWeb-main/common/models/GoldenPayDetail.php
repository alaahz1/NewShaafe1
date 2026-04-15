<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;

/**
 * @author Amir Ansari <amira@neuronsolutions.com>
 * @desc this class use to perfrm action on golden_pay_details table
 */
class GoldenPayDetail extends base\GoldenPayDetail
{

    public function behaviors() {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new \yii\db\Expression("'" . date('Y-m-d H:i:s') . "'"),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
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

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['app_booking_id', 'payment_key'], 'required'],
            [['payment_key'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['app_booking_id'], 'string', 'max' => 150],
        ];
    }

    
}
