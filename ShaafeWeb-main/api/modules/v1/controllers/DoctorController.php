<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use common\models\base\County;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
use api\models\Doctors;
use common\models\DoctorReasonOfVisit;
use api\models\Appointment;
use api\models\Reviews;
use api\components\Utility;
use common\models\UserPrivileges;
use common\models\PatientAppointment;
use api\models\Validate;

/**
 * @desc doctor controller 
 */
class DoctorController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => ['check-medical-licence-number', 'shaafe-doctors','shaafe-american-doctors']
                    ],
        ]);
    }

    /**
     * 
     * @return object
     * @desc index action 
     */
    #validate in function getdoctorlist according to role.
    public function actionIndex() {
        $data = $this->requestParams;
        return Doctors::getDoctorList($data);
    }

    /**
     * 
     * @return object
     * @desc create action 
     */
    public function actionCreate() {
        
        $post = $this->requestFormData;
        $doctor = new Doctors();
        return $doctor->crateDoctor($post);
    }

    #- 
    /**
     * 
     * @param $id
     * @return object
     * @desc create action 
     */

    public function actionDelete($id) {
        if (Validate::permissionToDeleteDoctor($id)) {
            return Doctors::deleteDoctor($id);
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * 
     * @param $id
     * @return objects
     * @desc view action 
     */
    public function actionView($id) {
        return Doctors::getDoctorById($id);
    }

    /**
     * 
     * @param $id
     * @return object
     * @desc update action 
     */
    public function actionUpdate($id) {
        if (Validate::permissionToUpdateDoctor($id)) {
            $post = $this->requestFormData;
            return Doctors::updateDoctor($id, $post);
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * 
     * @return object
     * @desc this function is used to get clinic list pagination   
     */
    public function actionClinicList() {
        $data = $this->requestParams;
        return Doctors::getClinicList($data);
    }

    /**
     * 
     * @return object
     * @desc this function is used to get clinic list  
     */
    public function actionClinicListApi() {
        $data = $this->requestParams;
        return Doctors::getClinicListApi($data);
    }

    /**
     * 
     * @return object
     * @desc this function is used to insert doctors via csv upload  
     */
    public function actionUploadCsv() {
        $csv_array = Array();
        $file = UploadedFile::getInstanceByName('csv_file');
        return Doctors::importCsv($file);
    }

    /**
     * 
     * @return object
     * @desc this function is used to insert doctors via csv upload  
     */
    public function actionActiveDays($id) {
        return Doctors::getActiveDays($id);
    }

    public function actionWaitingRoomSettings() {
        return \api\models\DoctorWaitingRoom::getWaitingRoomSettings($this->requestParams);
    }

    public function actionDeleteWaitingRoomFile($id) {
        return \api\models\DoctorWaitingRoom::deleteWaitingRoomFile($id);
    }

    public function actionUploadWaitingRoomFile() {
        return \api\models\DoctorWaitingRoom::uploadWaitingRoomFile($this->requestFormData);
    }

    public function actionSaveEmbedUrl() {
        return $res = \api\models\DoctorWaitingRoom::saveEmbedUrl($this->requestParams);
    }

    public function actionReasonOfVisit($id) {
        return DoctorReasonOfVisit::findReasonsByAttr(['doctor_id' => $id]);
    }

    public function actionQuestionnaireList($id) {
        return \api\models\DoctorQuestionnaires::getDoctorsQuestionnairesByDocId($id);
    }

    /**
     * 
     * @return boolean
     * @desc this function is used to check npi number   
     */
    public function actionCheckNpiNumber() {
        $post = $this->requestParams;
        if (!empty($post['doctor_id'])) {
            $userData = Doctors::find()->where('npi_number =:npi_number AND id !=:id AND status!=:status', ['npi_number' => $post['npi_number'], 'id' => $post['doctor_id'], 'status' => 'deleted'])->all();
        } else {
            $userData = Doctors::find()->where('npi_number =:npi_number AND status!=:status', ['npi_number' => $post['npi_number'], 'status' => 'deleted'])->all();
        }
        $exist = (count($userData)) ? true : false;
        return $exist;
    }

    /**
     * 
     * @return boolean
     * @desc this function is used to check npi number   
     */
    public function actionPastAppointments() {
        $queryParams = $this->requestParams;
        $user_id = Yii::$app->user->id;
        if (empty($queryParams['date'])) {
            return Utility::apiError('201', 'request_parameter_empty');
        }
        return Appointment::getPastAppointments(Yii::$app->user->identity, $queryParams);
    }

    /**
     * 
     * @return boolean
     * @desc this function is used to check phone number    
     */
    public function actionCheckPhoneNumber() {
        $key = yii::$app->params['encrypt_key'];
        $post = $this->requestParams;
        if (!empty($post['userId'])) {
            $patient = \common\models\Doctor::find()->select('user_id')->where(['id' => $post['userId']])->one();
            $userData = \common\models\User::find()
                    ->select(['phone_number' => 'CAST(IFNULL(AES_DECRYPT(phone_number, "' . $key . '"),phone_number) AS CHAR(20))'])
                    ->where('status!=:status and id!=:id', ['status' => 'deleted', 'id' => $patient['user_id']])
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
     * 
     * @return object
     * @desc this function is used to get appointment by month     
     */
    public function actionAppointmentsByMonth() {
        $queryParams = $this->requestParams;
        $user_id = Yii::$app->user->id;
        if (empty($queryParams['from_date']) || empty($queryParams['to_date'])) {
            return Utility::apiError('201', 'request_parameter_empty');
        }
        return Appointment::getAppointmentsByMonth($user_id, $queryParams);
    }

    public function actionAppointmentsByMonthCount() {
        $queryParams = $this->requestParams;
        $user_id = Yii::$app->user->id;
        if (empty($queryParams['from_date']) || empty($queryParams['to_date'])) {
            return Utility::apiError('201', 'request_parameter_empty');
        }
        return Appointment::getAppointmentsByMonthCount($user_id, $queryParams);
    }

    /**
     * 
     * @return object
     * @desc this function is used to get appointment by date      
     */
    public function actionAppointmentsByDate() {
        $queryParams = $this->requestParams;
        $user_id = Yii::$app->user->id;
        if (empty($queryParams['date'])) {
            return Utility::apiError('201', 'request_parameter_empty');
        }
        return Appointment::getAppointmentsByDate($user_id, $queryParams);
    }

    /**
     * 
     * @return object
     * @desc this function is used for review and rating       
     */
    public function actionReviewRatinges() {
        $queryParams = $this->requestParams;
        return Reviews::getDoctorReviews($queryParams);
    }

    /**
     * Function will use by admin for update doctor password in the system 
     * @param type $id the user id which password will update 
     * @return boolean true||false 
     */
    public function actionUpdatePassword($id) {
        $post = $this->requestParams;
        $doctor = \common\models\Doctor::findOne(['id' => $id]);
        $userModel = new \common\models\User();
        $user = $userModel->adminChangePassword($doctor->user->id, $post);
        if ($user) {
            return true;
        }
        return false;
    }

    /**
     * 
     * @return user_id
     * @desc this function is used to get doctor user_id       
     */
    public function actionGetDoctorUserId() {
        $post = $this->requestParams;
        $doctor = \common\models\Doctor::find()->byId($post['doctor_id'])->one();
        return $doctor['user_id'];
    }

    /**
     * 
     * @return object
     * @info For api only 
     * @desc Get patient's all pending appointments (Doctor side)
     */
    public function actionPendingAppointments() {
        $post = $this->requestParams;
        return PatientAppointment::getAllPendingAppointments($post);
    }

    /**
     * 
     * @return object
     * @info For api only 
     * @desc Get patient's all appointments except pending (Doctor side)
     */
    public function actionOtherAppointments() {
        $post = $this->requestParams;
        return PatientAppointment::getOtherAppointments($post);
    }

    /**
     * 
     * @return objcet
     * @info For api only
     * Get accepted appointments by date 
     */
    public function actionAcceptAppointmentsByDate() {
        $queryParams = $this->requestParams;
        $user_id = Yii::$app->user->id;
        if (empty($queryParams['date'])) {
            return Utility::apiError('201', 'request_parameter_empty');
        }
        return PatientAppointment::getAccetedAppointmentsByDate($user_id, $queryParams);
    }

    /**
     * 
     * @return object
     * @desc this function is used to get start time and end time        
     */
    public function actionStartEndTime() {
        return Doctors::getStartEndTime();
    }

    /**
     * 
     * @return object
     * @desc this function is used to get start time and end time        
     */
    public function actionUpdateOnlineStatus() {
        $post = $this->requestParams;
        $user_id = Yii::$app->user->id;
        $doctor = \common\models\Doctor::find()->byUserId($user_id)->one();
        return Doctors::updateDrOnlineStatus($doctor->id, $post['status']);
    }

    /**
     * 
     * @param  id doctor id from param
     * @desc function use to get doctor's clinic list who has e-priscribe 
     */
    public function actionGetDoctorClinicEPriscribe() {
        $queryParams = $this->requestParams;
        return Doctors::getDoctorClinicEPriscribe($queryParams['doctorId']);
    }

    /**
     * 
     * @param  id doctor id from param
     * @desc function use to get doctor's clinic list who has cc home  
     */
    public function actionGetDoctorClinicCcHome() {
        $queryParams = $this->requestParams;
        return Doctors::getDoctorClinicCcHome($queryParams['doctorId']);
    }

    /**
     * @author Harish Mahajan <harishm@neuronsolutions.com>
     * @param  post content doctor and patient id
     * @desc function use for make favorite or unfavorite a doctor by patient 
     */
    public function actionMakeFavorite() {
        $post = $this->requestParams;
        return \common\models\FavoriteDoctor::makeFavorite($post['doctor_id'], $post['patient_id']);
    }

    /**
     * 
     * @param  id doctor id from param
     * @desc function use to get doctor's clinic list who has cc home  
     */
    public function actionUploadResourceId() {
        $csv_array = Array();
        $file = UploadedFile::getInstanceByName('csv_file');
        return Doctors::importResourceId($file);
    }

    /**
     * 
     * @return object
     * @descA this action is used to get list of doctors to display list in chat module 
     */
    public function actionGetDoctorPatientClinic() {
        $data = $this->requestParams;
        return Doctors::getDoctorListPatientClinic($data);
    }

    /**
     * @descH funtion will use to take list of those doctors who's status is online 
     * @return list
     */
    public function actionDoctorsForCart() {
        $data = $this->requestParams;
        return Doctors::DoctorsForCart($data);
    }

    /**
     * - get doctor rx url
     */
    public function actionGetNewRxUrl() {
        $data = $this->requestParams;
        return \api\models\Eprescribe::getNewRxUrl($data);
    }

    public function actionDegrees() {
        return \common\models\Degrees::getDegrees();
    }

    public function actionTitles() {
        return \common\models\DoctorsTitle::getTitles();
    }

    /**
     * @descH get doctors all pending appointment (urgebt care and normal appointment as well)
     * @return count of both appointment (normal and urgentCare)
     */
    public function actionPendingAppointmentCount() {
        if (yii::$app->user->identity->user_role === 'doctor') {
            return PatientAppointment::doctorAllPendingApp($this->requestParams, yii::$app->user->id);
        }
        return Utility::apiError('201', 'invalid_user_access');
        ;
    }

    /**
     * @descH fun() will use to check clinic message permission of logged in user as doctor
     * Check clinic message permission
     * @return boolean 
     */
    public function actionMessagePermission() {
        return \common\models\Doctor::ckeckClinicMsgPermission(Yii::$app->user->id);
    }

    /**
     * 
     * @return boolean
     * @desc this function is used to check medical Number number   
     */
    public function actionCheckMedicalLicenceNumber() {
        $post = $this->requestParams;
        if (!empty($post['doctor_id'])) {
            $userData = \common\models\DoctorLicense::find()->where('medical_license_number =:medical_license_number AND id !=:id AND status!=:status', ['medical_license_number' => $post['medical_license_number'], 'id' => $post['doctor_id'], 'status' => 'deleted'])->all();
        } else {
            $userData = \common\models\DoctorLicense::find()->where('medical_license_number =:medical_license_number AND status!=:status', ['medical_license_number' => $post['medical_license_number'], 'status' => 'deleted'])->all();
        }
        $exist = (count($userData)) ? true : false;
        return $exist;
    }

    public function actionUploadSignature() {
        $post = $this->requestFormData;
        return \common\models\Doctor::uploadSignature($post);
    }
    
    /**
     * Get shaafe clinic doctors
     * @return type
     */
    public function actionShaafeDoctors() {
        return \common\models\Doctor::getShaafeDoctors($this->requestParams);
    }
    /**
     * Get shaafe clinic doctors
     * @return type
     */
    public function actionShaafeAmericanDoctors() {
        return \common\models\Doctor::getShaafeAmericanDoctors($this->requestParams);
    }

}
