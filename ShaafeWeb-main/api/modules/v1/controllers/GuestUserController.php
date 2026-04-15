<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use common\models\base\County;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
use api\models\Doctors;
use api\models\Discharge;
use api\models\Appointment;
use common\models\WhiteBoardImage;
use api\components\Utility;
use common\models\PatientAppointmentInvitee;
use api\models\GuestUser;

/**
 * @author Sudhir Pandey <sudhirp@neuronsolutions.com>
 * @desc guest user controller 
 */
class GuestUserController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => ['get-appointment','guest-detail']
                    ],
        ]);
    }

    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @return array/object
     * @desc index action 
     */
    public function actionIndex() {
        $data = $this->requestParams;
        //return Doctors::getDoctorList($data);
        return array();
    }

    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @return array/object
     * @desc view action 
     */
    public function actionView($id) {
        return Appointment::getAppointmentsById($id);
    }

    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @return array/object
     * @desc this function is used to get appointment details 
     */
    public function actionGetAppointment() {
        return GuestUser::getAppointmentDetail($this->requestParams);        
    }
    
    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @return array/object
     * @desc this function is used to get guest details 
     */
    public function actionGuestDetail() {
        return GuestUser::getGuestDetail($this->requestParams);        
    }
    
    

}
