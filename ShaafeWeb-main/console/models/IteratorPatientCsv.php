<?php

namespace console\models;

use Yii;
use yii\helpers\ArrayHelper;
use api\models\Patients;
use api\components\Utility;

use common\models\PatientEmrLog;
use common\models\CsvUsers;
use common\models\EmailTemplate;
use common\models\Bucket;

use console\components\CmdUtility;
use console\components\CmdLogger;
use console\models\SftpPatient;

/**
 * - Dedicated class for patient csv uploads
 * - this is need to be created because of memory exhausted problem in php 
 * - in previous version program was getting shurt down due to memory uses in php 
 */

final class IteratorPatientCsv {

	/**
	 * @property $csvUsers
	 * to hold object of \common\models\CsvUsers
	 */
	private $csvUsers;
	/**
	 * @property $columns
	 * to hold csv header columns
	 */
	private $columns;

	/**
     * @property $csvName
	 * to hold the file name to be proccessed
	 */
	public $csvName 			= '';
	/**
     * @property $filePath
	 * to hold the file path to be proccessed
	 */
    private $filePath 			= '';

    /**
     * @property $saveCount
     * to hold total success count
     */
	public $saveCount 			= 0;
	/**
     * @property $insertCount
     * to hold total new insert count
     */
	public $insertCount 		= 0;
	/**
     * @property $updateCount
     * to hold total update count
     */
	public $updateCount 		= 0;
	/**
     * @property $failCount
     * to hold total failed count
     */
	public $failCount 			= 0;

	/**
	 * @property $csvErrorFileName
	 * to hold csv file name which keeps the failed records
	 */
	public $csvErrorFileName	= '';
	public $csvErrorFilePath	= '';
	private $csvErrorHandle		= '';
	
	/**
	 * @property $csvSuccessFileName
	 * to hold csv file name which keeps the success records
	 */
	public $csvSuccessFileName	= '';
	public $csvSuccessFilePath	= '';
	private $csvSuccessHandle	= '';

	/**
	 * @property $dbCol
	 * to hold patient tables db columns
	 */
	private $dbCol = ['username', 'first_name', 'last_name', 'email', 'gender', 'country_code', 'phone_number', 'alt_country_code', 'alternate_number', 'date_of_birth', 'clinic', 'fax_country_code', 'fax_number', 'language', 'street', 'country', 'state', 'city', 'zipcode','subscriber_id','company_name','subscriber_relationship','group_name','sponsor','activation_date','termination_date'];
	/**
	 * @property $matchColumn
	 * to hold matched columns (predefined for sftp import) 
	 */
	private $matchColumn = ['username'=>'username', 'first_name'=>'first_name', 'last_name'=>'last_name', 'email'=>'email', 'gender'=>'gender', 'country_code'=>'country_code', 'phone_number'=>'phone_number', 'alt_country_code'=>'alt_country_code', 'alternate_number'=>'alternate_number', 'date_of_birth'=>'date_of_birth', 'clinic'=>'clinic', 'fax_country_code'=>'fax_country_code', 'fax_number'=>'fax_number', 'language'=>'language', 'street'=>'street', 'country'=>'country', 'state'=>'state', 'city'=>'city', 'zipcode'=>'zipcode','subscriber_id'=>'policy_id','company_name'=>'insurance_company','subscriber_relationship'=>'subscriber_relationship','group_name'=>'subgroup_identifier','sponsor'=>'sponsor','activation_date'=>'activation_date','termination_date'=>'termination_date'];


	const IS_VALID_TRUE 		= 1;
	const IS_VALID_FALSE 		= 0;
	const ACTION_CREATE 		= 'create'; 
	const ACTION_UPDATE 		= 'update';
	const ACTION_NOT_DEFINE 	= 'not define';
	const SAVE_STATUS_ERROR 	= 'error';
	const SAVE_STATUS_INSERTED 	= 'inserted';
	const SAVE_STATUS_UPDATED 	= 'updated';
	const SAVE_STATUS_INVALID 	= 'invalid';


	/**
	 * 
	 * @param \common\models\CsvUsers $csvUsers
	 * - 
	 */
	public function __construct(CsvUsers $csvUsers, $filePath=null) {
	    $this->csvUsers = $csvUsers;
	    $this->csvUsers->status = 'processing';
        $this->csvUsers->save(false);
        $this->csvName = $this->csvUsers['file_name'];
        if($filePath){
        	$this->filePath = $filePath; 
        }else{
        	// $this->filePath 			= yii::getAlias('@csv_users_path') . '/' . $this->csvName;
    		$this->filePath = Bucket::registerStreamWrapper($this->csvName,'csv-users');
        }
        

	}

