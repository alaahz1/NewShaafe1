<?php

namespace common\models;

use Yii;


/**
 * This is the model class for table "emr_list".
 *
 * @property integer $id
 * @property string $emr_name
 * @property string $created_at
 * @property string $updated_at
 */
class EmrList extends base\EmrList
{
   
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['created_at', 'updated_at'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['emr_name'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'emr_name' => 'Emr Name',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    function behaviors() {

        return [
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
     * @return \common\models\query\EmrListQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\EmrListQuery(get_called_class());
    }
    
    public static function allList(){
        return self::find()->all();
    }
}
