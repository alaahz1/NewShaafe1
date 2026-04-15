<?php

namespace api\models;

use Yii;
use yii\base\Model;
use yii\helpers\ArrayHelper;

use common\models\PatientEmrLog;
use common\models\EmrPatientVisit;
use common\models\Clinic;
use common\models\Doctor;
use common\models\Patient;
use common\models\PatientAppointment;
use common\models\ccemr\CcEmr;
use common\models\c2mdemr\C2mdEmr;
use common\models\EmrCareclix;
use common\models\EmrC2md;
    

use api\components\Utility;
use api\components\ApiLogger;

use console\components\CmdLogger;

/**
 * 
 */
class Emr extends Model {

    /**
     * -run add patient command into emr
     * @param \common\models\Patient 
     */
    public static function callCmdAddNewEmrPatient(Patient $patient){
        try {
            $clinic = $patient->clinic;
            $emrList = $clinic->emrList;
            switch ($emrList->emr_code) {
                case 'Other':
                    # code...
                    break;
                case 'C2MD2017':
                    # run comman line controller to add patient into emr
                    Utility::execPhpCommand('c2md-emr/add-patient '.$patient->id);
                    break;
                
                default:
                    # run comman line controller to add patient into emr
                    Utility::execPhpCommand('cc-emr/add-patient '.$patient->id);
                    break;
            }
        }catch(\Exception $e){
            ApiLogger::errorLog("Error",$e->__toString());
        }
    }

    /**
     * -run add or update patient command into emr
     * @param \common\models\Patient 
     */
    public static function callCmdSaveEmrPatient(Patient $patient){
        try {
            $clinic = $patient->clinic;
            $emrList = $clinic->emrList;
            switch ($emrList->emr_code) {
                case 'Other':
                    # code...
                    break;
                case 'C2MD2017':
                    # run comman line controller to add or update patient into emr
                    Utility::execPhpCommand('c2md-emr/save-patient '.$patient->id);
                    break;
                
                default:
                    # run comman line controller to add or update patient into emr
                    Utility::execPhpCommand('cc-emr/save-patient '.$patient->id);
                    break;
            }
        }catch(\Exception $e){
            ApiLogger::errorLog("Error",$e->__toString());
        }
    }

    /**
     * -update patient visit count using command line  
     * @param \common\models\Patient 
     * @param \common\models\PatientAppointment
     */
    public static function callCmdUpdatePatientVisit(Patient $patient,PatientAppointment $appointment ){
        try {
            $clinic = $patient->clinic;
            $emrList = $clinic->emrList;
            switch ($emrList->emr_code) {
                case 'Other':
                    # code...
                    break;
                case 'C2MD2017':
                    # code... 
                    break;
                
                default:
                    ApiLogger::log("Called emr encounter cmd","For the appointment :".$appointment->id."   " .date('Y-m-d H:i:s'));
                    # run comman line controller to add or update patient into emr
                    Utility::execPhpCommand('cc-emr/update-patient-visit '.$appointment->id);

                    break;
            }
        }catch(\Exception $e){
            ApiLogger::errorLog("Error",$e->__toString());
        }
    }