	/**
	 * - set match columns of post if data mapped via user
	 * - this function is optional 
	 * - it would be called only when if column is mapped via user 
	 * - there is no need to call this function when csv is uploaded via SFTP
	 * @return $this
	 */
   	public function setMatchColumnFromPost(){
   		$matchColumn = json_decode($this->csvUsers['match_columns'], true);
   		$this->matchColumn = $matchColumn;
   		return $this;
   	}

   	private function setcsvErrorFile(){
   		$this->csvErrorFileName = uniqid() .'-'. $this->csvName;
        $this->csvErrorFilePath = yii::getAlias('@csv_users_path') . '/' . 'error-patient/' . $this->csvErrorFileName;
        // $this->csvErrorFilePath = Bucket::registerStreamWrapper($csvErrorFileName,'csv-users/error-patient');
        return $this;
   	}

   	private function setcsvSuccessFile(){
   		$this->csvSuccessFileName = uniqid() .'-'. $this->csvName;
        $this->csvSuccessFilePath = yii::getAlias('@csv_users_path') . '/' . 'success-patient/' . $this->csvSuccessFileName;
        // $this->csvSuccessFilePath = Bucket::registerStreamWrapper($csvSuccessFileName,'csv-users/success-patient');
        return $this;
   	}	

   	/**
   	 * - create a generator for accessing huge number of rows in one go 
   	 * - this function create a iterator 
   	 * - "yield" keyword help to create iterator 
   	 * - iterator does not occupy memory for all object in one go
   	 * @yield $row
   	 */
   	public function patientGenerator(){
   		
        $handle = fopen($this->filePath, 'r');

		$this->setcsvErrorFile()->csvErrorHandle = fopen($this->csvErrorFilePath , 'w');
        $this->setcsvSuccessFile()->csvSuccessHandle = fopen($this->csvSuccessFilePath , 'w');

        $i=0;
        while (($line = fgets($handle)) !== false) {
            
            # checking csv row is empty or not 
            if($this->checkRowIsEmptyOrValid($line)){
            	# convert srting to array 
                $lineArr = str_getcsv($line);
                if($i == 0){
                	# if very first row set as columns
                    $this->columns = $lineArr;
            		fputcsv($this->csvSuccessHandle , $this->columns);

                    fputcsv($this->csvErrorHandle, array_merge($this->columns,['errors']));
                }else{
                	if($this->columns){
                		# combine headers and values
                        try{

    	                    $row = array_combine($this->columns, $lineArr);
    	                    # map key value pair according to matchColumn
    	                    $row = $this->mapKeyValuePair($row);
    	                    # check action to perform 
    	                    $row['action'] = self::ACTION_NOT_DEFINE;
    	                    $row = $this->checkAction($row);
    	                    # apply validation 
    	                    $row['is_valid'] = self::IS_VALID_FALSE;
    	                    $row = $this->validateRow($row);
    	                    # save patient
    	                    $row['save_status'] = '';
    	                    $row = $this->savePatient($row);

    	                    $this->createPatientCsv($row);

    	                    yield $row;
                        }catch(\Exception $e){
                            throw new \Exception("Invalid csv row", 1, $e);
                            
                        }
                	}else{
                		# if header columns not found
                		throw new Exception("Invalid headers", 1);
                	}
                }
            }else{
            	continue;
            } 
            $i++;
        }
        fclose($handle);
        fclose($this->csvErrorHandle);
        fclose($this->csvSuccessHandle);
   	}
     
   	/**
   	 * -check empty row
   	 * @param $row (patient row)
   	 * @return boolean 
   	 */
   	private function checkRowIsEmptyOrValid($row){
   		$row = preg_replace("/[^a-zA-Z0-9\s]/", "", $row);
        $row = str_replace(" ", "", $row);
        $row = str_replace("\n", "", $row);
        if(strlen($row) > 3){
        	return true;
        }else{
        	return false;
        }
   	}

