<?php

namespace console\models;

use Yii;
use yii\base\Model;
use yii\helpers\ArrayHelper;
use common\models\PatientEmrLog;
use api\models\Patients;
use api\components\Utility;
use common\models\CsvUsers;
use common\models\EmailTemplate;
use console\components\CmdUtility;
use api\models\Doctors;

class CsvDoctor extends Model {

    private static $sendMailDevloper = "harishm@neuronsolutions.com";

//    private static $csvPath = "D:\\xampp\\htdocs\\careclixnew\\api\\web\\uploads\\csv-users\\"; // local window
    // private static $csvPath = "/home/codian5/public_html/careclix/api/web/uploads/csv-users/"; // careclix.codiant.com ubuntu

    public static function proceedCsv($csv_id) {

        try {

            $csvDetails = CsvUsers::find()->where(['id' => $csv_id])->andWhere(['<>', 'status', 'completed'])->one();

            if (!empty($csvDetails)) {
                $matchColumn = json_decode($csvDetails['match_columns'], true);
                self::uploadCsv($matchColumn, $csvDetails);
            } else {
                throw new \Exception("Record not found", 1);
            }
        } catch (\Exception $e) {
            $error = $e->__toString();
            self::sendCsvErrorsMailCmd('proceedCsv------->' . $error);
        }
    }

    /**
     * @for csv upload
     * @param $param,$appointmentId
     * @updateA 270118  
     */
    public static function uploadCsv($post, $csvDetails) {

        try {

            $dbCol = ['username', 'first_name', 'last_name', 'email', 'date_of_birth', 'gender', 'country_code',
                'phone_number', 'alt_country_code', 'alternate_number', 'title', 'clinic',
                'medical_school', 'website', 'residency', 'fellowship', 'speciality', 'degree', 'npi_number',
                'street', 'country', 'state', 'city', 'zipcode',
                'mode_of_appointment', 'payment_mode', 'update_questionnaire', 'reason_for_visit', 'medical_license_country', 'medical_license_state', 'expiration_date'];

            $csvName = $csvDetails['file_name'];
            $filePath = yii::getAlias('@csv_users_path') . '/' . $csvName;

            if (($handle = fopen($filePath, "r")) !== FALSE) {

                $csvData = file($filePath, FILE_SKIP_EMPTY_LINES);

                $csvData = array_filter($csvData, function($val) {
                    $tmp = preg_replace("/[^a-zA-Z0-9\s]/", "", $val);
                    $tmp = str_replace(" ", "", $tmp);
                    $tmp = str_replace("\n", "", $tmp);
                    return strlen($tmp) > 3;
                });

                $csv = array_map("str_getcsv", $csvData);
                $keys = array_shift($csv);


                foreach ($csv as $i => $row) {
                    $csv[$i] = array_combine($keys, $row);
                }


                $saveData = [];
                if (!empty($csv)) {
                    $i = 0;
                    foreach ($csv as $row) {
                        $saveData[$i] = self::setMapData($row, $dbCol, $post);
                        $i++;
                    }
                }

                self::insertDoctor($saveData, $csvName, $csvDetails);
            }
        } catch (\Exception $e) {
            $error = $e->__toString();
            self::sendCsvErrorsMailCmd('uploadCsv------->' . $error);
        }
    }

    private static function setMapData($row, $dbCol, $post) {
        $dbRow = [];
        foreach ($dbCol as $k) {
            $dbRow[$k] = '';
            if (isset($post[$k]) && !empty($post[$k])) {
                $rowKey = $post[$k];
                if (isset($row[$rowKey]) && !empty($row[$rowKey])) {
                    $dbRow[$k] = $row[$rowKey];
                }
            }
        }
        $dbRow['orignal-row'] = $row;
        return $dbRow;
    }

