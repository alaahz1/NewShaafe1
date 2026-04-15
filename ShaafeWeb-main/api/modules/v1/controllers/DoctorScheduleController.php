<?php

namespace api\modules\v1\controllers;

use Yii;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use api\models\DoctorSchedules;

use common\models\DoctorClinics;
use common\models\DoctorScheduleGroup;

class DoctorScheduleController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => []
                    ],
        ]);
    }

    public function actionIndex() {
        $post = $this->requestParams;
        return DoctorSchedules::getDoctorSchedule($post);
    }

    public function actionView($id) {
        return $this->render('view', [
                    'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate() {
        $post = $this->requestParams;
        return DoctorSchedules::AddDoctorSchedule($post);
    }

    public function actionUpdate($id) {
        $post = $this->requestParams;
        //$this->actionDelete($id);
//        return DoctorSchedules::AddDoctorSchedule($post);
        return DoctorSchedules::updateSchedule($post,$id);
    }

    public function actionDelete($id) {
        // $notification_subject = 'delete_doctor_schedule';
        // $this->findModel($id)->delete();
        // DoctorSchedules::saveScheduleCncelNotification($id, $notification_subject);

        // DoctorSchedules::find()->byScheduleGroup($id)->all()->delete();
        DoctorScheduleGroup::find()->byId($id)->one()->delete();

        return true;
    }

    protected function findModel($id) {
        if (($model = DoctorSchedules::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested schedule id does not exist.');
        }
    }

    public function actionDoctorAllDaysSchedule() {
        $post = $this->requestParams;
        return DoctorSchedules::getDoctorAllDaysSchedule($post);
    }
    
    public function actionDoctorAllScheduleByDate(){
       
        $query = $this->requestParams;
        if(!isset($query['date'])){
            return Utility::apiError('201', 'request_parameter_empty');
        }
        if(!isset($query['day'])){
            $query['day'] = date('w', strtotime($query['date']));
        }        
        if (isset($query['doctor_id']) && isset($query['day'])) {
            $user_id = Yii::$app->user->id;
            return DoctorSchedules::getDoctorScheduleByDoctor($user_id, $query);
        } else {
            return Utility::apiError('201', 'request_parameter_empty');
        }
        
//        $query = $this->requestParams;
//        if(!isset($query['date'])){
//            return Utility::apiError('201', 'request_parameter_empty');
//        }
//        if(!isset($query['day'])){
//            $query['day'] = date('w', strtotime($query['date']));
//        }        
//        if (isset($query['doctor_id']) && isset($query['day'])) {
//            $user_id = Yii::$app->user->id;
//            return DoctorSchedules::getDoctorScheduleByDoctor($user_id, $query);
//        } else {
//            return Utility::apiError('201', 'request_parameter_empty');
//        }
//        
//        
//        
//        $post = $this->requestParams;     
//        
//        $start_date = date('Y-m-01', strtotime($post['date']));
//        $end_date = date('Y-m-t', strtotime($post['date']));
//
//        $data['start_date'] = $start_date;
//        $data['end_date'] = $end_date;
//        $data['doctor_id'] = $post['doctor_id'];     
//        $data['timezone'] = $post['timezone'];    
//        
//        $schedule = DoctorSchedules::GetDoctorScheduleRangeDate($data);
//        $date = date('Y-m-d',strtotime($post['date']));
//        if(isset($schedule[$date][$post['clinic_id']])){
//            $scheduleArr = array();
//           
//            foreach($schedule[$date][$post['clinic_id']] as $val){
//                      $allSche = \common\models\DoctorSchedule::getDoctorScheduel($val['doctor_id'], $val);
//                      $convertDay = $val['day'];
//                      $day = array();
//                      foreach($allSche as $sh){
//                          $day[] = $sh->day;
//                      }
//                    $val['day'] = $day;
//                    
//                    $stime = date('Y-m-d')." ".date('H:i:s',strtotime($val['start_time']));
//                    $etime = date('Y-m-d')." ".date('H:i:s',strtotime($val['end_time']));
//                    $appointment = \common\models\PatientAppointment::getAppointmentBySchedule($post['timezone'], $post['date'],'',$val['doctor_id'],$post['clinic_id']);
//                    $val['appointment'] = $appointment->getModels();
//                    if(strtotime($stime) > strtotime($etime)){
//                        if($convertDay < $val['utc_day']){
//                            $val['start_time'] = '00:00:00';
//                            $val['end_time']= $val['end_time']; 
//                        }else{
//                            $val['start_time'] = $val['end_time'];
//                            $val['end_time']= "23:59:00";                        
//                        }
//                        $scheduleArr[]=$val;
//                    }else{
//                        $scheduleArr[]=$val;
//                    }                   
//                    
//            }
//            return $scheduleArr;
//        }else{
//            return array();
//        }       
        
//        $post = $this->requestParams;
//        return DoctorSchedules::getDoctorAllScheduleByDate($post);
    }

    public function actionDoctorScheduleByDate(){
       
        $post = $this->requestParams;     
        
        $start_date = date('Y-m-01', strtotime($post['date']));
        $end_date = date('Y-m-t', strtotime($post['date']));

        $data['start_date'] = $start_date;
        $data['end_date'] = $end_date;
        $data['doctor_id'] = $post['doctor_id'];     
        $data['timezone'] = $post['timezone'];    
        
        $schedule = DoctorSchedules::GetDoctorScheduleRangeDate($data);
        $date = date('Y-m-d',strtotime($post['date']));
        
        if(isset($schedule[$date][$post['clinic_id']])){
            $scheduleArr = array();
            foreach($schedule[$date][$post['clinic_id']] as $val){
                      $allSche = \common\models\DoctorSchedule::getDoctorScheduel($val['doctor_id'], $val);
                      $day = array();
                      foreach($allSche as $sh){
                          $day[] = $sh->day;
                      }
                    $val['day'] = $day;
                    $scheduleArr[]=$val;
                    

            }
            return $scheduleArr;
        }else{
            return array();
        }       
        
//        $post = $this->requestParams;
//        return DoctorSchedules::getDoctorAllScheduleByDate($post);
    }

    /**
     * Get doctor schedule between date ---------------------// 23-may-2017-amir
     * @param requestParams
     * @return mixed value
     */
    public function actionGetDoctorScheduleRangeDate() {
        $post = $this->requestParams;
        if(!empty($post)){
            return DoctorSchedules::GetDoctorScheduleRangeDate($post);
        }else{
            throw new NotFoundHttpException('The requested doctors\'s clinic id does not exist.');
        }
    }

}
