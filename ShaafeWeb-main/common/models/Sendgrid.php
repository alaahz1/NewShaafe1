<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;

class Sendgrid {

    private $url;
    private $user;
    private $pass;

    public function __construct($url = 'https://api.sendgrid.com/', $user = 'alshafegh@gmail.com', $pass = 'Codiant1234') {
        $this->url = $url;
        $this->user = $user;
        $this->pass = $pass;
    }

    public function sendgridMailText($to, $from, $cc, $subject, $emailContent, $fromname) {
        /* $json_string = array(

          'to' => array(
          $to
          ),
          'category' => 'careclix'
          ); */


        $params = array(
            'api_user' => $this->user,
            'api_key' => $this->pass,
            // 'x-smtpapi' => json_encode($json_string),
            'to' => $to,
            'cc' => $cc,
            'subject' => $subject,
            'html' => $emailContent,
            // 'text'      => 'testing body',
            'from' => $from,
            'fromname' => $fromname,
        );


        $request = $this->url . 'api/mail.send.json';

        // Generate curl request
        $session = curl_init($request);
        // Tell curl to use HTTP POST
        curl_setopt($session, CURLOPT_POST, true);
        // Tell curl that this is the body of the POST
        curl_setopt($session, CURLOPT_POSTFIELDS, $params);
        // Tell curl not to return headers, but do return the response
        curl_setopt($session, CURLOPT_HEADER, false);
        // Tell PHP not to use SSLv3 (instead opting for TLS)
//		curl_setopt($session, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);
        $headers = array(
            'Authorization: Bearer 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',
        );
        curl_setopt($session, CURLOPT_HTTPHEADER, $headers);

        // obtain response
        $response = curl_exec($session);
        curl_close($session);

        $responseObj = json_decode($response, true);
//                print_r($responseObj); die;
        if (!empty($responseObj)) {
            if (isset($responseObj['message']) && $responseObj['message'] == 'success') {
                return true;
            }
        }
        return false;
    }

    public function sendgridMailFile($to, $from, $cc, $subject, $emailContent, $csvFileName, $csvFilePath) {

        $fileName = $csvFileName;
        // $filePath = dirname(__FILE__);

        $params = array(
            'api_user' => $this->user,
            'api_key' => $this->pass,
            'to' => $to,
            'cc' => $cc,
            'subject' => $subject,
            'html' => $emailContent,
            // 'text'      => 'the plain text',
            'from' => $from,
            'files[' . $fileName . ']' => file_get_contents($csvFilePath)
        );

        // print_r($params);

        $request = $this->url . 'api/mail.send.json';

        // Generate curl request
        $session = curl_init($request);

        // Tell curl to use HTTP POST
        curl_setopt($session, CURLOPT_POST, true);

        // Tell curl that this is the body of the POST
        curl_setopt($session, CURLOPT_POSTFIELDS, $params);

        // Tell curl not to return headers, but do return the response
        curl_setopt($session, CURLOPT_HEADER, false);
        // Tell PHP not to use SSLv3 (instead opting for TLS)
        // curl_setopt($session, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);

        // obtain response
        $response = curl_exec($session);
        curl_close($session);

        $responseObj = json_decode($response, true);
        if (!empty($responseObj)) {
            if (isset($responseObj['message']) && $responseObj['message'] == 'success') {
                return true;
            }
        }
        return false;
    }

}
