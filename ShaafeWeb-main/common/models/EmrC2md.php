<?php
namespace common\models;

use yii;
use common\models\c2mdemr\C2mdEmr;
use common\models\Patient;
use common\models\PatientEmrLog;
/**
 * - EMR - connect to md
 * - this class can not be inherited 
 */
final class EmrC2md  {
	/**
	 * @var 
	 */
	protected $c2mdEmr;
    

    /**
     * -it will recieve c2mdEmr type object (required)
     * @param (object) \common\models\c2mdemr\C2mdEmr
     */
    public function __construct(C2mdEmr $c2mdEmr){
    	$this->c2mdEmr = $c2mdEmr;
    }
    
	
	/**
	 * -add patient to connect to md emr 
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
            
            $postData = [
                'AnywhereID'            => $user->id,
                'Groupname'             => 'string',
                'FirstName'             => $user->first_name,
                'LastName'              => $user->last_name,
                'MiddleName'            => '',
                'Suffix'                => ($user->gender == 'M') ? C2mdEmr::SUFFIX_MALE : (($user->gender == 'F')? C2mdEmr::SUFFIX_FEMALE : ''),
                'DOB'                   => date('m/d/Y', strtotime($user->date_of_birth)), 
                'Gender'                => ($user->gender == 'M') ? C2mdEmr::GENDER_MALE : (($user->gender == 'F')? C2mdEmr::GENDER_FEMALE : ''),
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
            $response = $this->c2mdEmr->addPatient($postData);
        


            $pEmrLog = new PatientEmrLog();
            $pEmrLog->patient_id = $patient->id;
            $pEmrLog->sent_data = json_encode($postData);

            if($response->getCode() == 200){
                
                $pEmrLog->data = json_encode($response->getBody());

                $patient->c2mdemr_mrno = $response->getBody()->Mrno;
                $patient->save(false);  

                # insert data to patient_emr_user
                $patientEmrUser = PatientEmrUser::find()->byUserId($user->id)->byType(C2mdEmr::EMR_TYPE)->one();
                if(!isset($patientEmrUser['id'])){
                    $patientEmrUser = new PatientEmrUser;
                    $patientEmrUser->user_id = $user->id;
                    $patientEmrUser->sent_data = json_encode($postData);
                    $patientEmrUser->data = json_encode($response->getBody());
                    $patientEmrUser->emr_type = C2mdEmr::EMR_TYPE;
                    $patientEmrUser->save();
                }

            }else{

                $pEmrLog->data = json_encode($response->getBody());
                
            }
            $pEmrLog->save();
        }catch(\Exception $e){
            throw new \Exception("Error EmrC2md addPatient", 1, $e);
        }

        
    }

    /**
     * -update patient to c2mdemr 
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
                'Suffix'                => ($user->gender == 'M') ? C2mdEmr::SUFFIX_MALE : (($user->gender == 'F')? C2mdEmr::SUFFIX_FEMALE : ''),
                'DOB'                   => date('m/d/Y', strtotime($user->date_of_birth)), 
                'Gender'                => ($user->gender == 'M') ? C2mdEmr::GENDER_MALE : (($user->gender == 'F')? C2mdEmr::GENDER_FEMALE : ''),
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
            $response = $this->c2mdEmr->updatePatient($postData);
        


            $pEmrLog = new PatientEmrLog();
            $pEmrLog->patient_id = $patient->id;
            $pEmrLog->sent_data = json_encode($postData);

            if($response->getCode() == 200){
                
                $pEmrLog->data = json_encode($response->getBody());
            }else{

                $pEmrLog->data = json_encode($response->getBody());
                
            }
            $pEmrLog->save();
        }catch(\Exception $e){
            throw new \Exception("Error EmrC2md updatePatient", 1, $e);
        }

        
    }



}
