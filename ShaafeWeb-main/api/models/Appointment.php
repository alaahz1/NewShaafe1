<?php

namespace api\models;

use Yii;
use \Exception;
use yii\web\UploadedFile;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;

use api\models\LoginForm;
use api\models\Authorized;
use api\models\StripePayment;
use api\components\Utility;
use api\components\SingularPayments;
use api\models\Validate;
use api\models\ReminderNotification;
use api\models\AuthorizeAPI;

use common\models\Doctor;
use common\models\Clinic;
use common\models\Patient;
use common\models\Notification;
use common\models\EmailTemplate;
use common\models\SmsTemplate;
use common\models\PatientInsurance;
use common\models\PatientAppointment;
use common\models\UserPaymentSetting;
use common\models\PatientQuestionnaire;
use common\models\PatientAppointmentPayment;
use common\models\PatientAppointmentInsurance;
use common\models\TinyUrl;


use PokitDok\Platform\PlatformClient;

/**
 * @descS class use to perform action on appointment  * 
 */
class Appointment extends PatientAppointment
{

    /**
     * @param $post
     * @return success or appointment model
     * @descS function use to book an appointment 
     */
    public function addAppointment($post)
    {
        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();
        try {
            #check slot is alreadsssy exist or not.
            $slot = PatientAppointment::checkbookedSlots($post['appointment']);
            if ($slot) {
                return Utility::apiError('201', 'slot_already_booked');
            }
            //            $currentUtcTime = Utility::getCurrentTimeZone('UTC');
            //            $bookingTime = Utility::converToTz($post['appointment']['start_time'],'UTC',$post['appointment']['timezone']);
            //            if($bookingTime < $currentUtcTime){
            //                return Utility::apiError('201', 'invalid_datetime');
            //            }

            $model = new PatientAppointment();
            if ($model->load($post['appointment'], '')) {
                $model->reason_of_visit = $post['reason'];
                $model->code = uniqid() . yii::getAlias('@appointment_key');
                if (\yii::$app->user->identity->user_role == 'clinic' || \yii::$app->user->identity->user_role == 'scheduler' || \yii::$app->user->identity->user_role == 'clinic_admin') { // if patient appointment will book by clinic it will be set accepted.
                    $model->status = 'accept';
                } else {
                    $model->status = 'pending';
                }
                //$post['appointment']['patient_id']
                $sdt = $post['appointment']['start_time'];
                $edt = $post['appointment']['end_time'];

                if (isset($post['appointment']['timezone']) && $post['appointment']['timezone'] != '') {
                    $fromTz = $post['appointment']['timezone'];
                } else {
                    $fromTz = 'Europe/Athens';
                }
                $toTz = 'UTC';
                //echo Utility::date_convert($dt, $tz1, $df1, $tz2, $df2);
                $utc_start_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
                $utc_end_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
                $model->timezone = $fromTz;
                $model->utc_start_time = $utc_start_time;
                $model->utc_end_time = $utc_end_time;
                $model->created_by = \yii::$app->user->id;
                $model->created_by_type = \yii::$app->user->identity->user_role;
                $model->app_booking_id = uniqid() . yii::getAlias('@appointment_key') . strtotime(date('Y-m-d H:i:s'));
                if (isset($post['payment']['amount']) && $post['payment']['amount'] > 0) {
                    $model->payment_status = 'unpaid';
                } else {
                    $model->payment_status = 'paid';
                }

                $patient = Patient::find()->byId($post['appointment']['patient_id'])->one();
                if (!$patient) {
                    return Utility::apiError('201', 'invalid_params');
                }

                $model->clinic_id = $patient->clinic_id;

                if ($model->validate() && $model->save()) {

                    $array['patient_id'] = $model->patient_id;
                    # checking mrNo patient
                    // Patients::checkMrnoPatient($array);

//                    \api\models\Emr::callCmdSaveEmrPatient($patient);
//                    Utility::execPhpCommand('easy-script/add-patient-if-not-exist ' . $model->patient_id);

                    if (!empty($post['questionnaire'])) {
                        $questionnair = PatientQuestionnaire::addQuestionnaire($post['questionnaire'], $post['appointment']['patient_id']);
                        if (is_object($questionnair)) {
                            $transaction->rollback();
                            return $questionnair;
                        }
                    }


                    #udpate patient appointment insurance
                    if (isset($post['is_insurance']) && $post['is_insurance'] == TRUE) {
                        $insurance = PatientInsurance::find()->byPatientId($post['appointment']['patient_id'])->one();
                        PatientAppointmentInsurance::addPatientAppointmentInsurance($insurance, $model->id);
                    }



                    $clinic = Clinic::find()->byId($patient->clinic_id)->one();
                    if (!$clinic) {
                        return Utility::apiError('201', 'invalid_params');
                    }

                    if (isset($post['payment']['amount']) && $post['payment']['amount'] > 0) { // added 
                        $paymentSetting = UserPaymentSetting::find()->byUserId($clinic->user_id)->byIsUsed()->one();
                        if (!$paymentSetting) {
                            return Utility::apiError('201', 'clinic_payment_details_not_available');
                        }

                        $detail = unserialize($paymentSetting->setting);
                        // $paymentMethod='authoriz';
                        $paymentMethod = $paymentSetting->payment_gateway;

                        if ($paymentMethod == 'goldenpay') {
                            $model->payment_gateway = 'goldenpay';
                            $model->save();
                            $goldenpaydtl = GoldenPay::bookGoldenpay($post, $detail, $model->app_booking_id);
                            if (isset($goldenpaydtl->payment_key) && $goldenpaydtl->payment_key != '') {
                                $transaction->commit();
                            }
                            return $goldenpaydtl;
                        } else if ($paymentMethod == 'flutterwave') {
                            $model->payment_gateway = 'flutterwave';
                            $model->save();

                            $fultterwave = new \common\models\flutterwave\FlutterWave($detail['flutterwave_public_key'], $detail['flutterwave_secret_key']);
                            $paymetFlutterwave = new \common\models\PaymentFlutterWave($fultterwave);


                            $isPaymentSuccess = $paymetFlutterwave->createPayment($model, $post);

                            if (!$isPaymentSuccess) {
                                return Utility::apiError('201', 'clinic_payment_details_not_available');
                            }
                            $transaction->commit();
                            return $isPaymentSuccess;
                        } else if ($paymentMethod == 'authorize') {

                            #get payment method detail either stripe or authorized
                            if (isset($detail['authorize_private_key']) && isset($detail['authorize_public_key'])) {

                                $payment = self::doAuthorizedPayment($post, $detail);
                                if (!$payment) {
                                    return Utility::apiError('201', 'clinic_payment_details_not_available');
                                }
                                if ($payment['approved']) {
                                    $status = 'approved';
                                    $model->payment_status = 'paid';
                                    $model->payment_gateway = 'authorize';
                                    $model->save();
                                    $transaction_id = $payment['transaction_id'];
                                    $statu = PatientAppointmentPayment::addPaymentResponse($model->id, $status, $transaction_id, $post['payment']['amount']);
                                    #dashboard notification save
                                    if (is_object($statu)) {
                                        return $statu;
                                    }
                                } else {
                                    $transaction->rollback();
                                    Yii::$app->response->statusCode = '201';
                                    return ['message' => $payment['response_reason_text']];
                                }
                            } else {
                                $transaction->rollback();
                                return Utility::apiError('201', 'invalid_stripe_key');
                            }
                        } elseif ($paymentMethod == 'singular_payment') {

                            if (isset($detail['singular_partner_key']) && isset($detail['singular_partner_id'])) {

                                $payment = SingularPayments::autherize($post['payment'], $detail);

                                if ($payment->getResponseStatus() && $payment->getResponseStatus() == 'APPROVED') {
                                    // echo'test';  print_r( $payment); die;
                                    $status = 'approved';
                                    $model->payment_status = 'paid';
                                    $model->payment_gateway = 'singular_payment';
                                    $model->save();
                                    $transaction_id = $payment->getTransactionId();
                                    $statu = PatientAppointmentPayment::addPaymentResponse($model->id, $status, $transaction_id, $post['payment']['amount']);
                                    #dashboard notification save
                                    if (is_object($statu)) {
                                        return $statu;
                                    }
                                } else {
                                    $transaction->rollback();
                                    Yii::$app->response->statusCode = '201';
                                    return ['message' => SingularPayments::getErrorMessage($payment->getResponseMessage())];
                                    // return Utility::apiError('201',  $payment->getResponseMessage() ); 
                                }
                            } else {
                                $transaction->rollback();
                                return Utility::apiError('201', 'invalid_stripe_key');
                            }
                        } else {

                            // if (isset($post['payment']['amount']) && $post['payment']['amount'] > 0) {
                            if (isset($detail['stripe_private_key']) && isset($detail['stripe_public_key'])) {
                                $pay = new StripePayment();
                                $payment = $pay->paynow($post['payment'], $detail);
                                if (!$payment) {
                                    return Utility::apiError('201', 'clinic_payment_details_not_available');
                                }
                                $payment = $payment->__toArray(true);
                                if ($payment['status'] == 'succeeded') {
                                    $model->payment_status = 'paid';
                                    $model->payment_gateway = 'stripe';
                                    $model->save();
                                    $status = $payment['status'];
                                    $transaction_id = $payment['id'];
                                    $statu = PatientAppointmentPayment::addPaymentResponse($model->id, $status, $transaction_id, $post['payment']['amount']);
                                    #dashboard notification save
                                    if (is_object($statu)) {
                                        return $statu;
                                    }
                                } else {
                                    $transaction->rollback();
                                    return Utility::apiError('201', 'invalid_params');
                                }
                            } else {
                                $transaction->rollback();
                                return Utility::apiError('201', 'invalid_stripe_key');
                            }
                        }
                    }

                    $transaction->commit();
                    //                    if (\yii::$app->user->identity->user_role != 'clinic') {
                    self::saveNotification($model->id, $clinic->id, $post['appointment']['doctor_id'], $post['appointment']['patient_id'], 'book_appointment', $model->utc_start_time, $fromTz);
                    //                    }
                    self::sendConfirmMail($post, $model);
                    if ($model->status == 'accept') {
                        ReminderNotification::addReminderNotification($model);
                    }
                    return $model;
                } else {

                    $transaction->rollback();
                    return Utility::apiError('201', 'invalid_params');
                }
            } else {
                return $model;
            }
        } catch (Exception $ex) {
            $transaction->rollback();
            echo $ex->__toString();
            die;
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * @param type array {"appointment": {"doctor_id": ,"patient_id": ,"date_time": "2017-06-20 12:30:00","mode": "video"},
      "reason": "",
      "questionnaire": {},
      "payment": {"amount": 0,"token": ""}
      }
     * @return success or appointment model
     * @descS function use to create instant appointment book if doctor online in same time.
      first create doctor schedule than book appointment
     */
    public function addInstantAppointment($post)
    {

        #Create doctor schedule if doctor is online
        $schedule = DoctorSchedules::addInstantDoctorSchedule($post);

        $post['appointment']["date"] = $post['appointment']["date_time"];
        $post['appointment']["start_time"] = $schedule['start_time'];
        $post['appointment']["end_time"] = $schedule['end_time'];


        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();
        try {
            #check slot is already exist or not.
            $slot = PatientAppointment::checkbookedSlots($post['appointment']);
            if ($slot) {
                return Utility::apiError('201', 'slot_already_booked');
            }
            //            $currentUtcTime = Utility::getCurrentTimeZone('UTC');
            //            $bookingTime = Utility::converToTz($post['appointment']['start_time'],'UTC',$post['appointment']['timezone']);
            //            
            //            if($bookingTime < $currentUtcTime){
            //                return Utility::apiError('201', 'invalid_datetime');
            //            }
            $model = new PatientAppointment();
            if ($model->load($post['appointment'], '')) {
                $model->reason_of_visit = $post['reason'];
                $model->is_instant_booking = 1;
                $model->code = uniqid() . yii::getAlias('@appointment_key');
                $model->app_booking_id = uniqid() . yii::getAlias('@appointment_key') . strtotime(date('Y-m-d H:i:s'));
                if (\yii::$app->user->identity->user_role == 'clinic' || \yii::$app->user->identity->user_role == 'scheduler' || \yii::$app->user->identity->user_role == 'clinic_admin') { // if patient appointment will book by clinic it will be set accepted.
                    $model->status = 'accept';
                } else {
                    $model->status = 'pending';
                }
                //$post['appointment']['patient_id']
                $sdt = $post['appointment']['start_time'];
                $edt = $post['appointment']['end_time'];

                if (isset($post['appointment']['timezone']) && $post['appointment']['timezone'] != '') {
                    $fromTz = $post['appointment']['timezone'];
                } else {
                    $fromTz = 'Europe/Athens';
                }
                $toTz = 'UTC';
                //echo Utility::date_convert($dt, $tz1, $df1, $tz2, $df2);
                $utc_start_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
                $utc_end_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
                $model->timezone = $fromTz;
                $model->utc_start_time = $utc_start_time;
                $model->utc_end_time = $utc_end_time;
                $model->created_by = \yii::$app->user->id;
                $model->created_by_type = \yii::$app->user->identity->user_role;
                if (isset($post['payment']['amount']) && $post['payment']['amount'] > 0) {
                    $model->payment_status = 'unpaid';
                } else {
                    $model->payment_status = 'paid';
                }

                $patient = Patient::find()->byId($post['appointment']['patient_id'])->one();
                if (!$patient) {
                    return Utility::apiError('201', 'invalid_params');
                }

                $model->clinic_id = $patient->clinic_id;

                if ($model->validate() && $model->save()) {
                    $array['patient_id'] = $model->patient_id;
                    # checking mrNo patient
                    // Patients::checkMrnoPatient($array);

                    \api\models\Emr::callCmdSaveEmrPatient($patient);
                    Utility::execPhpCommand('easy-script/add-patient-if-not-exist ' . $model->patient_id);
                    if (!empty($post['questionnaire'])) {
                        $questionnair = PatientQuestionnaire::addQuestionnaire($post['questionnaire'], $post['appointment']['patient_id']);
                        if (is_object($questionnair)) {
                            $transaction->rollback();
                            return $questionnair;
                        }
                    }

                    if (isset($post['is_insurance']) && $post['is_insurance'] == TRUE) {
                        #udpate patient appointment insurance
                        $insurance = PatientInsurance::find()->byPatientId($post['appointment']['patient_id'])->one();
                        PatientAppointmentInsurance::addPatientAppointmentInsurance($insurance, $model->id);
                    }


                    $clinic = Clinic::find()->byId($patient->clinic_id)->one();
                    if (!$clinic) {
                        return Utility::apiError('201', 'invalid_params');
                    }

                    if (isset($post['payment']['amount']) && $post['payment']['amount'] > 0) { // added 
                        $paymentSetting = UserPaymentSetting::find()->byUserId($clinic->user_id)->byIsUsed()->one();
                        if (!$paymentSetting) {
                            return Utility::apiError('201', 'clinic_payment_details_not_available');
                        }

                        $detail = unserialize($paymentSetting->setting);

                        $paymentMethod = $paymentSetting->payment_gateway;

                        if ($paymentMethod == 'goldenpay') {
                            try {
                                $model->payment_gateway = 'goldenpay';
                                $model->save();
                                $goldenpaydtl = GoldenPay::bookGoldenpay($post, $detail, $model->app_booking_id);
                                $transaction->commit();
                                return $goldenpaydtl;
                            } catch (\Exception $ex) {
                                return $ex->__toString();
                            }
                        } else if ($paymentMethod == 'flutterwave') {

                            $model->payment_gateway = 'flutterwave';
                            $model->save();
                            $fultterwave = new \common\models\flutterwave\FlutterWave($detail['flutterwave_public_key'], $detail['flutterwave_secret_key']);
                            $paymetFlutterwave = new \common\models\PaymentFlutterWave($fultterwave);
                            $isPaymentSuccess = $paymetFlutterwave->createPayment($model, $post);

                            if (!$isPaymentSuccess) {
                                return Utility::apiError('201', 'clinic_payment_details_not_available');
                            }
                            $transaction->commit();
                            return $isPaymentSuccess;
                        } else
                        if ($paymentMethod == 'authorize') {
                            #get payment method detail either stripe or authorized

                            if (isset($detail['authorize_private_key']) && isset($detail['authorize_public_key'])) {


                                $payment = self::doAuthorizedPayment($post, $detail);
                                if (!$payment) {
                                    return Utility::apiError('201', 'clinic_payment_details_not_available');
                                }
                                if ($payment['approved']) {

                                    $status = 'approved';
                                    $model->payment_status = 'paid';
                                    $model->payment_gateway = 'authorize';
                                    $model->save();
                                    $transaction_id = $payment['transaction_id'];
                                    $statu = PatientAppointmentPayment::addPaymentResponse($model->id, $status, $transaction_id, $post['payment']['amount']);
                                    #dashboard notification save
                                    if (is_object($statu)) {
                                        return $statu;
                                    }
                                } else {
                                    $transaction->rollback();
                                    Yii::$app->response->statusCode = '201';
                                    return ['message' => $payment['response_reason_text']];
                                }
                            } else {
                                $transaction->rollback();
                                return Utility::apiError('201', 'invalid_stripe_key');
                            }
                        } elseif ($paymentMethod == 'singular_payment') {

                            if (isset($detail['singular_partner_key']) && isset($detail['singular_partner_id'])) {

                                $payment = SingularPayments::autherize($post['payment'], $detail);

                                if ($payment->getResponseStatus() && $payment->getResponseStatus() == 'APPROVED') {
                                    // echo'test';  print_r( $payment); die;
                                    $status = 'approved';
                                    $model->payment_status = 'paid';
                                    $model->payment_gateway = 'singular_payment';
                                    $model->save();
                                    $transaction_id = $payment->getTransactionId();
                                    $statu = PatientAppointmentPayment::addPaymentResponse($model->id, $status, $transaction_id, $post['payment']['amount']);
                                    #dashboard notification save
                                    if (is_object($statu)) {
                                        return $statu;
                                    }
                                } else {
                                    $transaction->rollback();
                                    Yii::$app->response->statusCode = '201';
                                    return ['message' => SingularPayments::getErrorMessage($payment->getResponseMessage())];
                                    // return Utility::apiError('201', 'invalid_params'); 
                                }
                            } else {
                                $transaction->rollback();
                                return Utility::apiError('201', 'invalid_stripe_key');
                            }
                        } else {

                            // if (isset($post['payment']['amount']) && $post['payment']['amount'] > 0) {
                            if (isset($detail['stripe_private_key']) && isset($detail['stripe_public_key'])) {
                                $pay = new StripePayment();
                                $payment = $pay->paynow($post['payment'], $detail);
                                if (!$payment) {
                                    return Utility::apiError('201', 'clinic_payment_details_not_available');
                                }
                                $payment = $payment->__toArray(true);
                                if ($payment['status'] == 'succeeded') {
                                    $model->payment_status = 'paid';
                                    $model->payment_gateway = 'stripe';
                                    $model->save();
                                    $status = $payment['status'];
                                    $transaction_id = $payment['id'];
                                    $statu = PatientAppointmentPayment::addPaymentResponse($model->id, $status, $transaction_id, $post['payment']['amount']);
                                    #dashboard notification save
                                    if (is_object($statu)) {
                                        return $statu;
                                    }
                                } else {
                                    $transaction->rollback();
                                    return Utility::apiError('201', 'invalid_params');
                                }
                            } else {
                                $transaction->rollback();
                                return Utility::apiError('201', 'invalid_stripe_key');
                            }
                        }
                    }

                    $transaction->commit();
                    //                    if (\yii::$app->user->identity->user_role != 'clinic') {
                    self::saveNotification($model->id, $clinic->id, $post['appointment']['doctor_id'], $post['appointment']['patient_id'], 'book_appointment', $model->utc_start_time, $fromTz);
                    //                    }
                    self::sendConfirmMail($post, $model);

                    //                    $model->doctor_schedule_id = $model->doctorSchedule;
                    //
                    //                    if (!empty($model->doctor_schedule_id)) {
                    //                        if (isset($model->doctor_schedule_id->start_time)) {
                    //                            $model->doctor_schedule_id->start_time = date('H:i:s', strtotime($model->start_time));
                    //                        }
                    //
                    //                        if (isset($model->doctor_schedule_id->end_time)) {
                    //                            $model->doctor_schedule_id->end_time = date('H:i:s', strtotime($model->end_time));
                    //                        }
                    //
                    //                        if (isset($model->doctor_schedule_id->start_date)) {
                    //                            $model->doctor_schedule_id->start_date = date('Y-m-d', strtotime($model->start_time));
                    //                        }
                    //
                    //                        if (isset($model->doctor_schedule_id->end_date)) {
                    //                            $model->doctor_schedule_id->end_date = date('Y-m-d', strtotime($model->end_time));
                    //                        }
                    //                    }
                    return $model;
                } else {
                    $transaction->rollback();
                    return Utility::apiError('201', 'invalid_params');
                }
            } else {
                return $model;
            }
        } catch (Exception $ex) {
            $transaction->rollback();
            return $ex;
        }
    }

    /**
     * @param $id,$post
     * @return mixed 
     * @descS function use to reschedule appointment  
     */
    public function updateAppointment($id, $post)
    {
        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();
        try {
            #check slot is already exist or not.
            $slot = PatientAppointment::checkOtherBookedSlots($id, $post['appointment']);
            if ($slot) {
                return Utility::apiError('201', 'slot_already_booked');
            }
            $model = self::getAppointmentsById($id);

            $currentUTCTime = Utility::getCurrentTimeZone('UTC');
            $appUTCTime = $model->utc_start_time;
            $timeDiff = round((strtotime($appUTCTime) - strtotime($currentUTCTime)) / 3600, 1);
            // if($model->status!=='pending' && $timeDiff < 24){
            //     return Utility::apiResponseError('cannot_cancel_appointment');
            // }

            if ($model->load($post['appointment'], '')) {
                $model->reason_of_visit = $post['reason'];
 
                $sdt = $post['appointment']['start_time'];
                $edt = $post['appointment']['end_time'];

                if (isset($post['appointment']['timezone']) && $post['appointment']['timezone'] != '') {
                    $fromTz = $post['appointment']['timezone'];
                } else {
                    $fromTz = 'Europe/Athens';
                }
                $toTz = 'UTC';
                $utc_start_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
                $utc_end_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));
                $model->timezone = $fromTz;
                $model->utc_start_time = $utc_start_time;
                $model->utc_end_time = $utc_end_time;
                $model->created_by = \yii::$app->user->id;
                $model->created_by_type = \yii::$app->user->identity->user_role;

                if ($model->validate() && $model->save()) {
                    if (!empty($post['questionnaire'])) {
                        $questionnair = PatientQuestionnaire::addQuestionnaire($post['questionnaire'], $post['appointment']['patient_id']);
                        if (is_object($questionnair)) {
                            $transaction->rollback();
                            return $questionnair;
                        }
                    }


                    #udpate patient appointment insurance
                    $insurance = PatientInsurance::find()->byPatientId($post['appointment']['patient_id'])->one();
                    PatientAppointmentInsurance::addPatientAppointmentInsurance($insurance, $model->id);

                    $patient = Patient::find()->byId($post['appointment']['patient_id'])->one();
                    if (!$patient) {
                        return Utility::apiError('201', 'invalid_params');
                    }

                    $clinic = Clinic::find()->byId($patient->clinic_id)->one();
                    if (!$clinic) {
                        return Utility::apiError('201', 'invalid_params');
                    }



                    $transaction->commit();
                    //                    if (\yii::$app->user->identity->user_role != 'clinic') {
                    self::saveNotification($model->id, $clinic->id, $post['appointment']['doctor_id'], $post['appointment']['patient_id'], 'reschedule_appointment', $model->utc_start_time, $fromTz);
                    //                    }
                    self::sendConfirmMail($post, $model);

                    /**
                     * remove reminder notifications
                     */
                    ReminderNotification::removeReminderNotification($model);
                    /**
                     * add reminder notifications
                     */
                    ReminderNotification::addReminderNotification($model);

                    return true;
                } else {
                    $transaction->rollback();
                    return Utility::apiError('201', 'invalid_params');
                }
            } else {
                return $model;
            }
        } catch (Exception $ex) {
            $transaction->rollback();
            return $ex;
        }
    }

