<?php
namespace common\models;

use yii;
use common\models\eazyscripts\EazyScripts;
use common\models\eazyscripts\SearchQuery;
use common\models\Patient;
use common\models\Doctor;
use common\models\EprescribeLog;
use common\models\EprescribeUser;

/**
 * - EasyScript - Eprescribe
 * - this class can not be inherited 
 */
final class EasyScriptEprescribe  {
	/**
	 * @var 
	 */
	protected $easyScript;
	protected static $token;
    protected static $specialty_id;
    protected static $qualifier_id;
    

    /**
     * -it will recieve EazyScripts type object (required)
     * @param (object) \common\models\eazyscripts\EazyScripts
     */
    public function __construct(EazyScripts $easyScript){
    	$this->easyScript = $easyScript;
    }
    /**
     * authenticate  admin
     */
    public function authenticate()
    {
       
        $response = $this->easyScript->authenticate([
            'Email'        => yii::getAlias('@eazy_scripts_email'),
            'Password'     => yii::getAlias('@eazy_scripts_password'),
            'Subdomain'    => yii::getAlias('@eazy_scripts_subdomain'),  
            'PlatformType' => EazyScripts::PLATFORM_SERVER,
            'legacy'       => true
        ]);

        self::$token = $response->getToken();
        return $this;
    }

    /**
     * authenticate user
     * @param string $email 
     * @param string $password 
     */
    public function authenticateUser($email,$password)
    {
       
        $response = $this->easyScript->authenticate([
            'Email'        => $email,
            'Password'     => $password,
            'Subdomain'    => yii::getAlias('@eazy_scripts_subdomain'),  
            'PlatformType' => EazyScripts::PLATFORM_SERVER,
            'legacy'       => true
        ]);

        self::$token = $response->getToken();
        return $this;
    }

    /**
     * authenticate doctor
     * @param \common\models\Doctor
     */
    public function authenticateDoctor(Doctor $doctor)
    {
       
        $response = $this->easyScript->authenticate([
            'Email'        => $doctor->easy_script_uname,
            'Password'     => $doctor->easy_script_pass,
            'Subdomain'    => yii::getAlias('@eazy_scripts_subdomain'),  
            'PlatformType' => EazyScripts::PLATFORM_SERVER,
            'legacy'       => true
        ]);

        self::$token = $response->getToken();
        return $this;
    }
	
	/**
	 * -add patient to easyscript-epriscribe 
	 * @param (object) \common\models\Patient
	 */
    public function addPatient(Patient $patient)
    {	
    	$user = $patient->user;
    	$userAddresses = $user->userAddresses;
    	if(!empty($userAddresses)){
    		$address = $userAddresses[0];
    	}
        
        $this->easyScript->setToken(self::$token);
        $postData = [
            "FirstName"   => $user->first_name,
            "LastName"    => $user->last_name,
            "Email"       => $user->email,
            "Password"    => Yii::$app->security->generateRandomString(10),
            "DateOfBirth" => $user->date_of_birth,
            "Gender"      => ($user->gender=='M' ? EazyScripts::GENDER_MALE : ($user->gender=='F' ? EazyScripts::GENDER_FEMALE : '')),
            "Patient"     => [
                "HomeAddress" => [
                    "Address1" => isset($address['street']) ? $address['street'] : '',
                    "City"     => isset($address['city']) ? $address['city'] : '',
                    "State"    => isset($address['state_id']) ? $address->state->state_code : '',
                    "Country"  => isset($address['country_id']) ? $address->country->country_name : '',
                    "Zip"      => isset($address['zipcode']) ? $address['zipcode'] : '',
                    "Type"     => EazyScripts::TYPE_HOME,
                ],
                "WorkAddress" => [
                    "Address1" => isset($address['street']) ? $address['street'] : '',
                    "City"     => isset($address['city']) ? $address['city'] : '',
                    "State"    => isset($address['state_id']) ? $address->state->state_code : '',
                    "Country"  => isset($address['country_id']) ? $address->country->country_name : '',
                    "Zip"      => isset($address['zipcode']) ? $address['zipcode'] : '',
                    "Type"     => EazyScripts::TYPE_WORK,
                ],
                "HomePhoneNumber" => [
                    "Number"    => $user->phone_number,
                    "Extension" => "+".$user->country_code,
                    "Type"      => EazyScripts::TYPE_HOME,
                ],
                "WorkPhoneNumber" => [
                    "Number"    => $user->phone_number,
                    "Extension" => "+".$user->country_code,
                    "Type"      => EazyScripts::TYPE_WORK,
                ],
            ],
        ];
        $response = $this->easyScript->addPatient($postData);
        $postData["Password"] = Yii::$app->getSecurity()->hashData($postData["Password"], yii::getAlias('@eazy_scripts_pass_enc_key'));
        # save eprescribe log
        $eprescribeLog = new EprescribeLog;
        $eprescribeLog->resource_id = $patient->id;
        $eprescribeLog->resource_type = 'patient';
        $eprescribeLog->sent_data = json_encode($postData);

        if($response->getCode() == 200){
        	print_r($response);
        	if(isset($response->getBody()->id)){
                # insert data to eprescribeUser
                $eprescribeUser = new EprescribeUser;
                $eprescribeUser->user_id = $user->id;
                $eprescribeUser->sent_data = json_encode($postData);
                $eprescribeUser->data = json_encode($response->getBody());
                $eprescribeUser->save();

                # update patient table 
	        	$patient->easy_script_id = $response->getBody()->id;
	        	$patient->save(false);
        	}

        	$eprescribeLog->data = json_encode($response->getBody());
        }else{

        	print_r($response);
        	$eprescribeLog->data = json_encode($response->getBody());
        	
        }
        $eprescribeLog->save();
    }

