<?php

namespace common\models\base;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "message_recipient".
 *
 * @property integer $id
 * @property integer $message_id
 * @property integer $from_user_id
 * @property integer $to_user_id
 * @property integer $to_read
 * @property string $created_at
 * @property string $updated_at
 */
class MessageRecipient extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'message_recipient';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['to_user_id'], 'required'],
            [['message_id', 'from_user_id', 'to_user_id', 'to_read'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['to_user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['to_user_id' => 'id']],
            [['message_id'], 'exist', 'skipOnError' => true, 'targetClass' => Message::className(), 'targetAttribute' => ['message_id' => 'id']],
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
            'message_id' => 'Message ID',
            'from_user_id' => 'From User ID',
            'to_user_id' => 'To User ID',
            'to_read' => 'To Read',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @inheritdoc
     * @return MessageRecipientQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new MessageRecipientQuery(get_called_class());
    }
}
