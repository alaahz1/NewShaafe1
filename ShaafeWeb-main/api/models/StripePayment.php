<?php

namespace api\models;

use Yii;
use yii\base\Model;
use api\components\Utility;
use common\models\User;
use Stripe\Stripe;  
use Stripe\Charge;
use Stripe\Balance;


/**
 * @author Sudhir Pandey <sudhirp@neuronsolutions.com>
 * @desc Stripe payment model 
 */
class StripePayment extends Model {
    
    function __construct() 
    {
        //\Stripe\Stripe::setApiKey('sk_test_vzAKYOiBwuyntmAJmA60NMbv');
    }

    
    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @param $data -> array of payment details ,$key -> array of keys
     * @return object/boolean
     * @desc function use to call stripe create payment 
     * @call Appointment/addAppointment, Appointment/addInstantAppointment , 
     */
    public function paynow($data,$key) {
        try {
                if(isset($data['token']) && $data['token']!=''){
                    \Stripe\Stripe::setApiKey($key['stripe_private_key']);
                    $token=$data['token'];
                    try {                
                        $charge = \Stripe\Charge::create(array(
                          "amount" => ($data['amount']*100),      
                          "currency" => "usd",
                          "source" => $token,
                          "description" => "Example charge"
                          ));
                       return $charge;
                      } catch(\Stripe\Error\Card $e) {

                        return false;// The card has been declined
                      }
                }else{
                    return false;
                }
        
         } catch (Exception $e) {
            return false;
        }
        
    }
    
    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @param $key -> array of keys
     * @return object/boolean
     * @desc function use to ....  
     */
    public function checkBalance($key) {
        try {
               \Stripe\Stripe::setApiKey($key['stripe_private_key']);
                    
                try {                
                    $balance =  \Stripe\Balance::retrieve();
                    return $balance;
                  } catch(\Stripe\Error\Card $e) {
                    return false;// The card has been declined
                  }                
        
         } catch (Exception $e) {
            return false;
        }
        
    }
}