    /**
     * -update user info  
     * @param (object) \common\models\Patient
     */
    public function updateUpdateUserInfo(Patient $patient)
    {   
        $patient_id = $patient->easy_script_id;
        $user = $patient->user;
        $userAddresses = $user->userAddresses;
        if(!empty($userAddresses)){
            $address = $userAddresses[0];
        }
        
        $this->easyScript->setToken(self::$token);

        $postData = [
            "imageId"     => 0,
            "prefix"      => "",
            "firstName"   => $user->first_name,
            "middleName"  => "",
            "lastName"    => $user->last_name,
            "suffix"      => "",
            "email"       => $user->email,
            "dateOfBirth" => $user->date_of_birth,
            "gender"      => ($user->gender=='M' ? EazyScripts::GENDER_MALE : ($user->gender=='F' ? EazyScripts::GENDER_FEMALE : '')),
            "weight"      => 0,
            "height"      => 0,
        ];

        $response = $this->easyScript->updateUserInfo($patient_id, $postData);
        
        return $response;
        
        
    }

    /**
     * -update patient phone number  
     * @param (object) \common\models\Patient
     * @param int $address_id
     */
    public function updatePatientAddress(Patient $patient, $address_id)
    {   
        $patient_id = $patient->easy_script_id;
        $user = $patient->user;
        $userAddresses = $user->userAddresses;
        if(!empty($userAddresses)){
            $address = $userAddresses[0];
        }
        
        $this->easyScript->setToken(self::$token);

        $postData = [
            "Address1" => isset($address['street']) ? $address['street'] : '',
            "City"     => isset($address['city']) ? $address['city'] : '',
            "State"    => isset($address['state_id']) ? $address->state->state_code : '',
            "Country"  => isset($address['country_id']) ? $address->country->country_name : '',
            "Zip"      => isset($address['zipcode']) ? $address['zipcode'] : '',
            "Type"     => EazyScripts::TYPE_HOME,
        ];

        $response = $this->easyScript->updatePatientAddress($patient_id ,$address_id , $postData); 
        return $response;
    }

    /**
     * -update patient phone number  
     * @param (object) \common\models\Patient
     * @param int $patient_phone_id
     */
    public function updatePatientPhoneNumber(Patient $patient, $patient_phone_id)
    {   
        $patient_id = $patient->easy_script_id;
        $user = $patient->user;
        $userAddresses = $user->userAddresses;
        if(!empty($userAddresses)){
            $address = $userAddresses[0];
        }
        
        $this->easyScript->setToken(self::$token);

        $postData = [
            "Number"    => $user->phone_number,
            "Extension" => "+".$user->country_code,
            "Type"      => EazyScripts::TYPE_HOME,
        ];

        $response = $this->easyScript->updatePatientPhoneNumber($patient_id ,$patient_phone_id , $postData); 
        return $response;
    }

    



