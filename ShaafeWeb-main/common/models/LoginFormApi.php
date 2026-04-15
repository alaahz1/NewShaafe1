<?php
namespace common\models;

use Yii;
use yii\base\Model;


/**
 * Login form
 */
class LoginFormApi extends Model
{
    public $email;
    public $username;
    public $password;
    public $role;
    public $rememberMe = true;
    public $access_token;
    public $auth_key;
    private $_user;


    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            // username and password are both required
            [['username', 'auth_key'], 'required'],
//            [['email'],'email'],
            // rememberMe must be a boolean value
//            ['rememberMe', 'boolean'],
            // password is validated by validatePassword()
//            ['password', 'validatePassword'],
            [['auth_key'],'validateAuthKey'],
//            [['email'],'validateEmail'],
        ];
    }

    public function fields() {
        return ArrayHelper::merge(
                        parent::fields(), [
                    'access_token' => function($model) {
                        return $this->getUserImage($model);
                    }
        ]);
    }
    
    /**
     * Validates the password.
     * This method serves as the inline validation for password.
     *
     * @param string $attribute the attribute currently being validated
     * @param array $params the additional name-value pairs given in the rule
     */
    public function validatePassword($attribute, $params)
    {
       
        if (!$this->hasErrors()) {
           
            $user = $this->getUser();
            
            if (!$user || !$user->validatePassword($this->password)) {               
                $this->addError($attribute, 'Incorrect username or password.');
            } elseif ($user && $user->status == 'inactive') {
                $this->addError($attribute, 'Your account is inactive.');
            }
//            elseif($user->user_role !=$this->role){
//                $this->addError($attribute, 'Incorrect username or password.');
//            }
        }
    }
    
    public function validateEmail($attribute, $params)
    {
       
        if (!$this->hasErrors()) {
           
            $user = $this->getUserByEmail();
            if (!$user) {               
                $this->addError($attribute, 'Incorrect email.');
            } elseif ($user && $user->status == 'inactive') {
                $this->addError($attribute, 'Your account is inactive.');
            }
//            elseif($user->user_role !=$this->role){
//                $this->addError($attribute, 'Incorrect username or password.');
//            }
        }
    }
    
    
    public function validateAuthKey($attribute, $params)
    {
       
        if (!$this->hasErrors()) {
           
            $user = $this->getUserByAuthKey();
            if (!$user) {               
                $this->addError($attribute, 'Incorrect username or token.');
            } elseif ($user && $user->status == 'inactive') {
                $this->addError($attribute, 'Your account is inactive.');
            }
//            elseif($user->user_role !=$this->role){
//                $this->addError($attribute, 'Incorrect username or password.');
//            }
        }
    }
    
    public function getUserdetail(){
        if ($this->_user === null) {
            $this->_user = User::find()->byUserName($this->username)->One(); 
        }

        return $this->_user;
    }

    /**
     * Logs in a user using the provided username and password.
     *
     * @return boolean whether the user is logged in successfully
     */
    public function login()
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getUserByEmail(), $this->rememberMe ? 3600 * 24 * 30 : 0);
        } else {
            return false;
        }
    }

    /**
     * Finds user by [[username]]
     *
     * @return User|null
     */
    protected function getUser()
    {
        if ($this->_user === null) {
//            $this->_user = User::find()->byUserEmail($this->email)->One();
//            if($this->_user=== null){
                $this->_user = User::find()->byUserName($this->username)->One();
//            }
            
        }

        return $this->_user;
    }
    
    protected function getUserByEmail()
    {
        if ($this->_user === null) {
                $this->_user = User::find()->byUserEmail($this->email)->One();
        }

        return $this->_user;
    }
    
    protected function getUserByAuthKey()
    {
        if ($this->_user === null) {
                $user = User::find()->byUserName($this->username)->One();
                if(isset($user->id)){
                    if($user->auth_key == $this->auth_key){
                        $this->_user=$user;
                    }
                }else{
                    return FALSE;
                }
        }

        return $this->_user;
    }
}
