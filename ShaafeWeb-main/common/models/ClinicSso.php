<?php

namespace common\models;

use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use api\components\Utility; 
use common\models\Securities;

class ClinicSso extends base\ClinicSso
{
    

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['clinic_id', 'key', 'secret'], 'required'],
            ['key', 'uniqueKey', 'message' => 'SSO Key already exist'],
            [['clinic_id'], 'integer'],
            [['key', 'secret'], 'string'],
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
    
    public function uniqueKey() {
        if (!empty($this->id)) {
            $key = ClinicSso::find()->uniqueKey($this->id, $this->key)->all();
        } else {
            $key = ClinicSso::find()->uniqueKey('', $this->key)->all();
        }
        if (count($key)) {
            $this->addError('key', 'Key already exists.');
        }
    }



    /**
     * Generates secret hash from secret keyd and sets it to the model
     *
     * @param string $secret
     */
    public function setSecretKeyHash($secret) {
        return (new Securities)->generatePasswordHash($secret);
    }

    /**
     * Validates secret key
     *
     * @param string $secret 
     * @return boolean if secret provided is valid 
     */
    public function validateSecretKey($secret,$secretHash) {
        try{
            return Yii::$app->security->validatePassword($secret, $secretHash);
        }catch(Exception $e){
            return false;
        }
    }
}
