<?php

namespace api\components;

use Yii;
use api\models\Clinics;
use api\components\Utility;
use \Exception;

/**
 * Description of QueryParamAuth
 *
 * @author hp
 */
class QueryParamAuth extends \yii\filters\auth\QueryParamAuth {

    public $clinicKey = 'clinic-key';

    public function authenticate($user, $request, $response) {
        
        
        $accessToken = '';
        $clinicKey = ''; 
        
        try {            
        if (empty($accessToken)) {
            if (\Yii::$app->request->headers->get($this->tokenParam)) {
                $accessToken = Yii::$app->request->headers->get($this->tokenParam);
            }
            
        }
        
        if (\Yii::$app->request->headers->get($this->clinicKey))
            $clinicKey = Yii::$app->request->headers->get($this->clinicKey);

//        if ($request->get($this->clinicKey))
//            $clinicKey = $request->get($this->clinicKey);
//        if($request->getBodyParams($this->clinicKey))
//            $clinicKey = $request->getBodyParams($this->clinicKey);


        if (!empty($clinicKey)) {
            $identity = $user->loginByClinicKey($clinicKey, get_class($this));
            if ($identity !== null) {
                return $identity;
            }
        }



        if (empty($accessToken)) {
            $accessToken = $request->get($this->tokenParam) ? $request->get($this->tokenParam) : $request->getBodyParams($this->tokenParam);
        }

        if (is_string($accessToken)) {

            $verify = \common\models\JwtAuth::verifyJwt($accessToken);
            if($verify){
                $identity = $user->loginByAccessToken($accessToken, get_class($this));
                if ($identity !== null) {
                    return $identity;
                } 
            }
        }
        if($accessToken !== null){
                //$this->error->field='clinic-key';
                $this->handleFailure($response);
        }
        return null;
        
        
        } catch (Exception $exc) {
             return null;
        }
        
    }

    

}
