<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
use common\models\PatientPortal;
use common\models\PatientAppointment;
use common\models\Patient;
use common\models\Clinic;
use api\components\Utility;
use common\models\PatientAppointmentDischarge;
use common\models\ClinicAdmin;

class Portal extends PatientPortal {

    public $file_path;

    /**
     * add new discharge summary
     * @param type $post
     * @return PatientPortal|boolean
     */
    public static function AddPatientPortal($post) {

        $model = new PatientPortal();
        $model->setScenario('insert');
        $model->original_name = (isset($_FILES['filename']['name'])) ? $_FILES['filename']['name'] : '';
        $model->created_by = Yii::$app->user->id;
        if ($model->save()) {
            return true;
        } else {
            return $model;
        }
    }


    /**
     * add new discharge summary for clinic
     * @param type $post
     * @return PatientPortal|boolean
     */
    public static function addClinicPatientPortal($post) {

        $clinic = Clinic::find()->byId($post['clinic_id'])->one();
        if(!empty($clinic)){
            $model = new PatientPortal();
            $model->setScenario('insert');
            $model->original_name = (isset($_FILES['filename']['name'])) ? $_FILES['filename']['name'] : '';
            $model->created_by = $clinic->user_id;
            if ($model->save()) {
                return true;
            } else {
                return $model;
            }
        }else{
            return Utility::apiError(201, 'clinic_not_found');
        }

    }