   	/**
   	 * - map key and value according to post\
   	 * @param $row (patient row)
   	 * @return $dbRow (patient row)
   	 */
   	private function mapKeyValuePair($row) {
        $dbRow = [];
        foreach ($this->dbCol as $k) {
            $dbRow[$k] = '';
            if (isset($this->matchColumn[$k]) && !empty($this->matchColumn[$k])) {
                $rowKey = $this->matchColumn[$k];
                if (isset($row[$rowKey]) && !empty($row[$rowKey])) {
                    $dbRow[$k] = $row[$rowKey];
                }
            }
        }
        $dbRow['orignal-row'] = $row;
        return $dbRow;
    }

    /**
     * - determine action create|update
     * @param  $patient (patient row)
     * @return $patient (patient row)
     */
    private function checkAction($patient){
    	if (isset($patient['username']) && !empty($patient['username'])) {
			$chekPatient = \common\models\eloquent\Patient::queryOnePatientByUsername($patient['username']);

            if (isset($chekPatient['id'])) {
                if( strcasecmp($chekPatient['first_name'], $patient['first_name']) == 0  &&
                    strcasecmp($chekPatient['last_name'],$patient['last_name']) == 0){
                	$patient['id']  = $chekPatient['id'];
                	$patient['action']  = self::ACTION_UPDATE;
                }else{
                	$patient['action']  = self::ACTION_CREATE;	
                }
            }else{
            	$patient['action']  = self::ACTION_CREATE;
            }
		}else{
			$chekPatient = \common\models\eloquent\Patient::queryOnePatientByFnameLname($patient['first_name'],$patient['last_name']);

			if (isset($chekPatient['id'])) {
				if($chekPatient['phone_number'] == $patient['phone_number'] || 
                    strcasecmp($chekPatient['email'],$patient['email']) == 0 ){
                	$patient['id']  = $chekPatient['id'];
                	$patient['action']  = self::ACTION_UPDATE;
                }else{
                	$patient['action']  = self::ACTION_CREATE;	
                }
            }else{
            	$patient['action']  = self::ACTION_CREATE;
            }
		}

		return $patient;
    }