    /**
     * - get doctor specialties
     */
    public function getPrescriberSpecialties()
    {
        
        $this->easyScript->setToken(self::$token);
        $response = $this->easyScript->getPrescriberSpecialties();
        return $response;
    }

    /*
     * - get doctor qualifiers
     */
    public function getPrescriberSpecialtyQualifiers()
    {
        
        $this->easyScript->setToken(self::$token);
        $response = $this->easyScript->getPrescriberSpecialtyQualifiers();
        self::$qualifier_id = $response->getBody()[0]->value;
        // return $response;
    }

    /**
     * -add doctor
     * @param \common\models\Doctor
     */
    public function addPrescriber(Doctor $doctor)
    {
        $user = $doctor->user;
        $userAddresses = $user->userAddresses;
        if(!empty($userAddresses)){
            $address = $userAddresses[0];
        }

        $this->easyScript->setToken(self::$token);
        $postData = [
            "FirstName"   => $user->first_name,
            "LastName"    => $user->last_name,
            "Email"       => $user->email,
            "Password"    => Yii::$app->security->generateRandomString(10),
            "DateOfBirth" => $user->date_of_birth,
            "Gender"      => ($user->gender=='M' ? EazyScripts::GENDER_MALE : ($user->gender=='F' ? EazyScripts::GENDER_FEMALE : '')),
            "Prescriber"  => [
                "Npi"                => $doctor->npi_number,
                "Specialty"          => self::$specialty_id,
                "SpecialtyQualifier" => self::$qualifier_id,
                "ClinicName"         => "Test Clinic",
                "Address"            => [
                    "Type"     => EazyScripts::TYPE_WORK,
                    "Address1" => isset($address['street']) ? $address['street'] : '',   
                    "City"     => isset($address['city']) ? $address['city'] : '',
                    "State"    => isset($address['state_id']) ? $address->state->state_code : '',
                    "Country"  => isset($address['country_id']) ? $address->country->country_name : '',
                    "Zip"      => isset($address['zipcode']) ? $address['zipcode'] : '',
                ],
                "Permissions" => [
                    "NewRx"               => true,
                    "Refill"              => true,
                    "Change"              => true,
                    "Cancel"              => true,
                    "ControlledSubstance" => false,
                ],
                "PhoneNumbers" => [
                    [
                        "Number"    => $user->phone_number,
                        "Extension" => "+".$user->country_code,
                        "Type"      => EazyScripts::TYPE_WORK,
                    ],
                    [
                        "Number"    => $user->phone_number,
                        "Extension" => "+".$user->country_code,
                        "Type"      => EazyScripts::TYPE_FAX,
                    ]
                ],
            ],
        ];

        $response = $this->easyScript->addPrescriber($postData);

    }

    /**
     * -get auto login url of (patient|doctor)
     * @return Srting $url
     */
    public function getAutoLoginUrl()
    {
        
        $this->easyScript->setToken(self::$token);
        try {
            // Grab a url
            $url = $this->easyScript->getAutoLoginUrl();
        } catch (\Exception $e) {
            throw new \Exception("An error should not have occured when generating a url", 1);
            
        }
        // Then check to see if the url we've generated is valid.
        // $response = \Unirest\Request::get($url);
        return $url;
        
    }

    /**
     * -get auto login new prescription id url url of (doctor)
     * @return Srting $url
     */
    public function getAutoLoginUrlNewPrescription(Patient $patient)
    {
        $patient_id = $patient->easy_script_id;
        if($patient_id){

            $this->easyScript->setToken(self::$token);
            try {
                // Grab a url
                $url = $this->easyScript->getAutoLoginUrlNewPrescription($patient_id);
            } catch (\Exception $e) {
                throw new \Exception("An error should not have occured when generating a url", 1);
                
            }
            // Then check to see if the url we've generated is valid.
            // $response = \Unirest\Request::get($url);
            return $url;
        }else{
            // throw new \Exception("Patient's Easy Script Id not found!", 1);
            return '';
        }
        
    }

