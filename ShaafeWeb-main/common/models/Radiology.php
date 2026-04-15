<?php

namespace common\models;

use Yii; 
use api\components\Utility;
 

class Radiology extends base\Radiology
{
    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'value' => Utility::getCurrentTimeZone('UTC'),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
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
                    $radiology = RadiologyLanguage::find()->byLanguage($languageId)->one();
                    if (!empty($languageId) && !empty($radiology)) {
                        $radiologyByLang = RadiologyLanguage::find()->byLanguage($languageId)->byRadiologyId($model->id)->one();
                        if (!empty($radiologyByLang)) {
                            $name = $radiologyByLang->name;
                        }
                    }
                }
                return $name;
            },
        ];
        return \yii\helpers\ArrayHelper::merge($fields1, $fields);
    }
    
    
    public static function getAllRadiologies(){
        return self::find()->all();
    }
    
}