    /**
     * - validate row
     * @param $patient (patient row) 
     * @return $patient|$mergeArray (patient row)
     */
    private function validateRow($patient){
    	$isError = '';
        $extraValidFields = [];
        if (empty($patient['first_name'])) {
            $isError .= 'First name is required, ';
        }
        if (empty($patient['last_name'])) {
            $isError .= 'Last name is required, ';
        }
        if (isset($patient['username']) && $patient['action'] != self::ACTION_UPDATE) {
            if (empty($patient['username'])) {
                if (!empty($patient['first_name']) && !empty($patient['last_name'])) {
                    $patient['username'] = $patient['first_name'] . $patient['last_name'] . '-' . substr(uniqid(true), 6, 6);
                }
            } else {
                if (is_numeric($patient['username'])) {
                    $patient['username'] = number_format($patient['username'], 0, '', '');
                }
                if (!empty($patient['username']) && preg_match('/\s/', $patient['username'])) {
                    $isError .= 'Space is not allowed in username, ';
                } else {
                    $chekUsername = \common\models\User::find()->where(['username' => $patient['username']])->one();
                    if (!empty($chekUsername)) {
                        $isError .= 'Username already exist, ';
                    }
                }
            }
        }

        
        if (isset($this->csvUsers['clinic_id']) && !empty($this->csvUsers['clinic_id'])) {
            $extraValidFields['clinic_id'] = $this->csvUsers['clinic_id'];
        } else {
            if (empty($patient['clinic'])) {
                $isError .= 'Clinic is required, ';
            } else {
                try {
                    $clinic_name = preg_replace("/[^a-zA-Z\s]/", "", trim($patient['clinic']));
                    $extraValidFields['clinic_id'] = \common\models\Clinic::find()->select('id')->where(['clinic_name' => $clinic_name])->scalar();
                } catch (\Exception $e) {
                    $extraValidFields['clinic_id'] = '';
                }
            }
        }
        

        if (!empty($patient['country'])) {
            try {
                $country_name = preg_replace("/[^a-zA-Z\s]/", "", trim($patient['country']));
                $country = \common\models\base\Country::find()->select('country_id')->where(['country_name' => $country_name])->scalar();
                if(isset($country) && $country!=''){
                    $extraValidFields['country_id'] = $country;
                }else{
                    $isError .= 'Invalid country, ';
                    # if any error accure of Illegal string or others
                    $extraValidFields['country_id'] = '';
                }
            } catch (\Exception $e) {
                $isError .= 'Invalid country, ';
                # if any error accure of Illegal string or others
                $extraValidFields['country_id'] = '';
            }
        } else {
            $extraValidFields['country_id'] = '';
        }

        if (!empty($patient['state'])) {
            if (!empty($extraValidFields['country_id'])) {

                try {
                    $state_name = preg_replace("/[^a-zA-Z\s]/", "", trim($patient['state']));
                    $state_id = \common\models\State::find()->select('id')->where(['state_name' => $state_name, 'country_id' => $extraValidFields['country_id']])->scalar();
                    if ($state_id) {
                        $extraValidFields['state_id'] = $state_id;
                    } else {
                        $isError .= 'State name doesn\'t exist in given country, ';
                        $extraValidFields['state_id'] = '';
                    }
                } catch (\Exception $e) {

                    $isError .= 'State name doesn\'t exist in given country, ';
                    # if any error accure of Illegal string or others
                    $extraValidFields['state_id'] = '';
                }
            } else {
                $isError .= 'Country name does not exist or enter full country name,';
            }
        } else {
            $extraValidFields['state_id'] = '';
        }


        if (!empty($patient['date_of_birth'])) {
            $time = strtotime($patient['date_of_birth']);
            $newformat = date('Y-m-d', $time);
            $patient['date_of_birth'] = trim($newformat);
        }

        if (!empty($patient['activation_date'])) {
            $time = strtotime($patient['activation_date']);
            $newformat = date('Y-m-d', $time);
            $patient['activation_date'] = trim($newformat);
        }

        if (!empty($patient['termination_date'])) {
            $time = strtotime($patient['termination_date']);
            $newformat = date('Y-m-d', $time);
            $patient['termination_date'] = trim($newformat);
        }

        if(!empty($patient['activation_date']) && !empty($patient['termination_date'])){
            $activationDate = new \DateTime($patient['activation_date']);
            $terminationDate = new \DateTime($patient['termination_date']);
            $interval = $activationDate->diff($terminationDate);

            if($interval->format('%R%a') < 0){
                $isError .= 'Termination Date must be greater than Activation Date, ';
            }
        }
  
        if (!empty($patient['phone_number'])) {

            if($this->checkExponnentNumber($patient['phone_number'])){
                $isError .= 'Please change your csv cell format for Phone Number, ';
            }
            if (empty($patient['country_code'])) {
                $isError .= 'Country code can not be empty if Phone number is available, ';
            }else{
                if($this->checkExponnentNumber($patient['country_code'])){
                    $isError .= 'Please change your csv cell format for Country Code, ';
                }
            }
        }

        if (!empty($patient['alternate_number'])) {
            if($this->checkExponnentNumber($patient['alternate_number'])){
                $isError .= 'Please change your csv cell format for Alternate Number, ';
            }

            if (empty($patient['alt_country_code'])) {
                $isError .= 'Alternate country code can not be empty if Alternate number is available, ';
            }else{
                if($this->checkExponnentNumber($patient['alt_country_code'])){
                    $isError .= 'Please change your csv cell format for Alternate Country Code, ';
                }
            }
        }

        if (!empty($patient['fax_number'])) {
            if($this->checkExponnentNumber($patient['fax_number'])){
                $isError .= 'Please change your csv cell format for Fax Number, ';
            }
            if (empty($patient['fax_country_code'])) {
                $isError .= 'Fax country code can not be empty if Fax number is available, ';
            }else{
                if($this->checkExponnentNumber($patient['fax_country_code'])){
                    $isError .= 'Please change your csv cell format for Fax Country Code, ';
                }
            }
        }

        if (!empty($patient['sponsor'])) {
            if ( preg_match('/^[yY][eE][sS]$/', trim($patient['sponsor'])) ) {
                $patient['sponsor'] = 1;
            }else{
                $patient['sponsor'] = 0;
            }
        }else{
            $patient['sponsor'] = 0;
        }

        if ( !empty($patient['group_name']) ) {
            if( isset($extraValidFields['clinic_id']) ) {
                $group = \common\models\Group::find()->bySameName(trim($patient['group_name']))->byClinicId($extraValidFields['clinic_id'])->one();
                if(isset($group['id'])){
                    $extraValidFields['group_id'] = $group['id'];
                }else{

                    $isError .= 'Group name does not exist, ';
                }
            }else{
                
                $isError .= 'Group name does not exist, ';
            }
        }    

        if (!empty($patient['zipcode'])) {
            if (preg_match('/[^a-zA-Z0-9]/', $patient['zipcode'])) {
                $isError .= 'Invalid zipcode, ';
            }
        }

        if ($isError != '') {
        	$patient['is_valid'] = self::IS_VALID_FALSE;
            $patient['orignal-row']['errors'] = $isError;
            return $patient;
        } else {
        	$patient['is_valid'] = self::IS_VALID_TRUE;
            $mergeArray = array_merge($patient, $extraValidFields);
            return $mergeArray;
        }
    }


