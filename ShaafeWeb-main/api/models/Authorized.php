<?php

namespace api\models;

use Yii;
use yii\base\Model;


use AuthorizeNetAIM;
use AuthorizeNetARB;
use AuthorizeNetCIM;
use AuthorizeNetCP;
use AuthorizeNetDPM;
use AuthorizeNetSIM;
use AuthorizeNetSOAP;
use AuthorizeNetTD;

/**
 * @author Sudhir Pandey <sudhirp@neuronsolutions.com>
 * @desc this class is used for authorized payment 
 */
class Authorized extends Model {
    
    
    public function __construct($api_login_id,$transaction_key) {
        define("AUTHORIZENET_API_LOGIN_ID", $api_login_id); #"84B2scRYxh"
        define("AUTHORIZENET_TRANSACTION_KEY",$transaction_key ); #"72Dp8fF3FU9kng87"
        define("AUTHORIZENET_SANDBOX", FALSE);
    }
    

    public function rules() {
        return [
            
        ];
    }

    /**
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @param $amt, $card, $exp_date
     * @return Object
     * @desc function use to make payment  
     * @call Appointment/doAuthorizedPayment , 
     */
    public static function makePayment($amt=false,$card=false,$exp_date=false){

        $sale = new AuthorizeNetAIM;
        $sale->amount = $amt;
        $sale->card_num = $card;
        $sale->exp_date = $exp_date;
        $response = $sale->authorizeAndCapture();
        // if ($response->approved) {
        //     return "Success! Transaction ID:" . $response->transaction_id;
        // } else {
        //     return "ERROR:" . $response->error_message;
        // }
        return $response;
    }

}