    public static function getPastAppointments($user_id, $queryParams)
    {
        return PatientAppointment::getPastAppointments($user_id, $queryParams);
    }

    public static function getPastAppointmentsApi($user_id, $queryParams)
    {
        return PatientAppointment::getPastAppointmentsApi($user_id, $queryParams);
    }

    public static function getUpcomingAppointments($user_id, $queryParams)
    {
        return PatientAppointment::getUpcomingAppointments($user_id, $queryParams);
    }

    public static function getUpcomingAppointmentsV2($user_id, $queryParams)
    {
        return PatientAppointment::getUpcomingAppointmentsV2($user_id, $queryParams);
    }

    public static function getAppointmentsById($id)
    {

        $appointment = PatientAppointment::find()->byId($id)->one();
        if (!empty($appointment)) {
            return $appointment;
        } else {
            return Utility::apiError('201', 'appointment_not_found');
        }
    }

    public static function getAppointmentByCode($code)
    {
        return PatientAppointment::find()->byCode($code)->one();
    }

    public static function getAppointmentsByDate($user_id, $queryParams)
    {
        return PatientAppointment::getAppointmentsByDate($user_id, $queryParams);
    }

    public static function getAppointmentsByMonth($user_id, $queryParams)
    {
        return PatientAppointment::getAppointmentsByMonth($user_id, $queryParams);
    }

