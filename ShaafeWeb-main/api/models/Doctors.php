<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use api\models\LoginForm;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
use api\components\Utility;
use common\models\User;
use common\models\UserAddress;
use common\models\DoctorClinics;
use common\models\DoctorLicense;
use common\models\UserDevices;
use common\models\Doctor;
use common\models\EmailTemplate;
use common\models\DoctorSpeciality;
use common\models\DoctorSchedule;
use common\models\Clinic;
use common\models\UserNotification;
use common\models\Patient;
use common\models\CsvFile;
use common\models\CsvFileErrors;
use common\models\UserPrivileges;
use common\models\ChatRoom;
use common\models\TinyUrl;
use nickcv\encrypter;
use yii\data\SqlDataProvider;
use common\models\DoctorLicenseCities;

/**
 * @author Sudhir Pandey <sudhirp@neuronsolutions.com>
 * @desc this class use to perform action on doctors
 */
class Doctors extends Doctor {

    public function crateDoctor($post) {
        if (yii::$app->user->identity->user_role == 'scheduler') {

            return Utility::apiError('201', 'no_permission');
        } 
        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();
        try {
            $model = new User();
            $model->scenario = 'createDoctor';

            if ($model->load($post, '')) {
                $model->date_of_birth = date('Y-m-d', strtotime($post['date_of_birth']));
                $password = Yii::$app->security->generateRandomString(8);
                $model->setPassword($password);
                $model->generateAccessToken();
                $model->user_role = User::DOCTOR;
                $model->created_by = Yii::$app->user->id;
                // set email and sms alert settings and phone number priority for receiving messages
                $model->recieve_alert_on = json_encode(array('email' => true, 'sms' => false));
                $model->send_message_on = 'phone_number';

                if ($model->validate() && $model->save()) {

                    $user_address = new UserAddress();
                    $user_address->user_id = $model->id;
                    $user_address->load($post, '');
                    $user_address->setLatLongbyAddress($post);
                    if ($user_address->validate() && $user_address->save()) {

//                        $userdevice = new UserDevices();
//                        $device = $userdevice->addUserDevice($model->id, $post);

                        $doctor = $this->saveDoctorDetail($model->id, $post);
                        if (is_object($doctor)) {
                            $transaction->rollback();
                            return $doctor;
                        }
                        
                        
                        

                        // if (yii::$app->user->identity->user_role == 'clinic' || yii::$app->user->identity->user_role == 'scheduler' || yii::$app->user->identity->user_role == 'clinic_admin') {
                        if (yii::$app->user->identity->user_role == 'clinic' || yii::$app->user->identity->user_role == 'scheduler') {

                            $assign = $this->assignDrClinicbyKey($doctor, $post);
                            if (is_object($assign)) {
                                $transaction->rollback();
                                return $assign;
                            }
                        } else {

                            if (isset($post['clinic_id']) && !empty($post['clinic_id'])) {
                                $clinicAssgin = explode(',', $post['clinic_id']);
                                /* if (count($clinicAssgin) > 4) {
                                  $transaction->rollback();
                                  return Utility::apiError('201', 'clinic_allowed');
                                  } */
                            }

                            $assign = $this->assignDrClinic($doctor, $post);
                            if (is_object($assign)) {
                                $transaction->rollback();
                                return $assign;
                            }
                        }

                        if (isset($post['license_detail'])) {
                            if (count($post['license_detail']) > 50) {
                                $transaction->rollback();
                                return Utility::apiError('201', 'license_allowed');
                            }
                        }

                        $assign = $this->setDoctorLicense($doctor, $post);
                        if (is_object($assign)) {
                            $transaction->rollback();
                            return $assign;
                        }

                        if (isset($post['speciality_id'])) {
                            $addspecility = explode(',', $post['speciality_id']);
                            if (count($addspecility) > 3) {
                                $transaction->rollback();
                                return Utility::apiError('201', 'speciality_allowed');
                            }
                        }
                        if (isset($post['language_id']) && !empty($post['language_id'])) {  // added to check language id
                           
                            \common\models\DoctorLanguage::saveDoctorLanguage($doctor, $post);
                        }



                        $assign = $this->setDoctorSpeciality($doctor, $post);
                        if (is_object($assign)) {
                            $transaction->rollback();
                            return $assign;
                        }

                        // if clinic or admin add doctor then save notification details 

                        if (yii::$app->user->identity->user_role == 'clinic') {
                            $clinic = Clinic::find()->byUserId(yii::$app->user->id)->one();
                            $admin = User::find()->where(['user_role' => 'admin'])->one();
                            self::saveAddDoctorNotification($clinic->id, $doctor, $admin->id, 'add_doctor');
                        } else {
                            if (yii::$app->user->identity->user_role == 'scheduler' || yii::$app->user->identity->user_role == 'clinic_admin') {
                                $login_id = \yii::$app->user->id;
                                $clinic_admin_detail = \common\models\ClinicAdmin::find()->byUserId($login_id)->one();
                                $admin = User::find()->where(['user_role' => 'admin'])->one();
                                self::saveAddDoctorNotification($clinic_admin_detail->clinic_id, $doctor, $admin->id, 'add_doctor');
                            } else {
                                $admin = User::find()->where(['id' => yii::$app->user->id])->one();
                                if (isset($post['clinic_id']) && !empty($post['clinic_id'])) {
                                    $clinicIds = explode(',', $post['clinic_id']);
                                    self::saveAddDoctorNotification($clinicIds, $doctor, $admin->id, 'add_doctor');
                                }
                            }
                        }

                        $this->sendEmailToDoctor($model, $post, $password); // Function for send email to doctor
                        $transaction->commit();
                        $response = self::getDoctorById($doctor);
                        if ($response) {

                            return $response;
                        } else
                            return Utility::apiError('201', 'doctor_not_save');
                    } else {
                        $transaction->rollback();
                        return $user_address;
                    }
                } else {
                    $transaction->rollback();
                    return $model;
                }
            } else {
                $transaction->rollback();
                return Utility::apiError('201', 'doctor_not_save');
            }
        } catch (Exception $ex) {

            $transaction->rollback();
            return $ex;
        }
    }

    public function sendEmailToDoctor($model, $post, $password) {
        $clinicName = '';
        $clinicLogoName = '';
        $clinicAssgin = explode(',', $post['clinic_id']);
        $admin_email = Utility::getConfig('admin_email');
        $clinicId = '';
        if (yii::$app->user->identity->user_role == 'clinic') {
            $user_id = yii::$app->user->id;
            $clinicDetail = Clinic::findClinicByAttr(['user_id' => $user_id]);

            if (!empty($clinicDetail)) {
                $clinicName = $clinicDetail->clinic_name;
                $clinicLogoName = $clinicDetail->logo;
                $clinicId = $clinicDetail->id;
                if (!empty($clinicDetail->email_sent_from)) {
                    $admin_email = $clinicDetail->email_sent_from;
                }
            }
        } else {
            foreach ($clinicAssgin as $val) {
                $clinicDetail = Clinic::findClinicByAttr(['id' => $val]);
                if (!empty($clinicDetail)) {
                    $clinicName = $clinicName . ',' . $clinicDetail->clinic_name;
                    $clinicLogoName = ''; // this var det because admin asign doctor with multiple clinic                     
                }
            }
            $clinicName = trim($clinicName, ",");
        }
        $link = TinyUrl::getTinyUrl(Utility::getAppLinkUrl($clinicId)); //Utility::getAppLinkUrl($clinicId); // added
        if ($link == '') {
            $link = yii::getAlias('@base_url');
        }
        $template = EmailTemplate::find()->byTitle('doctorCreate')->one();
        $data = ['{%title%}' => $post['title'],
            '{%last_name%}' => $model->last_name,
            '{%username%}' => $model->username,
            '{%password%}' => $password,
            '{%link%}' => $link];
        //'{%clinic_name%}' => $clinicName];
        $content = Utility::changeTemplateContent($data, $clinicLogoName, $template->content);

        if (!empty($model->email)) {
            Utility::sendEmail($model->email, $admin_email, '', "SignUp Email", $content);
        }
    }

