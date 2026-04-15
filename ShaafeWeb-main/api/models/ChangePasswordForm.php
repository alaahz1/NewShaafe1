<?php

namespace api\models;

use Yii;
use yii\base\Model;
use api\models\User;

/**
 * Description of ChangePasswordForm
 *
 * @author hp
 */
class ChangePasswordForm extends Model {

    public $current_password;
    public $new_password;
    public $confirm_password;

    public function rules() {
        return [
            [['current_password', 'new_password','confirm_password'], 'required'],
            [['new_password'], 'string', 'min' => 6, 'max' => 15],
            [['confirm_password'], 'string', 'min' => 6, 'max' => 15],
            [['confirm_password'], 'compare', 'compareAttribute' => 'new_password', 'message' => 'password do not match', 'operator' => '==', 'skipOnEmpty' => false],
            [['current_password', 'new_password','confirm_password'], 'safe'],
        ];
    }

    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @return Object/boolean
     * @desc function use to change user password  
     * @call AccountController/actionChangePassword , 
     */
    public function changePassword() {
        if ($this->validate()) {
            $user = $this->getUser();
            if ($user === null) {
                $this->addError('error', 'User not found');
            } else {
                if ($user->validatePassword($this->current_password)) {
                    $user->setPassword($this->new_password);
                    $user->save(false);
                    return $user;
                } else {
                    $this->addError('new_password', 'Current Password Invalid ');
                }
            }
            return false;
        } else {
            return false;
        }
    }

    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @return Object
     * @desc function use to get user identity  
     * @call self/changePassword , 
     */
    public function getUser() {
        return Yii::$app->user->identity;
    }

}