    /**
     * get all discharge summary list
     * @param type $data
     * @return type
     */
    public static function getPatientPortalList($data) {

        $pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
        $userRole = yii::$app->user->identity->user_role;
        $user_id = yii::$app->user->id;

        if($userRole == 'clinic_admin'){
        $clinicAdmin = ClinicAdmin::find()->where(['user_id'=>$user_id])->one();
        $allClinicAdmin = ClinicAdmin::find()->where(['clinic_id'=>$clinicAdmin->clinic_id])->andWhere('user_id !=:user_id', ['user_id' => $user_id])->all();
       
          $allClinicAdminIds = array();
           foreach($allClinicAdmin as $value){
               $allClinicAdminIds[] = $value->user_id;
           }
           $allClinicAdminIds[] = $clinicAdmin->clinic->user->id;
        }
        if($userRole == 'clinic'){
            $clinicUser = \common\models\User::find()->where(['id' => $user_id])->one();
            $allClinicAdmin = ClinicAdmin::find()->where(['clinic_id'=>$clinicUser->clinics[0]->id])->all();
            $allClinicAdminIds = array();
           foreach($allClinicAdmin as $value){
               $allClinicAdminIds[] = $value->user_id;
           }
        }

        if($userRole == 'patient'){
            if(isset($data['clinic_id'])){
                $clinicUser = \common\models\User::find()->where(['id' => $data['clinic_id']])->one();
                $allClinicAdmin = ClinicAdmin::find()->where(['clinic_id'=>$clinicUser->clinics[0]->id])->all();
                $allClinicAdminIds = array($data['clinic_id']);
               foreach($allClinicAdmin as $value){
                   $allClinicAdminIds[] = $value->user_id;
               }   
            }
        }

        $admin = \common\models\User::find()->where(['user_role' => 'admin'])->one();

        $qry = Portal::find()->where(['status' => 'active']);
        
        if ($userRole == 'clinic' || $userRole == 'clinic_admin') {
            $createdBy = array($user_id, $admin->id);
            $merge = array_merge($createdBy,$allClinicAdminIds);       
            $qry->andFilterWhere(['AND', ['in', 'created_by', $merge]]);
        } else if ($userRole == 'admin') {
            $qry->andWhere('created_by = :created_by', ['created_by1' => $admin->id]);
        }else if($userRole == 'patient'){
            $createdBy = array($admin->id);
            $merge = array_merge($createdBy,$allClinicAdminIds);
            $qry->andFilterWhere(['AND', ['in', 'created_by', $merge]]);
        }

        if (isset($data['search'])) {
            $qry->byOriginalName($data['search']);
        }

        

        return $dataProvider = new ActiveDataProvider([
            'query' => $qry,
            'pagination' => [
                'pageSize' => $pageSize,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                    'created_at' => SORT_DESC,
                ]
            ]
        ]);
    }


    /**
     * get all discharge summary list
     * @param type $data
     * @return type
     */
    public static function getClinicPatientPortalList($data) {

        $pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
        $userRole = yii::$app->user->identity->user_role;
        $user_id = yii::$app->user->id;

        $allClinicAdminIds = array();
        if($userRole == 'clinic_admin'){
        $clinicAdmin = ClinicAdmin::find()->where(['user_id'=>$user_id,'clinic_id'=>$data['clinic_id']])->one();
        $allClinicAdmin = ClinicAdmin::find()->where(['clinic_id'=>$clinicAdmin->clinic_id])->andWhere('user_id !=:user_id', ['user_id' => $user_id])->all();
       
           foreach($allClinicAdmin as $value){
               $allClinicAdminIds[] = $value->user_id;
           }
           $allClinicAdminIds[] = $clinicAdmin->clinic->user->id;
        }
        

        $admin = \common\models\User::find()->where(['user_role' => 'admin'])->one();

        $qry = Portal::find()->where(['status' => 'active']);
        
        if ($userRole == 'clinic' || $userRole == 'clinic_admin') {
            $createdBy = array($user_id, $admin->id);
            $merge = array_merge($createdBy,$allClinicAdminIds);       
            $qry->andFilterWhere(['AND', ['in', 'created_by', $merge]]);
        } else if ($userRole == 'admin') {
            $qry->andWhere('created_by = :created_by', ['created_by1' => $admin->id]);
        }else if($userRole == 'patient'){
            $createdBy = array($admin->id);
            $merge = array_merge($createdBy,$allClinicAdminIds);
            $qry->andFilterWhere(['AND', ['in', 'created_by', $merge]]);
        }

        if (isset($data['search'])) {
            $qry->byOriginalName($data['search']);
        }

        

        return $dataProvider = new ActiveDataProvider([
            'query' => $qry,
            'pagination' => [
                'pageSize' => $pageSize,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                    'created_at' => SORT_DESC,
                ]
            ]
        ]);
    }

    /**
     * delete a discharge summary
     * @param type $id
     * @return boolean
     */
    public static function deletePortal($id) {
        $model = self::findOne($id);
        if ($model) {
            $file = $model->filename;
            if ($model->delete()) {
                $path = \api\components\Utility::checkPortalExist($file);
                if ($path) {
                    @unlink($path);
                    return true;
                }
                return true;
            }
        }
        return false;
    }

    public static function getClinicPatientPortal($param) {
        if(isset($param['appointment_id'])){
            $appointment_id=$param['appointment_id'];
        }else{
            $appointment_id=$param['id'];
        }        
        $user_id = yii::$app->user->id;
        $appintment = PatientAppointment::find()->where(['id' => $appointment_id])->one();
        if (!empty($appintment)) {
            $result = PatientPortal::find()->where(['created_by' => $appintment->patient->clinic->user->id])->orWhere(['created_by' =>1])->orWhere(['created_by' =>$appintment->doctor->user_id]);
            if(isset($param['search_name']) && $param['search_name']!=''){
                $result->byOriginalName($param['search_name']);
            }
            $detail = $result->all();
            
            foreach($detail as $dtl){
                $appDis = PatientAppointmentDischarge::find()->byAppointmentId($appointment_id)->byDischargeId($dtl['id'])->one();
                if(isset($appDis['id'])){
                    $dtl['status']='send';
                }else{
                    $dtl['status']='not_send';
                }
            }
            return $detail;
        } else {
            return Utility::apiError(201, 'appoinment_not_found');
        }
    }
    
    
    
    public static function sendPatientPortal($post){
        
        $result = PatientAppointmentDischarge::find()->byAppointmentId($post['appointment_id'])->all();
        
        if(count($result) >= 4){
          return Utility::apiError('201', 'max_discharge_file');
        }
        
        $detail = PatientAppointmentDischarge::find()->byAppointmentId($post['appointment_id'])->byDischargeId($post['discharge_id'])->one();
        if(isset($detail['id'])){
          return Utility::apiError('201', 'discharge_file_send');
        }
        
        $model = new PatientAppointmentDischarge();
        if ($model->load($post, '')) {
             if ($model->validate() && $model->save()) {
                 return true;
             }else{
                 return Utility::apiError('201', 'invalid_params');
             }
        } else {
            return $model;
        }
    }
    
    public static function getPatientPortalFileInfo($param){
        $isPagination = (isset($param['is_pagination'])&& $param['is_pagination'] =='false')?false:['pageSize' => 10];

        $summarys = PatientAppointmentDischarge::find()->byAppointmentId($param['appointment_id'])->all();
        $summaryIds=array();
        foreach($summarys as $smry){
            $summaryIds[]=$smry['discharge_id'];
        }
        $qry = PatientPortal::find()->byAllId($summaryIds);
        return $dataProvider = new ActiveDataProvider([
            'query' => $qry,
            'pagination' => $isPagination,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
    }

}