    public static function getAppointmentsByMonthCount($user_id, $queryParams)
    {
        return PatientAppointment::getAppointmentsByMonthCount($user_id, $queryParams);
    }

    public static function getAppointmentsByMonthByClinic($clinic_id, $queryParams)
    {
        return PatientAppointment::getAppointmentsByMonthByClinic($clinic_id, $queryParams);
    }

    public static function getSlotAppointment($data)
    {

        #update doctor schedule id to doctor id and clinic id.
        //        if (isset($data['schedule_id']) && $data['schedule_id'] != '') {
        if (isset($data['appointment_id']) && $data['appointment_id'] != '') {
            return PatientAppointment::getAppointmentBySchedule($data['timezone'], $data['date'], $data['appointment_id']);
        } else {
            return Utility::apiError('201', 'invalid_params');
            //                $result = PatientAppointment::getAppointmentBySchedule($data['schedule_id'], $data['timezone'], $data['date']);
        }
        return $result;
        //        } else {
        //            return Utility::apiError('201', 'invalid_params');
        //        }
    }

    public static function updateStatus($data)
    {

        if (isset($data['appointment_id']) && $data['appointment_id'] != '') {
            $result = PatientAppointment::updateStatus($data);
            return $result;
        } else {
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * Function will use for send mail to clinic , patient, and doctor when booked an appointment
     * @param type $post
     * {$patientInfo} store information about patient
     * {$clinicInfo} store information about patient's clinic   
     * {$clinicLogo} store logo of clinic   
     * {$doctorInfo} store doctor information that has fixed appointment with patient
     * {$template} email templete that will be send to clinic , patient, and doctor when booked an appointment
     * {$data} store the information about appointment that will send with email
     * fun changeValues() use to change content of template
     * fun sendMailToPatient() will use if patient have email address
     * fun sendMessageToPatient() will use if patient does not have email address
     * @descA
     */
    public static function sendConfirmMail($post, $appointment)
    {
        $patientInfo = Patient::find()->where(['id' => $post['appointment']['patient_id']])->one();
        $clinicInfo = Clinic::find()->where(['id' => $patientInfo->clinic_id])->one();

        /**
         * - if clinic is healthlink , mail will not be sent
         * - 
         */
        if ($clinicInfo->clinic_id == 'healthlink') {
            return false;
        }

        $clinicLogo = Utility::checkClinicEmailLogoExist($clinicInfo->logo, $clinicInfo->user_id);
        $doctorInfo = \common\models\Doctor::find()->where(['id' => $post['appointment']['doctor_id']])->one();


        $appointmentDate = date('m-d-Y', strtotime($appointment->start_time));
        $appointmentTime = date('h:i A', strtotime($appointment->start_time));
        $link = TinyUrl::getTinyUrl(Utility::getAppLinkUrl($clinicInfo->id)); // added
        //$template = EmailTemplate::find()->byTitle('appointment')->one();
        $clinicTemplate = EmailTemplate::find()->byTitle('clinic_appointment')->one();
        $doctorTemplate = EmailTemplate::find()->byTitle('doctor_appointment')->one();
        if (\Yii::$app->user->identity->user_role === 'patient' || \Yii::$app->user->identity->user_role === 'nurse') {
            $status = 'requested';
        } else if (\Yii::$app->user->identity->user_role === 'clinic' || \yii::$app->user->identity->user_role == 'scheduler' || \yii::$app->user->identity->user_role == 'clinic_admin') {
            $status = 'confirmed';
        }

        $startDateandTime = $post['appointment']['start_time'];
        $timezoneDetail = $post['appointment']['timezone'];
        $patientTimezone = Utility::TztoCode($startDateandTime, $timezoneDetail);

        $data = [
            '{%patient_name%}' => ucfirst($patientInfo->user->first_name) . " " . ucfirst($patientInfo->user->last_name),
            '{%doctor_name%}' => $doctorInfo->title . '.' . " " . ucfirst($doctorInfo->user->last_name),
            '{%reason_of_visit%}' => $appointment->reason_of_visit,
            '{%clinic_name%}' => ucwords($patientInfo->clinic->clinic_name),
            '{%status%}' => $status,
            '{%date%}' => date('d-M-Y', strtotime($post['appointment']['start_time'])),
            '{%time%}' => date('h:i A', strtotime($post['appointment']['start_time'])) . " " . $patientTimezone,
            '{%logo%}' => $clinicLogo,
            '{%link%}' => $link
        ];

        // $content = Utility::changeValues($data, $template->content);
        $clinicContent = Utility::changeValues($data, $clinicTemplate->content);
        $doctorContent = Utility::changeValues($data, $doctorTemplate->content);

        $admin_email = Utility::getConfig('admin_email');
        $patientAlert = json_decode($patientInfo->user->recieve_alert_on);
        $doctorAlert = json_decode($doctorInfo->user->recieve_alert_on);
        $clinicAlert = json_decode($clinicInfo->user->recieve_alert_on);
        /*
         * send email to patient if patient mentions its email Id and 
         * then check if patinet enables email in settings  
         */
        if (!empty($patientInfo->user->email)) {
            if (!empty($patientAlert) && $patientAlert->email != '') {
                self::sendMailToPatient($doctorInfo, $patientInfo, $post, $clinicLogo, $patientTimezone, $appointment);
            }
        }

        $mailTitle = "Appointment Confirm";
        if (isset($status) && $status == 'requested') {
            $mailTitle = "Appointment Request";
        }

        if (!empty($clinicAlert) && $clinicAlert->email != '') {
            Utility::sendEmail($clinicInfo->user->email, $admin_email, '', $mailTitle, $clinicContent);
        }
        /*
         *  send email to doctor after appointment has been booked
         */
        if (!empty($doctorAlert) && $doctorAlert->email != '') {
            $admin_email = self::getPatientClinicEmail($patientInfo);
            Utility::sendEmail($doctorInfo->user->email, $admin_email[0], '', $mailTitle, $doctorContent, $admin_email[1]);
        }

        /*
         * send message to patient if patient enables it in settings depending on the condition
         * that on which number it wants to receive message.
         */
        if (!empty($patientAlert) && $patientAlert->sms != '') {
            self::sendMessageToPatient($doctorInfo, $patientInfo, $post, $appointmentDate, $appointmentTime);
        }
        /*
         * send message to doctor if doctor enables it in settings depending on the condition
         * that on which number doctor wants to receive message.
         */
        if (!empty($doctorAlert) && $doctorAlert->sms != '') {
            self::sendMessageToDoctor($doctorInfo, $patientInfo, $post, $appointmentDate, $appointmentTime);
        }
        /*
         * send message to clinic if clinic enables it in settings depending on the condition
         * that on which number clinic wants to receive message.
         */
        if (!empty($clinicAlert) && $clinicAlert->sms != '') {
            self::sendMessageToClinic($doctorInfo, $patientInfo, $clinicInfo, $post, $appointmentDate, $appointmentTime);
        }
    }

    /**
     * @param type $doctorInfo {contain doctor information}
     * @param type $patientInfo {contain patient information}
     * @param type $post {data that will send with email}
     * @param type $clinicInfo {contain clinc information}
     * @param type $clinicLogo {contain clinc logo}
     * {$data} store the information about appointment that will send with email
     * @descS 
     */
    public static function sendMailToPatient($doctorInfo, $patientInfo, $post, $clinicLogo, $patientTimezone, $appointment)
    {
        $template = EmailTemplate::find()->byTitle('appointment')->one();
        if (\Yii::$app->user->identity->user_role === 'patient') {
            $appointment_date = date('d-M-Y', strtotime($post['appointment']['start_time']));
        } else {
            $appointment_date = date('d-M-Y', strtotime($post['appointment']['start_time']));
        }
        $data = [
            '{%patient_name%}' => ucfirst($patientInfo->user->first_name) . " " . ucfirst($patientInfo->user->last_name),
            '{%doctor_name%}' => $doctorInfo->title . '.' . " " . ucfirst($doctorInfo->user->last_name),
            '{%reason_of_visit%}' => $appointment->reason_of_visit,
            '{%clinic_name%}' => ucwords($patientInfo->clinic->clinic_name),
            '{%date%}' => $appointment_date,
            '{%time%}' => date('h:i A', strtotime($post['appointment']['start_time'])) . " " . $patientTimezone,
            '{%logo%}' => $clinicLogo,
        ];
        $content = Utility::changeValues($data, $template->content);
        $admin_email = self::getPatientClinicEmail($patientInfo);
        Utility::sendEmail($patientInfo->user->email, $admin_email[0], '', "Appointment Confirm", $content, $admin_email[1]);
    }

    /**
     * @param $doctorInfo, $patientInfo, $post, $appointmentDate, $appointmentTime
     * @descS Send message to Patient
     */
    public static function sendMessageToPatient($doctorInfo, $patientInfo, $post, $appointmentDate, $appointmentTime)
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

        $template = SmsTemplate::find()->byTitle('appointment')->one();
        $templateData = [
            '{%patient_name%}' => ucfirst($patientInfo->user->first_name) . " " . ucfirst($patientInfo->user->last_name),
            '{%doctor_name%}' => ucfirst($doctorInfo->title) . '. ' . ucfirst($doctorInfo->user->last_name),
            '{%clinic_name%}' => $patientInfo->clinic->clinic_name,
            '{%date%}' => $appointmentDate,
            '{%time%}' => $appointmentTime,
            '{%link%}' => TinyUrl::getTinyUrl(Utility::getAppLinkUrlForMsg()),
        ];
        $content = Utility::changeValues($templateData, $template->content);
        $data['message'] = $content;

        Utility::sentTwilioMessage($data);
    }


    /**
     * @param $doctorInfo, $patientInfo, $post, $appointmentDate, $appointmentTime
     * @descS Send message to Doctor
     */
    public static function sendMessageToDoctor($doctorInfo, $patientInfo, $post, $appointmentDate, $appointmentTime)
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

        $clinicId = isset($patientInfo->clinic_id) ? $patientInfo->clinic_id : '';
        $link = Utility::getAppLinkUrl($clinicId); // added
        if (\Yii::$app->user->identity->user_role === 'clinic') {
            $text = 'confirmed';
        } else {
            $text = 'requested';
        }


        $template = SmsTemplate::find()->byTitle('doctor_appointment')->one();
        $templateData = [
            '{%patient_name%}' => ucfirst($patientInfo->user->first_name) . " " . ucfirst($patientInfo->user->last_name),
            '{%clinic_name%}' => $patientInfo->clinic->clinic_name,
            '{%verb%}' => $text,
            '{%date%}' => $appointmentDate,
            '{%time%}' => $appointmentTime,
            '{%link%}' => TinyUrl::getTinyUrl(Utility::getAppLinkUrlForMsg())
        ];
        $content = Utility::changeValues($templateData, $template->content);
        $data['message'] = $content;


        Utility::sentTwilioMessage($data);
    }

