<?php
 
namespace console\controllers;
 
use yii;
use yii\console\Controller;

use common\models\eazyscripts\EazyScripts;
use common\models\Patient;
use common\models\Doctor;
use common\models\Clinic;
use common\models\EasyScriptEprescribe;

use api\components\Utility;
use console\components\CmdLogger;

use console\components\CmdUtility;

 
/**
 * CmdUsersController
 */
class EasyScriptController extends Controller {
    
    public function actionIndex() {
        echo "cron service runnning"."\n";
    }

    public function actionAddPatient($patient_id){
        $patient = Patient::find()->byId($patient_id)->one();
        if(isset($patient['id'])){
            if($this->checkClinicHasEasyScriptPermision($patient->clinic_id)){
                $eazyScripts = new EazyScripts(
                    yii::getAlias('@eazy_scripts_key'),
                    yii::getAlias('@eazy_scripts_secret'),
                    yii::getAlias('@eazy_scripts_subdomain')
                );

                $ePrescribe = new EasyScriptEprescribe($eazyScripts);
                $ePrescribe->authenticate();
                $ePrescribe->addPatient($patient);
            }else{
                $error = new \Exception(EazyScripts::NOT_PERMITTED_TO_CLINIC." Whose clinic id is :".$patient->clinic_id);
                CmdLogger::log(EazyScripts::NOT_PERMITTED_TO_CLINIC,$error->__toString());
            }
        }

    }

    public function actionUpdatePatient($patient_id){
        $patient = Patient::find()->byId($patient_id)->one();
        if(isset($patient['id'])){
            if($this->checkClinicHasEasyScriptPermision($patient->clinic_id)){

                $eazyScripts = new EazyScripts(
                    yii::getAlias('@eazy_scripts_key'),
                    yii::getAlias('@eazy_scripts_secret'),
                    yii::getAlias('@eazy_scripts_subdomain')
                );

                $ePrescribe = new EasyScriptEprescribe($eazyScripts);
                $ePrescribe->authenticate();
                # update user info
                $result = $ePrescribe->updateUpdateUserInfo($patient);
                print_r($result);            

                # update patient address
                $addresses = $ePrescribe->getPatientAddresses($patient);
                if(!empty($addresses)){
                    $result = $ePrescribe->updatePatientAddress($patient, $addresses[0]->id);
                    print_r($result);            
                }

                # update patient address
                $phoneNumbers = $ePrescribe->getPatientPhoneNumbers($patient);
                if(!empty($phoneNumbers)){
                    $result = $ePrescribe->updatePatientPhoneNumber($patient, $phoneNumbers[0]->id);
                    print_r($result);            
                }
            }else{
                $error = new \Exception(EazyScripts::NOT_PERMITTED_TO_CLINIC." Whose clinic id is :".$patient->clinic_id);
                CmdLogger::log(EazyScripts::NOT_PERMITTED_TO_CLINIC,$error->__toString());
            }
        }

    }

    /**
     * - add if not exist in system
     * @param $patient_id  
     */
    public function actionAddPatientIfNotExist($patient_id){
        $patient = Patient::find()->byId($patient_id)->one();
        if(isset($patient['id'])){
            if($this->checkClinicHasEasyScriptPermision($patient->clinic_id)){

                $eazyScripts = new EazyScripts(
                    yii::getAlias('@eazy_scripts_key'),
                    yii::getAlias('@eazy_scripts_secret'),
                    yii::getAlias('@eazy_scripts_subdomain')
                );

                $ePrescribe = new EasyScriptEprescribe($eazyScripts);
                $ePrescribe->authenticate();

                if($patient->easy_script_id){
                    
                    $error = new \Exception("Patient already Exist in EXR whose easy_script_id is :". $patient->easy_script_id .'  '. date('Y-m-d H:i:s'));
                    CmdLogger::log('Easy Script',$error->__toString());
                }else{
                    # add a new patient if not exist
                    $ePrescribe->addPatient($patient);
                }
            }else{
                $error = new \Exception(EazyScripts::NOT_PERMITTED_TO_CLINIC." Whose clinic id is :".$patient->clinic_id);
                CmdLogger::log(EazyScripts::NOT_PERMITTED_TO_CLINIC,$error->__toString());
            }

        }
    }