    public function saveDoctorDetail($user_id, $post) {
        $doctor = new Doctor();
        $doctor->user_id = $user_id;
        $doctor->scenario = 'addDoctor';
        $doctor->load($post, '');

        if ($doctor->validate() && $doctor->save()) {
            return $doctor->id;
        } else {
            return $doctor;
        }
    }

    public function assignDrClinic($doctor_id, $post) {
        if (isset($post['clinic_id']) && !empty($post['clinic_id'])) {

            $clinicAssgin = explode(',', $post['clinic_id']);
            foreach ($clinicAssgin as $val) {
                $doctor = new DoctorClinics();
                $doctor->doctor_id = $doctor_id;
                $doctor->created_at = date('Y-m-d H:i:s');
                $doctor->clinic_id = $val;
                if ($val != '') {
                    if (!$doctor->save()) {
                        return $doctor;
                    }
                }
            }
            return true;
        } else {
            $clinic = Utility::getDefaultClinic();

            if (!empty($clinic)) {

                $doctor = new DoctorClinics();
                $doctor->doctor_id = $doctor_id;
                $doctor->created_at = date('Y-m-d H:i:s');
                $doctor->clinic_id = $clinic->id;
                if (!$doctor->save()) {
                    return $doctor;
                }
            }
            return true;
        }
    }

    public function assignDrClinicbyKey($doctor_id, $post) {
        if (yii::$app->user->identity->user_role == 'scheduler' || yii::$app->user->identity->user_role == 'clinic_admin') {
            $login_id = \yii::$app->user->id;
            $clinic_admin_detail = \common\models\ClinicAdmin::find()->byUserId($login_id)->one();
            $user_id = $clinic_admin_detail->clinic->user_id;
        } else {
            $user_id = yii::$app->user->id;
        }
        $clinic = Clinic::find()->byUserId($user_id)->one();
        $count = DoctorClinics::find()->where(['clinic_id' => $clinic->id])->all();
        $doctorsInClinic = count($count);
        if ($doctorsInClinic < $clinic->number_of_doctors) {
            $doctor = new DoctorClinics();
            $doctor->doctor_id = $doctor_id;
            $doctor->created_at = date('Y-m-d H:i:s');
            $doctor->clinic_id = $clinic->id;
            if ($clinic->id != '') {
                if (!$doctor->save()) {
                    return $doctor;
                }
            }
        } else {
            $error = Utility::apiError('201', 'max_doctors_in_clinic');
            $obejct = (object) $error;
            return $obejct;
        }
    }

    public function setDoctorLicense($doctor_id, $post) {

        if (isset($post['medical_license_country']) && !empty($post['medical_license_country'])) {

            $doctor = new DoctorLicense();
            $isLicenceExiest = DoctorLicense::find()->where(['medical_license_number' => $post['medical_license_number']])->andWhere('doctor_id != :doctor_id', ['doctor_id' => $doctor_id])->one();
            if (!empty($isLicenceExiest)) {
                return false;
            }
            $doctor->doctor_id = $doctor_id;
            $doctor->country_id = (int) $post['medical_license_country'];
            $doctor->state_id = isset($post['medical_license_state']) && $post['medical_license_state'] != '' ? (int) $post['medical_license_state'] : '';
            $doctor->expiration_date = $post['expiration_date'];
            $doctor->created_at = date('Y-m-d H:i:s');
            $doctor->medical_license_number = $post['medical_license_number'];

            if ($doctor->save()) {
                return true;
            }
            return false;
        } elseif (isset($post['license_detail'])) {

            foreach ($post['license_detail'] as $key => $val) {

                $doctor = new DoctorLicense();
                $isLicenceExiest = DoctorLicense::find()->where(['medical_license_number' => $val['medical_license_number']])->andWhere('doctor_id != :doctor_id', ['doctor_id' => $doctor_id])->one();
                if (!empty($isLicenceExiest)) {
                    return $doctor;
                }
                $doctor->doctor_id = $doctor_id;
                $doctor->country_id = $val['country_id'];
                $doctor->state_id = $val['state_id'];
                $doctor->expiration_date = $val['expiration_date'];
                $doctor->created_at = date('Y-m-d H:i:s');
                $doctor->medical_license_number = $val['medical_license_number'];
                if ($doctor->save()) {
                    DoctorLicenseCities::updateLicenseCities($doctor->id, $val['medical_license_city']);
                } else {
                    return $doctor;
                }
            }
            return true;
        }
    }

    public function setDoctorSpeciality($doctor_id, $post) {
        if (isset($post['speciality_id'])) {
            $addspecility = explode(',', $post['speciality_id']);
            foreach ($addspecility as $val) {
                $doctor = new DoctorSpeciality();
                $doctor->doctor_id = $doctor_id;
                $doctor->created_at = date('Y-m-d H:i:s');
                $doctor->speciality_id = $val;
                if ($val != '') {
                    if (!$doctor->save()) {
                        return $doctor;
                    }
                }
            }
            return true;
        }
    }

