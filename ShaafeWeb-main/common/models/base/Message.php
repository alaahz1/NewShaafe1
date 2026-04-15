<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "message".
 *
 * @property integer $id
 * @property integer $appointment_id
 * @property string $subject
 * @property string $message
 * @property string $timezone
 * @property string $created_at
 * @property string $updated_at
 */
class Message extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'message';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['appointment_id','timezone','message'], 'required'],
            [['appointment_id'], 'integer'],
            [['message'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['subject'], 'string', 'max' => 255],
            [['timezone'], 'string', 'max' => 100],
            [['appointment_id'], 'exist', 'skipOnError' => true, 'targetClass' => PatientAppointment::className(), 'targetAttribute' => ['appointment_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'appointment_id' => 'Appointment ID',
            'subject' => 'Subject',
            'message' => 'Message',
            'timezone' => 'Timezone',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @inheritdoc
     * @return MessageQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\MessageQuery(get_called_class());
    }
    
     /**
     * @return \yii\db\ActiveQuery
     */
    public function getMessageRecipients()
    {
        return $this->hasMany(\common\models\MessageRecipient::className(), ['message_id' => 'id']);
    }
}
