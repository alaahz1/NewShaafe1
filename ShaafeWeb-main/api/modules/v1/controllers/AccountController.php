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
use api\components\Utility;
use common\models\Clinic;
use api\models\Doctors;
use common\models\Doctor;
use common\models\DoctorClinics;

class AccountController extends \api\components\Controller {

    public function behaviors() {
        $action = Yii::$app->controller->action->id;

        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => ['validate-unique-fields', 'get-bucket-image', 'twilio-test', 'encrypted-filter', 'webrtc-detail', 'patient-add', 'server-load', 'patient-add-docs-connect', 'patient-add-rightway', 'get-logs', 'update-version-setting', 'clinic-patient-add', 'contact-us', 'send-sms', 'request-us', 'get-cms-url', 'doctor-info','change-language']
                    ],
                    'corsFilter' => [
                        'class' => \yii\filters\Cors::className(),
                        'only' => ['patient-add', 'patient-add-docs-connect', 'patient-add-rightway'],
                        'cors' => [
                            // restrict access to domains:                                    
                            'Origin' => self::allowedDomains($action),
                            'Access-Control-Request-Method' => ['POST'],
                            'Access-Control-Allow-Credentials' => true,
                            'Access-Control-Max-Age' => 3600, // Cache (seconds)
                        ],
                    ],
        ]);
    }

    public static function allowedDomains($action) {

        $origin = array();
        switch ($action) {
            case 'patient-add':
                $origin = array('*');
                break;
            case 'patient-add-docs-connect':
                $origin = array('http://www.docsconnect.com', 'http://demo.docsconnect.com', '*.docsconnect.com');
                break;
            case 'patient-add-rightway':
                $origin = array('*');
                break;
            default:
                $origin = array('*');
                break;
        }

        return $origin;
    }

    /*
     * Change Password
     */
    #password chaged by all user if he has current password.

    public function actionChangePassword() {
        $data = $this->requestParams;
        $model = new \api\models\ChangePasswordForm();
        $model->load($data, '');
        if ($model->validate()) {
            if ($model->changePassword($data)) {
                return 'Password changed successfully.';
            } else {
                return $model;
            }
        } else {
            return $model;
        }
    }

    #return paramerter with boolian value (true/false)

    public function actionValidateUniqueFields() {
        $post = $this->requestParams;
        return User::validateUniqueFields($post);
    }

    #testing

    public function actionTwilioTest() {
        $post = $this->requestParams;
        $sendMessage = Utility::sentTwilioMessage($post);
        return $sendMessage;
    }

    #get detial by access token 

    public function actionMe() {
        $clinics = [];
        $patients = [];
        $insurance = [];
        $userArr = [];
        $loginModel = new LoginForm();
        $loginModel->username = yii::$app->user->identity->username;

        $user = $loginModel->getUserdetail();
        $key = yii::$app->params['encrypt_key'];
        //$user = \common\models\User::find()->where(['username' => yii::$app->user->identity->username])->select(['user.*','first_name' => 'AES_DECRYPT(first_name, "'.$key.'")', 'last_name' => 'AES_DECRYPT(last_name, "'.$key.'")'])->one();

        $doctor = $user->doctors;
        $patients = $user->userPatients;
        $clinics = $user->clinics;

        $userArr = $user->toArray();
        $userArr['profile_picture'] = Utility::checkProfileImageExist($user['profile_picture']);
        unset($userArr['password'], $userArr['password_hash'], $userArr['password_reset_token']);
        $userArr['user_device'] = UserDevices::findUserByAttr(['user_id' => $user->id]);
        if ($userArr['user_role'] == 'clinic') {
            $userArr['clinics'] = $clinics;
            $clinicData = $userArr['clinics'][0]->toArray();
            $clinicData['payment'] = [];
            if (!empty($user->userPaymentSettings)) {
                $clinicData['payment'] = $user->userPaymentSettings;
                if (!empty($clinicData['payment'])) {
                    $clinicData['payment'][0]['setting'] = unserialize($clinicData['payment'][0]['setting']);
                }
                $userArr['clinics'][0] = $clinicData;
            }
        }
        if ($userArr['user_role'] == 'doctor') {
            $userArr['doctors'] = $doctor;
            $doctorclinic = DoctorClinics::find()->findByDoctorId($doctor[0]->id)->byStatus('active')->all();
            $detail = array();
            foreach ($doctorclinic as $val) {
                $val->clinic->logo = Utility::checkLogoImageExist($val->clinic->logo, $user['id']);
                $val->clinic->user_id = $val->clinic->user;
                if ($val->clinic->user->status == 'active') {
                    $detail[] = $val->clinic;
                }
            }

            $userArr['doctor_clinics'] = $detail;
        }
        if ($userArr['user_role'] == 'patient') {
            $userArr['patients'] = $patients;
        }
        #patient login
        if ($userArr['user_role'] == 'patient' && !empty($patients)) {
            $clinicDetail = Clinic::find()->byId($patients[0]->clinic_id)->one();
            $userArr['patients'][0]['clinic_id'] = $clinicDetail;
            if (!empty($clinicDetail)) {
                $user = $clinicDetail->user;
                unset($user['password'], $user['auth_key'], $user['password_hash'], $user['password_reset_token']);
                $userArr['patients'][0]['clinic_id']['user_id'] = $user;
                $clinicData = $userArr['patients'][0]['clinic_id']->toArray();
                $clinicData['payment'] = $clinicDetail->user->userPaymentSettings;
                if (!empty($clinicDetail->user->userPaymentSettings)) {
                    $clinicData['payment'][0]['setting'] = unserialize($clinicData['payment'][0]['setting']);
                }
                $userArr['patients'][0]['clinic_id'] = $clinicData;
            }
        }
        if ($userArr['user_role'] == 'scheduler' || $userArr['user_role'] == 'clinic_admin') {
            $userArr['clinics'][0] = $user->clinicAdmin[0]->clinic;
            $clinicData = $userArr['clinics'][0]->toArray();
            $clinicData['payment'] = [];
            $userArr['fees'] = $userArr['clinics'][0]->user->fees;
            if (!empty($userArr['clinics'][0]->user->userPaymentSettings)) {
                $clinicData['payment'] = $userArr['clinics'][0]->user->userPaymentSettings;
                if (!empty($clinicData['payment'])) {
                    $clinicData['payment'][0]['setting'] = unserialize($clinicData['payment'][0]['setting']);
                }

                $userArr['clinics'][0] = $clinicData;
            }

            $userArr['clinics'][0]['logo'] = Utility::checkLogoImageExist($userArr['clinics'][0]['logo'], 'logo');
        }

        return $userArr;
    }

    #-

    public function actionEncryptedFilter() {
        $data = $this->requestParams;
        return Doctors::getEncryptedFilter($data['UUID']);
    }

    #-

    public function actionWebrtcDetail() {
//         $data['iceServers']=array(array(
//                                "urls"=> "stun:prortc.com:3478",
//                                "username"=> "",
//                                "credential"=> ""),
//                            array(
//                                "urls"=> "turn:45.55.131.122:3478",
//                                "username"=> "navalp",
//                                "credential"=> "codiant2016"
//                            ));
//        $data['socketUrl']='https://prortc.com:3500';
        $data['iceServers'] = array(array(
                "urls" => "turn:15.184.29.38:3478",
                "username" => "alshafeturn",
                "credential" => "Alshafe@67"
        ));
        $data['socketUrl'] = 'https://socket.shaafe.com';
//        $data['android']=array(
//                "versioncode"=> "10",
//                "versionname"=> "1.4"                
//            );
//        $data['peak_performance']=array(
//                "versioncode"=> "1",
//                "versionname"=> "1.0"                
//            );
//        $data['vetNow']=array(
//                "versioncode"=> "1",
//                "versionname"=> "1.0"                
//            );
//        $data['plessen']=array(
//                "versioncode"=> "1",
//                "versionname"=> "1.0"                
//            );
//
//        $data['telemed']=array(
//                "versioncode"=> "1",
//                "versionname"=> "1.0"                
//            );
//        $data['rightWay']=array(
//                "versioncode"=> "1",
//                "versionname"=> "1.0"                
//            );
//        $data['ezAccess']=array(
//                "versioncode"=> "1",
//                "versionname"=> "1.0"                
//            );
//        $data['medicus']=array(
//                "versioncode"=> "1",
//                "versionname"=> "1.0"                
//            );
//        $data['texasvein']=array(
//                "versioncode"=> "1",
//                "versionname"=> "1.0"                
//            );
//        $data['oncallmed']=array(
//                "versioncode"=> "1",
//                "versionname"=> "1.0"                
//            );

        $versionDetail = \common\models\VersionDetail::find()->all();

        foreach ($versionDetail as $row) {
            $data[$row->version_type] = array(
                "versioncode" => $row->version_code,
                "versionname" => $row->version_name
            );
        }

        return $data;
    }

    #add patient in wellnet clinic

    public function actionPatientAdd() {
        $data = $this->requestFormData;
        $response = \api\models\Patients::addNewPatient($data, 'Wellnet');
        if (isset($response->username) && $response->username != '' && isset($response->id)) {
            return array("username" => $response->username, "token" => $response->auth_key);
//           if(isset($data['doctor_id']) && $data['doctor_id'] != ''){
//                $url = Yii::getAlias('@base_url').'/patient-auth?email='.$response->email.'&token='.$response->auth_key.'&doctor_id='.$data['doctor_id'];
//           }else{
//                $url = Yii::getAlias('@base_url').'/patient-auth?email='.$response->email.'&token='.$response->auth_key;
//            }
//            header('Location: '.$url);
//            exit;            
        } else {
            return $response;
        }
    }

    #add patient in DocsConnect clinic

    public function actionPatientAddDocsConnect() {
        $data = $this->requestFormData;
        $response = \api\models\Patients::addNewPatient($data, 'Docsconnect');
        if (isset($response->username) && $response->username != '' && isset($response->id)) {
            return array("username" => $response->username, "token" => $response->auth_key);
        } else {
            return $response;
        }
    }

    #add patient in Rightway clinic

    public function actionPatientAddRightway() {
        $data = $this->requestFormData;
        $response = \api\models\Patients::addNewPatient($data, 'RWH2017');
        if (isset($response->username) && $response->username != '' && isset($response->id)) {
            return array("username" => $response->username, "token" => $response->auth_key);
        } else {
            return $response;
        }
    }

    /**
     * @return array/object
     * @desc this function is used to save review  
     */
    public function actionUpdateVersionSetting() {
        $rawData = Yii::$app->request->getRawBody();
        $post = json_decode($rawData, true);
        return \common\models\VersionDetail::updateVersion($post);
    }

    public function actionConsoleTest() {
        // this command is for linux it will not wait for complete execution 
        // exec('command* > /dev/null 2>/dev/null &');
        //and this command is for windows it will not wait for complete execution 
        // pclose(popen('start /B cmd /C "php D:/xampp/htdocs/careclixnew/yii cmd-patient/test >NUL 2>NUL"', 'r'));
        return "working";
    }

    public function actionGetLogs() {
        $startStrt = '2018-04-13'; // or your date as well
        $endStrt = '2018-04-14';
        $datediff = strtotime($startStrt) - strtotime($endStrt);
        $dayDiff = floor($datediff / (60 * 60 * 24));

        for ($j = $dayDiff; $j <= 0; $j++) {
            $comapreDate = date('Y-m-d', strtotime($endStrt . ' +' . $j . ' days'));
            $orderCountData['date'] = $comapreDate;
            $orderCountData['count'] = \common\models\UserLog::find()
                    ->andFilterWhere(['like', 'created_at', $comapreDate])->groupBy(['created_at'])
                    ->count();
            $mainArray [] = $orderCountData;
        }

        return $mainArray;
    }

    public function actionGetBucketImage() {
        $post = $_GET;
        \common\models\Bucket::checkImageExist(@$post['image'], @$post['folder'], @$post['src'], @$post['thumb']);
    }

    public function actionServerLoad() {
//        $model = new \common\models\UploadTest();                        
//        $model->scenario = 'i'; 
//        if($model->save()){
//            
//        }else{
//            print_r($model->getErrors());die;
//        }
//        return $model;
//        $fileSystemIterator = new \FilesystemIterator('log');
//        $now = time();        
//        foreach ($fileSystemIterator as $file) {            
//            $fileName = $file->getFilename();
//            $fileName = str_replace('log-', '', $fileName);
//            $fileName = str_replace('.txt', '', $fileName);
//            if(strtotime($fileName) < strtotime('-1 days')) {
//                // this is true
//                unlink('log/log-'.$fileName.'.txt');
//            }           
//        }
        $logFilename = "log";
        $log = "Request Date: " . date("F j, Y, g:i a") . PHP_EOL .
                //"Response Date: ".date("F j, Y, g:i a").PHP_EOL.
                "Url: " . Yii::$app->request->url . PHP_EOL;
        //"-------------------------".PHP_EOL;

        file_put_contents($logFilename . '/log-' . date('d-m-Y') . '.txt', $log, FILE_APPEND);

        $myfile = fopen("log/log-16-05-2018.txt", "a");
        $txt = "Mickey Mouse\n";

        fwrite($myfile, $txt);
        fclose($myfile);
        return true;
    }

    public function actionChangeLanguage() {
        $userDevice = new UserDevices();
        return $userDevice->changeLanguage($this->requestParams);
    }

    public function actionUnblockUser($user_id) {
        if (yii::$app->user->identity->user_role === 'admin') {
            LoginForm::unblockUser($user_id);
            return true;
        }
        return Utility::apiError(422, 'invalid_user_access');
    }

    /**
     * add clinic patient of sso
     */
    public function actionClinicPatientAdd() {

        $data = $this->requestFormData;
        $headers = Yii::$app->request->headers;
        $access_token = $headers->get('access-token');
        # validate access-token for clinic sso
        $clinic = \common\models\ClinicSsoToken::isValidClinicToken($access_token);
        if (isset($clinic['id'])) {
            $clinic_ref_id = $clinic['clinic_id'];

            $response = \api\models\Patients::addNewPatient($data, $clinic_ref_id);
            if (isset($response->username) && $response->username != '' && isset($response->id)) {
                $patient = \common\models\Patient::find()->byUserId($response->id)->one();
                return [
                    "patient_id" => $patient->id,
                    "username" => $response->username,
                    "url" => \yii\helpers\Url::base('https') . '/patient-auth?username=' . $response->username . '&token=' . $response->auth_key,
                        // "token"=>$response->auth_key
                ];
            } else {
                return $response;
            }
        } else {
            return Utility::apiError(422, 'invalid_user_access');
        }
    }

    public function actionContactUs() {
        $post = $this->requestParams;
        $emailTemplate = \common\models\EmailTemplate::find()->byTitle('contact_us')->one();
        $data = [
            '{%name%}' => ucfirst($post['name']),
            '{%email%}' => $post['email'],
            '{%phone_number%}' => !empty($post['phone_number']) ? $post['phone_number'] : '-',
            '{%subject%}' => !empty($post['subject']) ? $post['subject'] : '-',
            '{%message%}' => $post['message'],
            '{%logo%}' => \Yii::getAlias('@clinic_default_logo'),
            '{%year%}' => date('Y'),
        ];
        if (!empty($emailTemplate)) {

            $admin_email = 'info@shaafe.com';
//            $admin_email = 'harishm@codiant.com';
//            $admin_email = 'kelvin16pit@gmail.com';  
            $emailContent = Utility::changeValues($data, $emailTemplate->content);
            $email = Utility::sendEmail($admin_email, 'info@shaafe.com', '', 'Contact us', $emailContent);
            if ($email) {
                return true;
            }
            return false;
        }
        return false;
    }

    public function actionRequestUs() {
        $post = $this->requestParams;
        $emailTemplate = \common\models\EmailTemplate::find()->byTitle('contact_us')->one();
        $data = [
            '{%name%}' => ucfirst($post['name']),
            '{%email%}' => !empty($post['email']) ? $post['email'] : '-',
            '{%phone_number%}' => !empty($post['phone_number']) ? $post['phone_number'] : '-',
            '{%tell_us%}' => !empty($post['tell_us']) ? $post['tell_us'] : '-',
            '{%purchase_item%}' => !empty($post['purchase_item']) ? $post['purchase_item'] : '-',
            '{%company_name%}' => !empty($post['company_name']) ? $post['company_name'] : '-',
            '{%job_title%}' => !empty($post['job_title']) ? $post['job_title'] : '-',
            '{%logo%}' => \Yii::getAlias('@clinic_default_logo'),
            '{%year%}' => date('Y'),
        ];
        if (!empty($emailTemplate)) {
            $admin_email = 'info@shaafe.com';
            $emailContent = Utility::changeValues($data, $emailTemplate->content);
            Utility::sendEmail($admin_email, 'info@shaafe.com', '', 'Contact us', $emailContent);
            return true;
        }
        return false;
    }

    public function actionSendSms() {
        $post = $this->requestParams;
        $smsData['country_code'] = $post['country_code'];
        $smsData['phone_number'] = $post['phone_number'];
        $smsData['message'] = 'Hello ';
        $smsData['message'] .='Welcome to SHAAFE, a secure and private telemedicine platform. You deserve the best care, and SHAAFE will bring that to you. Download our Apps: ';
        $smsData['message'] .=' Apple Store App: https://apps.apple.com/in/app/al-shafe/id1531559471  ';
        $smsData['message'] .=' Google Play Store : https://play.google.com/store/apps/details?id=com.alshafe';
        Utility::sentTwilioMessage($smsData);
        return true;
    }

    public function actionGetCmsUrl() {
        $language = \Yii::$app->request->headers->get('language');
        $data['terms'] = \Yii::$app->urlManager->createAbsoluteUrl('app-terms-and-conditions')."?lang=".$language;
        $data['privacy'] = \Yii::$app->urlManager->createAbsoluteUrl('app-privacy-policy')."?lang=".$language;
        return $data;
    }
    /**
     * Email to admin with doctor detail
     * @params doctor info
     */
    public function actionDoctorInfo() {    
         return Doctor::doctorDetailToAdmin($this->requestParams);
    }

}
