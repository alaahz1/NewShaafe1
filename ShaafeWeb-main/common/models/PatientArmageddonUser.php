<?php

namespace common\models;

use Yii;


class PatientArmageddonUser extends base\PatientArmageddonUser {

    

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['user_id', 'data', 'sent_data'], 'required'],
            [['user_id'], 'integer'],
            [['data', 'sent_data'], 'string'],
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
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at']
                ]
            ]
        ];
    }

}