    /**
     * @param $doctorInfo, $patientInfo, $clinicInfo, $post, $appointmentDate, $appointmentTime
     * @descS Send message to clinic
     */
    public static function sendMessageToClinic($doctorInfo, $patientInfo, $clinicInfo, $post, $appointmentDate, $appointmentTime)
    {
        $data = [];
        if (!empty($clinicInfo->user->phone_number)) {
            $data['country_code'] = $clinicInfo->user->country_code;
            $data['phone_number'] = $clinicInfo->user->phone_number;
        }
        $clinicId = isset($patientInfo->clinic_id) ? $patientInfo->clinic_id : '';
        $link = Utility::getAppLinkUrlForMsg($clinicId); // added
        if (\Yii::$app->user->identity->user_role === 'clinic') {
            $text = 'confirmed';
        } else {
            $text = 'requested';
        }
        $template = SmsTemplate::find()->byTitle('clinic_appointment')->one();
        $templateData = [
            '{%patient_name%}' => ucfirst($patientInfo->user->first_name) . " " . ucfirst($patientInfo->user->last_name),
            '{%doctor_name%}' => ucfirst($doctorInfo->title) . '. ' . ucfirst($doctorInfo->user->last_name),
            '{%clinic_name%}' => $clinicInfo->clinic_name,
            '{%verb%}' => $text,
            '{%date%}' => $appointmentDate,
            '{%time%}' => $appointmentTime,
            '{%link%}' => TinyUrl::getTinyUrl(Utility::getAppLinkUrlForMsg())
        ];
        $content = Utility::changeValues($templateData, $template->content);
        $data['message'] = $content;

        Utility::sentTwilioMessage($data);
    }