    /**
     * @desc this fun() also call by nurse
     * @param $data
     * @return object
     * @desc function use to search and get doctor list 
     * @call DoctorController/actionIndex ,
     */
    public static function getDoctorList($data) {
        if (isset($data['sort_by']) && $data['sort_by'] != '') {

            if (yii::$app->user->identity->user_role == 'patient') {
                $user_id = yii::$app->user->id;
                $patient = Patient::find()->byUserId($user_id)->one();
                $fees = $patient->clinic->user->fees;
                if ($fees == '') {
                    $fees = 0;
                }
            }

            if (yii::$app->user->identity->user_role == 'nurse') {
                $patient = \common\models\NurseClinics::find()->byNurse(yii::$app->user->id)->one();
                $fees = $patient->clinic->user->fees;
                if ($fees == '') {
                    $fees = 0;
                }
            }

            #get doctor detail sort by fees.
            $query = Doctor::find()->customSelect()
                    ->addSelect(new \yii\db\Expression('(CASE doctor.payment_mode WHEN "free" THEN 0 ELSE (IFNULL(user.fees,(0+' . $fees . '))) END) AS total_fees'))
                    ->byType('doctor')
                    ->byStatusNotDeleted('deleted')
                    ->join('JOIN', 'user', 'doctor.user_id = user.id')
                    ->join('JOIN', 'doctor_clinics', 'doctor_clinics.doctor_id =doctor.id')
                    ->join('LEFT JOIN', 'clinic', 'doctor_clinics.doctor_id =clinic.id')
                    ->join('LEFT JOIN', 'user clinic_user', 'clinic_user.id=clinic.user_id');
        } else {
            #get doctor list 
            $query = Doctor::find()->customSelect()
                    ->byType('doctor')
                    ->byStatusNotDeleted('deleted')
                    ->join('JOIN', 'user', 'doctor.user_id = user.id');
        }
        /*
         * (patient side)
         * changed to get only those doctors whose license has not expired 
         */
        if (yii::$app->user->identity->user_role == 'patient' || yii::$app->user->identity->user_role == 'nurse') {
            $query->joinWith(['doctorLicenses']);
            $query->joinWith(['doctorLanguages']);
            $query->join('LEFT JOIN', 'favorite_doctor favorite_doctor', 'doctor.id=favorite_doctor.doctor_id');
            $query->join('LEFT JOIN', 'doctor_license_cities', 'doctor_license.id=doctor_license_cities.doctor_license_id');
            $query->andWhere(['>=', 'doctor_license.expiration_date', date('Y-m-d')]);


            if (isset($data['gender']) && $data['gender'] != "") {
                $query->byFilterHavingGender($data['gender']);
            }
            if (isset($data['language_id']) && $data['language_id'] != "") {
                $query->andWhere(['=', 'doctor_language.language_id', $data['language_id']]);
            }
            if (isset($data['city_id']) && $data['city_id'] != "") {
                $query->andWhere(['=', 'doctor_license_cities.city_id', $data['city_id']]);
            }
            $query->groupBy('user_id');
        }
        
        #changes end 

        if (isset($data['search']) && $data['search'] != "") {

            $query->customFilterHaving($data['search']);
        }

        if (isset($data['last_name']) && $data['last_name'] != "") {
            $query->byFilterHavingLastName($data['last_name']);
        }


        if (isset($data['doctor_id']) && $data['doctor_id'] != "") {
            $query->byId($data['doctor_id']);
        }

        if (yii::$app->user->identity->user_role == 'clinic') {
            $user_id = yii::$app->user->id;
            $clinic = Clinic::find()->byUserId($user_id)->one();
            $data['clinic_id'] = $clinic->id;
        }

        if (yii::$app->user->identity->user_role == 'patient') {
            $user_id = yii::$app->user->id;
            $patientdata = Patient::find()->byUserId($user_id)->one();
            $data['clinic_id'] = $patientdata['clinic_id'];
        }

        if (yii::$app->user->identity->user_role == 'scheduler' || yii::$app->user->identity->user_role == 'clinic_admin') {
            if (isset($data['clinic_id']) && $data['clinic_id'] != '') {
                $data['clinic_id'] = $data['clinic_id'];
            } else {
                $login_id = \yii::$app->user->id;
                $clinic_admin_detail = \common\models\ClinicAdmin::find()->byUserId($login_id)->one();
                $data['clinic_id'] = $clinic_admin_detail->clinic_id;
            }
        }


        if (isset($data['clinic_id']) && $data['clinic_id'] != '') {
            $subquery = DoctorClinics::find()->select('doctor_id')->byClinicId($data['clinic_id'])->byStatus('active')->all();
            $doctor_id = array();
            foreach ($subquery as $key) {
                $doctor_id[] = $key->doctor_id;
            }
            $query->byAllId($doctor_id);
        }

        if (isset($data['speciality_id']) && $data['speciality_id'] != '') {
            $subquery = DoctorSpeciality::find()->select('doctor_id')->bySpecialityId($data['speciality_id'])->all();
            $doctor_id = array();
            foreach ($subquery as $key) {
                $doctor_id[] = $key->doctor_id;
            }
            $query->byAllId($doctor_id);
        }

        // if (isset($data['country_id']) && $data['country_id'] != '') {
        //     $subquery = UserAddress::find()->select('user_id')->andWhere('country_id = :country_id', ['country_id' => $data['country_id']])->all();
        //     $user_id = array();
        //     foreach ($subquery as $key) {
        //         $user_id[] = $key->user_id;
        //     }
        //     $query->byAllUserId($user_id);
        // }

        if (isset($data['country_id']) && $data['country_id'] != '') {
            $currentDate = date('Y-m-d');
            if ($data['country_id'] != '223' && $data['country_id'] != '135') {
                $subquery = DoctorLicense::find()->select('doctor_id')->andWhere('country_id = :country_id', ['country_id' => $data['country_id']])->andWhere('expiration_date >= :expiration_date', ['expiration_date' => $currentDate])->all();
            } else {
                if (isset($data['state_id']) && $data['state_id'] != '') {
                    $subquery = DoctorLicense::find()->select('doctor_id')->andWhere('state_id = :state_id', ['state_id' => $data['state_id']])->andWhere('expiration_date >= :expiration_date', ['expiration_date' => $currentDate])->all();
                } else {
                    $subquery = DoctorLicense::find()->select('doctor_id')->andWhere('country_id = :country_id', ['country_id' => $data['country_id']])->andWhere('expiration_date >= :expiration_date', ['expiration_date' => $currentDate])->all();
                }
            }


            $doctor_ids = [];
            foreach ($subquery as $doctorId) {
                $doctor_ids[] = Doctor::find()->select('user_id')->andWhere('id = :id', ['id' => $doctorId['doctor_id']])->one();
            }
            $user_id = array();
            foreach ($doctor_ids as $key) {
                if (isset($key->user_id)) {
                    $user_id[] = $key->user_id;
                }
            }
            $query->byAllUserId($user_id);
        }
        /*
         * Search by alphabet
         */
        if (isset($data['alphabet']) && $data['alphabet'] != "") {
            $query->byFilterHavingAlphabet($data['alphabet']);
        }
        if (isset($data['sort_by']) && $data['sort_by'] != '') {
            if ($data['sort_by'] == 'low_to_high') {
                $query->orderBy('total_fees ASC');
            } else {
                $query->orderBy('total_fees DESC');
            }
        } else {
            //$query->orderBy('user.first_name ASC');
            $query->orderBy('`doctor`.`is_online` DESC , user.last_name ASC');
        }
        if (isset($data['favourite']) && !empty($data['favourite'])) {
            $patient = Patient::find()->byUserId(\yii::$app->user->id)->one();
            $subquery = \common\models\FavoriteDoctor::find()->where(['patient_id' => $patient->id, 'is_favorite' => 1])->all();
            $doctor_id = array();
            foreach ($subquery as $key) {
                $doctor_id[] = $key->doctor_id;
            }
            $query->andWhere(['in', 'doctor.id', $doctor_id]);
        }

        if (isset($data['page_size']) && $data['page_size'] != '') {
            $dataProvider = new ActiveDataProvider([
                'query' => $query,
                'pagination' => [
                    'pageSize' => !empty($data['page_size']) ? $data['page_size'] : 10,
                ],
                'sort' => [
                // 'defaultOrder' => [
                //     'id' => SORT_ASC,
                // ]
                ],
            ]);
        } else {
            $dataProvider = new ActiveDataProvider([
                'query' => $query,
                'sort' => [
                    'defaultOrder' => [
                        'id' => SORT_DESC,
                    ]
                ],
            ]);
        }




        // if (yii::$app->user->identity->user_role == 'patient') {
        //     $mainArray = [];
        //     foreach ($dataProvider->getModels() as $key => $values) {
        //         $dates = DoctorLicense::find()->where(['doctor_id' => $values->id])->andWhere('expiration_date >= :expiration_date', ['expiration_date' => date('Y-m-d')])->one();
        //         if (!empty($dates)) {
        //             $mainArray [] = $values;
        //         }
        //     }
        //     $dataProvider->setModels($mainArray);
        // }


        return $dataProvider;
    }

    public static function deleteDoctor($doctor_id) {

        if (yii::$app->user->identity->user_role == 'scheduler') {
            return Utility::apiError('201', 'no_permission');
        }

        $user = Doctor::find()->byId($doctor_id)->one();
        if (empty($user)) {
            return Utility::apiResponseError('invalid_user_access');
        }
//        # to check whether this doctor is associated with more than one clinic or not 
//        # if yes then this doctor can not be deleted
//        if (yii::$app->user->identity->user_role == 'clinic' || yii::$app->user->identity->user_role == 'clinic_admin') {
//            $doctorsClinics = DoctorClinics::find()->where(['doctor_id' => $doctor_id])->all();
//            if (count($doctorsClinics) > 1) {
//                return Utility::apiError(201, 'can_not_delete_doctor');
//            }
//        }

        if (yii::$app->user->identity->user_role == 'clinic') {
            $user_id = yii::$app->user->id;
            $clinic = Clinic::find()->byUserId($user_id)->one();
            $assignDr = DoctorClinics::find()->byClinicId($clinic->id)->findByDoctorId($doctor_id)->one();
            if (empty($assignDr)) {
                return Utility::apiError('201', 'invalid_doctor_access');
            }

            $assignDr->status = 'deleted';
            if ($assignDr->save(false)) {
                UserDevices::deleteAll(['user_id' => $user->user_id]);
                return Utility::apiSuccess('doctor_delete');
            } else {
                return Utility::apiError('201', 'invalid_doctor_access');
            }
        }

        if (yii::$app->user->identity->user_role == 'clinic_admin') {

            $clinicAdmin = \common\models\ClinicAdmin::find()->byUserId(\yii::$app->user->id)->all();
            foreach ($clinicAdmin as $ca) {
                $assignDr = DoctorClinics::find()->byClinicId($ca->clinic_id)->findByDoctorId($doctor_id)->one();
                if (isset($assignDr->id)) {
                    $assignDr->status = 'deleted';
                    $assignDr->save(false);
                    UserDevices::deleteAll(['user_id' => $user->user_id]);
                }
            }
            return Utility::apiSuccess('doctor_delete');
        }

        if (yii::$app->user->identity->user_role == 'admin') {
            DoctorClinics::updateAll(['status' => 'deleted'], ['doctor_id' => $doctor_id]);
            UserDevices::deleteAll(['user_id' => $user->user_id]);
            return Utility::apiSuccess('doctor_delete');
        }

//        #delete doctor
//        Chat::deleteDoctorChat($doctor_id);        
//        \common\models\PatientAppointment::deleteAll(['doctor_id' => $doctor_id]);
//        DoctorSchedule::deleteAll(['doctor_id' => $doctor_id]);
//        \common\models\DoctorScheduleGroup::deleteAll(['doctor_id' => $doctor_id]);
//        $userDetail = User::find()->byId($user->user_id)->one();
//        
//        if (!empty($userDetail)) {
//            if ($userDetail->delete()) {
//                $user->delete();
//                return Utility::apiSuccess('doctor_delete');
//            } else {
//                return Utility::apiResponseError('doctor_not_delete');
//            }
//        } else {
//            return Utility::apiResponseError('invalid_user_access');
//        }
    }

