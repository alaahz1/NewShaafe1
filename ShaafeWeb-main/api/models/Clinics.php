<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
use yii\web\UnauthorizedHttpException;
use api\models\LoginForm;
use api\components\Utility;
use common\models\User;
use common\models\Clinic;
use common\models\Doctor;
use common\models\Patient;
use common\models\Privileges;
use common\models\base\County;
use common\models\UserAddress;
use common\models\EmailTemplate;
use common\models\DoctorClinics;
use common\models\UserPaymentSetting;

// use common\models\Clinic;

/**
 * @desc this class is used to perform action on clinic 
 */
class Clinics extends Clinic {

    public $image;

    /**
     * @param $post
     * @return mixed
     * @desc function use to create new clinic   
     */
    public function createClinic($post) {

        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();
        try {
            $model = new User();
            $model->scenario = 'createClinic';
            if (isset($post['emr_list_id']) && $post['emr_list_id'] == '') {
                $post['emr_list_id'] = 1;
            }
            
            if ($model->load($post, '')) {
                
                $password = Yii::$app->security->generateRandomString(8);
                $model->setPassword($password);
                $model->generateAccessToken();
                $model->user_role = User::CLINIC;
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

                        $clinic = $this->saveClinicDetail($model->id, $post);
                        if (is_object($clinic)) {
                            $transaction->rollback();
                            return $clinic;
                        }
                        $clinicDetails = Clinics::getClinicById($clinic);
                        $privileges = Privileges::savePrivileges($model->id, $post);
                        // $clinicLogo = Utility::checkLogoImageExist($clinicDetails->logo, 'logo/thumb');
                        $clinicLogo = Utility::checkTemplateLogoExist($clinicDetails->logo, 'logo');
                        $template = EmailTemplate::find()->byTitle('clinicCreate')->one();
                        
                        $data = ['{%username%}' => $model->username, '{%password%}' => $password, '{%clinic_name%}' => $clinicDetails->clinic_name, '{%logo%}' => $clinicLogo];
                        $content = Utility::changeValues($data, $template->content);
                        $admin_email = Utility::getConfig('admin_email');
                        Utility::sendEmail($model->email, $admin_email, '', "SignUp Email", $content);
                        $transaction->commit();
                        return $clinicDetails;
                        if (Utility::sendEmail($model->email, $admin_email, '', "SignUp Email", $content)) {
                            $transaction->commit();
                            return $clinicDetails;
//                            return Utility::apiSuccess('create_clinic');
                        } else
                            return Utility::apiError('201', 'clinic_not_save');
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
                return Utility::apiError('201', 'clinic_not_save');
            }
        } catch (Exception $ex) {
            $transaction->rollback();
            return $ex;
        }
    }

    /**
     * @param $user_id, $post
     * @return mixed
     * @desc function use to save clinic details    
     */
    public function saveClinicDetail($user_id, $post) {
        $model = new Clinic();
        $model->user_id = $user_id;
        $model->clinic_key = Yii::$app->security->generateRandomString(10);
        $model->scenario = 'createClinic';
        $model->load($post, '');

        if ($model->validate() && $model->save()) {
            return $model->id;
        } else {
            return $model;
        }
    }

    /**
     * @param $clinicKey
     * @return mixed
     * @desc function use to get user by clinic key    
     */
    public static function getUserFromClinicKey($clinicKey) {

        $clinic = Clinic::find()->byClinicKey($clinicKey)->one();

        if (!empty($clinic)) {
            $user = User::findOne(['id' => $clinic->user_id]);
            return $user;
        } else
            return $clinic;
    }

