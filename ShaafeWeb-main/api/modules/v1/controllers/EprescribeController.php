<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;

use api\models\Eprescribe;

class EprescribeController extends \api\components\Controller {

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

    public function actionGetallEazyscriptPharmacies() {
        $params = $this->requestParams;
        return Eprescribe::getPharmacies($params);
    }

    public function actionGetPatientEazyscriptPharmacies() {
        $params = $this->requestParams;
        return Eprescribe::getPatientPharmaciesV2($params);
    } 
    public function actionAddPatientEazyscriptPharmacies() {
        $params = $this->requestParams;
        return Eprescribe::addPatientPharmaciesV2($params);
    }
    public function actionRemovePatientEazyscriptPharmacies() {
        $params = $this->requestParams;
        return Eprescribe::removePatientPharmaciesV2($params);
    }
     
    
}