    public static function insertDoctor($saveData, $csvName, $csvDetails) {
        try {

            if (!empty($saveData)) {
                $validArray = [];
                $successArray = [];
                $errorArray = [];
                foreach ($saveData as $doctor) {
                    $isError = '';
                    $extraValidFields = [];

                    /**
                     * For first_name and last_name
                     */
                    if (empty($doctor['first_name'])) {
                        $isError .= 'First name is required, ';
                    }
                    if (empty($doctor['last_name'])) {
                        $isError .= 'Last name is required, ';
                    }
                    //* **********************************End Name********************************************** */
                    /**
                     * For Username
                     */
                    if (isset($doctor['username']) && !empty($doctor['username'])) {
                        $chekUsername = \common\models\User::find()->where(['username' => $doctor['username']])->one();
                        if (!empty($chekUsername)) {
                            $isError .= 'Username already exist, ';
                        } else {
                            if (is_numeric($doctor['username'])) {
                                $doctor['username'] = number_format($doctor['username'], 0, '', '');
                            }
                            if (!empty($doctor['username']) && preg_match('/\s/', $doctor['username'])) {
                                $isError .= 'Space is not allowed in username, ';
                            }
                        }
                    } else {
                        $isError .= 'Username is required, ';
                    }
                    //* *************************************End username******************************************* */
                    /**
                     * For doctor clinics
                     */
                    if (isset($csvDetails['clinic_id']) && !empty($csvDetails['clinic_id'])) {
                        $extraValidFields['clinic_id'] = Doctors::getClinicIds(trim($doctor['clinic']));
                    } else {
                        if (empty($doctor['clinic'])) {
                            $isError .= 'Clinic is required, ';
                        } else {
                            try {
                                $extraValidFields['clinic_id'] = Doctors::getClinicIds(trim($doctor['clinic']));
                            } catch (\Exception $e) {
                                $extraValidFields['clinic_id'] = '';
                                $isError .= 'Clinic is required, ';
                            }
                        }
                    }
                    //* *************************************End date of clinics******************************************* */
                    /**
                     * For country
                     */
                    if (!empty($doctor['country'])) {
                        try {
                            $country_name = preg_replace("/[^a-zA-Z\s]/", "", trim($doctor['country']));
                            $extraValidFields['country_id'] = \common\models\base\Country::find()->select('country_id')->where(['country_name' => $country_name])->scalar();
                        } catch (\Exception $e) {
                            $isError .= 'Invalid country, ';
                            # if any error accure of Illegal string or others
                            $extraValidFields['country_id'] = '';
                        }
                    } else {
                        $isError .= 'Country is required, ';
                    }

                    //* ***************************************End Country***************************************** */
                    /**
                     * For state
                     */
                    if (!empty($doctor['state'])) {
                        if (!empty($extraValidFields['country_id'])) {
                            try {
                                $state_name = preg_replace("/[^a-zA-Z\s]/", "", trim($doctor['state']));
                                $state_id = \common\models\State::find()->select('id')->where(['state_name' => $state_name, 'country_id' => $extraValidFields['country_id']])->scalar();
                                if ($state_id) {
                                    $extraValidFields['state_id'] = $state_id;
                                } else {
                                    $isError .= 'State name is wrong or state doesn\'t exist in given country, ';
                                    $extraValidFields['state_id'] = '';
                                }
                            } catch (\Exception $e) {

                                $isError .= 'State name is wrong or state doesn\'t exist in given country, ';
                                # if any error accure of Illegal string or others
                                $extraValidFields['state_id'] = '';
                            }
                        } else {
                            $isError .= 'State name is wrong or state doesn\'t exist, ';
                        }
                    } else {
                        $extraValidFields['state_id'] = '';
                    }

                    //* **************************************End date of state****************************************** */
                    /**
                     * City
                     */
                    if (empty($doctor['city'])) {
                        $isError .= 'City is required, ';
                    }

                    //* ***********************************End City********************************************* */
                    /**
                     * For date of birth
                     */
                    if (!empty($doctor['date_of_birth'])) {
                        $time = strtotime($doctor['date_of_birth']);
                        $newformat = date('Y-m-d', $time);
                        $extraValidFields['date_of_birth'] = trim($newformat);
                        if ($extraValidFields['date_of_birth'] == '1970-01-01') {
                            $isError .= 'Date format of DOB should be dd-mm-yyyy, ';
                        }
                    } else {
                        $isError = 'Date of birth can not be empty, ';
                        $extraValidFields['date_of_birth'] = '';
                    }

                    if (!empty($extraValidFields['date_of_birth'])) {
                        if ($extraValidFields['date_of_birth'] >= date('Y-m-d')) {
                            $isError .= 'Date of birth can not be greater then today\'s date, ';
                        }
                    }

                    if (!empty($extraValidFields['date_of_birth']) && $extraValidFields['date_of_birth'] == '1970-01-01') {
                        $isError .= 'Date format of DOB should be dd-mm-yyyy, ';
                    }

                    //* *************************************End date of birth******************************************* */
                    /**
                     * For Phone number
                     */
                    if (!empty($doctor['phone_number'])) {
                        if (empty($doctor['country_code'])) {
                            $isError .= 'Country code can not be empty if Phone number is available, ';
                        }
                    } else {
                        $isError .= 'Phone Number is required, ';
                    }
                    //* **************************************End Phone Number****************************************** */
                    /**
                     * For Alternate Number
                     */
                    if (!empty($doctor['alternate_number'])) {
                        $extraValidFields['alt_country_code'] = $doctor['alt_country_code'];
                        if (empty($doctor['alt_country_code'])) {
                            $isError .= 'Alternate country code can not be empty if Alternate number is available, ';
                        }
                    }

                    //* *************************************End For Alternate Number******************************************* */
                    /**
                     * For Fax Number
                     */
                    if (!empty($doctor['fax_number'])) {
                        $extraValidFields['fax_number'] = $doctor['fax_number'];
                        if (empty($doctor['fax_country_code'])) {
                            $isError .= 'Fax country code can not be empty if Fax number is available, ';
                        }
                    }
                    //* **************************************End For Fax Number****************************************** */
                    /**
                     * Reason for visit
                     */
                    if (!empty($doctor['reason_for_visit'])) {
                        $extraValidFields['reason_for_visit'] = $doctor['reason_for_visit'];
                    } else {
                        $isError .= 'Reason for visit is required, ';
                    }

                    //* ****************************************End Reason for visit**************************************** */
                    /**
                     * Payment Mode
                     */
                    if (!empty($doctor['payment_mode'])) {
                        $extraValidFields['payment_mode'] = ($doctor['payment_mode'] == 'paid') ? 'paid' : 'free'; // added
                    }

                    //* ***************************************End Payment Mode ***************************************** */
                    /**
                     * speciality
                     */
                    if (isset($doctor['speciality']) && !empty($doctor['speciality'])) {
                        $extraValidFields['speciality_id'] = Doctors::getSpecialityIds($doctor['speciality']);
                        if (empty($extraValidFields['speciality_id']) || $extraValidFields['speciality_id'] == '') {
                            $isError .= 'Speciality can not be empty or speciality name is wrong,  ';
                        }
                    } else {
                        $isError .= 'Speciality can not be empty or speciality name is wrong,  ';
                    }

                    if (isset($extraValidFields['speciality_id']) && !empty($extraValidFields['speciality_id'])) {
                        $specialityIds = explode(',', $extraValidFields['speciality_id']);
                        if (count($specialityIds) > 3) {
                            $isError .= 'Speciality can not be more than 3, ';
                        }
                    }

                    //* ***************************************End speciality ***************************************** */
                    /**
                     * Title
                     */
                    if (isset($doctor['title']) && !empty($doctor['title'])) {
                        $title = trim($doctor['title']);
                        $extraValidFields['title'] = ucfirst($title); // first case upper
                        $tmp_title = strtolower($extraValidFields['title']);
                        if ($tmp_title == 'dr' or $tmp_title == 'mr' or $tmp_title == 'ms' or $tmp_title == 'mrs') {
                            
                        } else {
                            $isError .= 'Incorrect Title used, ';
                            $extraValidFields['title'] = '';
                        }
                    } else {
                        $isError .= 'Title is required, ';
                    }

                    //* **************************************End Title****************************************** */
                    /**
                     * Mode of appointment
                     */
                    if (!empty($doctor['mode_of_appointment'])) {
                        $removeSpace = trim($doctor['mode_of_appointment']);
                        $extraValidFields['mode_of_appointment'] = preg_replace('/\s+/', '', $removeSpace); // remove space 
                    } else {
                        $isError .= 'Mode of appointment is required, ';
                    }
                    //* ****************************************End Mode of appointment**************************************** */
                    /**
                     * Degree
                     */
                    if (!empty($doctor['degree'])) {
                        $extraValidFields['degree'] = Doctors::getDegrees($doctor['degree']);
                        if (empty($extraValidFields['degree'])) {
                            $isError .= 'Degree is required, ';
                        }
                    } else {
                        $isError .= 'Degree is required, ';
                    }

                    //* **************************************End Degree****************************************** */
                    /**
                     * Gender
                     */
                    if (!isset($doctor['gender']) || empty($doctor['gender'])) {
                        $isError .= 'Gener is required, ';
                    }

                    //* ****************************************End Gender**************************************** */
                    /**
                     * zipcode
                     */
                    if (empty($doctor['zipcode'])) {
                        $isError .= 'Zipcode is required, ';
                    }
                    //* ****************************************End zipcode**************************************** */
                    /**
                     * Email
                     */
                    if (empty($doctor['email'])) {
                        $isError .= 'Email is required, ';
                    } else {
                        if (preg_match("/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,6}$/ix", $doctor['email'])) {
                            $extraValidFields['email'] = $doctor['email'];
                        } else {
                            $isError .= 'Invaild email address, ';
                        }
                    }
                    //* ************************************End Email******************************************** */
                    /**
                     * Medical License Country
                     */
                    if (!empty($doctor['medical_license_country'])) {
                        $extraValidFields['medical_license_country'] = \common\models\base\Country::find()->select('country_id')->where(['country_name' => trim($doctor['medical_license_country'])])->scalar();
                        if (empty($extraValidFields['medical_license_country'])) {
                            $isError .= 'Medical license country can not be empty or country name is wrong, ';
                            $extraValidFields['medical_license_country'] = '';
                        }
                    } else {
                        $isError .= 'Medical license country can not be empty or country name is wrong, ';
                    }

                    //* *************************************** End Medical License Country ***************************************** */
                    /**
                     * Medical License state
                     */
                    if (!empty($doctor['medical_license_state'])) {
                        $extraValidFields['medical_license_state_name'] = $doctor['medical_license_state'];
                        if ($extraValidFields['medical_license_state_name'] != '') {
                            $extraValidFields['medical_license_state'] = \common\models\State::find()->select('id')->where(['state_name' => trim($doctor['medical_license_state'])])->scalar();
                            if ($extraValidFields['medical_license_state'] == '') {
                                $extraValidFields['medical_license_state'] = '-';
                                $isError .= 'Medical license state name is wrong or state doesn\'t exist, ';
                            }
                        } else {
                            $extraValidFields['medical_license_state'] = '-';
                            $isError .= 'Medical license state name is wrong or state doesn\'t exist, ';
                        }
                    }

                    if (isset($extraValidFields['medical_license_state']) && !empty($extraValidFields['medical_license_state']) && is_numeric($extraValidFields['medical_license_state'])) {
                        $stateCheck = \common\models\State::find()
                                ->select('country_id')
                                ->where(['id' => $extraValidFields['medical_license_state']])
                                ->scalar();
                        if ($stateCheck != $extraValidFields['medical_license_state']) {
                            $isError .= 'Medical license state name is wrong or state doesn\'t exist in given country, ';
                        }
                    }

                    //* **************************************End Medical License Expiration state****************************************** */
                    
                    /**
                     * Medical License Expiration date
                     */
                    if (!empty($doctor['expiration_date'])) {
                        $doctor['expiration_date'] = $doctor['expiration_date'];
                        $time = strtotime($doctor['expiration_date']);
                        $newformat = date('Y-m-d', $time);
                        $extraValidFields['expiration_date'] = trim($newformat);
                    } else {
                        $isError .= 'License expiry date can not be empty, ';
                    }

                    if (!empty($extraValidFields['expiration_date']) && $extraValidFields['expiration_date'] == '1970-01-01') { // added
                        $isError .= 'Date format of expiration date should be yyyy-mm-dd, ';
                    }

                    if (isset($extraValidFields['expiration_date']) && !empty($extraValidFields['expiration_date']) && $extraValidFields['expiration_date'] != '1970-01-01') {
                        $current_date = date('Y-m-d');
                        if ($current_date > $extraValidFields['expiration_date']) {
                            $errorMessage .= 'License expiration date should be greater than today\'s date, ';
                        }
                    }

                    //* ************************************End Medical License Expiration date ******************************************** */

                    
                    if ($isError != '') {
                        $doctor['orignal-row']['errors'] = $isError;
                        $errorArray[] = $doctor;
                    } else {
                        $mergeArray = array_merge($doctor, $extraValidFields);
                        $validArray[] = $mergeArray;
                    }
                }    
                
                
                if (!empty($validArray)) {
                    foreach ($validArray as $data) {
                        
                        $doc = new Doctors();

                        $doc->saveDoctorData($data);
                                                
                        //$res = api\models\Doctors::addCsvDoctorCmd($data);
                        
                    }
                }
                 

                $successCount = 0;
//                if (!empty($successArray)) {
//                    $csvSuccessFileName = uniqid() . '-' . $csvName;
//                    $successCsv = self::createPatientSuccessCsv($successArray, $csvSuccessFileName);
//                    $successCount = count($successArray);
//                    $csvDetails->success = $successCount;
//                    $csvDetails->success_csv_url = $csvSuccessFileName;


                    // if ($result) {
                    //     self::sendCsvErrorsMail($csvErrorFileName,$originalName);
                    // }
//                }

                $failCount = 0;
                if (!empty($errorArray)) {
                    $csvErrorFileName = uniqid() . '-' . $csvName;
                    $errorCsv = self::createPatientErrorCsv($errorArray, $csvErrorFileName);
                    $failCount = count($errorArray);
                    $csvDetails->fail = $failCount;
                    $csvDetails->fail_csv_url = $csvErrorFileName;
                    // if ($result) {
                    //     self::sendCsvErrorsMail($csvErrorFileName,$originalName);
                    // }
                }

                $csvDetails->total_record = $successCount + $failCount;
                //$csvDetails->status = 'completed';
                $csvDetails->save(false);
                // print_r($errorArray);
                // print_r($validArray);
                // var_dump($successCount);
                // var_dump($failCount);



                self::sendCsvProceedMail($csvDetails);

                die;
            }
        } catch (\Exception $e) {
            $error = $e->__toString();
            self::sendCsvErrorsMailCmd('insertPatient------->' . $error);
        }
    }

