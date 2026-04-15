<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;
use api\components\Utility;

/**
 * This is the model class for table "invalid_login_attempts".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $ip_address
 * @property string $created_at
 *
 * @property User $user
 */
class InvalidLoginAttempts extends base\InvalidLoginAttempts
{
    /**
     * @inheritdoc
     */
      public function behaviors() {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                # insert utc time in created_at and updated_at 
                'value' => Utility::getCurrentTimeZone('UTC'),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at']
    
                ],
            ],
            [
                'class' => \api\components\LoggableBehavior::className(),
                'ignoredAttributes' => ['created_at'], // default []
                'ignorePrimaryKey' => true, // default false
                'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
                'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
            ]
        ];
    }

    public static function checkLimit($user_id){

        // $login_attempt = new InvalidLoginAttempts();
        // $login_attempt->user_id = $user_id;
        // $login_attempt->save(false);

        $start_date   = date('Y-m-d H:i:s',strtotime('- 24 hour', time()));
        $end_date = date('Y-m-d H:i:s');

        $check = self::find()->byUserId($user_id)->byTwoDates( $start_date, $end_date)->count(); 
        return $check;
    }

}
