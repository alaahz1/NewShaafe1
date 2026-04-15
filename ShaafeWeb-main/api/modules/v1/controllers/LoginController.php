<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use common\models\base\County;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use common\models\LoginForm;
use common\models\UserDevices;
use common\models\User;
use common\models\UserLog;
use common\models\Clinic;
use common\models\LoginFormApi;
use common\models\ClinicSsoToken;
use common\models\SmsTemplate;
use common\models\TinyUrl;
use api\components\Utility;
use api\models\Doctors;
use common\models\DoctorClinics;

/**
 * @author Sudhir Pandey <sudhirp@neuronsolutions.com>
 * @desc Login controller 
 */
class LoginController extends \api\components\Controller {

    /**
     * @var 
     */
    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => ['create', 'country', 'forgot', 'reset-password','plessen','peak','telemed','patient-login','vetnow','medicus','ezaccess','rightway','texasvein','clinic-sso','oncallmed','medico','careclick','careclick-clinic','ida', 'check-security-question', 'armageddon','doctortouch']
                    ],
                    'corsFilter'  => [
                                'class' => \yii\filters\Cors::className(),
                                'only' => ['create','reset-password','forgot','logout'],
                                'cors'  => [
                                    // restrict access to domains:
                                    'Origin'                           => ['*'],
                                    'Access-Control-Request-Method'    => ['POST','GET'],
                                    'Access-Control-Allow-Credentials' => true,
                                    'Access-Control-Max-Age'           => 3600,                 // Cache (seconds)
                                ],
                            ],
        ]);
    }


    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @return object
     * @desc create action - to get user logged in 
     * @update Amir Ansari <amira@neuronsolutions.com> - Dec 19, 2017
     */
    public function actionCreate() {
        
        
        
        $clinics = [];
        $patients = [];
        $insurance = [];
        $userArr = [];
        $loginModel = new LoginForm();
        $rawData = Yii::$app->request->getRawBody();
        $post = json_decode($rawData, true);
        $loginModel->load($post, '');
        //$loginModel->role=$post['role'];
        if ($loginModel->validate()) {
            if ($loginModel->login()) {
                UserLog::saveLog();
                $user = $loginModel->getUserdetail();
                # if device id exist do not login with clinic, clinic_admin, scheduler
                if((isset($post['device_id']) && !empty($post['device_id'])) && ($user->user_role==='clinic' || $user->user_role==='clinic_admin' || $user->user_role==='scheduler')){
                    return Utility::apiError(422, 'invalid_user_access');
                }                
                #check admin or not
                if(isset($post['user_type']) && $post['user_type'] !=''){
                    if($user->user_role === 'admin'){
                        if($post['user_type'] != 'admin'){
                            return Utility::apiError(422, 'invalid_user_access');
                        }
                    }else{
                        if($post['user_type'] != 'user'){
                            return Utility::apiError(422, 'invalid_user_access');
                        }
                    }
                }                
                
                $userDevice = new UserDevices();
                $deviceData = $userDevice->addUserDevice($user->id, $post);
                $doctor = $user->doctors;
                $patients = $user->userPatients;
                $clinics = $user->clinics;

                $userArr = $user->toArray();
                $userArr['profile_picture'] = Utility::checkProfileImageExist($user['profile_picture'],$user['id']);
                unset($userArr['password'], $userArr['password_hash'], $userArr['password_reset_token']);
                $userArr['user_device'] = $deviceData;
                if ($userArr['user_role'] == 'clinic') {
                    $userArr['clinics'] = $clinics;
                    $stripeDetail = $user->userPaymentSettings;
                    $userArr['is_stripe_key'] = 0;
                    if(isset($stripeDetail[0]['id'])){
                    $userArr['is_stripe_key'] = 1;                    
                    }
                }
                if ($userArr['user_role'] == 'doctor') {
                    $userArr['doctors'] = $doctor;
                    $doctorclinic = DoctorClinics::find()->findByDoctorId($doctor[0]->id)->byStatus('active')->all();
                    $detail = array();
                    foreach ($doctorclinic as $val) {
                        $val->clinic->logo = Utility::checkLogoImageExist($val->clinic->logo, $user['id']);
                        $val->clinic->user_id = $val->clinic->user;
                        if($val->clinic->user->status == 'active'){
                            $detail[] = $val->clinic;
                        }
                    }
                    
                    $userArr['doctor_clinics'] = $detail;
                   $userArr['doctors'][0]->signature = !empty($userArr['doctors'][0]->signature) ? \Yii::getAlias('@api_uploads') . '/signature/' .$userArr['doctors'][0]->signature :'';
                    # If no clinic is active then restrict doctor on login.
                    if(!count($detail)){
                     return Utility::apiError(422, 'patient_clinic_inactive');
                    }
                    
                    #change doctor login status
                    Doctors::setloginStatus($doctor[0]->id,1);
                    
                }
                if ($userArr['user_role'] == 'patient') {
                    $userArr['patients'] = $patients;
                }
                
                
                #patient login
                if ($userArr['user_role'] == 'patient' && !empty($patients)) {                    
                    $clinic_details = Clinic::find()->byId($patients[0]->clinic_id)->one();                  
                    $userArr['patients'][0]['clinic_id'] = $clinic_details;
                    $userArr['patients'][0]['clinic_id']['fees'] = $userArr['patients'][0]['clinic_id']->user->fees;
                     # set is_docsconnect_sso to false (0)
                    $userArr['is_docsconnect_sso'] = $user->is_docsconnect_sso = 0;     
                    
                    # Check patient's clinic profile, if inactive then restrict patient from login. 
                    $clinic_user = User::find()->byId($clinic_details->user_id)->one();
                    if($clinic_user->status == 'inactive'){
                        return Utility::apiError(422, 'patient_clinic_inactive');
                    }

                    $user->save();
                }
                
                if ($userArr['user_role'] == 'scheduler' || $userArr['user_role'] == 'clinic_admin') {
                    $userArr['clinics'][0] = $user->clinicAdmin[0]->clinic;
                    $userArr['clinics'][0]->logo=Utility::checkLogoImageExist($userArr['clinics'][0]->logo, 'logo');
                    $userArr['fees']=$userArr['clinics'][0]->user->fees;
                }
                if ($userArr['user_role'] == 'nurse') {
                    $userArr['nurse'] = \common\models\NurseClinics::getNurseDetailForLogin(\yii::$app->user->id);
                }
                #get badge count
                $allUnreadNotify = \common\models\UserNotification::find()->byToUserId($userArr['id'])->byReadStatus('unread')->all();
                $badge=0;
                if(count($allUnreadNotify) > 0){
                    $badge=count($allUnreadNotify);
                }
                $userArr['badge']=$badge;                

                return $userArr;
            }
        } else {
            return $loginModel;
        }
    }
    
    
    

    public function actionCountry() {
        return County::find()->all();
//        $dataProvider = new ActiveDataProvider([
//            'query' => County::find(),
//        ]);
//
//        return $dataProvider->getModels();
    }

    public function actionLogout() {
        if (yii::$app->user->identity->user_role == 'doctor') {
            $doctor = \common\models\Doctor::find()->byUserId(yii::$app->user->identity->id)->one();
            #change doctor login status
            Doctors::setloginStatus($doctor->id,0);
        }
        $accessToken = yii::$app->user->identity->access_token;
        if (\Yii::$app->user->logout()) {
            if (\common\models\UserDevices::deleteDeviceData(['access_token' => $accessToken])) {
                return true;
            } else {
                return false;
            }
        }
    }

    public function actionForgot() {
        $email = [];
        $userByphoneNumber = [];
        $model = new \api\models\ForgotPasswordForm();
        $data = $this->requestParams;

        if (isset($data['email']) && !empty($data['email'])) {
            if(isset($data['username']) && !empty($data['username'])){
                $email = User::find()->where('username=:username and email=:email and user_role!=:user_role and user_role!=:user_role_chat', ['username'=>$data['username'],'email' => $data['email'], 'user_role' => 'guest', 'user_role_chat' => 'chat_guest'])->one();
            }else{
                $email = User::find()->where('email=:email and user_role!=:user_role and user_role!=:user_role_chat', ['email' => $data['email'], 'user_role' => 'guest', 'user_role_chat' => 'chat_guest'])->one();
            }
        }
        if (isset($data['phone']) && !empty($data['phone'])) {

            if(isset($data['username']) && !empty($data['username'])){
                $userByphoneNumber = User::find()->where('username=:username and country_code=:country_code', ['username'=>$data['username'], 'country_code' => $data['country_code']])->byFilterHavingPhoneNumber($data['phone'])->one();
            }else{
                $userByphoneNumber = User::find()->where('country_code=:country_code', ['country_code' => $data['country_code']])->byFilterHavingPhoneNumber($data['phone'])->one();
            }
        }
//        print_r($userByphoneNumber); die;
        $model->load($data, '');

        if (empty($email) && empty($userByphoneNumber)) {
            if (isset($data['source']) && $data['source']=='IDA') {
                return Utility::apiError(422, 'email_or_phone_number_not_found_with_username');
            }
            return Utility::apiError(422, 'email_or_phone_number_not_found');
        }

        if (isset($email['id'])) {
            if (isset($data['is_app']) && $data['is_app']) {
                if($email['user_role']!=='patient' && $email['user_role']!=='doctor'){
                    return Utility::apiError(403, 'invalid_user_access');
                }
            }
            if ($email->user_role == 'admin') {
                return Utility::apiError(422, 'admin_can_not_change_password');
            }
            if (strtolower($email['email']) == strtolower(trim($data['email']))) {
                $admin_email = Utility::getConfig('admin_email');
                $user = $model->forgotPassword();
                if ($user) {
                    $template = \common\models\EmailTemplate::find()->byTitle('forgot')->one();
                    $reset_url = \Yii::$app->urlManager->createAbsoluteUrl('reset-password/' . $user->password_reset_token);

                    if (isset($data['source']) && !empty($data['source'])) {
                        $reset_url .= '?source=' . $data['source'];
                    }
                    $logo = Utility::clinicTemplateLogo();

                    if ($user->user_role === 'patient') {
                        $patientData = \common\models\Patient::find()->byUserId($user->id)->one();
                        if (isset($patientData->clinic->logo) && !empty($patientData->clinic->logo)) {
                            $logo = Utility::checkClinicEmailLogoExist($patientData->clinic->logo, $patientData->clinic->user_id);
                        }
                        if (isset($patientData->clinic->email_sent_from) && !empty($patientData->clinic->email_sent_from)) {
                            $admin_email = $patientData->clinic->email_sent_from;
                        }



//                        $clinicInfo = Clinic::find()->where(['id' => $patientData->clinic_id])->one();
//                        if ($clinicInfo->clinic_id == 'healthlink') {
//                            return true;
//                        }
                    }                    
                    if ($user->user_role === 'doctor') {
                        $doctor = \common\models\Doctor::find()->byUserId($user->id)->one();
                        $doctor_clinics = DoctorClinics::find()->byDoctorId($doctor->id)->byStatus('active')->all();
                        if(count($doctor_clinics) == 1){
                            if (isset($doctor_clinics[0]->clinic->email_sent_from) && !empty($doctor_clinics[0]->clinic->email_sent_from)) {
                                $admin_email = $doctor_clinics[0]->clinic->email_sent_from;
                            }
                           if (isset($doctor_clinics[0]->clinic->logo) && !empty($doctor_clinics[0]->clinic->logo)) {
                                $logo = Utility::checkClinicEmailLogoExist($doctor_clinics[0]->clinic->logo, $doctor_clinics[0]->clinic->user_id);
                            } 
                        }
                    }
                    if ($user->user_role === 'clinic') {
                        $userName = $user->username;
                    } else if ($user->user_role === 'doctor') {
                        $userName = $user->doctors[0]->title . ". " . $user->last_name; // added
                    } else {
                        $userName = $user->first_name . " " . $user->last_name; // added
                    }

                    $data = ['{%logo%}' => $logo, '{%user%}' => $userName, '{%reset_link%}' => $reset_url];
                    $content = Utility::changeValues($data, $template->content);
                    Utility::sendEmail($user->email, $admin_email, '', "Forgot Password Email", $content);
                    return Utility::apiSuccessResponse(200, 'forgot_pass_sent_email');
                }
            }
        }

        if (isset($userByphoneNumber['id'])) {
            if (isset($data['is_app']) && $data['is_app']) {
                if($userByphoneNumber['user_role']!=='patient' && $userByphoneNumber['user_role']!=='doctor'){
                    return Utility::apiError(403, 'invalid_user_access');
                }
            }
             if ($userByphoneNumber['user_role'] == 'admin') {
                return Utility::apiError(422, 'admin_can_not_change_password');
            }
           // if ($userByphoneNumber['user_role'] === 'patient') {
           //     $patientData = \common\models\Patient::find()->byUserId($userByphoneNumber['id'])->one();
           //     $clinicInfo = Clinic::find()->where(['id' => $patientData->clinic_id])->one();
           //     if ($clinicInfo->clinic_id == 'healthlink') {
           //         return true;
           //     }
           // }
            $userByphoneNumber['country_code'] = !empty($data['country_code']) ? $data['country_code'] : $userByphoneNumber['country_code'];

            if ($userByphoneNumber['phone_number'] == trim($data['phone'])) {
                $uniqueNumber = uniqid();

                $phoneDetail['country_code'] = $userByphoneNumber['country_code'];
                $phoneDetail['phone_number'] = $data['phone'];

                $template = SmsTemplate::find()->byTitle('forgot')->one();
                $templateData = [
                    '{%password%}' => $uniqueNumber,
                    '{%link%}' => TinyUrl::getTinyUrl(Utility::getAppLinkUrlForMsg())
                ];
                $content = Utility::changeValues($templateData, $template->content);
                $phoneDetail['message'] = $content;

                $twillio = Utility::sentTwilioMessage($phoneDetail);
                if (!empty($twillio)) {
                    $model->setNewPassword($userByphoneNumber, $uniqueNumber);
                    return Utility::apiSuccessResponse(200, 'forgot_pass_sent_phone');
                } else {
                    return Utility::apiError(422, 'email_or_phone_number_not_found');
                }
            }
        }
    }

    /*
     * Reset Password
     */
    public function actionResetPassword() {
        $data = $this->requestParams;
        $model = new \api\models\ResetPasswordForm();
        $model->load($data, '');
        if ($model->validate()) {
            if ($model->resetPassword($data['password_reset_token'])) {
                return 'Password changed successfully.';
            } else {
                return Utility::apiError(422, 'Something went wrong please try again.');
            }
        } else {
            return $model;
        }
    }
    
     
    public function actionPlessen() {
        $clinic_ref_id = 'PMG2017';
        $rawData = Yii::$app->request->getRawBody();
        $post = json_decode($rawData, true);
        return self::getClinicAppLoginDetail($clinic_ref_id,$post);
    }
     
    public function actionPeak() {
        $clinic_ref_id = 'careclix_peak';
        $rawData = Yii::$app->request->getRawBody();
        $post = json_decode($rawData, true);
        return self::getClinicAppLoginDetail($clinic_ref_id,$post);
    }
    
    public function actionTelemed() {
        // $clinic_ref_id = 'DTelemed2017';
        $clinic_ref_id = 'careclix_telemed';
        $rawData = Yii::$app->request->getRawBody();
        $post = json_decode($rawData, true);
        return self::getClinicAppLoginDetail($clinic_ref_id,$post);
    }
    
    public function actionVetnow() {
        $clinic_ref_id = 'Vetnow';
        $rawData = Yii::$app->request->getRawBody();
        $post = json_decode($rawData, true);
        return self::getClinicAppLoginDetail($clinic_ref_id,$post);
    }
    public function actionMedicus() {
        $clinic_ref_id = 'MedicusOnDemand';
        $rawData = Yii::$app->request->getRawBody();
        $post = json_decode($rawData, true);
        return self::getClinicAppLoginDetail($clinic_ref_id,$post);
        
    }
    public function actionEzaccess() {
        $clinic_ref_id = 'EZAccessMD';
        $rawData = Yii::$app->request->getRawBody();
        $post = json_decode($rawData, true);
        return self::getClinicAppLoginDetail($clinic_ref_id,$post);
    }
    
    public function actionRightway() {
        $clinic_ref_id = 'RWH2017';
        $rawData = Yii::$app->request->getRawBody();
        $post = json_decode($rawData, true);
        return self::getClinicAppLoginDetail($clinic_ref_id,$post);
    }

    /**
     * @return array/object
     * @desc api login patient for Texasvein 
     */
    public function actionTexasvein() {
        $clinicRefArray = ['tvampph','tveina'];
        $rawData = Yii::$app->request->getRawBody();
        $post = json_decode($rawData, true);
        return self::getClinicAppLoginDetail($clinicRefArray,$post);
    }  
    
    /**
     * @return array/object
     * @desc api login patient for Texasvein 
     */
    public function actionCareclick() {
       	//$clinic_ref_id = 'CareClickB';
        $clinicRefArray = ['CareClickB','CareClickP'];
        $rawData = Yii::$app->request->getRawBody();
        $post = json_decode($rawData, true);
        return self::getClinicAppLoginDetail($clinicRefArray,$post);
    }
    
    public function actionCareclickClinic() {
        $clinic = array();
        $clinic[]=array("clinic_name"=>"careclickB","clinic_id"=>'CareClickB');
        $clinic[]=array("clinic_name"=>"CareClickP","clinic_id"=>'CareClickP');
        return $clinic;
    }

    /**
     * @return array/object
     * @desc api login patient for OnCallMED  
     */
    public function actionOncallmed () {
        $clinic_ref_id = 'OnCallMED';
        $rawData = Yii::$app->request->getRawBody();
        $post = json_decode($rawData, true);
        return self::getClinicAppLoginDetail($clinic_ref_id,$post);
    }
    
    /**
     * @return array/object
     * @desc api login patient for Ida  
     */
    public function actionIda() {
        $clinic_ref_id = 'IDAH';
        $rawData = Yii::$app->request->getRawBody();
        $post = json_decode($rawData, true);
        return self::getClinicAppLoginDetail($clinic_ref_id, $post);
    }
    
    /**
     * @return array/object
     * @desc api login patient for OnCallMED  
     */
    public function actionMedico () {
        $clinic_ref_id = 'medicodigital';
        $rawData = Yii::$app->request->getRawBody();
        $post = json_decode($rawData, true);
        return self::getClinicAppLoginDetail($clinic_ref_id,$post);
    }
    
    /**
     * @return array/object
     * @desc api login patient for Doctortouch  
     */
    public function actionDoctortouch() {
        $clinic_ref_id = 'doctor_touch';
        $rawData = Yii::$app->request->getRawBody();
        $post = json_decode($rawData, true);
        return self::getClinicAppLoginDetail($clinic_ref_id, $post);
    }

    /**
     * @return array|object
     * @desc clinic sso   
     */
    public function actionClinicSso () {
        $headers = Yii::$app->request->headers;
        $accept_token = $headers->get('access-token');
        # validate access-token for clinic sso
        $clinic = ClinicSsoToken::isValidClinicToken($accept_token);
        if(isset($clinic['id'])){       
            $clinic_ref_id = $clinic['clinic_id'];
            $rawData = Yii::$app->request->getRawBody();
            $post = json_decode($rawData, true);
            return self::getClinicAppLoginDetail($clinic_ref_id,$post);
        }else{
            return Utility::apiError(422, 'invalid_user_access');
        }
    }
    
    /**
     * @return array/object
     * @desc this function is used to get login details 
     */
    public static function getClinicAppLoginDetail($clinic_ref_id,$post){
        $clinics = [];
        $patients = [];
        $insurance = [];
        $userArr = [];
        $loginModel = new LoginForm();
        
        $loginModel->load($post, '');
        //$loginModel->role=$post['role'];
        if ($loginModel->validate()) {
            if ($loginModel->login()) {
                UserLog::saveLog();
                $user = $loginModel->getUserdetail();
                # if device id exist do not login with clinic, clinic_admin, scheduler
                if((isset($post['device_id']) && !empty($post['device_id'])) && ($user->user_role==='clinic' || $user->user_role==='clinic_admin' || $user->user_role==='scheduler')){
                    return Utility::apiError(422, 'invalid_user_access');
                }

                #check admin or not
                if(isset($post['user_type']) && $post['user_type'] !=''){
                    if($user->user_role === 'admin'){
                        if($post['user_type'] != 'admin'){
                            return Utility::apiError(422, 'invalid_user_access');
                        }
                    }else{
                        if($post['user_type'] != 'user'){
                            return Utility::apiError(422, 'invalid_user_access');
                        }
                    }
                }
                
                $userDevice = new UserDevices();
                $deviceData = $userDevice->addUserDevice($user->id, $post);
                $doctor = $user->doctors;
                $patients = $user->userPatients;
                $clinics = $user->clinics;

                $userArr = $user->toArray();
                $userArr['profile_picture'] = Utility::checkProfileImageExist($user['profile_picture']);
                unset($userArr['password'], $userArr['password_hash'], $userArr['password_reset_token']);
                $userArr['user_device'] = $deviceData;
                if ($userArr['user_role'] == 'clinic') {
                    $userArr['clinics'] = $clinics;
                    $stripeDetail = $user->userPaymentSettings;
                    $userArr['is_stripe_key'] = 0;
                    if(isset($stripeDetail[0]['id'])){
                    $userArr['is_stripe_key'] = 1;                    
                    }
                }
                if ($userArr['user_role'] == 'doctor') {
                    $userArr['doctors'] = $doctor;
                    $doctorclinic = $doctor[0]->doctorClinics[0]->clinic;
                    $detail = array();
                    $check = 0;
                    foreach ($doctor[0]->doctorClinics as $val) {
                        $val->clinic->logo = Utility::checkLogoImageExist($val->clinic->logo, 'logo');
                        $val->clinic->user_id = $val->clinic->user;
                        /*if($val->clinic->clinic_id == $clinic_ref_id){
                            $check = 1;
                        }*/

                        if(is_array($clinic_ref_id)){
                            if(in_array($val->clinic->clinic_id, $clinic_ref_id)){
                                $check = 1;
                            }
                        }else if($val->clinic->clinic_id == $clinic_ref_id){
                            $check = 1;
                        }

                        $detail[] = $val->clinic;
                    }
                    $userArr['doctor_clinics'] = $detail;
                    if($check != 1){
                        return Utility::apiError(422, 'invalid_user_access');
                    }
                    
                    #change doctor login status
                    Doctors::setloginStatus($doctor[0]->id,1);
                    
                }
                
                if ($userArr['user_role'] == 'patient') {
                    $userArr['patients'] = $patients;
                }
                
                #patient login
                if ($userArr['user_role'] == 'patient' && !empty($patients)) {
                    $clinic_details = Clinic::find()->byId($patients[0]->clinic_id)->one();
                    $userArr['patients'][0]['clinic_id'] = $clinic_details;


                    /*if($userArr['patients'][0]['clinic_id']->clinic_id != $clinic_ref_id){
                        return Utility::apiError(422, 'invalid_user_access');
                    }*/

                    if(is_array($clinic_ref_id)){
                        if(!in_array($userArr['patients'][0]['clinic_id']->clinic_id,$clinic_ref_id)){
                            return Utility::apiError(422, 'invalid_user_access');
                        }
                    }else{
                        if($userArr['patients'][0]['clinic_id']->clinic_id != $clinic_ref_id){
                        return Utility::apiError(422, 'invalid_user_access');
                            
                        }
                    }
                    
                    # Check patient's clinic profile, if inactive then restrict patient from login. 
                    $clinic_user = User::find()->byId($clinic_details->user_id)->one();
                    if($clinic_user->status == 'inactive'){
                        return Utility::apiError(422, 'patient_clinic_inactive');
                    }

                    $userArr['patients'][0]['clinic_id']['fees'] = $userArr['patients'][0]['clinic_id']->user->fees;
                }
                
                if ($userArr['user_role'] == 'scheduler' || $userArr['user_role'] == 'clinic_admin') {
                    $userArr['clinics'][0] = $user->clinicAdmin[0]->clinic;
                    $userArr['clinics'][0]->logo=Utility::checkLogoImageExist($userArr['clinics'][0]->logo, 'logo');
                    $userArr['fees']=$userArr['clinics'][0]->user->fees;
                }
                #get badge count
                $allUnreadNotify = \common\models\UserNotification::find()->byToUserId($userArr['id'])->byReadStatus('unread')->all();
                $badge=0;
                if(count($allUnreadNotify) > 0){
                    $badge=count($allUnreadNotify);
                }
                $userArr['badge']=$badge;
                return $userArr;
            }
        } else {
            return $loginModel;
        }
    }
    
    /**
     * @return object
     * @desc create action - to get user logged in via sso
     * @update Dec 19, 2017
     */
    public function actionPatientLogin(){
        $post = $this->requestParams;
        $clinics = [];
        $patients = [];
        $insurance = [];
        $userArr = [];
        $loginModel = new LoginFormApi();
        $loginModel->load($post, '');
        $loginModel->auth_key = $post['token'];
        if ($loginModel->validate()) {
            if ($loginModel->login()) {
                UserLog::saveLog();
                $user = $loginModel->getUserdetail();
                #check admin or not
                if(isset($post['user_type']) && $post['user_type'] !=''){
                    if($user->user_role === 'admin'){
                        if($post['user_type'] != 'admin'){
                            return Utility::apiError(422, 'invalid_user_access');
                        }
                    }else{
                        
                        if($post['user_type'] != 'user'){
                            return Utility::apiError(422, 'invalid_user_access');
                        }
                    }
                }
                
                $userDevice = new UserDevices();
                $deviceData = $userDevice->addUserDevice($user->id, $post);
                $doctor = $user->doctors;
                $patients = $user->userPatients;
                $clinics = $user->clinics;

                $userArr = $user->toArray();
                $userArr['profile_picture'] = Utility::checkProfileImageExist($user['profile_picture']);
                unset($userArr['password'], $userArr['password_hash'], $userArr['password_reset_token']);
                $userArr['user_device'] = $deviceData;
                if ($userArr['user_role'] == 'clinic') {
                    $userArr['clinics'] = $clinics;
                }
                if ($userArr['user_role'] == 'doctor') {
                    $userArr['doctors'] = $doctor;
                    $doctorclinic = $doctor[0]->doctorClinics[0]->clinic;
                    $detail = array();
                    foreach ($doctor[0]->doctorClinics as $val) {
                        $val->clinic->logo = Utility::checkLogoImageExist($val->clinic->logo, 'logo');
                        $val->clinic->user_id = $val->clinic->user;
                        $detail[] = $val->clinic;
                    }
                    $userArr['doctor_clinics'] = $detail;
                }
                if ($userArr['user_role'] == 'patient') {
                    $userArr['patients'] = $patients;
                }
                #patient login
                if ($userArr['user_role'] == 'patient' && !empty($patients)) {
                    $userArr['patients'][0]['clinic_id'] = Clinic::find()->byId($patients[0]->clinic_id)->one();
                    $userArr['patients'][0]['clinic_id']['fees'] = $userArr['patients'][0]['clinic_id']->user->fees;
                    # set is_docsconnect_sso true (1) if clinic id is DocsConnect
                    if(isset($patients[0]['clinic_id'])){   
                        if($patients[0]['clinic_id']['clinic_id'] == 'DocsConnect'){
                            $userArr['is_docsconnect_sso'] = $user->is_docsconnect_sso = 1;
                            $user->save();    
                        }
                    }
                }
                
                if ($userArr['user_role'] == 'scheduler' || $userArr['user_role'] == 'clinic_admin') {
                    $userArr['clinics'][0] = $user->clinicAdmin[0]->clinic;
                    $userArr['clinics'][0]->logo=Utility::checkLogoImageExist($userArr['clinics'][0]->logo, 'logo');
                    $userArr['fees']=$userArr['clinics'][0]->user->fees;
                }
                #get badge count
                $allUnreadNotify = \common\models\UserNotification::find()->byToUserId($userArr['id'])->byReadStatus('unread')->all();
                $badge=0;
                if(count($allUnreadNotify) > 0){
                    $badge=count($allUnreadNotify);
                }
                $userArr['badge']=$badge;
                return $userArr;
            }
        } else {
            return $loginModel;
        }
    }

    public function actionRemoteLogout($user_id) {
        if(yii::$app->user->identity->user_role === 'admin'){
           \common\models\UserDevices::deleteDeviceData(['user_id' => $user_id]);
            return true;        
        }
        return Utility::apiError(422, 'invalid_user_access');
    }
    
    public function actionArmageddon() {
        $loginModel = new LoginForm();
        $rawData = Yii::$app->request->getRawBody();
        $post = json_decode($rawData, true);
        $loginModel->load($post, '');
        //$loginModel->role=$post['role'];
        if ($loginModel->validate()) {
            if ($loginModel->login()) {
                try {
                    return \common\models\ArmageddonUser::getArmageddonUser($loginModel->user, $post);
                } catch (Exception $ex) {
                    return Utility::apiError(422, 'invalid_user_access');
                }
            }
        } else {
            return $loginModel;
        }
    }

}
