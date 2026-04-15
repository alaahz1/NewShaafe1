<?php
namespace common\models;

use yii;
use common\models\armageddon\Armageddon;
use common\models\Patient;
use common\models\Clinic;
use common\models\Doctor;
use common\models\PatientArmageddonUser;
use api\components\ApiLogger;

use api\components\Utility;

/**
 * - Myprevention - Armageddon
 * - this class can not be inherited 
 */
final class ArmageddonMyprevention  {
	/**
	 * @var 
	 */
	protected $armageddon;
    

    /**
     * -it will recieve armageddon type object (required)
     * @param (object) \common\models\armageddon\Armageddon
     */
    public function __construct(Armageddon $armageddon){
    	$this->armageddon = $armageddon;
    }
    
	
	/**
	 * -register patient to armageddon 
	 * @param (object) \common\models\Patient
	 */
    public function register(Patient $patient)
    {	
        try{
        	$user = $patient->user;
        	$userAddresses = $user->userAddresses;
        	if(!empty($userAddresses)){
        		$address = $userAddresses[0];
        	}
            
            
            $postData = [
                'fname'                 => $user->first_name,
                'lname'                 => $user->last_name,
                'email'                 => $user->email,
                'password'              => '',
                'phone'                 => $user->phone_number, 
                'phone_text'            => '',
                'age'                   => '',
                'weight'                => '',
                'weight_client'         => '',
                'height'                => '',
                'gender'                => ($user->gender == 'M') ? Armageddon::GENDER_MALE : (($user->gender == 'F')? Armageddon::GENDER_FEMALE : ''),
                'mailing_address'       => '',
                
            ];

            $response = $this->armageddon->register($postData);

            if($response->getCode() == 200){
                
                $result = $response->getBody();
                if($result->status){
                    $patient->armageddon_prevention_id = $result->data;
                    $patient->save(false);  

                    # insert data to patient_emr_user
                    $patientArmUser = new PatientArmageddonUser;
                    $patientArmUser->user_id = $user->id;
                    $patientArmUser->sent_data = json_encode($postData);
                    $patientArmUser->data = json_encode($response->getBody());
                    $patientArmUser->save();

                }else{
                    $e = new \Exception($result->message, 1);
                    $error = $e->__toString();
                    ApiLogger::log('ArmageddonMyprevention log (patient id is) - '.$patient->id ,$error);
                }
            }else{
                $e = new \Exception("error in api response of ArmageddonMyprevention", 1);
                $error = $e->__toString();
                ApiLogger::errorLog('ArmageddonMyprevention error log (patient id is) - '.$patient->id ,$error);
            }

            return $patient;
        }catch(\Exception $e){
            throw new \Exception("Error ArmageddonMyprevention register", 1, $e);
        }

        
    }

    /**
     * -authenticate patient to armageddon 
     * @param (object) \common\models\Patient
     * @param strin $accessToken
     */
    public function authenticate(Patient $patient,$accessToken)
    {   
        try{
            
            $postData = [
                'id'                 => $patient->armageddon_prevention_id,
                'access_token'       => $accessToken
            ];

            $response = $this->armageddon->authenticate($postData);

            if($response->getCode() == 200){
                return $response->getBody();
            }else{
                $e = new \Exception("ArmageddonMyprevention authentication failed", 1);
                $error = $e->__toString();
                ApiLogger::errorLog('ArmageddonMyprevention error log (patient id is) - '.$patient->id ,$error);
                return false;
            }
        }catch(\Exception $e){
            throw new \Exception("Error ArmageddonMyprevention authentication", 1, $e);
        }
        
    }


    


}