    /**
     * @param $appointment_id, $clinic_id, $doctor_id, $patient_id, $notification_subject, $date_time,$timezone
     * @descS this function is used to save notifications 
     */
    public static function saveNotification($appointment_id, $clinic_id, $doctor_id, $patient_id, $notification_subject, $date_time, $timezone = 'UTC')
    {
        $notification_id = Notification::find()->where(['subject' => $notification_subject])->one();  # 5 for cancel appointment
        if (isset($notification_id['id'])) {
            $notification['notification_id'] = $notification_id['id'];
        } else {
            $notification['notification_id'] = 0;
        }
        $notification['custom_fields'] = array("clinic_id" => $clinic_id, "doctor_id" => $doctor_id, "patient_id" => $patient_id, "appointment_id" => $appointment_id, "date_time" => $date_time);
        $notification['timezone'] = $timezone;
        $doctorInfo = \common\models\Doctor::find()->where(['id' => $doctor_id])->one();
        $notification['to_user_id'] = $doctorInfo['user_id'];
        UserNotifications::addDashboardNotification($notification, 'doctor');

        if (\yii::$app->user->identity->user_role != 'clinic' && \yii::$app->user->identity->user_role != 'scheduler' && \yii::$app->user->identity->user_role != 'clinic_admin') {
            $clinicInfo = Clinic::find()->where(['id' => $clinic_id])->one();
            $notification['to_user_id'] = $clinicInfo['user_id'];
            UserNotifications::addDashboardNotification($notification);
        } else {
            $patientInfo = Patient::find()->where(['id' => $patient_id])->one();
            $notification['to_user_id'] = $patientInfo['user_id'];
            UserNotifications::addDashboardNotification($notification, 'patient');

            #status update notification if clinic already accepted
            PatientAppointment::saveCncelNotification($appointment_id, $clinic_id, $doctor_id, $patient_id, 'accept_appointment', $date_time);
        }
    }

