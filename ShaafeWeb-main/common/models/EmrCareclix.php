<?php
namespace common\models;

use yii;
use common\models\ccemr\CcEmr;
use common\models\Patient;
use common\models\PatientEmrLog;
use common\models\PatientAppointment;
use common\models\Clinic;
use common\models\Doctor;
use common\models\PatientEmrUser;
use api\components\ApiLogger;

use api\components\Utility;

/**
 * - EMR - Careclix
 * - this class can not be inherited 
 */
final class EmrCareclix  {
	/**
	 * @var 
	 */
	protected $ccEmr;
    

    /**
     * -it will recieve CcEmr type object (required)
     * @param (object) \common\models\ccemr\CcEmr
     */
    public function __construct(CcEmr $ccEmr){
    	$this->ccEmr = $ccEmr;
    }
    
	
	/**
	 * -add patient to ccemr 
	 * @param (object) \common\models\Patient
	 */
    public function addPatient(Patient $patient)
    {	
        try{
        	$user = $patient->user;
        	$userAddresses = $user->userAddresses;
        	if(!empty($userAddresses)){
        		$address = $userAddresses[0];
        	}
            $group = \common\models\eloquent\GroupPatient::queryOneGroupDetailsByPatientId($patient->id);
            
            $postData = [
                'AnywhereID'            => $user->id,
                'Groupname'             => !empty($group['group_name']) ? $group['group_name'] : 'string',
                'FirstName'             => $user->first_name,
                'LastName'              => $user->last_name,
                'MiddleName'            => '',
                'Suffix'                => ($user->gender == 'M') ? CcEmr::SUFFIX_MALE : (($user->gender == 'F')? CcEmr::SUFFIX_FEMALE : ''),
                'DOB'                   => date('m/d/Y', strtotime($user->date_of_birth)), 
                'Gender'                => ($user->gender == 'M') ? CcEmr::GENDER_MALE : (($user->gender == 'F')? CcEmr::GENDER_FEMALE : ''),
                'SSNo'                  => '', //'111-111-1112',
                'Address1'              => !empty($address) ? ($address->street != '' ? $address->street : 'Address1') : 'Address1',
                'Address2'              => '', //'Address2',
                'City'                  => !empty($address) ? $address->city : '',
                'State'                 => !empty($address) ? (!empty($address->state) ? $address->state->state_code : 'IL') : 'IL',
                'Zip'                   => !empty($address) ? $address->zipcode : '',
                'Email'                 => $user->email,
                'WorkPhone'             => $user->phone_number,
                'MobilePhone'           => '', //'000-000-0000',
            ];
            $response = $this->ccEmr->addPatient($postData);
        


            $pEmrLog = new PatientEmrLog();
            $pEmrLog->patient_id = $patient->id;
            $pEmrLog->sent_data = json_encode($postData);

            if($response->getCode() == 200){
                print_r($response);
                
                $pEmrLog->data = json_encode($response->getBody());

                $patient->ccemr_mrno = $response->getBody()->Mrno;
                $patient->save(false);  

                # insert data to patient_emr_user
                $patientEmrUser = PatientEmrUser::find()->byUserId($user->id)->byType(CcEmr::EMR_TYPE)->one();
                if(!isset($patientEmrUser['id'])){
                    $patientEmrUser = new PatientEmrUser;
                    $patientEmrUser->user_id = $user->id;
                    $patientEmrUser->sent_data = json_encode($postData);
                    $patientEmrUser->data = json_encode($response->getBody());
                    $patientEmrUser->emr_type = CcEmr::EMR_TYPE;
                    $patientEmrUser->save();
                }

            }else{

                print_r($response);
                $pEmrLog->data = json_encode($response->getBody());
                
            }
            $pEmrLog->save();
        }catch(\Exception $e){
            throw new \Exception("Error EmrCareclix addPatient", 1, $e);
        }

        
    }

