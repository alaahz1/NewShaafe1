<?php

namespace api\models;

use Yii;
use yii\base\Model;
use yii\web\UploadedFile;
use yii\data\ActiveDataProvider;
use api\models\Clinics;
use api\models\Patients;
use api\models\GoldenPay;
use api\components\Utility;
use api\models\Authorized;
use common\models\Cart;
use common\models\User;
use common\models\Clinic;
use common\models\Doctor;
use common\models\Patient;
use common\models\CartClinic;
use common\models\CartDoctors;
use common\models\DoctorSchedules;
use common\models\PatientInsurance;
use common\models\UserPaymentSetting;
use common\models\PatientAppointment;
use common\models\PatientQuestionnaire;
use common\models\PatientCartQuestionnaire;
use common\models\PatientAppointmentPayment;
use api\components\SingularPayments;

/**
 * @since Apr 25, 2018
 * @descA Carts model
 */
class Carts extends Model
{

    private static function addNewCart($params)
    {
        $user_id = yii::$app->user->id;
        try {
            $connection = \Yii::$app->db;
            $transaction = $connection->beginTransaction();
            try {
                # create new object for chatroom
                $newCart = new Cart();
                # assign values

                $newCart->created_by = $user_id;
                $newCart->name = $params['name'];
                $newCart->reason_of_visit = (int)$params['reason_of_visit'];
                $newCart->questionnaire = (int)$params['questionnaire'];
                $newCart->add_note = (int)$params['add_note'];
                $newCart->payment_at_booking = (int)$params['payment_at_booking'];
                if ($newCart->validate() && $newCart->save()) {
                    # assigned clinic 
                    try {
                        if (self::checkClinicCartLimit($params)) {
                            $setClinicStatus = self::setCartClinic($newCart->id, $params);
                            if (is_object($setClinicStatus)) {
                                $transaction->rollback();
                                return $setClinicStatus;
                            }
                        }
                    } catch (\Exception $e) {                        
                        $transaction->rollback();
                        return Utility::apiError('201', 'cart_limit_exceed');;
                    }


                    // # cart doctor 
                    // $cartDocStatus = self::setCartDoctor($newCart->id, $params);
                    // if (is_object($cartDocStatus)) {
                    //     $transaction->rollback();
                    //     return $cartDocStatus;
                    // }

                    $transaction->commit();
                    return $newCart;
                } else {
                    $transaction->rollback();
                    return $newCart;
                }
            } catch (\Exception $e) {
                $transaction->rollback();
                return Utility::apiError('201', 'invalid_params');
            }
        } catch (\Exception $e) {
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * 
     */
    private static function setCartClinic($cart_id, $params)
    {

        if (isset($params['clinics'])) {
            $clinics = $params['clinics'];
            foreach ($clinics as $val) {
                $cartClinic = new CartClinic();
                $cartClinic->cart_id = $cart_id;
                $cartClinic->clinic_id = $val;
                if ($val != '') {
                    if (!$cartClinic->save()) {
                        return $cartClinic;
                    }
                }
            }
            return true;
        }
    }

    /**
     * 
     */
    private static function setCartDoctor($cart_id, $params)
    {
        if (isset($params['doctors'])) {
            $doctors = $params['doctors'];
            foreach ($doctors as $val) {
                $cartDoc = new CartDoctors();
                $cartDoc->cart_id = $cart_id;
                $cartDoc->doctor_id = $val;
                if ($val != '') {
                    if (!$cartDoc->save()) {
                        return $cartDoc;
                    }
                }
            }
            return true;
        }
    }

    /**
     * @param $params
     * @return
     * @descA this function is used to create chat room according to logged in user's role
     */
    public static function createCart($params)
    {
        
        $user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'clinic') {
            return self::addNewCart($params);
        } else if (\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler') {
            return self::addNewCart($params);
        } else if (\yii::$app->user->identity->user_role == 'admin') {
            return self::addNewCart($params);
        } else {
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * @param $params
     * @return mixed
     * @descA get cart list 
     */
    public static function getCartList($params)
    {
        $pageSize = !empty($params['page_size']) ? $params['page_size'] : 10;
        $user_id = yii::$app->user->id;
        # if logged in user is patient
        if (\yii::$app->user->identity->user_role == 'patient') {
            try {
                $clinicIds = [];
                $patient = \common\models\Patient::find()->byUserId($user_id)->one();
                $clinicIds[] = $patient->clinic_id;
                $query = Cart::find()->byClinicIds($clinicIds);

                $query->orderBy(['cart.id' => SORT_DESC]);
                if (isset($params['search']) && !empty($params['search'])) {
                    $query->byName($params['search']);
                }

                $params['clinic_id'] = $patient->clinic_id;

                $dataProvider = new ActiveDataProvider([
                    'query' => $query,
                    'pagination' => [
                        'pageSize' => $pageSize,
                    ]
                ]);
                return self::returnCartData($dataProvider, $params);
            } catch (\Exception $e) {
                return $e->__toString();
            }
        } else if (\yii::$app->user->identity->user_role == 'clinic') {
            try {
                $clinic = \common\models\Clinic::find()->where(['user_id' => $user_id])->one();
                $query = Cart::find()->join('JOIN', 'cart_clinic', 'cart_clinic.cart_id =cart.id')->where(['cart_clinic.clinic_id' => $clinic->id]);
                $query->orderBy(['cart.id' => SORT_DESC]);
                if (isset($params['search']) && !empty($params['search'])) {
                    $query->byName($params['search']);
                }
                if (isset($params['alphabet']) && $params['alphabet'] != "") {
                    $query->bySearchAlphabet($params['alphabet']);
                }
                $params['clinic_id'] = $clinic->id;
                $dataProvider = new ActiveDataProvider([
                    'query' => $query,
                    'pagination' => [
                        'pageSize' => $pageSize,
                    ]
                ]);
                return self::returnCartData($dataProvider, $params);
            } catch (\Exception $e) {
                return Utility::apiError('201', 'invalid_params');
            }
        } else if (\yii::$app->user->identity->user_role == 'clinic_admin') {
            try {
                $clinicIds = [];
                if (isset($param['clinic_id']) && $param['clinic_id'] != '') {
                    $clinicIds[] = $param['clinic_id'];
                } else {
                    $clinics = Clinics::getSchedulerClinics($user_id);
                    if (!empty($clinics)) {
                        foreach ($clinics as $key => $clinic) {
                            $clinicIds[] = $clinic->id;
                        }
                    }
                }
                $query = Cart::find()->byClinicIds($clinicIds);

                $query->orderBy(['cart.id' => SORT_DESC]);
                if (isset($params['alphabet']) && $params['alphabet'] != "") {
                    $query->bySearchAlphabet($params['alphabet']);
                }

                $dataProvider = new ActiveDataProvider([
                    'query' => $query,
                    'pagination' => [
                        'pageSize' => $pageSize,
                    ]
                ]);
                return self::returnCartData($dataProvider, $params);
            } catch (\Exception $e) {
                return Utility::apiError('201', 'invalid_params');
            }
        } else if (\yii::$app->user->identity->user_role == 'admin') {
            try {

                $query = Cart::find();
                if (isset($params['search']) && !empty($params['search'])) {
                    $query->byName($params['search']);
                }
                if (isset($params['alphabet']) && $params['alphabet'] != "") {
                    $query->bySearchAlphabet($params['alphabet']);
                }
                $query->orderBy(['cart.id' => SORT_DESC]);

                $dataProvider = new ActiveDataProvider([
                    'query' => $query,
                    'pagination' => [
                        'pageSize' => $pageSize,
                    ]
                ]);
                return self::returnCartData($dataProvider, $params);
            } catch (\Exception $e) {
                return Utility::apiError('201', 'invalid_params');
            }
        } else if (\yii::$app->user->identity->user_role == 'doctor') {
            return Utility::apiError('201', 'invalid_params');
        } else if (\yii::$app->user->identity->user_role == 'nurse') {
            $clinic = \common\models\NurseClinics::find()->select('clinic_id')->where(['nurse_id' => $user_id])->one();
            $query = Cart::find()->join('JOIN', 'cart_clinic', 'cart.id=cart_clinic.cart_id')->where(['clinic_id' => $clinic['clinic_id']]);
            if (isset($params['search']) && !empty($params['search'])) {
                $query->byName($params['search']);
            }
            $query->orderBy(['cart.id' => SORT_DESC]);

            $dataProvider = new ActiveDataProvider([
                'query' => $query,
                'pagination' => [
                    'pageSize' => $pageSize,
                ]
            ]);
            return self::returnCartData($dataProvider, $params);
        } else {

            return Utility::apiError('201', 'invalid_params');
        }
    }

    private static function returnCartData($dataProvider, $params)
    {
        $mainArray = [];
        if (!empty($dataProvider)) {
            foreach ($dataProvider->getModels() as $key => $value) {
                $data = [];
                $data['id'] = $value['id'];
                $data['name'] = ucfirst($value['name']);
                $data['reason_of_visit'] = $value['reason_of_visit'];
                $data['questionnaire'] = $value['questionnaire'];
                $data['add_note'] = $value['add_note'];
                $data['payment_at_booking'] = $value['payment_at_booking'];
                $data['created_at'] = $value['created_at'];
                $data['updated_at'] = $value['updated_at'];
                $data['created_by'] = $value['created_by'];
                if (isset($params['clinic_id']) && !empty($params['clinic_id'])) {
                    $data['total_doctors'] = (int)CartDoctors::find()->byCart($value['id'])->byClinic($params['clinic_id'])->count();
                } else {
                    $data['total_doctors'] = (int)CartDoctors::find()->byCart($value['id'])->count();
                }
                $mainArray[] = $data;
            }
        }
        $dataProvider->setModels($mainArray);
        return $dataProvider;
    }

    public static function cartDetails($params)
    {
        $data = Cart::find()->where(['id' => $params['id']])->one();
        if (!empty($data)) {
            return $data;
        }
        return false;
    }

    public static function updateCart($id, $params)
    {
        $user_id = yii::$app->user->id;

        try {
            $connection = \Yii::$app->db;
            $transaction = $connection->beginTransaction();
            try {
                # get cart detail by ID
                $cart = Cart::find()->where(['id' => $id])->one();

                if (!empty($cart)) {
                    # assign values                
                    $cart->created_by = $user_id;
                    $cart->name = $params['name'];
                    $cart->reason_of_visit = (int)$params['reason_of_visit'];
                    $cart->questionnaire = (int)$params['questionnaire'];
                    $cart->add_note = (int)$params['add_note'];
                    $cart->payment_at_booking = (int)$params['payment_at_booking'];

                    if ($cart->validate() && $cart->save()) {
                        # delete records
                        if (\yii::$app->user->identity->user_role !== 'clinic') {
                            $delete = CartClinic::deleteAll('cart_id = :cart_id', [':cart_id' => $id]);
                            # assigned clinic                         
                            $setClinicStatus = self::setCartClinic($cart->id, $params);
                            if (is_object($setClinicStatus)) {
                                $transaction->rollback();
                                return $setClinicStatus;
                            }
                            /**
                             * Delete those doctor whose clinic is not available for cart at the time of update
                             */
                            CartDoctors::deleteAll(['and', 'cart_id = :cart_id', ['not in', 'clinic_id', $params['clinics']]], [':cart_id' => $cart->id]);
                        }
                        $transaction->commit();
                        return $cart;
                    } else {
                        $transaction->rollback();
                        return $cart;
                    }
                } else {

                    return Utility::apiError('201', 'invalid_params');
                }
            } catch (\Exception $e) {
                $transaction->rollback();
                return Utility::apiError('201', 'invalid_params');
            }
        } catch (\Exception $e) {
            return $e->__toString();
        }
    }

    public static function deleteCart($id)
    {
        $model = Cart::find()->where(['id' => $id])->one();
        if (!empty($model)) {
            if (\yii::$app->user->identity->user_role === 'clinic') {
                $clinic = \common\models\Clinic::find()->byUserId(\yii::$app->user->id)->one();
                CartClinic::deleteAll(['cart_id' => $id, 'clinic_id' => $clinic->id]);
            } else {
                Cart::deleteAll(['id' => $id]);
            }
            return true;
        }
        return false;
    }

    public static function cartDetail($cartId)
    {
        $cart = Cart::find()->where(['id' => $cartId])->one();
        $cartClinic = CartClinic::find()->byCartId($cartId)->all();
        if (!empty($cartClinic)) {
            $clinicNameArray = [];
            foreach ($cartClinic as $row) {
                array_push($clinicNameArray, $row->clinic->clinic_name);
            }
        }
        return array(
            'cart' => $cart,
            'clinic_name' => implode(', ', $clinicNameArray)
        );
    }

    public static function requestCartApointment($params)
    {
        $user_id = yii::$app->user->id;

        if (\yii::$app->user->identity->user_role == 'patient') {
            try {

                $patient = Patient::find()->byUserId($user_id)->one();
                if (isset($patient['id'])) {

                    return self::addCartAppointment($params, $patient);
                } else {
                    return Utility::apiError('201', 'invalid_params');
                }
            } catch (\Exception $e) {
                return $e->__toString();
            }
        } else if (\yii::$app->user->identity->user_role == 'nurse') {
            try {
                if (isset($params['appointment']['patient_id']) && !empty($params['appointment']['patient_id'])) {
                    $patient = Patient::find()->where(['id' => $params['appointment']['patient_id']])->one();
                    if (isset($patient['id'])) {
                        return self::addCartAppointment($params, $patient);
                    } else {
                        return Utility::apiError('201', 'invalid_params');
                    }
                } else {
                    return Utility::apiError('201', 'invalid_params');
                }
            } catch (\Exception $e) {
                return $e->__toString();
            }
        } else {
            return Utility::apiError('201', 'invalid_params');
        }
    }

    public static function addCartAppointment($post, $patient)
    {
        $post['appointment']["date"] = $post['appointment']["date_time"];
        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();
        try {
            $model = new PatientAppointment();
            if ($model->load($post['appointment'], '')) {
                $model->code = uniqid() . yii::getAlias('@appointment_key');
                $model->app_booking_id = uniqid() . yii::getAlias('@appointment_key') . strtotime(date('Y-m-d H:i:s'));
                if (isset($post['reason']) && !empty($post['reason'])) {
                    $model->reason_of_visit = $post['reason'];
                }
                $model->cart_id = $post['cart_id'];
                $model->status = 'pending';
                $model->booking_type = 'cart';
                $model->mode = 'video';
                $model->clinic_id = $patient->clinic_id;
                $model->cart_note = (isset($post['appointment']['note']) && !empty($post['appointment']['note'])) ? $post['appointment']['note'] : '';



                if (isset($post['appointment']['timezone']) && $post['appointment']['timezone'] != '') {
                    $fromTz = $post['appointment']['timezone'];
                } else {
                    $fromTz = 'Europe/Athens';
                }
                $toTz = 'UTC';

                $model->timezone = $fromTz;
                $model->created_by = \yii::$app->user->id;
                $model->created_by_type = \yii::$app->user->identity->user_role;
                $model->utc_end_time = date('Y-m-d H:i:s',  strtotime(Utility::getCurrentTimeZone('UTC') . ' +1 day'));
                if (isset($post['payment']['amount']) && $post['payment']['amount'] > 0) {
                    $model->payment_status = 'unpaid';
                } else {
                    $model->payment_status = 'paid';
                }


                if ($model->validate() && $model->save()) {
                    $array['patient_id'] = $model->patient_id;
                    # checking mrNo patient
                    Patients::checkMrnoPatient($array);
                    Utility::execPhpCommand('easy-script/add-patient-if-not-exist ' . $model->patient_id);
                    if (!empty($post['questionnaire'])) {
                        $questionnair = \common\models\PatientCartQuestionnaire::addQuestionnaire($post['questionnaire'], $post['appointment']['patient_id']);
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
                        } else if ($paymentMethod == 'authorize') {
                            #get payment method detail either stripe or authorized

                            if (isset($detail['authorize_private_key']) && isset($detail['authorize_public_key'])) {

                                $payment = self::doAuthorizedPayment($post, $detail);
                                if (!$payment) {
                                    return Utility::apiError('201', 'clinic_payment_details_not_available');
                                }
                                if ($payment->approved) {
                                    $status = 'approved';
                                    $model->payment_status = 'paid';
                                    $model->payment_gateway = 'authorize';
                                    $model->save();
                                    $transaction_id = $payment->transaction_id;
                                    $statu = PatientAppointmentPayment::addPaymentResponse($model->id, $status, $transaction_id, $post['payment']['amount']);
                                    #dashboard notification save
                                    if (is_object($statu)) {
                                        return $statu;
                                    }
                                } else {
                                    $transaction->rollback();
                                    Yii::$app->response->statusCode = '201';
                                    return ['message' => $payment->response_reason_text];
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

    public static function acceptCartApointment($params)
    {
        $user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'doctor') {
            try {
                $doctor = Doctor::find()->byUserId($user_id)->one();
                if (isset($doctor['id']) && $doctor['id'] == $user_id) {

                    $cartAppointment = PatientAppointment::find()->byId($params['appointment_id'])->byBookingType('cart')->one();

                    if (isset($cartAppointment['id'])) {

                        $data = [];
                        $data['timezone'] = $params['timezone'];
                        $data['date_time'] = $cartAppointment['date'];
                        $data['patient_id'] = $cartAppointment['patient_id'];
                        $data['doctor_id'] = $doctor['id'];

                        $schedule = DoctorSchedules::addInstantDoctorScheduleCart($data);
                        $cartAppointment->start_time = $schedule['start_time'];
                        $cartAppointment->end_time = $schedule['end_time'];
                        $cartAppointment->doctor_schedule_id = $schedule['data']['id'];
                        $cartAppointment->doctor_id = $doctor['id'];

                        $sdt = $schedule['start_time'];
                        $edt = $schedule['end_time'];

                        if (isset($params['timezone']) && $params['timezone'] != '') {
                            $fromTz = $params['timezone'];
                        } else {
                            $fromTz = 'Europe/Athens';
                        }
                        $toTz = 'UTC';

                        $utc_start_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($sdt, $toTz, $fromTz)));
                        $utc_end_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($edt, $toTz, $fromTz)));

                        $cartAppointment->utc_start_time = $utc_start_time;
                        $cartAppointment->utc_end_time = $utc_end_time;
                        $cartAppointment->status = 'entered';

                        if ($cartAppointment->validate() && $cartAppointment->save()) {

                            return $cartAppointment;
                        } else {
                            return Utility::apiError('201', 'invalid_params');
                        }
                    } else {
                        return Utility::apiError('201', 'invalid_params');
                    }
                } else {
                    return Utility::apiError('201', 'invalid_params');
                }
            } catch (\Exception $e) {
                return $e->__toString();
            }
        } else {
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * @param $post,$payment_detail
     * @return mixed 
     * @descS this function is used to make authorized payment   
     */
    public static function doAuthorizedPayment($post, $payment_detail)
    {
        $authorized = new Authorized($payment_detail['authorize_public_key'], $payment_detail['authorize_private_key']);
        $payment = $post['payment'];
        $card = $payment['card'];
        $response = $authorized->makePayment($payment['amount'], $card['card_number'], $card['card_month'] . $card['card_year']);
        return $response;
        #update payment status 
    }

    public static function checkClinicCartLimit($params)
    {
        if (isset($params['clinics'])) {
            foreach ($params['clinics'] as $value) {
                $clinic = Clinic::find()->byId($value)->one();
                if (!empty($clinic)) {
                    $cartCount = CartClinic::find()->byClinicId($clinic->id)->count();
                    if ($clinic->number_of_cart == $cartCount) {
                        return false;
                    }
                }
            }
            return true;
        }
    }

    public static function checkUrgentCareExpireDate($params)
    {

        if (isset($params['appointment_id'])) {

            $user_id = yii::$app->user->id;
            if (\yii::$app->user->identity->user_role == 'patient' || \yii::$app->user->identity->user_role == 'nurse') {
                try {

                    $cartAppointment = PatientAppointment::find()->byId($params['appointment_id'])->byBookingType('cart')->one();

                    if (isset($cartAppointment['id'])) {

                        $currentUtcDateTime = Utility::getCurrentTimeZone('UTC');
                        $currentUtcTimeStamp = strtotime($currentUtcDateTime);

                        $appUtcDateTime = $cartAppointment['utc_end_time'];
                        $appUtcTimeStamp = strtotime($appUtcDateTime);

                        if ($currentUtcTimeStamp > $appUtcTimeStamp) {
                            return Utility::apiError('201', 'urgent_care_time_expired');
                        } else {
                            return true;
                        }
                    } else {
                        return Utility::apiError('201', 'invalid_params');
                    }
                } catch (\Exception $e) {
                    return $e->__toString();
                }
            } else {
                return Utility::apiError('201', 'invalid_params');
            }
        } else {
            return Utility::apiError('201', 'invalid_params');
        }
    }
}
