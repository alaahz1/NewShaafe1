<?php
namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use api\models\VersionSetting;


class VersionSettingController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => []
                    ],
        ]);
    }
    
    /**
     * list fo patient dependent
     */
    public function actionIndex() {
        $data = $this->requestParams;
       return VersionSetting::getVersionDetailList($data);
    }

    /**
     * add patient dependent
     */
    public function actionCreate(){
        $post = $this->requestParams;
        return VersionSetting::createVersionDetail($post);
    }

    /**
     * delete patient dependent 
     */
    public function actionDelete($id) {
        return VersionSetting::deleteVersionDetail($id);
    }

    /**
     * view patient dependent
     */
    public function actionView($id) {
        return VersionSetting::getVersionDetail($id);
    }

    /**
     * update patient dependent 
     */
    public function actionUpdate($id) {
        $post = $this->requestParams;
        return VersionSetting::updateVersionDetail($id,$post);
     }
     
    public function actionApitesting(){
            $curl = curl_init();

            curl_setopt_array($curl, array(
              CURLOPT_URL => "https://ohi-oauth.numerasocial.com/connect/token",
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => "",
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 30,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => "POST",
              CURLOPT_POSTFIELDS => "client_id=careclix-api&client_secret=74b44a20-e612-4f06-acb5-c8adf4232e23&grant_type=authorization_code&scope=bloodpressure%20activity%20openid%20offline_access&redirect_uri=https%253A%252F%252Fcareclix.codiant.com&code=c4b67e33b329c6a6844f5e82a3ce5ba0",
              CURLOPT_HTTPHEADER => array(
                "cache-control: no-cache",
                "content-type: application/x-www-form-urlencoded",
                "postman-token: affb11c7-2b6d-e1fd-ab61-584786114c94"
              ),
            ));

            $response = curl_exec($curl);
            $err = curl_error($curl);

            curl_close($curl);

            if ($err) {
              echo "cURL Error #:" . $err;
            } else {
              echo $response;
            }
    }
}
