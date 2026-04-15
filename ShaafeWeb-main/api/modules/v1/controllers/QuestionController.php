<?php

namespace api\modules\v1\controllers;

use yii;
use yii\helpers\ArrayHelper;
use api\models\Question;


class QuestionController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];
    
    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => []
                    ],
        ]);
    }

    public function actionIndex() {
        return Question::getQuestionList($this->requestParams);
    }
    
    public function actionCreate() {
        $post = $this->requestParams;
        return Question::crateQuestion($post);
    }
    
    public function actionUpdate($id) {
        $post = $this->requestParams;
        return Question::updateQuestion($id,$post);
     }

    public function actionDelete($id) {
        return Question::deleteQuestion($id);
    }

    public function actionView($id) {
        return Question::getQuestion($id);
    }
    
    public function actionUpdateSurveyLink() {
        $post = $this->requestParams;
        return Question::updateSurveyLink($post);
    }
    
    public function actionSurveyData() {
        return Question::getSurveyData();
    }
   
}