    /**
     * - add or update patient
     * @param $patient_id  
     */
    public function actionSavePatient($patient_id){
        $patient = Patient::find()->byId($patient_id)->one();
        if(isset($patient['id'])){
            if($this->checkClinicHasEasyScriptPermision($patient->clinic_id)){

                $eazyScripts = new EazyScripts(
                    yii::getAlias('@eazy_scripts_key'),
                    yii::getAlias('@eazy_scripts_secret'),
                    yii::getAlias('@eazy_scripts_subdomain')
                );

                $ePrescribe = new EasyScriptEprescribe($eazyScripts);
                $ePrescribe->authenticate();

                if($patient->easy_script_id){
                    #update patient if already exist

                    # update user info
                    $result = $ePrescribe->updateUpdateUserInfo($patient);
                    print_r($result);            

                    # update patient address
                    $addresses = $ePrescribe->getPatientAddresses($patient);
                    if(!empty($addresses)){
                        $result = $ePrescribe->updatePatientAddress($patient, $addresses[0]->id);
                        print_r($result);            
                    }

                    # update patient address
                    $phoneNumbers = $ePrescribe->getPatientPhoneNumbers($patient);
                    if(!empty($phoneNumbers)){
                        $result = $ePrescribe->updatePatientPhoneNumber($patient, $phoneNumbers[0]->id);
                        print_r($result);            
                    }
                }else{
                    # add a new patient if not exist
                    $ePrescribe->addPatient($patient);
                }
            }else{
                $error = new \Exception(EazyScripts::NOT_PERMITTED_TO_CLINIC." Whose clinic id is :".$patient->clinic_id);
                CmdLogger::log(EazyScripts::NOT_PERMITTED_TO_CLINIC,$error->__toString());
            }

        }
    }

    /*public function actionGetPatient($patient_id){
        $patient = Patient::find()->byId($patient_id)->one();
        if(isset($patient['id'])){
            $eazyScripts = new EazyScripts(
                yii::getAlias('@eazy_scripts_key'),
                yii::getAlias('@eazy_scripts_secret'),
                yii::getAlias('@eazy_scripts_subdomain')
            );

            $ePrescribe = new EasyScriptEprescribe($eazyScripts);
            $ePrescribe->authenticate();
            $result = $ePrescribe->getPatient($patient);
            print_r($result);

        }
    }*/

    /*public function actionGetUserInfo($patient_id){
        $patient = Patient::find()->byId($patient_id)->one();
        if(isset($patient['id'])){
            if($this->checkClinicHasEasyScriptPermision($patient->clinic_id)){
                $eazyScripts = new EazyScripts(
                    yii::getAlias('@eazy_scripts_key'),
                    yii::getAlias('@eazy_scripts_secret'),
                    yii::getAlias('@eazy_scripts_subdomain')
                );

                $ePrescribe = new EasyScriptEprescribe($eazyScripts);
                $ePrescribe->authenticate();
                $result = $ePrescribe->getUserInfo($patient);
                print_r($result);
            }else{
                $error = new \Exception(EazyScripts::NOT_PERMITTED_TO_CLINIC." Whose clinic id is :".$patient->clinic_id);
                CmdLogger::log(EazyScripts::NOT_PERMITTED_TO_CLINIC,$error->__toString());
            }
            

        }
    }*/

    /*public function actionGetPatientPhoneNumbers($patient_id){
        $patient = Patient::find()->byId($patient_id)->one();
        if(isset($patient['id'])){
            $eazyScripts = new EazyScripts(
                yii::getAlias('@eazy_scripts_key'),
                yii::getAlias('@eazy_scripts_secret'),
                yii::getAlias('@eazy_scripts_subdomain')
            );

            $ePrescribe = new EasyScriptEprescribe($eazyScripts);
            $ePrescribe->authenticate();
            $result = $ePrescribe->getPatientPhoneNumbers($patient);
            print_r($result);
        }
    }*/

    /*public function actionGetPatientAddresses($patient_id){
        $patient = Patient::find()->byId($patient_id)->one();
        if(isset($patient['id'])){
            $eazyScripts = new EazyScripts(
                yii::getAlias('@eazy_scripts_key'),
                yii::getAlias('@eazy_scripts_secret'),
                yii::getAlias('@eazy_scripts_subdomain')
            );

            $ePrescribe = new EasyScriptEprescribe($eazyScripts);
            $ePrescribe->authenticate();
            $result = $ePrescribe->getPatientAddresses($patient);
            print_r($result);
        }
    }*/


    /*public function actionGetAutoLoginUrl(){
        
        $eazyScripts = new EazyScripts(
            yii::getAlias('@eazy_scripts_key'),
            yii::getAlias('@eazy_scripts_secret'),
            yii::getAlias('@eazy_scripts_subdomain')
        );

        $ePrescribe = new EasyScriptEprescribe($eazyScripts);
        $ePrescribe->authenticateUser('testdoctor@careclix.com','test123');
        $result = $ePrescribe->getAutoLoginUrl();
        print_r($result);
        

    }*/

    /*public function actionGetAutoLoginUrlNewPrescription($patient_id){
        $patient = Patient::find()->byId($patient_id)->one();
        if(isset($patient['id'])){
            $eazyScripts = new EazyScripts(
                yii::getAlias('@eazy_scripts_key'),
                yii::getAlias('@eazy_scripts_secret'),
                yii::getAlias('@eazy_scripts_subdomain')
            );

            $ePrescribe = new EasyScriptEprescribe($eazyScripts);
            $ePrescribe->authenticateUser('testdoctor@careclix.com','test123');
            $result = $ePrescribe->getAutoLoginUrlNewPrescription($patient);
            print_r($result);
        }

    }*/


