<?php

namespace common\models;

use Yii;

use yii\data\ActiveDataProvider;
use api\components\Utility;

/**
 * @author Amir Ansari <amira@neuronsolutions.com>
 * @desc Chat Read / Unread status
 */
class ChatReadStatus extends base\ChatReadStatus
{
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['message_id', 'user_id', 'room_id', 'status'], 'required'],
            [['message_id', 'user_id', 'room_id'], 'integer'],
            [['status'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['room_id'], 'exist', 'skipOnError' => true, 'targetClass' => ChatRoom::className(), 'targetAttribute' => ['room_id' => 'id']],
            [['message_id'], 'exist', 'skipOnError' => true, 'targetClass' => ChatRoomMessage::className(), 'targetAttribute' => ['message_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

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
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => 'updated_at',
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
     * @descA this function is used to update unread status of logged in user
     */
    public static function updateStatus($room_id){
        try{
            if(!empty($room_id)){
                
                $user_id = yii::$app->user->id;
                $model = self::find()->byUserId($user_id)->byRoomId($room_id)->all();
                if(!empty($model)){
                    foreach($model as $unreadStatus){
                        $unreadStatus->delete();
                    }
                }
            }
            return true;
        }catch(\Exeption $e){
            return $e->__toString();
        }
    }
    
}
