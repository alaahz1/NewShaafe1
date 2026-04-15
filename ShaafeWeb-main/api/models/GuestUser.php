<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
use api\components\Utility;
use api\components\QueryParamAuth;
use common\models\User;
use api\models\Appointment;
use common\models\PatientAppointmentInvitee;

class GuestUser extends User {
    
    public static function getAppointmentDetail($param) {
        $data=array();
        $auth = new QueryParamAuth();        
        if(isset($param['email'])){
            $appointment = Appointment::getAppointmentByCode($param['code']);
            $guestUser = User::find()->byUserEmail($param['email'])->byType('guest')->one();
            if(!empty($guestUser)){
                $detail = PatientAppointmentInvitee::find()->byAppointmentId($appointment['id'])->byInviteId($guestUser['id'])->one();
                if(empty($detail)){
                    $auth->handleFailure($data);
                }
                $data['appointment'] = $appointment;
                $data['doctor']=$appointment->doctor;
                $data['patient']=$appointment->patient;
                $data['patient']['user_id']=$data['patient']->user;                
                $data['doctor']['user_id']=$data['doctor']->user;
                $data['guestUser'] = $guestUser;
                $data['inviteeNumber'] = $detail['invitee_number'];
                return $data;
            }else{
                $auth->handleFailure($data);
            }            
        }else{
            $auth->handleFailure($data);
        }
    }
    
    public static function getGuestDetail($param) {
        $data=array();
        if(isset($param['id'])){
            $guestUser = User::find()->byId($param['id'])->one();
            if(!empty($guestUser)){
                if($guestUser['user_role'] == 'guest'){
                    return $guestUser;
                }else{
                    return $data;
                }
            }else{
                return $data;
            }            
        }else{
            return $data;
        }
    }

    

}
