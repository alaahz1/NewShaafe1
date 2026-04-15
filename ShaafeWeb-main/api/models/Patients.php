<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
use \common\models\Speciality;
use api\components\Utility;
use api\models\Clinics;
use api\models\APIConnectionAthena;
use common\models\User;
use common\models\Patient;
use common\models\UserAddress;
use common\models\Clinic;
use common\models\PatientInsurance;
use common\models\EmailTemplate;
use common\models\CsvFile;
use common\models\CsvFileErrors;
use common\models\PatientEmrLog;
use common\models\ChatRoom;
use common\models\UserDevices;
use api\models\Chat;
use common\models\ReviewRating;

// use yii2tech\csvgrid\CsvGrid;
// use yii\data\ArrayDataProvider;

/**
 * @descS this class is use to perform action on patient 
 */
class Patients extends User {
    
    private static $myPassword = ''; 

    public function cratePatient($post) {

        $model = new User();
        $model->scenario = 'createPatient';
        $userAddress = new UserAddress();
        $patient = new Patient();
        
        if (isset($post['clinic_ref_id']) && !empty($post['clinic_ref_id'])) {
            $getClinicId = Patient::getClinicIdByClinicRefId($post['clinic_ref_id']);
            $post['clinic_id'] = $getClinicId;
            if (!$getClinicId) {
                
                return Utility::apiResponseError('invalid_clinic_id');
            }
        }else if(isset($post['clinic_id']) && !empty ($post['clinic_id'])){            
            $getClinicId = Patient::getClinicIdByClinicId($post['clinic_id']);
            $post['clinic_id'] = $getClinicId;
            if (!$getClinicId) {
                return Utility::apiResponseError('invalid_clinic_id');
            }            
        }else{            
            $getClinicId = Patient::getClinicIdByClinicRefId(\yii::$app->params['defaultClincId']);
            $post['clinic_id'] = $getClinicId;
            if (!$getClinicId) {
                return Utility::apiResponseError('invalid_clinic_id');
            }            
        }
        
        // if (isset($post['clinic_ref_id']) && !empty($post['clinic_ref_id'])) {
        //     $getClinicId = Patient::getClinicIdByClinicKey($post['clinic_ref_id']);
        //     $post['clinic_id'] = $getClinicId;
        //     if (!$getClinicId) {
        //         return Utility::apiResponseError('invalid_clinic_key');
        //     }
        // }

        if (Yii::$app->request->headers->get('clinic-key')!='') {
            $clinicKey = Yii::$app->request->headers->get('clinic-key');
            $clinic = Clinics::find()->byClinicKey($clinicKey)->one();
            $post['clinic_id'] = $clinic->id;
        }

        if (isset(yii::$app->user->identity->user_role) && yii::$app->user->identity->user_role == 'clinic') {
            $user_id = yii::$app->user->id;
            $clinic = Clinic::find()->byUserId($user_id)->one();
            $post['clinic_id'] = $clinic->id;
        }       
        

        if (!empty($post['group_name'])) {
            if (isset($post['clinic_id'])) {
                $group = \common\models\Group::find()->bySameName(trim($post['group_name']))->byClinicId($post['clinic_id'])->one();
                if (isset($group['id'])) {
                    $post['group_id'] = $group['id'];
                } else {
                    return Utility::apiError(201, 'invalid_group');
                }
            }
        }
 
        
        // if (isset(yii::$app->user->identity->user_role)) {
        //     if (yii::$app->user->identity->user_role == 'scheduler' || yii::$app->user->identity->user_role == 'clinic_admin') {
        //         $login_id = \yii::$app->user->id;
        //         $clinic_admin_detail = \common\models\ClinicAdmin::find()->byUserId($login_id)->one();
        //         $post['clinic_id'] = $clinic_admin_detail->clinic_id;
        //     }
        // }


        if (!empty($post)) {

            $userAddress->load($post, '');
            $patient->load($post, '');
            $model->load($post, '');

            $insurance = new PatientInsurance();

            if (isset($post['is_insurence']) && $post['is_insurence'] == 'yes') {
                $insurance->scenario = 'createInsurance';
            }
            $insurance->load($post, '');

            $password = (isset($post['password']) && !empty($post['password'])) ? $post['password'] : Yii::$app->security->generateRandomString(8);
            $post['password'] = $password;
            $model->setPassword($password);
            $model->generateAccessToken();
            self::setMyPassword($password);
            $model->created_by = (isset(yii::$app->user->id) ? yii::$app->user->id : '');
            $model->user_role = User::PATIENT;

            if (!$model->validate()) {
                return $model;
            }
            if (!$userAddress->validate()) {
                return $userAddress;
            }
            if (!$patient->validate()) {
                return $patient;
            }

            if (!$insurance->validate()) {
                return $insurance;
            }
            // Check country and state id is valid or not
            if (isset($post['country_id']) && !empty($post['country_id'])) {
                $country = \common\models\Country::find()->andWhere('country_id = :country_id', ['country_id' => $post['country_id']])->one();
                if (empty($country)) {
                    return Utility::apiResponseError('country_not_found');
                } else {
                    $state = \common\models\Country::checkCountriesStates($post['country_id'], $post['state_id']);
                    if (!$state) {
                        return Utility::apiResponseError('invalid_state');
                    }
                }
            }

            $returndata = $model->setPatientData($post);
            if (!empty($returndata)) { 
                // if ($returndata->clinic->clinic_id == 'Athena') {
                //     (new APIConnectionAthena)->registerAthenaSystem($returndata, $post);
                // }

                if (isset($returndata->id) && $returndata->id != '') {
                    /**
                     * - call third party tool apis
                     * - like CC Emr, Easy Script 
                     * - run all process at back-end using console programming 
                     * - CC System will not wait for third party responce
                     *    
                     */
                    # calling emr api 
//                    \api\models\Emr::callCmdAddNewEmrPatient($returndata);
                    # add patient into easy script
//                    Utility::execPhpCommand('easy-script/add-patient ' . $returndata->id);

                    return self::getPatient($returndata->id, $post['clinic_id']);
                } else {
                    return $returndata;
                }
            } else {
                return Utility::apiResponseError('patient_not_save');
            }
        } else {
            return Utility::apiResponseError('invalid_params');
        }
    }

