<?php

namespace common\models;

use Yii;
use mohorev\file\UploadBehavior;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use api\components\Utility;
use common\models\FileBehavior;

/**
 * This is the model class for table "patient_files".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $filename
 * @property string $filetype
 * @property string $status
 * @property string $created_at
 *
 * @property Patient $patient
 */
class WebrtcLogFiles extends base\WebrtcLogFiles {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'webrtc_log_files';
    }

    public static function find() {
        return new query\PatientFilesQuery(get_called_class());
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            //[['patient_id', 'filename','filetype'], 'required', 'on' => ['insert', 'update']],
            [['user_id', 'filename'], 'required', 'on' => ['insert', 'update']],
            [['user_id','appointment_id'], 'integer'],
            [['status','filetype'], 'string'],
            [['created_at','filetype'], 'safe'],
            ['filename', 'file', 'skipOnEmpty' => false, 'extensions' => 'pdf,jpg,jpeg, gif, png,doc,docx,txt', 'on' => ['insert', 'update']],
        ];
    }

    function behaviors() {
        return [
            [
                'class' => ImageBehavior::className(),
                'attribute' => 'filename',
                'folder' => 'webrtc_log_files',
                'instanceByName' => true,
                'createThumbsOnSave'=>false,
                'scenarios' => ['insert', 'update'],
                'path' => '@webroot/uploads/webrtc_log_files',
                'url' => '@webroot/uploads/webrtc_log_files',
            ],
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                // 'value' => new \yii\db\Expression("'" . date('Y-m-d H:i:s') . "'"),
                'value' => Utility::getCurrentTimeZone('UTC'),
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
    
    //   public function fields() {
    //     $fields1 = parent::fields();
    //     $fields = [
    //         'file_path' => function ($model) {
    //             return Utility::checkPatientFileExist($model->filename);
    //         }
    //     ];
    //     return ArrayHelper::merge($fields1, $fields);
    // }

}