    /**
     * -update patient visit count 
     * @param \common models\Clinic
     * @param \common models\Doctor
     * @param \common\models\Patient 
     * @param \common\models\PatientAppointment 
     * @return Boolean 
     */
    public static function callUpdatePatientVisit(Clinic $clinic, Doctor $doctor, Patient $patient,PatientAppointment $appointment ){
        try {
            //$clinic = $patient->clinic;
            $emrList = $clinic->emrList;
            switch ($emrList->emr_code) { 
               case 'Other':
                    # code...
                    return false;
                    break;
                case 'C2MD2017':
                    # code... 
                    return false;
                    break;
                
                default:

                    ApiLogger::log("Called emr encounter","For the appointment :".$appointment->id."   " .date('Y-m-d H:i:s'));
                    try{
                        if(isset($appointment['id'])){

                            #check appointment already visited or not 
                            $isAlreadyVisit = EmrPatientVisit::find()->where(['appointment_id' => $appointment['id']])->one();

                            if (isset($isAlreadyVisit['id'])) {
                                # if already exist
                                $e = new \Exception('Patient visit already exits in \common\models\EmrPatientVisit whose id is : '.$isAlreadyVisit['id']);
                                ApiLogger::log("ccemr - Log",$e->__toString());
                                return true;
                            }else{
                                # if not
                                if( isset($clinic['id']) && isset($doctor['id']) && isset($patient['id']) ){

                                    $ccEmr = new CcEmr(
                                        yii::getAlias('@cc_emr_username'),
                                        yii::getAlias('@cc_emr_password')
                                    );

                                    $emr = new EmrCareclix($ccEmr);
                                    return $emr->updatePatientVisits($clinic, $doctor, $patient, $appointment);
                                }
                                return false;
                            }

                        }
                    }catch(\Exception $e){
                        ApiLogger::errorLog("ccemr - Error",$e->__toString());
                        return $e->__toString();
                    }
                    break;
            }
        }catch(\Exception $e){
            ApiLogger::errorLog("Error",$e->__toString());
        }
    }


    /**
     * -call add emr function 
     * @param \common\models\Patient 
     */
    public static function callAddNewEmrPatientV2(Patient $patient){
        try {
            $clinic = $patient->clinic;
            $emrList = $clinic->emrList;
            switch ($emrList->emr_code) {
                case 'Other':
                    # code...
                    break;
                case 'C2MD2017':
                    # run comman line controller to add patient into emr
                    // Utility::execPhpCommand('c2md-emr/add-patient '.$patient->id);
                    try{
                        $patient = Patient::find()->byId($patient->id)->one();
                        if(isset($patient['id'])){
                            $c2mdEmr = new C2mdEmr(
                                yii::getAlias('@c2md_emr_username'),
                                yii::getAlias('@c2md_emr_password')
                            );

                            $emr = new EmrC2md($c2mdEmr);
                            $emr->addPatient($patient);
                        }
                    }catch(\Exception $e){
                        CmdLogger::errorLog("C2mdEmr-Error",$e->__toString());
                    }
                    break;
                
                default:
                    # run comman line controller to add patient into emr
                    // Utility::execPhpCommand('cc-emr/add-patient '.$patient->id);
                    try{
                        $patient = Patient::find()->byId($patient_id)->one();
                        if(isset($patient['id'])){
                            $ccEmr = new CcEmr(
                                yii::getAlias('@cc_emr_username'),
                                yii::getAlias('@cc_emr_password')
                            );

                            $emr = new EmrCareclix($ccEmr);
                            $emr->addPatient($patient);
                        }
                    }catch(\Exception $e){
                        CmdLogger::errorLog("CcEmr-Error",$e->__toString());
                    }
                    break;
            }
        }catch(\Exception $e){
            ApiLogger::errorLog("Error",$e->__toString());
        }
    }



/**
 * ----------------------------------------------------------------------------------
 * -
 */
    const DEFAULT_EMR_URL = "https://careclixemr.com/CareClixWEBAPI/api/Patient/";
    const CONNECT2MD_EMR_URL = "https://connect2mdemr.careclix.com/c2mdapi/api/Patient/";

