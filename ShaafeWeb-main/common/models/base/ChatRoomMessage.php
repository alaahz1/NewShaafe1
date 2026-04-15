<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "chat_room_message".
 *
 * @property integer $id
 * @property integer $room_id
 * @property integer $from_id
 * @property string $message
 * @property string $message_type
 * @property string $created_at
 * @property string $updated_at
 *
 * @property ChatReadStatus[] $chatReadStatuses
 * @property User $from
 * @property ChatRoom $room
 */
class ChatRoomMessage extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'chat_room_message';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            //[['room_id', 'from_id', 'message', 'message_type', 'created_at', 'updated_at'], 'required'],
            [['room_id', 'from_id'], 'integer'],
            [['message', 'message_type'], 'string'],
            [['created_at', 'updated_at', 'media_name'], 'safe'],
            [['from_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['from_id' => 'id']],
            [['room_id'], 'exist', 'skipOnError' => true, 'targetClass' => ChatRoom::className(), 'targetAttribute' => ['room_id' => 'id']],
            ['media_name', 'file', 'skipOnEmpty' => true,  'checkExtensionByMimeType'=>false, 'extensions' => ['jpg','png','jpeg','pdf','doc', 'docx'], 'on' => ['insert']]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'room_id' => 'Room ID',
            'from_id' => 'From ID',
            'message' => 'Message',
            'message_type' => 'Message Type',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getChatReadStatuses()
    {
        return $this->hasMany(ChatReadStatus::className(), ['message_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFrom()
    {
        //return $this->hasOne(User::className(), ['id' => 'from_id']);
        return \common\models\User::find()->where(['id' => $this->from_id])->one();
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRoom()
    {
        return $this->hasOne(ChatRoom::className(), ['id' => 'room_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\ChatRoomMessageQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\ChatRoomMessageQuery(get_called_class());
    }
}