    public function updatePatients($patient_id, $post) {
        $model = User::findUserByPatientId(['id' => $patient_id]);
        
        $key = yii::$app->params['encrypt_key'];
        $userAddress = UserAddress::find()->select(
                [   
                    '*','street' => 'IFNULL(AES_DECRYPT(street, "'.$key.'"), street)',
                    'zipcode' => 'IFNULL(AES_DECRYPT(zipcode, "'.$key.'"),zipcode)',
                    'city' => 'IFNULL(AES_DECRYPT(city, "'.$key.'"),city)'
                ])->where(['user_id' => $model->id])->one();

        $patient = Patient::find()->byUserId($model->id)->one();

        if (!empty($post) && !empty($model)) {

            $userAddress->load($post, '');
            $patient->load($post, '');
            $model->updated_by = yii::$app->user->id;
            $model->scenario = 'patientUpdate';
            if (empty($post['profile_picture'])) {
                $post['profile_picture'] = $model->profile_picture;
            }

            $model->load($post, '');

            if (isset($post['recieve_alert']) && !empty($post['recieve_alert'])) {
                $tmp_recieve_alert_on = ['email' => false, 'sms' => false];

                $tmp_recieve_alert_on['email'] = isset($post['recieve_alert']['email']) && $post['recieve_alert']['email'] == 'true' ? true : false;
                $tmp_recieve_alert_on['sms'] = isset($post['recieve_alert']['sms']) && $post['recieve_alert']['sms'] == 'true' ? true : false;
                $model->recieve_alert_on = json_encode($tmp_recieve_alert_on);
            }


            if (!$model->validate()) {
                if ($model->hasErrors()) {  //added
                    return $model;
                }
                // return $model;
            }

            if (!$userAddress->validate()) {
                if ($userAddress->hasErrors()) {  //added
                    return $userAddress;
                }
                // return $userAddress;
            }

            if (!$patient->validate()) {
                if ($patient->hasErrors()) {  //added
                    return $patient;
                }
                //return $patient;
            }
//            if (isset($post['profile_picture'])) {
//                if ($post['profile_picture'] == 'deleted') {
//                    $model->profile_picture = '';
//                }
//            }      
            // $insurance = new PatientInsurance();
            // if (isset($post['is_insurence']) && $post['is_insurence'] == 'yes') {
            //   $insurance->scenario = 'createInsurance';
            // $insurance->scenario = 'updateInsurance';
            //  }


            if (isset($post['clinic_id']) && $post['clinic_id'] != '') {
                $post['clinic_id'] = $post['clinic_id'];
            } else {
                $post['clinic_id'] = $patient['clinic_id'];
            }
            if (\yii::$app->user->identity->user_role === 'admin' || \yii::$app->user->identity->user_role === 'clinic_admin' || \yii::$app->user->identity->user_role === 'clinic' || \yii::$app->user->identity->user_role === 'scheduler') {

                if (isset($post['group_name']) && !empty($post['group_name'])) {
                    if (isset($post['clinic_id'])) {
                        $group = \common\models\Group::find()->bySameName(trim($post['group_name']))->byClinicId($post['clinic_id'])->one();
                        if (isset($group['id'])) {
                            $post['group_id'] = $group['id'];
                        }
                    }
                } else {
                    \common\models\GroupPatient::removePatient($patient->id);
                }
            }


            $returndata = $model->updatePatient($post);
            $array['patient_id'] = $patient_id;
            if ($returndata->hasErrors()) {   //added
                return $returndata;
            }


            if (!empty($returndata)) {
                $patient = self::getPatient($patient_id, $post['clinic_id']);
                /**
                 * - call third party tool apis
                 * - like CC Emr, Easy Script 
                 * - run all process at back-end using console programming 
                 * - CC System will not wait for third party responce
                 *    
                 */
                # calling emr api 
                \api\models\Emr::callCmdSaveEmrPatient($patient);
                # call eazyscript
                Utility::execPhpCommand('easy-script/save-patient ' . $patient_id);
                return $patient;
            } else {
                return Utility::apiResponseError('patient_not_save');
            }
        } else {
            return Utility::apiResponseError('user_not_found');
        }
    }

    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @param $data, $clinicId, $NoPagination
     * @return object
     * @desc function use to search and get patient list  
     * @call PatientController/actionIndex ,
     * @update Dec 18, 2017 - Amir Ansari <amira@neuronsolutions.com> 
     */
    public static function getPatientsListOld($data, $clinicId, $NoPagination = false) {

        if (\yii::$app->user->identity->user_role === 'nurse') {
            if (isset($data['clinic_id']) && !empty($data['clinic_id'])) {
                $clinicId = $data['clinic_id'];
            }
        }

        $pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
        $query = Patient::find()
                ->byStatusNotDeleted('deleted')
                ->join('JOIN', 'user', 'user.id = patient.user_id');
//                ->joinWith(['user']);

        if (isset($data['search']) && $data['search'] != "") {
            $query->bySearch($data['search']);
            # search by user email
            $query->orWhere(['LIKE', 'user.email', $data['search']]);
            # search by user phone number
            $query->orWhere(['LIKE', 'user.phone_number', $data['search']]);
        }

        if (isset($data['status']) && $data['status'] != "") {
            $query->andWhere(['=', 'user.status', 'active']);
        }
        if (isset($data['group_id']) && $data['group_id'] != "") {
            $query->join('join', 'group_patient', 'group_patient.patient_id = patient.id')->andWhere(['group_patient.group_id' => $data['group_id']]);
        }

        if (isset($data['search']) && $data['search'] != "") {
            $query->orWhere(['LIKE', 'CONCAT(user.first_name , " " , user.last_name)', $data['search']]);
        }

        if (isset($data['clinic_id']) && $data['clinic_id'] != "") {
            $query->byClinicId($data['clinic_id']);
        }

        if (isset($data['patient_id']) && $data['patient_id'] != "") {
            $query->byId($data['patient_id']);
        }
        if (isset($data['sponsor']) && $data['sponsor'] != "") {
            $query->bySponsor($data['sponsor']);
        }

        if ($clinicId) {
            $query->byClinicId($clinicId);
        }
        /*
         * Search by alphabet
         */
        if (isset($data['alphabet']) && $data['alphabet'] != "") {
            $query->bySearchAlphabet($data['alphabet']);
        }
        //$query->orderBy('user.username ASC');
        if (isset($data['orderbylname']) && $data['orderbylname'] != "") {
            $query->orderBy("user.last_name ASC");
        } else {
            $query->orderBy('user.first_name ASC');
        }
        if (isset(yii::$app->user->identity->user_role) && yii::$app->user->identity->user_role == 'clinic') {
            $user_id = yii::$app->user->id;
            $clinic = Clinic::find()->byUserId($user_id)->one();
            $query->byClinicId($clinic->id);
        }



        /* if (isset(yii::$app->user->identity->user_role) && yii::$app->user->identity->user_role == 'clinic_admin') {
          $login_id = \yii::$app->user->id;
          $clinic_admin_detail = \common\models\ClinicAdmin::find()->byUserId($login_id)->one();
          $query->byClinicId($clinic_admin_detail->clinic_id);
          } */

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ($NoPagination) ? false : ['pageSize' => $pageSize],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                    'created_at' => SORT_DESC,
                ]
            ],
        ]);
        return $dataProvider;
    }

    public static function getPatientsList($data, $clinicId, $NoPagination = false) {

        if (\yii::$app->user->identity->user_role === 'nurse') {
            if (isset($data['clinic_id']) && !empty($data['clinic_id'])) {
                $clinicId = $data['clinic_id'];
            }
        }

        $pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
        
        $query = Patient::find()
                ->customSelect()
                ->byStatusNotDeleted('deleted')
                ->join('JOIN', 'user', 'user.id = patient.user_id');

        if (isset($data['search']) && $data['search'] != "") {
            
            $query->customFilterHaving($data['search']);
        }

        if (isset($data['status']) && $data['status'] != "") {
            $query->andWhere(['=', 'user.status', 'active']);
        }
        if (isset($data['group_id']) && $data['group_id'] != "") {
            $query->join('join', 'group_patient', 'group_patient.patient_id = patient.id')
                ->andWhere(['group_patient.group_id' => $data['group_id']]);
        }


        if (isset($data['clinic_id']) && $data['clinic_id'] != "") {
            $query->byClinicId($data['clinic_id']);
        }

        if (isset($data['patient_id']) && $data['patient_id'] != "") {
            $query->byId($data['patient_id']);
        }
        if (isset($data['sponsor']) && $data['sponsor'] != "") {
            $query->bySponsor($data['sponsor']);
        }

        if ($clinicId) {
            $query->byClinicId($clinicId);
        }
        
        if (isset($data['alphabet']) && $data['alphabet'] != "") {
            $query->byFilterHavingAlphabet($data['alphabet']);
        }

        if (isset($data['orderbylname']) && $data['orderbylname'] != "") {
            $query->orderBy("user.last_name ASC");
        } else {
            $query->orderBy('user.first_name ASC');
        }
        if (isset(yii::$app->user->identity->user_role) && yii::$app->user->identity->user_role == 'clinic') {
            $user_id = yii::$app->user->id;
            $clinic = Clinic::find()->byUserId($user_id)->one();
            $query->byClinicId($clinic->id);
        }

        // echo $query->createCommand()->getRawSql();
        // die;

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ($NoPagination) ? false : ['pageSize' => $pageSize],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                    'created_at' => SORT_DESC,
                ]
            ],
        ]);
        return $dataProvider;
    }



    public static function deletePatient($id, $clinicId) {
        $patientDetail = Patient::find()->byId($id)->one();
        if (!empty($patientDetail)) {
            $userDetail = User::find()->byId($patientDetail->user_id)->one();
            if (empty($clinicId)) {
                #delete patient chat
                chat::deletePatientChat($id);
                $isRevied = ReviewRating::find()->where(['patient_id' => $patientDetail->id])->all();
                if (!empty($isRevied)) {
                    ReviewRating::deleteAll(['patient_id' => $patientDetail->id]);
                }
                if ($userDetail->delete()) {
                    return Utility::apiSuccess('patient_delete');
                } else {
                    return Utility::apiResponseError('patient_not_delete');
                }
            }
            if (!empty($clinicId)) {
                if ($clinicId == $patientDetail->clinic_id) {
                    #delete patient chat
                    chat::deletePatientChat($id);
                    if ($userDetail->delete()) {
                        return Utility::apiSuccess('patient_delete');
                    } else {
                        return Utility::apiResponseError('patient_not_delete');
                    }
                } else {
                    return Utility::apiResponseError('invalid_user_access');
                }
            }
        } else {
            return Utility::apiResponseError('invalid_user_access');
        }
        // $userDetail = User::find()->byId($id)->one();
        // if (!empty($userDetail)) {
        //     return $userDetail->deleteUser($userDetail);
        // } else {
        //     return Utility::apiResponseError('invalid_user_access');
        // }
    }

    public static function getPatient($id, $clinicId) {

        $userDetail = Patient::find();
        if (empty($clinicId)) {
            $userDetail->byId($id);
        } else {
            $userDetail->byIdAndClinicId($id, $clinicId);
        }
        $query = $userDetail->one();
        if (!empty($query)) {
            return $query;
        } else {
            return Utility::apiResponseError('invalid_user_access');
        }
    }

    public static function importCsv($file) {
        $cols = ['username', 'first_name', 'last_name', 'email', 'gender', 'country_code', 'phone_number', 'alt_country_code', 'alternate_number', 'date_of_birth', 'clinic', 'fax_country_code', 'fax_number', 'language', 'street', 'country', 'state', 'city', 'zipcode'];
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

                                        if ($result[$i]['state_name'] != '') {
                                            try {

                                                $state_name = preg_replace("/[^a-zA-Z\s]/", "", trim($data[$j]));
                                                $result[$i]['state_id'] = \common\models\State::find()->select('id')->where(['state_name' => $state_name])->scalar();
                                            } catch (\Exception $e) {
                                                # if any error accure of Illegal string or others
                                                $result[$i]['state_id'] = '';
                                            }
                                        } else {
                                            $result[$i]['state_id'] = '-';
                                        }
                                    } else if ($cols[$j] === 'country') {
                                        try {

                                            $result[$i]['country_name'] = $data[$j];
                                            $country_name = preg_replace("/[^a-zA-Z\s]/", "", trim($data[$j]));
                                            $result[$i]['country_id'] = \common\models\base\Country::find()->select('country_id')->where(['country_name' => $country_name])->scalar();
                                        } catch (\Exception $e) {
                                            # if any error accure of Illegal string or others
                                            $result[$i]['country_id'] = '';
                                        }
                                    } else if ($cols[$j] === 'clinic') {
                                        try {

                                            $result[$i]['clinic_name'] = $data[$j];
                                            $clinic_name = preg_replace("/[^a-zA-Z\s]/", "", trim($data[$j]));
                                            $result[$i]['clinic_id'] = \common\models\Clinic::find()->select('id')->where(['clinic_name' => $clinic_name])->scalar();
                                        } catch (\Exception $e) {
                                            # if any error accure of Illegal string or others
                                            $result[$i]['clinic_id'] = '';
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
                                    if (empty($result[$i]['alt_country_code'])) {
                                        $errorMessage .= 'Alternate country code can not be empty if Alternate number is available, ';
                                    }
                                }

                                if (!empty($result[$i]['fax_number'])) {
                                    if (empty($result[$i]['fax_country_code'])) {
                                        $errorMessage .= 'Fax country code can not be empty if Fax number is available, ';
                                    }
                                }

                                if (isset($result[$i]['state_id']) && empty($result[$i]['state_id'])) { // added
                                    $errorMessage .= 'State name is wrong or state doesn\'t exist, ';
                                }

                                if (isset($result[$i]['state_id']) && !empty($result[$i]['state_id']) && is_numeric($result[$i]['state_id'])) {
                                    $stateCheck = \common\models\State::find()
                                            ->select('country_id')
                                            ->where(['id' => $result[$i]['state_id']])
                                            ->scalar();
                                    if ($stateCheck != $result[$i]['country_id']) {
                                        $errorMessage .= 'State name is wrong or state doesn\'t exist in given country, ';
                                    }
                                } else {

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
                            self::sendCsvErrorsMail($csvErrorFileName, $originalName);
                        }
                    }
                    $file_path = $uploadPath . $csvName;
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

    public static function importWellnetCsv($file) {
        $cols = ['username', 'first_name', 'last_name', 'email', 'gender', 'country_code', 'phone_number', 'alt_country_code', 'alternate_number', 'date_of_birth', 'clinic', 'fax_country_code', 'fax_number', 'language', 'street', 'country', 'state', 'city', 'zipcode'];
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

                                        if ($result[$i]['state_name'] != '') {
                                            try {

                                                $state_name = preg_replace("/[^a-zA-Z\s]/", "", trim($data[$j]));
                                                $result[$i]['state_id'] = \common\models\State::find()->select('id')->where(['state_name' => $state_name])->scalar();
                                            } catch (\Exception $e) {
                                                # if any error accure of Illegal string or others
                                                $result[$i]['state_id'] = '';
                                            }
                                        } else {
                                            $result[$i]['state_id'] = '-';
                                        }
                                    } else if ($cols[$j] === 'country') {
                                        try {

                                            $result[$i]['country_name'] = $data[$j];
                                            $country_name = preg_replace("/[^a-zA-Z\s]/", "", trim($data[$j]));
                                            $result[$i]['country_id'] = \common\models\base\Country::find()->select('country_id')->where(['country_name' => $country_name])->scalar();
                                        } catch (\Exception $e) {
                                            # if any error accure of Illegal string or others
                                            $result[$i]['country_id'] = '';
                                        }
                                    } else if ($cols[$j] === 'clinic') {
                                        try {

                                            $result[$i]['clinic_name'] = $data[$j];
                                            $clinic_name = preg_replace("/[^a-zA-Z\s]/", "", trim($data[$j]));
                                            $result[$i]['clinic_id'] = \common\models\Clinic::find()->select('id')->where(['clinic_name' => $clinic_name])->scalar();
                                        } catch (\Exception $e) {
                                            # if any error accure of Illegal string or others
                                            $result[$i]['clinic_id'] = '';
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
                                /* if (isset($result[$i]['date_of_birth']) && empty($result[$i]['date_of_birth'])) { //added
                                  $errorMessage .= 'Date of birth can not be empty, ';
                                  } */
                                /* if (!empty($result[$i]['date_of_birth']) && $result[$i]['date_of_birth'] == '1970-01-01') {
                                  $errorMessage .= 'Date format of DOB should be yyyy-mm-dd, ';
                                  } */

                                if (!empty($result[$i]['username']) && preg_match('/\s/', $result[$i]['username'])) {
                                    $errorMessage .= 'Space is not allowed in username, ';
                                    //  unset($result[$i]);
                                    //$skipped++;
                                }

                                if (!empty($result[$i]['alternate_number'])) {
                                    if (empty($result[$i]['alt_country_code'])) {
                                        $errorMessage .= 'Alternate country code can not be empty if Alternate number is available, ';
                                    }
                                }

                                if (!empty($result[$i]['fax_number'])) {
                                    if (empty($result[$i]['fax_country_code'])) {
                                        $errorMessage .= 'Fax country code can not be empty if Fax number is available, ';
                                    }
                                }

                                if (isset($result[$i]['state_id']) && empty($result[$i]['state_id'])) { // added
                                    $errorMessage .= 'State name is wrong or state doesn\'t exist, ';
                                }

                                if (isset($result[$i]['state_id']) && !empty($result[$i]['state_id']) && is_numeric($result[$i]['state_id'])) {
                                    $stateCheck = \common\models\State::find()
                                            ->select('country_id')
                                            ->where(['id' => $result[$i]['state_id']])
                                            ->scalar();
                                    if ($stateCheck != $result[$i]['country_id']) {
                                        $errorMessage .= 'State name is wrong or state doesn\'t exist in given country, ';
                                    }
                                }

                                if (isset($result[$i])) {
                                    if (empty($result[$i]['username'])) {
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
                            $res = $model->addWellnetPatient($data);
                            // print_r($res);
                            // die;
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
                            self::sendCsvErrorsMail($csvErrorFileName, $originalName);
                        }
                    }
                    return ['processed' => $done, 'skipped' => $skipped, 'total' => $i - 1, 'errors' => $resErrors];
                }
            }
        } else {
            return Utility::apiResponseError('file_not_found');
        }
    }

    public static function changeStatus($post) {

        if (yii::$app->user->identity->user_role == 'scheduler' || yii::$app->user->identity->user_role == 'clinic_admin') {
            $login_id = yii::$app->user->id;
            $clinic_admin_detail = \common\models\ClinicAdmin::find()->byUserId($login_id)->one();
            $clinic = $clinic_admin_detail->clinic->user_id;
        } else {
            $clinic = yii::$app->user->id;
        }
        $clinicDetail = Clinic::find()->where(['user_id' => $clinic])->one();
        $patientDetail = Patient::find()->where(['id' => $post['id']])->one();
        $userDetail = User::find()->where(['id' => $patientDetail->user_id])->one();
        $clinicLogo = Utility::checkClinicEmailLogoExist($clinicDetail->logo, 'logo/thumb');
        if (!empty($userDetail)) {
            $userDetail->status = $post['status'];
            $userDetail->save(false);
            //if ($userDetail->save(false)) {
            if ($userDetail->status == 'inactive') {

                $patient_access = UserDevices::find()->where(['user_id' => $patientDetail->user_id])->orderBy(['id' => SORT_DESC])->one();
                if (!empty($patient_access)) {
                    $patient_access->access_token = null;
                    $patient_access->save();
                }

                $template = EmailTemplate::find()->byTitle('patient_account_deactivate')->one();
                $templateContent = [
                    '{%clinic_phone%}' => $clinicDetail->user->phone_number,
                    '{%clinic_contact%}' => $clinicDetail->contact_name,
                    '{%clinic_email%}' => $clinicDetail->user->email,
                    '{%logo%}' => $clinicLogo,
                ];
                $content = Utility::changeValues($templateContent, $template->content);
                $to = $userDetail->email;
                $from = $clinicDetail->user->email;
                Utility::sendEmail($to, $from, '', "Account deactivation", $content);
            }
            return true;
            // }
        } else {
            return false;
        }
    }

    public static function getEncryptedCode($id) {
        $patientDetail = Patient::find()->where(['id' => $id])->one();
        if (isset($patientDetail->user_id)) {
            $data = 'Case' . $patientDetail->user_id;
            $encrypted = openssl_encrypt('{"filter.patientid.equals":"' . $data . '"}', 'aes-128-cbc', 'careclix', 0, '0000000000000000');
            return urlencode($encrypted);
        } else {
            return Utility::apiResponseError('invalid_user_access');
        }
    }

