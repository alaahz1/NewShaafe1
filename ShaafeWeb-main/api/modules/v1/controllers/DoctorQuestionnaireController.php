<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use common\models\Questionnaire;
use common\models\DoctorQuestionnaire;

/**
 * @author Sudhir Pandey <sudhirp@neuronsolutions.com>
 * @desc DoctorQuestionnaire controller 
 */
class DoctorQuestionnaireController extends \api\components\Controller {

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
        $userId = Yii::$app->user->id;
        return \api\models\DoctorQuestionnaires::getDoctorsQuestionnaires($userId);
    }

    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @return object
     * @desc create action 
     */
    public function actionCreate() {
        $post = $this->requestParams;
        $result = \api\models\DoctorQuestionnaires::createDoctorQuestionnaire($post);
        return $result;
    }

}