    private function checkExponnentNumber($string){
        $reg = '/^[-+]?[0-9]*\.?[0-9]+([eE][-+]?[0-9]+)$/';
        if(preg_match($reg, $string)){
            return true; 
        }
        return false;
    }

    /**
     * - save patient 
     * @param $patient (patient row)
     * @return $patient (patient row)
     */
    private function savePatient($patient){
    	try{	
    		if(isset($patient['is_valid']) && $patient['is_valid']){
    			if($patient['action'] == self::ACTION_CREATE){
    				$this->insertCount++;
    				$patient['save_status'] = self::SAVE_STATUS_ERROR;

		    	    $model = new Patients();
		    	    $res = $model->addCsvPatientCmd($patient);
		    	    if ($res && is_object($res) && isset($res->id)) {
		    	       $patient['save_status'] = self::SAVE_STATUS_INSERTED;
		    	    } else {
		    	        if (is_object($res)) {
		    	            if (!empty($res->errors)) {
		    	               $modelError = '';
		    	                foreach ($res->errors as $key => $value) {
		    	                   $modelError .= $value[0] . ', ';
		    	                }
		    	                if ($modelError != '') {
		    	                    $patient['orignal-row']['errors'] = $modelError;
		    	       				$patient['save_status'] = self::SAVE_STATUS_ERROR;
		    	                }
		    	            }
		    	        }
		    	    }
    			}else if($patient['action'] == self::ACTION_UPDATE){

    				$post = $patient;
    				unset($post['username']);
    				unset($post['orignal-row']);
    				unset($post['action']);
    				unset($post['is_valid]']);
    				unset($post['save_status']);
    				$post = array_filter($post,function($value) { return $value !== ''; });
    				// return $post;
    				$model = new Patients();
		    	    $res = $model->updatePatientCmd($patient['id'], $post);
		    	    
		    	    if ($res && is_object($res) && isset($res->id) && empty($res->errors)) {
		    	    	$this->updateCount++;
		    	       $patient['save_status'] = self::SAVE_STATUS_UPDATED;
		    	    } else {
		    	        if (is_object($res)) {
		    	            if (!empty($res->errors)) {
		    	               $modelError = '';
		    	                foreach ($res->errors as $key => $value) {
		    	                   $modelError .= $value[0] . ', ';
		    	                }
		    	                if ($modelError != '') {
		    	                    $patient['orignal-row']['errors'] = $modelError;
		    	                    $this->failCount++;
		    	       				$patient['save_status'] = self::SAVE_STATUS_ERROR;

		    	                }
		    	            }
		    	        }
		    	    }

    			}else {
    				$this->failCount++;
    				$patient['save_status'] = self::SAVE_STATUS_INVALID;
    			}
    		}else{
    			$this->failCount++;
    			$patient['save_status'] = self::SAVE_STATUS_INVALID;
    		}

    		return $patient;
    	}catch(\Exception $e){
    		$patient['error_obj'] = $e->__toString();
    		$patient['save_status'] = self::SAVE_STATUS_ERROR;
    		$this->failCount++;
    		return $patient;
    	}
    }


    /**
     * write csv file 
     * @param $patient
     * @return  createPatientSuccessCsv|createPatientErrorCsv
     */
    private function createPatientCsv($patient){
    	if($patient['save_status'] == self::SAVE_STATUS_UPDATED || $patient['save_status'] == self::SAVE_STATUS_INSERTED){
    		return $this->createPatientSuccessCsv($patient);
    	}else{
    		return $this->createPatientErrorCsv($patient);
    	}
    }

    /**
     * - create error file 
     * @param $patient (patient row)
     * @return $this
     */
    private function createPatientErrorCsv($patient) {
    	try{

            fputcsv($this->csvErrorHandle, $patient['orignal-row']);
            return $this;       
    	}catch(\Exception $e){
    		CmdLogger::errorLog("error in csv error record writing ", $e->__toString());
            return $this;       
    	}
    	
    }

