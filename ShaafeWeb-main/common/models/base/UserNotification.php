<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "user_notification".
 *
 * @property integer $id
 * @property integer $notification_id
 * @property integer $to_user_id
 * @property integer $from_user_id
 * @property string $custom_fields
 * @property string $read_status
 * @property string $status
 * @property string $created_at
 *
 * @property Notification $notification
 * @property User $toUser
 * @property User $fromUser
 */
class UserNotification extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'user_notification';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['notification_id', 'to_user_id', 'from_user_id'], 'integer'],
            [['custom_fields', 'read_status', 'status'], 'string'],
            [['created_at'], 'safe'],
            [['notification_id'], 'exist', 'skipOnError' => true, 'targetClass' => Notification::className(), 'targetAttribute' => ['notification_id' => 'id']],
            [['to_user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['to_user_id' => 'id']],
            [['from_user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['from_user_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'notification_id' => 'Notification ID',
            'to_user_id' => 'To User ID',
            'from_user_id' => 'From User ID',
            'custom_fields' => 'Custom Fields',
            'read_status' => 'Read Status',
            'status' => 'Status',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getNotification()
    {
        return $this->hasOne(Notification::className(), ['id' => 'notification_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getToUser()
    {
        //return $this->hasOne(User::className(), ['id' => 'to_user_id']);
        return \common\models\User::find()->where(['id' => $this->to_user_id])->one();
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFromUser()
    {
        //return $this->hasOne(User::className(), ['id' => 'from_user_id']);
        return \common\models\User::find()->where(['id' => $this->from_user_id])->one();
    }
}
