<?php

namespace api\components;

use Yii;
use api\components\QueryParamAuth;
use api\components\Utility;
use api\models\Clinics;


/**
 * Site controller
 */
class Controller extends \yii\rest\Controller {

    /**
     * @inheritdoc
     */
    
    public $requestParams;
    public $requestFormData;
    public $userId=null;
    public $clinicId=null;
    
    public function behaviors() {
        return [
            'authenticator' => [
                'class' => QueryParamAuth::className(),
                'tokenParam' => 'access-token',
                'clinicKey' => 'clinic-key'
            ],
            [
                'class' => \api\components\LanguageBehavior::className(),
                'localeKey' => 'language'
            ]          
        ];
    }
    
    public function init()
    {
        try {
            $this->userId=Utility::getUserId();
            if(Yii::$app->request->get())
                $this->requestParams=Yii::$app->request->get();
            if(Yii::$app->request->getRawBody())
                $this->requestParams=json_decode(Yii::$app->request->getRawBody(),true);      
      
            if(Yii::$app->request->getBodyParams()){
                $this->requestFormData = Yii::$app->request->getBodyParams();
            }
            
            if(Yii::$app->request->headers->get('clinic-key')) {
                $clinicKey = Yii::$app->request->headers->get('clinic-key');
                $clinic = Clinics::find()->byClinicKey($clinicKey)->one();
                    if(isset($clinic->id)){
                    $this->clinicId=$clinic->id;
                    }else{
                        return FALSE;
            }
                }
       
        } catch (Exception $e) {
            return false;
        }
    }
    

}
