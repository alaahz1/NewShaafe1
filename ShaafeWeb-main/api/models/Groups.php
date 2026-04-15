<?php

namespace api\models;

use Yii;

use api\components\Utility;

use common\models\Group;
use common\models\GroupPatient;
use common\models\Clinic;
use common\models\Patient;


final class Groups {

    public static function addNewGroup($data){

        $user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'clinic') {
            try {
                $clinic = Clinic::find()->byUserId($user_id)->one();
                $data['clinic_id'] = $clinic->id;
                $group = new Group;
                $group->load($data, '');
                $group->save();
                return $group;
            } catch (\Exception $e) {
                echo $e->__toString();
                die;
                return Utility::apiError('201', 'invalid_params');
            }
        } else {
            # if logged in user is not clinic 
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    public static function getGroup($id){
        $user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'clinic') {
            try {
                $clinic = Clinic::find()->byUserId($user_id)->one();
                $group = Group::find()->byId($id)->byClinicId($clinic->id)->one();
                return $group;
            } catch (\Exception $e) {
                return Utility::apiError('201', 'invalid_params');
            }
        } else {
            # if logged in user is not clinic 
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    public static function updateGroup($id, $data){

        $user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'clinic') {
            try {
                $clinic = Clinic::find()->byUserId($user_id)->one();
                $group = Group::find()->byId($id)->byClinicId($clinic->id)->one();
                $group->load($data, '');
                $group->save();
                return $group;
            } catch (\Exception $e) {
                return Utility::apiError('201', 'invalid_params');
            }
        } else {
            # if logged in user is not clinic 
            return Utility::apiError('403', 'invalid_user_access');
        }
    }


    public static function getListClinicGroup($data){
        $user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'clinic') {
            try {

                $clinic = Clinic::find()->byUserId($user_id)->one();
                $data['clinic_id'] = $clinic->id;
                $data['pagination'] = true;
                return \common\models\eloquent\Group::queryAllGroupClinic($data);
            } catch (\Exception $e) {
                return $e->getMessage();
                return Utility::apiError('201', 'invalid_params');
            }
        } else {
            # if logged in user is not clinic 
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    public static function getListPatientByGroup($data){
        if(isset($data['group_id'])){
            $user_id = yii::$app->user->id;
            if (\yii::$app->user->identity->user_role == 'clinic') {
                try {
                    $data['pagination'] = true;
                    return \common\models\eloquent\Group::queryAllPatientByGroup($data);
                } catch (\Exception $e) {
                    return $e->__toString();
                    return Utility::apiError('201', 'invalid_params');
                }
            } else {
                # if logged in user is not clinic 
                return Utility::apiError('403', 'invalid_user_access');
            }
        }else{
            
            return Utility::apiError('201', 'invalid_params');
        }
    }

    public static function addPatientIntoGrooup(Group $group, $data){

        $connection = Yii::$app->db;
        $transaction = $connection->beginTransaction();
        $patientIds = preg_split("/[,]+/", $data['patient_ids']);

        $patients = Patient::find()->byIdIn($patientIds)->all();


        $batch =  [];

        $i = 0;
        foreach ($patients as $patient) {
            if($patient->clinic_id == $clinic->id){
                $batch[$i] = [$group->id, $patient->id, Utility::getCurrentTimeZone('UTC'), Utility::getCurrentTimeZone('UTC')] ;
                $i++;
            }
        }
       
        if(!empty($batch)){
            $res = $connection->createCommand()
            ->batchInsert('group_patient', ['group_id','patient_id', 'created_at','updated_at'], $batch)
            ->execute();
        }

        
    }

    public static function getListPatientByGroupAndNoGroup($data){
        if(isset($data['group_id'])){
            $user_id = yii::$app->user->id;
            if (\yii::$app->user->identity->user_role == 'clinic') {
                try {
                    $clinic = Clinic::find()->byUserId($user_id)->one();
                    $data['clinic_id'] = $clinic->id;
                    $data['pagination'] = true;
                    return \common\models\eloquent\Group::queryAllPatientByClinicByGroupAndNoGroup($data);
                } catch (\Exception $e) {
                    return $e->__toString();
                    return Utility::apiError('201', 'invalid_params');
                }
            } else {
                # if logged in user is not clinic 
                return Utility::apiError('403', 'invalid_user_access');
            }
        }else{
            
            return Utility::apiError('201', 'invalid_params');
        }
    }

    public static function addRemovePatientGroup($data){
        if(isset($data['group_id'])){

            $user_id = yii::$app->user->id;
            if (\yii::$app->user->identity->user_role == 'clinic') {

                try {
                    $clinic = Clinic::find()->byUserId($user_id)->one();
                    $group = Group::find()->byId($data['group_id'])->byClinicId($clinic->id)->one();

                    if(isset($group['id'])){

                        # remove uncheked ids
                        if(isset($data['un_checked_patient_ids']) &&!empty($data['un_checked_patient_ids'])){
                            self::removePatientFromGroup($clinic, $group, $data['un_checked_patient_ids']);
                        }                       

                        # add checked ids
                        self::addPatientFromGroup($clinic, $group, $data['checked_patient_ids']);

                        return $group;
                    }else{
                        return Utility::apiError('201', 'invalid_params');
                    }

                } catch (\Exception $e) {
                    return $e->__toString();
                    return Utility::apiError('201', 'invalid_params');
                }
            } else {
                # if logged in user is not clinic 
                return Utility::apiError('403', 'invalid_user_access');
            }
        }else{
            
            return Utility::apiError('201', 'invalid_params');
        }
    }

    public static function removePatientFromGroup(Clinic $clinic, Group $group, $patientIds) {
        try{
            

            $patientIds = preg_split("/[,]+/", $patientIds);
            $patients = Patient::find()->byIdIn($patientIds)->byClinicId($clinic->id)->all();

            $batch =  [];
            $i = 0;
            foreach ($patients as $patient) {
                $batch[$i] = $patient->id;
                $i++;
            }


            if(!empty($batch)){

                $connection = Yii::$app->db;
                $connection->createCommand()
                ->delete('group_patient', ['patient_id' => $batch,'group_id'=>$group->id]) //->getRawSql();
                ->execute();
            }
            return true;
        }catch(\Exception $e){
            echo  $e->__toString();
            return false;
        }
    }

    public static function addPatientFromGroup(Clinic $clinic, Group $group, $patientIds) {
        try{
            

            $alreadyAddedPatient = \common\models\eloquent\Group::queryAllPatientIdsOfGroup(['patient_ids'=>$patientIds]);

            $needToAddPatient = preg_split("/[,]+/", $patientIds);

            $ramainPatientToInsert = (array_diff($needToAddPatient, $alreadyAddedPatient));

            $patients = Patient::find()->byIdIn($ramainPatientToInsert)->byClinicId($clinic->id)->all();

            if(!empty($patients)){
                $batch =  [];
                $i = 0;
                foreach ($patients as $patient) {
                    $batch[$i] = [$group->id, $patient->id, Utility::getCurrentTimeZone('UTC'), Utility::getCurrentTimeZone('UTC')];
                    $i++;
                }

                $connection = Yii::$app->db;
                $connection->createCommand()
                ->batchInsert('group_patient', ['group_id','patient_id', 'created_at','updated_at'], $batch)
                ->execute();
            }
            return true;
        }catch(\Exception $e){
            echo  $e->__toString();
            return false;
        }
    }
    
    public static function patientGroupDetail($params){
        if(isset($params['patient_id'])){
            $groupDetail = \common\models\eloquent\GroupPatient::queryOneGroupDetailsByPatientId($params['patient_id']);
            if(!empty($groupDetail)){
                return $groupDetail;
            }
            return false;
        }
        return false;
    }

    public static function getGroupList($data){
        $user_id = yii::$app->user->id;
        $data['pagination'] = true;
        if (\yii::$app->user->identity->user_role == 'admin') {
            return \common\models\eloquent\Group::queryAllGroupList($data);
        }else if(\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler'){
            
            return \common\models\eloquent\Group::queryAllGroupList($data);

        }else if(\yii::$app->user->identity->user_role == 'clinic'){
            return \common\models\eloquent\Group::queryAllGroupList($data);
            
        } else {
            # if logged in user is not clinic 
            return Utility::apiError('403', 'invalid_user_access');
        }
        
    }


    
}
