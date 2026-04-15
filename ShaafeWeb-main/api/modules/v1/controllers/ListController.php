<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use common\models\Country;
use common\models\base\State;
use yii\helpers\ArrayHelper;
use api\models\LoginForm;
use yii\data\ActiveDataProvider;
use api\models\Specialities;
use common\models\UserLog;
use common\models\UserPrivileges;
use common\models\AppUrls;
use api\components\Utility;
use common\models\PaymentGatewayGoldenpay;
use common\models\Cities;
use common\models\Radiology;
use common\models\LabTest;

/**
 * @author Sudhir Pandey <sudhirp@neuronsolutions.com>
 * @desc list controller 
 */
class ListController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => ['create', 'country', 'states', 'privileges', 'clinic', 'speciality', 'questionnaire', 'languages', 'country-code-list', 'degrees', 'export-db', 'emr-list', 'subscriber-relation', 'get-app-links', 'language-list', 'city-list', 'doctor-degrees', 'titles', 'radioloies', 'lab-test', 'icd-codes']
                    ],
                    'corsFilter' => [
                        'class' => \yii\filters\Cors::className(),
                        'only' => ['country', 'states', 'clinic'],
                        'cors' => [
                            // restrict access to domains:
                            'Origin' => ['*'],
                            'Access-Control-Request-Method' => ['POST', 'GET'],
                            'Access-Control-Allow-Credentials' => true,
                            'Access-Control-Max-Age' => 3600, // Cache (seconds)
                        ],
                    ],
        ]);
    }

    /**
     * @s
     * @return array/object
     * @desc get country list 
     */
    public function actionCountry() {
        $unitedState = Country::find()->andWhere('country_name = "United States"')->all();
        $countries = Country::find()->where(['status' => 'active'])->andWhere('country_name != "United States"')->orderBy('country_name ASC')->all();
        return array_merge($unitedState, $countries);
    }

    /**
     * @s
     * @return array/object
     * @desc country code list 
     */
    public function actionCountryCodeList() {
        return \api\components\Utility::countryCodeList();
    }

    /**
     * @s
     * @param $id
     * @return array/object
     * @desc state list
     */
    public function actionStates($id) {
        $state = State::find()->where(['country_id' => $id])->orderBy('state_name ASC')->all();
        if ($state) {
            return $state;
        } else {
            return \api\components\Utility::apiError('201', 'invalid_state');
        }
    }

    /**
     * @s
     * @return array/object
     * @desc privileges
     */
    public function actionPrivileges() {
        $param = $this->requestParams;
        if ($param['type'] == 'both') {
            return \common\models\base\Privileges::find()->where("status='active'")->all();
        }
        return \common\models\base\Privileges::find()->where(['status' => 'active', "type" => $param['type']])->all();
    }

    /**
     * @s
     * @return array/object
     * @desc Clinic list
     */
    public function actionClinic() {
        $clinic = new \api\models\Clinics();
        $data = $this->requestParams;
        return $clinic->getClinic($data);
    }

    /**
     * @s
     * @return array/object
     * @desc speciality
     */
    public function actionSpeciality() {
        return Specialities::getAllSpeciality();
    }

    /**
     * @s
     * @return array/object
     * @desc user log
     */
    public function actionUserLog() {

        if (\yii::$app->user->identity->user_role === 'admin') {
            $data = $this->requestParams;
            return UserLog::getlogdetail($data);
        } else {
            return array();
        }
    }

    /**
     * @s
     * @return array/object
     * @desc Questionnaire
     */
    public function actionQuestionnaire() {
        //$data = $this->requestParams;
        return \api\models\Questionnaires::getQuestionnair();
    }

    /**
     * @s
     * @param type clinic id
     * @return list of doctors specialities
     * @desc Function for get doctors specialities that associated with same clinic
     */
    public function actionDoctorsSpecialities() {
        return \common\models\DoctorClinics::doctorsSpeciality($this->requestParams);
    }

    /**
     * @s
     * @param type clinic id
     * @return list of doctors medical license state
     * @desc Function for get doctors medical license state that associated with same clinic
     */
    public function actionLicenceStates() {
        return \common\models\DoctorClinics::doctorsLicenseStates($this->requestParams);
    }

    /**
     * @s
     * @param type clinic id
     * @return list of doctors medical license country
     * @desc Function for get doctors medical license country that associated with same clinic
     */
    public function actionLicenceCountries() {
        return \common\models\DoctorClinics::doctorsLicenseCountry($this->requestParams);
    }

    /**
     * @s
     * @param type clinic id
     * @return list of doctors specialities
     * @info Used for Api
     * @desc Function to get doctors specialities that are associated with same clinic
     */
    public function actionDoctorsSpecialitiesApi($id) {
        $post['id'] = $id;
        return \common\models\DoctorClinics::doctorsSpeciality($this->requestParams);
    }

    /**
     * @s
     * @param type clinic id
     * @return list of doctors medical license state
     * @info Used for Api
     * @desc Function to get doctors medical license state that are associated with same clinic
     */
    public function actionLicenceStatesApi($id) {
        $post['id'] = $id;
        return \common\models\DoctorClinics::doctorsLicenseStates($this->requestParams);
    }

    /**
     * @s
     * @return object
     * @desc Get clinic priviliges 
     */
    public function actionClinicPriviliges() {
        $user_id = \Yii::$app->user->id;
        $post = $this->requestParams;
        return $reuslt = UserPrivileges::getClinicPriviliges($user_id, $post);
    }

    /**
     * @s
     * @return array
     * @desc Get languages
     */
    public function actionLanguages() {
        return $languages = ['Arabic', 'Chinese', 'French', 'English', 'German', 'Hindi', 'Japanese', 'Portugese', 'Spanish', 'Other'];
    }

    /**
     * @s
     * @return array/object 
     * @desc Get Degrees
     */
    public function actionDegrees() {
        return $degrees = Utility::degrees();
    }

    /**
     * @return sql file 
     * @descH fun() will use to backup a db  
     */
    /* public function actionExportDb() {
      $cmd = 'mysqldump -u root -p careclix2 > D:\xampp\htdocs\careclixnew\api\web\uploads\careclix_'.date('m-d-Y').'.sql';

      $test = exec($cmd);

      echo ($test);
      } */

    /**
     *
     */
    public function actionSendSms() {
        $messageData['country_code'] = '91';
        $messageData['phone_number'] = '9630738974';
        $messageData['message'] = "Hi CareClix.";
        Utility::sentTwilioMessage($messageData);
    }

    /**
     * @descH fun() to get Emr list
     * @return array/object
     * @desc Emr list 
     */
    public function actionEmrList() {
        return \common\models\EmrList::allList();
    }

    /**
     *
     */
    public function actionGoldenPayStatus($id) {
        $stub = new PaymentGatewayGoldenpay('online-doctors', 'c318d396e3714e03aa55b1e37001ce79');
        $resp = $stub->getPaymentResult($id);
        print_r($resp);
        die;
    }

    /**
     * - get clinic list using query 
     */
    public function actionGetClinics() {
        $post = $this->requestParams;
        $post['pagination'] = true;
        return \api\models\Clinics::clinicListAssignTo($post);
    }

    /**
     * get subscriber relation
     */
    public function actionSubscriberRelation() {
        $language = Utility::getLanguage(\Yii::$app->language);
        if (!empty($language)) {
            $params['language_id'] = $language->id;
        } else {
            $params['language_id'] = 1;
        }
        return \common\models\eloquent\SubscriberRelation::queryAllRelations($params);
    }

    public function actionGetAppLinks() {
        $model = new AppUrls();
        return $model->clinicAppUrl($this->requestParams);
    }

    /**
     * @descH fun() to get language list
     * @return array/object
     * @desc Emr list 
     */
    public function actionLanguageList() {
        return \common\models\Languages::find()->orderBy('name ASC')->all();
    }

    /**
     * @descH fun() to get Emr list
     * @return array/object
     * @desc city list 
     */
    public function actionCityList() {
        return Cities::find()->all();
    }

    public function actionDoctorDegrees() {
        return \common\models\Degrees::getDegrees();
    }

    public function actionTitles() {
        return \common\models\DoctorsTitle::getTitles();
    }

    public function actionRadioloies() {
        return Radiology::getAllRadiologies();
    }

    public function actionLabTest() {
        return LabTest::getAllTests();
    }

    public function actionIcdCodes() {
//        error_reporting(0);
        $post = $this->requestParams;

        $defaults = array(
            CURLOPT_URL => 'https://clinicaltables.nlm.nih.gov/api/icd10cm/v3/search?sf=code,name&authenticity_token=&terms=' . $post['search'],
            CURLOPT_POST => false,
            CURLOPT_HEADER => false,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTP_VERSION => true,
            CURL_HTTP_VERSION_1_1 => true,
        );
        $curl = curl_init();
        curl_setopt_array($curl, $defaults);
        $curl_response = curl_exec($curl);
        // DUMP THE CURL-ERROR INFORMATION:
        
        curl_close($ch);
        if ($curl_response === false) {
           return json_encode(array('success'=>false,'data'=>[],'errors'=>[]));
        } 
        
        $json_objekat = json_decode($curl_response);        
        return $json_objekat;
    }

}
