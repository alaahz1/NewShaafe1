<?php

namespace api\models;

use Yii;
use yii\base\Model;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;

use api\components\Utility;
use api\models\Clinics;
use api\models\APIConnectionAthena;

use common\models\Speciality;
use common\models\User;
use common\models\Patient;
use common\models\UserAddress;
use common\models\Clinic;
use common\models\PatientInsurance;
use common\models\EmailTemplate;
use common\models\CsvFile;
use common\models\CsvFileErrors;

/**
 * @descA this model is used to perform action related to csv upload
 */
class RecordImport extends Model  {

    /**
     * @desc this function is used to import patient csv
     */
    public static function importPatientCsv(){
        $file = UploadedFile::getInstanceByName('csv_file');
        if(!empty($file)) {


        }else{
            # if file not found 
            return Utility::apiResponseError('file_not_found');
        }
    }

    public static function importCsv($file) {
        $cols = ['username', 'first_name', 'last_name', 'email', 'gender','country_code','phone_number', 'alt_country_code', 'alternate_number', 'date_of_birth', 'clinic','fax_country_code','fax_number', 'language', 'street', 'country', 'state', 'city', 'zipcode'];
        $count = 0;
        $resErrors = array();
        if (!empty($file)) {
            //$path = $file->name;
            $originalName = $file->name;
            
            $ext = pathinfo($originalName, PATHINFO_EXTENSION);
            $uploadPath = 'uploads/patient/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            $file->name = uniqid() . "-" . preg_replace('/[^A-Za-z0-9\-\(\) ]/', '', $file->name) . '.' . $ext;
            $csvName = $file->name;
            if ($file->saveAs($uploadPath . $file->name)) {
                $aws = \common\models\Bucket::uploadImage('patient', $file->name);
                
                if (($getfile = fopen($uploadPath . $file->name, "r")) !== false) {
                    $i = 0;
                    $done = 0;
                    $col_count = 0;
                    $skipped = 0;
                    $validationErrors = array();
                    $errorMessage = '';
                    while (($data = fgetcsv($getfile)) !== false) {

                        $userDetail = array();
                        //$errors = 0;

                        if ($i != 0) {
                            if (count($data) !== $col_count) {
                                $resErrors[] = array('required fields can not be empty.');
                                $skipped++;
                                //return Utility::apiResponseError('validation_column_error_csv');
                            } else {
                                // $validationErrors = array();

                                for ($j = 0; $j < count($data); $j++) {

                                    if ($cols[$j] === 'state') {
                                        $result[$i]['state_name'] = $data[$j];

                                        if($result[$i]['state_name'] != ''){
                                            try{

                                                $state_name = preg_replace("/[^a-zA-Z\s]/", "", trim($data[$j]));
                                                $result[$i]['state_id'] = \common\models\State::find()->select('id')->where(['state_name' => $state_name])->scalar();
                                            }catch(\Exception $e){
                                                # if any error accure of Illegal string or others
                                                $result[$i]['state_id'] = '';
                                            }
                                        }else{
                                            $result[$i]['state_id'] = '-';
                                        }
                                    } else if ($cols[$j] === 'country') {
                                        try{

                                            $result[$i]['country_name'] = $data[$j];
                                            $country_name = preg_replace("/[^a-zA-Z\s]/", "", trim($data[$j]));
                                            $result[$i]['country_id'] = \common\models\base\Country::find()->select('country_id')->where(['country_name' => $country_name])->scalar();
                                        }catch(\Exception $e){
                                            # if any error accure of Illegal string or others
                                            $result[$i]['country_id'] = '';
                                        }
                                    } else if ($cols[$j] === 'clinic') {
                                        try{

                                            $result[$i]['clinic_name'] = $data[$j];
                                            $clinic_name = preg_replace("/[^a-zA-Z\s]/", "", trim($data[$j]));
                                            $result[$i]['clinic_id'] = \common\models\Clinic::find()->select('id')->where(['clinic_name' => $clinic_name])->scalar();
                                        }catch(\Exception $e){
                                            # if any error accure of Illegal string or others
                                            $result[$i]['clinic_id']='';
                                        }
                                    } else if ($cols[$j] === 'date_of_birth') {

                                            $result[$i]['d_o_b'] = $data[$j];
                                            $time = strtotime($data[$j]);
                                            $newformat = date('Y-m-d', $time);
                                            $result[$i]['date_of_birth'] = trim($newformat);
                                        
                                    } else {
                                        $result[$i][$cols[$j]] = trim($data[$j]);
                                    }
                                }
                                $userDetail = $result[$i];
                                if (empty($result[$i]['clinic_id'])) {
                                    $errorMessage .= 'Wrong clinic name, ';
                                    //  unset($result[$i]);
                                    // $skipped++;
                                }
                                if (isset($result[$i]['date_of_birth']) && empty($result[$i]['date_of_birth'])) { //added
                                    $errorMessage .= 'Date of birth can not be empty, ';
                                    //  unset($result[$i]);
                                    // $skipped++;
                                }
                                if (!empty($result[$i]['date_of_birth']) && $result[$i]['date_of_birth'] == '1970-01-01') {
                                    $errorMessage .= 'Date format of DOB should be yyyy-mm-dd, ';

                                    //  unset($result[$i]);
                                    //  $skipped++;
                                }
                                if (!empty($result[$i]['username']) && preg_match('/\s/', $result[$i]['username'])) {
                                    $errorMessage .= 'Space is not allowed in username, ';
                                    //  unset($result[$i]);
                                    //$skipped++;
                                }

                                if (!empty($result[$i]['alternate_number'])) {
                                    if(empty($result[$i]['alt_country_code'])){
                                        $errorMessage .= 'Alternate country code can not be empty if Alternate number is available, ';
                                    }
                                }

                                if (!empty($result[$i]['fax_number'])) {
                                    if(empty($result[$i]['fax_country_code'])){
                                        $errorMessage .= 'Fax country code can not be empty if Fax number is available, ';
                                    }
                                }

                                if (isset($result[$i]['state_id']) && empty($result[$i]['state_id'])) { // added
                                    $errorMessage .= 'State name is wrong or state doesn\'t exist, ';
                                }

                                if (isset($result[$i]['state_id']) && !empty($result[$i]['state_id']) && is_numeric($result[$i]['state_id']) ) {
                                    $stateCheck = \common\models\State::find()
                                                ->select('country_id')
                                                ->where(['id' => $result[$i]['state_id']])
                                                ->scalar();
                                    if($stateCheck != $result[$i]['country_id']){
                                        $errorMessage .= 'State name is wrong or state doesn\'t exist in given country, ';
                                    } 
                                }else{

                                    // assign state_id blank because state id must be integer and state id is not available for given country
                                    $result[$i]['state_id'] = '';
                                }

                                if (empty($result[$i]['country_id'])) {
                                    $errorMessage .= 'Invalid country, ';
                                }


                                if (isset($result[$i])) {
                                    if (empty($result[$i]['username']) || empty($result[$i]['first_name']) || empty($result[$i]['last_name']) || empty($result[$i]['gender']) || empty($result[$i]['country_code']) || empty($result[$i]['phone_number']) || empty($result[$i]['country_id']) || empty($result[$i]['city']) || empty($result[$i]['zipcode'])) {
                                        $errorMessage .= 'Mandatory fields can not be blank or check spellings';
                                        // unset($result[$i]);
                                        //$skipped++;
                                    }
                                }
                            }
                            // 
                            if ($errorMessage != '') {
                                unset($result[$i]);
                                $skipped++;
                            }
                        } else {
                            $col_count = count($data);
                            if ($col_count !== count($cols)) {
                                return Utility::apiResponseError('validation_column_error_csv');
                            } else {
                                for ($m = 0; $m < $col_count; $m++) {
                                    if (strtolower($data[$m]) !== $cols[$m]) {
                                        return Utility::apiResponseError('invalid_csv');
                                    }
                                }
                            }
                        }

                        if ($errorMessage != '') {
                            $userDetail[] = $errorMessage;
                            $validationErrors[] = $userDetail;
                        }
                        $errorMessage = '';
                        $i++;
                    }
//                    
                    if (!empty($result)) {
                        foreach ($result as $data) {
                            $model = new Patients();
                            $res = $model->cratePatient($data);
                            if ($res && is_object($res) && isset($res->id)) {
                                //if (isset($res[0]['message']) && $res[0]['message'] == 'Patient successfully created.') {
                                $done++;
                                //} else {
                                //$skipped++;
                                //}
                            } else {
                                $dbErrors = array();
                                if (is_object($res)) {
                                    if (!empty($res->errors)) {
                                        $errorMessage = '';

                                        foreach ($res->errors as $key => $value) {
                                            if (!in_array($value, $resErrors)) {
                                                //$resErrors[] = $value;
                                                $resErrors[] = $value[0];
                                                $errorMessage .= $value[0] . ', ';
                                            }
                                        }
                                        if ($errorMessage != '') {
                                            $data[] = $errorMessage;
                                            $validationErrors[] = $data;
                                        }
                                    }
                                }
                                $skipped++;
                            }
                        }
                    }
                    // check if there are errors  
                    if (!empty($validationErrors)) {
                        $csvErrorFileName = uniqid() . '-' . $csvName;
                        $result = self::addErrorMessage($cols, $validationErrors, $csvErrorFileName);
                        if ($result) {
                            self::sendCsvErrorsMail($csvErrorFileName,$originalName);
                        }
                    }
                    $file_path = $uploadPath.$csvName;
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                    return ['processed' => $done, 'skipped' => $skipped, 'total' => $i - 1, 'errors' => $resErrors];
                }
            }
        } else {
            return Utility::apiResponseError('file_not_found');
        }
    }
    
}
