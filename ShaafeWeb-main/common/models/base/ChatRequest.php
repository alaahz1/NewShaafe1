<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "chat_request".
 *
 * @property integer $id
 * @property integer $from_user_id
 * @property integer $room_id
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
 *
 * @property User $fromUser
 * @property ChatRoom $room
 */
class ChatRequest extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'chat_request';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['from_user_id', 'room_id', 'status', 'created_at', 'updated_at'], 'required'],
            [['from_user_id', 'room_id'], 'integer'],
            [['status'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['from_user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['from_user_id' => 'id']],
            [['room_id'], 'exist', 'skipOnError' => true, 'targetClass' => ChatRoom::className(), 'targetAttribute' => ['room_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'from_user_id' => 'From User ID',
            'room_id' => 'Room ID',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFromUser()
    {
        //return $this->hasOne(User::className(), ['id' => 'from_user_id']);
        return \common\models\User::find()->where(['id' => $this->from_user_id])->one();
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
     * @return \common\models\query\ChatRequestQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\ChatRequestQuery(get_called_class());
    }
}