    /*public function actionAddDoctor($doctor_id){
        $doctor = Doctor::find()->byId($doctor_id)->one();
        if(isset($doctor['id'])){
            $eazyScripts = new EazyScripts(
                yii::getAlias('@eazy_scripts_key'),
                yii::getAlias('@eazy_scripts_secret'),
                yii::getAlias('@eazy_scripts_subdomain')
            );

            $ePrescribe = new EasyScriptEprescribe($eazyScripts);
            $ePrescribe->authenticate();
            $ePrescribe->getPrescriberSpecialties();
            $ePrescribe->getPrescriberSpecialtyQualifiers();
            $ePrescribe->addPrescriber($doctor);
        }
        
    }*/

    public function actionGetPharmacy(){
        $eazyScripts = new EazyScripts(
            yii::getAlias('@eazy_scripts_key'),
            yii::getAlias('@eazy_scripts_secret'),
            yii::getAlias('@eazy_scripts_subdomain')
        );
        $ePrescribe = new EasyScriptEprescribe($eazyScripts);
        $ePrescribe->authenticate();
        $result = $ePrescribe->getPharmacy(40907);
        if($result){
            print_r($result);
        }else{
            echo "not found";
        }
    }

    /*public function actionGetPharmacies(){
        $eazyScripts = new EazyScripts(
            yii::getAlias('@eazy_scripts_key'),
            yii::getAlias('@eazy_scripts_secret'),
            yii::getAlias('@eazy_scripts_subdomain')
        );
        $ePrescribe = new EasyScriptEprescribe($eazyScripts);
        $ePrescribe->authenticate();
        $result = $ePrescribe->getPharmacies(78223);
        print_r($result);
    }*/

    public function actionAddPatientPharmacies($patient_id,$pharmacy_id){
        $patient = Patient::find()->byId($patient_id)->one();
        if(isset($patient['id'])){
            $eazyScripts = new EazyScripts(
                yii::getAlias('@eazy_scripts_key'),
                yii::getAlias('@eazy_scripts_secret'),
                yii::getAlias('@eazy_scripts_subdomain')
            );
            $ePrescribe = new EasyScriptEprescribe($eazyScripts);
            $ePrescribe->authenticate();
            $postData = [
              "addedIds" => [
                $pharmacy_id
              ],
              "deletedIds" => [
              ]
            ];
            $result = $ePrescribe->addPatientPharmacies($patient,$postData);
            print_r($result);
        }
    }

    public function actionRemovePatientPharmacies($patient_id,$pharmacy_id){
        $patient = Patient::find()->byId($patient_id)->one();
        if(isset($patient['id'])){
            $eazyScripts = new EazyScripts(
                yii::getAlias('@eazy_scripts_key'),
                yii::getAlias('@eazy_scripts_secret'),
                yii::getAlias('@eazy_scripts_subdomain')
            );
            $ePrescribe = new EasyScriptEprescribe($eazyScripts);
            $ePrescribe->authenticate();
            $postData = [
              "addedIds" => [
              ],
              "deletedIds" => [
                $pharmacy_id
              ]
            ];
            $result = $ePrescribe->addPatientPharmacies($patient,$postData);
            print_r($result);
        }
    }

    public function actionGetPatientPharmacies($patient_id){
        $patient = Patient::find()->byId($patient_id)->one();
        if(isset($patient['id'])){
            $eazyScripts = new EazyScripts(
                yii::getAlias('@eazy_scripts_key'),
                yii::getAlias('@eazy_scripts_secret'),
                yii::getAlias('@eazy_scripts_subdomain')
            );
            $ePrescribe = new EasyScriptEprescribe($eazyScripts);
            $ePrescribe->authenticate();
            $result = $ePrescribe->getPatientPharmacies($patient);
            print_r($result);
        }
    }

    /*public function actionGetPrescriberSpecialties(){
        $eazyScripts = new EazyScripts(
            yii::getAlias('@eazy_scripts_key'),
            yii::getAlias('@eazy_scripts_secret'),
            yii::getAlias('@eazy_scripts_subdomain')
        );
        $ePrescribe = new EasyScriptEprescribe($eazyScripts);
        $ePrescribe->authenticate();
        $result = $ePrescribe->getPrescriberSpecialties();
        print_r($result);
    }*/


    /**
     * - used to check that. Does clinic have permision to add patient in easy script
     * @param $clinic_id
     * @return boolean 
     */
    public function checkClinicHasEasyScriptPermision($clinic_id){
        $clinic = Clinic::find()->byId($clinic_id)->one();
        if(isset($clinic['id'])){
            return ($clinic->eazyscripts) ? true : false;
        }
        return false;
    }

}