    public static function getDoctorById($id) {

        if (yii::$app->user->identity->user_role == 'clinic') {
            $user_id = yii::$app->user->id;
            $clinic = Clinic::find()->byUserId($user_id)->one();
            $assignDr = DoctorClinics::find()->byClinicId($clinic->id)->findByDoctorId($id)->one();

            if (empty($assignDr)) {
                return Utility::apiError('201', 'invalid_doctor_access');
            }
        }
        $userDetail = Doctor::find()->byId($id)->one();
        if (!empty($userDetail))
            return $userDetail;
        else
            return Utility::apiResponseError('invalid_user_access');
    }

    public static function updateDoctor($id, $post) {



        if (yii::$app->user->identity->user_role == 'scheduler') {
            return Utility::apiError('201', 'no_permission');
        }

        if (yii::$app->user->identity->user_role == 'clinic') {
            $user_id = yii::$app->user->id;
            $clinic = Clinic::find()->byUserId($user_id)->one();
            $assignDr = DoctorClinics::find()->byClinicId($clinic->id)->findByDoctorId($id)->one();
            if (empty($assignDr)) {
                return Utility::apiError('201', 'invalid_doctor_access');
            }
        }

        if (yii::$app->user->identity->user_role == 'clinic_admin') {
            $login_id = yii::$app->user->id;
            $clinic_admin_detail = \common\models\ClinicAdmin::find()->byUserId($login_id)->one();
            $user_id = $clinic_admin_detail->clinic->user_id;
            $clinic = Clinic::find()->byUserId($user_id)->one();
            $assignDr = DoctorClinics::find()->byClinicId($clinic->id)->findByDoctorId($id)->one();
            if (empty($assignDr)) {
                return Utility::apiError('201', 'invalid_doctor_access');
            }
        }

        if (isset($post['license_detail'])) {
            if (count($post['license_detail']) > 50) {
                return Utility::apiError('201', 'license_allowed');
            }
        }
        if (isset($post['clinic_id'])) {
            $clinicAssgin = explode(',', $post['clinic_id']);
            /* if (count($clinicAssgin) > 4) {
              return Utility::apiError('201', 'clinic_allowed');
              } */

            if (yii::$app->user->identity->user_role == 'admin') {
                $defaulClinic = Utility::getDefaultClinic();
                if (empty($post['clinic_id']) && !empty($defaulClinic)) {
                    $status = self::checkNoOfDoctorStatus($defaulClinic->id, $id);
                    if (!$status) {
                        return Utility::apiResponseError('max_doctors_in_selected_clinic');
                    }
                } else {
                    foreach ($clinicAssgin as $clinic) {
                        $status = self::checkNoOfDoctorStatus($clinic, $id);
                        if (!$status) {
                            return Utility::apiResponseError('max_doctors_in_selected_clinic');
                        }
                    }
                }
            }
        }

        if (isset($post['speciality_id'])) {
            $specialtyAssgin = explode(',', $post['speciality_id']);
            if (count($specialtyAssgin) > 3) {
                return Utility::apiError('201', 'speciality_allowed');
            }
        }
        if (isset($post['language_id'])) {
            $specialtyAssgin = explode(',', $post['language_id']);
            if (count($specialtyAssgin) > 4) {
                return Utility::apiError('201', 'language_allowed');
            }
        }

        $model = User::findUserByDoctorId(['id' => $id]);
        $userAddress = new UserAddress();
        $doctor = new Doctor();
        $model->scenario = 'updateDoctor';
        if (!empty($model)) {
            if (empty($post['profile_picture'])) {
                $post['profile_picture'] = $model->profile_picture;
            }
            $model->updated_by = yii::$app->user->id;
            $model->attributes = $post;
            
            if (!$model->validate()) {
                return $model;
            }


            //print_r($post);die;
            $returndata = $model->updateDoctor($post);
            if (is_object($returndata)) {   // 17-01-2017
                if ($returndata->hasErrors()) {  //added to check npi number 
                    return $returndata;
                }
            }

            if (!empty($returndata)) {
                return $response = self::getDoctorById($id);
            } else {
                return Utility::apiError('201', 'doctor_not_update');
            }
        } else {
            return Utility::apiResponseError('user_not_found');
        }
    }

    public static function checkNoOfDoctorStatus($clinic_id, $doctor_id) {

        $clinic = Clinic::find()->byId($clinic_id)->one();
        $totaldoctor = DoctorClinics::find()
                ->join('join', 'doctor', 'doctor.id = doctor_clinics.doctor_id')
                ->join('join', 'user', 'user.id = doctor.user_id')
                ->byClinicId($clinic_id)
                ->byNotDoctorId($doctor_id)
                ->byStatus('active')
                ->all();
        $totalcount = count($totaldoctor);
        if ($clinic->number_of_doctors > $totalcount) {
            return true;
        } else {
            return false;
        }
    }

    public static function getClinicList($data = array()) {
        $model = new DoctorClinics();
        return $model->getClinicList($data);
    }

    public static function getClinicListApi($data = array()) {
        $model = new DoctorClinics();
        return $model->getClinicListApi($data);
    }

