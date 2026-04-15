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
class DoctorSpeciality extends base\DoctorSpeciality {

    public static function find() {
        return new query\DoctorSpecialityQuery(get_called_class());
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
            'speciality_id' => function($model) {            
                $speciality = $model->speciality;
                
                if (isset(\Yii::$app->language)) {
                    $language = Utility::getLanguage(\Yii::$app->language);
                    if (!empty($language)) {
                        $specialityLang = SpecialityLanguage::find()->byLanguageId($language->id)->bySpecialityId($model->speciality_id)->one();
                        if (!empty($specialityLang)) {
                           $speciality->name = $specialityLang->speciality_name;
                            // $speciality->name = $speciality->name;
                        }
                    }
                }
                return $speciality;
            }
        ];
        return \yii\helpers\ArrayHelper::merge($fields1, $fields);
    }


    public static function saveDoctorSpeciality($doctor_id,$post) {
        self::removeDrSpecialityByAttr(['doctor_id' =>$doctor_id]);
        if (isset($post['speciality_id'])) {
            $specialtyAssgin = explode(',', $post['speciality_id']);
            if(count($specialtyAssgin)>3){
                return false;
            }
            foreach ($specialtyAssgin as $val) {
                $doctorspec = new DoctorSpeciality();
                $doctorspec->doctor_id = $doctor_id;
                $doctorspec->created_at = date('Y-m-d H:i:s');
                $doctorspec->speciality_id = $val;
                if ($val != '') {
                    if (!$doctorspec->save()) {
                        return $doctorspec;
                    }
                }
            }
            return true;
        }
    }

    public static function removeDrSpecialityByAttr($attr) {
        $delete = self::deleteAll($attr);
        return 1;
    }
    
    public static function getDoctorSpecialityName($doctorId){
        $sql = "select s.name, de.id from doctor_speciality de JOIN speciality s ON s.id=de.speciality_id where de.doctor_id='".$doctorId."'";
        $connection = Yii::$app->getDb();
        $command = $connection->createCommand($sql);
        $result = $command->queryAll();
        return $result;
    }

}
