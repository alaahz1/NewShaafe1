<?php

namespace api\modules\v1\controllers;

use yii;
use common\models\ReasonOfVisit;
use api\models\ClinicReasonsOfVisit;
use yii\helpers\ArrayHelper;


class ClinicReasonController extends \api\components\Controller {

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
        return clinicReasonsOfVisit::getReasonList($this->requestParams,$docId);
    }

    public function actionCreateReason() {       
        $post = $this->requestParams;
        $result = ClinicReasonsOfVisit::createClinicReasons($post);
        return $result;
    }

    public function actionDeleteReason($id) {
        return \api\models\ClinicReasonsOfVisit::deleteCLinicVisitReason($id);
    }
    
    public function actionCheckClinicHaveReason(){
        return clinicReasonsOfVisit::checkClinicReason($this->requestParams);
    }
    
    public function actionReasonOfVisit(){
        return \common\models\ClinicReasonOfVisit::findReasonsByAttr($this->requestParams);
    }
    

}
