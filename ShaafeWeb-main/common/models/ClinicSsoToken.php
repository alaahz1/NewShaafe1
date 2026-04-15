<?php

namespace common\models;

use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use api\components\Utility; 

class ClinicSsoToken extends base\ClinicSsoToken
{
    

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['clinic_id', 'clinic_token'], 'required'],
            [['clinic_id'], 'integer'],
            [['clinic_token'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function behaviors() {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                # insert utc time in created_at and updated_at 
                'value' => Utility::getCurrentTimeZone('UTC'),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => 'updated_at',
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
     * @desc 
     */
    public static function isValidClinicToken($access_token = ''){
        if($access_token){
            $model = self::find()->byClinicToken($access_token)->one();
            if(isset($model['id'])){
                # return clinic 
                return $model->clinic;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }
    
}