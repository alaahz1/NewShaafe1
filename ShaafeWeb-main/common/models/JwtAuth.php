<?php

namespace common\models;

use Yii;
use \Firebase\JWT\JWT;

/**
 * JWTAuth class set of method to handle jwt token
 */
class JwtAuth extends \yii\base\Model {
            

    /**
     * used to create JWT token
     */
    public static function createJwt($token){
        try {
            $jwt = JWT::encode($token, \yii::$app->params['jwt_secret_key']);
            return $jwt;
        }catch (\Exception $e) {
            throw new \Exception("Token Not Created", 1);
        }
    }
    
    /**
     * used to verify jwt token
     */
    public static function verifyJwt($jwt){
        
        try {
            $decoded = JWT::decode($jwt, \yii::$app->params['jwt_secret_key'], array(\yii::$app->params['jwt_algo']));
            if($decoded){
                return true;
            }else{
                return false;
            }
        } catch (\Exception $e) {
            // echo 'Invalid token';

            throw new \Exception("Invalid Token", 1);
            
        }
    }
    
}
