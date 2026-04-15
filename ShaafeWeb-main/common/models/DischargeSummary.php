<?php

namespace common\models;

use Yii;
use mohorev\file\UploadBehavior;
use yii\helpers\ArrayHelper;
use common\models\ImageBehavior;

class DischargeSummary extends base\DischargeSummary
{
    public function rules()
    {
        return [
            [['created_by'], 'integer'],
            [['created_at'], 'safe'],
            [['status'], 'string'],
            [['original_name'], 'string', 'max' => 100],
            ['filename', 'file','skipOnEmpty'=>false, 'extensions' => 'pdf', 'on' => ['insert', 'update']],
        ];
    }
 
    
    function behaviors()
    {
        return [
            [
                'class' => ImageBehavior::className(),
                'attribute' => 'filename',
                'folder' => 'summary',
                'instanceByName'=>true,
                'createThumbsOnSave'=>false,
                'scenarios' => ['insert', 'update'],
                'path' => '@webroot/uploads/summary',
                'url' => '@webroot/uploads/summary',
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
    
    public function fields() {
        $fields1 = parent::fields();
        $fields = [
            'file_path' => function ($model) {
                return \api\components\Utility::checkSummeryExist($model->filename);
            }
        ];
        return ArrayHelper::merge($fields1, $fields);
    } 
    
    /**
     * @inheritdoc
     * @return \common\models\query\DischargeSummaryQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\DischargeSummaryQuery(get_called_class());
    }
    
}