    /**
     * @param $post
     * @return mixed
     * @descS this function is used to get appointments by status 
     */
    public static function getAppointmentByStatus($post)
    {
        $doctor = Doctor::find()->byUserId(\yii::$app->user->id)->one();
        $utcDate = date('Y-m-d H:i:s', strtotime(Utility::converToTz($post['date'], 'UTC', $post['timezone'])));
        $query = PatientAppointment::find()->byDoctorId($doctor->id)->byStatus($post['status'])->upcomingUtcDateCondition(array('utc_date' => $utcDate));
        return $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $query->count(),
            ],
        ]);
    }

    /**
     * @param $id
     * @return boolean
     * @descS this function is used to detele an appointment 
     */
    public static function deleteAppointment($id)
    {
        $appointment = PatientAppointment::find()->where(['id' => $id])->one();
        if (!empty($appointment)) {
            $tmpData = [];
            $patient = $appointment->patient;
            if (Validate::permissionToUpdatePatient($patient->id)) {

                $tmpData['patient_user_id'] = $patient->user_id;
                $tmpData['doctor_user_id'] = $appointment->doctor->user_id;
                $tmpData['clinic_user_id'] = $appointment->clinic->user_id;

                /**
                 * remove reminder notifications
                 */
                ReminderNotification::removeReminderNotification($appointment);

                $appointment->delete();
                return $tmpData;
            } else {
                Utility::apiError('403', 'invalid_user_access');
            }
        } else {
            return false;
        }
    }

    /**
     * @param $post
     * @return mixed 
     * @descS this function is used to verify insurance  
     */
    public function veryfyInsuranceDetail($post)
    {
        $data = array();
        if (isset($post['doctor_id']) && $post['doctor_id'] != '') {
            $doctor = Doctor::find()->byId($post['doctor_id'])->one();
            if (!isset($doctor->id)) {
                return Utility::apiError('201', 'invalid_params');
            }

            $data['npi_number'] = $doctor->npi_number;
            $data['doctor_first_name'] = $doctor->user->first_name;
            $data['doctor_last_name'] = $doctor->user->last_name;
        } else {
            return Utility::apiError('201', 'invalid_params');
        }

        if (isset($post['patient_id']) && $post['patient_id'] != '') {
            $patient = Patient::find()->byId($post['patient_id'])->one();
            if (!isset($patient->id)) {
                return Utility::apiError('201', 'invalid_params');
            }
            $data['patient_first_name'] = $patient->user->first_name;
            $data['patient_last_name'] = $patient->user->last_name;
            $data['patient_dob'] = $patient->user->date_of_birth;

            #get patient insurance detail
            $insuranceDetial = PatientInsurance::find()->byPatientId($patient->id)->one();
            if (!isset($insuranceDetial->id)) {
                return Utility::apiError('201', 'invalid_params');
            }
            $data['subscriber_id'] = $insuranceDetial->subscriber_id;
            $data['company_name'] = $insuranceDetial->company_name;
        } else {
            return Utility::apiError('201', 'invalid_params');
        }

        $response = self::insurancePokitDoc($data);
        if ($response['status'] == 'success') {
            $res = array();
            $speciality_list = array();
            $insurance_res = ((array)$response['data']);
            $res['data'] = $insurance_res;
            #get speciality list according to primary_care
            $speciality = \common\models\Speciality::find()->where(['primary_care' => '1'])->all();
            if (count($speciality) > 0) {
                foreach ($speciality as $spl) {
                    $speciality_list[] = $spl->id;
                }
            }

            #use variable to check docotr in primary care speciality or not 
            $doctor_primary_care = 0;

            #get doctor all speciality9
            $doctor_speciality = \common\models\DoctorSpeciality::find()->where(['doctor_id' => $post['doctor_id']])->all();
            if (count($doctor_speciality) > 0) {
                foreach ($doctor_speciality as $ds) {
                    if (in_array($ds->speciality_id, $speciality_list)) {
                        $doctor_primary_care = 1;
                        break;
                    }
                }
            }
            if (count($res['data']['coverage']->copay) > 1) {
                if ($doctor_primary_care == 1) {
                    $res['amount'] = $res['data']['coverage']->copay[0]->copayment;
                    $res['coverage_level'] = $res['data']['coverage']->copay[0]->coverage_level;
                } else {
                    $res['amount'] = $res['data']['coverage']->copay[1]->copayment;
                    $res['coverage_level'] = $res['data']['coverage']->copay[1]->coverage_level;
                }
            } else {
                if (isset($res['data']['coverage']->copay[0]->copayment)) {
                    $res['amount'] = $res['data']['coverage']->copay[0]->copayment;
                    $res['coverage_level'] = $res['data']['coverage']->copay[0]->coverage_level;
                } else {
                    $res['amount'] = array("amount" => 0, "currency" => "USD");
                    $res['coverage_level'] = '';
                }
            }

            return $res;
        } else {
            $res = Utility::apiError('201', 'invalid_params');
            $res['data'] = $response['data'];
            return $res;
        }
    }

    /**
     * @param $post
     * @return mixed 
     * @descS this function is used to check pokidoc eligibility  
     */
    public static function insurancePokitDoc($post)
    {
        try {
            $client = new PlatformClient(yii::getAlias('@pokitdok_client_id'), yii::getAlias('@pokitdok_client_secret'));
            # Submit an eligibility request
            $client->eligibility(array(
                'member' => array(
                    'id' => $post['subscriber_id'],
                    'birth_date' => "1970-01-01",
                    'first_name' => "Jane",
                    'last_name' => "Doe"
                ),
                'provider' => array(
                    'npi' => "1467560003",
                    'last_name' => "AYA-AY",
                    'first_name' => "JEROME",
                ),
                //            'service_types' => array("health_benefit_plan_coverage"),
                'trading_partner_id' => $post['company_name']
            ));

            $response = $client->getResponseBody();
            if (isset($response->data)) {
                $data = $response->data;
                if ($data->valid_request) {
                    return array("status" => 'success', "data" => $data);
                } else {
                    return array("status" => 'error', "data" => array());
                }
            }
        } catch (Exception $e) {
            return array("status" => 'error', "data" => json_decode($e->getMessage(), true));
        }
    }

    /**
     * @param $post,$payment_detail
     * @return mixed 
     * @descS this function is used to make authorized payment   
     */
    public static function doAuthorizedPayment($post, $payment_detail)
    {
        // $authorized = new Authorized($payment_detail['authorize_public_key'], $payment_detail['authorize_private_key']);
        // $payment = $post['payment'];
        // $card = $payment['card'];
        // $response = $authorized->makePayment($payment['amount'], $card['card_number'], $card['card_month'] . $card['card_year']);
        // return $response;
        // #update payment status 

        $paymentResponse = array();
        $payment = $post['payment'];
        $card = $payment['card'];
        if (isset($card['card_cvv_number']) &&  $card['card_cvv_number'] != '') {
            $objAuthorizeAPI = new AuthorizeAPI($payment_detail['authorize_public_key'], $payment_detail['authorize_private_key']);
            $objAuthorizeAPI->setCreditCardParameters($card['card_number'], "20" . $card['card_year'] . '-' . $card['card_month'], $card['card_cvv_number']);
            $arrChargeResponse = $objAuthorizeAPI->directChargeCCeCheck('cc', $payment['amount']);
            if ($arrChargeResponse['paymentFlag'] == 1) {
                $paymentResponse['approved'] = 1;
                $paymentResponse['transaction_id'] = $arrChargeResponse['transId'];
                $paymentResponse['response_reason_text'] = '';
            } else {
                $paymentResponse['approved'] = 0;
                $paymentResponse['transaction_id'] = '';
                $paymentResponse['response_reason_text'] = $arrChargeResponse['message'];
            }
        } else {
            $paymentResponse['approved'] = 0;
            $paymentResponse['transaction_id'] = '';
            $paymentResponse['response_reason_text'] = "Invalid card detail.";
        }

        return $paymentResponse;
    }

    /**
     * @return boolean
     * @descA function use to delete block appointment, occupied via patient by golden pay or flatterwave
     * @call AppointmentController/actionRemoveBlockSlot
     */
    public static function removeBlockAppointmentSlot()
    {
        $blockAppointment = PatientAppointment::find()->byPaymentStatus('unpaid')->byPaymentGatewayIn(['goldenpay', 'flutterwave'])->all();
        if (!empty($blockAppointment)) {
            foreach ($blockAppointment as $appointment) {
                # get current time in UTC timezone and convert it to linux timestamp
                $currentDatetime = strtotime(Utility::getCurrentTimeZone('UTC'));
                # convert appointment to linux timestamp
                $apptCreatedTime = strtotime($appointment->created_at);
                # add 5 min to appointment created date time 
                $apptAfter5Min = $apptCreatedTime + (60 * 5);
                # check current time to appointment created time+5min to release block appointment time  
                if ($currentDatetime > $apptAfter5Min) {
                    # remove temporary book appointment  
                    $appointment->delete();
                    // $appointment->payment_gateway = 'test';
                    // $appointment->save();
                }
            }
        }
        return true;
    }

    public static function getAppointmentReport($post)
    {
        $pageSize = !empty($post['page_size']) ? $post['page_size'] : 10;

        $sql = self::makeAppReportSql($post);

        $countQuery = \yii::$app->db->createCommand($sql)->query();
        $count = $countQuery->rowCount;
        $dataProvider = new \yii\data\SqlDataProvider([
            'sql' => $sql,
            'totalCount' => $count,
            'pagination' => [
                'pageSize' => $pageSize,
            ],
        ]);

        if (!empty($dataProvider)) {
            $data = [];
            foreach ($dataProvider->getModels() as $key => $value) {
                $time = strtotime($value['end_time']) - strtotime($value['start_time']);
                $value['end_time'] = floor(($time / 60) % 60);
                $data[] = $value;
            }

            $dataProvider->setModels($data);
            return $dataProvider;
        }
        return false;
    }

    public static function getAppointmentReportCsv($post)
    {

        $sql = self::makeAppReportSql($post);
        $countQuery = \yii::$app->db->createCommand($sql)->query();
        $count = $countQuery->rowCount;
        $dataProvider = new \yii\data\SqlDataProvider([
            'sql' => $sql,
            'totalCount' => $count,
            'pagination' => false
        ]);

        if (!empty($dataProvider)) {
            header('Content-type: text/csv');
            header('Content-Disposition: attachment; filename="report.csv"');

            // do not cache the file
            header('Pragma: no-cache');
            header('Expires: 0');

            // create a file pointer connected to the output stream
            $file = fopen('php://output', 'w');

            // send the column headers
            fputcsv($file, array('Clinic Name', 'Patient Name', 'Doctor Name', 'Appointment date', 'Reason for visit', 'Appointment mode', 'Appointment status', 'Payment type', 'Duration', 'Group', 'Sponsor'));


            // output each row of the data
            foreach ($dataProvider->getModels() as $row) {
                $data = [];
                $time = '';
                if (!empty($row['start_time']) && !empty($row['end_time'])) {
                    $time = strtotime($row['end_time']) - strtotime($row['start_time']);
                    $row['end_time'] = floor(($time / 60) % 60);
                }
                if (empty($row['sponsor'])) {
                    $sponsor = 'Both';
                } else {
                    $sponsor = ($row['sponsor'] == '1') ? 'Yes' : 'No';
                }
                $data[] = ucwords($row['clinic_name']);
                $data[] = ucwords($row['patient_name']);
                $data[] = ucwords($row['doctor_name']);
                $data[] = date('m-d-Y', strtotime($row['date'])) . ' ' . date('H:i ', strtotime($row['start_time']));
                $data[] = $row['reason_of_visit'];
                $data[] = $row['mode'];
                $data[] = $row['status'];
                $data[] = $row['payment_status'];
                $data[] = !empty($row['end_time']) ? $row['end_time'] . ' Min' : '';
                $data[] = !empty($row['group_name']) ? $row['group_name'] : '-';
                $data[] = $sponsor;
                fputcsv($file, $data);
            }


            exit();
        }
    }

    private static function makeAppReportSql($post)
    {
        $having = ' 1 ';
        $key = yii::$app->params['encrypt_key'];
        $where = ' pa.id is not null';
        if (!empty($post['patient_id'])) {
            $where .= " AND pa.patient_id ='" . $post['patient_id'] . "'";
        }
        if (!empty($post['search'])) {
            //            $where.= " AND (up.first_name LIKE '%" . $post['search'] . "%' OR up.last_name LIKE '%" . $post['search'] . "%' OR ud.first_name LIKE '%" . $post['search'] . "%' OR ud.last_name LIKE '%" . $post['search'] . "%')";
            $having .= " AND (patient_name LIKE '%" . $post['search'] . "%' OR doctor_name LIKE '%" . $post['search'] . "%')";
        }

        if (!empty($post['clinic_id'])) {
            $where .= " AND c.id ='" . $post['clinic_id'] . "'";
        }

        if (!empty($post['doctor_id'])) {
            $where .= " AND pa.doctor_id ='" . $post['doctor_id'] . "'";
        }

        if (!empty($post['reason_for_visit'])) {
            $where .= " AND pa.reason_of_visit LIKE '%" . $post['reason_for_visit'] . "%'";
        }

        if (!empty($post['mode'])) {
            $where .= " AND pa.mode = '" . $post['mode'] . "'";
        }

        if (!empty($post['appointment_status'])) {
            $where .= " AND pa.status ='" . $post['appointment_status'] . "'";
        }

        if (!empty($post['from_date']) && empty($post['to_date'])) {
            $where .= " AND pa.date = '" . $post['from_date'] . "'";
        }
        if (!empty($post['from_date']) && !empty($post['to_date'])) {
            $where .= " AND (DATE(pa.start_time) >= '" . $post['from_date'] . "' AND DATE(pa.start_time) <= '" . $post['to_date'] . "')";
        }

        if (!empty($post['sponsor'])) {
            if ($post['sponsor'] == 'yes') {
                $where .= " AND p.sponsor = 1";
            } else if ($post['sponsor'] == 'no') {
                $where .= " AND p.sponsor = 0";
            }
        }

        if (!empty($post['group_id'])) {
            $where .= " AND gp.group_id ='" . $post['group_id'] . "'";
        }

        $sql = "SELECT pa.id,gp.group_id,g.group_name, c.clinic_name,c.id as clinic_id,pa.date, 
            CONCAT(CAST(IFNULL(AES_DECRYPT(up.first_name, '" . $key . "'), up.first_name) AS CHAR(50)),' ', CAST(IFNULL(AES_DECRYPT(up.last_name, '" . $key . "'), up.last_name) AS CHAR(50))) as patient_name, 
            CONCAT(CAST(IFNULL(AES_DECRYPT(ud.first_name, '" . $key . "'), ud.first_name) AS CHAR(50)),' ', CAST(IFNULL(AES_DECRYPT(ud.last_name, '" . $key . "'), ud.last_name) AS CHAR(50))) as doctor_name, 
                pa.patient_id, pa.doctor_id, pa.mode, pa.start_time, pa.end_time, pa.reason_of_visit, pa.status, pa.payment_status,p.sponsor
                FROM patient_appointment pa
                JOIN patient p ON p.id = pa.patient_id
                JOIN user up ON up.id = p.user_id
                JOIN clinic c ON c.id = p.clinic_id
                JOIN doctor d ON d.id = pa.doctor_id
                JOIN user ud ON ud.id = d.user_id
                LEFT JOIN group_patient gp ON gp.patient_id = p.id
                LEFT JOIN `group` g ON gp.group_id = g.id
                WHERE $where 
                    HAVING $having
                ORDER BY pa.id DESC
                ";
        return $sql;
    }

    /**
     * get appointmet by clinic admin or scheduler
     */
    public static function getAppointmentsDateRangeByClinicAdmin($queryParams)
    {
        $user_id = Yii::$app->user->id;
        $data['sch_user_id'] = $user_id;
        if ($queryParams['clinic_id'] !== 'all') {
            $data['clinic_id'] = $queryParams['clinic_id'];
        }
        $clinicIds = \common\models\eloquent\Clinic::queryAllClinicIdsOfClinicAdmin($data, true);
        if (!empty($clinicIds)) {
            $queryParams['clinic_id'] = implode(',', $clinicIds);
            return self::getAppointmentsDateRangeByClinic($queryParams);
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * @descA get appointment by date range of a clinic
     *  
     */
    public static function getAppointmentsDateRangeByClinic($queryParams)
    {
        if (empty($queryParams['from_date']) || empty($queryParams['to_date'])) {
            return Utility::apiError('201', 'request_parameter_empty');
        } else {
            $param = $queryParams;
            $param['from'] = $param['from_date'] . " 00:00:00";
            $param['to'] = $param['to_date'] . " 23:59:59";

            $param['fromUtc'] = Utility::converToTz($param['from'], 'UTC', $param['timezone']);
            $param['toUtc'] = Utility::converToTz($param['to'], 'UTC', $param['timezone']);

            $param['fromUnix'] = strtotime($param['fromUtc']);
            $param['toUnix'] = strtotime($param['toUtc']);

            $param['sessionGmt'] = Utility::converToTzFormat('P', $param['fromUtc'], $param['timezone'], 'UTC');

            return \common\models\eloquent\PatientAppointment::queryAllAppointmentsDateRangeByClinic($param);
        }
    }

    /**
     * get appointmet by selcted  date by clinic admin or scheduler
     */
    public static function getAppointmentsDateByClinicAdmin($queryParams)
    {
        $user_id = Yii::$app->user->id;
        $data['sch_user_id'] = $user_id;
        if ($queryParams['clinic_id'] !== 'all') {
            $data['clinic_id'] = $queryParams['clinic_id'];
        }
        $clinicIds = \common\models\eloquent\Clinic::queryAllClinicIdsOfClinicAdmin($data, true);
        if (!empty($clinicIds)) {
            $queryParams['clinic_id'] = implode(',', $clinicIds);
            return self::getAppointmentsDateByClinic($queryParams);
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * @descA get appointment by selcted  date of a clinic
     *  
     */
    public static function getAppointmentsDateByClinic($queryParams)
    {
        if (empty($queryParams['date'])) {
            return Utility::apiError('201', 'request_parameter_empty');
        } else {
            $param = $queryParams;
            $param['from'] = $param['date'] . " 00:00:00";
            $param['to'] = $param['date'] . " 23:59:59";

            $param['fromUtc'] = Utility::converToTz($param['from'], 'UTC', $param['timezone']);
            $param['toUtc'] = Utility::converToTz($param['to'], 'UTC', $param['timezone']);
            $param['fromUnix'] = strtotime($param['fromUtc']);
            $param['toUnix'] = strtotime($param['toUtc']);

            $param['sessionGmt'] = Utility::converToTzFormat('P', $param['fromUtc'], $param['timezone'], 'UTC');

            $appointments = \common\models\eloquent\PatientAppointment::queryAllAppointmentsDateRangeByClinic($param);

            $aptArray = [];
            foreach ($appointments->getModels() as $res) {
                $doctor = \common\models\eloquent\Doctor::queryOneDoctorById($res['doctor_id']);
                if (!empty($doctor)) {
                    $doctor['profile_picture'] = \api\components\Utility::checkProfileImageExist($doctor['profile_picture']);
                }
                $res['doctor_id'] = $doctor;

                $patient = \common\models\eloquent\Patient::queryOnePatientById($res['patient_id']);
                if (!empty($patient)) {
                    $patient['profile_picture'] = \api\components\Utility::checkProfileImageExist($patient['profile_picture']);
                }
                $res['patient_id'] = $patient;


                $aptArray[] = $res;
            }
            $appointments->setModels($aptArray);
            return $appointments;
        }
    }

    public static function getCartUpcomingAppointments($userId, $post)
    {
        return PatientAppointment::getCartUpcomingAppointments($userId, $post);
    }

    /**
     * - update disposition in patient appointment
     * @param $post
     * @return Boolean
     */
    public static function updateDisposition($post)
    {
        if (isset($post['appointment_id']) && !empty($post['appointment_id'])) {

            $user_id = yii::$app->user->id;
            if (\yii::$app->user->identity->user_role == 'doctor') {
                try {
                    $appointment = PatientAppointment::find()->byId($post['appointment_id'])->one();
                    if (isset($appointment['id'])) {
                        $appointment->disposition = $post['disposition'];
                        if ($appointment->save(false)) {
                            return true;
                        } else {
                            return false;
                        }
                    } else {
                        return Utility::apiError('201', 'invalid_params');
                    }
                } catch (\Exception $e) {
                    return $e->__toString();
                    // return Utility::apiError('201', 'invalid_params');
                }
            } else {
                return Utility::apiError('403', 'invalid_user_access');
            }
        } else {
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * @descA get appointment by date range of a clinic
     *  
     */
    public static function getAppointmentStats($param)
    {
        $response = [
            'is_appointment' => false, 'count_appointment' => 0
        ];

        if (empty($param['from_datetime']) || empty($param['timezone'])) {
            return Utility::apiError('201', 'request_parameter_empty');
        } else {
            $param['from'] = $param['from_datetime'];
            $param['to'] = date('Y-m-d', strtotime($param['from_datetime'])) . " 23:59:59";

            $param['fromUtc'] = Utility::converToTz($param['from'], 'UTC', $param['timezone']);
            $param['toUtc'] = Utility::converToTz($param['to'], 'UTC', $param['timezone']);

            $param['fromUnix'] = strtotime($param['fromUtc']);
            $param['toUnix'] = strtotime($param['toUtc']);

            $param['sessionGmt'] = Utility::converToTzFormat('P', $param['fromUtc'], $param['timezone'], 'UTC');
            $param['status'] = "'accept','pending'";
            $param['payment_status'] = "'paid'";
        }



        $user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'patient') {
            $patient = Patient::find()->byUserId($user_id)->one();
            if (isset($patient['id'])) {

                $param['clinic_id'] = $patient['clinic_id'];
                $param['patient_id'] = $patient['id'];

                $appointmet = \common\models\eloquent\PatientAppointment::queryAllAppointmentsDateRangeByClinic($param);
                if ($appointmet->count > 0) {
                    $response['is_appointment'] = true;
                    $response['count_appointment'] = $appointmet->count;
                }
                return $response;
            } else {
                return Utility::apiError('403', 'invalid_user_access');
            }
        } else if (\yii::$app->user->identity->user_role == 'doctor') {
            $dcotor = Doctor::find()->byUserId($user_id)->one();
            if (isset($dcotor['id'])) {

                $clinicIds = \common\models\eloquent\Doctor::queryAllDoctorClinicById($dcotor['id']);
                $param['clinic_id'] = isset($clinicIds['clinic_ids']) && !empty($clinicIds['clinic_ids']) ? $clinicIds['clinic_ids'] : 0;
                $param['doctor_id'] = $dcotor['id'];

                $appointmet = \common\models\eloquent\PatientAppointment::queryAllAppointmentsDateRangeByClinic($param);
                if ($appointmet->count > 0) {
                    $response['is_appointment'] = true;
                    $response['count_appointment'] = $appointmet->count;
                }
                return $response;
            } else {
                return Utility::apiError('403', 'invalid_user_access');
            }
        } else {
            return Utility::apiError('201', 'invalid_params');
        }
    }

    public static function getAppointmentRelatedUsers($data)
    {

        $user_id = yii::$app->user->id;

        if (\yii::$app->user->identity->user_role == 'scheduler' || \yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'clinic') {

            if (isset($data['appointment_id']) && $data['appointment_id'] != '') {
                $tmpData = [];
                $appointment = PatientAppointment::findAppointmentByAttr(['id' => $data['appointment_id']]);

                $tmpData['clinic_user_id'] = $appointment->clinic->user_id;
                $tmpData['patient_user_id'] = $appointment->patient->user_id;
                $tmpData['doctor_user_id'] = $appointment->doctor->user_id;

                return $tmpData;
            } else {
                return Utility::apiError('201', 'invalid_params');
            }
        } else {
            return Utility::apiError('201', 'invalid_params');
        }
    }
}