    /**
     * - get Single Pharmacy
     * @param 
     * @return \common\models\eazyscripts\Http\Response
     */
    public function getPharmacy($pharmacy_id)
    {
        
        $this->easyScript->setToken(self::$token);
        
        $response = $this->easyScript->getPharmacy($pharmacy_id);  
        $body = $response->getBody();

        return $body;
        
    }

    /**
     * - get Pharmacies
     * @param string $search|null 
     * @param int $take|null 
     * @param int $skip|null 
     * @return \common\models\eazyscripts\Http\Response
     */
    public function getPharmacies($search = null, $take = 24, $skip = 0)
    {
        
        $this->easyScript->setToken(self::$token);
        if(!is_null($search)){
            $response = $this->easyScript->getPharmacies(new SearchQuery($search,$take,$skip));
        }else{
            $response = $this->easyScript->getPharmacies();   
        }
        $body = $response->getBody();

        return $body;
        
    }

    /**
     * -add patietn pharmacies 
     * @param \common\models\Patient $patient
     * @param Array $postData
     * @return \common\models\eazyscripts\Http\Response
     */
    public function addPatientPharmacies(Patient $patient, Array $postData)
    {
        
        $patient_id = $patient->easy_script_id;
        $this->easyScript->setToken(self::$token);
        /**
         * -Post data must be like given below
         * 
         *   $postData = [
         *     "addedIds" => [
         *       40907,41368
         *     ],
         *     "deletedIds" => [
         *       40875
         *     ]
         *   ];
        */

        $response = $this->easyScript->addPatientPharmacies($patient_id, $postData);
        return $response;

    }

    /**
     * - get patient's Pharmacies
     * @param \common\models\Patient $patient 
     * @param String $search|null  
     * @param Int $take|null 
     * @param Int $skip|null 
     * @return \common\models\eazyscripts\Http\Response
     */
    public function getPatientPharmacies(Patient $patient,$search = null, $take = 24, $skip = 0)
    {
        $patient_id = $patient->easy_script_id;
        $this->easyScript->setToken(self::$token);
        if(!is_null($search)){
            $response = $this->easyScript->getPatientPharmacies($patient_id,new SearchQuery($search,$take,$skip));
        }else{
            $response = $this->easyScript->getPatientPharmacies($patient_id);   
        }
        $body = $response->getBody();

        return $body;
        
    }


    /**
     * - get patient's Details
     * @param \common\models\Patient $patient
     * @return \common\models\eazyscripts\Http\Response
     */
    public function getPatient(Patient $patient)
    {
        $patient_id = $patient->easy_script_id;
        $this->easyScript->setToken(self::$token);
        
        $response = $this->easyScript->getPatient($patient_id);
        $body = $response->getBody();
        return $body;
    }

    /**
     * - get user Info
     * @param \common\models\Patient $patient
     * @return \common\models\eazyscripts\Http\Response
     */
    public function getUserInfo(Patient $patient)
    {
        $patient_id = $patient->easy_script_id;
        $this->easyScript->setToken(self::$token);
        
        $response = $this->easyScript->getUserInfo($patient_id);
        $body = $response->getBody();

        return $body;
        
    }

    /**
     * - get patient's addresss
     * @param \common\models\Patient $patient
     * @return \common\models\eazyscripts\Http\Response
     */
    public function getPatientAddresses(Patient $patient)
    {
        $patient_id = $patient->easy_script_id;
        $this->easyScript->setToken(self::$token);
        
        $response = $this->easyScript->getPatientAddresses($patient_id);
        $body = $response->getBody();

        return $body;
        
    }

    /**
     * - get patient's Phone number
     * @param \common\models\Patient $patient
     * @return \common\models\eazyscripts\Http\Response
     */
    public function getPatientPhoneNumbers(Patient $patient)
    {
        $patient_id = $patient->easy_script_id;
        $this->easyScript->setToken(self::$token);
        
        $response = $this->easyScript->getPatientPhoneNumbers($patient_id);
        $body = $response->getBody();

        return $body;
        
    }


}
