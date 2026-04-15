<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "chat_invitee".
 *
 * @property integer $id
 * @property integer $room_id
 * @property integer $user_id
 * @property integer $created_by
 * @property string $created_at
 * @property string $updated_at
 *
 * @property ChatRoom $room
 * @property User $user
 * @property User $createdBy
 */
class ChatInvitee extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'chat_invitee';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['room_id', 'user_id', 'created_by', 'created_at', 'updated_at'], 'required'],
            [['room_id', 'user_id', 'created_by'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['room_id'], 'exist', 'skipOnError' => true, 'targetClass' => ChatRoom::className(), 'targetAttribute' => ['room_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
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
            'user_id' => 'User ID',
            'created_by' => 'Created By',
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
    public function getUser()
    {
        return \common\models\User::find()->where(['id' => $this->user_id])->one();
        //return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        //return $this->hasOne(User::className(), ['id' => 'created_by']);
        return \common\models\User::find()->where(['id' => $this->created_by])->one();
    }

    /**
     * @inheritdoc
     * @return \common\models\query\ChatInviteeQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\ChatInviteeQuery(get_called_class());
    }
}
