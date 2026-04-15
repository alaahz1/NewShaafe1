<?php

namespace api\models;

use Yii;
use common\models\Patient;
use common\models\Clinic;
use api\components\Utility;
use common\models\PatientAppointment;
use common\models\PatientAppointmentPayment;
use common\models\PaymentFlutterWave;
use common\models\UserPaymentSetting;
use api\models\Appointment;
use common\models\FlutterwaveDetail;
use common\models\PatientQuestionnaire;
use common\models\PatientInsurance;

/**
 * Flutterwave 
 */
final class FlutterWave
{


    /**
     * check acknowledgement of payment
     */
    public static function checkAcknowledgement($params)
    {
        if (!isset($params['txref'])) return Utility::apiError(201, 'invalid_params');

        $FWDetail = FlutterwaveDetail::find()->byTxref($params['txref'])->byPayment(0)->byBooking(0)->one();
        if (!isset($FWDetail['id'])) return Utility::apiError(201, 'invalid_params');

        $appointmentDetails = json_decode($FWDetail->request_param, true);
        $patientId = $appointmentDetails['appointment']['patient_id'];
        $patient = Patient::find()->byId($patientId)->one();
        if (!isset($patient['id'])) return Utility::apiError(201, 'invalid_params');

        $clinicId = $patient->clinic_id;
        $clinic = Clinic::find()->byId($clinicId)->one();
        if (!isset($clinic['id'])) return Utility::apiError(201, 'invalid_params');

        $clinicPaymentSetting = UserPaymentSetting::find()->byUserId($clinic->user_id)->byIsUsed()->one();
        if (!isset($clinicPaymentSetting['id'])) return Utility::apiError(201, 'invalid_params');

        if ($clinicPaymentSetting->payment_gateway != 'flutterwave') return Utility::apiError(201, 'invalid_params');

        $detail = unserialize($clinicPaymentSetting->setting);
        $fultterwave = new \common\models\flutterwave\FlutterWave($detail['flutterwave_public_key'], $detail['flutterwave_secret_key']);
        $paymetFlutterwave = new PaymentFlutterWave($fultterwave);
        $result = $paymetFlutterwave->verifyPayment($params['txref'], $appointmentDetails["payment"]["amount"]);
        if (!$result) return Utility::apiError(201, 'invalid_params');

        $stub = json_decode(json_encode($result), true);
        $appointment = PatientAppointment::find()->byAppBookingId($params['txref'])->byPaymentStatus('unpaid')->byPaymentGateway('flutterwave')->one();
        if (isset($appointment['id'])) {
            # if appointment slot freezed
            $appointment->payment_status = 'paid';
            $appointment->save();

            $FWDetail->payment = 1;
            $FWDetail->booking = 1;
            $FWDetail->patient_appointment_id = $appointment['id'];
            $FWDetail->save();

            $status = PatientAppointmentPayment::addPaymentResponse($appointment->id, "approved", (string)$stub['txid'], $stub['amount']);
            if (is_object($status)) {
                return $status;
            } else {
                return [
                    "booking" => 1,
                    "app_booking_id" => $params['txref'],
                    "patient_appointment_id" => $appointment->id,
                    "start_time" => $appointment->start_time,
                    "code" => $appointment->code,
                    "appointment_detail"=>$appointment
                ];
            }
        } else {
            # if appointment slot not freezed
            $FWDetail->payment = 1;
            $FWDetail->save();
            $isBooked = self::bookSlotForAppointment($patient, $clinic, $appointmentDetails, $params['txref']);
            if (isset($isBooked['booking']) && $isBooked['booking'] == 1) {
                $FWDetail->booking = 1;
                $FWDetail->patient_appointment_id = $isBooked['patient_appointment_id'];
                $FWDetail->save();
            }
            $isBooked['doctor_id'] = $appointmentDetails['appointment']['doctor_id'];
            $isBooked['clinic_id'] = $clinicId;
            return $isBooked;
        }
    }

