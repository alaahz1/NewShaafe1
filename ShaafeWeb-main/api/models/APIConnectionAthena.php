<?php

namespace api\models;

use Yii;
use yii\base\Model;
use common\models\PatientEmrLog;
use common\models\AthenaPatient;

/**
 * @author Sudhir Pandey <sudhirp@neuronsolutions.com>
 * @desc class use to connect with athena  
 */
class APIConnectionAthena extends Model {

    private $version;
    private $key;
    private $secret;
    private $practiceid;
    private $baseurl;
    private $authurl;
    private $token = 0;
    private $refresh_token = 0;

    /**
     * @author Amir Ansari <amira@neuronsolutions.com>
     * @param $version, $key, $secret, $practiceid
     * @desc function use to set the private property and call authenticate method  
     */
    public function __construct($version='preview1', $key='5g8p9auqw7832dy2kdv3k3pc', $secret='Mja3wKH5AaBKYjE', $practiceid=195900) {
        $this->version = $version;
        $this->key = $key;
        $this->secret = $secret;
        $this->practiceid = $practiceid;
        $this->baseurl = 'https://api.athenahealth.com/' . $this->version;
        
        $auth_prefixes = array(
            'v1' => 'oauth/token',
            'preview1' => 'oauthpreview/token',
            'openpreview1' => 'ouathopenpreview/token',
        );
        // $this->authurl = 'https://api.athenahealth.com/' . $auth_prefixes[$this->version];
        $this->authurl = "https://developer.athenahealth.com/io-docs/getoauth2accesstoken?apiId=784&auth_flow=client_cred&client_id=$this->key&client_secret=$this->secret";
        
        $this->authenticate();
    }
    
    /**
     * @author Amir Ansari <amira@neuronsolutions.com>
     * @desc function use to authenticate athena user   
     */
    private function authenticate() {
        # This method is for internal use.  It performs the authentication process by following the
        # steps of basic authentication.  The URL to authenticate to is determined by the version of
        # the API specified at construction.
        $url = $this->authurl;
        $parameters = array('grant_type' => 'client_credentials');
        $header = array(
            "cache-control: no-cache",
            "content-type: application/x-www-form-urlencoded",
          );
        
        $authorization = $this->callApiPost($url, $parameters, $header);    
        
        if($authorization['success']){
            if($authorization['data']['success']){
                $authObj = $authorization['data']['result'];
                $this->token = $authObj['access_token'];
                $this->refresh_token = $authObj['refresh_token'];
            }
        }

    }

    /**
    * @author Amir Ansari <amira@neuronsolutions.com>
    * @param $url,$postFields,$header
    * @return array
    * @desc function use to athena api using curl  
    */
    public function callApiPost($url,$postFields,$header){
        
        $curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => $url,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "POST",
          CURLOPT_POSTFIELDS => $postFields,
          CURLOPT_HTTPHEADER => $header, 
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            return ['success'=>false,'error'=>$err];
        } else {
            return ['success'=>true,'data'=>json_decode($response,true)];
        }
        
    }

    /**
    * @author Amir Ansari <amira@neuronsolutions.com>
    * @param $data -> object ,$post -> posted data array 
    * @desc function use to make payload to call callApiPost and keep the returned data in athena _patient     
    */
    public function registerAthenaSystem($data,$post){

        $header = array(
            "Content-Type: application/x-www-form-urlencoded",
            "Authorization: Bearer ". $this->token,
          );
        $url = $this->baseurl. '/' . $this->practiceid . '/patients' ;
       

        $patientUser = $data->user;
        $patientUserAdd = $patientUser->userAddresses;

        $patient_info = array( 
            'lastname' => $patientUser->last_name,
            'firstname' => $patientUser->first_name,
            'address1' => !empty($patientUserAdd)?($patientUserAdd[0]->street!=''?$patientUserAdd[0]->street:'Address1'):'Address1',
            'city' => !empty($patientUserAdd)?$patientUserAdd[0]->city:'',
            'departmentid' => 1,
            'dob' => date('m/d/Y',strtotime($patientUser->date_of_birth)),//'6/18/1987',
            'language6392code' => 'declined',
            'maritalstatus' => 'S',
            'race' => 'declined',
            'sex' => ($patientUser->gender=='M')?'M':'F',
            // 'ssn' => '*****1234',
            'zip' => !empty($patientUserAdd)?$patientUserAdd[0]->zipcode:'',
            'email' => $patientUser->email,
        );

        // print_r($patient_info);

        $result = $this->callApiPost($url,http_build_query($patient_info),$header);

        $athenaModel = new AthenaPatient();
        $athenaModel->user_id = $patientUser->id;
        $athenaModel->response = json_encode($result['data']);
        if($result['success']){
            if(isset($result['data'][0]['patientid'])){
                $athenaModel->athena_patient_id = $result['data'][0]['patientid'];
            }   
        }
        $athenaModel->save();
        // print_r($result);

    }
    








}
