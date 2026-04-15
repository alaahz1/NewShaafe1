<?php
namespace api\components;
require_once __DIR__ .'/../../api/SingularApi-php/autoload.php';
use SingularApi;
/**
* 
*/
class SingularPayments 
{


    public static function autherize($data,$key){
        try{
             // initialize the API client with default base URL: https://api.singularbillpay.com
            $api_client = new SingularApi\ApiClient();

            // create SbpRequest object
            $sbpRequest = new SingularApi\Model\SbpRequest();

            $sbpRequest->setPartnerid($key['singular_partner_id']);
            $sbpRequest->setPartnerkey($key['singular_partner_key']);
            $sbpRequest->setTransactiontype("auth");
            $sbpRequest->setPaymentmode("card");
            $sbpRequest->setTokenizedaccountnumber($data["card"]['card_number']);
            $sbpRequest->setExpirymmyy($data["card"]['card_month'].$data["card"]['card_year']);
            $sbpRequest->setCvv($data["card"]['card_cvv_number']);
            $sbpRequest->setPayeefirstname($data["card"]['card_first_name']);
            $sbpRequest->setPayeelastname($data["card"]['card_last_name']);
            $sbpRequest->setTransactionamount($data['amount']);

            try{
                $v1_api = new SingularApi\Api\VApi($api_client);
                $response = $v1_api->postTransaction($sbpRequest);
                return $response;
            }catch (SingularApi\ApiException $e){
                return $e ;
            }
        }catch(Exception $e){
            return $e;
        }
 
    }

    public static function getErrorMessage($message){
        try{
              $error_msg = explode(':', $message);
              return $error_msg[1];
          }catch(Exception $e){
            return  "invalid params";
        }
    }

}