//    public static function deletePatientProfilePic($id) {
//        $userDetail = User::findOne(['id' => $id, 'status' => 'active']);
//        if (!empty($userDetail)) {
//            $userDetail->profile_picture = '';
//            if ($userDetail->save()) {
//                return true;
//            }
//        } else {
//            return false;
//        }
//    }

    public static function clinicQuestionnairStatus($clinic_id) {
        $data = array('questionnaire' => 0, 'reson_of_visit' => 1, 'stripe_public_key' => '');
        $privilege = \common\models\Privileges::find()->byName('Questionnaire')->byType('doctor')->one();
        $user = Clinic::find()->byId($clinic_id)->one();
        if (isset($privilege['id'])) {
            if (isset($user['user_id'])) {
                $user_id = $user['user_id'];
                $privilege_id = $privilege['id'];
                $userPrivilege = \common\models\UserPrivileges::find()->andWhere('user_id = :user_id and privilege_id = :privilege_id', ['user_id' => $user_id, 'privilege_id' => $privilege_id])->one();
                if (isset($userPrivilege['id'])) {
                    $data['questionnaire'] = 1;
                }
            }
        }

        if (isset($user['user_id'])) {
            $paymentSetting = \common\models\UserPaymentSetting::find()->byUserId($user['user_id'])->one();
            if (isset($paymentSetting->setting)) {
                $detail = unserialize($paymentSetting->setting);
                if (isset($detail['stripe_public_key'])) {
                    $data['stripe_public_key'] = $detail['stripe_public_key'];
                }
            }
        }
        return $data;
    }

    /*
     * Generate csv file to save csv validation errors 
     */

    public static function addErrorMessage($cols, $errors, $csvErrorFileName) {
        if (!empty($errors)) {
            $cols[] = 'Error message';
            // get file path
            $csvErrorFilePath = Utility::csvErrorFilePath();
            $file = fopen($csvErrorFilePath . '/' . $csvErrorFileName, 'w');

            // save the column headers
            fputcsv($file, $cols);

            $finalError = array();
            foreach ($errors as $val) {
                $res = array();
                $val['date_of_birth'] = $val['d_o_b'];
                $val['clinic_id'] = $val['clinic_name'];
                $val['country_id'] = $val['country_name'];
                $val['state_id'] = $val['state_name'];
                $res = $val;
                unset($res['d_o_b']);
                unset($res['country_name']);
                unset($res['state_name']);
                unset($res['clinic_name']);
                $finalError[] = $res;
            }

            foreach ($finalError as $row) {
                fputcsv($file, $row);
            }
            // Close the file
            fclose($file);
            return true;
        } else {
            return false;
        }
    }

    public static function sendCsvErrorsMail($csvErrorFileName, $originalName) {

        $logo = Utility::clinicTemplateLogo();

        $template = EmailTemplate::find()->byTitle('csv_errors_file')->one();
        $data = ['{%logo%}' => $logo,
            '{%csvname%}' => $originalName];

        $content = Utility::changeValues($data, $template->content);

        //$csvFile =  Utility::csvFileExist($csvErrorFileName);
        $admin_email = Utility::getConfig('admin_email');
        $recipient_email = Utility::getConfig('csv_email_recipient');

        Utility::sendCsvEmail($recipient_email, $admin_email, '', "Csv errors file", $content, $csvErrorFileName);
    }

    public static function addNewPatient($post, $sso_clinic_id) {
        if (isset($post['username'])) {
            #check email already exist
            $user = User::find()->byUserName($post['username'])->one();
            if (isset($user['id'])) {
                if ($user['user_role'] == 'patient') {
                    $patient = Patient::find()->byUserId($user['id'])->one();
                    if (isset($patient['clinic_id'])) {
                        $clinic = Clinic::find()->byId($patient['clinic_id'])->one();
                        if (isset($clinic['clinic_id'])) {
                            if ($clinic['clinic_id'] != $sso_clinic_id) {
                                $post['username'] = $post['username'] . "_" . $sso_clinic_id;
                            }
                        } else {
                            $post['username'] = $post['username'] . "_" . $sso_clinic_id;
                        }
                    } else {
                        $post['username'] = $post['username'] . "_" . $sso_clinic_id;
                    }
                } else {
                    $post['username'] = $post['username'] . "_" . $sso_clinic_id;
                }
            }


            $user = User::find()->byUserName($post['username'])->one();
            if (isset($user['id']) && $user['user_role'] == 'patient') {
                $user->auth_key = Yii::$app->security->generateRandomString(20);
                $user->save(FALSE);
                return $user;
            } else {
                if (isset($post['clinic_ref_id'])) {
                    unset($post['clinic_ref_id']);
                }

                if (isset($post['clinic_key'])) {
                    unset($post['clinic_key']);
                }

                $clinic = Clinic::find()->byClinicId($sso_clinic_id)->one();
                if (isset($clinic->id)) {
                    $post['clinic_id'] = $clinic->id;
                } else {
                    return Utility::apiResponseError('invalid_user_access');
                }
                //$post['username'] = $post['email'];


                if (isset($post['language']) && $post['language'] != '') {
                    $post['language'] = $post['language'];
                } else {
                    $post['language'] = '';
                }


                if (isset($post['country_id']) && $post['country_id'] != '') {
                    $post['country_id'] = $post['country_id'];
                } else {
                    $post['country_id'] = '';
                }

                if (isset($post['state_id']) && $post['state_id'] != '') {
                    $post['state_id'] = $post['state_id'];
                } else {
                    $post['state_id'] = '';
                }

                if (isset($post['gender']) && $post['gender'] != '') {
                    $post['gender'] = $post['gender'];
                } else {
                    $post['gender'] = '';
                }

                $post['is_insurence'] = 'no';
                $clinic = new Patients();
                $result = $clinic->crateHciActivePatient($post);

                if (isset($result->id) && $result->id != '') {
                    return User::find()->byId($result->user_id)->one();
                } else {
                    return $result;
                }
            }
        } else {
            return Utility::apiResponseError('invalid_user_access');
        }
    }

    public function crateHciActivePatient($post) {


        $model = new User();

        $model->scenario = 'createHciActivePatient';
        $userAddress = new UserAddress();
        $patient = new Patient();
//        if (isset($post['clinic_ref_id'])) {
//            $getClinicId = Patient::getClinicIdByClinicRefId($post['clinic_ref_id']);
//            $post['clinic_id'] = $getClinicId;
//            if (!$getClinicId) {
//                return Utility::apiResponseError('invalid_clinic_id');
//            }
//        }
//        if (isset($post['clinic_key'])) {
//            $getClinicId = Patient::getClinicIdByClinicKey($post['clinic_key']);
//            $post['clinic_id'] = $getClinicId;
//            if (!$getClinicId) {
//                return Utility::apiResponseError('invalid_clinic_key');
//            }
//        }
//
//        if (Yii::$app->request->headers->get('clinic-key')) {
//            $clinicKey = Yii::$app->request->headers->get('clinic-key');
//            $clinic = Clinics::find()->byClinicKey($clinicKey)->one();
//            $post['clinic_id'] = $clinic->id;
//        }
//
//        if (isset(yii::$app->user->identity->user_role) && yii::$app->user->identity->user_role == 'clinic') {
//            $user_id = yii::$app->user->id;
//            $clinic = Clinic::find()->byUserId($user_id)->one();
//            $post['clinic_id'] = $clinic->id;
//        }
//
//        if (isset(yii::$app->user->identity->user_role)) {
//            if(yii::$app->user->identity->user_role == 'scheduler' || yii::$app->user->identity->user_role == 'clinic_admin'){
//                $login_id = \yii::$app->user->id;
//                $clinic_admin_detail = \common\models\ClinicAdmin::find()->byUserId($login_id)->one();
//                $post['clinic_id'] = $clinic_admin_detail->clinic_id;               
//            }
//        }


        if (!empty($post)) {

            $userAddress->load($post, '');
            $patient->load($post, '');
            $model->load($post, '');

            $insurance = new PatientInsurance();

            if (isset($post['is_insurence']) && $post['is_insurence'] == 'yes') {
                $insurance->scenario = 'createInsurance';
            }
            $insurance->load($post, '');

            $password = (isset($post['password'])) ? $post['password'] : Yii::$app->security->generateRandomString(8);
            $post['password'] = $password;
            $model->setPassword($password);
            $model->generateAccessToken();
            $model->created_by = (isset(yii::$app->user->id) ? yii::$app->user->id : '');
            $model->user_role = User::PATIENT;

            if (!$model->validate()) {
                return $model;
            }
//            if (!$userAddress->validate()) {
//                return $userAddress;
//            }
            if (!$patient->validate()) {
                return $patient;
            }

            if (!$insurance->validate()) {
                return $insurance;
            }
            $returndata = $model->setPatientData($post);

            if (!empty($returndata)) {
                if (isset($returndata->id) && $returndata->id != '') {
                    return self::getPatient($returndata->id, $post['clinic_id']);
                } else {
                    return $returndata;
                }
            } else {
                return Utility::apiResponseError('patient_not_save');
            }
        } else {
            return Utility::apiResponseError('patient_not_save');
        }
    }

    public static function addWellnetPatient($post) {
        $user = User::find()->byUserName($post['username'])->one();
        if (isset($user['id']) && $user['user_role'] == 'patient') {
            $user->auth_key = Yii::$app->security->generateRandomString(20);
            $user->save(FALSE);
            return $user;
        } else {

            if (isset($post['language']) && $post['language'] != '') {
                $post['language'] = $post['language'];
            } else {
                $post['language'] = '';
            }


            if (isset($post['country_id']) && $post['country_id'] != '') {
                $post['country_id'] = $post['country_id'];
            } else {
                $post['country_id'] = '';
            }

            if (isset($post['state_id']) && $post['state_id'] != '') {
                if ($post['state_id'] == '-') {
                    $post['state_id'] = '';
                } else {
                    $post['state_id'] = $post['state_id'];
                }
            } else {
                $post['state_id'] = '';
            }

            if (isset($post['gender']) && $post['gender'] != '') {
                $post['gender'] = $post['gender'];
            } else {
                $post['gender'] = '';
            }

            if (isset($post['date_of_birth']) && $post['date_of_birth'] == '1970-01-01') {
                $post['date_of_birth'] = '';
            }

            // print_r($post);
            // die; 

            $post['is_insurence'] = 'no';
            $clinic = new Patients();
            $result = $clinic->crateHciActivePatient($post);
            return $result;
        }
    }

    /**
     * @descA this function is used to check mrno patient
     * @param $post 
     * @return mixed
     */
    public static function checkMrnoPatient($post = FALSE) {
        $user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'patient') {
            try {
                $patient = Patient::find()->byUserId($user_id)->one();
                if (isset($patient['id'])) {
                    self::savePatientEmr($patient);
                    return true;
                }
            } catch (\Exception $e) {
                return true;
            }
        } else {
            try {

                if (isset($post['patient_id']) && !empty($post['patient_id'])) {
                    $patient = Patient::find()->byId($post['patient_id'])->one();
                    if (isset($patient['id'])) {
                        self::savePatientEmr($patient);
                        return true;
                    }
                }
            } catch (\Exception $e) {
                return true;
            }
        }
    }

    public static function savePatientEmr($patient, $post = false) {

        $patientEmrLog = PatientEmrLog::find()->byPatientId($patient->id)->orderBy('id desc')->one();
        if (isset($patientEmrLog['id'])) {
            $data = json_decode($patientEmrLog->data, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                # JSON is valid
                if (isset($data['Mrno']) && !empty($data['Mrno'])) {
                    return ['Mrno' => $data['Mrno']];
                } else {
                    $patientEmrLog->delete();
                    /* calling emr api */
                    \api\models\Emr::saveEmr($patient, $post);
                    return true;
                }
            } else {
                $patientEmrLog->delete();
                /* calling emr api */
                \api\models\Emr::saveEmr($patient, $post);
                return true;
            }
        } else {
            /* calling emr api */
            \api\models\Emr::saveEmr($patient, $post);
            return true;
        }
    }

    /**
     * @descA used to add csv patient from command line
     * @param $post
     *  
     */
    public static function addCsvPatientCmd($post) {

        if (isset($post['subscriber_id']) && $post['subscriber_id'] != '') {
            $post['is_insurence'] = 'yes';
        } else {
            $post['is_insurence'] = 'no';
        }

        $model = new User();

        $model->scenario = 'createHciActivePatient';
        $userAddress = new UserAddress();
        $patient = new Patient();

        if (!empty($post)) {

            $userAddress->load($post, '');
            $patient->load($post, '');
            $model->load($post, '');

            $insurance = new PatientInsurance();

            if (isset($post['is_insurence']) && $post['is_insurence'] == 'yes') {
                $insurance->scenario = 'createInsuranceCsv';
            }
            $insurance->load($post, '');

            $password = (isset($post['password'])) ? $post['password'] : Yii::$app->security->generateRandomString(8);
            $post['password'] = $password;
            $model->setPassword($password);
            $model->generateAccessToken();
            // $model->created_by = (isset(yii::$app->user->id) ? yii::$app->user->id : '');
            $model->created_by = '';
            $model->user_role = User::PATIENT;

            if (!$model->validate()) {
                return $model;
            }

            if (!$patient->validate()) {
                return $patient;
            }

            if (!$insurance->validate()) {
                return $insurance;
            }
            $returndata = $model->setPatientDataCmd($post);

            if (!empty($returndata)) {
                if (isset($returndata->id) && $returndata->id != '') {

                    $patient = self::getPatient($returndata->id, $post['clinic_id']);

                    /**
                     * - call third party tool apis
                     * - like CC Emr, Easy Script 
                     * - run all process at back-end using console programming 
                     * - CC System will not wait for third party responce
                     *    
                     */
                    # calling emr api

                    try{

//                        \api\models\Emr::callAddNewEmrPatientV2($patient);
                    }catch(\Exception $e){
                        $error = $e->__toString();
                        \console\components\CmdLogger::log('error in calling callCmdAddNewEmrPatient from addCsvPatientCmd- ',$error);
                    }
                    
                    return $patient;
                } else {
                    return $returndata;
                }
            } else {

                $obj = new \common\models\User;
                $obj->addError('error','Patient not saved.');
                return $obj;
            }
        } else {
            $obj = new \common\models\User;
            $obj->addError('error','Invalid params.');
            return $obj;
        }
    }

    public function updatePatientCmd($patient_id, $post) {
        $model = User::findUserByPatientId(['id' => $patient_id]);

        $patient = Patient::find()->byUserId($model->id)->one();
        $oldClinicId = $patient['clinic_id'];

        if (!empty($post) && !empty($model)) {

            $patient->load($post, '');
            $model->updated_by = '';
            $model->scenario = 'updatePatientCsv';
            if (empty($post['profile_picture'])) {
                $post['profile_picture'] = $model->profile_picture;
            }

            $model->load($post, '');

            
            if (!$model->validate()) {
                if ($model->hasErrors()) {
                    return $model;
                }
            }


            if (!$patient->validate()) {
                if ($patient->hasErrors()) {
                    return $patient;
                }
            }



            if (isset($post['clinic_id']) && $post['clinic_id'] != '') {
                $post['clinic_id'] = $post['clinic_id'];
            } else {
                $post['clinic_id'] = $patient['clinic_id'];
            }

            if ($oldClinicId != $post['clinic_id'] ) {
                \common\models\GroupPatient::removePatient($patient['id']);      
            }

            $returndata = $model->updatePatientInfoCmd($post);
            if ($returndata->hasErrors()) {
                return $returndata;
            }

            if (!empty($returndata)) {



                $patient = self::getPatient($patient_id, $post['clinic_id']);

                /**
                 * - call third party tool apis
                 * - like CC Emr, Easy Script 
                 * - run all process at back-end using console programming 
                 * - CC System will not wait for third party responce
                 *    
                 */
                # calling emr api 
                try{
//                    \api\models\Emr::callCmdSaveEmrPatient($patient);
                }catch(\Exception $e){
                    $error = $e->__toString();
                    \console\components\CmdLogger::log('error in calling callCmdSaveEmrPatient from updatePatientCmd- ',$error);
                }

                return $patient;
            } else {
                return Utility::apiResponseError('patient_not_save');
            }
        } else {
            return Utility::apiResponseError('user_not_found');
        }
    }


    /**
     * @descH function for get payment setting and fees of logged in user 
     * @param $post
     *  
     */
    public static function clinicPaymentInfo($userId) {
        $patient = Patient::find()->byUserId($userId)->one();
        if (!empty($patient)) {
            if (isset($patient['clinic_id']) && !empty($patient['clinic_id'])) {
                $clinicInfo = Clinic::find()->byId($patient['clinic_id'])->one();
                if (!empty($clinicInfo->user->userPaymentSettings)) {
                    $data = [];
                    $data['clinic_fees'] = $clinicInfo->user->fees;
                    $patientGroup = \common\models\GroupPatient::find()->byPatientId($patient->id)->one();
                    if(!empty($patientGroup)){
                        if(isset($patientGroup->group)){
                            if($patientGroup->group->copay > 0){
                                $data['clinic_fees'] = $patientGroup->group->copay;
                            }
                        }
                    }
                    
                    foreach ($clinicInfo->user->userPaymentSettings as $key => $setting) {
                        if ($setting['is_used'] == 1) {
                            $data['payment_method'] = $setting['payment_gateway'];
                            $data['setting'] = unserialize($setting->setting);
                        }
                    }
                    return $data;
                } else {
                    return [];
                }
            }
        }
        return Utility::apiResponseError('invalid_user_access');
    }

    public static function UploadCsvDob() {

        if (($getfile = fopen('uploads/patient/livedobupdate.csv', "r")) !== false) {
            $i = 0;
            $done = 0;
            $col_count = 0;
            $skipped = 0;
            while (($data = fgetcsv($getfile)) !== false) {
                //print_r($data);
//                        echo $data[0];
//                        echo "  = >  ";
                $date = date('Y-m-d', strtotime($data[9]));
                echo "UPDATE `user` SET `date_of_birth` = '$date' WHERE `user`.`username` = '$data[0]';";
                echo "\n";
            }
        }
    }

    public static function checkPhoneNumberOld($post){
        if (!empty($post['userId'])) {
            $patient = \common\models\Patient::find()->select('user_id')->where(['id' => $post['userId']])->one();
            $userData = \common\models\User::find()->where('phone_number =:phone_number and status!=:status and id!=:id', ['phone_number' => $post['phone_number'], 'status' => 'deleted', 'id' => $patient['user_id']])->all();
        } else {
            $userData = \common\models\User::find()->where('phone_number =:phone_number and status!=:status', ['phone_number' => $post['phone_number'], 'status' => 'deleted'])->all();
        }
        $exist = (count($userData)) ? true : false;
        return $exist;
    }

    public static function checkPhoneNumber($post){
        $key = yii::$app->params['encrypt_key'];
        if (!empty($post['userId'])) {
            $patient = \common\models\Patient::find()->select('user_id')->where(['id' => $post['userId']])->one();
            $userData = \common\models\User::find()
                    ->select(['phone_number' => 'CAST(IFNULL(AES_DECRYPT(phone_number, "'.$key.'"),phone_number) AS CHAR(20))'])
                    ->where('status!=:status and id!=:id', ['status' => 'deleted', 'id' => $patient['user_id']])
                    ->andFilterHaving(['=', 'phone_number', $post['phone_number']])
                    ->all();            
        } else {
            $userData = \common\models\User::find()
                    ->select(['phone_number' => 'CAST(IFNULL(AES_DECRYPT(phone_number, "'.$key.'"),phone_number) AS CHAR(20))'])
                    ->where('status!=:status', ['status' => 'deleted'])
                    ->andFilterHaving(['=', 'phone_number', $post['phone_number']])
                    ->all();
        }
        $exist = (count($userData)) ? true : false;
        return $exist; 
    }
    
    public static function ckeckClinicMsgPermission($userId){
        if(\yii::$app->user->identity->user_role==='patient'){
            $patient = Patient::find()->byUserId($userId)->one();
            $response = [];
            if(!empty($patient->clinic)){
                $response['allow_messaging'] = $patient->clinic->allow_messaging;
            }
            return $response;
        }
        return Utility::apiResponseError('invalid_user_access');
    }
    
    public static function getMyPassword(){
        return self::$myPassword;
    }
    public static function setMyPassword($password){
        self::$myPassword = $password;
    }


}
