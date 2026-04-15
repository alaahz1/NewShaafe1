<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "chat_read_status".
 *
 * @property integer $id
 * @property integer $message_id
 * @property integer $user_id
 * @property integer $room_id
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
 *
 * @property ChatRoom $room
 * @property ChatRoomMessage $message
 * @property User $user
 */
class ChatReadStatus extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'chat_read_status';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['message_id', 'user_id', 'room_id', 'status', 'created_at', 'updated_at'], 'required'],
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
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'message_id' => 'Message ID',
            'user_id' => 'User ID',
            'room_id' => 'Room ID',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRoom()
    {
        return $this->hasOne(ChatRoom::className(), ['id' => 'room_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMessage()
    {
        return $this->hasOne(ChatRoomMessage::className(), ['id' => 'message_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return \common\models\User::find()->where(['id' => $this->user_id])->one();
        //return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\ChatReadStatusQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\ChatReadStatusQuery(get_called_class());
    }
}
