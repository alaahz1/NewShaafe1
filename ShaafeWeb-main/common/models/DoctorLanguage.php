<?php

namespace common\models;

use Yii;
use api\components\Utility;

/**
 * This is the model class for table "doctor_license".
 *
 * @property integer $id
 * @property integer $doctor_id
 * @property integer $state_id
 * @property string $expiration_date
 * @property string $status
 * @property string $created_at
 *
 * @property Doctor $doctor
 * @property State $state
 */
class DoctorLanguage extends base\DoctorLanguage {

    public static function find() {
        return new query\DoctorLanguageQuery(get_called_class());
    }

    public function behaviors() {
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
    
    public function fields() {
        $fields1 = parent::fields();
        $fields = [
//            'language' => function($model) {            
//                $speciality = $model->speciality;
//                if (isset(\Yii::$app->language)) {
//                    $language = Utility::getLanguage(\Yii::$app->language);
//                    if (!empty($language)) {
//                        $specialityLang = SpecialityLanguage::find()->byLanguageId($language->id)->bySpecialityId($model->speciality_id)->one();
//                        if (!empty($specialityLang)) {
//                            $speciality->name = $specialityLang->speciality_name;
//                        }
//                    }
//                }
//                return $speciality;
//            }
        ];
        return \yii\helpers\ArrayHelper::merge($fields1, $fields);
    }


    public static function saveDoctorLanguage($doctor_id,$post) {
        
        self::removeDrLanguageByAttr(['doctor_id' =>$doctor_id]);
        if (isset($post['language_id'])) {
            $languageAssgin = explode(',', $post['language_id']);
            if(count($languageAssgin)>4){
                return false;
            }
            foreach ($languageAssgin as $val) {
                $doctorlang = new DoctorLanguage();
                $doctorlang->doctor_id = $doctor_id;
                $doctorlang->created_at = date('Y-m-d H:i:s');
                $doctorlang->language_id = $val;
                if ($val != '') {
                    if (!$doctorlang->save()) {
                        return $doctorlang;
                    }
                }
            }
            return true;
        }
    }

    public static function removeDrLanguageByAttr($attr) {
        $delete = self::deleteAll($attr);
        return 1;
    }
    
    

}
