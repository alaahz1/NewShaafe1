<?php

namespace common\models;

use Yii;
use common\models\flutterwave\FlutterWave;
use common\models\PatientAppointment;
use common\models\FlutterwaveDetail;

/**
 * - Payment gateway - flutterwave
 * - this class can not be inherited 
 */
final class PaymentFlutterWave
{
    /**
     * @var 
     */
    protected $flutterwave;



    /**
     * -it will recieve c2mdEmr type object (required)
     * @param (object) \common\models\flutterwave\FlutterWave
     */
    public function __construct(FlutterWave $flutterwave)
    {
        $this->flutterwave = $flutterwave;
    }

    /**
     * -create payment on flutterwave 
     * @param (object) \common\models\Patient
     */
    public function createPayment(PatientAppointment $patientAppointment,  $post)
    {
        try {
            $amount = $post['payment']['amount'];
            $email = $post['payment']['card']['email'];
            $phoneNumber = $post['payment']['card']['phon_number'];

            $postData = [
                'amount' => $amount,
                'customer_email' => $email,
                'customer_phone' => $phoneNumber,
                'currency' => 'USD',
                'txref' => $patientAppointment->app_booking_id,
                'redirect_url' => Yii::getAlias('@base_url') . '/flutterwave/ok_page',
            ];

            $response = $this->flutterwave->createPayment($postData);
            if ($response->getCode() == 200) {
                $FWDetails = new FlutterwaveDetail();
                $FWDetails->app_booking_id = $patientAppointment->app_booking_id;
                $FWDetails->txref = $patientAppointment->app_booking_id;
                $FWDetails->request_param = json_encode($post);
                $FWDetails->booking = 0;
                $FWDetails->payment = 0;
                $FWDetails->save(false);

                return $response->getBody()->data->link;
            } else {
                return false;
            }
        } catch (\Exception $e) {
            throw new \Exception("Error in flutterwave create payment", 1, $e);
        }
    }


    /**
     *  verify payment on flutterwave
     */
    public function verifyPayment($txref, $amount, $currency = "USD")
    {
        try {
            $postData = [
                'txref' => $txref,
            ];

            $response = $this->flutterwave->verifyPayment($postData);
            if ($response->getCode() == 200) {
                $data = $response->getBody()->data;

                if (
                    ($data->chargecode == "00" || $data->chargecode == "0") &&
                    $data->amount == $amount &&
                    $data->currency == $currency
                ) {
                    return $data;
                } else {
                    return false;
                }

            } else {
                return false;
            }
        } catch (\Exception $e) {
            throw new \Exception("Error in flutterwave payment verification", 1, $e);
        }
    }
}
