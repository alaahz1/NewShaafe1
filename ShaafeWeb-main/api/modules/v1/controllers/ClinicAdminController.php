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
use api\models\Appointment;
use api\components\Utility;
use common\models\User;
use common\models\ClinicAdmin;
use api\models\Validate;

/**
 * @author Sudhir Pandey <sudhirp@neuronsolutions.com>
 * @desc clinic admin controller 
 */
class ClinicAdminController extends \api\components\Controller {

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
    
    #-
    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @return object
     * @desc index action 
     */
    public function actionIndex() {
        $data = $this->requestParams;
        if(Validate::permissionToAccessCA()){
            return clinicAdmin::getClinicAdminListMutipleClinic($data);
        }else{
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    #-
    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @return object
     * @desc create action
     */
    public function actionCreate() {
        $post = $this->requestParams;
        if(Validate::permissionToAccessCA()){
            return $clinicAdmin = ClinicAdmin::createClinicAdmin($post);
        }else{
            return Utility::apiError('403', 'invalid_user_access');
        }
        
    }
    
    #-
    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @param $id 
     * @return object
     * @desc update action
     */
    public function actionUpdate($id) {

        if(Validate::permissionToUpdateClinicAdmin($id)){
            $post = $this->requestParams;
            return ClinicAdmin::UpdateClinicAdmin($id, $post);
        }else{
            return Utility::apiError('403', 'invalid_user_access');
        }

        
    }

    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @param $id 
     * @return object
     * @desc Delete action
     */
    public function actionDelete($id) {
        if(Validate::permissionToDeleteClinicAndClinicAdmin()){
            return ClinicAdmin::deleteClinicAdminUser($id);
        }else{
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @param $id 
     * @return object
     * @desc View action
     */
    public function actionView($id) {
        // return ClinicAdmin::getClinicAdminById($id);
        if(Validate::permissionToAccessCA()){
            return ClinicAdmin::getClinicAdminByUserId($id);
        }else{
            return Utility::apiError('403', 'invalid_user_access');
        }
    }
    
    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @return object
     * @desc CheckPhoneNumber action
     */
    public function actionCheckPhoneNumber() {
        $post = $this->requestParams;
        $key = yii::$app->params['encrypt_key'];
        if (!empty($post['userId'])) {
            $userData = \common\models\User::find()
                    ->select(['phone_number' => 'CAST(IFNULL(AES_DECRYPT(phone_number, "'.$key.'"),phone_number) AS CHAR(20))'])
                    ->where('status!=:status and id!=:id', ['status' => 'deleted', 'id' => $post['userId']])
                    ->andFilterHaving(['=', 'phone_number', $post['phone_number']])
                    ->all();                    
        }else {
            $userData = \common\models\User::find()
                    ->select(['phone_number' => 'CAST(IFNULL(AES_DECRYPT(phone_number, "'.$key.'"),phone_number) AS CHAR(20))'])
                    ->where('status!=:status', ['status' => 'deleted'])
                    ->andFilterHaving(['=', 'phone_number', $post['phone_number']])
                    ->all();
        }
        $exist = (count($userData)) ? true : false;
        return $exist;
    }
    
    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @param type $id the user id which password will update 
     * @return boolean true||false 
     * @desc Function will use by admin for update clinic password in the system 
     */
    public function actionUpdatePassword($id) {
        $post = $this->requestParams;
        if(Validate::permissionToAccessCA()){
            $clinicAdmin = ClinicAdmin::findOne(['user_id'=>$id]);
            $userModel = new \common\models\User();
            $user = $userModel->adminChangePassword($clinicAdmin->user->id,$post);
            if($user) {
                return true;
            }
            return false;
        }else{
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * @return Object 
     * @descS this function is used to get scheduler's clinic
     */
    public function actionGetSchedulerClinics(){
        $user_id = Yii::$app->user->id;
        return Clinics::getSchedulerClinics($user_id,$this->requestParams);
    }


    /**
     * @return Object 
     * @descS this function is used to get scheduler's clinic list with pagination 
     */
    public function actionGetSchClinicList(){
        $data = $this->requestParams;
        $user_id = Yii::$app->user->id;
        $data['sch_user_id'] = $user_id;
        return Clinics::getClinicListQuery($data);
    }
    
    /**
     * @return Object 
     * @desc this function is used to get doctors of scheduler's clinic
     */
    public function actionGetSchedulerClinicDoctor(){
        $queryParams = $this->requestParams;        
        if(\yii::$app->user->identity->user_role == 'admin' || \yii::$app->user->identity->user_role == 'clinic' || \yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler'){
            if(Validate::permissionByClinicId($queryParams['clinic_id'])){ 
                    return Clinics::getSchedulerClinicsDoctor($queryParams);
            }else{
                return Utility::apiError('403', 'invalid_user_access');
            }
        }else{
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * @param $clinic_id
     * @return Object 
     * @desc this function is used to get appointment of clinic by month 
     */
    public function actionAppointmentsByMonthByClinic($clinic_id) {
        $queryParams = $this->requestParams; 
        if(empty($queryParams['from_date']) || empty($queryParams['to_date'])){
            return Utility::apiError('201', 'request_parameter_empty');
        }         
        if(\yii::$app->user->identity->user_role == 'admin' || \yii::$app->user->identity->user_role == 'clinic' || \yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler'){
            if(Validate::permissionByClinicId($queryParams['clinic_id'])){ 
                return Appointment::getAppointmentsByMonthByClinic($clinic_id, $queryParams);
                }else{
                return Utility::apiError('403', 'invalid_user_access');
            }
        }else{
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * @return Object 
     * @desc this function is used to get appointment of clinic by date range  
     */
    public function actionAppointmentsDateRangeByClinic() {
        $queryParams = $this->requestParams;          
        if(\yii::$app->user->identity->user_role == 'clinic' || \yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler'){

            $queryParams['group_by_date'] = true;
            $status = ["'pending'"];
            $queryParams['status'] = implode(',', $status);
            return Appointment::getAppointmentsDateRangeByClinicAdmin($queryParams);
        }else{
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * @return Object 
     * @desc this function is used to get appointment of clinic by date range  
     */
    public function actionAppointmentsDateByClinic() {
        $queryParams = $this->requestParams;          
        if(\yii::$app->user->identity->user_role == 'admin' || \yii::$app->user->identity->user_role == 'clinic' || \yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler'){
            $status = ["'pending'", "'accept'", "'entered'", "'approved'", "'completed'"];
            $queryParams['status'] = implode(',', $status);
            $queryParams['pagination'] = true;
            return Appointment::getAppointmentsDateByClinicAdmin($queryParams);
        }else{
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * @return Object 
     * @desc this function is used to get pending appointment of clinic by date range  
     */
    public function actionPendingAppointmentsDateByClinic() {
        $queryParams = $this->requestParams;          
        if(\yii::$app->user->identity->user_role == 'admin' || \yii::$app->user->identity->user_role == 'clinic' || \yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler'){
            $status = ["'pending'"];
            $queryParams['status'] = implode(',', $status);
            $queryParams['pagination'] = true;

            return Appointment::getAppointmentsDateByClinicAdmin($queryParams);
        }else{
            return Utility::apiError('403', 'invalid_user_access');
        }
    }


    /**
     * @return Object 
     * @desc this function is used to get accepted appointment of clinic by date range  
     */
    public function actionAcceptedAppointmentsDateByClinic() {
        $queryParams = $this->requestParams;          
        if(\yii::$app->user->identity->user_role == 'admin' || \yii::$app->user->identity->user_role == 'clinic' || \yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler'){
            $status = ["'accept'"];
            $queryParams['status'] = implode(',', $status);
            $queryParams['pagination'] = true;

            return Appointment::getAppointmentsDateByClinicAdmin($queryParams);
        }else{
            return Utility::apiError('403', 'invalid_user_access');
        }
    }
    
    /**
     * @descH fun() for make clinic favorite unfavorite 
     * fun() only for shedular and clinic admin
     * @return boolean 
     */
    public function actionMarkClinicFavUnfav() {
        $queryParams = $this->requestParams;          
        if(\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler'){
            return ClinicAdmin::markClinicFavUnfav($queryParams,  \yii::$app->user->id);
        }else{
            return Utility::apiError('403', 'invalid_user_access');
        }
    }  
}
