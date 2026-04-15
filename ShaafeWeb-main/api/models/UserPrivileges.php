<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use api\components\Utility;
use common\models\Privileges;
use common\models\Patient;
use common\models\UserPrivileges as CommonUserPrivileges;

/**
 * user privileges
 */
final class UserPrivileges {

    /**
     * to get patient privileges and urls
     */
    public static function getPatientPrivileges(){
        
        $user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'patient') {
            try{
                $tmpData = [];
                $patient = Patient::find()->byUserId($user_id)->one();
                $clinic = $patient->clinic;
                $privileges = CommonUserPrivileges::find()
                                ->select('user_privileges.user_id,user_privileges.privilege_id,privileges.name')
                                ->where(['user_id' => $clinic->user_id])
                                ->join('JOIN', 'privileges', 'privileges.id = user_privileges.privilege_id')
                                ->andWhere('privileges.type = :type', ['type' => 'patient'])
                                ->all();
                foreach ($privileges as $key => $value) {
                    $tmpData[$key]['privilege_id'] = $value->privilege_id;
                    $tmpData[$key]['name'] = $value->name;
                    if($value->name == 'CC Home'){
                        $tmpData[$key]['url'] =  'https://home.careclix.com/en/user/login';
                    }
                }
                return  $tmpData;               
                
            }catch(\Exception $e){
                return $e->__toString();
                // return Utility::apiError('201', 'invalid_params');
            }
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
        
    }    

}
