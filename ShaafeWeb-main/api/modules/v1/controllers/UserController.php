<?php

namespace api\modules\v1\controllers;

use yii;
//use common\models\base\User;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use api\models\Validate;
use common\models\User;
use common\models\DoctorSchedule;
use api\components\Utility;
use common\models\Doctor;

class UserController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => ['check-email', 'check-username', 'shaafe-doctor-schedule', 'doctor-profile', 'shaafe-american-doctor-schedule', 'schedule-by-doctor']
                    ],
        ]);
    }

    public function actionCheckEmail() {
        $post = $this->requestParams;
        if (!empty($post['userId'])) {
            $userData = User::find()->where('email =:email and status!=:status and id!=:id and user_role!=:user_role and user_role!=:user_role_chat', ['email' => $post['email'], 'status' => 'deleted', 'id' => $post['userId'], 'user_role' => 'guest', 'user_role_chat' => 'chat_guest'])->all();
        } else {
            $userData = User::find()->where('email =:email and status!=:status and user_role!=:user_role and user_role!=:user_role_chat', ['email' => $post['email'], 'status' => 'deleted', 'user_role' => 'guest', 'user_role_chat' => 'chat_guest'])->all();
        }

        $exist = (count($userData)) ? true : false;
        return $exist;
    }

    public function actionCheckUsername() {
        $post = $this->requestParams;
        $userData = User::find()->where('username =:username and status!=:status', ['username' => $post['username'], 'status' => 'deleted'])->all();
        $exist = (count($userData)) ? true : false;
        return $exist;
    }

    /*
     * this function will use for set message alert on alternate number or phone number
     * only for patient 
     */

    public function actionUpdateMessageAlert() {
        $post = $this->requestParams;
        return User::updateMessageAlert(\Yii::$app->user->id, $post);
    }

    /*
     * This function is used to save email and sms alert settings in profile settings page
     */

    public function actionReceiveAlert() {
        $post = $this->requestParams;
        return User::saveAlert(\Yii::$app->user->id, $post);
    }

    /*
     * get email and sms settings details 
     */

    public function actionEmailSmsSettings() {
        return User::getAlertSettings(\Yii::$app->user->id);
    }

    /**
     * @desc function use to matching the app and local time with server's time
     * @since 02-05-18 
     */
    public function actionMatchServerTime() {
        $post = $this->requestFormData;
        return Validate::matchServerTime($post);
    }

    /**
     * Get shafe doctor schedule
     * @return type
     */
    public function actionShaafeDoctorSchedule() {
        $request = $this->requestParams;
        if (!isset($request['date'])) {
            return Utility::apiError('201', 'request_parameter_empty');
        }
        if (!isset($request['day'])) {
            $request['day'] = date('w', strtotime($request['date']));
        }
        if (isset($request['doctor_id']) && isset($request['day'])) {
            return DoctorSchedule::getShaafeDoctorScheduel($request);
        } else {
            return Utility::apiError('201', 'request_parameter_empty');
        }
    }

    /**
     * Get shafe doctor schedule
     * @return type
     */
    public function actionShaafeAmericanDoctorSchedule() {
        $request = $this->requestParams;
        if (!isset($request['date'])) {
            return Utility::apiError('201', 'request_parameter_empty');
        }
        if (!isset($request['day'])) {
            $request['day'] = date('w', strtotime($request['date']));
        }
        if (isset($request['doctor_id']) && isset($request['day'])) {
            return DoctorSchedule::getShaafeAmericanDoctorScheduel($request);
        } else {
            return Utility::apiError('201', 'request_parameter_empty');
        }
    }

    /**
     * Get doctor profile
     * @param type $id
     * @return type
     */
    public function actionDoctorProfile($id) {
        $post=  $this->requestParams;
        return Doctor::doctorDetailByIdAndClinic($id, $post['clinic']);
    }

    /**
     * @return array/object
     * @desc this function is used get doctor schedule  
     */
    public function actionScheduleByDoctor() {
        $request = $this->requestParams;
        if (!isset($request['date'])) {
            return Utility::apiError('201', 'request_parameter_empty');
        }
        if (!isset($request['day'])) {
            $request['day'] = date('w', strtotime($request['date']));
        }
        if (isset($request['doctor_id']) && isset($request['day'])) {
            $user_id = '';
            if ($request['clinic'] === 'american-clinic') {
                $clinic = Utility::getDefaultAmericanClinic();
            } else {
                $clinic = Utility::getDefaultClinic();
            }
            $request['clinic_id'] = $clinic->id;
            return \api\models\DoctorSchedules::getDoctorScheduleByDoctor($user_id, $request);
        } else {
            return Utility::apiError('201', 'request_parameter_empty');
        }
    }

}
