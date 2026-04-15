<?php
namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use common\models\PatientAppointment;


class DailyAppointmentsController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => ['']
                    ],
        ]);
    }
        
    public function actionIndex() {
        //$data = $this->requestParams;
       return $result = PatientAppointment::getDailyAppointments();
        
    }


}
