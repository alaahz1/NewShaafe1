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
use common\models\Bucket;
use common\models\ClinicSftpUser;

use console\components\CmdUtility;

class SftpPatient extends Model {

    private static $directoryPath = "/home/cc-clinic";#server path 
    // private static $directoryPath = "E:\careclix\csv-test";#server path 
    private static $sendMailDevloper = "sudhirp@neuronsolutions.com";

    /**
     * - used to scan dir and process files
     * - check file already proceed or not 
     * - if not proceed then add a entry in db
     * - then return all file for process
     * @return array 
     */
    public static function scanSftpUserDirectoryAndExecute(){
        $filesPath = []; 
        try{
            $sftpUsers = ClinicSftpUser::find()->all();
            foreach ($sftpUsers as $key => $value) {
                $tmpDirPath = self::$directoryPath. '/'. $value->username; 
                if(is_dir($tmpDirPath)){
                    if ($dh = opendir($tmpDirPath)) {
                        while (($file = readdir($dh)) !== false) {
                            if($file != "." && $file != ".."){
                                if(is_file($tmpDirPath.'/'.$file)){
                                    $csvPattern = '/.+(\.csv)$/';
                                    if(preg_match($csvPattern, $file)){
                                        # check file entry in database by file name and clinic id 
                                        $isFileExist = CsvUsers::find()->byOrignalName($file)->byClinicId($value->clinic_id)->one();
                                        if(!isset($isFileExist['id'])){

                                            # add entry into csv_users 
                                            $csvData = ['file_name'=>$file,'clinic_id'=>$value->clinic_id];
                                            $csvUsers = self::insertCsvUsers($csvData);

                                            if(isset($csvUsers['id'])){
                                                $filesPath[] = 
                                                    [   "file_path" => $tmpDirPath.'/'.$file,
                                                        "clinic_id" => $value->clinic_id,
                                                        "file_name" => $file,
                                                        "csv_users_id" => $csvUsers['id'],
                                                        "user_path"=>$tmpDirPath
                                                    ];
                                            }
                                        }
                                    }
                                }
                            }
                        }
                        closedir($dh);
                    }   
                }
            }
            return $filesPath;
        }catch(\Exception $e){
            $error = $e->__toString();
             self::sendCsvErrorsMailCmd('scanSftpUserDirectoryAndExecute------->' . $error);
        }
        
    }

    /**
     * insert into csv_users table 
     */
    private static function insertCsvUsers($post) {
        $model = new CsvUsers();
        
        $orginalName = $post['file_name'];
        $model->user_type = 'patient';
        $model->status = 'processing';
        $model->created_by = 1;
        $model->original_name = $post['file_name'];            
        $model->file_name = $post['file_name'];    
        $model->clinic_id = $post['clinic_id'];            
        if ($model->save()) {                
            return $model;
        }else{
            return $model;
        }
    }

