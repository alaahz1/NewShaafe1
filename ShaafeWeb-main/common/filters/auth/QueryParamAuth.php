<?php

namespace common\filters\auth;

use yii;

class QueryParamAuth extends \yii\filters\auth\QueryParamAuth
{
    /**
     * accept POST, PUT, GET method for access token
     * @inheritdoc
     */
    public function authenticate($user, $request, $response)
    {
        $rawToken =(array) Yii::$app->request->getHeaders()->get('access_token');
//        $accessToken=false;
//        $queryStringToken = $request->get($this->tokenParam) ? $request->get($this->tokenParam) : $request->getBodyParam($this->tokenParam);
//        $accessToken = (array) Yii::$app->request->getHeaders()->get('Access-Token') ? $rawToken[0] : $queryStringToken;
       
        $tokenInfo=$request->getRawBody();
        if(!empty($tokenInfo)){

            $body=$request->getRawBody();
            $bodyData = json_decode($body, true);
            if(isset($bodyData['access_token'])){        
                $accessToken=$bodyData['access_token'];
            }
        }

        if($request->getQueryParam('access_token')){
            $accessToken=$request->getQueryParam('access_token');
        }
        
        if((array) Yii::$app->request->getHeaders()->get('access_token')){
             $accessToken = $rawToken[0];
        }
        
        if (!empty($accessToken) && is_string($accessToken)) 
        {
            
            $identity = $user->loginByAccessToken($accessToken, get_class($this));
             
            if($identity!==null)
            {      
                      return $identity;
                   
            }
         
        }
        if (!empty($accessToken))
        {
            $this->handleFailure($response);
        }
        
        return null;
    }
    
    public function handleFailure($response)
    {
        
       throw new \yii\web\UnauthorizedHttpException('Invalid Access Token.');
    }
    
    public function tokenExpired($msg)
    {
       
        throw new \yii\web\UnauthorizedHttpException($msg);

    }
    
    
    
    
} 