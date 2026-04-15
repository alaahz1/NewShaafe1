<?php

namespace api\models;

use Yii;
use common\models\Clinic;
use common\models\ClinicSso;
use common\models\ClinicSsoToken;
use api\components\Utility; 


/**
 * 
 */
final class Sso {
    
    public static function getClinicSsoKeys(){
        $user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'clinic') {

            $clinic = Clinic::find()->byUserId($user_id)->one();
            if(isset($clinic['id'])){
                return ClinicSso::find()->byClinicId($clinic['id'])->one();
            }else{
                return Utility::apiError('201', 'invalid_params');                
            }
        } else {
            return Utility::apiError('422', 'invalid_user_access');
        } 
    }



   /**
     * @desc add new sso key for clinic
     * @return mixed|object 
     */
    public static function addNewSso($post){
        $user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'clinic') {

            $clinic = Clinic::find()->byUserId($user_id)->one();
            if(isset($clinic['id'])){
                #set public key
                $key = (isset($post['key']) && $post['key'] != '') ? $post['key'] : Yii::$app->security->generateRandomString(16);
                #set private key
                $secret = Yii::$app->security->generateRandomString(32);

                $model = new ClinicSso;
                $model->clinic_id = $clinic['id'];
                $model->key = $key;
                $model->secret = $model->setSecretKeyHash($secret);
                if($model->save()){
                    return ['clinic_id'=>$model->clinic_id,'key'=>$model->key,'secret'=>$secret];
                }else{
                    $model->secret = '';
                    return $model;
                }

            }else{
                return Utility::apiError('201', 'invalid_params');                
            }
        } else {
            return Utility::apiError('422', 'invalid_user_access');
        } 
    }

    /**
     * @desc 
     */
    public static function  verifySso($post){
        if( isset($post['key']) && isset($post['secret']) ){
            $clinicSso = ClinicSso::find()->byKey($post['key'])->one();
            if(isset($clinicSso['id'])){
                if( $post['secret']===$clinicSso->secret ){
                    # create a token
                    $ssoTokenModel = new ClinicSsoToken();
                    $ssoTokenModel->clinic_id = $clinicSso->clinic_id;
                    $ssoTokenModel->clinic_token = Yii::$app->security->generateRandomString(86);

                    $ssoTokenModel->save();
                    unset($ssoTokenModel['id']);
                    unset($ssoTokenModel['clinic_id']);
                    unset($ssoTokenModel['created_at']);
                    unset($ssoTokenModel['updated_at']);
                    return $ssoTokenModel;

                }else{
                    return Utility::apiError('422', 'invalid_user_access');
                }
            }else{
                return Utility::apiError('422', 'invalid_user_access');
            }
        }else{
            return Utility::apiError('201', 'invalid_params');
        }
    }


    
}