    public static function importResourceId($file) {
        $count = 0;

        if (!empty($file)) {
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
                    $userDetail = array();
                    while (($data = fgetcsv($getfile)) !== false) {

                        if ($i != 0) {
                            $row = array();
                            for ($j = 0; $j < count($data); $j++) {

                                if ($j == 0) {
                                    $row['resource_id'] = (isset($data[$j])) ? $data[$j] : '';
                                }
                                if ($j == 9) {
                                    $row['username'] = (isset($data[$j])) ? $data[$j] : '';
                                }
                            }
                            $userDetail[$i] = $row;
                        }
                        $i++;
                    }

//                    print_r($userDetail);
//                    die;
                    $response = array();
                    $i = 0;
                    foreach ($userDetail as $drdetail) {
                        if (isset($drdetail['username']) && $drdetail['username'] != '') {
                            $user = User::find()->byUserName($drdetail['username'])->one();
                            if (isset($user->id)) {
                                $docotr = Doctor::find()->byUserId($user->id)->one();
                                if (isset($docotr->id)) {
                                    $docotr->resource_id = $drdetail['resource_id'];
                                    $docotr->save(FALSE);
                                    $response[$i]['resource'] = $drdetail['resource_id'];
                                    $response[$i]['username'] = $drdetail['username'];
                                    $i++;
                                }
                            }
//                         echo "resource id=>".$drdetail['resource_id']." username=>".$drdetail['username']."</br>";
                        }
                    }
                }

                return $response;
            }
        } else {
            return Utility::apiResponseError('file_not_found');
        }
    }

    public static function getDegrees($degree) {
        $array = ['MD', 'DO', 'NP', 'PA', 'LCSW', 'LCP', 'PHD', 'OMD', 'DPT', 'PT', 'DVM', 'VMD', 'DPM', 'DC'];
        if (in_array($degree, $array)) {
            return $degree;
        } else {
            return $degree = '';
        }
    }

    public static function getActiveDays($clinic_id) {

        $model = new DoctorSchedule();
        $user_id = yii::$app->user->id;
        $doctor = Doctor::find()->byUserId($user_id)->one();

        return $model->getActiveDays($doctor->id, $clinic_id);
    }

    public static function getSpecialityIds($names) {

        //$names = str_replace(' ', '', $specialityNames);
        // $names = preg_replace('/\s+/', '', $specialityNames);

        if (!empty($names)) {
            $names = explode(',', $names);
            $recds = Specialities::find()->select('id')->where(['in', 'name', $names])->all();
            $res = array();
            if ($recds) {
                foreach ($recds as $value) {
                    $res[] = $value->id;
                }
                $recds = implode(',', $res);
            }
            return $recds;
        }
        return '';
    }

    public static function getClinicIds($names) {
        //$names = str_replace(' ', '', $clinicNames);
        // $names = preg_replace('/\s+/', '', $clinicNames);

        if (!empty($names)) {
            $names = explode(',', $names);
            $recds = Clinic::find()->select('id')->where(['in', 'clinic_name', $names])->all();
            $res = array();
            if ($recds) {
                foreach ($recds as $value) {
                    $res[] = $value->id;
                }
                $recds = implode(',', $res);
            }
            return $recds;
        }
        return '';
    }

    public static function checkValidClinicIds($ids, $state) {
        $res = array();
        $clnc = array();
        if (!empty($ids)) {
            $clinics = explode(',', $ids);
            foreach ($clinics as $clin) {
                $recds = Clinic::findOne($clin);
                if ($recds && isset($recds->user->userAddresses[0]->state_id)) {
                    if ($recds->user->userAddresses[0]->state_id == $state) {
                        $res[] = $clin;
                    }
                }
            }
            if (!empty($res)) {
                $clnc = implode(',', $res);
            }
            return $clnc;
        }
        return '';
    }

    /**
     * @param string $uuid ex : ff9db4b8-8bf2-45a2-a1bf-ca303236bd20
     * @return string
     */
    public static function getEncryptedFilter($uuid) {

        $data = array("filter.patientid.equals" => $uuid);
        $jsondata = json_encode($data);

        $method = '-aes-128-cbc -A -a -nosalt -K'; //"aes-128-cbc";

        $encryption_key = '30303030303030303030303030303030';
        $iv = '63617265636c6978';

        $encrypted = openssl_encrypt($jsondata, $method, $encryption_key, 0, $iv);

        $base64 = urlencode(base64_encode($encrypted));
        #Outputs: This is a readable string. => OeOiTWcgIPC1xIZaDJ3XTEaY/D4m1sQmxgPbzjxxlRA=
        #echo $encryptdata = \Yii::$app->encrypter->encrypt($jsondata);
        #$this->_encrypted = utf8_encode(Yii::$app->security->encryptByKey( $jsondata, $inputKey ));
        return $base64;
    }

    /*
     * save notification when doctor is created by clinic and admin
     */

    public static function saveAddDoctorNotification($clinic_id, $doctor_id, $admin_id, $notification_subject) {

        $notification_id = \common\models\Notification::find()->where(['subject' => $notification_subject])->one();  # 2 for add doctor
        if (isset($notification_id['id'])) {
            $notification['notification_id'] = $notification_id['id'];
        } else {
            $notification['notification_id'] = 0;
        }
        if (is_array($clinic_id)) {
            foreach ($clinic_id as $val) {
                $clinicDetail = Clinic::find()->where(['id' => $val])->one();
                $notification['custom_fields'] = array("clinic_id" => $val, "doctor_id" => $doctor_id);
                $notification['to_user_id'] = $clinicDetail->user_id;
                \api\models\UserNotifications::addDashboardNotification($notification);
            }
        } else {
            $notification['custom_fields'] = array("clinic_id" => $clinic_id, "doctor_id" => $doctor_id);
            $notification['to_user_id'] = $admin_id;
            \api\models\UserNotifications::addDashboardNotification($notification);
        }
    }

    /*
     * Save csv and db validation errors into csv_file_error table 
     */

    //public static function addErrorMessage($csvId,$errors,$type){
    public static function addErrorMessage($cols, $errors, $csvErrorFileName) {

        if (!empty($errors)) {
            $cols[] = 'message';
            // folder path to save csv file
            $csvErrorFilePath = Utility::csvErrorFilePath();
            // $csvErrorFile = uniqid() . '-' . $csvName;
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
                $val['speciality_id'] = $val['speciality_name'];
                $val['degree'] = $val['degree_name'];
                $val['expiration_date'] = $val['expire_dates'];
                $val['medical_license_country'] = $val['medical_license_country_name'];
                $val['medical_license_state'] = $val['medical_license_state_name'];
                $val['title'] = $val['doc_title'];
                $val['update_questionnaire'] = $val['reason_for_visit_value'];
                $val['reason_for_visit'] = $val['questionnaire_value'];
                $val['payment_mode'] = $val['payment_mode_value'];

                $res = $val;
                unset($res['d_o_b']);
                unset($res['country_name']);
                unset($res['state_name']);
                unset($res['clinic_name']);
                unset($res['speciality_name']);
                unset($res['degree_name']);
                unset($res['expire_dates']);
                unset($res['medical_license_country_name']);
                unset($res['medical_license_state_name']);
                unset($res['doc_title']);
                unset($res['reason_for_visit_value']);
                unset($res['questionnaire_value']);
                unset($res['payment_mode_value']);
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

    public static function getStartEndTime() {
        $data = array();
        $data['start_time'] = Utility::startTime();
        $data['end_time'] = Utility::endtimeTime();
        return $data;
    }

    public static function setloginStatus($doctor_id, $status) {
        $detail = Doctor::find()->byId($doctor_id)->one();
        $detail->is_login = $status;
        $res = $detail->save(false);
        if (!$res) {
            return false;
        }
        return true;
    }

    public static function updateDrOnlineStatus($doctor_id, $status) {
        $detail = Doctor::find()->byId($doctor_id)->one();
        $detail->is_online = $status;
        $res = $detail->save(false);
        if (!$res) {
            return false;
        }
        return true;
    }

    public static function getDoctorClinicEPriscribe($doctor_id) {
        $doctor = Doctor::find()->byId($doctor_id)->one();
        $clinicIdList = [];
        $clinic = DoctorClinics::find()->findByDoctorId($doctor->id)->byStatus('active')->all();
        foreach ($clinic as $value) {
            $clinicIdList[] = $value->clinic->user_id;
        }
        $clinicEP = UserPrivileges::find()->where(['in', 'user_id', $clinicIdList])
                ->join('join', 'privileges', 'privileges.id = user_privileges.privilege_id')
                ->andWhere(['privileges.name' => 'E-Prescribe'])
                ->all();
        $clinicDetail = [];
        foreach ($clinicEP as $value) {
            $clinicDetail[] = Clinic::find()->byUserId($value->user_id)->one();
        }

        return $clinicDetail;
    }

    public static function getDoctorClinicCcHome($doctor_id) {
        $doctor = Doctor::find()->byId($doctor_id)->one();
        $clinicIdList = [];
        $clinic = DoctorClinics::find()->findByDoctorId($doctor->id)->byStatus('active')->all();
        foreach ($clinic as $value) {
            $clinicIdList[] = $value->clinic->user_id;
        }
        $clinicEP = UserPrivileges::find()->where(['in', 'user_id', $clinicIdList])
                ->join('join', 'privileges', 'privileges.id = user_privileges.privilege_id')
                ->andWhere(['privileges.name' => 'CC Home'])
                ->andWhere(['privileges.type' => 'doctor'])
                ->all();
        $clinicDetail = [];
        foreach ($clinicEP as $value) {
            $clinicDetail[] = Clinic::find()->byUserId($value->user_id)->one();
        }

        return $clinicDetail;
    }

    public static function importCsv($file) {
        $cols = ['username', 'first_name', 'last_name', 'email', 'date_of_birth', 'gender', 'country_code',
            'phone_number', 'alt_country_code', 'alternate_number', 'title', 'clinic',
            'medical_school', 'website', 'residency', 'fellowship', 'speciality', 'degree', 'npi_number',
            'street', 'country', 'state', 'city', 'zipcode',
            'mode_of_appointment', 'payment_mode', 'update_questionnaire', 'reason_for_visit', 'medical_license_country', 'medical_license_state', 'expiration_date'];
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
                //$aws = \common\models\Bucket::uploadImage('patient', $file->name);
                if (($getfile = fopen($uploadPath . $file->name, "r")) !== false) {

                    $i = 0;
                    $done = 0;
                    $col_count = 0;
                    $skipped = 0;
                    $validationErrors = array();
                    $errorMessage = '';
                    while (($data = fgetcsv($getfile)) !== false) {

                        $userDetail = array();

                        if ($i != 0) {
                            if (count($data) !== $col_count) {

                                $resErrors[] = array('required fields can not be empty.');
                                $skipped++;
                                //return Utility::apiResponseError('validation_column_error_csv');
                            } else {
                                //$validationErrors = array();
                                for ($j = 0; $j < count($data); $j++) {
                                    if ($cols[$j] === 'state') {
                                        $result[$i]['state_name'] = $data[$j]; // added
                                        if ($result[$i]['state_name'] != '') {

                                            $result[$i]['state_id'] = \common\models\State::find()->select('id')->where(['state_name' => trim($data[$j])])->scalar();
                                        } else {
                                            $result[$i]['state_id'] = '-';
                                        }
                                    } else if ($cols[$j] === 'country') {
                                        $result[$i]['country_name'] = $data[$j];  // added

                                        $result[$i]['country_id'] = \common\models\base\Country::find()->select('country_id')->where(['country_name' => trim($data[$j])])->scalar();
                                    } else if ($cols[$j] === 'clinic') {
                                        $result[$i]['clinic_name'] = $data[$j];  //added
                                        //$result[$i]['clinic_id'] = \common\models\Clinic::find()->select('id')->where(['clinic_name' => $data[$j]])->scalar();
                                        $result[$i]['clinic_id'] = self::getClinicIds(trim($data[$j]));
                                    } else if ($cols[$j] === 'update_questionnaire') {
                                        $result[$i]['questionnaire_value'] = $data[$j]; // added
                                        if (empty(trim($data[$j]))) {
                                            $result[$i]['update_questionnaire'] = 1;
                                        } else {
                                            $result[$i]['update_questionnaire'] = (trim($data[$j]) == 'yes') ? 1 : 0;
                                        }
                                    } else if ($cols[$j] === 'reason_for_visit') {
                                        $result[$i]['reason_for_visit_value'] = $data[$j]; // added
                                        if (empty(trim($data[$j]))) {
                                            $result[$i]['reason_for_visit'] = 1;
                                        } else {
                                            $result[$i]['reason_for_visit'] = (trim($data[$j]) == 'yes') ? 1 : 0;
                                        }
                                    } else if ($cols[$j] === 'payment_mode') {
                                        $result[$i]['payment_mode_value'] = $data[$j]; // added
                                        if (empty(trim($data[$j]))) {
                                            $result[$i]['payment_mode'] = 'paid';
                                        } else {
                                            $paymentModeLowercase = strtolower(trim($data[$j])); // string to lower case
                                            $result[$i]['payment_mode'] = ($paymentModeLowercase == 'paid') ? 'paid' : 'free';
                                        }
                                    } else if ($cols[$j] === 'speciality') {
                                        $result[$i]['speciality_name'] = $data[$j]; // added

                                        $result[$i]['speciality_id'] = self::getSpecialityIds($data[$j]);
                                    } else if ($cols[$j] === 'degree') {
                                        $result[$i]['degree_name'] = $data[$j]; //added

                                        $result[$i]['degree'] = self::getDegrees($data[$j]);
                                    } else if ($cols[$j] === 'date_of_birth') {
                                        $result[$i]['d_o_b'] = $data[$j]; //addedd
                                        if (empty(trim($data[$j]))) {
                                            $result[$i]['date_of_birth'] = '';
                                        } else {
                                            $time = strtotime($data[$j]);
                                            $newformat = date('Y-m-d', $time);
                                            $result[$i]['date_of_birth'] = trim($newformat);
                                        }
                                    } else if ($cols[$j] === 'medical_license_country') {
                                        $result[$i]['medical_license_country_name'] = $data[$j]; //added 

                                        $result[$i]['medical_license_country'] = \common\models\base\Country::find()->select('country_id')->where(['country_name' => trim($data[$j])])->scalar();
                                    } else if ($cols[$j] === 'medical_license_state') {
                                        $result[$i]['medical_license_state_name'] = $data[$j]; //added 
                                        if ($result[$i]['medical_license_state_name'] != '') {

                                            $result[$i]['medical_license_state'] = \common\models\State::find()->select('id')->where(['state_name' => trim($data[$j])])->scalar();
                                        } else {
                                            $result[$i]['medical_license_state'] = '-';
                                        }
                                    } else if ($cols[$j] === 'expiration_date') {
                                        $result[$i]['expire_dates'] = $data[$j]; // added

                                        $time = strtotime($data[$j]);
                                        $newformat = date('Y-m-d', $time);
                                        $result[$i]['expiration_date'] = trim($newformat);
                                    } else if ($cols[$j] === 'title') {
                                        $result[$i]['doc_title'] = $data[$j]; //added 

                                        $title = trim($data[$j]);
                                        $result[$i]['title'] = ucfirst($title); // first case upper
                                    } else if ($cols[$j] === 'mode_of_appointment') { // added
                                        $removeSpace = trim($data[$j]);
                                        $result[$i]['mode_of_appointment'] = preg_replace('/\s+/', '', $removeSpace); // remove space 
                                    } else {
                                        $result[$i][$cols[$j]] = trim($data[$j]);
                                    }
                                }


                                $userDetail = $result[$i];

                                if (isset($result[$i]['clinic_id']) && empty($result[$i]['clinic_id'])) {
                                    $errorMessage .= 'Wrong clinic name, ';
//                                    unset($result[$i]);
//                                    $skipped++;
                                } else {

                                    //$res = self::checkValidClinicIds($result[$i]['clinic_id'], $result[$i]['states']);
                                    // if (empty($res)) {
                                    // $errorMessage .= 'The clinic being assigned to the doctor is not in medical license state, ';
//                                        unset($result[$i]);
//                                        $skipped++;
                                    //  } else {
                                    //$clinicIds = explode(',', $res);
                                    $clinicIds = explode(',', $result[$i]['clinic_id']);
                                    if (count($clinicIds) > 4) {
                                        $errorMessage .= 'Can not assign more than 4 clinics, ';
//                                            unset($result[$i]);
//                                            $skipped++;
                                    }
                                    // }
                                }

                                if (isset($result[$i]['date_of_birth']) && empty($result[$i]['date_of_birth'])) {
                                    $errorMessage .= 'Date of birth can not be empty, ';
//                                    unset($result[$i]);
//                                    $skipped++;
                                }

                                if (!empty($result[$i]['date_of_birth']) && $result[$i]['date_of_birth'] == '1970-01-01') {
                                    $errorMessage .= 'Date format of DOB should be dd-mm-yyyy, ';
//                                    unset($result[$i]);
//                                    $skipped++;
                                }

                                if (!empty($result[$i]['date_of_birth'])) {
                                    if ($result[$i]['date_of_birth'] >= date('Y-m-d')) {
                                        $errorMessage .= 'Date of birth can not be greater then today\'s date, ';
//                                        unset($result[$i]);
//                                        $skipped++;
                                    }
                                }

                                if (!empty($result[$i]['username']) && preg_match('/\s/', $result[$i]['username'])) {
                                    $errorMessage .= 'Space is not allowed in username, ';
//                                    unset($result[$i]);
//                                    $skipped++;
                                }

                                if (isset($result[$i]['degree']) && empty($result[$i]['degree'])) {
                                    $errorMessage .= 'Degree can not be empty or wrong degree name, ';
//                                    unset($result[$i]);
//                                    $skipped++;
                                }

                                if (isset($result[$i]['speciality_id']) && empty($result[$i]['speciality_id'])) {
                                    $errorMessage .= 'Speciality can not be empty or speciality name is wrong, ';
//                                    unset($result[$i]);
//                                    $skipped++;
                                }

                                if (isset($result[$i]['expiration_date']) && empty($result[$i]['expiration_date'])) {
                                    $errorMessage .= 'License expiry date can not be empty, ';
//                                    unset($result[$i]);
//                                    $skipped++;
                                }

                                if (isset($result[$i]['state_id']) && empty($result[$i]['state_id'])) { // added
                                    $errorMessage .= 'State name is wrong or state doesn\'t exist, ';
//                                    unset($result[$i]);
//                                    $skipped++;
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

                                if (isset($result[$i]['medical_license_country']) && empty($result[$i]['medical_license_country'])) {
                                    $errorMessage .= 'Medical license country can not be empty or country name is wrong, ';
//                                    unset($result[$i]);
//                                    $skipped++;
                                }

                                if (isset($result[$i]['medical_license_state']) && empty($result[$i]['medical_license_state'])) {
                                    $errorMessage .= 'Medical license state name is wrong or state doesn\'t exist, ';
//                                    unset($result[$i]);
//                                    $skipped++;
                                }

                                if (isset($result[$i]['medical_license_state']) && !empty($result[$i]['medical_license_state']) && is_numeric($result[$i]['medical_license_state'])) {
                                    $stateCheck = \common\models\State::find()
                                            ->select('country_id')
                                            ->where(['id' => $result[$i]['medical_license_state']])
                                            ->scalar();
                                    if ($stateCheck != $result[$i]['medical_license_country']) {
                                        $errorMessage .= 'Medical license state name is wrong or state doesn\'t exist in given country, ';
                                    }
                                } else {

                                    // assign medical_license_state blank because state id must be integer and state id is not available for given country
                                    $result[$i]['medical_license_state'] = '';
                                }


                                if (isset($result[$i]['speciality_id']) && !empty($result[$i]['speciality_id'])) {
                                    $specialityIds = explode(',', $result[$i]['speciality_id']);
                                    if (count($specialityIds) > 3) {
                                        $errorMessage .= 'Speciality can not be more than 3, ';
//                                        unset($result[$i]);
//                                        $skipped++;
                                    }
                                }
                                if (isset($result[$i]['expiration_date']) && empty($result[$i]['expiration_date'])) {   // added
                                    $errorMessage .= 'Expiration date can not be empty, ';
//                                    unset($result[$i]);
//                                    $skipped++;
                                }
                                if (!empty($result[$i]['expiration_date']) && $result[$i]['expiration_date'] == '1970-01-01') { // added
                                    $errorMessage .= 'Date format of expiration date should be yyyy-mm-dd, ';
//                                    unset($result[$i]);
//                                    $skipped++;
                                }
                                if (isset($result[$i]['expiration_date']) && !empty($result[$i]['expiration_date']) && $result[$i]['expiration_date'] != '1970-01-01') {
                                    $current_date = date('Y-m-d');
                                    if ($current_date > $result[$i]['expiration_date']) {
                                        $errorMessage .= 'License expiration date should be greater than today\'s date, ';
//                                        unset($result[$i]);
//                                        $skipped++;
                                    }
                                }

                                if (!empty($result[$i]['alternate_number'])) {
                                    if (empty($result[$i]['alt_country_code'])) {
                                        $errorMessage .= 'Alternate country code can not be empty if Alternate number is available, ';
                                    }
                                }

                                if (isset($result[$i]['title']) && !empty($result[$i]['title'])) {
                                    $tmp_title = strtolower($result[$i]['title']);
                                    if ($tmp_title == 'dr' or $tmp_title == 'mr' or $tmp_title == 'ms' or $tmp_title == 'mrs') {
                                        
                                    } else {
                                        $errorMessage .= 'Incorrect Title used, ';
                                    }
                                }

                                if (isset($result[$i])) {
                                    if (empty($result[$i]['username']) || empty($result[$i]['first_name']) || empty($result[$i]['last_name']) || empty($result[$i]['email']) || empty($result[$i]['gender']) || empty($result[$i]['country_code']) || empty($result[$i]['phone_number']) || empty($result[$i]['npi_number']) || empty($result[$i]['country_id']) || empty($result[$i]['city']) || empty($result[$i]['zipcode']) || empty($result[$i]['mode_of_appointment']) || empty($result[$i]['title'])) {
                                        $errorMessage .= 'Mandatory fields can not be blank or check sepllings, ';
//                                        unset($result[$i]);
//                                        $skipped++;
                                    }
                                }
                            }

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
                                    if ($data[$m] !== $cols[$m]) {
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
                    if (!empty($result)) {

                        $resErrors = array();
                        foreach ($result as $data) {
                            $doc = new Doctors();
                            $res = $doc->crateDoctor($data);
                            if ($res && is_object($res) && isset($res->id)) {
                                //if (isset($res[0]['message']) && $res[0]['message'] == 'Doctor successfully created.') {
                                $done++;
                                //}
//                                else{
//                                    $resErrors[] = !empty($res['message']) ? $res['message'] : 'unknown error.';
//                                    $skipped++;
//                                }
                            } else {
                                $dbErrors = array();
                                if (is_object($res)) {
                                    if (!empty($res->errors)) {
                                        foreach ($res->errors as $key => $value) {
                                            if (!in_array($value, $resErrors)) {
                                                //$resErrors[] = $value;
                                                $resErrors[] = $value[0];
                                                //$dbErrors[] = [$csvId,$data['username'],$value[0]]; //added
                                                $errorMessage .= $value[0] . ', ';
                                            }
                                        }

                                        if ($errorMessage != '') {
                                            $data[] = $errorMessage;
                                            $validationErrors[] = $data;
                                        }
                                        $errorMessage = '';
                                    } else if (!empty($res->message)) {
                                        if (!in_array($res->message, $resErrors)) {
                                            $resErrors[] = $res->message;
                                            $dbErrors[] = [$csvId, $data['username'], $res->message]; //added
                                            $errorMessage .= $value[0] . ', ';
                                        }

                                        if ($errorMessage != '') {
                                            $data[] = $errorMessage;
                                            $validationErrors[] = $data;
                                        }
                                        $errorMessage = '';
                                    }
                                }
                                $skipped++;
                            }
                        }
                    }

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

    /**
     * s
     * @param $data
     * @return object
     * @descA function use to get list of doctors to display list in chat module  
     * @call DoctorController/actionGetDoctorPatientClinic ,
     */
    public static function getDoctorListPatientClinic($params) {
        if (isset($params['room_id'])) {
            $roomDetails = ChatRoom::find()->byId($params['room_id'])->one();
            if (isset($roomDetails['id'])) {
                try {
                    $user_id = yii::$app->user->id;
                    $roomMembers = $roomDetails->chatRoomMembers;
                    $memberIds = [];
                    foreach ($roomMembers as $key => $member) {
                        $memberIds[] = $member->member_user_id;
                    }
                    $query = Doctor::find()
                            ->byType('doctor')
                            ->byStatusNotDeleted('deleted')
                            ->join('JOIN', 'user', 'doctor.user_id = user.id');

                    $patientdata = Patient::find()->byId($roomDetails->patient_id)->one();
                    $clinic_id = $patientdata['clinic_id'];
                    if ($clinic_id) {
                        # fetch all doctor's id  except me->id
                        $doctors = DoctorClinics::find()->select('doctor_id')->byClinicId($clinic_id)->all();
                        $doctorIds = array();
                        foreach ($doctors as $doctor) {
                            $doctorIds[] = $doctor->doctor_id;
                        }
                        $query->byAllId($doctorIssssssssds);
                        $query->byAllUserIdNotIN($memberIds);
                        return $query->all();
                    } else {
                        # if clinicid not available 
                        return Utility::apiError('201', 'invalid_params');
                    }
                } catch (\Exception $e) {
                    // return Utility::apiError('201', 'invalid_params');
                    return $e->__toString();
                }
            } else {
                # if room not exists
                return Utility::apiError('201', 'invalid_params');
            }
        } else {
            # if room_id is not set in params s
            return Utility::apiError('201', 'invalid_params');
        }
    }

    public function saveDoctorData($post) {

        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();
        try {
            $model = new User();
            $model->scenario = 'createDoctor';

            if ($model->load($post, '')) {

                $model->date_of_birth = date('Y-m-d', strtotime($post['date_of_birth']));
                $password = Yii::$app->security->generateRandomString(8);
                $model->setPassword($password);
                $model->generateAccessToken();
                $model->user_role = User::DOCTOR;
                $model->created_by = 1;
                // set email and sms alert settings and phone number priority for receiving messages
                $model->recieve_alert_on = json_encode(array('email' => true, 'sms' => false));
                $model->send_message_on = 'phone_number';

                if ($model->validate() && $model->save()) {

                    $user_address = new UserAddress();
                    $user_address->user_id = $model->id;
                    $user_address->load($post, '');
                    $user_address->setLatLongbyAddress($post);
                    if ($user_address->validate() && $user_address->save()) {

//                        $userdevice = new UserDevices();
//                        $device = $userdevice->addUserDevice($model->id, $post);
//                        $doctor = $this->saveDoctorDetail($model->id, $post);
//                        
//                        if (is_object($doctor)) {
//                            //$transaction->rollback();
//                            return $doctor;
//                        }
                        // if (yii::$app->user->identity->user_role == 'clinic' || yii::$app->user->identity->user_role == 'scheduler' || yii::$app->user->identity->user_role == 'clinic_admin') {


                        if (isset($post['clinic_id']) && !empty($post['clinic_id'])) { 
                            $clinicAssgin = explode(',', $post['clinic_id']);
                            /* if (count($clinicAssgin) > 4) {
                              $transaction->rollback();
                              return Utility::apiError('201', 'clinic_allowed');
                              } */
                        } else {
                            return Utility::apiError('201', 'clinic_required');
                        }


                        $assign = $this->assignDrClinic($doctor, $post);
                        if (is_object($assign)) {
                            //$transaction->rollback();
                            //return $assign;
                        }


                        if (isset($post['license_detail'])) {
                            if (count($post['license_detail']) > 50) {
                                //$transaction->rollback();
                                //return Utility::apiError('201', 'license_allowed');
                            }
                        }

                        $assign = $this->setDoctorLicense($doctor, $post);
                        if (is_object($assign)) {
                            //$transaction->rollback();
                            //return $assign;
                        }

                        if (isset($post['speciality_id'])) {
                            $addspecility = explode(',', $post['speciality_id']);
                            if (count($addspecility) > 3) {
                                //$transaction->rollback();
                                //return Utility::apiError('201', 'speciality_allowed');
                            }
                        }




//                        $assign = $this->setDoctorSpeciality($doctor, $post);
//                        if (is_object($assign)) {
//                            $transaction->rollback();
//                            return $assign;
//                        }
                        // if clinic or admin add doctor then save notification details 
//                        if (yii::$app->user->identity->user_role == 'clinic') {
//                            $clinic = Clinic::find()->byUserId(yii::$app->user->id)->one();
//                            $admin = User::find()->where(['user_role' => 'admin'])->one();
//                            self::saveAddDoctorNotification($clinic->id, $doctor, $admin->id, 'add_doctor');
//                        } else {
//                            if (yii::$app->user->identity->user_role == 'scheduler' || yii::$app->user->identity->user_role == 'clinic_admin') {
//                                $login_id = \yii::$app->user->id;
//                                $clinic_admin_detail = \common\models\ClinicAdmin::find()->byUserId($login_id)->one();
//                                $admin = User::find()->where(['user_role' => 'admin'])->one();
//                                self::saveAddDoctorNotification($clinic_admin_detail->clinic_id, $doctor, $admin->id, 'add_doctor');
//                            } else {
//                                $admin = User::find()->where(['id' => yii::$app->user->id])->one();
//                                // if (isset($post['clinic_id']) && !empty($post['clinic_id'])) {
//                                $clinicIds = explode(',', $post['clinic_id']);
//                                self::saveAddDoctorNotification($clinicIds, $doctor, $admin->id, 'add_doctor');
//                                // }
//                            }
//                        }
                        //$this->sendEmailToDoctor($model, $post, $password); // Function for send email to doctor
                        $transaction->commit();
                        $response = self::getDoctorById($doctor);
                        if ($response) {
                            return $response;
                        } else
                            return Utility::apiError('201', 'doctor_not_save');
                    } else {
                        $transaction->rollback();
                        return $user_address;
                    }
                } else {

                    $transaction->rollback();
                    return $model;
                }
            } else {
                $transaction->rollback();
                return Utility::apiError('201', 'doctor_not_save');
            }
        } catch (Exception $ex) {

            $transaction->rollback();
            return $ex;
        }
    }

    public static function serverFile($params) {
        print_r($_FILES);
        die;
    }

    public static function DoctorsForCart($params) {
        if (!empty($params)) {
            $where = '';
            if (isset($params['search']) && !empty($params['search'])) {
                $search = $params['search'];
                $where = ' AND (u.first_name LIKE "%' . $search . '" OR u.last_name LIKE "%' . $search . '" OR CONCAT(u.first_name," ",u.last_name) LIKE "%' . $search . '")';
            }
            $clinicIds = $params['clinic_id'];
            $subQuery = '';
            if (isset($params['cart_id']) && !empty($params['cart_id'])) {
                $cartId = $params['cart_id'];
                $subQuery = ", (select doctor_id from cart_doctors where clinic_id=$clinicIds AND doctor_id=d.id AND cart_id=$cartId) as is_added";
            }

            $sql = "SELECT DISTINCT dc.doctor_id ,d.id,dc.clinic_id,CONCAT(u.first_name,' ',u.last_name) as name,u.username $subQuery
                    FROM doctor_clinics AS dc
                    JOIN doctor AS d ON dc.doctor_id = d.id
                    JOIN `user` AS u ON d.user_id = u.id
                    JOIN `doctor_license` AS dl ON d.id = dl.doctor_id
                    WHERE dc.clinic_id IN ($clinicIds) $where AND dl.expiration_date >='" . date('Y-m-d') . "'
                ";

            $totalCount = Yii::$app->db
                    ->createCommand("SELECT COUNT(DISTINCT dc.doctor_id)
                    FROM doctor_clinics AS dc
                    JOIN doctor AS d ON dc.doctor_id = d.id
                    JOIN `user` AS u ON d.user_id = u.id
                    JOIN `doctor_license` AS dl ON d.id = dl.doctor_id
                    WHERE dc.clinic_id IN ($clinicIds) $where AND dl.expiration_date >='" . date('Y-m-d') . "'")
                    ->queryScalar();
            $dataProvider = new SqlDataProvider([
                'sql' => $sql,
                'totalCount' => (int) $totalCount,
                'sort' => false,
                'pagination' => [
                    'pageSize' => 10,
                ],
            ]);

            return $dataProvider;
        }

        return false;
    }

}