    /**
     * @param $clinic_id, $post
     * @return mixed
     * @desc function use to update clinic details 
     */
    public function UpdateClinicDetails($clinic_id, $post) {
        $model = Clinic::findUserByClinicId(['id' => $clinic_id]);
        
        $model->scenario = 'updateClinic';
        if (!empty($post) && !empty($model)) {
            #check added doctor count
            if (yii::$app->user->identity->user_role == 'admin') {
                $status = self::checkNoOfDoctorStatus($clinic_id, $post);
                if (!$status) {
                    return Utility::apiResponseError('invalid_no_of_doctor');
                }
                $numberOfCart = self::checkNoOfCartStatus($clinic_id, $post);
                if (!$numberOfCart) {
                    return Utility::apiResponseError('invalid_no_of_cart');
                }
            }
            $model->updated_by = yii::$app->user->id;
            $model->load($post, '');
            //$model->attributes = $post;
            if (!$model->validate()) {
                
                return $model;
            }

            if ($model->save()) {
                $updateAddress = UserAddress::updateAddress($model->id, $post);

                $clinic = $this->updateClinics($model->id, $post);
                if (is_object($clinic)) {
                    return $clinic;
                }

                $privileges = Privileges::updatePrivileges($model->id, $post);

                /* if (isset($post['stripe_private_key']) && isset($post['stripe_public_key'])) {
                  $settings = UserPaymentSetting::saveSettings($model->id, $post);
                  } */

                if (isset($post['payment_gatway'])) {
                    $settings = UserPaymentSetting::saveMultipleSettings($model->id, $post);
                }

                return Clinics::getClinicById($clinic);
            } else {
                return Utility::apiResponseError('clinic_not_save');
            }
        } else {
            return Utility::apiResponseError('clinic_not_found');
        }
    }

    /**
     * @param $user_id, $post
     * @return mixed/boolean
     * @desc function use to update clinic  
     */
    public function updateClinics($user_id, $post) {

        $model = Clinic::find()->byUserId($user_id)->one();
        if ($model) {
            $model->user_id = $user_id;
            $model->scenario = 'updateClinic';
            if (empty($post['logo'])) {
                $post['logo'] = $model->logo;
            }
            $model->load($post, '');

            if ($model->validate() && $model->save()) {
                return $model->id;
            } else {
                return $model;
            }
        } else {
            return false;
        }
    }

