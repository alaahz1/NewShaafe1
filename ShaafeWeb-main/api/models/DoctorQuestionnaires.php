<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use api\components\Utility;
use common\models\DoctorQuestionnaire;
use common\models\Doctor;
use common\models\User;
use common\models\QuestionnaireLanguages;

class DoctorQuestionnaires extends DoctorQuestionnaire {

    public $name;

    public function fields() {
        return ArrayHelper::merge(parent::fields(), [
                    'name' => function($model) {
                        $name = '';
                        if (isset(\yii::$app->language) && !empty(\yii::$app->language)) {
                            if (!empty($model->questionnaire)) {
                                $language = Utility::getLanguage(\yii::$app->language);
                                if (!empty($language)) {
                                    $changedName = QuestionnaireLanguages::find()->byLanguageId($language->id)->byQuestionnairId($model->questionnaire->id)->one();
                                    if (!empty($changedName)) {
                                        $name = $changedName->name;
                                    }
                                }
                            }
                        }
                        return $name;
//                        !empty($model->questionnaire) ? $model->questionnaire->name : '';
                    }
        ]);
    }

    public static function createDoctorQuestionnaire($post) {
        if (!empty($post)) {
            $userId = Yii::$app->user->id;
            $doctor = Doctor::find()->where(['user_id' => $userId])->one();
            $questionnaire = DoctorQuestionnaire::find()->where(['doctor_id' => $doctor->id])->all();
            if (!empty($questionnaire)) {
                foreach ($questionnaire as $result) {
                    $result->delete();
                }
            }
            foreach ($post as $value) {
                $model = new DoctorQuestionnaire();
                $model->doctor_id = $doctor->id;
                $model->questionnaire_id = $value;
                $model->save();
            }
            return true;
        } else {
            return false;
        }
    }

    public static function getDoctorsQuestionnaires($userId) {
        $doctor = Doctor::find()->where(['user_id' => $userId])->one();
        $questionnaire = DoctorQuestionnaire::find()->where(['doctor_id' => $doctor->id])->all();
        return $questionnaire;
    }

    public static function getDoctorsQuestionnairesByDocId($docId) {
        $questionnaire = self::find()->where(['doctor_id' => $docId])->all();
        return $questionnaire;
    }

}
