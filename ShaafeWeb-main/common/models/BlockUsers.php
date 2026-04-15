<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;
use api\components\Utility;

/**
 * This is the model class for table "block_users".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $created_at
 *
 * @property User $user
 */
class BlockUsers extends base\BlockUsers
{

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

    public static function checkBlocked($user_id){
        $date  = date('Y-m-d H:i:s',strtotime('- 24 hour', time()));
        if(self::find()->byUserId($user_id)->byGreaterThanDate($date)->count()){
            return true;
        }
        return false;
    }

    public static function DoBlock($user_id){
        $block_user = new BlockUsers();
        $block_user->user_id = $user_id;
        $block_user->save(false);
    }
}
