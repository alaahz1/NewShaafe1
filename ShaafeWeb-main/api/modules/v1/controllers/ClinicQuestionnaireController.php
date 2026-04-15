<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use api\models\ClinicQuestionnaires;
use common\models\Questionnaire;
use common\models\DoctorQuestionnaire;

/**
 * @author Sudhir Pandey <sudhirp@neuronsolutions.com>
 * @desc DoctorQuestionnaire controller 
 */
class ClinicQuestionnaireController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => ['listing']
                    ],
        ]);
    }

    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @return object
     * @desc index action 
     */
    public function actionIndex() {
        return ClinicQuestionnaires::getClinicQuestionnaires(Yii::$app->user->id);
    }

    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @return object
     * @desc create action 
     */
    public function actionCreate() {
        $post = $this->requestParams;
        $result = ClinicQuestionnaires::createClinicQuestionnaire($post);
        return $result;
    }
    
    public function actionQuestionnaireList(){
        $post = $this->requestParams;
        return \api\models\ClinicQuestionnaires::getQuestionnairesByClinicId($post['clinic_id']);
    }
    
    /**
     * @param $id 
     * @return array/object
     * @desc this function is used to get QuestionnaireAnswers
     */
    public function actionQuestionnaireAnswer() {
        return \common\models\PatientCartQuestionnaire::QuestionnaireAnswers();
    }

}