    /**
     * -update patient to ccemr 
     * @param (object) \common\models\Patient
     */
    public function updatePatient(Patient $patient)
    {   try{

            $user = $patient->user;
            $userAddresses = $user->userAddresses;
            if(!empty($userAddresses)){
                $address = $userAddresses[0];
            }
            $group = \common\models\eloquent\GroupPatient::queryOneGroupDetailsByPatientId($patient->id);
            
            $postData = [
                'AnywhereID'            => $user->id,
                'Groupname'             => !empty($group['group_name']) ? $group['group_name'] : 'string',
                'FirstName'             => $user->first_name,
                'LastName'              => $user->last_name,
                'MiddleName'            => '',
                'Suffix'                => ($user->gender == 'M') ? CcEmr::SUFFIX_MALE : (($user->gender == 'F')? CcEmr::SUFFIX_FEMALE : ''),
                'DOB'                   => date('m/d/Y', strtotime($user->date_of_birth)), 
                'Gender'                => ($user->gender == 'M') ? CcEmr::GENDER_MALE : (($user->gender == 'F')? CcEmr::GENDER_FEMALE : ''),
                'SSNo'                  => '', //'111-111-1112',
                'Address1'              => !empty($address) ? ($address->street != '' ? $address->street : 'Address1') : 'Address1',
                'Address2'              => '', //'Address2',
                'City'                  => !empty($address) ? $address->city : '',
                'State'                 => !empty($address) ? (!empty($address->state) ? $address->state->state_code : 'IL') : 'IL',
                'Zip'                   => !empty($address) ? $address->zipcode : '',
                'Email'                 => $user->email,
                'WorkPhone'             => $user->phone_number,
                'MobilePhone'           => '', //'000-000-0000',
            ];
            $response = $this->ccEmr->updatePatient($postData);
        


            $pEmrLog = new PatientEmrLog();
            $pEmrLog->patient_id = $patient->id;
            $pEmrLog->sent_data = json_encode($postData);

            if($response->getCode() == 200){
                print_r($response);
                
                $pEmrLog->data = json_encode($response->getBody());
            }else{

                print_r($response);
                $pEmrLog->data = json_encode($response->getBody());
                
            }
            $pEmrLog->save();
        }catch(\Exception $e){
            throw new \Exception("Error EmrCareclix updatePatient", 1, $e);
        }

        
    }



    /**
     * - update patietn encounter number  
     * @param common\models\Clinic $clinic
     * @param common\models\Doctor $doctor
     * @param common\models\Patient $paftient
     * @param common\models\PatientAppointment $appointment
     * @param $datetime
     * @return Boolean true|false
     * 
     */
    public function updatePatientVisits(Clinic $clinic, Doctor $doctor, Patient $patient, PatientAppointment $appointment, $datetime=null){
        try{
            
            $patientMRNo='';
            if(isset($patient->ccemr_mrno) && $patient->ccemr_mrno!=''){
                $patientMRNo =$patient->ccemr_mrno;
            }else{
                $patientEmrLog = \common\models\PatientEmrLog::find()->byPatientId($patient->id)->orderBy('id desc')->one();
                if(isset($patientEmrLog['id'])){
                    $data = json_decode($patientEmrLog->data,true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        # JSON is valid
                        if(isset($data['Mrno']) && !empty($data['Mrno'])){ 
                            $patientMRNo=$data['Mrno'];
                        }
                    }
                }
            }
            if(isset($appointment->utc_start_time)){
                $datetime = $appointment->utc_start_time;
            }else{
                $datetime = ($datetime) ? $datetime : Utility::getCurrentTimeZone('UTC');
            }
            
            $postData = [
                "RenderingPhysician"    => $doctor->resource_id,
                "VisitDate"             => $datetime,
                "PatientMRNo"           => $patientMRNo,
                "VisitType"             => CcEmr::VISIT_TYPE,
                "groupname"             => $clinic->clinic_id,
                "ReferredBy"            => CcEmr::REFERRED_BY
                
            ];

            if (!empty($postData['PatientMRNo']) && !empty($postData['RenderingPhysician'])) {
                $response = $this->ccEmr->updatePatientVisits($postData);
                # save visit counter
                $cVisitCounter = new EmrPatientVisit();
                $cVisitCounter->request = json_encode($postData);
                $cVisitCounter->response = json_encode($response->getBody());
                $cVisitCounter->appointment_id = $appointment->id;
                $cVisitCounter->save(false);
                return true;
            }else{
                $msg = "PatientMRNo (".$postData['PatientMRNo'].") or RenderingPhysician (".$postData['RenderingPhysician'].") not found "; 
                $e = new \Exception($msg);
                ApiLogger::log("CcEmr-log",$e->__toString());
                return false;
            }   
        }catch(\Exception $e){
            throw new \Exception("Error EmrCareclix updatePatientVisits", 1, $e);
        }
    }


}
