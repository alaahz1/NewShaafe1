<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use common\models\ClinicQuestionnaire;
use common\models\Clinic;
use common\models\User;
use api\components\Utility;
use common\models\QuestionnaireLanguages;
class ClinicQuestionnaires extends ClinicQuestionnaire {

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
//                        return !empty($model->questionnaire) ? $model->questionnaire->name : '';
                    }
        ]);
    }

    public static function createClinicQuestionnaire($post) {
        if (!empty($post)) {
            $userId = Yii::$app->user->id;
            $clinic = Clinic::find()->where(['user_id' => $userId])->one();
            $questionnaire = ClinicQuestionnaire::find()->where(['clinic_id' => $clinic->id])->all();
            if (!empty($questionnaire)) {
                foreach ($questionnaire as $result) {
                    $result->delete();
                }
            }
            foreach ($post as $value) {
                $model = new ClinicQuestionnaire();
                $model->clinic_id = $clinic->id;
                $model->questionnaire_id = $value;
                $model->save();
            }
            return true;
        } else {
            return false;
        }
    }

    public static function getClinicQuestionnaires($userId) {
        $clinic = Clinic::find()->where(['user_id' => $userId])->one();
        $questionnaire = ClinicQuestionnaire::find()->where(['clinic_id' => $clinic->id])->all();
        return $questionnaire;
    }

    public static function getQuestionnairesByClinicId($clinicId) {
        $questionnaire = self::find()->where(['clinic_id' => $clinicId])->all();
        return $questionnaire;
    }

}
