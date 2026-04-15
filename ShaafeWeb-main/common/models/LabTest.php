<?php

namespace common\models;

use Yii; 
use api\components\Utility;
use common\models\LabTestLanguage;
 

class LabTest extends base\LabTest
{
    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'value' => Utility::getCurrentTimeZone('UTC'),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at'],
                ],
            ],            
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name','created_at'], 'safe'],
        ];
    } 
    
    public function fields()
    {
        $fields1 = parent::fields();
        $fields = [
            'name' => function ($model) {
                $name = $model->name;
                if (\Yii::$app->language) {
                    
                    $language = Utility::getLanguage(\Yii::$app->language);
                    $languageId= !empty($language) ? $language->id : 1;
                    $labTest = LabTestLanguage::find()->byLanguage($languageId)->one();
                    if (!empty($languageId) && !empty($labTest)) {
                        $labTestByLang = LabTestLanguage::find()->byLanguage($languageId)->byLabTestId($model->id)->one();
                        if (!empty($labTestByLang)) {
                            $name = $labTestByLang->name;
                        }
                    }
                }
                return $name;
            },
        ];
        return \yii\helpers\ArrayHelper::merge($fields1, $fields);
    }
    
    
    public static function getAllTests(){
        return self::find()->all();
    }
    
}
