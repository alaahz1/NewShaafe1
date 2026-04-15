<?php

namespace api\models;

use Yii;
use yii\base\Model;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
use api\components\Utility;
use common\models\Patient;
use common\models\DoctorClinics;
use common\models\Clinic;
use common\models\Doctor;
use common\models\ClinicAdmin;

/**
 * @desc class use to user permission  * 
 */
class Validate extends Model {
    /**
     * @param type $id -> Clinic Id (clinic table id)
     * @return boolean
     * @desc function use to get permission for admin,clinic,scheduler,clinic_admin by clinic Id 
     * @call ClinicController/actionPatientList , 
     */
    public static function permissionByClinicId($id){
        if(\yii::$app->user->identity->user_role == 'clinic'){
            $clinic = Clinic::find()->byUserId(\yii::$app->user->id)->one();
            if($clinic['id'] == $id){
                return true;
            }else{
                return false;
            }
        }
        if(\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler'){
            $res = \common\models\ClinicAdmin::find()->byUserId(\yii::$app->user->id)->byClinicId($id)->one();
            if(isset($res['id'])){
                return true;
            }else{
                return false;
            }
        }
        return true;
    }
    /**
    * @param type $appointment -> appointment detail array()
    * @return boolean
    * @desc function use to get permission for get appointment detial by clinic,clinic_admin,scheduler and related doctor,pateint 
    * @call AppointmentController/actionView ,AppointmentController/actionGetAppointment, 
    */   
    public static function getAppointmentValidUser($appointment){        
        if(\yii::$app->user->identity->user_role == 'patient'){
            $patient = \common\models\Patient::find()->byId($appointment['patient_id'])->one();  
            if(isset($patient['id'])){
                if(\yii::$app->user->id == $patient['user_id']){
                    return true;
                }else{
                    return false;
                }
            }else {
               return false; 
            }
        }
        return true;
    }
    /**
    * @return boolean
    * @desc function use to get permission to access clinic admin functions
    * @call clinicAdminController/actionCreate ,clinicAdminController/actionUpdate,clinicAdminController/actionIndex 
    */ 
    public static function permissionToAccessCA(){
        if(\yii::$app->user->identity->user_role != 'patient'){
            return true;
        }else{
            return false;
        }
    }
    
    /**
    * @return boolean
    * @desc function use to get permission to access patient list 
    * @call PatientController/actionindex 
    */ 
    public static function permissionToAccessPatient($data){
        if(\yii::$app->user->identity->user_role == 'admin'){
            return true;
        }
        if(\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler'){
            if (isset($data['clinic_id']) && $data['clinic_id'] != "") {
                $res = \common\models\ClinicAdmin::find()->byUserId(\yii::$app->user->id)->byClinicId($data['clinic_id'])->one();
                if(isset($res['id'])){
                    return true;
                }else{
                    return false;
                }
            }else{
                return false;
            }
           
        }
        if(\yii::$app->user->identity->user_role == 'patient' || \yii::$app->user->identity->user_role == 'doctor'){
            return false;
        }
        return true;
    }

    /**
    * @return boolean
    * @desc function use to get permission to detete patient 
    * @call PatientController/actionDelete 
    */ 
    public static function permissionToDeletePatient($patient_id){
        return self::accessToPatient($patient_id);
    }

    /**
    * @return boolean
    * @desc function use to get permission to update patient 
    * @call PatientController/actionUpdate 
    */ 
    public static function permissionToUpdatePatient($patient_id){
        if(\yii::$app->user->identity->user_role == 'patient'){
            $patientDetail = Patient::find()->byUserId(\yii::$app->user->id)->one();
            if (isset($patientDetail['id']) && $patientDetail['id'] == $patient_id) {
                return true;
            }else{
                return false;
            }
        }else{
            return self::accessToPatient($patient_id);
        }

    }

