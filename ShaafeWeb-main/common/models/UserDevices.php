<?php


namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use common\models\JwtAuth;
use common\models\Languages;

class UserDevices extends base\UserDevices
{
   
    public function behaviors() {
        return [
            [
                'class' => TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new Expression('NOW()'),
            ],
        ];
    }
     public static function find()
    {
        return new query\UserDevicesQuery(get_called_class());
    }
    public function addUserDevice($user_id,$post){
        
        if(isset($post['device_id'])) {
            $device = self::findUserByAttr(['device_id'=>$post['device_id']]);
            if(!empty($device)) {
                self::deleteDeviceData(['device_id'=>$post['device_id']]); 
            }
        }
        //$this->load($post,'');  
        $this->attributes = $post;
        $this->user_id = $user_id;
        $this->is_loggedin = 1;
        $this->timezone = 'UTC';
        if(isset($post['timezone']) && !empty($post['timezone'])){
            $this->timezone = $post['timezone'];
        }
        $user_lang = Yii::$app->request->headers->get('language')? Yii::$app->request->headers->get('language'):'en';
        $lang = Languages::find()->byLanguageCode($user_lang)->one();
        if(isset($lang->id) && $lang->id!=''){
          $this->language_id = $lang->id;
        } 
        $this->generateAccessToken($post);
        if($this->save(false)) {
                return $this;
        }else{
            return $this;
        } 
        
        
         
    }
    
   
    
    public static function deleteDeviceData($attr)
    {
        return self::deleteAll($attr);
    }
    
    public static function findUserByAttr($attr) 
    {
         return self::find()->where($attr)->one();
    }
    
    /**
     * generate jwt access token
     */
    public function generateAccessToken($post,$userData='')
    {
        try{
            if($userData !=''){
                $user = $userData;                
            }else{
                $user = $this->user;
            }            
            $payload['id'] = $user->id;
            $payload['user_role'] = $user->user_role;
            $payload['first_name'] = $user->first_name;
            $payload['last_name'] = $user->last_name;
            $payload['gender'] = $user->gender;
            $payload['device_type'] = isset($post['device_type'])?$post['device_type']:'';

            $token = [
                'user' => $payload,
                'iat' => time(),
                'exp' => strtotime('+1 day', time())
            ];
            # set token expire time 60 day when device type available (ios,android)
            if($payload['device_type'] != ''){
                $token['exp'] = strtotime('+60 day', time());
            }

            $this->access_token = JwtAuth::createJwt($token);
        }catch(\Exception $e){
            throw new \Exception("Error Generate JWT", 1);
            
        }
    }

    public  function changeLanguage($params){
        try{
            $access_token = Yii::$app->request->headers->get('access-token');
            $language = $params['language']?$params['language']:'en';
            $lang = Languages::find()->byLanguageCode($language)->one();
            $model = self::find()->byAccessToken($access_token)->byUserId( Yii::$app->user->id)->one();
            $model->language_id = (isset($lang->id))? $lang->id : 1;
            if($model->save(false)) {
                return true;
            }else{
                return false;
            }
        }catch(\Exception $e){
            return $e->getMessage();            
        }
    }
}
