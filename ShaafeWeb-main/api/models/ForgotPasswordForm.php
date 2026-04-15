<?php

namespace api\models;

use Yii;
use yii\base\Model;
use api\components\Utility;
use common\models\User;

/**
 * Description of ForgotPasswordForm
 *
 * @author hp
 */
class ForgotPasswordForm extends Model {

    public $email;
    public $username;
    private $_user;

    public function rules() {
        return [
            [['email'], 'required'],
            [['email'], 'email'],
            [['email'], 'safe'],
        ];
    }

    public function forgotPassword() {
        if ($this->validate()) {
            $user = $this->getUser();
            if ($user === null) {
                $this->addError('email', 'Email not found');
            } else {
                $user->generatePasswordResetToken();
                $user->save(false);
                return $user;
            }
            return false;
        } else {
            return false;
        }
    }
    
     public function setNewPassword($model,$newPassword) {
         $model->setPassword($newPassword);
         $model->save(false);
    }

    public function getUser() {
        if ($this->_user === null) {
            // $this->_user = User::find()->where(['email' => $this->email,])->one();
            $this->_user = User::find()
                ->where(
                    'email=:email and user_role!=:user_role and user_role!=:user_role_chat',
                    ['email' => $this->email, 'user_role' => 'guest', 'user_role_chat' => 'chat_guest']
                )->one();
        }
        return $this->_user;
    }
}
