<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "chat_room_member".
 *
 * @property integer $id
 * @property integer $member_user_id
 * @property integer $room_id
 * @property string $created_at
 * @property string $updated_at
 *
 * @property ChatRoom $room
 * @property User $memberUser
 */
class ChatRoomMember extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'chat_room_member';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['member_user_id', 'room_id', 'created_at', 'updated_at'], 'required'],
            [['member_user_id', 'room_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['room_id'], 'exist', 'skipOnError' => true, 'targetClass' => ChatRoom::className(), 'targetAttribute' => ['room_id' => 'id']],
            [['member_user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['member_user_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'member_user_id' => 'Member User ID',
            'room_id' => 'Room ID',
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
    public function getMemberUser()
    {
        //return $this->hasOne(User::className(), ['id' => 'member_user_id']);
        return \common\models\User::find()->where(['id' => $this->member_user_id])->one();
    }

    /**
     * @inheritdoc
     * @return \common\models\query\ChatRoomMemberQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\ChatRoomMemberQuery(get_called_class());
    }
}