    /**
     * - read csv file
     * - map data with column
     * - then check entry in db
     * @param $fileDetail
     */
    public static function importCsv($fileDetail) {
        try {
            $filePath=$fileDetail['file_path'];
            $csvName=$fileDetail['file_name'];
            $clinic_id=$fileDetail['clinic_id'];
            $csv_users_id=$fileDetail['csv_users_id'];
            $user_path=$fileDetail['user_path'];
                    
            $dbCol = ['username', 'first_name', 'last_name', 'email', 'gender', 'country_code', 'phone_number', 'alt_country_code', 'alternate_number', 'date_of_birth', 'clinic', 'fax_country_code', 'fax_number', 'language', 'street', 'country', 'state', 'city', 'zipcode','subscriber_id','group_name','sponsor'];
            $tmpPost= ['username'=>'username', 'first_name'=>'first_name', 'last_name'=>'last_name', 'email'=>'email', 'gender'=>'gender', 'country_code'=>'country_code', 'phone_number'=>'phone_number', 'alt_country_code'=>'alt_country_code', 'alternate_number'=>'alternate_number', 'date_of_birth'=>'date_of_birth', 'clinic'=>'clinic', 'fax_country_code'=>'fax_country_code', 'fax_number'=>'fax_number', 'language'=>'language', 'street'=>'street', 'country'=>'country', 'state'=>'state', 'city'=>'city', 'zipcode'=>'zipcode','subscriber_id'=>'policy_id','group_name'=>'subgroup_identifier','sponsor'=>'sponsor'];

            if (($handle = fopen($filePath, "r")) !== FALSE) {

                $csvData = file($filePath, FILE_SKIP_EMPTY_LINES);

                fclose($handle);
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
                        $saveData[$i] = self::setMapData($row, $dbCol,$tmpPost );
                        $i++;
                    }
                }

                $csvDetails = CsvUsers::find()->byId($csv_users_id)->one();
                if(isset($csvDetails['id'])){    
                    // $filename=$user_path.'/proceed_'.$csvName;
                    self::insertPatient($saveData, $csvName,$csvDetails );
                    // $cmd = "mv '$filePath' '$filename'";
                    // exec($cmd.' > /dev/null 2>/dev/null &');
                }

            }
        } catch (\Exception $e) {
            $error = $e->__toString();
            self::sendCsvErrorsMailCmd('importCsv------->' . $error);
        }
    }

    /**
     * -to check exponent in string
     */
    public static function checkExponnentNumber($string){
        $reg = '/^[-+]?[0-9]*\.?[0-9]+([eE][-+]?[0-9]+)$/';
        if(preg_match($reg, $string)){
            return true; 
        }
        return false;
    }

    /**
     * - map data with column
     */
    public static function setMapData($row, $dbCol, $post) {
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

    /**
     * - check validation s
     * - insert patient into db
     * - determine success and failure count
     * - then update entry in db
     * - then sends mails
     * @param $saveData, $csvName ,$csvDetails 
     */
    public static function insertPatient($saveData, $csvName ,$csvDetails) {
        try {

            if (!empty($saveData)) {
                $validArray = [];
                $successArray = [];
                $errorArray = [];
                foreach ($saveData as $patient) {
                    $isError = '';
                    $extraValidFields = [];
                    if (empty($patient['first_name'])) {
                        $isError .= 'First name is required, ';
                    }
                    if (empty($patient['last_name'])) {
                        $isError .= 'Last name is required, ';
                    }
                    if (isset($patient['username'])) {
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

                    
                    if (isset($csvDetails['clinic_id']) && !empty($csvDetails['clinic_id'])) {
                        $extraValidFields['clinic_id'] = $csvDetails['clinic_id'];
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
                            $extraValidFields['country_id'] = \common\models\base\Country::find()->select('country_id')->where(['country_name' => $country_name])->scalar();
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
                                    $isError .= 'State name is wrong or state doesn\'t exist in given country, ';
                                    $extraValidFields['state_id'] = '';
                                }
                            } catch (\Exception $e) {

                                $isError .= 'State name is wrong or state doesn\'t exist in given country, ';
                                # if any error accure of Illegal string or others
                                $extraValidFields['state_id'] = '';
                            }
                        } else {
                            $isError .= 'State name is wrong or state doesn\'t exist, , ';
                        }
                    } else {
                        $extraValidFields['state_id'] = '';
                    }


                    if (!empty($patient['date_of_birth'])) {
                        $time = strtotime($patient['date_of_birth']);
                        $newformat = date('Y-m-d', $time);
                        $patient['date_of_birth'] = trim($newformat);
                    }

                    if (!empty($patient['phone_number'])) {

                        if(self::checkExponnentNumber($patient['phone_number'])){
                            $isError .= 'Please change your csv cell format for Phone Number, ';
                        }
                        if (empty($patient['country_code'])) {
                            $isError .= 'Country code can not be empty if Phone number is available, ';
                        }else{
                            if(self::checkExponnentNumber($patient['country_code'])){
                                $isError .= 'Please change your csv cell format for Country Code, ';
                            }
                        }
                    }

                    if (!empty($patient['alternate_number'])) {
                        if(self::checkExponnentNumber($patient['alternate_number'])){
                            $isError .= 'Please change your csv cell format for Alternate Number, ';
                        }

                        if (empty($patient['alt_country_code'])) {
                            $isError .= 'Alternate country code can not be empty if Alternate number is available, ';
                        }else{
                            if(self::checkExponnentNumber($patient['alt_country_code'])){
                                $isError .= 'Please change your csv cell format for Alternate Country Code, ';
                            }
                        }
                    }

                    if (!empty($patient['fax_number'])) {
                        if(self::checkExponnentNumber($patient['fax_number'])){
                            $isError .= 'Please change your csv cell format for Fax Number, ';
                        }
                        if (empty($patient['fax_country_code'])) {
                            $isError .= 'Fax country code can not be empty if Fax number is available, ';
                        }else{
                            if(self::checkExponnentNumber($patient['fax_country_code'])){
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

                                $isError .= 'Invalid Group Name, ';
                            }
                        }else{
                            
                            $isError .= 'Invalid Group Name, ';
                        }
                    }    

                    if (!empty($patient['zipcode'])) {
                        if (preg_match('/[^a-zA-Z0-9]/', $patient['zipcode'])) {
                            $isError .= 'Invalid zipcode, ';
                        }
                    }


                    if ($isError != '') {
                        $patient['orignal-row']['errors'] = $isError;
                        $errorArray[] = $patient;
                    } else {
                        $mergeArray = array_merge($patient, $extraValidFields);
                        $validArray[] = $mergeArray;
                    }
                }

                if (!empty($validArray)) {
                    foreach ($validArray as $data) {
                        $model = new Patients();
                        $res = $model->addCsvPatientCmd($data);
                        if ($res && is_object($res) && isset($res->id)) {
                            $successArray[] = $data;
                        } else {
                            if (is_object($res)) {
                                if (!empty($res->errors)) {
                                    $modelError = '';
                                    foreach ($res->errors as $key => $value) {
                                        $modelError .= $value[0] . ', ';
                                    }
                                    if ($modelError != '') {
                                        $data['orignal-row']['errors'] = $modelError;
                                        $errorArray[] = $data;
                                    }
                                }
                            }
                        }
                    }
                }

                $successCount = 0;
                if (!empty($successArray)) {
                    $csvSuccessFileName = uniqid() . '-' . $csvName;
                    $successCsv = self::createPatientSuccessCsv($successArray, $csvSuccessFileName);
                    $successCount = count($successArray);
                    $csvDetails->success = $successCount;
                    $csvDetails->success_csv_url = $csvSuccessFileName;

                    // if ($result) {
                    //     self::sendCsvErrorsMail($csvErrorFileName,$originalName);
                    // }
                }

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
                $csvDetails->status = 'completed';
                $csvDetails->download_token = Yii::$app->security->generateRandomString(64);
                $csvDetails->save(false);
                self::sendCsvProceedMail($csvDetails);
                die;
            }else{
                $csvDetails->status = 'completed';
                $csvDetails->save(false);
                self::invalidCsvMail($csvDetails);
                die;
            }
        } catch (\Exception $e) {
            $error = $e->__toString();
            self::sendCsvErrorsMailCmd('insertPatient------->' . $error);
        }
    }

    /**
     * - create error file 
     * @param $errorArray, $csvErrorFileName
     * @return boolean
     */
    public static function createPatientErrorCsv($errorArray, $csvErrorFileName) {
        if (!empty($errorArray)) {
            $columnHeader = array_keys($errorArray[0]['orignal-row']);
            // get file path
            $csvErrorFilePath = yii::getAlias('@csv_users_path') . '/' . 'error-patient/' . $csvErrorFileName;
            // $csvErrorFilePath = Bucket::registerStreamWrapper($csvErrorFileName,'csv-users/error-patient');

            $file = fopen($csvErrorFilePath , 'w');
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

    /**
     * - create success file 
     * @param $successArray, $csvSuccessFileName
     * @return boolean
     */
    public static function createPatientSuccessCsv($successArray, $csvSuccessFileName) {
        if (!empty($successArray)) {
            $columnHeader = array_keys($successArray[0]['orignal-row']);

            // get file path
            $csvSuccessFilePath = yii::getAlias('@csv_users_path') . '/' . 'success-patient/' . $csvSuccessFileName;
            // $csvSuccessFilePath = Bucket::registerStreamWrapper($csvSuccessFileName,'csv-users/success-patient');
            $file = fopen($csvSuccessFilePath , 'w');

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

    /**
     * - send csv succes mail
     * - to clinic mail id or csv_email_recipient
     * @param $csvDetails 
     */
    public static function sendCsvProceedMail($csvDetails) {
        try {

            $admin_email = Utility::getConfig('admin_email');
            $recipient_email = Utility::getConfig('csv_email_recipient');
            $clinicLogo = 'test001.jpg';
            $clinic_name = '';
            if(isset($csvDetails['clinic_id'])){
                $clinicDetails = \common\models\eloquent\Clinic::queryOneClinicDetailsByClinicId($csvDetails['clinic_id']);
                if(isset($clinicDetails['id'])){
                    $recipient_email = $clinicDetails['email'];
                    $clinic_name = $clinicDetails['clinic_name'];
                    $clinicLogo = $clinicDetails['logo'];
                }
            }
            $logo = CmdUtility::checkClinicEmailLogoExist('test001.jpg', 'logo/thumb');
            $template = EmailTemplate::find()->byTitle('csv_users_report')->one();
            $csvErrLink = '';
            if ($csvDetails->fail_csv_url) {
                $link = yii::getAlias('@base_url') . '/externallinks?id=' . $csvDetails->download_token;
                $csvErrLink = '<a href="'.$link.'" target="_blank">click here</a>';
            }

            $data = [
                '{%csvname%}' => $csvDetails->original_name,
                '{%clinic_name%}' => $clinic_name,
                '{%csverrlink%}' => $csvErrLink,
                '{%total%}' => ($csvDetails->total_record) ? $csvDetails->total_record : 0, // changed 
                '{%success%}' => ($csvDetails->success) ? $csvDetails->success : 0,
                '{%fail%}' => ($csvDetails->fail) ? $csvDetails->fail : 0,
                '{%logo%}' => $logo
            ];

            $content = Utility::changeValues($data, $template->content);
            Utility::sendEmail($recipient_email, $admin_email, '', "CSV Users Report", $content);
            # send mail to admin 
            Utility::sendEmail(Utility::getConfig('csv_email_recipient'), $admin_email, '', "CSV Users Report", $content);

            // for testing purpose 
            $data['{%csverrlink%}'] = '';
            $content = Utility::changeValues($data, $template->content);
            Utility::sendEmail(self::$sendMailDevloper, $admin_email, '', "CSV Users Report-------".$recipient_email, $content);
        } catch (\Exeption $e) {
            $error = $e->__toString();
            self::sendCsvErrorsMailCmd('sendCsvProceedMail------->' . $error);
        }
    }
    /**
     * - send invalid csv  mail
     * - to clinic mail id or csv_email_recipient
     * @param $csvDetails 
     */
    public static function invalidCsvMail($csvDetails) {
        try {

            $admin_email = Utility::getConfig('admin_email');
            $recipient_email = Utility::getConfig('csv_email_recipient');
            $clinicLogo = 'test001.jpg';
            $clinic_name = '';
            if(isset($csvDetails['clinic_id'])){
                $clinicDetails = \common\models\eloquent\Clinic::queryOneClinicDetailsByClinicId($csvDetails['clinic_id']);
                if(isset($clinicDetails['id'])){
                    $recipient_email = $clinicDetails['email'];
                    $clinic_name = $clinicDetails['clinic_name'];
                    $clinicLogo = $clinicDetails['logo'];
                }
            }
            $logo = CmdUtility::checkClinicEmailLogoExist($clinicLogo, 'logo/thumb');
            $template = EmailTemplate::find()->byTitle('invalid_csv_report')->one();
            

            $data = [
                '{%csvname%}' => $csvDetails->original_name,
                '{%clinic_name%}' => $clinic_name,
                '{%logo%}' => $logo
            ];

            $content = Utility::changeValues($data, $template->content);
            Utility::sendEmail($recipient_email, $admin_email, '', "Invalid CSV", $content);
            # send mail to admin 
            Utility::sendEmail(Utility::getConfig('csv_email_recipient'), $admin_email, '', "Invalid CSV", $content);

            // for testing purpose 
            Utility::sendEmail(self::$sendMailDevloper, $admin_email, '', "Invalid CSV-------".$recipient_email, $content);
        } catch (\Exeption $e) {
            $error = $e->__toString();
            self::sendCsvErrorsMailCmd('sendCsvProceedMail------->' . $error);
        }
    }


    /**
     * - this function is only for send exeption mail to developer 
     * - for testing purpose only 
     */
    public static function sendCsvErrorsMailCmd($content) {
        $admin_email = Utility::getConfig('admin_email');
        $to = self::$sendMailDevloper; 
        Utility::sendEmail($to, $admin_email, '', "Csv Throw Error", $content);
    }



    public static function iteratePatient($csv_id, $filePath){

        try{

            $csvDetails = CsvUsers::find()->where(['id' => $csv_id])->andWhere(['<>', 'status', 'completed'])->one();
            if (!empty($csvDetails)) {
                $iteratorPatient = new \console\models\IteratorPatientCsv($csvDetails, $filePath);
                $data = $iteratorPatient->patientGenerator();
                var_dump($data);
                foreach ($data as $key => $value) {
                        echo round(memory_get_usage() / 1024 / 1024, 2) . ' MB'." | [$key]"."\n";
                        print_r($value);   
                }

                $csvDetails->success = $iteratorPatient->insertCount + $iteratorPatient->updateCount;
                $csvDetails->success_csv_url = $iteratorPatient->csvSuccessFileName;
                $csvDetails->fail = $iteratorPatient->failCount;
                $csvDetails->fail_csv_url = $iteratorPatient->csvErrorFileName;
                $csvDetails->total_record = $iteratorPatient->insertCount + $iteratorPatient->updateCount + $iteratorPatient->failCount;
                $csvDetails->status = 'completed';
                $csvDetails->download_token = Yii::$app->security->generateRandomString(64);
                $csvDetails->save(false);

                $iteratorPatient->sendCsvProceedMail();
                
                echo "insertCount : " . $iteratorPatient->insertCount."\n";
                echo "updateCount : " . $iteratorPatient->updateCount."\n";
                echo "failCount : " . $iteratorPatient->failCount."\n";

            }else{
                throw new \Exception("csv_id not found the id is :". $csv_id, 1);   
            }
        }catch(\Exception $e){
            echo $e->__toString();
            CmdLogger::errorLog('csv error',$e->__toString());
        }
    }



    
}
