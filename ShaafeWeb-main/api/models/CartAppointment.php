<?php

namespace api\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use api\components\Utility;
use common\models\Doctor;
use common\models\CartDoctors;
use common\models\PatientAppointment;

/**
 * @descA CartAppointment model
 */
class CartAppointment extends Model {

    /**
     * get doctor's cart appointments 
     */
    public static function getDoctorCartApmts($requestParam) {
        $user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'doctor') {
            $doctor = Doctor::find()->byUserId($user_id)->one();
            if (isset($doctor['id'])) {
                if ($doctor->is_online === 1) {
                    $params['doctor_id'] = $doctor['id'];
                    $cartIds = \common\models\eloquent\CartDoctors::queryAllCartIdsOfDoctor($params);
                    if (empty($cartIds)) {
                        $cartIds = [-1];
                    }
                    $params['cart_id'] = implode(',', $cartIds);
                    if (isset($requestParam['status']) && !empty($requestParam['status'])) {
                        $params['status'] = $requestParam['status'];
                    }
                    $params['pagination'] = true;
                    $params['page_size'] = !empty($requestParam['page_size']) ? $requestParam['page_size'] : 10;
//                    $params['utc_date'] = Utility::getCurrentTimeZone('UTC');
                     if(isset($params['utc_date']) && !empty($params['utc_date'])){
                    	$params['utc_date'] = date('Y-m-d H:i:s', strtotime(Utility::converToTz($requestParam['date'], 'UTC', 'UTC')));
                    }else{
                    	 $params['utc_date'] = Utility::getCurrentTimeZone('UTC');
                    }
                    $appointments = \common\models\eloquent\PatientAppointment::queryAllCartAppointmentsByDateofCart($params);

                    $aptArray = [];
                    foreach ($appointments->getModels() as $res) {

                        $patient = \common\models\eloquent\Patient::queryOnePatientById($res['patient_id']);
                        if (!empty($patient)) {
                            $patient['profile_picture'] = \api\components\Utility::checkProfileImageExist($patient['profile_picture']);
                        }
                        $res['patient_id'] = $patient;


                        $aptArray[] = $res;
                    }
                    $appointments->setModels($aptArray);
                    return $appointments;
                } else {
                    $absoluteUrl = Yii::$app->request->absoluteUrl;
                    $queryParam = Yii::$app->request->get();
                    $response = [
                        'items' => [],
                        '_links' => [
                            'self' => $absoluteUrl,
                        ],
                        '_meta' => [
                            'currentPage' => intval(1),
                            'pageCount' => intval(0),
                            'perPage' => intval($queryParam['page_size']),
                            'totalCount' => intval(0)
                        ]
                    ];
                    return $response;
                }
            } else {
                return Utility::apiError('201', 'invalid_params');
            }
        } else if (\yii::$app->user->identity->user_role == 'scheduler' || \yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'clinic') {
            $clinicIds = [];
            if (\yii::$app->user->identity->user_role == 'clinic') {
                $clinicDetail = \common\models\Clinic::find()->byUserId($user_id)->one();
                if (!empty($clinicDetail)) {
                    $clinicIds[] = $clinicDetail->id;
                }
            } else {
                $clinics = \common\models\ClinicAdmin::find()->select('clinic_id')->byUserId($user_id)->all();
                if (!empty($clinics)) {
                    foreach ($clinics as $val) {
                        $clinicIds[] = $val->clinic_id;
                    }
                }
            }
            $params['clinic_ids'] = implode(',', $clinicIds);
            $params['status'] = 'pending';
            $params['pagination'] = true;
            $params['utc_date'] = Utility::getCurrentTimeZone('UTC');
            $appointments = \common\models\eloquent\PatientAppointment::queryAllCartAppointmentsByDateofCart($params);

            $aptArray = [];
            foreach ($appointments->getModels() as $res) {

                $patient = \common\models\eloquent\Patient::queryOnePatientById($res['patient_id']);
                if (!empty($patient)) {
                    $patient['profile_picture'] = \api\components\Utility::checkProfileImageExist($patient['profile_picture']);
                }
                $res['patient_id'] = $patient;


                $aptArray[] = $res;
            }
            $appointments->setModels($aptArray);
            return $appointments;
        } else {
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * -accept cart request 
     */
    public static function acceptCartRequest($params) {
        $user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'doctor') {
            $doctor = Doctor::find()->byUserId($user_id)->one();
            if (isset($doctor['id'])) {

                $params['doctor_id'] = $doctor['id'];
                $cartIds = \common\models\eloquent\CartDoctors::queryAllCartIdsOfDoctor($params);
                if (empty($cartIds)) {
                    $cartIds = [-1];
                }
                $params['cart_id'] = implode(',', $cartIds);
                $status = ['pending'];
                $appointments = PatientAppointment::find()->byId($params['appointment_id'])
                        //->byCartIn($params['cart_id'])
                        ->byBookingType('cart')
                        ->one();
                if (isset($appointments['id'])) {
                    if ($appointments['status'] !== 'pending') {
                        return Utility::apiError(201,'appointment_already_accepted');
                    }

                  if(PatientAppointment::checkUrgentCareExpireDate($appointments)){
                        return Utility::apiError('201', 'urgent_care_time_expired');
                    }

                    if (isset($params['timezone']) && $params['timezone'] != '') {
                        $fromTz = $params['timezone'];
                    } else {
                        $fromTz = 'Europe/Athens';
                    }
                    $toTz = 'UTC';

                    $data = [];
                    $data['timezone'] = $params['timezone'];
                    $data['date_time'] = $params['date'];
                    $data['patient_id'] = $appointments['patient_id'];
                    $data['doctor_id'] = $doctor['id'];

                    $schedule = DoctorSchedules::addInstantDoctorScheduleCart($data);
                    $appointments->start_time = $schedule['start_time'];
                    $appointments->end_time = $schedule['end_time'];
//                    $appointments->doctor_schedule_id = $schedule['data']['id'];
                    $appointments->doctor_id = $doctor['id'];

                    $sdt = $schedule['start_time'];
                    $edt = $schedule['end_time'];


                    $utc_start_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
                    $utc_end_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));

                    $appointments->utc_start_time = $utc_start_time;
                    $appointments->utc_end_time = $utc_end_time;
                    $appointments->status = 'entered';
                    $booking_type = '';
                    if (isset($appointments->booking_type)) {
                        $booking_type = $appointments->booking_type;
                    }
                    if ($appointments->validate() && $appointments->save()) {
                        if ($appointments->status !== 'pending') {
                            PatientAppointment::saveCncelNotification($appointments->id, $appointments->clinic_id, $appointments->doctor_id, $appointments->patient_id, 'accept_appointment', $appointments->utc_start_time, '', $booking_type);
                        }
                        return $appointments;
                    } else {
                        return Utility::apiError('201', 'invalid_params');
                    }
                } else {
                    return Utility::apiError('201', 'invalid_params');
                }
            } else {
                return Utility::apiError('201', 'invalid_params');
            }
        } else {
            return Utility::apiError('201', 'invalid_params');
        }
    }

}
