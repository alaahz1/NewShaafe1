<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use common\models\Doctor;
use common\models\Clinic;
use yii\helpers\ArrayHelper;
use api\components\Utility;

/**
 * This is the model class for table "doctor_license".
 *
 * @property integer $id
 * @property integer $doctor_id
 * @property integer $state_id
 * @property string $expiration_date
 * @property string $status
 * @property string $created_at
 *
 * @property Doctor $doctor
 * @property State $state
 */
class DoctorSchedule extends base\DoctorSchedule {

    public $scheduleAppointment;
    public $appointment;

    public function behaviors() {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new Expression("'" . date('Y-m-d H:i:s') . "'"),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
            ],
            [
                'class' => \api\components\LoggableBehavior::className(),
                'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
                'ignorePrimaryKey' => true, // default false
                'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
                'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
            ]
        ];
    }

    public function rules() {
        return [
            [['doctor_id'], 'integer'],
            [['start_time', 'end_time', 'created_at', 'updated_at', 'start_date', 'end_date', 'appointment'], 'safe'],
            [['status'], 'string'],
            [['duration'], 'string', 'max' => 10],
            ['doctor_id', 'validDoctor', 'message' => 'Invalid Doctor Id'],
            ['clinic_id', 'validClinic', 'message' => 'Invalid Clinic Id'],
            [['start_time', 'duration'], 'validtime', 'message' => 'Invalid time Id', 'on' => 'createSchedule'],
            ['end_time', 'timeValidation', 'on' => 'createSchedule'],
            [['start_time', 'duration'], 'updateValidtime', 'on' => 'updateSchedule'],
            [['day'], 'integer', 'max' => 6, 'message' => 'Invalid day'],
        ];
    }

    public function attributeLabels() {
        return [
            'id' => 'ID',
            'doctor_id' => 'Doctor ID',
            'clinic_id' => 'Clinic ID',
            'schedule_group' => 'Schedule Group',
            'day' => 'Day',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'start_time' => 'Start Time',
            'end_time' => 'End Time',
            'timezone' => 'Timezone',
            'utc_start_time' => 'Utc Start Time',
            'utc_end_time' => 'Utc End Time',
            'utc_day' => 'Utc Day',
            'duration' => 'Duration',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'appointment' => 'Appointment'
        ];
    }

    public static function find() {
        return new query\DoctorScheduleQuery(get_called_class());
    }

    public function fields() {
        $fields1 = parent::fields();
        $fields = [
            'clinic' => function ($model) {
                return $model->clinic;
            },
            'appointment',
        ];
        return ArrayHelper::merge($fields1, $fields);
    }

    public function validDoctor() {

        $doctor = Doctor::find()->byId($this->doctor_id)->one();
        if (empty($doctor)) {
            $this->addError('doctor_id', 'Invalid Doctor Id.');
        }
    }

    public function validClinic() {
        $clinic = Clinic::find()->byId($this->clinic_id)->one();
        if (empty($clinic)) {
            $this->addError('clinic_id', 'Invalid Clinic Id.');
        }
    }

    public function validtime() {
        $start = strtotime($this->start_time);
        $end = strtotime($this->end_time);
        $mins = ($end - $start) / 60;
        if ($start >= $end) {
            $this->addError('start_time', 'End time can not be smaller than or equal to start time .');
        } else if ($mins < $this->duration) {
            $this->addError('start_time', 'Duration can not be greater than total time interval.');
        } else {
            $obj = new \yii\db\Query();
            $obj2 = new \yii\db\Query();
            if ($this->day == 0) {
                $pastday = 6;
            } else {
                $pastday = $this->day - 1;
            }
            if ($this->day == 6) {
                $futureday = 0;
            } else {
                $futureday = $this->day + 1;
            }
            $query1 = $obj->select('*')->from(self::tablename())->orWhere('start_date >= :start_date AND start_date <= :end_date AND (utc_day=:day OR utc_day=:pastday OR utc_day=:futureday)', ['start_date' => $this->start_date, 'end_date' => $this->end_date, 'day' => $this->day, 'pastday' => $pastday, 'futureday' => $futureday])
                            ->orWhere('end_date >= :start_date AND end_date <= :end_date AND (utc_day=:day OR utc_day=:pastday OR utc_day=:futureday)', ['start_date' => $this->start_date, 'end_date' => $this->end_date, 'day' => $this->day, 'pastday' => $pastday, 'futureday' => $futureday])
                            ->orWhere('start_date >= :start_date AND end_date <= :end_date AND (utc_day=:day OR utc_day=:pastday OR utc_day=:futureday)', ['start_date' => $this->start_date, 'end_date' => $this->end_date, 'day' => $this->day, 'pastday' => $pastday, 'futureday' => $futureday])
                            ->orWhere('start_date < :start_date AND end_date > :end_date AND (utc_day=:day OR utc_day=:pastday OR utc_day=:futureday)', ['start_date' => $this->start_date, 'end_date' => $this->end_date, 'day' => $this->day, 'pastday' => $pastday, 'futureday' => $futureday])
                            ->andWhere('doctor_id = :doctor_id', ['doctor_id' => $this->doctor_id])
                            ->andWhere('clinic_id = :clinic_id', ['clinic_id' => $this->clinic_id])->all();

            $check = 0;
            $data = array();
            foreach ($query1 as $val) {
                $utcStartTime = date('Y-m-d') . " " . $val['utc_start_time'];
                $utcEndTime = date('Y-m-d') . " " . $val['utc_end_time'];
                $fromTz = 'UTC';
                $toTz = $this->timezone;
                $con_start_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($utcStartTime, $toTz, $fromTz)));
                $con_end_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($utcEndTime, $toTz, $fromTz)));

                $con_day = $val['utc_day'];
                if (strtotime($con_start_time) < strtotime(date('Y-m-d') . " 00:00:00")) {
                    if ($val['utc_day'] == 0) {
                        $con_day = 6;
                    } else {
                        $con_day = $val['utc_day'] - 1;
                    }
                }

                if (strtotime($con_start_time) > strtotime(date('Y-m-d') . " 23:59:59")) {
                    if ($val['utc_day'] == 6) {
                        $con_day = 0;
                    } else {
                        $con_day = $val['utc_day'] + 1;
                    }
                }

                //                echo $utcStartTime."=>".$utcEndTime."=>".$val['utc_day']."</br>";
                //                echo $con_start_time."=>".$con_end_time."=>".$con_day."</br>".$this->day;

                if ($this->day == $con_day) {
                    $convertStartDateTime = date('Y-m-d') . " " . date('H:i:s', strtotime($con_start_time));
                    $convertEndDateTime = date('Y-m-d') . " " . date('H:i:s', strtotime($con_end_time));
                    $startDateTime = date('Y-m-d') . " " . date('H:i:s', strtotime($this->start_time));
                    $endDateTime = date('Y-m-d') . " " . date('H:i:s', strtotime($this->end_time));

                    //                    echo "startt".$convertStartDateTime."=>".$convertEndDateTime."</br>";
                    //                    echo "startt".$startDateTime."=>".$endDateTime."</br>";

                    if ($convertStartDateTime <= $startDateTime && $convertEndDateTime > $startDateTime) {
                        $check = 1;
                        $data = $val;
                        break;
                    }
                    if ($convertStartDateTime < $endDateTime && $convertEndDateTime > $endDateTime) {
                        $check = 1;
                        $data = $val;
                        break;
                    }
                    if ($convertStartDateTime > $startDateTime && $convertEndDateTime < $endDateTime) {
                        $check = 1;
                        $data = $val;
                        break;
                    }

                    if ($startDateTime <= $convertStartDateTime && $convertEndDateTime <= $endDateTime) {
                        $check = 1;
                        $data = $val;
                        break;
                    }
                }
            }

            if ($check == 1) {
                $this->addError('start_time', 'Slot is not available.');
            }
        }
    }

    public function getExistScheduleDetail() {
        $start = strtotime($this->start_time);
        $end = strtotime($this->end_time);
        $mins = ($end - $start) / 60;
        if ($start >= $end) {
            $this->addError('start_time', 'End time can not be smaller than or equal to start time .');
        } else if ($mins < $this->duration) {
            $this->addError('start_time', 'Duration can not be greater than total time interval.');
        } else {
            $obj = new \yii\db\Query();
            $obj2 = new \yii\db\Query();
            if ($this->day == 0) {
                $pastday = 6;
            } else {
                $pastday = $this->day - 1;
            }
            if ($this->day == 6) {
                $futureday = 0;
            } else {
                $futureday = $this->day + 1;
            }
            $query1 = $obj->select('*')->from(self::tablename())->orWhere('start_date >= :start_date AND start_date <= :end_date AND (utc_day=:day OR utc_day=:pastday OR utc_day=:futureday)', ['start_date' => $this->start_date, 'end_date' => $this->end_date, 'day' => $this->day, 'pastday' => $pastday, 'futureday' => $futureday])
                            ->orWhere('end_date >= :start_date AND end_date <= :end_date AND (utc_day=:day OR utc_day=:pastday OR utc_day=:futureday)', ['start_date' => $this->start_date, 'end_date' => $this->end_date, 'day' => $this->day, 'pastday' => $pastday, 'futureday' => $futureday])
                            ->orWhere('start_date >= :start_date AND end_date <= :end_date AND (utc_day=:day OR utc_day=:pastday OR utc_day=:futureday)', ['start_date' => $this->start_date, 'end_date' => $this->end_date, 'day' => $this->day, 'pastday' => $pastday, 'futureday' => $futureday])
                            ->orWhere('start_date < :start_date AND end_date > :end_date AND (utc_day=:day OR utc_day=:pastday OR utc_day=:futureday)', ['start_date' => $this->start_date, 'end_date' => $this->end_date, 'day' => $this->day, 'pastday' => $pastday, 'futureday' => $futureday])
                            ->andWhere('doctor_id = :doctor_id', ['doctor_id' => $this->doctor_id])
                            ->andWhere('clinic_id = :clinic_id', ['clinic_id' => $this->clinic_id])->all();

            $check = 0;
            $data = array();
            foreach ($query1 as $val) {
                $utcStartTime = date('Y-m-d') . " " . $val['utc_start_time'];
                $utcEndTime = date('Y-m-d') . " " . $val['utc_end_time'];
                $fromTz = 'UTC';
                $toTz = $this->timezone;
                $con_start_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($utcStartTime, $toTz, $fromTz)));
                $con_end_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($utcEndTime, $toTz, $fromTz)));

                $con_day = $val['utc_day'];
                if (strtotime($con_start_time) < strtotime(date('Y-m-d') . " 00:00:00")) {
                    if ($val['utc_day'] == 0) {
                        $con_day = 6;
                    } else {
                        $con_day = $val['utc_day'] - 1;
                    }
                }

                if (strtotime($con_start_time) > strtotime(date('Y-m-d') . " 23:59:59")) {
                    if ($val['utc_day'] == 6) {
                        $con_day = 0;
                    } else {
                        $con_day = $val['utc_day'] + 1;
                    }
                }

                //                echo $utcStartTime."=>".$utcEndTime."=>".$val['utc_day']."</br>";
                //                echo $con_start_time."=>".$con_end_time."=>".$con_day."</br>";

                if ($this->day == $con_day) {
                    $convertStartDateTime = date('Y-m-d') . " " . date('H:i:s', strtotime($con_start_time));
                    $convertEndDateTime = date('Y-m-d') . " " . date('H:i:s', strtotime($con_end_time));
                    $startDateTime = date('Y-m-d') . " " . date('H:i:s', strtotime($this->start_time));
                    $endDateTime = date('Y-m-d') . " " . date('H:i:s', strtotime($this->end_time));
                    if ($convertStartDateTime <= $startDateTime && $convertEndDateTime > $startDateTime) {
                        $check = 1;
                        $data = $val;
                        break;
                    }
                    if ($convertStartDateTime < $endDateTime && $convertEndDateTime > $endDateTime) {
                        $check = 1;
                        $data = $val;
                        break;
                    }
                    if ($convertStartDateTime > $startDateTime && $convertEndDateTime < $endDateTime) {
                        $check = 1;
                        $data = $val;
                        break;
                    }
                }
            }

            return $data;
        }
    }

    public function updateValidtime() {
        $start = strtotime($this->start_time);
        $end = strtotime($this->end_time);
        $mins = ($end - $start) / 60;
        if ($start >= $end) {
            $this->addError('clinic_id', 'End time can not be smaller than or equal to start time.');
        } else if ($mins < $this->duration) {
            $this->addError('clinic_id', 'Duration can not be greater than total time interval.');
        } else {
            $obj = new \yii\db\Query();
            $obj2 = new \yii\db\Query();
            $query1 = $obj->select('*')->from(self::tablename())->orWhere('start_date >= :start_date AND start_date <= :end_date AND day=:day', ['start_date' => $this->start_date, 'end_date' => $this->end_date, 'day' => $this->day])
                    ->orWhere('end_date >= :start_date AND end_date <= :end_date AND day=:day', ['start_date' => $this->start_date, 'end_date' => $this->end_date, 'day' => $this->day])
                    ->orWhere('start_date >= :start_date AND end_date <= :end_date AND day=:day', ['start_date' => $this->start_date, 'end_date' => $this->end_date, 'day' => $this->day])
                    ->orWhere('start_date < :start_date AND end_date > :end_date AND day=:day', ['start_date' => $this->start_date, 'end_date' => $this->end_date, 'day' => $this->day])
                    ->andWhere('schedule_group != :schedule_group', ['schedule_group' => $this->schedule_group])
                    ->andWhere('doctor_id = :doctor_id', ['doctor_id' => $this->doctor_id])
                    ->andWhere('clinic_id = :clinic_id', ['clinic_id' => $this->clinic_id]);

            $query2 = $obj2->from(['u' => $query1])
                    ->orWhere('start_time <= :start_time AND end_time > :start_time', ['start_time' => $this->start_time])
                    ->orWhere('start_time < :end_time AND end_time > :end_time', ['end_time' => $this->end_time])
                    ->orWhere('start_time > :start_time  AND end_time < :end_time', ['start_time' => $this->start_time, 'end_time' => $this->end_time])
                    ->all();
            if ($query2) {
                $this->addError('start_time', 'Slot is not available.');
            }
        }
    }

    public function timeValidation() {
        if (strtotime($this->start_time) > strtotime($this->end_time)) {
            $this->addError('end_time', 'End time can not be less than start time');
        }
    }

    public static function getActiveDays($doctor_id, $clinic_id) {

        $list = self::find()->byDoctorId($doctor_id)->byClinicId($clinic_id)->groupBy(['day'])->all();
        $data = array();
        foreach ($list as $val) {
            if ($val->day >= 0) {
                $data[] = $val->day;
            }
        }

        return $data;
    }

    public static function getDoctorScheduel($doctor_id, $post) {
        $data = self::find()->byDoctorId($doctor_id)
                ->byScheduleGroup($post['schedule_group'])
                ->all();
        return $data;
    }

    public static function getDoctorScheduelByDoctor($user_id, $post, $is_clinic = 0) {
        $data = self::find()->byDoctorId($post['doctor_id'])->byClinicId($post['clinic_id'])->byDateRangeNew($post['date'])->byUtcday($post['day'])->orderBy(['utc_day' => SORT_ASC, 'utc_start_time' => SORT_ASC])->all();
        $all_days = array('sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday');
        $arr = array();

        foreach ($data as $val) {

            $con_utc_day = $val['utc_day'];
            $str = $all_days[$con_utc_day] . ' this week';
            $utcdate = date("Y-m-d", strtotime($str));

            $sdt = date('Y-m-d', strtotime($utcdate)) . " " . $val['utc_start_time'];
            $edt = date('Y-m-d', strtotime($utcdate)) . " " . $val['utc_end_time'];

            if (strtotime($edt) < strtotime($sdt)) {
                $edt = date('Y-m-d H:i:s', strtotime($edt . ' +1 day'));
            }

            $toTz = $post['timezone'];
            $fromTz = 'UTC';
            $con_start_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
            $con_end_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));


            $con_start_day = date('w', strtotime($con_start_time));
            $con_end_day = date('w', strtotime($con_end_time));

            $start_time = date('H:i:s', strtotime($con_start_time));
            $end_time = date('H:i:s', strtotime($con_end_time));


            if ($con_start_day != $con_end_day) {
                if ($con_start_day == $post['day']) {
                    $con_utc_day = $con_start_day;
                    $start_time = date('H:i:s', strtotime($con_start_time));
                    if ($val['duration'] == 5) {
                        $end_time = '23:55:00';
                    } elseif ($val['duration'] == 15) {
                        $end_time = '23:45:00';
                    } elseif ($val['duration'] == 30) {
                        $end_time = '23:30:00';
                    } elseif ($val['duration'] == 45) {
                        $end_time = '23:15:00';
                    } else {
                        $end_time = '23:00:00';
                    }
                }

                if ($con_end_day == $post['day']) {
                    $con_utc_day = $con_end_day;
                    $start_time = '00:00:00';
                    $end_time = date('H:i:s', strtotime($con_end_time));
                }
            } else {
                $con_utc_day = $con_start_day;
            }

            if ($con_utc_day == $post['day']) {
                $val['day'] = $con_utc_day;
                $val['start_time'] = $start_time;
                $val['end_time'] = $end_time;
                if ($is_clinic == 1) {
                    $val['appointment'] = self::clinicDailyAppointmentDetial($val, $post);
                } else {
                    $val['appointment'] = PatientAppointment::getTodayAppointmentDoctor($post);
                }
                $arr[] = $val;
            }
        }

        return $arr;
    }

    public static function clinicDailyAppointmentDetial($val, $post) {

        $inactivePatient = \common\models\PatientAppointment::getInactivePatientId();
        $appointment = \common\models\PatientAppointment::find()->byDoctorId($val['doctor_id'])->byClinicId($val['clinic_id'])->byutcStartTime($post['date'], $post['timezone'])->byStatus(['accept', 'approved', 'pending', 'entered', 'completed'])->byNotInactivePatient($inactivePatient)->byPaymentStatusIn(['paid', 'unpaid'])->all();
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
                $toTz = $post['timezone'];
                $fromTz = 'UTC';
                $dtl['start_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($app['utc_start_time'], $toTz, $fromTz)));
                $dtl['start'] = date('H:i:s', strtotime($dtl['start_time']));
                $dtl['end_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($app['utc_end_time'], $toTz, $fromTz)));
                $dtl['end'] = date('H:i:s', strtotime($dtl['end_time']));
                $dtl['status'] = $app['status'];
                $dtl['id'] = $app['id'];
                $dtl['payment_status'] = $app['payment_status'];
                $appointmentDtl[] = $dtl;
            }
        }
        $appdata = array("total" => count($appointment), "accept" => $accept, "pending" => $pending, "detail" => $appointmentDtl);
        return $appdata;
    }

    public static function getAppointments($model) {
        $data = PatientAppointment::find()->where(['doctor_schedule_id' => $model->id])->andWhere('status != :status', ['status' => 'reject'])->all();
        return $data;
    }

    public static function getDoctorScheduleBetweenStartEndDate($post) {
        $data = self::find()->byBetweenStartEndDate($post['start_date'], $post['end_date'])
                ->join('INNER JOIN', 'doctor_schedule_group', 'doctor_schedule_group.id=doctor_schedule.schedule_group')
                ->byDoctorId($post['doctor_id'])
                ->orderBy('doctor_schedule.start_time ASC');

        if (isset($post['clinic_id']) && $post['clinic_id'] != '') {
            $data->byClinicId($post['clinic_id']);
        }

        $res = $data->all();
        return $res;
    }
    
    /**
     * Get shaafe doctors schedule
     * @param type $post
     * @return type
     */
    public static function getShaafeDoctorScheduel($post) {
        $clinic = Utility::getDefaultClinic();
        if(empty($clinic)){
            return Utility::apiError(201, 'Invalid request param');
        }
        return self::getDoctorScheduleByClinic($clinic, $post, $is_clinic = 0);
    }
    /**
     * Get shaafe american doctors schedule
     * @param type $post
     * @return type
     */
    public static function getShaafeAmericanDoctorScheduel($post) {
        $clinic = Utility::getDefaultAmericanClinic();
        if(empty($clinic)){
            return Utility::apiError(201, 'Invalid request param');
        }
        return self::getDoctorScheduleByClinic($clinic, $post, $is_clinic = 0);
    }
    /**
     * Get schedule by clinic 
     * @param type $clinic
     * @param type $post
     * @param type $is_clinic
     * @return type
     */
    public static function getDoctorScheduleByClinic($clinic, $post, $is_clinic = 0) {
        $data = self::find()->byDoctorId($post['doctor_id'])->byClinicId($clinic->id)->byDateRangeNew($post['date'])->byUtcday($post['day'])->orderBy(['utc_day' => SORT_ASC, 'utc_start_time' => SORT_ASC])->all();
        $all_days = array('sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday');
        $arr = array();

        foreach ($data as $val) {

            $con_utc_day = $val['utc_day'];
            $str = $all_days[$con_utc_day] . ' this week';
            $utcdate = date("Y-m-d", strtotime($str));

            $sdt = date('Y-m-d', strtotime($utcdate)) . " " . $val['utc_start_time'];
            $edt = date('Y-m-d', strtotime($utcdate)) . " " . $val['utc_end_time'];

            if (strtotime($edt) < strtotime($sdt)) {
                $edt = date('Y-m-d H:i:s', strtotime($edt . ' +1 day'));
            }

            $toTz = $post['timezone'];
            $fromTz = 'UTC';
            $con_start_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
            $con_end_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));


            $con_start_day = date('w', strtotime($con_start_time));
            $con_end_day = date('w', strtotime($con_end_time));

            $start_time = date('H:i:s', strtotime($con_start_time));
            $end_time = date('H:i:s', strtotime($con_end_time));


            if ($con_start_day != $con_end_day) {
                if ($con_start_day == $post['day']) {
                    $con_utc_day = $con_start_day;
                    $start_time = date('H:i:s', strtotime($con_start_time));
                    if ($val['duration'] == 5) {
                        $end_time = '23:55:00';
                    } elseif ($val['duration'] == 15) {
                        $end_time = '23:45:00';
                    } elseif ($val['duration'] == 30) {
                        $end_time = '23:30:00';
                    } elseif ($val['duration'] == 45) {
                        $end_time = '23:15:00';
                    } else {
                        $end_time = '23:00:00';
                    }
                }

                if ($con_end_day == $post['day']) {
                    $con_utc_day = $con_end_day;
                    $start_time = '00:00:00';
                    $end_time = date('H:i:s', strtotime($con_end_time));
                }
            } else {
                $con_utc_day = $con_start_day;
            }

            if ($con_utc_day == $post['day']) {
                $val['day'] = $con_utc_day;
                $val['start_time'] = $start_time;
                $val['end_time'] = $end_time;
                if ($is_clinic == 1) {
                    $val['appointment'] = self::clinicDailyAppointmentDetial($val, $post);
                } else {
                    $val['appointment'] = PatientAppointment::getTodayAppointmentDoctor($post);
                }
                $arr[] = $val;
            }
        }
        return $arr;
    }

}