    /**
     * Book same slot 
     * if available
     * else return booking 0
     * @param type (object) \common\models\Patient
     * @param type (object) \common\models\Clinic
     * @param type (array) $params
     * @param type (string) $appBookingId
     */
    public static function bookSlotForAppointment(Patient $patient, Clinic $clinic, $params, $appBookingId)
    {

        $connection = Yii::$app->db;
        $transaction = $connection->beginTransaction();
        try {
            #check slot is already exist or not.
            $slot = PatientAppointment::checkbookedSlots($params['appointment']);
            if ($slot) {
                return array("booking" => 0, "app_booking_id" => $appBookingId, "message"=> "Payment successful but selected slot is not available now, please select another slot and if you wish to cancel the booking please contact Clinic.");
            }

            $model = new PatientAppointment();
            if ($model->load($params['appointment'], '')) {
                $model->reason_of_visit = $params['reason'];
                $model->code = uniqid() . Yii::getAlias('@appointment_key');
                if (Yii::$app->user->identity->user_role == 'clinic' || Yii::$app->user->identity->user_role == 'scheduler' || Yii::$app->user->identity->user_role == 'clinic_admin') {
                    // if patient appointment will book by clinic it will be set accepted.
                    $model->status = 'accept';
                } else {
                    $model->status = 'pending';
                }

                $sdt = $params['appointment']['start_time'];
                $edt = $params['appointment']['end_time'];

                if (isset($params['appointment']['timezone']) && $params['appointment']['timezone'] != '') {
                    $fromTz = $params['appointment']['timezone'];
                } else {
                    $fromTz = 'Europe/Athens';
                }

                $toTz = 'UTC';
                $utc_start_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
                $utc_end_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
                $model->timezone = $fromTz;
                $model->utc_start_time = $utc_start_time;
                $model->utc_end_time = $utc_end_time;
                $model->created_by = Yii::$app->user->id;
                $model->created_by_type = Yii::$app->user->identity->user_role;
                $model->app_booking_id = $appBookingId;
                $model->payment_status = 'paid';
                $model->payment_gateway = 'flutterwave';
                $model->clinic_id = $patient->clinic_id;

                if ($model->validate() && $model->save()) {
                    if (!empty($params['questionnaire'])) {
                        $questionnair = PatientQuestionnaire::addQuestionnaire($params['questionnaire'], $params['appointment']['patient_id']);
                        if (is_object($questionnair)) {
                            $transaction->rollback();
                            return $questionnair;
                        }
                    }

                    #udpate patient appointment insurance
                    if (isset($params['is_insurance']) && $params['is_insurance'] == TRUE) {
                        $insurance = PatientInsurance::find()->byPatientId($params['appointment']['patient_id'])->one();
                        PatientAppointmentInsurance::addPatientAppointmentInsurance($insurance, $model->id);
                    }


                    $transaction->commit();
                    // if (\yii::$app->user->identity->user_role != 'clinic') {
                    Appointment::saveNotification($model->id, $clinic->id, $params['appointment']['doctor_id'], $params['appointment']['patient_id'], 'book_appointment', $model->utc_start_time, $fromTz);
                    // }
                    Appointment::sendConfirmMail($params, $model);

                    return array("booking" => 1, "app_booking_id" => $appBookingId, "patient_appointment_id" => $model->id, "start_time" => $sdt, 'doctor_id' => $model->doctor_id, 'clinic_user_id' => $clinic->user_id);
                } else {
                    $transaction->rollback();

                    return Utility::apiError('201', 'invalid_params');
                }
            } else {
                return $model;
            }
        } catch (Exception $ex) {

            $transaction->rollback();
            return false;
        }
    }

    /**
     * @param appointment detial array with appointment booking id flutterwave
     * @return object/boolean
     * @desc function use to re booking appointment after payment done but solt already booked for golden pay
     * @call Appointment/actionReBooking 
     */
    public static function reBookingAppointment($params)
    {
        if (!isset($params['app_booking_id'])) return Utility::apiError(201, 'invalid_params');
        
        $FWDetail = FlutterwaveDetail::find()->byAppBookingId($params['app_booking_id'])->byPayment(1)->byBooking(0)->one();
        if (!isset($FWDetail['id'])) return Utility::apiError(201, 'invalid_params');

        $appointmentDetails = json_decode($FWDetail->request_param, true);
        $patientId = $appointmentDetails['appointment']['patient_id'];

        $patient = Patient::find()->byId($patientId)->one();
        if (!isset($patient['id'])) return Utility::apiError(201, 'invalid_params');

        $clinicId = $patient->clinic_id;
        $clinic = Clinic::find()->byId($clinicId)->one();
        if (!isset($clinic['id'])) return Utility::apiError(201, 'invalid_params');

        $appointmentDetails['appointment']['doctor_schedule_id'] = $params['appointment']['doctor_schedule_id'];
        $appointmentDetails['appointment']['start_time'] = $params['appointment']['start_time'];
        $appointmentDetails['appointment']['end_time'] = $params['appointment']['end_time'];
        $appointmentDetails['appointment']['clinic_id'] = $clinicId;

        $isBooked = self::bookSlotForAppointment($patient, $clinic, $appointmentDetails, $params['app_booking_id']);
        if (isset($isBooked['booking']) && $isBooked['booking'] == 1) {
            $FWDetail->booking = 1;
            $FWDetail->patient_appointment_id = $isBooked['patient_appointment_id'];
            $FWDetail->save();
        }
        return $isBooked;
    }
}