    public static function saveEmr($data, $post) {
        
        $postFields = self::createPostFields($data, $post);
        $clinic = $data->clinic;

        $emrList = $clinic->emrList;
        if( !empty($emrList)){
            if($emrList->emr_code ==='Other'){
                # if other emr
                return false;
            }else{
                switch ($emrList->emr_code) {
                    case 'C2MD2017':
                        $emr_url = self::CONNECT2MD_EMR_URL;
                        $postFields['UserName'] = 'C2MDAPI';
                        $postFields['Password'] = 'CClixEmr$1@';
                        break;
                    default:
                        $emr_url = self::DEFAULT_EMR_URL;
                        break;
                }


                $curl = curl_init();
                curl_setopt_array($curl, array(
                    CURLOPT_URL => $emr_url,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => "",
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 30,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => "POST",
                    CURLOPT_POSTFIELDS => json_encode($postFields),
                    CURLOPT_HTTPHEADER => array(
                        "cache-control: no-cache",
                        "content-type: application/json",
                        "postman-token: 6815d939-22cf-edc7-6011-7dd6e8dfb216"
                    ),
                ));

                $response = curl_exec($curl);
                $err = curl_error($curl);

                curl_close($curl);

                $pEmrLog = new PatientEmrLog();
                $pEmrLog->patient_id = $data->id;
                $pEmrLog->sent_data = json_encode($postFields);

                if ($err) {
                    $pEmrLog->data = $err;
                    // echo "cURL Error #:" . $err;
                } else {
                    $pEmrLog->data = $response;
                    // echo $response . '' . $clinic->clinic_id;
                }
                $pEmrLog->save();
            }
        }else{
            # if emr not found
            return false;
        }
                
    }

    public static function createPostFields($data, $post) {
        $patientUser = $data->user;
        $patientUserAdd = $patientUser->userAddresses;

        $arr = array
            (
//            'UserName' => 'CARECLIXEMRAPIDEMO',//$patientUser->username,
//            'Password' => 'CARECLIXEMRAPIDEMO',//$post['password'],
            'UserName' => 'CCTELEMED', //$patientUser->username,
            'Password' => 'MEDCC@301*', //$post['password'],
            'AnywhereID' => $patientUser->id,
            'Groupname' => 'string',
            'FirstName' => $patientUser->first_name,
            'LastName' => $patientUser->last_name,
            'MiddleName' => '',
            'Suffix' => ($patientUser->gender == 'M') ? 'Mr' : (($patientUser->gender == 'F')?'Ms':''),
            'DOB' => date('m/d/Y', strtotime($patientUser->date_of_birth)), //'01/01/2016',
            'Gender' => ($patientUser->gender == 'M') ? 'Male' : (($patientUser->gender == 'F')?'Female':''),
            'SSNo' => '', //'111-111-1112',
            'Address1' => !empty($patientUserAdd) ? ($patientUserAdd[0]->street != '' ? $patientUserAdd[0]->street : 'Address1') : 'Address1',
            'Address2' => '', //'Address2',
            'City' => !empty($patientUserAdd) ? $patientUserAdd[0]->city : '',
            'State' => !empty($patientUserAdd) ? (!empty($patientUserAdd[0]->state) ? $patientUserAdd[0]->state->state_code : 'IL') : 'IL',
            'Zip' => !empty($patientUserAdd) ? $patientUserAdd[0]->zipcode : '',
            'Email' => $patientUser->email,
            'WorkPhone' => $patientUser->phone_number,
            'MobilePhone' => '', //'000-000-0000',
        );

        return $arr;
    }

    /**
     * @descH function will use for update visit counter of careclix emr
     * @param $param,$appointmentId
     * @updateA 270118  
     */
    public static function updateVisitCounter($param, $appointmentId) {
        $data = ArrayHelper::merge([
                    'UserName' => 'CCTELEMED',
                    'Password' =>  'MEDCC@301*'
                ],$param);
        if (!empty($data['PatientMRNo']) && !empty($data['RenderingPhysician'])) {
            $request = json_encode($data);
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://careclixemr.com/CareClixWEBAPI/api/PatientVisits/',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => $request,
                CURLOPT_HTTPHEADER => array(
                    "cache-control: no-cache",
                    "content-type: application/json",
                    "postman-token: 6815d939-22cf-edc7-6011-7dd6e8dfb216"
                ),
            ));

            $response = curl_exec($curl);
            $err = curl_error($curl);

            curl_close($curl);

            $cVisitCounter = new EmrPatientVisit();
            $cVisitCounter->request = $request;
            $cVisitCounter->response = $response;
            $cVisitCounter->appointment_id = $appointmentId;
            $cVisitCounter->save(false);
        }
    }

}
