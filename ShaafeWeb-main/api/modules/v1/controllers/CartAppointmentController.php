<?php

namespace api\modules\v1\controllers;

use yii;
use yii\helpers\ArrayHelper;
use api\models\CartAppointment;

class CartAppointmentController extends \api\components\Controller {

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

    /**
     * @desc get doctor's cart appointmets
     */
    public function actionGetDoctorCartApmt() {
        return CartAppointment::getDoctorCartApmts($this->requestParams);
    }

    /**
     * @accept cart request 
     */
    public function actionAcceptCartRequest() {
        $params = $this->requestParams;
        return CartAppointment::acceptCartRequest($params);
    }

    /**
     * fun() only for urgent care appointment
     * save user role who is entering into the waiting room
     * @param type appointment id
     * @return boolean
     */
    public function actionCartEnteredBy() {
       return  \common\models\PatientAppointment::cartEnteredBy($this->requestParams);
    }

}
