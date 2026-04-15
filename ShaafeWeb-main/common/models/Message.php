<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use mohorev\file\UploadBehavior;
use common\models\ImageBehavior;

/**
 * This is the model class for table "message".
 *
 * @property integer $id
 * @property integer $appointment_id
 * @property string $subject
 * @property string $message
 * @property string $timezone
 * @property string $filename
 * @property string $type
 * @property string $created_at
 * @property string $updated_at
 *
 * @property PatientAppointment $appointment
 * @property MessageRecipient[] $messageRecipients
 */
class Message extends base\Message {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'message';
    }
    
    /**
     * @inheritdoc
     */
    public function behaviors() {
        return [
            [
                'class' => ImageBehavior::className(),
                'attribute' => 'filename',
                'folder' => 'message',
                'instanceByName' => true,
                'createThumbsOnSave'=>false,
                'scenarios' => ['insert', 'update'],
                'path' => '@webroot/uploads/message',
                'url' => '@webroot/uploads/message',
            ],
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'value' => new \yii\db\Expression("'" . date('Y-m-d H:i:s') . "'"),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                ],
            ],
            [
                'class' => \api\components\LoggableBehavior::className(),
                'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
                'ignorePrimaryKey' => true, // default false
                'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
                'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
            ]
        ];
    }
    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['appointment_id', 'timezone'], 'required'],
            [['appointment_id'], 'integer'],
            [['message'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['subject'], 'string', 'max' => 255],
            [['timezone', 'filename'], 'string', 'max' => 100],
            [['type'], 'string', 'max' => 50],
            [['appointment_id'], 'exist', 'skipOnError' => true, 'targetClass' => PatientAppointment::className(), 'targetAttribute' => ['appointment_id' => 'id']],
            //[['filename', 'file','skipOnEmpty'=>false, 'extensions' => 'pdf']],
        ];
    }

    

    public function fields() {
        $fields1 = parent::fields();
        $fields = [
            'message_recipients' => function ($model) {
                return $model->messageRecipients;
            }
        ];
        return ArrayHelper::merge($fields1, $fields);
    }

}
