<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "reminder".
 *
 * @property integer $id
 * @property integer $user_id
 * @property integer $appointment_id
 * @property string $type
 * @property string $schedule_datetime
 * @property string $message
 * @property string $metadata
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
 */
class Reminder extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'reminder';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'appointment_id', 'type', 'schedule_datetime', 'message', 'metadata', 'status', 'created_at', 'updated_at'], 'required'],
            [['user_id'], 'integer'],
            [['type', 'message', 'metadata', 'status'], 'string'],
            [['schedule_datetime', 'created_at', 'updated_at'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'appointment_id' => 'Appointment ID',
            'type' => 'Type',
            'schedule_datetime' => 'Schedule Datetime',
            'message' => 'Message',
            'metadata' => 'Metadata',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\ReminderQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\ReminderQuery(get_called_class());
    }
}
