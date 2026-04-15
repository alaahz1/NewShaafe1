<?php

namespace api\models;

use common\models\User;
use yii\base\InvalidParamException;
use yii\base\Model;
use Yii;

/**
 * Password reset form
 */
class ResetPasswordForm extends Model {

    public $password;
    public $confirm_password;
    public $password_reset_token;

    /**
     * @var \common\models\User
     */
    /**
     * Creates a form model given a token.
     *
     * @param  string                          $token
     * @param  array                           $config name-value pairs that will be used to initialize the object properties
     * @throws \yii\base\InvalidParamException if token is empty or not valid
     */

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['password', 'confirm_password','password_reset_token'], 'required'],
            [['password_reset_token'], 'tokenCheck'],
            [['confirm_password'], 'compare', 'compareAttribute' => 'password', 'message' => 'password do not match', 'operator' => '==', 'skipOnEmpty' => false],
        ];
    }

    public function tokenCheck() {
        $user = User::findByPasswordResetToken($this->password_reset_token);
        if(empty($user)) {
            $this->addError('password_reset_token', 'Invalid password reset token');
        }
    }

    /**
     * Resets password.
     *
     * @return boolean if password was reset.
     */
    public function resetPassword($token) {
        $user = User::findByPasswordResetToken($token);
        $user->setPassword($this->password);
        $user->removePasswordResetToken();
        return $user->save(false);
    }

    public static function verifyToken($token) {
        if (!empty($token) || is_string($token)) {
            $user = User::findByPasswordResetToken($token);
            if ($user) {
                return true;
            }
        }
    }

}
