<?php
namespace common\models;

use Yii;
use yii\base\Model;

use common\models\BlockUsers;
use common\models\InvalidLoginAttempts;
use api\components\Utility;
use common\models\Doctor;
/**
 * Login form
 */
class LoginForm extends Model
{
    public $email;
    public $username;
    public $password;
    public $role;
    public $rememberMe = true;
    public $access_token;
    private $_user;


    const ROLE_PATIENT = 'patient';
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            // username and password are both required
            [['username', 'password'], 'required'],
            //[['email'],'email'],
            // rememberMe must be a boolean value
            ['rememberMe', 'boolean'],
            // password is validated by validatePassword()
            ['password', 'validatePassword'],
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
            

            if( $user && BlockUsers::checkBlocked($user->id)){
                 $this->addError($attribute,Yii::t('api/error','Profile Blocked Temporarily.'));
            }elseif (!$user || !$user->validatePassword($this->password)) { 

                if($user && InvalidLoginAttempts::checkLimit($user->id) >= 3){
                   BlockUsers::DoBlock($user->id);
                   $this->addError($attribute,Yii::t('api/error','Profile Blocked Temporarily.'));
                }else{
                    $this->addError($attribute, Yii::t('api/error','Incorrect Username or Password.'));
                }             
            } elseif(!$this->checkPatientUserActivation()){
                 $this->addError($attribute, Yii::t('api/error','Your account is terminated.'));
            } 
            elseif ($user && $user->status == 'inactive') {
                $this->addError($attribute,Yii::t('api/error','Your account is inactive.'));                
            }
            elseif(!$this->checkDoctorHasClinic()){
                 $this->addError($attribute, Yii::t('api/error','Please contact admin to assing clinic.'));
            } else{
                Self::unblockUser($user->id);
            }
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
            return Yii::$app->user->login($this->getUser(), $this->rememberMe ? 3600 * 24 * 30 : 0);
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
    
     protected function checkDoctorHasClinic(){
         
        if ($this->_user !== null && $this->_user->user_role == 'doctor') {
            $user_id = $this->_user->id;
            $doctor = Doctor::find()->byUserId($user_id)->one();
            if(isset($doctor->id)){
                $doctorClinic = DoctorClinics::find()->findByDoctorId($doctor->id)->byStatus('active')->all();
                if(count($doctorClinic) > 0){
                    return true;
                }else{
                    return false;
                }                
            }            
        }else{
            return true;
        }
            
    }

    /**
     * Find out patient account is activated/terminated
     *
     * @return Boolean
     */
    protected function checkPatientUserActivation(){
        if ($this->_user !== null && $this->_user->user_role == self::ROLE_PATIENT) {
            $currentDate =  new \DateTime(date('Y-m-d')); 

            if($this->_user->activation_date != null && $this->_user->termination_date != null){
                $activationDate = new \DateTime($this->_user->activation_date);
                $terminationDate = new \DateTime($this->_user->termination_date);
                $interval1 = $activationDate->diff($currentDate);
                $interval2 = $terminationDate->diff($currentDate);

                if($interval1->format('%R%a')>=0 &&  $interval2->format('%R%a')<0){
                    return true;
                }else{
                    return false;
                }
            }else if($this->_user->activation_date != null && $this->_user->termination_date == null){
                $activationDate = new \DateTime($this->_user->activation_date);
                $interval1 = $activationDate->diff($currentDate);
                
                if($interval1->format('%R%a')>=0){
                    return true;
                }else{
                    return false;
                }
            }else if($this->_user->activation_date == null && $this->_user->termination_date != null){
                $terminationDate = new \DateTime($this->_user->termination_date);
                $interval2 = $terminationDate->diff($currentDate);
                
                if($interval2->format('%R%a')<0){
                    return true;
                }else{
                    return false;
                }
            }else{
                return true;
            }
        }else{
            return true;
        }
    }


    public static function unblockUser($user_id){
        InvalidLoginAttempts::deleteAll('user_id = :user_id',['user_id'=>$user_id]);
        BlockUsers::deleteAll('user_id = :user_id',['user_id'=>$user_id]);
    }

}