    public static function createPatientErrorCsv($errorArray, $csvErrorFileName) {
        if (!empty($errorArray)) {
            $columnHeader = array_keys($errorArray[0]['orignal-row']);

            // get file path
            $csvErrorFilePath = yii::getAlias('@csv_users_path') . '/';
            $file = fopen($csvErrorFilePath . 'error-patient/' . $csvErrorFileName, 'w');
            // $file = fopen($csvErrorFilePath . 'error-patient/' . $csvErrorFileName, 'w');
            // save the column headers
            fputcsv($file, $columnHeader);

            foreach ($errorArray as $val) {
                fputcsv($file, $val['orignal-row']);
            }
            // Close the file
            fclose($file);
            return true;
        } else {
            return false;
        }
    }

    public static function createPatientSuccessCsv($successArray, $csvSuccessFileName) {
        if (!empty($successArray)) {
            $columnHeader = array_keys($successArray[0]['orignal-row']);

            // get file path
            $csvErrorFilePath = yii::getAlias('@csv_users_path') . '/';
            $file = fopen($csvErrorFilePath . 'error-patient/' . $csvErrorFileName, 'w');
            // $file = fopen($csvSuccessFilePath . 'success-patient/' . $csvSuccessFileName, 'w');
            // save the column headers
            fputcsv($file, $columnHeader);

            foreach ($successArray as $val) {
                fputcsv($file, $val['orignal-row']);
            }
            // Close the file
            fclose($file);
            return true;
        } else {
            return false;
        }
    }

