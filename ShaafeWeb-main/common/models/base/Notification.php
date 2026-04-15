<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "notification".
 *
 * @property integer $id
 * @property string $subject
 * @property string $message
 * @property string $status
 * @property string $created_at
 *
 * @property UserNotification[] $userNotifications
 */
class Notification extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'notification';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['message', 'status'], 'string'],
            [['created_at'], 'safe'],
            [['subject'], 'string', 'max' => 50],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'subject' => 'Subject',
            'message' => 'Message',
            'status' => 'Status',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserNotifications()
    {
        return $this->hasMany(UserNotification::className(), ['notification_id' => 'id']);
    }
}