    /**
     * @param $data
     * @return object
     * @desc function use to search and get clinic list 
     * @call ClinicController/actionIndex ,
     * @update Dec 18, 2017 - Amir Ansari <amira@neuronsolutions.com>
     */
    public static function getClinicList($data) {
        $pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
        $query = Clinic::find()
                ->byType(Clinic::CLINIC)
                ->byStatusNotDeleted('deleted')
                ->join('JOIN', 'user', 'clinic.user_id = user.id')
                // ->orderBy('user.username ASC');
                ->orderBy('clinic_name ASC');

        if (isset($data['alphabet']) && $data['alphabet'] != "") {
            # Search by alphabet         
            $query->bySearchAlphabet($data['alphabet']);
        }

        if (isset($data['clinic_id']) && $data['clinic_id'] != "") {
            $query->byId($data['clinic_id']);
        }

        if (isset($data['search']) && $data['search'] != "") {
            # search by username
            $query->bySearch($data['search']);
            # search by clinic name 
            $query->bySearchName($data['search']);
            # search by email 
            $query->orFilterWhere(['like', 'user.email', $data['search']]);
            # search by phone number
            $query->orFilterWhere(['like', 'user.phone_number', $data['search']]);
        }
        if (isset($data['only_card_clinics']) && !empty($data['only_card_clinics'])) {
            $query->andWhere('add_cart=:add_cart', ['add_cart' => 1])->andWhere(['booking_type' => ['both', 'cart']]);
        }


        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $pageSize,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                    'created_at' => SORT_DESC,
                ]
            ],
        ]);
        return $dataProvider;
    }

    /**
     * @param $user_id
     * @return mixed 
     * @descS function use to get scheduler clinics  
     */
    public static function getSchedulerClinics($user_id,$post=[]) {
        $orderBy = '';
        if(isset($post['is_favorite']) && !empty($post['is_favorite'])){            
           $orderBy .= 'is_favorite DESC,'; 
        }
        $orderBy .= 'clinic_name ASC';
        $query = Clinic::find()
                ->byType(Clinic::CLINIC)
                ->byStatusNotDeleted('deleted')
                ->join('JOIN', 'user', 'clinic.user_id = user.id')
                ->join('join', 'clinic_admin', 'clinic_admin.clinic_id = clinic.id')
                ->andWhere(['clinic_admin.user_id' => $user_id])
                ->andWhere(['user.status' => 'active'])
                ->orderBy($orderBy);
        return $query->all();
    }

    /**
     * @param $data
     * @return mixed 
     * @descS function use to get clinic  
     */
    public function getClinic($data) {
        $query = Clinic::find()
                ->join('JOIN', 'user', 'clinic.user_id = user.id')
                ->join('JOIN', 'user_address', 'user_address.user_id = user.id')
                ->orderBy('clinic_name');
//        ->joinWith(['user', 'user.userAddresses'])
        if (!empty($data['country_id']) && !empty($data['state_id'])) {
            $countryId = $data['country_id'];
            $stateId = $data['state_id'];
            $query->byCountryState($countryId, $stateId);
        }
        return $query->byStatus('active')->all();
    }

    /**
     * @param $id
     * @return mixed 
     * @desc function use to delete clinic  
     */
    public static function deleteClinic($id) {
        //return User::removeDoctorsByClinicId($id);
        $clinic = Clinic::find()->byId($id)->one();
        if (empty($clinic)) {
            return Utility::apiResponseError('invalid_user_access');
        }
        
        $clinicUserDetail = User::find()->byId($clinic->user_id)->one();
        if (!empty($clinicUserDetail)) {
            User::removePatientsByClinicId($clinic->id);
            User::removeDoctorsByClinicId($clinic->id);
            return $clinicUserDetail->deleteUser($clinicUserDetail);
        } else {
            return Utility::apiResponseError('invalid_user_access');
        }
    }

    /**
     * @param $id
     * @return mixed 
     * @desc function use to clinic   
     */
    public static function getClinicById($id) {

        $query = Clinic::find()
//                ->with('user')
                ->byId($id)
                ->one();

        return $query;
    }

    /**
     * @param $clinic_id, $post
     * @return mixed 
     * @desc function use to check no of doctor   
     */
    public static function checkNoOfDoctorStatus($clinic_id, $post) {

        $totaldoctor = DoctorClinics::find()
                        ->join('join', 'doctor', 'doctor.id = doctor_clinics.doctor_id')
                        ->join('join', 'user', 'user.id = doctor.user_id')
                        ->byClinicId($clinic_id)->all();
        $totalcount = count($totaldoctor);
        if ($post['number_of_doctors'] >= $totalcount) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * @param $clinic_id, $post
     * @return mixed 
     * @desc function use to check no of doctor   
     */
    public static function checkNoOfCartStatus($clinic_id, $post) {
        $totalCart = \common\models\CartClinic::find()
                        ->join('join', 'cart', 'cart.id = cart_clinic.cart_id')
                        ->byClinicId($clinic_id)->all();
        $totalCart = count($totalCart);

        if ((int) $post['number_of_cart'] >= $totalCart) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * @param $queryParams
     * @return mixed 
     * @desc function use to update clinic review status   
     */
    public static function reviewStatus($queryParams) {
        $clinic = Clinic::findClinicByAttr(['id' => $queryParams['clinic_id']]);
        if (!empty($clinic)) {
            $status = (int) $queryParams['is_reviewed'];
            $clinic->is_reviewed = $status;
            if ($clinic->save(false)) {
                return Utility::apiSuccess((($status) ? 'review_rating_status_disabled' : 'review_rating_status_enabled'));
            } else {
                return Utility::apiResponseError('please_try_again');
            }
        } else {
            return Utility::apiResponseError('invalid_user_access');
        }
    }

    public static function getEmrLink($clinic_id) {
        $clinic = Clinic::find()->byId($clinic_id)->one();
        if (isset($clinic['emr_link']) && $clinic['emr_link'] != '') {
            return $clinic['emr_link'];
        } else {
            return Utility::apiResponseError('please_try_again');
        }
    }

    public static function getEprescribeLink($clinic_id) {
        $clinic = Clinic::find()->byId($clinic_id)->one();
        if (isset($clinic['e_prescribe']) && $clinic['e_prescribe'] != '') {
            return $clinic['e_prescribe'];
        } else {
            return Utility::apiResponseError('please_try_again');
        }
    }

    public static function getClinicTools($clinic_id) {
        $clinic = Clinic::find()->byId($clinic_id)->one();
        $data = array();
        if (count($clinic->clinicTool) > 0) {
            foreach ($clinic->clinicTool as $tool) {
                if (!preg_match("~^(?:f|ht)tps?://~i", $tool['link'])) {
                    $tool['link'] = "//" . $tool['link'];
                }
                $data[] = $tool;
            }
        }
        return $data;
    }

    public static function getEPriscribeLink($clinic_id) {
        $clinic = Clinic::find()->byId($clinic_id)->one();
        if (isset($clinic['e_prescribe']) && $clinic['e_prescribe'] != '') {
            return $clinic['e_prescribe'];
        } else {
            return Utility::apiResponseError('please_try_again');
        }
    }

    public static function isReviewed($id) {
        $userId = yii::$app->user->id;
        $data = array("is_reviewd" => false, "fees" => 0);
        $clinic = Clinic::find()->where(['id' => $id])->one();
        if (!empty($clinic)) {
            if ($clinic->is_reviewed) {
                $data['is_reviewd'] = false;
            } else {
                $data['is_reviewd'] = true;
            }
            if (isset($clinic->user->fees)) {
                $data['fees'] = $clinic->user->fees;
            }
            if (\yii::$app->user->identity->user_role === 'patient') {
                $patient = Patient::find()->byUserId($userId)->byClinicId($id)->one();
                if (!empty($patient)) {
                    $params['patient_id'] = $patient->id;
                    $groupDetail = Groups::patientGroupDetail($params);
                    if (!empty($groupDetail)) {
                        $data['copay'] = (int)$groupDetail['copay'];
                        $data['is_group'] = true;
                    } else {
                        $data['is_group'] = false;
                    }
                }
            }
        }
        return $data;
    }

    /**
     * @param $param
     * @return mixed 
     * @desc function use to get doctor list    
     */
    public static function getDoctorList($param) {

        $query = Doctor::find()
                ->byType('doctor')
                ->byStatusNotDeleted('deleted')
                ->byScheduleClinic($param['clinic_id'])
                ->join('JOIN', 'user', 'doctor.user_id = user.id')
                ->joinWith(['doctorSchedules']);

        $query->orderBy('user.last_name ASC');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => false,
                // 'sort' => [
                //     'defaultOrder' => [
                //         'id' => SORT_DESC,
                //     ]
                // ],
        ]);


        if (isset($data['date']) && $data['date'] != '') {
            $day = date('w', strtotime($data['date']));
            $arr = array();
            foreach ($dataProvider->getModels() as $val) {

                $val['schedule'] = self::getSchedulebyday($val->doctorSchedules, $day, $timezone, $data['date'], $data['clinic_id']);
                if (count($val['schedule']) > 0) {
                    $arr[] = $val;
                }
            }
            $dataProvider->setModels($arr);
        }
        return $dataProvider;
    }

    /**
     * @param $param
     * @return mixed 
     * @desc    
     */
    public static function getSchedulerClinicsDoctor($param) {
        $data = array();
        if (isset($param['clinic_id']) && $param['clinic_id'] != '') {
            $doctorClinic = DoctorClinics::find()->byClinicId($param['clinic_id'])->all();
            foreach ($doctorClinic as $doctor) {
                $data[] = $doctor->doctor;
            }
        }

        // $query = Clinic::find()
        //     ->byType(Clinic::CLINIC)
        //     ->byStatusNotDeleted('deleted')
        //     ->joinWith(['user'])
        //     ->join('join','clinic_admin','clinic_admin.clinic_id = clinic.id')
        //     ->andWhere(['clinic_admin.user_id'=>$user_id])
        //     ->orderBy('clinic_name ASC');
        return $data;
    }

    /**
     * @param $data
     * @return object
     * @desc 
     */
    public static function getClinicListQuery($data) {
        return \common\models\eloquent\Clinic::queryAllClinicListByClinicAdmin($data, true);
    }

    /**
     * - list of clinic for assing to  
     */
    public static function clinicListAssignTo($data) {
        $user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'admin') {
            return \common\models\eloquent\Clinic::queryAllGetClinicsAssingTo($data);
        } else if (\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler') {
            $data['sch_user_id'] = $user_id;
            return \common\models\eloquent\Clinic::queryAllGetClinicsAssingToCA($data);
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

}
