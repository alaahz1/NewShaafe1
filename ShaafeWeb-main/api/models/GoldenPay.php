<?php

namespace api\models;

use Yii;
use yii\base\Model;
use api\components\Utility;

use common\models\PaymentGatewayGoldenpay;
use common\models\PatientAppointment;
use common\models\GoldenPayDetail;
use common\models\PatientQuestionnaire;
use common\models\PatientInsurance;
use common\models\PatientAppointmentInsurance;
use common\models\Patient;
use common\models\Clinic;
use common\models\PatientAppointmentPayment;
use common\models\UserPaymentSetting;
use api\models\Appointment;
use \Exception;

/**
 * @author Amir Ansari <amira@neuronsolutions.com>
 * @desc Golden Pay payment model 
 */
class GoldenPay extends Model
{



    /**
     * check acknowledgement of payment
     */
    public static function checkAcknowledgement($params)
    {
        if (!isset($params['payment_key'])) return Utility::apiError(201, 'invalid_params');

        $GPDetail = GoldenPayDetail::find()->byPaymentKey($params['payment_key'])->byPayment(0)->byBooking(0)->one();
        if (!isset($GPDetail['id'])) return Utility::apiError(201, 'invalid_params');

        $appointmentDetails = json_decode($GPDetail->request_param, true);
        $patientId = $appointmentDetails['appointment']['patient_id'];
        $patient = Patient::find()->byId($patientId)->one();
        if (!isset($patient['id'])) return Utility::apiError(201, 'invalid_params');

        $clinicId = $patient->clinic_id;
        $clinic = Clinic::find()->byId($clinicId)->one();
        if (!isset($clinic['id'])) return Utility::apiError(201, 'invalid_params');

        $clinicPaymentSetting = UserPaymentSetting::find()->byUserId($clinic->user_id)->byIsUsed()->one();
        if (!isset($clinicPaymentSetting['id'])) return Utility::apiError(201, 'invalid_params');

        if ($clinicPaymentSetting->payment_gateway != 'goldenpay') return Utility::apiError(201, 'invalid_params');

        $detail = unserialize($clinicPaymentSetting->setting);
        $paymetGoldenpay = new PaymentGatewayGoldenpay($detail['goldenpay_merchant_name'], $detail['goldenpay_authkey']);
        $result = $paymetGoldenpay->getPaymentResult($params['payment_key']);
        if (!$result) return Utility::apiError(201, 'invalid_params');

        $description = json_decode($result->description, true);
        if (!isset($description['app_booking_id'])) return Utility::apiError(201, 'invalid_params');

        $appointment = PatientAppointment::find()->byAppBookingId($description['app_booking_id'])->byPaymentStatus('unpaid')->byPaymentGateway('goldenpay')->one();

        if (isset($appointment['id'])) {
            # if appointment slot freezed
            $appointment->payment_status = 'paid';
            $appointment->save();

            $GPDetail->payment = 1;
            $GPDetail->booking = 1;
            $GPDetail->patient_appointment_id = $appointment['id'];
            $GPDetail->save();

            $status = PatientAppointmentPayment::addPaymentResponse($appointment->id, "approved", $result->rrn, $result->amount);
            if (is_object($status)) {
                return $status;
            } else {
                return [
                    "booking" => 1,
                    "app_booking_id" => $params['payment_key'],
                    "patient_appointment_id" => $appointment->id,
                    "start_time" => $appointment->start_time,
                    "code" => $appointment->code
                ];
            }
        } else {
            $GPDetail->payment = 1;
            $GPDetail->save();
            $isBooked = self::bookSlotForAppointment($patient, $clinic, $appointmentDetails, $params['payment_key']);
            if (isset($isBooked['booking']) && $isBooked['booking'] == 1) {
                $GPDetail->booking = 1;
                $GPDetail->patient_appointment_id = $isBooked['patient_appointment_id'];
                $GPDetail->save();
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
                return array("booking" => 0, "app_booking_id" => $appBookingId, "message" => "Payment successful but selected slot is not available now, please select another slot and if you wish to cancel the booking please contact Clinic.");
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

        $GPDetail = GoldenPayDetail::find()->byAppBookingId($params['app_booking_id'])->byPayment(1)->byBooking(0)->one();
        if (!isset($GPDetail['id'])) return Utility::apiError(201, 'invalid_params');

        $appointmentDetails = json_decode($GPDetail->request_param, true);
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
            $GPDetail->booking = 1;
            $GPDetail->patient_appointment_id = $isBooked['patient_appointment_id'];
            $GPDetail->save();
        }
        return $isBooked;
    }
    /**
     * @author Sudhir Pandey <sudhir@neuronsolutions.com>
     * @param appointment detial array
     * @return object/boolean
     * @desc function use to add appointment detial for golden pay
     * @call Appointment/actionGoldenPay
     * @updated Amir Ansari <amira@neuronsolutions.com> Dec262017
     */
    public static function bookGoldenpay($post, $detail, $app_booking_id)
    {

        $cardType = $post['payment']['cardtype']; #'v'->Visa, 'm'->Master - Dec262017
        $payment = $post['payment'];
        $amount = intval($payment['amount']) * 100; //*100
        $description = json_encode(array("app_booking_id" => $app_booking_id));
        $lang = $post['payment']['locale']; #'lv'->Az, 'ru'->Ru, 'en'->En - Dec262017
        $stub = new PaymentGatewayGoldenpay($detail['goldenpay_merchant_name'], $detail['goldenpay_authkey']);
        $resp = $stub->getPaymentKeyJSONRequest($amount, $lang, $cardType, $description);

        #save payment key 
        $goldenPayDetail = new GoldenPayDetail();
        $goldenPayDetail->app_booking_id = $app_booking_id;
        $goldenPayDetail->payment_key = $resp->paymentKey;
        $goldenPayDetail->request_param = json_encode($post);
        $goldenPayDetail->save();

        return array("url" => $resp->urlRedirect, "payment_key" => $resp->paymentKey);
    }
}
