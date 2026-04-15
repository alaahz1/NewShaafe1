<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "chat_room".
 *
 * @property integer $id
 * @property string $room_name
 * @property integer $created_by
 * @property string $reason
 * @property string $status
 * @property integer $status_update_by
 * @property integer $main_doctor
 * @property string $created_at
 * @property string $updated_at
 *
 * @property ChatReadStatus[] $chatReadStatuses
 * @property Doctor $mainDoctor
 * @property User $createdBy
 * @property User $statusUpdateBy
 * @property ChatRoomMember[] $chatRoomMembers
 * @property ChatRoomMessage[] $chatRoomMessages
 */
class ChatRoom extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'chat_room';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['room_name', 'created_by', 'reason', 'status', 'status_update_by', 'main_doctor', 'created_at', 'updated_at'], 'required'],
            [['created_by', 'status_update_by', 'main_doctor'], 'integer'],
            [['status'], 'string'],
            [['created_at', 'updated_at','image'], 'safe'],
            [['room_name', 'reason'], 'string', 'max' => 255],
            [['main_doctor'], 'exist', 'skipOnError' => true, 'targetClass' => Doctor::className(), 'targetAttribute' => ['main_doctor' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['status_update_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['status_update_by' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'room_name' => 'Room Name',
            'created_by' => 'Created By',
            'reason' => 'Reason',
            'status' => 'Status',
            'status_update_by' => 'Status Update By',
            'main_doctor' => 'Main Doctor',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'image' => 'Image',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getChatReadStatuses()
    {
        return $this->hasMany(ChatReadStatus::className(), ['room_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMainDoctor()
    {
        return $this->hasOne(Doctor::className(), ['id' => 'main_doctor']);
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
     * @return \yii\db\ActiveQuery
     */
    public function getStatusUpdateBy()
    {
        //return $this->hasOne(User::className(), ['id' => 'status_update_by']);
        return \common\models\User::find()->where(['id' => $this->status_update_by])->one();
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatient()
    {
        return $this->hasOne(Patient::className(), ['id' => 'patient_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getChatRoomMembers()
    {
        return $this->hasMany(ChatRoomMember::className(), ['room_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getChatRoomMessages()
    {
        return $this->hasMany(ChatRoomMessage::className(), ['room_id' => 'id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\ChatRoomQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\ChatRoomQuery(get_called_class());
    }
}