    /**
    * @return boolean
    * @desc function use to get permission to update and detete patient 
    */ 
    private static function accessToPatient($patient_id){
        if(\yii::$app->user->identity->user_role == 'admin'){
            return true;
        }
        if(\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler'){
            #fetch patient details to find patient's clinic id
            $patientDetail = Patient::find()->byId($patient_id)->one();
            if (isset($patientDetail->clinic_id) && $patientDetail->clinic_id != "") {
                $res = \common\models\ClinicAdmin::find()->byUserId(\yii::$app->user->id)->byClinicId($patientDetail->clinic_id)->one();
                if(isset($res['id'])){
                    return true;
                }else{
                    return false;
                }
            }else{
                return false;
            }
        }
        if(\yii::$app->user->identity->user_role == 'clinic'){
            $clinic = Clinic::find()->byUserId(\yii::$app->user->id)->one();
            $patientDetail = Patient::find()->byId($patient_id)->byClinicId($clinic['id'])->one();
            if(isset($patientDetail['clinic_id'])){
                return true;
            }else{
                return false;
            }
        }
        if(\yii::$app->user->identity->user_role == 'nurse'){
            $clinic = \common\models\NurseClinics::find()->byNurse(\yii::$app->user->id)->one();
            $patientDetail = Patient::find()->byId($patient_id)->byClinicId($clinic['clinic_id'])->one();
            if(isset($patientDetail['clinic_id'])){
                return true;
            }else{
                return false;
            }
        }
        if(\yii::$app->user->identity->user_role == 'patient' || \yii::$app->user->identity->user_role == 'doctor'){
            return false;
        }

        
        return false;
    } 


    /**
    * @return boolean
    * @desc function use to get permission to detete doctor 
    * @call DoctorController/actionDelete 
    */ 
    public static function permissionToDeleteDoctor($doctor_id){
        return self::accessToDoctor($doctor_id);
    }
    /**
    * @return boolean
    * @desc function use to get permission to update doctor 
    * @call DoctorController/actionUpdate 
    */ 
    public static function permissionToUpdateDoctor($doctor_id){
        if(\yii::$app->user->identity->user_role == 'doctor'){
            $doctorDetail = Doctor::find()->byUserId(\yii::$app->user->id)->one();
            if (isset($doctorDetail['id']) && $doctorDetail['id'] == $doctor_id) {
                return true;
            }else{
                return false;
            }
        }else{

            return self::accessToDoctor($doctor_id);
        }
    }

    /**
    * @return boolean
    * @desc function use to get permission to update and detete doctor  
    */ 
    private static function accessToDoctor($doctor_id){
        if(\yii::$app->user->identity->user_role == 'admin'){
            return true;
        }
        if(\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler'){
            #fetch patient details to find patient's clinic id
            $doctorClinics = DoctorClinics::find()->findByDoctorId($doctor_id)->all();
            foreach($doctorClinics as $doctorClinic){
                if (isset($doctorClinic->clinic_id) && $doctorClinic->clinic_id != "") {
                    $res = \common\models\ClinicAdmin::find()->byUserId(\yii::$app->user->id)->byClinicId($doctorClinic->clinic_id)->one();
                    if(isset($res['id'])){
                        return true;
                    }   
                }
            }
        }

        if(\yii::$app->user->identity->user_role == 'clinic'){
            $clinic = Clinic::find()->byUserId(\yii::$app->user->id)->one();
            $doctorClinic = DoctorClinics::find()->findByDoctorId($doctor_id)->byClinicId($clinic['id'])->one();
            if(isset($doctorClinic['id'])){
                return true;
            }else{
                return false;
            }
        }

        
        if(\yii::$app->user->identity->user_role == 'patient' || \yii::$app->user->identity->user_role == 'doctor'){
            return false;
        }
        return false;
    }


   /**
    * @return boolean
    * @desc function use to get permission to detete clinic and clinic_admin
    * @call ClinicController/actionDelete, ClinicAdminController/actionDelete, 
    */ 
    public static function permissionToDeleteClinicAndClinicAdmin(){
        return self::accessToClinicAndClinicAdmin();
    }

