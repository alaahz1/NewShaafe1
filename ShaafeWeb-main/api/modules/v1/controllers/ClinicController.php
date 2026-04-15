<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use common\models\base\County;
use yii\helpers\ArrayHelper;
use api\models\LoginForm;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
use api\models\Clinics;
use common\models\Clinic;
use api\models\Appointment;
use api\components\Utility;
use api\models\Validate;

/**
 * @descS clinic controller 
 */
class ClinicController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => ['country', 'get-active-clinic']
                    ],
                    'corsFilter' => [
                        'class' => \yii\filters\Cors::className(),
                        'only' => ['index'],
                        'cors' => [
                            // restrict access to domains:
                            'Origin' => ['*'],
                            'Access-Control-Request-Method' => ['POST', 'GET'],
                            'Access-Control-Allow-Credentials' => true,
                            'Access-Control-Max-Age' => 3600, // Cache (seconds)
                        ],
                    ],
                        //                    'access' => [
                        //                                    'class' => AccessControl::className(),
                        //                                    'rules' => [
                        ////                                        [
                        ////                                            'actions' => ['index','view'],
                        ////                                            'allow' => true,
                        ////                                            'roles' => ['yourRole1', 'yourRole2'],
                        ////                                        ],
                        //                                        [    // all the action are accessible to superadmin, admin and manager
                        //                                            'allow' => true,  
                        //                                            'roles' => ['@'],
                        //                                            'matchCallback' => function ($rule, $action) {
                        //                                                if(\yii::$app->user->identity->user_role == 'admin' || \yii::$app->user->identity->user_role == 'clinic' || \yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler'){
                        //                                                    return TRUE;
                        //                                                }                                                
                        //                                                return false;
                        //                                            }
                        //                                         ],   
                        //                                    ],
                        //                                ],    
        ]);
    }

    #-
    /**
     * @return object
     * @descS index action   
     */

    public function actionIndex() {
        $data = $this->requestParams;
        return Clinics::getClinicList($data);
    }

    /**
     * @return object
     * @descS create action   
     */
    public function actionCreate() {
        $post = $this->requestFormData;
        $clinic = new Clinics();
        return $clinic->createClinic($post);
    }

    /**
     * @param $id
     * @return object
     * @descS update action   
     */
    public function actionUpdate($id) {
        if (Validate::permissionToUpdateClinic($id)) {
            $post = $this->requestFormData;
            $clinic = new Clinics();
            return $clinic->UpdateClinicDetails($id, $post);
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * @param $id
     * @return object
     * @descS Delete action   
     */
    public function actionDelete($id) {
        if (Validate::permissionToDeleteClinicAndClinicAdmin()) {
            return Clinics::deleteClinic($id);
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * @param $id
     * @return object
     * @descS View action   
     */
    public function actionView($id) {
        if (\yii::$app->user->identity->user_role == 'admin' || \yii::$app->user->identity->user_role == 'clinic' || \yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler') {
            if (Validate::permissionByClinicId($id)) {
                return Clinics::getClinicById($id);
            } else {
                return Utility::apiError('403', 'invalid_user_access');
            }
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * @return object
     * @descS this function is used to get schedule of clinic's doctor    
     */
    public function actionDoctorListHasSchedule() {
        $data = $this->requestParams;
        return \api\models\DoctorSchedules::getDoctorListHasSchedule($data);
    }

    /**
     * @return boolean
     * @descS this function is used to check phone number     
     */
    public function actionCheckPhoneNumber() {
        $post = $this->requestParams;
        $key = yii::$app->params['encrypt_key'];
        if (!empty($post['userId'])) {
            $clinic = \common\models\Clinic::find()->select('user_id')->where(['id' => $post['userId']])->one();
            $userData = \common\models\User::find()
                    ->select(['phone_number' => 'CAST(IFNULL(AES_DECRYPT(phone_number, "' . $key . '"),phone_number) AS CHAR(20))'])
                    ->where('status!=:status and id!=:id', ['status' => 'deleted', 'id' => $clinic['user_id']])
                    ->andFilterHaving(['=', 'phone_number', $post['phone_number']])
                    ->all();
        } else {
            $userData = \common\models\User::find()
                    ->select(['phone_number' => 'CAST(IFNULL(AES_DECRYPT(phone_number, "' . $key . '"),phone_number) AS CHAR(20))'])
                    ->where('status!=:status', ['status' => 'deleted'])
                    ->andFilterHaving(['=', 'phone_number', $post['phone_number']])
                    ->all();
        }
        $exist = (count($userData)) ? true : false;
        return $exist;
    }

    /**
     * @return boolean
     * @descS this function is used to check phone number     
     */
    public function actionCheckClinicId() {
        $post = $this->requestParams;
        if (!empty($post['clinicId'])) {
            $clinic = \common\models\Clinic::find()->where(['clinic_id' => $post['clinicId']])->all();
        }
        $exist = (isset($clinic) && count($clinic)) ? true : false;
        return $exist;
    }

    #-
    /**
     * @return object
     * @descS this function is used to check phone number     
     */

    public function actionDoctorScheduleAppointment() {
        $data = Yii::$app->request->get();
        return Appointment::getSlotAppointment($data);
    }

    /**
     * @param $id 
     * @return object
     * @descS this function is used to get patient list     
     */
    public function actionPatientList($id) {
        if (\yii::$app->user->identity->user_role == 'admin' || \yii::$app->user->identity->user_role == 'clinic' || \yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler') {
            if (Validate::permissionByClinicId($id)) {
                return \api\models\Patients::getPatientsList(array(), $id, true);
            } else {
                return Utility::apiError('403', 'invalid_user_access');
            }
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * This function will check limit when clinic add new doctor 
     * @param logged in clinic id  
     * @return false || data
     * if return data it will able to add new doctor else cant add new doctor
     */
    public function actionCheckDoctorLimit() {
        $post = $this->requestParams;
        return $model = \common\models\Clinic::doctorLimit($post);
    }

    /**
     * Function will use by admin for update clinic password in the system 
     * @param type $id the user id which password will update 
     * @return boolean true||false 
     */
    public function actionUpdatePassword($id) {
        $post = $this->requestParams;
        if (\yii::$app->user->identity->user_role == 'admin' || \yii::$app->user->identity->user_role == 'clinic' || \yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler') {
            if (Validate::permissionByClinicId($id)) {
                $clinic = \common\models\Clinic::findOne(['id' => $id]);
                $userModel = new \common\models\User();
                $user = $userModel->adminChangePassword($clinic->user->id, $post);
                if ($user) {
                    return true;
                }
                return false;
            } else {
                return Utility::apiError('403', 'invalid_user_access');
            }
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * @return object
     * @descS this function is used to review status     
     */
    public function actionReviewStatus() {
        $queryParams = $this->requestParams;
        if (isset($queryParams['clinic_id']) && isset($queryParams['is_reviewed'])) {
            return Clinics::reviewStatus($queryParams);
        } else {
            return Utility::apiResponseError('invalid_user_access');
        }
    }

    /**
     * @desc function use to get emr link of clinic 
     * @param  id clinic id from param
     */
    public function actionGetEmrLink() {
        $queryParams = $this->requestParams;
        return Clinics::getEmrLink($queryParams['clinicId']);
    }

    /**
     * @desc function use to get e-priscribe link of clinic 
     * @param  id clinic id from param
     */
    public function actionGetEPriscribeLink() {
        $queryParams = $this->requestParams;
        return Clinics::getEPriscribeLink($queryParams['clinicId']);
    }

    /**
     * @return object
     * @descA function use to get e-priscribe link of clinic 
     */
    public function actionGetEprescribeLink() {
        $queryParams = $this->requestParams;
        return Clinics::getEprescribeLink($queryParams['clinicId']);
    }

    /**
     * @return object
     * @descS To view clinic has enabled or disabled review & ratings for patient
     */
    public function actionIsReviewed($id) {
        return Clinics::isReviewed($id);
    }

    /**
     * @return object
     * @descS this function is used to get doctor list 
     */
    public function actionDoctorList() {
        $data = Yii::$app->request->get();
        if (\yii::$app->user->identity->user_role == 'admin' || \yii::$app->user->identity->user_role == 'clinic' || \yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler') {
            if (Validate::permissionByClinicId($data['clinic_id'])) {
                return Clinics::getDoctorList($data);
            } else {
                return Utility::apiError('403', 'invalid_user_access');
            }
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * @return object
     * @descA this function is used to get doctor list 
     */
    public function actionGetClinicTools() {
        $queryParams = $this->requestParams;
        return Clinics::getClinicTools($queryParams['clinicId']);
    }

    /**
     * @return mixed array
     * @descA function use to fetch clinic payment details
     * @call 
     *       1. when patient book appointment from client end,
     */
    public function actionClinicPaymentMethod($id) {
        $queryParams = $this->requestParams;
        if (Validate::permissionToClinicPaymentMethod($id)) {
            return Clinic::getClinicPaymentMethod($id);
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * @return boolean
     * @descH function use upload clinic logo and image
     * @call by admin to set clinc logo and image
     */
    public function actionSetting() {

        $post = \yii::$app->request->post();
        $clinicLogo = UploadedFile::getInstanceByName('clinic_logo');
        $clinicImage = UploadedFile::getInstanceByName('clinic_image');
        if (!empty($clinicLogo)) {
            $uploadPath = '../../app/assets/images/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            $clinicLogo->saveAs($uploadPath . $post['name'] . '-' . 'logo' . '.' . $clinicLogo->extension);
        }
        if (!empty($clinicImage)) {
            $uploadPath = '../../app/assets/images/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            $clinicImage->saveAs($uploadPath . $post['name'] . '.' . $clinicImage->extension);
        }
    }

    /**
     * @desc fetch doctor schedule with appointment 
     */
    public function actionDoctorAppointmentSchedule() {
        $post = $this->requestParams;
        return \api\models\DoctorSchedules::getAppointmentSchedulesClinic($post);
    }

    /**
     * @descH below funtions (actionWaitingRoomSettings , actionUploadWaitingRoomFile , actionDeleteWaitingRoomFile, actionSaveEmbedUrl) are manage clinic waiting rooms files
     * @return type
     */
    public function actionWaitingRoomSettings() {
        return \api\models\ClinicWaitingRoom::getWaitingRoomSettings($this->requestParams);
    }

    public function actionUploadWaitingRoomFile() {
        return \api\models\ClinicWaitingRoom::uploadWaitingRoomFile($this->requestFormData);
    }

    public function actionDeleteWaitingRoomFile($id) {
        return \api\models\ClinicWaitingRoom::deleteWaitingRoomFile($id);
    }

    public function actionSaveEmbedUrl() {
        return $res = \api\models\ClinicWaitingRoom::saveEmbedUrl($this->requestParams);
    }

    public function actionClinicInfoForCart() {
        $post = $this->requestParams;
        $clinic = Clinic::find()->where(['id' => $post['clinic_id']])->one();
        $array = [];
        if (!empty($clinic)) {
            $array = $clinic;
        }
        return $array;
    }

    /**
     * @descH fun() will check whether is any clinic has add cart authority or not
     * fun() will be call by iether admin and clinic
     * @return boolean
     */
    public function actionIsAnyClinicHasAuthForCart() {
        return Clinic::isAnyClinicHasAuthForCart();
    }

    public function actionClinicFees($id) {
        if (\yii::$app->user->identity->user_role == 'admin' || \yii::$app->user->identity->user_role == 'clinic' || \yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler') {
            if (Validate::permissionByClinicId($id)) {
                return Clinic::clinicFees($id);
            } else {
                return Utility::apiError('403', 'invalid_user_access');
            }
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * @return array/object 
     * @desc this function is used to change status 
     */
    public function actionChangeStatus() {
        $post = $this->requestParams;
        return Clinic::changeStatus($post);
    }

    /**
     * @return array/object 
     * @desc this function is used to change status 
     */
    public function actionCheckDoctorExist() {
        $post = $this->requestParams;
        return Clinic::checkDoctorExistInClinic($post);
    }

}
