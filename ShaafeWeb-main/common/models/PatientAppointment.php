<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;

use common\models\Patient;
use common\models\EmailTemplate;
use common\models\SmsTemplate;
use common\models\Doctor;
use common\models\Clinic;
use common\models\User;
use common\models\TinyUrl;

use api\models\UserNotifications;
use api\components\Utility;
use api\models\ReminderNotification;

class PatientAppointment extends base\PatientAppointment
{

    public $updated_at;
    public $patientData;
    public $doctorData;

    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'value' => Utility::getCurrentTimeZone('UTC'),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                ],
            ],
            [
                'class' => \api\components\LoggableBehavior::className(),
                'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
                'ignorePrimaryKey' => true, // default false
                'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
                'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
            ],
            [
                'class' => \common\behaviors\PatientAppointmentStatusBehavior::className(),
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['patient_id', 'doctor_id'], 'integer'],
            [['date', 'start_time', 'end_time', 'created_at', 'mode', 'app_booking_id', 'is_instant_booking', 'doctor_id', 'clinic_id', 'entered_by', 'cart_note', 'link', 'other_icd_code', 'icd_code', 'is_prescription'], 'safe'],
            [['reason_of_visit', 'status'], 'string']
        ];
    }

    public function fields()
    {
        $fields1 = parent::fields();
        $fields = [
            'reason_of_visit' => function ($model) {
                $reason = $model->reason_of_visit;
                if (\Yii::$app->language) {
                    $language = Utility::getLanguage(\Yii::$app->language);
                    $reasonForVisit = ReasonOfVisitLanguage::find()->byReason($model->reason_of_visit)->one();
                    if (!empty($language) && !empty($reasonForVisit)) {
                        $reasonByLang = ReasonOfVisitLanguage::find()->byLanguageId($language->id)->byReasonId($reasonForVisit->reason_id)->one();
                        if (!empty($reasonByLang)) {
                            $reason = $reasonByLang->reason;
                        }
                    }
                }
                return $reason;
            },
        ];
        return \yii\helpers\ArrayHelper::merge($fields1, $fields);
    }

    public function extraFields()
    {
        $fields = [

            'patient' => function ($model) {
                $patient = $model->patient;
                $patientArr = $patient->toArray();
                if (!empty($patient)) {
                    $userDetail = User::find()->byId($model->patient->user->id)->one();
                    unset($userDetail['password'], $userDetail['auth_key'], $userDetail['password_hash'], $userDetail['password_reset_token']);
                    $patientArr['user'] = $userDetail;
                    $userprofilepic = User::find()->byId($model->patient->user->id)->one();
                    $patientArr['user']['profile_picture'] = Utility::checkProfileImageExist($userprofilepic['profile_picture']);
                }
                return $patientArr;
            },
            //            'schedule' => function ($model) {
            //                $schedule = $model->doctorSchedule;
            //                return $schedule;
            //            },
            'doctor' => function ($model) {
                if (!empty($model->doctor)) {
                    $doctor = $model->doctor;
                    $doctorArr = $doctor->toArray();
                    if (!empty($doctor)) {
                        $userDetail = $model->doctor->user;
                        unset($userDetail['password'], $userDetail['auth_key'], $userDetail['password_hash'], $userDetail['password_reset_token']);
                        $doctorArr['user'] = $userDetail;
                        $doctorArr['user']['profile_picture'] = Utility::checkProfileImageExist($userDetail->profile_picture);
                        if (isset(\Yii::$app->language) && !empty(\Yii::$app->language)) {
                            $language = Utility::getLanguage(\Yii::$app->language);
                        }
                        if (empty($language)) {
                            $language = Utility::getLanguage('en');
                        }
                        if (!empty($language)) {
                            $degrees = Degrees::find()->select('degree')->byLanguageId($language->id)->byDegreeId($doctor->degree)->one();
                            $title = DoctorsTitle::find()->select('title')->byLanguageId($language->id)->byTitleId($doctor->title)->one();
                            if (!empty($degrees)) {
                                $doctorArr['degree_value'] = $degrees['degree'];
                            }
                            if (!empty($title)) {
                                $doctorArr['translated_title'] = $title['title'];
                            }
                        }
                    }
                    return $doctorArr;
                } else {
                    return [];
                }
            },
            'speciality' => function ($model) {
                if (!empty($model->doctor->doctorSpecialities)) {
                    $specialityArr = $model->doctor->doctorSpecialities;
                    if (isset(\Yii::$app->language) && !empty(\Yii::$app->language)) {
                        $language = Utility::getLanguage(\Yii::$app->language);
                    }
                    foreach ($model->doctor->doctorSpecialities as $key => $speciality) {
                        if (!empty($language)) {
                            $translatdSpeciality = SpecialityLanguage::find()->byLanguageId($language->id)->bySpecialityId($speciality->speciality->id)->one();
                            if (!empty($translatdSpeciality)) {
                                $speciality->speciality->name = $translatdSpeciality->speciality_name;
                            }
                        }
                        $specialityArr[$key]['speciality_id'] = $speciality->speciality;
                    }
                    return $specialityArr;
                } else {
                    return [];
                }
            },
            'clinic' => function ($model) {
                if (!empty($model->doctor->doctorClinics)) {
                    $clinicArr = $model->doctor->doctorClinics;
                    foreach ($model->doctor->doctorClinics as $key => $clinic) {
                        $clinicArr[$key]['clinic_id'] = $clinic->clinic;
                    }
                    return $clinicArr;
                } else {
                    return [];
                }
            },
            'doctorreviews' => function ($model) {
                if (!empty($model->doctor->doctorReiews)) {
                    $reviewRatings = $model->doctor->doctorReiews;
                    $total = 0;
                    $count = count($reviewRatings);
                    $avg = '';
                    foreach ($reviewRatings as $ratingData) {
                        $total += $ratingData->rating;
                    }
                    $avg = (($count != 0) ? round(($total / $count), 1) : 0);
                    return array('avg' => $avg, 'total_reviews' => $count);
                } else {
                    return array('avg' => 0, 'total_reviews' => 0);
                }
            },
            'address' => function ($model) {
                $addressArr = (!empty($model->doctor->user->userAddresses)) ? $model->doctor->user->userAddresses : '';

                if (!empty($addressArr)) {
                    foreach ($model->doctor->user->userAddresses as $key => $address) {
                        $addressArr[$key] = $address;
                        $addressArr[$key]['country_id'] = $address->country;
                        $addressArr[$key]['state_id'] = $address->state;
                    }
                    return $addressArr;
                } else {
                    return [];
                }
            },
            'cart' => function ($model) {

                if (!empty($model->cart_id)) {
                    $cart = Cart::find()->byId($model->cart_id)->one();
                    return $cart;
                } else {
                    return [];
                }
            },
        ];
        return $fields;
    }

    public static function find()
    {
        return new query\PatientAppointmentQuery(get_called_class());
    }

    /**
     * @updated By   
     * @desc fun() will return only paid appointment. 
     * @param type $user
     * @param array $queryParams
     * @return ActiveDataProvider
     */
    public static function getPastAppointments($user, $queryParams)
    {

        #convert given date to utc time and check upcomming appointment
        $date = $queryParams['date'];
        $fromTz = $queryParams['timezone'];
        $toTz = 'UTC';
        $pazeSize = !empty($queryParams['page_size']) ? $queryParams['page_size'] : 10;
        $queryParams['utc_date'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($date, $toTz, $fromTz)));

        if ($user['user_role'] == 'doctor') {
            $doctorDetail = Doctor::findDoctorByAttr(['user_id' => $user['id']]);
            $query = self::find()
                ->join('JOIN', 'patient', 'patient_appointment.patient_id = patient.id')
                ->join('JOIN', 'user', 'patient.user_id = user.id')
                ->byDoctorId($doctorDetail->id)->pastUtcDateCondition($queryParams);
        } else if ($user['user_role'] === 'patient') {
            $queryParams['utc_date_tow_hours'] = date('Y-m-d H:i:s', strtotime('-2 hours', strtotime($queryParams['utc_date'])));
            $patientDetail = Patient::findPatientByAttr(['user_id' => $user['id']]);
            $query = self::find()->byPatientId($patientDetail->id)->pastUtcDateConditionTwoHours($queryParams);
        } elseif ($user['user_role'] === 'nurse') {
            $clinic = NurseClinics::find()->byNurse($user['id'])->one();
            $query = self::find()->byClinicId($clinic->clinic_id)->pastUtcDateCondition($queryParams);
        }

        if (!empty($queryParams['search_name']) && $user['user_role'] == 'doctor') {
            $key = yii::$app->params['encrypt_key'];
            $query->andWhere(['LIKE', 'CAST(CONCAT(IFNULL(AES_DECRYPT(`user`.`first_name`, "' . $key . '"), `user`.`first_name`)," ", IFNULL(AES_DECRYPT(`user`.`last_name`, "' . $key . '"),`user`.`last_name`)) AS CHAR(100))', $queryParams['search_name']]);
        }
        if (!empty($queryParams['search_from_date']) && $user['user_role'] == 'doctor' && !empty($queryParams['search_to_date'])) {

            $startTime = $queryParams['search_from_date'] . ' 00:00:00';
            $endTime = $queryParams['search_to_date'] . ' 23:59:00';
            $query->andWhere(['between', 'utc_start_time', $startTime, $endTime]);
        }

        $inactivePatient = PatientAppointment::getInactivePatientId();

        $query->byNotInactivePatient($inactivePatient);
        $query->byPaymentStatus('paid');
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $pazeSize,
            ],
            'sort' => [
                'defaultOrder' => [
                    'utc_end_time' => SORT_DESC,
                ]
            ],
        ]);

        $arr = array();
        foreach ($dataProvider->getModels() as $val) {
            $sdt = $val['utc_start_time'];
            $edt = $val['utc_end_time'];
            $toTz = $queryParams['timezone'];
            $fromTz = 'UTC';
            $val['start_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
            $val['end_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
            $arr[] = $val;
        }
        $dataProvider->setModels($arr);

        return $dataProvider;
    }

    public static function getPastAppointmentsApi($user, $queryParams)
    {

        #convert given date to utc time and check upcomming appointment
        $date = date('Y-m-d', strtotime($queryParams['date'])) . " 00:00:00";
        $fromTz = $queryParams['timezone'];
        $toTz = 'UTC';
        $queryParams['utc_date'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($date, $toTz, $fromTz)));

        $patientDetail = Patient::findPatientByAttr(['user_id' => $user['id']]);
        $query = self::find()->byPatientId($patientDetail->id)->pastUtcDateConditionApi($queryParams);

        $inactivePatient = PatientAppointment::getInactivePatientId();
        $query->byNotInactivePatient($inactivePatient);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'defaultOrder' => [
                    'utc_end_time' => SORT_DESC,
                ]
            ],
        ]);

        $arr = array();
        foreach ($dataProvider->getModels() as $val) {
            $sdt = $val['utc_start_time'];
            $edt = $val['utc_end_time'];
            $toTz = $queryParams['timezone'];
            $fromTz = 'UTC';
            $val['start_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
            $val['end_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
            $arr[] = $val;
        }
        $dataProvider->setModels($arr);

        return $dataProvider;
    }

    /**
     * @updated By   
     * @desc add byPaymentStatus('paid') only paid appoint list will get by this function 
     * @param type $patient_id
     * @param array $queryParams
     * @return ActiveDataProvider
     */
    public static function getUpcomingAppointments($user_id, $queryParams)
    {

        #convert given date to utc time and check upcomming appointment
        $date = $queryParams['date'];
        $fromTz = $queryParams['timezone'];
        $toTz = 'UTC';
        $queryParams['utc_date'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($date, $toTz, $fromTz)));
        $queryParams['utc_date_two_hours'] = date('Y-m-d H:i:s', strtotime('-1 hours', strtotime($queryParams['utc_date'])));
        $query = self::find()->upcomingUtcDateCondition($queryParams)->byPaymentStatus('paid');
        if (\yii::$app->user->identity->user_role === 'patient') {
            $patientDetail = Patient::getPatientIdByUserId();
            $query->byPatientId($patientDetail);
            $query->orWhere('cart_id !=:cart_id and status!=:status and patient_id=:patient_id and status !=:cancelstatus and status !=:completedstatus and (utc_end_time =:utc_end_time or utc_end_time >=:utc_date) and payment_status=:payment_status', ['cart_id' => '', 'status' => 'reject', 'patient_id' => $patientDetail, 'cancelstatus' => 'cancelled', 'completedstatus' => 'completed', 'utc_end_time' => '0000-00-00 00:00:00', 'utc_date' => $queryParams['utc_date'], 'payment_status' => 'paid']);
        } else if (\yii::$app->user->identity->user_role === 'nurse') {
            $nurseDetail = NurseClinics::find()->byNurse($user_id)->one();
            $clinicId = $nurseDetail['clinic_id'];
            $query->byClinicId($clinicId);
            $query->orWhere('cart_id !=:cart_id and status!=:status and clinic_id=:clinic_id and status !=:cancelstatus and status !=:completedstatus and (utc_end_time =:utc_end_time or utc_end_time >=:utc_date) and payment_status=:payment_status', ['cart_id' => '', 'status' => 'reject', 'clinic_id' => $clinicId, 'cancelstatus' => 'cancelled', 'completedstatus' => 'completed', 'utc_end_time' => '0000-00-00 00:00:00', 'utc_date' => $queryParams['utc_date'], 'payment_status' => 'paid']);
        }
        $inactivePatient = PatientAppointment::getInactivePatientId();
        $query->byNotInactivePatient($inactivePatient);
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'defaultOrder' => [
                    'start_time' => SORT_ASC,
                ]
            ],
        ]);

        $arr = array();
        foreach ($dataProvider->getModels() as $val) {
            /*
                     Please uncomment this code if 24 HRS expiry case need to impliment for cart type pending appointment 
                      if($val['booking_type']==='cart' && $val['status']==='pending'){
                        $time = Utility::getTimeDifference(Utility::getCurrentTimeZone('UTC'),$val['created_at']);
                        
                        if(abs($time) > 24){
                            
                            $val['status'] = 'expired';
                        }
                    } */
            $sdt = $val['utc_start_time'];
            $edt = $val['utc_end_time'];
            $toTz = $queryParams['timezone'];
            $fromTz = 'UTC';
            $val['start_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
            $val['end_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
            $arr[] = $val;
        }
        $dataProvider->setModels($arr);

        return $dataProvider;
    }

    public static function getAppointmentsByMonth($user_id, $queryParams)
    {

        $doctorDetail = Doctor::findDoctorByAttr(['user_id' => $user_id]);
        $appointmentsArr = []; //$patient->toArray();
        if (empty($doctorDetail)) {
            return Utility::apiError('201', 'invalid_user_access');
        }
        $inactivePatient = PatientAppointment::getInactivePatientId();

        # updated at 09-01-2018
        # get only paid appointment ->byPaymentStatus('paid')

        $appointments = self::find()->byDoctorId($doctorDetail->id)->betweenDate($queryParams)->groupBy(['CAST(start_time AS DATE),CAST(utc_start_time AS DATE)'])->byStatus(['pending', 'accept', 'entered', 'approved', 'completed'])->byNotInactivePatient($inactivePatient)->byPaymentStatus('paid')->all();
        foreach ($appointments as $key => $data) {
            $appointments[$key] = $appointments[$key]->toArray();
            $sdt = $appointments[$key]['utc_start_time'];
            $edt = $appointments[$key]['utc_end_time'];
            $toTz = $queryParams['timezone'];
            $fromTz = 'UTC';
            //                    $appointments[$key]['start_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
            //                    $appointments[$key]['end_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
            $appointment_date_utc = date('Y-m-d', strtotime($appointments[$key]['utc_start_time']));
            $appointments[$key]['date'] = date('Y-m-d', strtotime(Utility::converToTz($appointments[$key]['utc_start_time'], $toTz, $fromTz)));
            # ->byPaymentStatus('paid') get only paid appointment
            # updated at 09-01-2018
            $result = self::find()->byDoctorId($doctorDetail->id)->byutcStartTime($appointment_date_utc, 'UTC')->byStatus(['pending', 'accept', 'entered', 'approved', 'completed'])->byPaymentStatus('paid')->all();
            $data = array();
            foreach ($result as $res) {
                $sdt = $res['utc_start_time'];
                $edt = $res['utc_end_time'];
                $toTz = $queryParams['timezone'];
                $fromTz = 'UTC';

                $res['start_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
                $res['end_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
                $res['date'] = date('Y-m-d', strtotime($res['start_time']));
                $data[] = $res;
            }

            $appointments[$key]['appointments'] = $data;
        }
        return $appointments;
    }

    public static function getAppointmentsByMonthCount($user_id, $queryParams)
    {

        $doctorDetail = Doctor::findDoctorByAttr(['user_id' => $user_id]);
        $appointmentsArr = []; //$patient->toArray();
        if (empty($doctorDetail)) {
            return Utility::apiError('201', 'invalid_user_access');
        }
        $inactivePatient = PatientAppointment::getInactivePatientId();
        #get all appointment list
        $appointments = self::find()->byDoctorId($doctorDetail->id)->betweenDate($queryParams)->byStatus(['pending', 'accept', 'entered', 'approved', 'completed'])->byNotInactivePatient($inactivePatient)->byPaymentStatus('paid')->all(); //->groupBy(['CAST(start_time AS DATE),CAST(utc_start_time AS DATE)'])
        foreach ($appointments as $key => $data) {
            $sdt = $data['utc_start_time'];
            $edt = $data['utc_end_time'];
            $toTz = $queryParams['timezone'];
            $fromTz = 'UTC';
            $key = date('Y-m-d', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
            $appointmentsArr[$key][] = $data;
        }
        return $appointmentsArr;
    }

    public static function getAppointmentsByMonthByClinic($clinic_id, $queryParams)
    {

        $clinicDetail = Clinic::findClinicByAttr(['id' => $clinic_id]);
        $appointmentsArr = []; //$patient->toArray();
        if (empty($clinicDetail)) {
            return Utility::apiError('201', 'invalid_user_access');
        }

        $patientDetail = Patient::find()->byClinicId($clinic_id)->all();
        $patientIdarr = array();
        if (count($patientDetail) > 0) {
            foreach ($patientDetail as $pat) {
                $patientIdarr[] = $pat->id;
            }
        }

        $inactivePatient = PatientAppointment::getInactivePatientId();
        $appointments = self::find()
            //                            ->join('join', 'doctor_clinics doc_clinic', 'doc_clinic.doctor_id = patient_appointment.doctor_id')
            //                            ->join('join', 'clinic', 'clinic.id = doc_clinic.clinic_id')
            //                            ->andWhere(['clinic.id' => $clinicDetail->id])
            ->andFilterWhere(['in', 'patient_appointment.patient_id', $patientIdarr])
            ->betweenDate($queryParams)
            ->groupBy(['CAST(start_time AS DATE),CAST(utc_start_time AS DATE)'])
            ->byStatus(['pending', 'accept', 'entered', 'approved', 'completed'])
            ->byNotInactivePatient($inactivePatient)
            ->all();
        foreach ($appointments as $key => $data) {
            $appointments[$key] = $appointments[$key]->toArray();

            $sdt = $appointments[$key]['utc_start_time'];
            $edt = $appointments[$key]['utc_end_time'];
            $toTz = $queryParams['timezone'];
            $fromTz = 'UTC';
            //                    $appointments[$key]['start_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
            //                    $appointments[$key]['end_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
            $appointments[$key]['date'] = date('Y-m-d', strtotime($appointments[$key]['utc_start_time']));
            $result = self::find()
                //                                ->join('join', 'doctor_clinics doc_clinic', 'doc_clinic.doctor_id = patient_appointment.doctor_id')
                //                                ->join('join', 'clinic', 'clinic.id = doc_clinic.clinic_id')
                //                                ->andWhere(['clinic.id' => $clinicDetail->id])
                ->andFilterWhere(['in', 'patient_appointment.patient_id', $patientIdarr])
                ->byutcStartTime($appointments[$key]['date'], $queryParams['timezone'])
                ->byStatus(['pending', 'accept', 'entered', 'approved', 'completed'])
                ->all();
            $data = array();
            foreach ($result as $res) {
                $sdt = $res['utc_start_time'];
                $edt = $res['utc_end_time'];
                $toTz = $queryParams['timezone'];
                $fromTz = 'UTC';

                $res['start_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
                $res['end_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
                $res['date'] = date('Y-m-d', strtotime($res['start_time']));

                $res['doctor_id'] = $res->doctor;
                $res['doctor_id']->user_id = $res->doctor->user;
                $res['patient_id'] = $res->patient;
                $res['patient_id']->user_id = $res->patient->user;
                $res['patient_id']['user_id']->profile_picture = \api\components\Utility::checkProfileImageExist($res->patient->user->profile_picture);
                $data[] = $res;
            }

            $appointments[$key]['appointments'] = $data;
        }
        return $appointments;
    }

    public static function getAppointmentsByDate($user_id, $queryParams)
    {
        $doctorDetail = Doctor::findDoctorByAttr(['user_id' => $user_id]);
        if (empty($doctorDetail)) {
            return Utility::apiError('201', 'invalid_user_access');
        }
        $appointments = self::find()->byDoctorId($doctorDetail->id)->byStatus(['pending', 'accept', 'entered', 'approved', 'completed'])->byPaymentStatus('paid');

        if (isset($queryParams['isList']) && $queryParams['isList'] == 'rightbar') {
            #for show appointment next 2 hours also 
            $appointments = $appointments->byutcStartTime2hrs($queryParams['date'], $queryParams['timezone']);
        } else {
            $appointments = $appointments->byutcStartTime($queryParams['date'], $queryParams['timezone']);
        }

        $inactivePatient = PatientAppointment::getInactivePatientId();
        $appointments->byNotInactivePatient($inactivePatient);

        $dataProvider = new ActiveDataProvider([
            'query' => $appointments,
            'pagination' => false,
            'sort' => [
                'defaultOrder' => [
                    'start_time' => SORT_ASC,
                ]
            ],
        ]);
        $arr = array();
        foreach ($dataProvider->getModels() as $val) {
            $sdt = $val['utc_start_time'];
            $edt = $val['utc_end_time'];

            $toTz = $queryParams['timezone'];
            $fromTz = 'UTC';
            $val['start_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
            $val['end_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
            $arr[] = $val;
        }
        $dataProvider->setModels($arr);

        return $dataProvider;
    }

    public static function getAppointmentBySchedule($timezone = 'Europe/Athens', $date = '', $appointment_id = '', $doctor_id = '', $clinic_id = '')
    {

        $query = self::find()->byutcStartTime($date, $timezone)->byStatus(['accept', 'approved', 'pending', 'entered', 'completed']);

        $inactivePatient = PatientAppointment::getInactivePatientId();
        $query->byNotInactivePatient($inactivePatient);

        if ($appointment_id != '') {
            $query->byId($appointment_id);
        } else {
            if ($doctor_id != '' && $clinic_id != '') {
                $query->byDoctorId($doctor_id)->byClinicId($clinic_id);
            }
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => false,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_ASC,
                ]
            ],
        ]);

        $arr = array();
        foreach ($dataProvider->getModels() as $val) {
            $sdt = $val['utc_start_time'];
            $edt = $val['utc_end_time'];
            $toTz = $timezone;
            $fromTz = 'UTC';
            $val['start_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
            $val['end_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
            $arr[] = $val;
        }
        $dataProvider->setModels($arr);

        return $dataProvider;
    }

    /**
     * Function will use for change status of appointment
     * Function will use for send mail to clinic , patient, and doctor when calcel an appointment
     * @param type $data
     * {$patientInfo} store information about patient
     * {$clinicInfo} store information about patient's clinic   
     * {$clinicLogo} store logo of clinic   
     * {$doctorInfo} store doctor information that has fixed appointment with patient
     * {$template} email templete that will be send to clinic , patient, and doctor when booked an appointment
     */
    public static function updateStatus($data)
    {

        $appointment = self::findAppointmentByAttr(['id' => $data['appointment_id']]);

        if (!empty($appointment)) {
            if ($data['status'] == 'cancelled' && $appointment->doctor_id == '' && $appointment->booking_type === 'cart') {
                if (\yii::$app->user->identity->user_role == 'patient' || \yii::$app->user->identity->user_role == 'nurse') {
                    if ($appointment->entered_by && $appointment->entered_by !== \yii::$app->user->identity->user_role) {
                        return Utility::apiError('cannot_cancel_appointment');
                    }
                }
                $tmpData = [];
                $tmpData['clinic_user_id'] = $appointment->clinic->user_id;
                $tmpData['patient_user_id'] = $appointment->patient->user_id;

                $model = self::deleteAll(['id' => $data['appointment_id']]);
                return $tmpData;
            }
            $isInstantBooking = $appointment->is_instant_booking;
            $patientInfo = Patient::findOne(['id' => $appointment->patient_id]);
            $doctorInfo = Doctor::findOne(['id' => $appointment->doctor_id]);
            $clinicInfo = Clinic::find()->where(['id' => $patientInfo->clinic_id])->one();
            $appointment_utc_time = $appointment->utc_start_time;
            $appointment_start_time = $appointment->start_time;
            $appointmentDate = date('m-d-Y', strtotime($appointment_start_time));
            $appointmentTime = date('h:i A', strtotime($appointment_start_time));

            $patientAlert = json_decode($patientInfo->user->recieve_alert_on);
            $doctorAlert = json_decode($doctorInfo->user->recieve_alert_on);
            $clinicAlert = json_decode($clinicInfo->user->recieve_alert_on);
            $admin_email = Utility::getConfig('admin_email');

            if ($data['status'] == 'cancelled') {

                $currentUTCTime = Utility::getCurrentTimeZone('UTC');
                $appUTCTime = $appointment->utc_start_time;
                $currentUTCTime = date('Y-m-d H:i:s', strtotime($currentUTCTime)); // = (strtotime($currentUTCTime)+

                //$timeDiff = round((strtotime($appUTCTime) - strtotime($currentUTCTime))/3600, 1);
                if (($appUTCTime < $currentUTCTime) && ($appUTCTime == $currentUTCTime)) {
                    //                            if(strtotime($currentUTCTime) > strtotime($appUTCTime)){
                    return Utility::apiError(201, 'cannot_cancel_appointment');
                    //                            }
                }
                $template = EmailTemplate::find()->byTitle('appointment_cancel')->one();
                //                        $link = Utility::getAppLinkUrl($clinicInfo->id); // added
                $link = TinyUrl::getTinyUrl(Utility::getAppLinkUrl($clinicInfo->id));
                $clinicLogo = Utility::checkClinicEmailLogoExist($clinicInfo->logo, 'logo/thumb');
                $templateContent = [
                    '{%patient_name%}' => ucfirst($patientInfo->user->first_name) . " " . ucfirst($patientInfo->user->last_name),
                    '{%doctor_name%}' => $doctorInfo->title . '.' . " " . ucfirst($doctorInfo->user->last_name),
                    '{%reason_of_visit%}' => $appointment->reason_of_visit,
                    '{%clinic_name%}' => ucwords($patientInfo->clinic->clinic_name),
                    '{%date%}' => date('d-M-Y', strtotime($appointment['date'])),
                    '{%time%}' => date('h:i A', strtotime($appointment['start_time'])),
                    '{%logo%}' => $clinicLogo,
                    '{%link%}' => $link // added
                ];
                $content = Utility::changeValues($templateContent, $template->content);
                /**
                 * $isInstantBooking in case of instant booking delete the doctor schedule and doctor schedule group also
                 */
                //                        if ($isInstantBooking == 1) {
                //                            $docSche = DoctorSchedule::find()->byId($appointment->doctor_schedule_id)->one();
                //                            if ($docSche) {
                //                                $schedules = DoctorSchedule::find()->byScheduleGroup($docSche->schedule_group)->all();
                //                                if (count($schedules) == 1) {
                //                                    DoctorScheduleGroup::deleteAll(['id' => $docSche->schedule_group]);
                //                                }
                //                            }
                //                        }

                /**
                 * remove reminder notifications
                 */
                ReminderNotification::removeReminderNotification($appointment);


                $model = self::deleteAll(['id' => $data['appointment_id']]);

                // Save notification after appointment calcellation by patient
                self::saveCncelNotification($data['appointment_id'], $clinicInfo->id, $doctorInfo->id, $patientInfo->id, 'cancel_appointment', $appointment_utc_time);

                if ($model) {

                    /**
                     * - if clinic is healthlink , mail will not be sent
                     * - 
                     */
                    if ($clinicInfo->clinic_id != 'healthlink') {

                        // In case if patient does not enter his/her email then email is sent to only doctor and clinic    
                        //                                self::sendMailToDoctorClinic($doctorAlert, $clinicAlert, $admin_email, $clinicInfo, $doctorInfo, $content);
                        self::sendMailToDoctorClinic($doctorAlert, $clinicAlert, $admin_email, $clinicInfo, $doctorInfo, $patientInfo, $appointment);

                        if (!empty($patientInfo->user->email)) {
                            if (!empty($patientAlert) && $patientAlert->email != '') {
                                $admin_email = self::getPatientClinicEmail($patientInfo);
                                Utility::sendEmail($patientInfo->user->email, $admin_email[0], '', "Appointment Cancelled", $content, $admin_email[1]);
                            }
                        }


                        /*
                                 * send message to patient if patient enable sms in settings
                                 */
                        if (!empty($patientAlert) && $patientAlert->sms != '') {
                            self::sendCancelMessageToPatient($doctorInfo, $patientInfo, $appointmentDate, $appointmentTime);
                        }
                        /*
                                 * send message to doctor if doctor enable sms in settings
                                 */
                        if (!empty($doctorAlert) && $doctorAlert->sms != '') {
                            self::sendCancelMessageToDoctor($doctorInfo, $patientInfo, $appointmentDate, $appointmentTime);
                        }
                        /*
                                 * send message to clinic if clinic enable sms in settings
                                 */
                        if (!empty($clinicAlert) && $clinicAlert->sms != '') {
                            self::sendCancelMessageToClinic($doctorInfo, $patientInfo, $clinicInfo, $appointmentDate, $appointmentTime);
                        }
                    }

                    return array("patient_user_id" => $patientInfo->user->id, "doctor_user_id" => $doctorInfo->user->id, "clinic_user_id" => $clinicInfo->user->id);
                    // return $result;
                } else {
                    return false;
                }
            } else {
                $booking_type = '';
                if (isset($appointment->booking_type)) {
                    $booking_type = $appointment->booking_type;
                }
                if (strtolower($data['status']) == 'admit') {
                    $room_id = '';
                    if (isset($appointment->code)) {
                        $room_id = $appointment->code;
                    }

                    $booking_type = '';
                    if (isset($appointment->booking_type)) {
                        $booking_type = $appointment->booking_type;
                    }
                    if ($appointment->mode !== 'phone') {
                        self::saveCncelNotification($appointment->id, $clinicInfo->id, $doctorInfo->id, $patientInfo->id, 'admit_appointment', $appointment_utc_time, $room_id, $booking_type);
                    }
                    # update Careclix Emr counter
                    if ($clinicInfo->clinic_id != 'C2MD2017') {

                        /**
                         * - this function will call a command 
                         * - process will not wait for command line responce 
                         * - 
                         */
                        \api\models\Emr::callCmdUpdatePatientVisit($patientInfo, $appointment);
                    }
                    return array("patient_user_id" => $patientInfo->user->id, "doctor_user_id" => $doctorInfo->user->id, "clinic_user_id" => $clinicInfo->user->id);
                } else {
                    $appointment->status = strtolower($data['status']);
                    if (strtolower($data['status']) == 'entered') {
                        if (\yii::$app->user->identity->user_role === 'nurse') {
                            $appointment->entered_by = 'nurse';
                        } else {
                            $appointment->entered_by = 'patient';
                        }
                    }

                    if ($appointment->save(false)) {
                        if ($appointment->status == 'accept') {
                            if (!empty($patientInfo->user->email)) {
                                if (!empty($patientAlert) && $patientAlert->email != '') {

                                    /**
                                     * - if clinic is healthlink , mail will not be sent
                                     * - 
                                     */
                                    if ($clinicInfo->clinic_id != 'healthlink') {
                                        self::sendAcceptMail($doctorAlert, $clinicAlert, $patientAlert, $admin_email, $clinicInfo, $doctorInfo, $patientInfo, $appointment);
                                    }
                                }
                            }
                            /**
                             * add reminder notifications
                             */
                            ReminderNotification::addReminderNotification($appointment);

                            self::saveCncelNotification($appointment->id, $clinicInfo->id, $doctorInfo->id, $patientInfo->id, 'accept_appointment', $appointment_utc_time, '', $booking_type);
                        }
                        if ($appointment->status == 'reject') {
                            if (!empty($patientInfo->user->email)) {
                                if (!empty($patientAlert) && $patientAlert->email != '') {
                                    /**
                                     * - if clinic is healthlink , mail will not be sent
                                     * - 
                                     */
                                    if ($clinicInfo->clinic_id != 'healthlink') {
                                        self::sendRejectMail($doctorAlert, $clinicAlert, $patientAlert, $admin_email, $clinicInfo, $doctorInfo, $patientInfo, $appointment);
                                    }
                                }
                            }
                            self::saveCncelNotification($appointment->id, $clinicInfo->id, $doctorInfo->id, $patientInfo->id, 'reject_appointment', $appointment_utc_time, '', $booking_type);
                        }
                        if ($appointment->status == 'entered') {
                            self::saveCncelNotification($appointment->id, $clinicInfo->id, $doctorInfo->id, $patientInfo->id, 'enter_appointment', $appointment_utc_time, '', $booking_type);
                            //                                    if (\yii::$app->user->identity->user_role === 'nurse') {
                            //                                        self::saveCncelNotification($appointment->id, $clinicInfo->id, $doctorInfo->id, $patientInfo->id, 'entered_by_nurse', $appointment_utc_time, '', $booking_type);
                            //                                    }
                        }

                        if ($appointment->status == 'completed') {
                            if (!empty($patientInfo->user->email)) {
                                if (!empty($patientAlert) && $patientAlert->email != '') {

                                    /**
                                     * - if clinic is healthlink , mail will not be sent
                                     * - 
                                     */
                                    if ($clinicInfo->clinic_id != 'healthlink') {
                                        if (isset($clinicInfo->email_sent_from) && !empty($clinicInfo->email_sent_from)) {
                                            $admin_email = $clinicInfo->email_sent_from;
                                        }

                                        self::sendSurveyMail($doctorAlert, $clinicAlert, $patientAlert, $admin_email, $clinicInfo, $doctorInfo, $patientInfo, $appointment);
                                    }
                                }
                            }
                            # update Careclix Emr counter
                            if ($clinicInfo->clinic_id != 'C2MD2017' && $appointment->mode !== 'video') {
                                \api\models\Emr::callUpdatePatientVisit($clinicInfo, $doctorInfo, $patientInfo, $appointment);
                            }
                        }
                        return array("patient_user_id" => $patientInfo->user->id, "doctor_user_id" => $doctorInfo->user->id, "clinic_user_id" => $clinicInfo->user->id);
                    } else {
                        return false;
                    }
                }
            }
        } else {
            return false;
        }
    }

    //            public static function sendMailToDoctorClinic($doctorAlert, $clinicAlert, $admin_email, $clinicInfo, $doctorInfo, $content) {
    public static function sendMailToDoctorClinic($doctorAlert, $clinicAlert, $admin_email, $clinicInfo, $doctorInfo, $patientInfo, $appointment)
    {
        // changes start
        $clinicTemplate = EmailTemplate::find()->byTitle('appointment_cancel_clinic')->one();
        $doctorTemplate = EmailTemplate::find()->byTitle('appointment_cancel_doctor')->one();
        $clinicLogo = Utility::checkClinicEmailLogoExist($clinicInfo->logo, 'logo/thumb');
        $templateContent = [
            '{%patient_name%}' => ucfirst($patientInfo->user->first_name) . " " . ucfirst($patientInfo->user->last_name),
            '{%doctor_name%}' => $doctorInfo->title . '.' . " " . ucfirst($doctorInfo->user->last_name),
            //                    '{%text%}' => 'you',
            '{%reason_of_visit%}' => $appointment->reason_of_visit,
            '{%clinic_name%}' => ucwords($patientInfo->clinic->clinic_name),
            '{%date%}' => date('d-M-Y', strtotime($appointment['date'])),
            '{%time%}' => date('h:i A', strtotime($appointment['start_time'])),
            '{%logo%}' => $clinicLogo,
        ];
        $clinicContent = Utility::changeValues($templateContent, $clinicTemplate->content);
        $doctorContent = Utility::changeValues($templateContent, $doctorTemplate->content);
        // changes end               
        if (!empty($clinicAlert) && $clinicAlert->email != '') {
            Utility::sendEmail($clinicInfo->user->email, $admin_email, '', "Appointment Cancelled", $clinicContent);
        }
        if (!empty($doctorAlert) && $doctorAlert->email != '') {
            if (isset($patientInfo->clinic->user->email) && !empty($patientInfo->clinic->user->email)) {
                $admin_email = $patientInfo->clinic->user->email;
            }
            Utility::sendEmail($doctorInfo->user->email, $admin_email, '', "Appointment Cancelled", $doctorContent);
        }
    }

    /*
             * Send mail when appointment is accepted
             */

    public static function sendAcceptMail($doctorAlert, $clinicAlert, $patientAlert, $admin_email, $clinicInfo, $doctorInfo, $patientInfo, $appointment)
    {
        $clinicTemplate = EmailTemplate::find()->byTitle('appointment_accept_clinic')->one();
        $doctorTemplate = EmailTemplate::find()->byTitle('appointment_accept_doctor')->one();
        if (!empty($clinicInfo) && ($clinicInfo['clinic_id'] === 'IDA')) {
            $patientTemplate = EmailTemplate::find()->byTitle('ida_appointment_accept_patient')->one();
        } else {
            $patientTemplate = EmailTemplate::find()->byTitle('appointment_accept_patient')->one();
        }
        $clinicLogo = Utility::checkClinicEmailLogoExist($clinicInfo->logo, 'logo/thumb');
        $templateContent = [
            '{%patient_name%}' => ucfirst($patientInfo->user->first_name) . " " . ucfirst($patientInfo->user->last_name),
            '{%doctor_name%}' => $doctorInfo->title . '.' . " " . ucfirst($doctorInfo->user->last_name),
            '{%reason_of_visit%}' => $appointment->reason_of_visit,
            '{%clinic_name%}' => ucwords($patientInfo->clinic->clinic_name),
            '{%date%}' => date('d-M-Y', strtotime($appointment['date'])),
            '{%time%}' => date('h:i A', strtotime($appointment['start_time'])),
            '{%logo%}' => $clinicLogo,
        ];
        $clinicContent = Utility::changeValues($templateContent, $clinicTemplate->content);
        $doctorContent = Utility::changeValues($templateContent, $doctorTemplate->content);
        $patientContent = Utility::changeValues($templateContent, $patientTemplate->content);
        if (!empty($clinicAlert) && $clinicAlert->email != '') {
            Utility::sendEmail($clinicInfo->user->email, $admin_email, '', "Appointment Accepted", $clinicContent);
        }

        if (!empty($doctorAlert) && $doctorAlert->email != '') {
            $admin_email = self::getPatientClinicEmail($patientInfo);
            Utility::sendEmail($doctorInfo->user->email, $admin_email[0], '', "Appointment Accepted", $doctorContent, $admin_email[1]);
        }

        if (!empty($patientAlert) && $patientAlert->email != '') {
            $admin_email = self::getPatientClinicEmail($patientInfo);
            Utility::sendEmail($patientInfo->user->email, $admin_email[0], '', "Appointment Accepted", $patientContent, $admin_email[1]);
        }
    }

    /*
             * Send mail when appointment is rejected
             */

    public static function sendRejectMail($doctorAlert, $clinicAlert, $patientAlert, $admin_email, $clinicInfo, $doctorInfo, $patientInfo, $appointment)
    {
        $clinicTemplate = EmailTemplate::find()->byTitle('appointment_reject_clinic')->one();
        $doctorTemplate = EmailTemplate::find()->byTitle('appointment_reject_doctor')->one();
        $patientTemplate = EmailTemplate::find()->byTitle('appointment_reject_patient')->one();

        $clinicLogo = Utility::checkClinicEmailLogoExist($clinicInfo->logo, 'logo/thumb');
        $templateContent = [
            '{%patient_name%}' => ucfirst($patientInfo->user->first_name) . " " . ucfirst($patientInfo->user->last_name),
            '{%doctor_name%}' => $doctorInfo->title . '.' . " " . ucfirst($doctorInfo->user->last_name),
            '{%reason_of_visit%}' => $appointment->reason_of_visit,
            '{%clinic_name%}' => ucwords($patientInfo->clinic->clinic_name),
            '{%date%}' => date('d-M-Y', strtotime($appointment['date'])),
            '{%time%}' => date('h:i A', strtotime($appointment['start_time'])),
            '{%logo%}' => $clinicLogo,
        ];
        $clinicContent = Utility::changeValues($templateContent, $clinicTemplate->content);
        $doctorContent = Utility::changeValues($templateContent, $doctorTemplate->content);
        $patientContent = Utility::changeValues($templateContent, $patientTemplate->content);

        if (!empty($clinicAlert) && $clinicAlert->email != '') {
            Utility::sendEmail($clinicInfo->user->email, $admin_email, '', "Appointment Rejected", $clinicContent);
        }
        if (!empty($doctorAlert) && $doctorAlert->email != '') {
            $admin_email = self::getPatientClinicEmail($patientInfo);
            Utility::sendEmail($doctorInfo->user->email, $admin_email[0], '', "Appointment Rejected", $doctorContent, $admin_email[1]);
        }

        if (!empty($patientAlert) && $patientAlert->email != '') {
            $admin_email = self::getPatientClinicEmail($patientInfo);
            Utility::sendEmail($patientInfo->user->email, $admin_email[0], '', "Appointment Rejected", $patientContent, $admin_email[1]);
        }
    }

    public static function sendSurveyMail($doctorAlert, $clinicAlert, $patientAlert, $admin_email, $clinicInfo, $doctorInfo, $patientInfo, $appointment)
    {
        $patientTemplate = EmailTemplate::find()->byTitle('survey')->one();

        $clinicLogo = Utility::checkClinicEmailLogoExist($clinicInfo->logo, 'logo/thumb');
        $templateContent = [
            '{%patient_name%}' => ucfirst($patientInfo->user->first_name) . " " . ucfirst($patientInfo->user->last_name),
            '{%doctor_name%}' => $doctorInfo->title . '.' . " " . ucfirst($doctorInfo->user->last_name),
            '{%clinic_name%}' => ucwords($patientInfo->clinic->clinic_name),
            '{%logo%}' => $clinicLogo,
        ];
        $survey = $patientInfo->clinic->survey;
        if (!empty($survey)) {
            $templateContent['{%link%}'] = $survey->survey_link;
            $patientContent = Utility::changeValues($templateContent, $patientTemplate->content);

            if ($survey->send_in_mail == 'yes') {

                Utility::sendEmail($patientInfo->user->email, $admin_email, '', "Survey on successful completion of your video consultation", $patientContent);
            }
        }
    }

    public static function findAppointmentByAttr($attr)
    {
        $patient = self::find()->where($attr)->one();
        return $patient;
    }

    public static function checkbookedSlots($post)
    {
        $fromTz = 'Europe/Athens';
        if (isset($post['timezone']) && $post['timezone'] != '') $fromTz = $post['timezone'];

        $endUtcTimeStamp = strtotime(Utility::converToTz($post['start_time'], 'UTC', $fromTz));
        $currentUtcTimeStamp = strtotime(Utility::getCurrentTimeZone('UTC'));
        if ($endUtcTimeStamp < $currentUtcTimeStamp) return true;

        $date = date_create($post['start_time']);
        if (isset($post['patient_id'])) {
            $patient = Patient::find()->byId($post['patient_id'])->one();
            if (isset($patient->clinic_id)) {
                $satrtTime = date_format($date, 'Y-m-d H:i:s');
                $slot = self::find()->where(['clinic_id' => $patient->clinic_id, 'doctor_id' => $post['doctor_id'], 'start_time' => $satrtTime, 'status' => 'accept'])
                    ->orWhere(['clinic_id' => $patient->clinic_id, 'doctor_id' => $post['doctor_id'], 'start_time' => $satrtTime, 'status' => 'pending'])
                    ->orWhere(['clinic_id' => $patient->clinic_id, 'doctor_id' => $post['doctor_id'], 'start_time' => $satrtTime, 'status' => 'entered'])
                    ->one();

                if (!empty($slot)) {
                    return true;
                } else {
                    return false;
                }
            }
        }
    }

    public static function checkOtherBookedSlots($id, $post)
    {
        $date = date_create($post['start_time']);
        if (isset($post['patient_id'])) {
            $patient = Patient::find()->byId($post['patient_id'])->one();
            if (isset($patient->clinic_id)) {
                $satrtTime = date_format($date, 'Y-m-d H:i:s');
                $slot = self::find()->where(['clinic_id' => $patient->clinic_id, 'doctor_id' => $post['doctor_id'], 'start_time' => $satrtTime, 'status' => 'accept'])
                    ->orWhere(['clinic_id' => $patient->clinic_id, 'doctor_id' => $post['doctor_id'], 'start_time' => $satrtTime, 'status' => 'pending'])
                    ->orWhere(['clinic_id' => $patient->clinic_id, 'doctor_id' => $post['doctor_id'], 'start_time' => $satrtTime, 'status' => 'entered'])
                    ->andWhere('id != :id', ['id' => $id])
                    ->one();

                if (!empty($slot)) {
                    return true;
                } else {
                    return false;
                }
            }
        }
    }

    public static function getInactivePatientId()
    {
        $subquery = User::find()->byType('patient')->byStatus('inactive')->all();
        $inactivePatient = array();
        foreach ($subquery as $key) {
            $patientdata = Patient::find()->byUserId($key->id)->one();
            if (isset($patientdata['id'])) {
                $inactivePatient[] = $patientdata['id'];
            }
        }
        return $inactivePatient;
    }

    public static function saveCncelNotification($appointment_id, $clinic_id, $doctor_id, $patient_id, $notification_subject, $datetime, $room_id = '', $booking_type = '')
    {
        $data = array();

        $notification_id = Notification::find()->where(['subject' => $notification_subject])->one();  # 5 for cancel appointment
        if (isset($notification_id['id'])) {
            $notification['notification_id'] = $notification_id['id'];
        } else {
            $notification['notification_id'] = 0;
        }
        $notification['custom_fields'] = array("clinic_id" => $clinic_id, "doctor_id" => $doctor_id, "patient_id" => $patient_id, "appointment_id" => $appointment_id, "date_time" => $datetime, "room_id" => $room_id, "booking_type" => $booking_type);

        if (\yii::$app->user->identity->user_role != 'clinic') {
            $clinicInfo = Clinic::find()->where(['id' => $clinic_id])->one();
            $notification['to_user_id'] = $clinicInfo['user_id'];
            $clinicNotification = \api\models\UserNotifications::addDashboardNotification($notification);
            if ($clinicNotification) {
                $data['clinic_id'] = $clinicInfo['user_id'];
            }
        }

        if (\yii::$app->user->identity->user_role != 'doctor') {
            $doctorInfo = \common\models\Doctor::find()->where(['id' => $doctor_id])->one();
            $notification['to_user_id'] = $doctorInfo['user_id'];
            $doctorNotification = \api\models\UserNotifications::addDashboardNotification($notification);
            if ($doctorNotification) {
                $data['doctor_id'] = $doctorInfo['user_id'];
            }
        }
        //                if ($notification_subject === 'cancel_appointment') {
        if (\yii::$app->user->identity->user_role != 'patient') {
            $patientInfo = \common\models\Patient::find()->where(['id' => $patient_id])->one();
            $notification['to_user_id'] = $patientInfo['user_id'];
            $doctorNotification = \api\models\UserNotifications::addDashboardNotification($notification);
            if ($doctorNotification) {
                $data['patient_id'] = $patientInfo['user_id'];
            }
        }
        //                }
        return $data;
    }

    /*
             * Send message to patient upon canceling appointment  
             */

    public static function sendCancelMessageToPatient($doctorInfo, $patientInfo, $appointmentDate, $appointmentTime)
    {
        $data = [];
        if ($patientInfo->user->send_message_on == 'phone_number') {
            $data['country_code'] = $patientInfo->user->country_code;
            $data['phone_number'] = $patientInfo->user->phone_number;
        } else if (!empty($patientInfo->user->alternate_number)) {
            $data['country_code'] = $patientInfo->user->alt_country_code;
            $data['phone_number'] = $patientInfo->user->alternate_number;
        } else {
            $data['country_code'] = $patientInfo->user->country_code;
            $data['phone_number'] = $patientInfo->user->phone_number;
        }

        $template = SmsTemplate::find()->byTitle('appointment_cancel')->one();
        $templateData = [
            '{%patient_name%}' => ucfirst($patientInfo->user->first_name) . " " . ucfirst($patientInfo->user->last_name),
            '{%doctor_name%}' => ucfirst($doctorInfo->title) . '. ' . ucfirst($doctorInfo->user->last_name),
            '{%clinic_name%}' => $patientInfo->clinic->clinic_name,
            '{%date%}' => $appointmentDate,
            '{%time%}' => $appointmentTime,
            '{%link%}' => TinyUrl::getTinyUrl(Utility::getAppLinkUrlForMsg($patientInfo->clinic_id)), //Utility::getAppLinkUrlForMsg($patientInfo->clinic_id)
        ];
        $content = Utility::changeValues($templateData, $template->content);
        $data['message'] = $content;

        Utility::sentTwilioMessage($data);
    }

    /*
             * Send message to doctor upon canceling appointment  
             */

    public static function sendCancelMessageToDoctor($doctorInfo, $patientInfo, $appointmentDate, $appointmentTime)
    {
        $data = [];
        if ($doctorInfo->user->send_message_on == 'phone_number') {
            $data['country_code'] = $doctorInfo->user->country_code;
            $data['phone_number'] = $doctorInfo->user->phone_number;
        } else if (!empty($doctorInfo->user->alternate_number)) {
            $data['country_code'] = $doctorInfo->user->alt_country_code;
            $data['phone_number'] = $doctorInfo->user->alternate_number;
        } else {
            $data['country_code'] = $doctorInfo->user->country_code;
            $data['phone_number'] = $doctorInfo->user->phone_number;
        }

        $template = SmsTemplate::find()->byTitle('appointment_cancel_doctor')->one();
        $templateData = [
            '{%patient_name%}' => ucfirst($patientInfo->user->first_name) . " " . ucfirst($patientInfo->user->last_name),
            '{%doctor_name%}' => 'Mr. ' . ucfirst($doctorInfo->user->last_name),
            '{%clinic_name%}' => $patientInfo->clinic->clinic_name,
            '{%date%}' => $appointmentDate,
            '{%time%}' => $appointmentTime,
            '{%link%}' => TinyUrl::getTinyUrl(Utility::getAppLinkUrlForMsg())
        ];
        $content = Utility::changeValues($templateData, $template->content);
        $data['message'] = $content;


        Utility::sentTwilioMessage($data);
    }

    /*
             * Send message to clinic upon canceling appointment  
             */

    public static function sendCancelMessageToClinic($doctorInfo, $patientInfo, $clinicInfo, $appointmentDate, $appointmentTime)
    {
        $data = [];
        if (!empty($clinicInfo->user->phone_number)) {
            $data['country_code'] = $clinicInfo->user->country_code;
            $data['phone_number'] = $clinicInfo->user->phone_number;
        }

        $template = SmsTemplate::find()->byTitle('appointment_cancel_clinic')->one();
        $templateData = [
            '{%clinic_cantact_name%}' => ucfirst($clinicInfo->contact_name),
            '{%patient_name%}' => ucfirst($patientInfo->user->first_name) . " " . ucfirst($patientInfo->user->last_name),
            '{%doctor_name%}' => ucfirst($doctorInfo->title) . '. ' . ucfirst($doctorInfo->user->last_name),
            '{%clinic_name%}' => $clinicInfo->clinic_name,
            '{%date%}' => $appointmentDate,
            '{%time%}' => $appointmentTime,
            '{%link%}' => TinyUrl::getTinyUrl(Utility::getAppLinkUrlForMsg()), //Utility::getAppLinkUrlForMsg()
        ];
        $content = Utility::changeValues($templateData, $template->content);
        $data['message'] = $content;

        Utility::sentTwilioMessage($data);
    }

    /*
             * For api only
             * This function is used to get all appointments of patient (patient side)
             */

    public static function getAllAppointments($post)
    {
        $user_id = \Yii::$app->user->id;
        $patient = Patient::find()->where(['user_id' => $user_id])->one();
        $qury = PatientAppointment::find()->where(['patient_id' => $patient->id])->byPaymentStatus('paid');
        if (isset($post['status']) && $post['status'] == 'pending') {
            // to get only pending appointments
            $qury->andWhere('status = :status', ['status' => 'pending']);
        } else if (isset($post['status']) && $post['status'] == 'other') {
            // to get all appointments except pending
            $qury->andWhere('status != :status', ['status' => 'pending']);
        } else {
            $qury->andWhere(['NOT IN', 'status', ['reject', 'cancelled']]);
        }
        if (isset($post['date']) && !empty($post['date'])) {
            $date = date('Y-m-d', strtotime($post['date'])) . ' 00:00:00';

            $fromTz = $post['timezone'];
            $toTz = 'UTC';
            $utc_date = date('Y-m-d H:i:s', strtotime(Utility::converToTz($date, $toTz, $fromTz)));
            $twoHourBacktime = date('Y-m-d H:i:s', strtotime('-2 hours', strtotime($utc_date)));
            $qury->andWhere('(utc_start_time >= :date) or (utc_end_time >= :twoHrsBack and utc_end_time < :twoHrsStartdate)', ['date' => $utc_date, 'twoHrsBack' => $twoHourBacktime, 'twoHrsStartdate' => $utc_date]);
            $qury->orWhere('cart_id !=:cart_id and status!=:status and patient_id=:patient_id and status !=:cancelstatus and status !=:completedstatus and (utc_end_time =:utc_end_time or utc_end_time >=:utc_date)', ['cart_id' => '', 'status' => 'reject', 'patient_id' => $patient->id, 'cancelstatus' => 'cancelled', 'completedstatus' => 'completed', 'utc_end_time' => '0000-00-00 00:00:00', 'utc_date' => $utc_date]);
        }



        $dataProvider = new ActiveDataProvider([
            'query' => $qury,
            'pagination' => false,
            'sort' => [
                'defaultOrder' => [
                    //'id' => SORT_ASC,
                    'utc_start_time' => SORT_ASC,
                ]
            ],
        ]);

        $arr = array();
        foreach ($dataProvider->getModels() as $val) {
            $sdt = $val['utc_start_time'];
            $edt = $val['utc_end_time'];
            $toTz = $post['timezone'];
            $fromTz = 'UTC';
            $val['start_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
            $val['end_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
            //$fromTzConvert = 'Asia/Kolkata';
            $val['created_at'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($val['created_at'], $toTz, $fromTz)));
            $arr[] = $val;
        }
        $dataProvider->setModels($arr);
        return $dataProvider;
    }

    /*
             * For api only
             * Get patient's all pending appointments (Doctor side) 
             */

    public static function getAllPendingAppointments($post)
    {

        #convert given date to utc time and check pending appointment
        $date = $post['date'];
        $fromTimeZone = $post['timezone'];
        $toTz = 'UTC';
        $post['utc_date'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($date, $toTz, $fromTimeZone)));

        $user_id = \Yii::$app->user->id;
        $doctor = Doctor::find()->where(['user_id' => $user_id])->one();
        $qury = PatientAppointment::find()->where(['doctor_id' => $doctor->id])->byPaymentStatus('paid');
        $qury->andWhere('status = :status', ['status' => 'pending']);
        $qury->andWhere('utc_end_time >= :date', ['date' => $post['utc_date']]);

        $dataProvider = new ActiveDataProvider([
            'query' => $qury,
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'defaultOrder' => [
                    //'id' => SORT_DESC,
                    'start_time' => SORT_ASC,
                ]
            ],
        ]);
        $arr = array();
        foreach ($dataProvider->getModels() as $val) {
            $sdt = $val['utc_start_time'];
            $edt = $val['utc_end_time'];
            $toTz = $post['timezone'];
            $fromTz = 'UTC';
            $val['start_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
            $val['end_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
            //$fromTzConvert = 'Asia/Kolkata';
            $val['created_at'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($val['created_at'], $toTz, $fromTz)));
            $arr[] = $val;
        }
        $dataProvider->setModels($arr);
        return $dataProvider;
    }

    /*
             * For api only
             * Get patient's all appointments except pending (Doctor side) 
             */

    public static function getOtherAppointments($post)
    {
        $user_id = \Yii::$app->user->id;
        $doctor = Doctor::find()->where(['user_id' => $user_id])->one();
        $qury = PatientAppointment::find()->where(['doctor_id' => $doctor->id]);
        $qury->andWhere('status != :status', ['status' => 'pending']);

        $dataProvider = new ActiveDataProvider([
            'query' => $qury,
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ]
            ],
        ]);
        $arr = array();
        foreach ($dataProvider->getModels() as $val) {
            $sdt = $val['utc_start_time'];
            $edt = $val['utc_end_time'];
            $toTz = $post['timezone'];
            $fromTz = 'UTC';
            $val['start_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
            $val['end_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
            //$fromTzConvert = 'Asia/Kolkata';
            $val['created_at'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($val['created_at'], $toTz, $fromTz)));
            $arr[] = $val;
        }
        $dataProvider->setModels($arr);
        return $dataProvider;
    }

    /*
             * For api only (changed 28-01-2017)
             */

    public static function getAccetedAppointmentsByDate($user_id, $queryParams)
    {

        $doctorDetail = Doctor::findDoctorByAttr(['user_id' => $user_id]);
        if (empty($doctorDetail)) {
            return Utility::apiError('201', 'invalid_user_access');
        }
        $appointments = self::find()->byDoctorId($doctorDetail->id)->byutcStartTime2hrs($queryParams['date'], $queryParams['timezone'])->byStatus(['accept', 'entered', 'completed']);
        //  $appointments = self::find()->byDoctorId($doctorDetail->id)->byutcStartTime($queryParams['date'], $queryParams['timezone'])->andWhere('status != :status', ['status' => 'pending']);

        $inactivePatient = PatientAppointment::getInactivePatientId();
        $appointments->byNotInactivePatient($inactivePatient);

        $dataProvider = new ActiveDataProvider([
            'query' => $appointments,
            'pagination' => false,
            'sort' => [
                'defaultOrder' => [
                    'utc_start_time' => SORT_ASC,
                ]
            ],
        ]);


        $arr = array();
        foreach ($dataProvider->getModels() as $val) {
            $sdt = $val['utc_start_time'];
            $edt = $val['utc_end_time'];

            $toTz = $queryParams['timezone'];
            $fromTz = 'UTC';
            $val['start_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
            $val['end_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
            $arr[] = $val;
        }
        $dataProvider->setModels($arr);

        return $dataProvider;
    }

    /*
             * Get tomorrow's all appointments
             */

    public static function getDailyAppointments()
    {

        $tomorrowStartTime = date('Y-m-d', strtotime('+1 day')) . ' 00:00:00';
        $tomorrowEndTime = date('Y-m-d', strtotime('+1 day')) . ' 23:59:59';
        $result = self::find()->byBetweenEndStartTime($tomorrowStartTime, $tomorrowEndTime)->all();

        $appointmentsArray = array();
        foreach ($result as $val) {
            $patient = Patient::find()->where(['id' => $val['patient_id']])->one();
            $patinetDetail = $patient->user;

            $val['patientData'] = $patinetDetail;
            $doctor = Doctor::find()->where(['id' => $val['doctor_id']])->one();
            $doctorDetail = $doctor->user;
            $val['doctorData'] = $doctorDetail;
            $appointmentsArray[] = $val;
        }
        self::sendDailyNotificatons($appointmentsArray);
    }

    public static function sendDailyNotificatons($appointmentsArray)
    {

        $notification_id = Notification::find()->where(['subject' => 'daily_notification'])->one();  # 14 for cancel appointment
        if (isset($notification_id['id'])) {
            $notification['notification_id'] = $notification_id['id'];
        } else {
            $notification['notification_id'] = 0;
        }


        $notification['timezone'] = 'UTC';
        $admin = User::find()->where(['user_role' => 'admin'])->one();
        $fromUserId = $admin->id;  // sender is admin 


        foreach ($appointmentsArray as $value) {

            $patientDetail = $value['patientData'];
            $doctorDetail = $value['doctorData'];
            $date_time = $value['start_time'];
            $appointment_id = $value['id'];
            $notification['custom_fields'] = array("doctor_id" => $value['doctor_id'], "patient_id" => $value['patient_id'], "appointment_id" => $appointment_id, "date_time" => $date_time);

            $notification['to_user_id'] = $patientDetail['id'];
            UserNotifications::saveDailyNotification($notification, $fromUserId);

            $notification['to_user_id'] = $doctorDetail['id'];
            UserNotifications::saveDailyNotification($notification, $fromUserId);

            $patientAlert = json_decode($patientDetail['recieve_alert_on']);
            $doctorAlert = json_decode($doctorDetail['recieve_alert_on']);

            $appointmentDate = date('d-M-Y', strtotime($date_time));
            $appointmentTime = date('h:i A', strtotime($date_time));


            if (!empty($patientAlert) && $patientAlert->sms != '') {
                self::sendDailyMessageToPatient($doctorDetail, $patientDetail, $appointmentDate, $appointmentTime);
            }

            if (!empty($doctorAlert) && $doctorAlert->sms != '') {
                self::sendDailyMessageToDoctor($doctorDetail, $patientDetail, $appointmentDate, $appointmentTime);
            }

            if (!empty($patientDetail->email)) {
                if (!empty($patientAlert) && $patientAlert->email != '') {
                    self::sendMailToPatientBeforeOneday($doctorDetail, $patientDetail, $appointmentDate, $appointmentTime);
                }
            }

            if (!empty($doctorAlert) && $doctorAlert->email != '') {
                self::sendMailToDoctorBeforeOneday($doctorDetail, $patientDetail, $appointmentDate, $appointmentTime);
            }
        }
    }

    /*
             * Send message to patient for appointment one day before  
             */

    public static function sendDailyMessageToPatient($doctorInfo, $patientInfo, $appointmentDate, $appointmentTime)
    {
        $data = [];
        if ($patientInfo['send_message_on'] == 'phone_number') {
            $data['country_code'] = $patientInfo['country_code'];
            $data['phone_number'] = $patientInfo['phone_number'];
        } else if (!empty($patientInfo['alternate_number'])) {
            $data['country_code'] = $patientInfo['alt_country_code'];
            $data['phone_number'] = $patientInfo['alternate_number'];
        } else {
            $data['country_code'] = $patientInfo['country_code'];
            $data['phone_number'] = $patientInfo['phone_number'];
        }

        $template = SmsTemplate::find()->byTitle('daily_message_to_patient')->one();
        $templateData = [
            '{%patient_name%}' => ucfirst($patientInfo['first_name']) . " " . ucfirst($patientInfo['last_name']),
            '{%doctor_name%}' => "Dr. " . ucfirst($doctorInfo['last_name']),
            '{%clinic_name%}' => $patientInfo->clinic->clinic_name,
            '{%time%}' => $appointmentTime,
            '{%link%}' => TinyUrl::getTinyUrl(Utility::getAppLinkUrlForMsg())
        ];
        $content = Utility::changeValues($templateData, $template->content);
        $data['message'] = $content;

        Utility::sentTwilioMessage($data);
    }

    /*
             * Send message to doctor for all appointments one day before  
             */

    public static function sendDailyMessageToDoctor($doctorInfo, $patientInfo, $appointmentDate, $appointmentTime)
    {
        $data = [];
        if ($doctorInfo['send_message_on'] == 'phone_number') {
            $data['country_code'] = $doctorInfo['country_code'];
            $data['phone_number'] = $doctorInfo['phone_number'];
        } else if (!empty($doctorInfo['alternate_number'])) {
            $data['country_code'] = $doctorInfo['alt_country_code'];
            $data['phone_number'] = $doctorInfo['alternate_number'];
        } else {
            $data['country_code'] = $doctorInfo['country_code'];
            $data['phone_number'] = $doctorInfo['phone_number'];
        }

        $template = SmsTemplate::find()->byTitle('daily_message_to_doctor')->one();
        $templateData = [
            '{%patient_name%}' => ucfirst($patientInfo['first_name']) . " " . ucfirst($patientInfo['last_name']),
            '{%doctor_name%}' => 'Mr. ' . ucfirst($doctorInfo['last_name']),
            '{%clinic_name%}' => $patientInfo->clinic->clinic_name,
            '{%time%}' => $appointmentTime,
            '{%link%}' => TinyUrl::getTinyUrl(Utility::getAppLinkUrlForMsg())
        ];
        $content = Utility::changeValues($templateData, $template->content);
        $data['message'] = $content;


        Utility::sentTwilioMessage($data);
    }


    public static function sendMailToPatientBeforeOneday($doctorInfo, $patientInfo, $appointmentDate, $appointmentTime)
    {
        $template = EmailTemplate::find()->byTitle('appointment_alert_patient')->one();
        $doctor = doctor::find()->where(['user_id' => $doctorInfo->id])->one();
        $logo = Utility::clinicTemplateLogo();
        $data = [
            // '{%patient_name%}' => ucfirst($patientInfo['first_name']) . " " . ucfirst($patientInfo['last_name']),
            '{%doctor_name%}' => $doctor->title . " " . ucfirst($doctorInfo['last_name']),
            '{%date%}' => $appointmentDate,
            '{%time%}' => $appointmentTime,
            '{%logo%}' => $logo, sss
        ];
        $content = Utility::changeValues($data, $template->content);
        $admin_email = Utility::getConfig('admin_email');
        Utility::sendEmail($patientInfo['email'], $admin_email, '', "Appointment Alert", $content);
    }

    public static function sendMailToDoctorBeforeOneday($doctorInfo, $patientInfo, $appointmentDate, $appointmentTime)
    {
        $template = EmailTemplate::find()->byTitle('appointment_alert_doctor')->one();
        $doctor = doctor::find()->where(['user_id' => $doctorInfo->id])->one();
        $logo = Utility::clinicTemplateLogo();

        $data = [
            '{%patient_name%}' => ucfirst($patientInfo['first_name']) . " " . ucfirst($patientInfo['last_name']),
            // '{%doctor_name%}' => $doctor->title . " " . ucfirst($doctorInfo['last_name']),
            '{%date%}' => $appointmentDate,
            '{%time%}' => $appointmentTime,
            '{%logo%}' => $logo,
        ];
        $content = Utility::changeValues($data, $template->content);
        $admin_email = Utility::getConfig('admin_email');
        Utility::sendEmail($doctorInfo['email'], $admin_email, '', "Appointment Alert", $content);
    }

    public static function getCartUpcomingAppointments($userId, $queryParams)
    {

        $query = self::find()->byBookingType('cart')->byStatus('pending');
        if (\yii::$app->user->identity->user_role === 'nurse') {
            $clinic = NurseClinics::find()->byNurse($userId)->one();
            $query->byClinicId($clinic['clinic_id']);
        } else if (\yii::$app->user->identity->user_role === 'patient') {
            $patientDetail = Patient::getPatientIdByUserId();
            $query->byPatientId($patientDetail);
        }

        $inactivePatient = PatientAppointment::getInactivePatientId();
        $query->byNotInactivePatient($inactivePatient);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'defaultOrder' => [
                    'start_time' => SORT_ASC,
                ]
            ],
        ]);
        $arr = array();
        foreach ($dataProvider->getModels() as $val) {
            $sdt = $val['utc_start_time'];
            $edt = $val['utc_end_time'];
            $toTz = $queryParams['timezone'];
            $fromTz = 'UTC';
            $val['start_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
            $val['end_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
            if (isset($val['cart_id']) && !empty($val['cart_id'])) {
                $val['cart_id'] = Cart::find()->byId($val['cart_id'])->one();
            }
            $arr[] = $val;
        }
        $dataProvider->setModels($arr);
        return $dataProvider;
    }

    public static function getTodayAppointmentDoctor($post)
    {

        $appointments = self::find()->byDoctorId($post['doctor_id'])->byutcStartTime($post['date'], $post['timezone'])->byStatus(['pending', 'accept', 'entered', 'approved', 'completed'])->byPaymentStatusIn(['paid', 'unpaid']);

        $inactivePatient = PatientAppointment::getInactivePatientId();
        $appointments->byNotInactivePatient($inactivePatient);

        $dataProvider = new ActiveDataProvider([
            'query' => $appointments,
            'pagination' => false,
            'sort' => [
                'defaultOrder' => [
                    'start_time' => SORT_ASC,
                ]
            ],
        ]);
        $arr = array();
        foreach ($dataProvider->getModels() as $val) {
            $sdt = $val['utc_start_time'];
            $edt = $val['utc_end_time'];

            $toTz = $post['timezone'];
            $fromTz = 'UTC';
            $val['start_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
            $val['end_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
            $arr[] = $val;
        }

        return $arr;
    }

    /**
     * @descH Get doctor appointments count
     * @param type $userId doctor user id
     * @return count of urgent care and normal appointments
     */
    public static function doctorAllPendingApp($params, $userId)
    {
        if (!empty($userId)) {
            $doctor = Doctor::find()->byUserId($userId)->one();
            if (!empty($doctor)) {
                $clinicsIds = [];
                $queryParam = [];
                $queryParam['doctor_id'] = $doctor->id;
                $cartIds = \common\models\eloquent\CartDoctors::queryAllCartIdsOfDoctor($queryParam);
                if (empty($cartIds)) {
                    $cartIds = [-1];
                }
                if ((isset($params['timezone']) && !empty($params['timezone'])) && (isset($params['date_time']) && !empty($params['date_time']))) {
                    $utcStartTime = Utility::converToTz($params['date_time'], 'UTC', $params['timezone']);
                } else {
                    $utcStartTime = Utility::getCurrentTimeZone('UTC');
                }
                $normalAppCount = self::find()->byDoctorId($doctor->id)->byBookingType('normal')->byUTCTime($utcStartTime)->byStatus('pending')->count();
                /**
                 * Please uncomment this code if 24 HRS expiry case need to impliment for cart type pending appointment 
                 */
                //                        $urgentAppCount = self::find()->where(['in', 'cart_id', $cartIds])->byBookingType('cart')->byStatus('pending')->byBetween24Hrs()->count();
                $urgentAppCount = self::find()
                    ->where(['in', 'cart_id', $cartIds])
                    ->byBookingType('cart')
                    ->byStatus('pending')
                    ->andWhere('utc_end_time !=:utc_end_time and utc_end_time >=:date', ['date' => $utcStartTime, 'utc_end_time' => '0000-00-00 00:00:00'])
                    ->count();
                $countArray = [];
                $countArray['normal'] = $normalAppCount;
                $countArray['urgentcare'] = $urgentAppCount;
                return $countArray;
            }
            return Utility::apiError('201', 'invalid_params');
        }
        return Utility::apiError('201', 'invalid_params');
    }

    public static function getPatPendingAppsCount($params, $userId)
    {
        if (\yii::$app->user->identity->user_role === 'patient') {
            $patient = Patient::find()->byUserId($userId)->one();
            if (!empty($patient)) {
                $utcStartTime = '';
                if ((isset($params['timezone']) && !empty($params['timezone'])) && (isset($params['date_time']) && !empty($params['date_time']))) {
                    $utcStartTime = Utility::converToTz($params['date_time'], 'UTC', $params['timezone']);
                } else {
                    $utcStartTime = Utility::getCurrentTimeZone('UTC');
                }
                $normalAppCount = self::find()->byUTCTime($utcStartTime)->byBookingType('normal')->byStatus('pending')->count();
                $urgentCareAppCount = self::find()->byPatientId($patient->id)->byBookingType('cart')->byStatus('pending')->count();
                $countArray = [];
                $countArray['appointments_count'] = (string) ((int) $normalAppCount + (int) $urgentCareAppCount);
                return $countArray;
            }
            return Utility::apiError('201', 'invalid_params');
        }
        return Utility::apiError('201', 'invalid_user_access');
    }

    /**
     * @updated By   
     * @desc add byPaymentStatus('paid') only paid appoint list will get by this function 
     * @param type $patient_id
     * @param array $queryParams
     * @return ActiveDataProvider
     * api update for mobile show detail according to 'entered','accept','pending' appointment.
     */
    public static function getUpcomingAppointmentsV2($user_id, $queryParams)
    {

        #convert given date to utc time and check upcomming appointment
        $date = $queryParams['date'];
        $fromTz = $queryParams['timezone'];
        $toTz = 'UTC';
        $queryParams['utc_date'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($date, $toTz, $fromTz)));
        $queryParams['utc_date_two_hours'] = date('Y-m-d H:i:s', strtotime('-2 hours', strtotime($queryParams['utc_date'])));
        $query = self::find()->upcomingUtcDateCondition($queryParams)->byPaymentStatus('paid');
        if (\yii::$app->user->identity->user_role === 'patient') {
            $patientDetail = Patient::getPatientIdByUserId();
            $query->byPatientId($patientDetail);
            $query->orWhere('cart_id !=:cart_id and status!=:status and patient_id=:patient_id and status !=:cancelstatus and status !=:completedstatus and (utc_end_time =:utc_end_time or utc_end_time >=:utc_date) and payment_status=:payment_status', ['cart_id' => '', 'status' => 'reject', 'patient_id' => $patientDetail, 'cancelstatus' => 'cancelled', 'completedstatus' => 'completed', 'utc_end_time' => '0000-00-00 00:00:00', 'utc_date' => $queryParams['utc_date'], 'payment_status' => 'paid']);
        } else if (\yii::$app->user->identity->user_role === 'nurse') {
            $nurseDetail = NurseClinics::find()->byNurse($user_id)->one();
            $clinicId = $nurseDetail['clinic_id'];
            $query->byClinicId($clinicId);
            $query->orWhere('cart_id !=:cart_id and status!=:status and clinic_id=:clinic_id and status !=:cancelstatus and status !=:completedstatus and (utc_end_time =:utc_end_time or utc_end_time >=:utc_date) and payment_status=:payment_status', ['cart_id' => '', 'status' => 'reject', 'clinic_id' => $clinicId, 'cancelstatus' => 'cancelled', 'completedstatus' => 'completed', 'utc_end_time' => '0000-00-00 00:00:00', 'utc_date' => $queryParams['utc_date'], 'payment_status' => 'paid']);
        }
        $inactivePatient = PatientAppointment::getInactivePatientId();
        $query->byNotInactivePatient($inactivePatient);
        $query->orderBy([new \yii\db\Expression("FIELD (status, 'entered','accept','pending') ASC")]);
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => false,
            'sort' => [
                'defaultOrder' => [
                    'start_time' => SORT_ASC,
                ]
            ],
        ]);

        $arr = array();
        foreach ($dataProvider->getModels() as $val) {
            $sdt = $val['utc_start_time'];
            $edt = $val['utc_end_time'];
            $toTz = $queryParams['timezone'];
            $fromTz = 'UTC';
            $val['start_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
            $val['end_time'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
            $arr[] = $val;
        }
        $dataProvider->setModels($arr);

        return $dataProvider;
    }


    /**
     * fun() only for urgent care appointment
     * save user role who is entering into the waiting room
     * @param type $post
     * @return boolean
     */

    public static function cartEnteredBy($post)
    {
        if (isset($post['id']) && !empty($post['id'])) {

            $isCartApp = self::find()->byId($post['id'])->byBookingType('cart')->one();
            if (isset($isCartApp['id'])) {

                if (!self::checkUrgentCareExpireDate($isCartApp)) {

                    $isCartApp->entered_by = \yii::$app->user->identity->user_role;
                    if ($isCartApp->save(false)) {
                        return true;
                    }
                } else {
                    return Utility::apiError('201', 'urgent_care_time_expired');
                }
            }
        }
        return Utility::apiError('201', 'invalid_params');
    }


    public static function getPatientClinicEmail($patientObj)
    {
        if (isset($patientObj->clinic->email_sent_from) && !empty($patientObj->clinic->email_sent_from)) {
            return [$patientObj->clinic->email_sent_from, $patientObj->clinic->email_sent_from_name];
        } else {
            return [Utility::getConfig('admin_email'), @$patientObj->clinic->email_sent_from_name];
        }
    }

    public static function checkUrgentCareExpireDate(self $cartAppointment)
    {

        if (isset($cartAppointment['id']) && $cartAppointment->status == 'pending') {

            $currentUtcDateTime = Utility::getCurrentTimeZone('UTC');
            $currentUtcTimeStamp = strtotime($currentUtcDateTime);

            $appUtcDateTime = $cartAppointment['utc_end_time'];
            $appUtcTimeStamp = strtotime($appUtcDateTime);

            if ($currentUtcTimeStamp > $appUtcTimeStamp) {
                return true;
            }
        }
        return false;
    }

    public static function addPrescription($data)
    {
        $appointment = self::findAppointmentByAttr(['id' => $data['appointment_id']]);
        try {
            $isPrescriptionGiven = 0;
            if (empty($appointment)) {
                return Utility::apiError('201', 'invalid_params');
            }
            if (isset($data['medicine']) && !empty($data['medicine'])) {
                PatientAppointmentMedicine::addMedicine($data);
                $isPrescriptionGiven = 1;
            }
            if ((isset($data['radiology']) && !empty($data['radiology']))   ||  (isset($data['other_radiology']) && !empty($data['other_radiology']))) {
                PatientAppointmentRadiology::addRadiology($data);
                $isPrescriptionGiven = 1;
            }
            if ((isset($data['labTest']) && !empty($data['labTest'])) ||  (isset($data['other_lab_test']) && !empty($data['other_lab_test']))) {
                PatientAppointmentLabTest::addLabTest($data);
                $isPrescriptionGiven = 1;
            }
            if (isset($data['icd_code']) && !empty($data['icd_code'])) {
                $icdCodes = implode(',', $data['icd_code']);
                $icdCodes = !(empty($icdCodes)) ? ', ' . $icdCodes : '';
                $appointment->icd_code = $appointment->icd_code . $icdCodes;
                $isPrescriptionGiven = 1;
            }
            if (isset($data['other_icd_code']) && !empty($data['other_icd_code'])) {
                $otherIcdCode = $appointment->other_icd_code;
                $appointment->other_icd_code = !empty($otherIcdCode) ? $otherIcdCode . ', ' . $data['other_icd_code'] : $data['other_icd_code'];
                $isPrescriptionGiven = 1;
            }
            if (isset($data['disposition']) && !empty($data['disposition'])) {
                $appointment->disposition = $data['disposition'];
                $isPrescriptionGiven = 1;
            }
            if ($isPrescriptionGiven) {
                $appointment->is_prescription = 1;
            }
            $appointment->save();
            return true;
        } catch (\Exception $ex) {
            return Utility::apiError('201', 'invalid_params');
        }
    }
    public static function getPrescription($data)
    {
        $appId = $data['appointment_id'];
        $appointment = self::find()->where(['id' => $appId])->one();
        try {
            if (empty($appointment)) {
                return Utility::apiError('201', 'invalid_params');
            }
            $array = [];
            $clinicArray = [];
            $doctor = Doctor::find()->byId($appointment->doctor_id)->one();
            $patientGroup = GroupPatient::find()->where(['patient_id' => $appointment->patient_id])->one();
            $clinicArray['clinic_name'] = $appointment->patient->clinic->clinic_name;
            $clinicArray['state'] = $appointment->patient->clinic->user->UserAddresses[0]->state->state_name;
            $clinicArray['country'] = $appointment->patient->clinic->user->UserAddresses[0]->country->country_name;
            $clinicArray['street'] = $appointment->patient->clinic->user->UserAddresses[0]->street;
            $clinicArray['city'] = $appointment->patient->clinic->user->UserAddresses[0]->city;
            $clinicArray['zipcode'] = $appointment->patient->clinic->user->UserAddresses[0]->zipcode;
            $array['appointment'] = $appointment;
            $array['patient']['user'] = $appointment->patient->user;
            $array['patient']['clinic'] = $clinicArray;
            $array['icd_code'] = $appointment->icd_code;
            $array['other_icd_code'] = $appointment->other_icd_code;
            $array['disposition'] = $appointment->disposition;
            $array['medicine'] = PatientAppointmentMedicine::find()->where(['appointment_id' => $appId])->all();
            $array['radiology'] = PatientAppointmentRadiology::find()->where(['appointment_id' => $appId])->all();
            $array['labTest'] = PatientAppointmentLabTest::find()->where(['appointment_id' => $appId])->all();
            $array['signature'] = !empty($appointment->doctor->signature) ? \Yii::getAlias('@api_uploads') . '/signature/' . $appointment->doctor->signature : '';
            $array['doctor'] = $doctor;
            if($doctor->payment_mode==='paid') {
                $array['fees'] = !empty($appointment->doctor->user->fees) ? $appointment->doctor->user->fees : !empty($appointment->patient->clinic->user->fees) ? $appointment->patient->clinic->user->fees : 0;
            }else {
                $array['fees'] = 0;
            }
            

            if (!empty($patientGroup)) {

                if (!empty($patientGroup->group->copay)) {
                    $array['fees'] = $patientGroup->group->copay;
                }
            }
            return $array;
        } catch (\Exception $ex) {
            return Utility::apiError('201', 'invalid_params');
        }
    }

    public static function appointmentDetail($id)
    {
        $appointment = self::find()->byId($id)->one();
        if (empty($appointment)) {
            return Utility::apiError('201', 'invalid_params');
        }
        $mainArray = [];
        $mainArray['appointment'] = $appointment;

        return $mainArray;
    }




    


}
