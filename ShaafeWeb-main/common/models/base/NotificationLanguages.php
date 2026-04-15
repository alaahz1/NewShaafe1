<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "notification_languages".
 *
 * @property integer $id
 * @property integer $notification_id
 * @property integer $language_id
 * @property string $notification_message
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Languages $language
 * @property Notification $notification
 */
class NotificationLanguages extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'notification_languages';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['notification_id', 'language_id', 'notification_message', 'created_at', 'updated_at'], 'required'],
            [['notification_id', 'language_id'], 'integer'],
            [['notification_message'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['language_id'], 'exist', 'skipOnError' => true, 'targetClass' => Languages::className(), 'targetAttribute' => ['language_id' => 'id']],
            [['notification_id'], 'exist', 'skipOnError' => true, 'targetClass' => Notification::className(), 'targetAttribute' => ['notification_id' => 'id']],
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
            'language_id' => 'Language ID',
            'notification_message' => 'Notification Message',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLanguage()
    {
        return $this->hasOne(Languages::className(), ['id' => 'language_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getNotification()
    {
        return $this->hasOne(Notification::className(), ['id' => 'notification_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\NotificationLanguagesQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\NotificationLanguagesQuery(get_called_class());
    }
}