    public static function sendCsvProceedMail($csvDetails) {
        try {

            $admin_email = Utility::getConfig('admin_email');
            $recipient_email = Utility::getConfig('csv_email_recipient');
            $template = EmailTemplate::find()->byTitle('csv_users_report')->one();
            $logo = CmdUtility::checkClinicEmailLogoExist('test001.jpg', 'logo/thumb');
            $csvErrLink = '';
            if ($csvDetails->fail_csv_url) {
                $csvErrLink = yii::getAlias('@api_image_upload') . '/csv-users/error-patient/' . $csvDetails->fail_csv_url;
            }

            $data = [
                '{%csvname%}' => $csvDetails->original_name,
                '{%csverrlink%}' => $csvErrLink,
                '{%total%}' => ($csvDetails->total_record) ? $csvDetails->total_record : 0, // changed 
                '{%success%}' => ($csvDetails->success) ? $csvDetails->success : 0,
                '{%fail%}' => ($csvDetails->fail) ? $csvDetails->fail : 0,
                '{%logo%}' => $logo
            ];

            $content = Utility::changeValues($data, $template->content);
            Utility::sendEmail($recipient_email, $admin_email, '', "CSV Users Report", $content);

            // for testing purpose 
            Utility::sendEmail(self::$sendMailDevloper, $admin_email, '', "CSV Users Report", $content);
        } catch (\Exeption $e) {
            $error = $e->__toString();
            self::sendCsvErrorsMailCmd('sendCsvProceedMail------->' . $error);
        }
    }

