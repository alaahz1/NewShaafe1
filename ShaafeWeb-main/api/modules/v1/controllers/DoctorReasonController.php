<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
//use api\models\LoginForm;
use yii\data\ActiveDataProvider;
use common\models\ReasonOfVisit;
use common\models\DoctorReasonOfVisit;

class DoctorReasonController extends \api\components\Controller {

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

    public function actionIndex() {
        $docId = \Yii::$app->user->id;
        return \api\models\DoctorReasonsOfVisit::getReasonList($this->requestParams,$docId);
    }

    public function actionCreate() {
        $post = $this->requestParams;
        $result = \api\models\DoctorReasonsOfVisit::createDoctorReasons($post);
        return $result;
    }

    public function actionDelete($id) {
        return \api\models\DoctorReasonsOfVisit::deleteDoctorVisitReason($id);
    }
    

}
