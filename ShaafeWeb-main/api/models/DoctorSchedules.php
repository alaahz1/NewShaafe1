<?php

namespace api\models;

use Yii;
use yii\web\UploadedFile;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use api\components\Utility;

use DateTime;
use DatePeriod;
use DateInterval;
use common\models\Clinic;
use common\models\Doctor;
use common\models\DoctorClinics;
use common\models\DoctorSchedule;
use common\models\PatientAppointment;
use common\models\DoctorScheduleGroup;

class DoctorSchedules extends DoctorSchedule {

    public $appointment = '';

    public static function AddDoctorSchedule($post) {


        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();
        try {

            $sdt = date('Y-m-d') . " " . $post['start_time'];
            $edt = date('Y-m-d') . " " . $post['end_time'];
            if (isset($post['timezone']) && $post['timezone'] != '') {
                $fromTz = $post['timezone'];
            } else {
                $fromTz = 'Europe/Athens';
            }
            $toTz = 'UTC';
            //echo Utility::date_convert($dt, $tz1, $df1, $tz2, $df2);
            $utc_start_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
            $utc_end_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));

            if (isset($post['days'])) {
                $days = explode(',', $post['days']);
                if (!is_array($post['clinic_id'])) {
                    $post['clinic_id'] = array($post['clinic_id']);
                }
                foreach ($post['clinic_id'] as $clinic) {
                    $schedule_group = new DoctorScheduleGroup;
                    $schedule_group->doctor_id = $post['doctor_id'];
                    $schedule_group->clinic_id = $clinic;
                    if ($schedule_group->save(false)) {
                        foreach ($days as $val) {
                            $model = new DoctorSchedule();

                            $utc_day = $val;
                            if (strtotime($utc_start_time) < strtotime(date('Y-m-d') . " 00:00:00")) {
                                if ($val == 0) {
                                    $utc_day = 6;
                                } else {
                                    $utc_day = $val - 1;
                                }
                            }

                            if (strtotime($utc_start_time) > strtotime(date('Y-m-d') . " 23:59:59")) {
                                if ($val == 6) {
                                    $utc_day = 0;
                                } else {
                                    $utc_day = $val + 1;
                                }
                            }

                            $model->day = $val;
                            $model->timezone = $fromTz;
                            $model->utc_start_time = date('H:i:s', strtotime($utc_start_time));
                            $model->utc_end_time = date('H:i:s', strtotime($utc_end_time));
                            $model->utc_day = $utc_day;
                            $model->schedule_group = $schedule_group->id;
                            $model->scenario = 'createSchedule';
                            if ($model->load($post, '')) {
                                $model->clinic_id = $clinic;
                                if ($model->validate()) {
                                    $model->save();
                                } else {
                                    $transaction->rollback();
                                    return $model;
                                }
                            } else {
                                $transaction->rollback();
                                return $model;
                            }
                        }
                    }
                }
                $transaction->commit();
            } else {
                $transaction->rollback();
                return Utility::apiError('201', 'internal_error');
            }
        } catch (Exception $ex) {
            $transaction->rollback();
            return $ex;
        }
    }

    public static function addInstantDoctorSchedule($post) {

//        $connection = \Yii::$app->db;
//        $transaction = $connection->beginTransaction();
        try {
            #get doctor timezone from db
            $fromTz = $post['appointment']['timezone'];
            $duration = '5';

            $dateTime = $post['appointment']['date_time'];
            $minutes = date('i', strtotime($dateTime));
            $minutes = $minutes - ($minutes % 5);
            $newdateTime = date('Y-m-d H', strtotime($dateTime)) . ":" . $minutes . ":00";
            $startDateTime = date('Y-m-d H:i:s', strtotime($newdateTime . "+10 minutes"));
            $endDateTime = date('Y-m-d H:i:s', strtotime($startDateTime . "+$duration minutes"));
//            $day = date('w', strtotime($startDateTime));
//            $sdt = date('Y-m-d') . " " . date('H:i:s', strtotime($startDateTime));
//            $edt = date('Y-m-d') . " " . date('H:i:s', strtotime($endDateTime));
//
//            if (strtotime($edt) < strtotime($sdt)) {
//                $sdt = date('Y-m-d') . " 00:00:00";
//            }
//
//            $toTz = 'UTC';
//            //echo Utility::date_convert($dt, $tz1, $df1, $tz2, $df2);
//            $utc_start_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
//            $utc_end_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));

//            #get patient clinic id    
//            $patient_id = $post['appointment']['patient_id'];
//            $patientDtl = \common\models\Patient::find()->byId($patient_id)->one();
//            $clinic_id = '';
//            if (isset($patientDtl['clinic_id'])) {
//                $clinic_id = $patientDtl['clinic_id'];
//            }

//            $schedule_group = new DoctorScheduleGroup;
//            $schedule_group->doctor_id = $post['appointment']['doctor_id'];
//            $schedule_group->clinic_id = $clinic_id;
//            if ($schedule_group->save(false)) {

//                $model = new DoctorSchedule();

//                $utc_day = $day;
//                if (strtotime($utc_start_time) < strtotime(date('Y-m-d') . " 00:00:00")) {
//                    if ($day == 0) {
//                        $utc_day = 6;
//                    } else {
//                        $utc_day = $day - 1;
//                    }
//                }
//
//                if (strtotime($utc_start_time) > strtotime(date('Y-m-d') . " 23:59:59")) {
//                    if ($day == 6) {
//                        $utc_day = 0;
//                    } else {
//                        $utc_day = $day + 1;
//                    }
//                }

//                $model->day = $day;
//                $model->timezone = $fromTz;
//                $model->utc_start_time = date('H:i:s', strtotime($utc_start_time));
//                $model->utc_end_time = date('H:i:s', strtotime($utc_end_time));
//                $model->utc_day = $utc_day;
//                $model->schedule_group = $schedule_group->id;
//                $model->scenario = 'createSchedule';
//                $model->clinic_id = $clinic_id;
//                $model->doctor_id = $post['appointment']['doctor_id'];
//                $model->start_date = date('Y-m-d', strtotime($startDateTime));
//                $model->end_date = date('Y-m-d', strtotime($endDateTime));
//                $model->start_time = date('H:i:s', strtotime($sdt));
//                $model->end_time = date('H:i:s', strtotime($edt));
//                $model->duration = $duration;
//                if ($model->validate()) {
//                    if ($model->save()) {
//                        $transaction->commit();
//                        $detail = $model;
//                    }
//                } else {
//                    $transaction->rollback();
//                    $detail = $model->getExistScheduleDetail();
//                }
//            }

            return array("start_time" => $startDateTime, "end_time" => $endDateTime);//"data" => $detail,
        } catch (Exception $ex) {
            return $ex;
        }
    }

    public static function getDoctorSchedule($post) {

        if (\yii::$app->user->identity->user_role == 'scheduler' || \yii::$app->user->identity->user_role == 'clinic_admin') {
            $doctor = Doctor::find()->byId($post['doctor_id'])->one();
            if (isset($doctor->id)) {

                return DoctorSchedule::getDoctorScheduel($doctor->id, $post);
            } else {
                return Utility::apiError('201', 'internal_error');
            }

        }else{
            
            $user_id = yii::$app->user->id;
            $doctor = Doctor::find()->byUserId($user_id)->one();
            if (isset($doctor->id)) {

                return DoctorSchedule::getDoctorScheduel($doctor->id, $post);
            } else {
                return Utility::apiError('201', 'internal_error');
            }
        }

    }

    public static function getDoctorScheduleByDoctor($user_id, $post) {
        $schedule = DoctorSchedule::getDoctorScheduelByDoctor($user_id, $post);
        return $schedule;
    }

    public static function getDoctorListHasSchedule($data) {
        $pageSize = !empty($data['page_size']) ? $data['page_size'] : 8;
        if (isset($data['timezone']) && $data['timezone'] != '') {
            $timezone = $data['timezone'];
        } else {
            $timezone = 'UTC';
        }

        if (isset($data['clinic_id']) && $data['clinic_id'] != '') {
            $data['clinic_id'] = $data['clinic_id'];
        } else {
            if (\yii::$app->user->identity->user_role == 'scheduler' || \yii::$app->user->identity->user_role == 'clinic_admin') {
                $login_id = \yii::$app->user->id;
                $clinic_admin_detail = \common\models\ClinicAdmin::find()->byUserId($login_id)->one();
                $user_id = $clinic_admin_detail->clinic->user_id;
            } else {
                $user_id = \yii::$app->user->id;
            }

            $clinic = Clinic::find()->byUserId($user_id)->one();
            if (isset($clinic->id) && $clinic->id != '') {
                $data['clinic_id'] = $clinic->id;
            } else {
                return Utility::apiError('201', 'invalid_params');
            }
        }

        if (isset($data['date']) && $data['date'] != '') {
            $day = date('w', strtotime($data['date']));
        }

        $date = date('Y-m-d', strtotime($data['date']));
        $query = Doctor::find()
                ->byType('doctor')
                ->byStatusNotDeleted('deleted')
                ->byUtcDays($day, $data['clinic_id'])
                //->byScheduleClinic($data['clinic_id'])
//                ->byDateRange($date)
                ->byDateRangeNewDoc($date)
                ->join('join', 'user', 'user.id = doctor.user_id')   
                ->join('join', 'doctor_schedule', 'doctor_schedule.doctor_id = doctor.id');  


        if (isset($data['clinic_id']) && $data['clinic_id'] != '') {
            $subquery = \common\models\DoctorClinics::find()->select('doctor_id')->byClinicId($data['clinic_id'])->byStatus('active')->all();
            $doctor_id = array();
            foreach ($subquery as $key) {
                $doctor_id[] = $key->doctor_id;
            }

            $query->byAllId($doctor_id);
        }

        $query->groupBy('user.id');
        $query->orderBy('user.last_name ASC');

        // echo $query->createCommand()->getRawSql();
        // die;
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            // 'pagination' =>false,
            'pagination' => [
                'pageSize' => $pageSize,
            ],
           // 'sort' => [
           //     'defaultOrder' => [
           //         'id' => SORT_DESC,
           //     ]
           // ],
        ]);

        #return only doctor list
        return $dataProvider;


        // if (isset($data['date']) && $data['date'] != '') {
        //     $day = date('w', strtotime($data['date']));
        //     $arr = array();
        //     foreach ($dataProvider->getModels() as $val) {
        //         $doctorAppointment = 0;
        //         $val['schedule'] = self::getSchedulebyday($val->doctorSchedules, $day, $timezone, $data['date'],$data['clinic_id']);
                
        //         if (count($val['schedule']) > 0) {
        //             foreach($val['schedule'] as $cnt){
        //             $doctorAppointment = $doctorAppointment + $cnt['appointment']['total'];
        //             }
        //             $val['appointment_count']= $doctorAppointment;
        //             $arr[] = $val;
        //         }
               
        //     }
        //     $dataProvider->setModels($arr);
        // }
        // return $dataProvider;
    }

    public static function getSchedulebyday($schedule, $day, $timezone, $date = '', $clinic_id = '') {
        $data = array();
        $all_days = array('sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday');
        if ($date == '') {
            $date = date('Y-m-d');
        }
        $inactivePatient = \common\models\PatientAppointment::getInactivePatientId();
        if (count($schedule) > 0) {
            foreach ($schedule as $val) {
                if ((strtotime($val['start_date']) <= strtotime($date)) && (strtotime($val['end_date']) >= strtotime($date))) {
                    if ($clinic_id == $val['clinic_id']) {
                        $row = array();

                        $con_utc_day = $val['utc_day'];
                        $str = $all_days[$con_utc_day] . ' this week';
                        $utcdate = date("Y-m-d", strtotime($str));

                        #convert utc time to given timezone
                        $sdt = date('Y-m-d', strtotime($utcdate)) . " " . $val['utc_start_time'];
                        $edt = date('Y-m-d', strtotime($utcdate)) . " " . $val['utc_end_time'];

                        if (strtotime($edt) < strtotime($sdt)) {
                            $edt = date('Y-m-d H:i:s', strtotime($edt . ' +1 day'));
                        }


                        $toTz = $timezone;
                        $fromTz = 'UTC';
                        $con_start_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
                        $con_end_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));

                        #changes if con_start_time -1 day or +1 day from current day
                        #first check both date are not equal to  $con_start_time != $con_end_time
                        #than if(date of con_start_time  == current date ) then  overnight for future date +1
                        #and if(date of con_end_time == current date ) then overnight for past date -1 day
                        #if future date than show only time start time to 23:59:59
                        #and if past date than show only  00:00:00 to end time 

                        $con_start_day = date('w', strtotime($con_start_time));
                        $con_end_day = date('w', strtotime($con_end_time));


                        $start_time = date('H:i:s', strtotime($con_start_time));
                        $end_time = date('H:i:s', strtotime($con_end_time));

                        if ($con_start_day != $con_end_day) {
                            if ($con_start_day == $day) {
                                $con_utc_day = $con_start_day;
                                $start_time = date('H:i:s', strtotime($con_start_time));
                                if (yii::$app->user->identity->user_role == 'clinic') {
                                    $end_time = '23:59:00';
                                } else {
                                    if ($val['duration'] == 15) {
                                        $end_time = '23:45:00';
                                    } elseif ($val['duration'] == 30) {
                                        $end_time = '23:30:00';
                                    } elseif ($val['duration'] == 45) {
                                        $end_time = '23:15:00';
                                    } else {
                                        $end_time = '23:59:00';
                                    }
                                }
                            }

                            if ($con_end_day == $day) {
                                $con_utc_day = $con_end_day;
                                $start_time = '00:00:00';
                                $end_time = date('H:i:s', strtotime($con_end_time));
                            }
                        } else {
                            $con_utc_day = $con_start_day;
                        }
//                if (strtotime($con_start_time) < strtotime(date('Y-m-d',strtotime($date)) . " 00:00:00")) {
//                    if ($val['utc_day'] == 0) {
//                        $con_utc_day = 6;
//                    } else {
//                        $con_utc_day = $val['utc_day'] - 1;
//                    }
//                    
//                    $start_time = date('H:i:s', strtotime($con_start_time));
//                    $end_time = '23:59:59';
//                    
//                }
//                
//                
//                
//                if (strtotime($con_start_time) > strtotime(date('Y-m-d',strtotime($date)) . " 23:59:59")) {
//                    if ($val['utc_day'] == 6) {
//                        $con_utc_day = 0;
//                    } else {
//                        $con_utc_day = $val['utc_day'] + 1;
//                    }
//                    
//                    $start_time = '00:00:00';
//                    $end_time = date('H:i:s', strtotime($con_end_time));
//                }
//                 if(strtotime(date('Y-m-d',strtotime($con_start_time))) != strtotime(date('Y-m-d',strtotime($con_end_time)))){
//                    
//                    if (strtotime(date('Y-m-d',strtotime($con_start_time))) == strtotime(date('Y-m-d'))) {
//                        if ($val['utc_day'] == 0) {
//                            $con_utc_day = 6;
//                        } else {
//                            $con_utc_day = $val['utc_day'] - 1;
//                        }
//
//                        $start_time = date('H:i:s', strtotime($con_start_time));
//                        $end_time = '23:59:59';
//
//                    }
//                    if (strtotime(date('Y-m-d',strtotime($con_end_time))) == strtotime(date('Y-m-d'))) {
//                        if ($val['utc_day'] == 6) {
//                            $con_utc_day = 0;
//                        } else {
//                            $con_utc_day = $val['utc_day'] + 1;
//                        }
//
//                        $start_time = '00:00:00';
//                        $end_time = date('H:i:s', strtotime($con_end_time));
//                    }
//                }


                        if ($con_utc_day == $day) {
//                    $row['schedule']=$val;
                            $row['id'] = $val['id'];
                            $row['doctor_id'] = $val['doctor_id'];
                            $row['clinic_id'] = $val['clinic_id'];

                            $row['day'] = $con_utc_day;
                            $row['start_time'] = $start_time;
                            $row['end_time'] = $end_time;

                            #change start time and end time according to +day and -day
                            $row['utc_start_time'] = $val['utc_start_time'];
                            $row['utc_end_time'] = $val['utc_end_time'];

                            $row['duration'] = $val['duration'];
                            $row['status'] = $val['status'];
                            $row['created_at'] = $val['created_at'];
                            $row['updated_at'] = $val['updated_at'];


                            $appointment = \common\models\PatientAppointment::find()->byDoctorId($val['doctor_id'])->byClinicId($val['clinic_id'])->byutcStartTime($date, $timezone)->byStatus(['accept', 'approved', 'pending', 'entered', 'completed'])->byNotInactivePatient($inactivePatient)->byPaymentStatus('paid')->all();
                            $pending = 0;
                            $accept = 0;
                            $appointmentDtl = array();
                            if ($appointment) {
                                foreach ($appointment as $app) {
                                    if ($app['status'] == 'pending') {
                                        $pending++;
                                    }
                                    if ($app['status'] == 'accept' || $app['status'] == 'entered') {
                                        $accept++;
                                    }


                                    #get appointment detial
                                    $dtl = array();
                                    $toTz = $timezone;
                                    $fromTz = 'UTC';
                                    $dtl['start_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($app['utc_start_time'], $toTz, $fromTz)));
                                    $dtl['start'] = date('H:i:s', strtotime($dtl['start_time']));
                                    $dtl['end_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($app['utc_end_time'], $toTz, $fromTz)));
                                    $dtl['end'] = date('H:i:s', strtotime($dtl['end_time']));
                                    $dtl['status'] = $app['status'];
                                    $dtl['id'] = $app['id'];
                                    $appointmentDtl[] = $dtl;
                                }
                            }
                            $appdata = array("total" => count($appointment), "accept" => $accept, "pending" => $pending, "detail" => $appointmentDtl);
                            $row['appointment'] = $appdata;
                            $data[] = $row;
                        }
                    }
                }
            }
        }

        return $data;
    }

    public static function UpdateDoctorSchedule($post, $id) {
        $model = DoctorSchedule::findOne($id);
        if (!empty($model)) {
            $model->scenario = 'updateSchedule';
            $model->load($post, '');
            if ($model->validate()) {

                $appointment = PatientAppointment::find()->byscheduleId($model->id)->all();
                if ($appointment) {
                    return Utility::apiError('201', 'cant_update_booked_slot');
                }
                $sdt = date('Y-m-d') . " " . $model->start_time;
                $edt = date('Y-m-d') . " " . $model->end_time;
                $fromTz = $model->timezone;
                $toTz = 'UTC';
                $utc_start_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
                $utc_end_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
                $con_utc_day = $model->day;
                if (strtotime($utc_start_time) < strtotime(date('Y-m-d') . " 00:00:00")) {
                    if ($model->day == 0) {
                        $con_utc_day = 6;
                    } else {
                        $con_utc_day = $model->day - 1;
                    }
                }
                if (strtotime($utc_start_time) > strtotime(date('Y-m-d') . " 23:59:59")) {
                    if ($model->day == 6) {
                        $con_utc_day = 0;
                    } else {
                        $con_utc_day = $model->day + 1;
                    }
                }



                $model->utc_start_time = date('H:i:s', strtotime($utc_start_time));
                $model->utc_end_time = date('H:i:s', strtotime($utc_end_time));
                $model->utc_day = $con_utc_day;

                $model->save(false);
                return true;
            } else {
                return $model;
            }
        } else {
            throw new NotFoundHttpException('The requested schedule id does not exist.');
        }
    }

    public static function updateSchedule($post, $groupId) {

        $scheduleGroup = DoctorScheduleGroup::find()->byId($groupId)->one();
        if (!$scheduleGroup) {
            return Utility::apiError('201', 'The requested schedule id does not exist.');
        }

        $allScheduleIds = array();
        $doctorSchedules = DoctorSchedule::find()->byScheduleGroup($groupId)->all();
        foreach ($doctorSchedules as $ds) {
            $allScheduleIds[] = $ds['id'];
        }
//        $appointment = PatientAppointment::find()->byscheduleIdIn($allScheduleIds)->all();
//        if ($appointment) {
//            return Utility::apiError('201', 'cant_update_booked_slot');
//        }


        $days = explode(',', $post['days']);
        foreach ($days as $val) {
            $model = new DoctorSchedule();
            $model->day = $val;
            $model->timezone = 'UTC';
            $model->utc_start_time = date('H:i:s', strtotime($post['start_time']));
            $model->utc_end_time = date('H:i:s', strtotime($post['end_time']));
            $model->utc_day = $val;
            $model->schedule_group = $groupId;
            $model->scenario = 'updateSchedule';
            if ($model->load($post, '')) {
                if (!$model->validate()) {
                    return $model;
                }
            } else {
                return $model;
            }
        }

        self::deleteGroupSchedule($groupId);
        $post['clinic_id'] = array($post['clinic_id']);
        return self::AddDoctorSchedule($post);
    }

    public static function deleteGroupSchedule($groupId) {
        DoctorSchedule::deleteAll(['schedule_group' => $groupId]);
        $scheduleGroup = DoctorScheduleGroup::find()->byId($groupId)->one();
        if ($scheduleGroup) {
            $scheduleGroup->delete();
        }
    }

    public static function saveScheduleCncelNotification($schedule_id, $notification_subject) {

        $notification_id = \common\models\Notification::find()->where(['subject' => $notification_subject])->one();  # 5 for cancel appointment
        if (isset($notification_id['id'])) {
            $notification['notification_id'] = $notification_id['id'];
        } else {
            $notification['notification_id'] = 0;
        }

        $scheduleInfo = DoctorSchedule::find()->where(['id' => $schedule_id])->one();
        $clinicInfo = Clinic::find()->where(['id' => $scheduleInfo['clinic_id']])->one();
        $notification['custom_fields'] = array("clinic_id" => $scheduleInfo['clinic_id'], "doctor_id" => $scheduleInfo['doctor_id']);

        $notification['to_user_id'] = $clinicInfo['user_id'];
        return \api\models\UserNotifications::addDashboardNotification($notification);
    }

    public static function getDoctorAllDaysSchedule($post) {
        if (isset($post['day']) && $post['day'] != '') {
            $result = DoctorSchedule::find()->where(['doctor_id' => $post['doctor_id'], 'clinic_id' => $post['clinic_id'], 'day' => $post['day']])->all();
            return $result;
        } else {
            //$days = ['sun' => 0, 'mon' => 1, 'tue' => 2, 'wed' => 3, 'thu' => 4, 'fri' => 5, 'sat' => 6];
            $days = [0, 1, 2, 3, 4, 5, 6];
            foreach ($days as $day) {
                $result = DoctorSchedule::find()->where(['doctor_id' => $post['doctor_id'], 'clinic_id' => $post['clinic_id'], 'day' => $day])->all();
                $days[$day] = $result;
            }
            return $days;
        }
    }

    public static function getDoctorAllScheduleByDate($post) {
        $scheuleApp = array();
        if (isset($post['date'])) {
            $post['day'] = date('w', strtotime($post['date']));
            $schedule = DoctorSchedule::getDoctorScheduelByDoctor('123', $post);
            foreach ($schedule as $sch) {
                $row = array();
                $row['id'] = $sch['id'];
                $row['doctor_id'] = $sch['doctor_id'];
                $row['clinic_id'] = $sch['clinic_id'];
                $row['day'] = $sch['day'];
                $row['start_time'] = $sch['start_time'];
                $row['end_time'] = $sch['end_time'];
                $row['timezone'] = $sch['timezone'];
                $row['utc_start_time'] = $sch['utc_start_time'];
                $row['utc_end_time'] = $sch['utc_end_time'];
                $row['utc_day'] = $sch['utc_day'];
                $row['duration'] = $sch['duration'];
                $row['status'] = $sch['status'];
                $appointment = PatientAppointment::getAppointmentBySchedule($post['timezone'], $post['date'],'',$sch['doctor_id'],$sch['clinic_id']);
                $row['appointment'] = $appointment->getModels();
                $scheuleApp[] = $row;
            }
            return $scheuleApp;
        } else {
            return Utility::apiError('201', 'internal_error');
        }
    }

    /**
     * Get doctor schedule between date ---------------------// 23-may-2017-amir
     * @param post
     * @return model
     */
    public static function GetDoctorScheduleRangeDate($post) {
        if (isset($post['timezone']) && $post['timezone'] != '') {
            $timezone = $post['timezone'];
        } else {
            $timezone = 'Asia/Calcutta';
        }
        $daysSchedule = [];$clinicArr=[];
        if (isset($post['start_date']) and isset($post['end_date']) and isset($post['doctor_id'])) {

            $begin = new DateTime($post['start_date']);
            $end = new DateTime($post['end_date']);
            $end = $end->modify('+1 day');

            $interval = new DateInterval('P1D');
            $period = new DatePeriod($begin, $interval, $end);

            $schedules = DoctorSchedule::getDoctorScheduleBetweenStartEndDate($post);
            $doctorclinic = DoctorClinics::find()->findByDoctorId($post['doctor_id'])->byStatus('active')->all();
            foreach ($doctorclinic as $val) {
                $clinicArr[] = $val->clinic_id;
            }           
            foreach ($period as $dt) {
                $daysSchedule[$dt->format("Y-m-d")] = [];
                foreach ($schedules as $schedule) {

                    #get converted schedule timezone 
                    $utcStartTime = date('Y-m-d') . " " . $schedule['utc_start_time'];
                    $utcEndTime = date('Y-m-d') . " " . $schedule['utc_end_time'];
                    $fromTz = 'UTC';
                    $toTz = $timezone;
                    $con_start_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($utcStartTime, $toTz, $fromTz)));
                    $con_end_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($utcEndTime, $toTz, $fromTz)));

                    $con_day = $schedule['utc_day'];
                    if (strtotime($con_start_time) < strtotime(date('Y-m-d') . " 00:00:00")) {
                        if ($schedule['utc_day'] == 0) {
                            $con_day = 6;
                        } else {
                            $con_day = $schedule['utc_day'] - 1;
                        }
                    }

                    if (strtotime($con_start_time) > strtotime(date('Y-m-d') . " 23:59:59")) {
                        if ($schedule['utc_day'] == 6) {
                            $con_day = 0;
                        } else {
                            $con_day = $schedule['utc_day'] + 1;
                        }
                    }

                    $schedule['start_time'] = date('H:i:s', strtotime($con_start_time));
                    $schedule['end_time'] = date('H:i:s', strtotime($con_end_time));
                    $schedule['day'] = $con_day;

                    if ($dt->format('w') == $con_day) {
                        $scheduleStartdate = date('Y-m-d', strtotime($schedule->start_date . ' -1 day'));
                        if (strtotime($dt->format('Y-m-d')) >= strtotime($scheduleStartdate) and strtotime($dt->format('Y-m-d')) <= strtotime($schedule->end_date)) {
                            $schedule->clinic_id = $schedule->clinic;
                            if(in_array($schedule->clinic_id->id,$clinicArr) && $schedule->clinic->user->status=='active' ){
                                $daysSchedule[$dt->format("Y-m-d")][$schedule->clinic_id->id][] = $schedule;
                            }
                        }else{                        
                            #if schedule goes to next day
                            $scheduleEnddate = date('Y-m-d', strtotime($schedule->end_date . ' +1 day'));
                            if (strtotime($dt->format('Y-m-d')) >= strtotime($schedule->start_date) and strtotime($dt->format('Y-m-d')) <= strtotime($scheduleEnddate)) {
                                $schedule->clinic_id = $schedule->clinic;
                                if(in_array($schedule->clinic_id->id,$clinicArr) && $schedule->clinic->user->status=='active' ){
                                    $daysSchedule[$dt->format("Y-m-d")][$schedule->clinic_id->id][] = $schedule;
                                }
                            }  
                        }
                    }
                }
            }
            return $daysSchedule;
        } else {
            return Utility::apiError('201', 'internal_error');
        }
    }

    public static function getAppointmentSchedules($data) {
        if (isset($data['date']) && $data['date'] != '') {
            $day = date('w', strtotime($data['date']));
            $arr = array();

            if(isset($data['doctor_id']) && $data['doctor_id']!=''){
                $doctorSchedules = self::find()->byDoctorId($data['doctor_id'])->all();
                if (!empty($doctorSchedules)) {
                    $doctorAppointment = 0;
                    $arr['schedule'] = $schedule = self::getSchedulebyday($doctorSchedules, $day, $data['timezone'], $data['date'], $data['clinic_id']);
                }
            }else{
                $arr['schedule'] = [];
            }
            return $arr;
        }
    }
    
    public static function getAppointmentSchedulesClinic($data) {
        if (isset($data['date']) && $data['date'] != '') {
            $data['day'] = date('w', strtotime($data['date']));
            $arr = array();

            if(isset($data['doctor_id']) && $data['doctor_id']!=''){
//                $arr['schedule'] = $schedule = self::getSchedulebyday($doctorSchedules, $day, $data['timezone'], $data['date'], $data['clinic_id']);
                $user_id = Yii::$app->user->id;
                $arr['schedule'] = DoctorSchedule::getDoctorScheduelByDoctor($user_id, $data,1);
            }else{
                $arr['schedule'] = [];
            }
            return $arr;
        }
    }

    public static function addInstantDoctorScheduleCart($param) {

        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();
        try {
            #get doctor timezone from db
            $fromTz = $param['timezone'];
            $duration = '5';

            $dateTime = $param['date_time'];
            $minutes = date('i', strtotime($dateTime));
            $minutes = $minutes - ($minutes % 5);
            $newdateTime = date('Y-m-d H', strtotime($dateTime)) . ":" . $minutes . ":00";
            $startDateTime = date('Y-m-d H:i:s', strtotime($newdateTime . "+1 minutes"));
            $endDateTime = date('Y-m-d H:i:s', strtotime($startDateTime . "+$duration minutes"));
            $day = date('w', strtotime($startDateTime));
            $sdt = date('Y-m-d') . " " . date('H:i:s', strtotime($startDateTime));
            $edt = date('Y-m-d') . " " . date('H:i:s', strtotime($endDateTime));

            if (strtotime($edt) < strtotime($sdt)) {
                $sdt = date('Y-m-d') . " 00:00:00";
            }

            $toTz = 'UTC';

            $utc_start_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
            $utc_end_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));

            #get patient clinic id    
            $patient_id = $param['patient_id'];
            $patientDtl = \common\models\Patient::find()->byId($patient_id)->one();
            $clinic_id = '';
            if (isset($patientDtl['clinic_id'])) {
                $clinic_id = $patientDtl['clinic_id'];
            }

            $schedule_group = new DoctorScheduleGroup;
            $schedule_group->doctor_id = $param['doctor_id'];
            $schedule_group->clinic_id = $clinic_id;
            if ($schedule_group->save(false)) {

                $model = new DoctorSchedule();

                $utc_day = $day;
                if (strtotime($utc_start_time) < strtotime(date('Y-m-d') . " 00:00:00")) {
                    if ($day == 0) {
                        $utc_day = 6;
                    } else {
                        $utc_day = $day - 1;
                    }
                }

                if (strtotime($utc_start_time) > strtotime(date('Y-m-d') . " 23:59:59")) {
                    if ($day == 6) {
                        $utc_day = 0;
                    } else {
                        $utc_day = $day + 1;
                    }
                }

                $model->day = $day;
                $model->timezone = $fromTz;
                $model->utc_start_time = date('H:i:s', strtotime($utc_start_time));
                $model->utc_end_time = date('H:i:s', strtotime($utc_end_time));
                $model->utc_day = $utc_day;
                $model->schedule_group = $schedule_group->id;
                $model->scenario = 'createSchedule';
                $model->clinic_id = $clinic_id;
                $model->doctor_id = $param['doctor_id'];
                $model->start_date = date('Y-m-d', strtotime($startDateTime));
                $model->end_date = date('Y-m-d', strtotime($endDateTime));
                $model->start_time = date('H:i:s', strtotime($sdt));
                $model->end_time = date('H:i:s', strtotime($edt));
                $model->duration = $duration;
                if ($model->validate()) {
                    if ($model->save()) {
                        $transaction->commit();
                        $detail = $model;
                    }
                } else {
                    $transaction->rollback();
                    $detail = $model->getExistScheduleDetail();
                }
            }

            return array("data" => $detail, "start_time" => $startDateTime, "end_time" => $endDateTime);
        } catch (Exception $ex) {
            $transaction->rollback();
            return $ex;
        }
    }



}
