<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use common\models\DoctorInviteEmail;
use common\models\User;
use common\models\PatientAppointmentInvitee;

class DoctorInviteEmailController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge( parent::behaviors(), [
                    'authenticator' => [
                        'except' => ['listing']
                    ],
        ]);
    }

    public function actionIndex() {
        $docUserId = \Yii::$app->user->id;
        //$result =  \api\models\DoctorsInviteEmail::getInviteEmailList($this->requestParams,$docId);
        $result = User::getInviteEmailList($this->requestParams, $docUserId);
        //$result = PatientAppointmentInvitee::getInviteEmailList($this->requestParams, $docUserId);
        return $result;
    }

    public function actionCreate() {
        $post = $this->requestParams;
        return $result = User::createDoctorInviteEmail($post);
        
        //$result = PatientAppointmentInvitee::createDoctorInviteEmail($post);
        if (!empty($result)) {
            //return $result;
            return true;
        } else {
            return false;
        }
    }

    public function actionDelete($id) {
        //return \api\models\DoctorsInviteEmail::deleteDoctorInviteEmail($id);
        return User::deleteDoctorInviteEmail($id);
       // return PatientAppointmentInvitee::deleteDoctorInviteEmail($id);
    }

    public function actionSaveInvitee() {
        $post = $this->requestParams;
        return PatientAppointmentInvitee::saveEmailInvitee($post);
    }
    
    /**
     * Check invitee email exists or not
     */
    public function actionCheckEmail() {
        $post = $this->requestParams;
        $docUserId = \Yii::$app->user->id;
        $userData = User::find()->where('email =:email and user_role =:user_role and created_by =:created_by', ['email' => $post['email'], 'user_role' => 'guest','created_by'=>$docUserId])->all();
        $exist = (count($userData)) ? true : false;
        return $exist;
    }

}
