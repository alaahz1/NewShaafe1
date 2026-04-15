<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;
use mohorev\file\UploadBehavior;
//use common\models\ImageBehavior;

/**
 * This is the model class for table "doctor_waiting_room".
 *
 * @property integer $id
 * @property integer $doctor_id
 * @property string $file_name
 * @property string $file_type
 * @property string $created_at
 * @property string $status
 *
 * @property Doctor $doctor
 */
class ClinicWaitingRoom extends base\ClinicWaitingRoom {

    /**
     * @inheritdoc
     */
    function behaviors() {

        return [ 
//            [
//                'class' => UploadBehavior::className(),
//                'attribute' => 'file_name',
//                'instanceByName'=>true,
//                'folder' => 'clinic/waiting_files',
//                'scenarios' => ['insert', 'update'],
//                'path' => '@webroot/uploads/clinic/waiting_files',
//                'url' => '@webroot/uploads/waiting_files'
//            ],
            [
                'class' => UploadBehavior::className(),
                'attribute' => 'file_name',
                'instanceByName'=>true,
                'scenarios' => ['insert', 'update'],
                'path' => '@webroot/uploads/clinic/waiting_files',
                'url' => '@webroot/clinic/waiting_files',
            ],
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'value' => new \yii\db\Expression("'" . date('Y-m-d H:i:s') . "'"),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at'],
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
    
    public function rules() {
        return array_merge(parent::rules(), [
            //['file_name', 'file','skipOnEmpty'=>false, 'on' => ['insert', 'update']]
            //['file_name', 'file', 'extensions' => 'pdf,docx,doc,avi,mp4,mp3', 'on' => ['insert', 'update']],
            [['file_name'], 'safe'],
            ['file_name', 'file', 'skipOnEmpty' => true, 'extensions' => 'pdf,docx,doc,avi,mp4,mp3', 'on' => ['insert']],
                //['file_name', 'file','skipOnEmpty'=>false, 'extensions' => "mp3", 'on' => ['insert', 'update']]
        ]);
    }

    

    public function fields() {
        $fields1 = parent::fields();
        $fields = [
            'file_path' => function ($model) {
                if ($model->file_type == 'Embed Url') {
                    return $model->file_name;
                } else {
                    return \api\components\Utility::checkClinicWaitingFileExist($model->file_name);
                }
            },
            'file_embeded_name' => function ($model) {
                return \api\models\ClinicWaitingRoom::parseEmbedUrl($model);
            },
            'file_thumb_path' => function ($model) {
                return \api\components\Utility::checkWaitingFileThumbExist($model->file_name);
            },
        ];
        return ArrayHelper::merge($fields1, $fields);
    }

}