    /**
     * - create success file 
     * @param $patient
     * @return $this 
     */
    private function createPatientSuccessCsv($patient) {
        try{

            fputcsv($this->csvSuccessHandle , $patient['orignal-row']);
            return $this;       
    	}catch(\Exception $e){
    		CmdLogger::errorLog("error in csv success record writing ", $e->__toString());
            return $this;       
    	}
    }

    /**
     * - used to send completion mail 
     */
    public function sendCsvProceedMail() {
        try {

            $admin_email = Utility::getConfig('admin_email');
            $recipient_email = Utility::getConfig('csv_email_recipient');
            $clinicLogo = 'test001.jpg';
            $clinic_name = '';
            if(isset($this->csvUsers['clinic_id'])){
                $clinicDetails = \common\models\eloquent\Clinic::queryOneClinicDetailsByClinicId($this->csvUsers['clinic_id']);
                if(isset($clinicDetails['id'])){
                    $recipient_email = $clinicDetails['email'];
                    $clinic_name = $clinicDetails['clinic_name'];
                    $clinicLogo = $clinicDetails['logo'];
                }
            }
            $logo = CmdUtility::checkClinicEmailLogoExist('test001.jpg', 'logo/thumb');
            $template = EmailTemplate::find()->byTitle('csv_users_report')->one();
            $csvErrLink = '';
            if ($this->csvUsers->fail_csv_url) {
                $link = yii::getAlias('@base_url') . '/externallinks?id=' . $this->csvUsers->download_token;
                $csvErrLink = '<a href="'.$link.'" target="_blank">click here</a>';
            }

            $data = [
                '{%csvname%}' => $this->csvUsers->original_name,
                '{%clinic_name%}' => $clinic_name,
                '{%csverrlink%}' => $csvErrLink,
                '{%total%}' => ($this->csvUsers->total_record) ? $this->csvUsers->total_record : 0, // changed 
                '{%success%}' => ($this->csvUsers->success) ? $this->csvUsers->success : 0,
                '{%fail%}' => ($this->csvUsers->fail) ? $this->csvUsers->fail : 0,
                '{%logo%}' => $logo
            ];

            $content = Utility::changeValues($data, $template->content);
            Utility::sendEmail($recipient_email, $admin_email, '', "CSV Users Report", $content);
            # send mail to admin 
            Utility::sendEmail(Utility::getConfig('csv_email_recipient'), $admin_email, '', "CSV Users Report", $content);

            // for testing purpose 
            $data['{%csverrlink%}'] = '';
            $content = Utility::changeValues($data, $template->content);
            CmdUtility::sendDevErrorsMail('CSV Users Report V2------->', $content);
        } catch (\Exeption $e) {
            $error = $e->__toString();
            CmdUtility::sendDevErrorsMail('sendCsvProceedMail V2------->', $error);
        }
    }

    /**
     * - send invalid csv  mail
     * - to clinic mail id or csv_email_recipient
     */
    public function invalidCsvMail() {
        try {

            $admin_email = Utility::getConfig('admin_email');
            $recipient_email = Utility::getConfig('csv_email_recipient');
            $clinicLogo = 'test001.jpg';
            $clinic_name = '';
            if(isset($this->csvUsers['clinic_id'])){
                $clinicDetails = \common\models\eloquent\Clinic::queryOneClinicDetailsByClinicId($this->csvUsers['clinic_id']);
                if(isset($clinicDetails['id'])){
                    $recipient_email = $clinicDetails['email'];
                    $clinic_name = $clinicDetails['clinic_name'];
                    $clinicLogo = $clinicDetails['logo'];
                }
            }
            $logo = CmdUtility::checkClinicEmailLogoExist($clinicLogo, 'logo/thumb');
            $template = EmailTemplate::find()->byTitle('invalid_csv_report')->one();
            

            $data = [
                '{%csvname%}' => $this->csvUsers->original_name,
                '{%clinic_name%}' => $clinic_name,
                '{%logo%}' => $logo
            ];

            $content = Utility::changeValues($data, $template->content);
            Utility::sendEmail($recipient_email, $admin_email, '', "Invalid CSV", $content);
            # send mail to admin 
            Utility::sendEmail(Utility::getConfig('csv_email_recipient'), $admin_email, '', "Invalid CSV", $content);

            // for testing purpose 
            CmdUtility::sendDevErrorsMail("Invalid CSV-------".$recipient_email, $content);
        } catch (\Exeption $e) {
            $error = $e->__toString();
            CmdUtility::sendDevErrorsMail('sendCsvProceedMail V2------->', $error);
        }
    }

   
}