    public static function sendCsvErrorsMailCmd($content) {
        $admin_email = Utility::getConfig('admin_email');
        $to = self::$sendMailDevloper;
        Utility::sendEmail($to, $admin_email, '', "Csv Throw Error", $content);
    }

    /* public static function checkKeyExist($row, $dbCol, $post){
      $dbRow = [];
      foreach($dbCol as $k){
      if($k === 'email'){
      if(array_key_exists($post[$k],$row)){
      if(!empty($row[$k])){
      $email = self::checkEmailExist($row, $k, $post);
      if(!empty($email)){
      $dbRow[$k] = ucfirst ($k)." already exist";
      }else{
      $dbRow[$k] = $row[$k];
      }
      }
      else
      $dbRow[$k] = ucfirst ($k)." is required";
      }
      }elseif($k === 'username'){
      if(array_key_exists($post[$k],$row)){
      if(!empty($row[$k])){
      $email = \common\models\User::find()->where(['username' => $row[$k]])->one();
      if(!empty($email)){
      $dbRow[$k] = ucfirst ($k)." already exist";
      }else{
      $dbRow[$k] = uniqid().'-'.$row['first_name'];
      }
      }
      else{
      $dbRow[$k] = $row[$k];
      }
      }
      }else{
      if(array_key_exists($post[$k],$row)){
      if(!empty($row[$k]))
      $dbRow[$k] = $row[$k];
      else
      $dbRow[$k] = ucfirst ($k)." is required";
      }
      }
      }
      return $dbRow;
      }

      public static function checkEmailExist($row, $k, $post){
      $email = \common\models\User::find()->where(['email' => $row[$k]])->one();
      return $email;
      } */
}