    /**
    * @return boolean
    * @desc function use to get permission to update clinic_admin 
    * @call ClinicAdminController/actionUpdate 
    */ 
    public static function permissionToUpdateClinicAdmin($clinic_admin_id){
        if(\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler'){
            $clinicAdminDetails = ClinicAdmin::find()->byUserId(\yii::$app->user->id)->one();
            if($clinicAdminDetails['id'] == $clinic_admin_id){
                return true;
            }else{
                return false;
            }
        }else{
            return self::accessToClinicAndClinicAdmin();
        }
    }

    /**
    * @return boolean
    * @desc function use to get permission to update clinic 
    * @call ClinicController/actionUpdate 
    */ 
    public static function permissionToUpdateClinic($clinic_id){
        if(\yii::$app->user->identity->user_role == 'clinic'){
            $clinicDetails = Clinic::find()->byUserId(\yii::$app->user->id)->one();
            if($clinicDetails['id'] == $clinic_id){
                return true;
            }else{
                return false;
            }
        }else{
            return self::accessToClinicAndClinicAdmin();
        }
    }

    /**
    * @return boolean
    * @desc function use to get permission to update and detete clinic  
    */
    private static function accessToClinicAndClinicAdmin(){
        if(\yii::$app->user->identity->user_role == 'admin'){
            return true;
        }else{
            return false;
        }
    }

    /**
    * @return boolean
    * @desc function use to get permission to access clinic payment method 
    * @call ClinicController/actionClinicPaymentMethod 
    */ 
    public static function permissionToClinicPaymentMethod($clinic_id){
        return self::accessToClinicPaymentMethod($clinic_id);
    }

    /**
    * @return boolean
    * @desc function use to get permission to access clinic payment method  
    */
    private static function accessToClinicPaymentMethod($clinic_id){
        if(\yii::$app->user->identity->user_role == 'admin'){
            return true;
        }
        if(\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler'){
            if (isset($clinic_id) && $clinic_id != "") {
                $res = \common\models\ClinicAdmin::find()->byUserId(\yii::$app->user->id)->byClinicId($clinic_id)->one();
                if(isset($res['id'])){
                    return true;
                }else{
                    return false;
                }
            }else{
                return false;
            }
           
        }
        if(\yii::$app->user->identity->user_role == 'doctor'){
            return false;
        }
        
        if(\yii::$app->user->identity->user_role == 'clinic'){
            $clinicInfo = Clinic::find()->byId($clinic_id)->one();
            if (isset($clinicInfo['user_id']) && $clinicInfo['user_id'] == \yii::$app->user->id) {
                return true;
            }else{
                return false;
            }
        }
        
        if(\yii::$app->user->identity->user_role == 'patient'){
            $patientDetail = Patient::find()->byUserId(\yii::$app->user->id)->one();
            if (isset($patientDetail['clinic_id']) && $patientDetail['clinic_id'] == $clinic_id) {
                return true;
            }else{
                return false;
            }
        }
        if(\yii::$app->user->identity->user_role == 'nurse'){
            $nurseDetail = \common\models\NurseClinics::find()->byNurse(\yii::$app->user->id)->one();
            if (isset($nurseDetail['clinic_id']) && $nurseDetail['clinic_id'] == $clinic_id) {
                return true;
            }else{
                return false;
            }
        }
        return false;
    }
    
    /**
    * @return boolean
    * @desc function use to matching the app and local time with server's time
    */
    public static function matchServerTime($post){
       if(isset($post['datetime']) && isset($post['timezone'])){
            $server_utc_time = date('Y-m-d H:i',strtotime(Utility::getCurrentTimeZone('UTC')));
            $toTz = 'UTC';
            $fromTz = $post['timezone'];
            $system_utc_time = date('Y-m-d H:i', strtotime(Utility::converToTz($post['datetime'], $toTz, $fromTz)));
            if(strtotime($server_utc_time) === strtotime($system_utc_time)){
                return true;
            }else{
               return Utility::apiError('201', 'invalid_time');
            }           
        }
        return Utility::apiError('201', 'invalid_params');
    }
    
    


}
