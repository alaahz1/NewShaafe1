<?php

namespace api\components;

use yii;
use api\models\Notification;
use api\models\UserNotification;
use \Exception;
use common\models\Sendgrid;
use common\models\Bucket;
use common\models\Languages;
use common\models\Clinic;

final class Utility
{

    public static function sendEmail($to, $from, $cc, $subject, $emailContent, $fromname = '')
    {
        
        if ($subject == 'registration') {
            $subject = self::getMsgParam('registration_email_subject');
        }
        if ($subject == 'forgot') {
            $subject = self::getMsgParam('Reset Password');
        }
         $from = 'donotreply@shaafe.com';
//        $sendMail = \Yii::$app->mailer->compose();
//          $sendMail->setFrom($from);
//          $sendMail->setTo($to);
//          $sendMail->setSubject($subject);
//          $sendMail->setHtmlBody($emailContent);
//          if (is_array($cc) && count($cc) > 0) {
//          $sendMail->setCc($cc);
//          } else if ($cc !== '') {
//          $sendMail->setCc($cc);
//          }
//          return $sendMail->send(); 

        // Sending mail via sendgrid
        
        
         return (new Sendgrid())->sendgridMailText($to, $from, $cc, $subject, $emailContent, $fromname);




        //        return \Yii::$app->mailer->compose()
        //                        ->setFrom($from)
        //                        ->setTo($to)
        //                         ->setCc(@$cc)
        //                        ->setSubject($subject)
        //                        ->setHtmlBody($emailContent)
        //                        ->send();
    }

    public static function sendCsvEmail($to, $from, $cc, $subject, $emailContent, $csvErrorFileName)
    {
        $csvFilePath = self::csvErrorFileExist($csvErrorFileName);
        if ($csvFilePath != false) {
            /* $sendMail = \Yii::$app->mailer->compose();
              $sendMail->setFrom($from);
              $sendMail->setTo($to);
              $sendMail->setSubject($subject);
              $sendMail->setHtmlBody($emailContent);
              if ($cc !== '') {
              $sendMail->setCc($cc);
              }
              // attach file from local file system
              //$message->attach('/path/to/source/file.pdf');
              $sendMail->attach($csvFile);
              // create attachment on-the-fly
              //$sendMail->attachContent('Attachment content', ['fileName' => 'attach.txt', 'contentType' => 'text/csv']);

              return $sendMail->send(); */


            // sending mail with attached file via sendgrid
            return (new Sendgrid())->sendgridMailFile($to, $from, $cc, $subject, $emailContent, $csvErrorFileName, $csvFilePath);
        }
    }

    public static function getMsgParam($key)
    {
        return \yii::$app->params['Message'][$key];
    }

    public static function getParam($key)
    {
        return Yii::$app->params[$key];
    }

    public static function getUserId()
    {
        return Yii::$app->user->id;
    }

    public static function getUserName()
    {
        return Yii::$app->user->username;
    }

    public static function apiError($errorCode, $message)
    {
        Yii::$app->response->statusCode = $errorCode;
        return ['message' => \Yii::t('api/error', \yii::$app->params['Message']['error'][trim($message)])];
    }

    public static function apiSuccessResponse($errorCode, $message)
    {

        Yii::$app->response->statusCode = $errorCode;
        return ['message' => \Yii::t('api/success', \yii::$app->params['Message']['success'][$message])];
    }

    public static function apiSuccess($message)
    {
        Yii::$app->response->statusCode = 200;
        return [['message' => \Yii::t('api/success', \yii::$app->params['Message']['success'][$message])]];
    }

    public static function apiResponseError($message)
    {
        Yii::$app->response->statusCode = 402;
        return [['message' => \Yii::t('api/error', \yii::$app->params['Message']['error'][$message])]];
    }

    public static function getNotification($key)
    {
        return Notification::getMessage($key);
    }

    public static function setLocalTimeZone($timeZone, $dateTime)
    {
        if (!empty($timeZone) && !empty($dateTime)) {
            $serverTimezone = date_default_timezone_get();
            $date = new \DateTime($dateTime, new \DateTimeZone($serverTimezone)); //time zone & date from ios / android
            $date->setTimezone(new \DateTimeZone($timeZone));
            return $date->format(Yii::$app->params['dateFormatToShow']);
        } else
            return false;
    }

    public static function setServerTimeZone($timeZone, $dateTime)
    {
        if (!empty($timeZone) && !empty($dateTime)) {
            $serverTimezone = date_default_timezone_get();
            $date = new \DateTime($dateTime, new \DateTimeZone($timeZone)); //time zone & date from ios / android
            $date->setTimezone(new \DateTimeZone($serverTimezone));
            return $date->format('Y-m-d H:i:s');
        } else
            return false;
    }

    public static function checkProfileImageExist($profilePic, $user_id = '')
    {
        $src = yii::getAlias('@user_default_image');
        $access_token = '';
        if ($user_id == '') {
            $access_token = Yii::$app->request->headers->get('access-token');
        } else {
            $userDevice = \common\models\UserDevices::find()->where(['user_id' => $user_id])->orderBy('id DESC')->one();
            if (!empty($userDevice)) {
                $access_token = $userDevice->access_token;
            }
        }
        return Yii::$app->urlManager->createAbsoluteUrl([yii::getAlias('@api_bucket_image') . '/account/get-bucket-image', 'folder' => 'profile_picture', 'image' => $profilePic, 'src' => $src, 'thumb' => 'yes', 'access_token' => $access_token]);

//        $src = yii::getAlias('@user_default_image');
//        if (!empty($profilePic) && file_exists('./uploads/profile_picture/thumb/thumb-' . $profilePic)) {
//            $src = yii::getAlias('@profile_picture') . '/thumb/thumb-' . $profilePic;
//        }
//
//        return $src;
    }

    public static function checkSummeryExist($file)
    {
        // $src = '';
        // //return Bucket::checkImageExist($file, 'summary', $src, 'no');
         return Yii::$app->urlManager->createAbsoluteUrl([yii::getAlias('@api_bucket_image') . '/account/get-bucket-image', 'folder' => 'summary', 'image' => $file, 'src' => '', 'thumb' => 'no', 'access_token' => Yii::$app->request->headers->get('access-token')]);
//        $src = '';
//        if(!empty($file) && file_exists('./uploads/summary/' . $file)){
//            $src = yii::getAlias('@summary_file_path') . '/' . $file;
//        }
//        return $src;
    }

    public static function checkPortalExist($file)
    {
        $src = '';
        //return Bucket::checkImageExist($file, 'patient-portal', $src, 'no');
        return Yii::$app->urlManager->createAbsoluteUrl([yii::getAlias('@api_bucket_image') . '/account/get-bucket-image', 'folder' => 'patient-portal', 'image' => $file, 'src' => '', 'thumb' => 'no', 'access_token' => Yii::$app->request->headers->get('access-token')]);
    }

//    public static function checkWaitingFileExist($file)
//    {
//        
////                  return Yii::$app->urlManager->createAbsoluteUrl([yii::getAlias('@api_bucket_image').'/account/get-bucket-image', 'folder' => 'doctor/waiting_files', 'image' => $file, 'src' => '','thumb' => 'no','access_token'=> Yii::$app->request->headers->get('access-token')]);
//        $src = '';
//        if (!empty($file) && file_exists('./uploads/doctor/waiting_files/' . $file)) {
//            $src = yii::getAlias('@waiting_file_path') . '/' . $file;
//        }
//        return $src;
//    }

    public static function checkClinicWaitingFileExist($file)
    {
        $src = '';
        if (!empty($file) && file_exists('./uploads/clinic/waiting_files/' . $file)) {
            $src = yii::getAlias('@clinic_waiting_file_path') . '/' . $file;
        }
        return $src;
    }

    /*
     * To check thumb image of uploaded video
     */

//    public static function checkWaitingFileThumbExist($file)
//    {
//        // //        $thumb = pathinfo($file, PATHINFO_FILENAME);
//        // //        $thumbFile = $thumb . '.jpg';
////                 return $src = 'https://s3.amazonaws.com/'.yii::getAlias('@aws_bucket_name').'/uploads/doctor/video_thumb/'.$thumbFile;
//
//        // $thumb = pathinfo($file, PATHINFO_FILENAME);
//        // $thumbFile = $thumb . '.jpg';
//        // $src = yii::getAlias('@waiting_file_default_path');
//        // if (!empty($file) && file_exists('./uploads/doctor/video_thumb/' . $thumbFile)) {
//        //     $src = yii::getAlias('@waiting_file_thumb_path') . '/' . $thumbFile;
//        // }
//        // return $src;
//
//        $thumb = pathinfo($file, PATHINFO_FILENAME);
//        $thumbFile = $thumb.'.jpg'; 
//        $src = yii::getAlias('@waiting_file_default_path');
//        if (!empty($file) && file_exists('./uploads/doctor/video_thumb/' . $thumbFile)) {
//            $src = yii::getAlias('@waiting_file_thumb_path') . '/' . $thumbFile;
//        }
//        return $src;
//
//    }
    
    public static function checkWaitingFileExist($file) {
        $src = '';
        if (!empty($file) && file_exists('./uploads/doctor/waiting_files/' . $file)) {
            $src = yii::getAlias('@waiting_file_path') . '/' . $file;
        }
        return $src;
    }
    /*
     * To check thumb image of uploaded video
     */
    public static function checkWaitingFileThumbExist($file) {
        $thumb = pathinfo($file, PATHINFO_FILENAME);
        $thumbFile = $thumb.'.jpg'; 
        $src = yii::getAlias('@waiting_file_default_path');
        if (!empty($file) && file_exists('./uploads/doctor/video_thumb/' . $thumbFile)) {
            $src = yii::getAlias('@waiting_file_thumb_path') . '/' . $thumbFile;
        }
        return $src;
    }

    public static function checkClinicWaitingFileThumbExist($file)
    {
        //        $thumb = pathinfo($file, PATHINFO_FILENAME);
        //        $thumbFile = $thumb . '.jpg';
        //        return $src = 'https://s3.amazonaws.com/'.yii::getAlias('@aws_bucket_name').'/uploads/doctor/video_thumb/'.$thumbFile;

        $thumb = pathinfo($file, PATHINFO_FILENAME);
        $thumbFile = $thumb . '.jpg';
        $src = yii::getAlias('@waiting_file_default_path');
        if (!empty($file) && file_exists('./uploads/clinic/video_thumb/' . $thumbFile)) {
            $src = yii::getAlias('@clinic_waiting_file_thumb_path') . '/' . $thumbFile;
        }
        return $src;
    }

    public static function checkPatientFileExist($file)
    {
        // $src = '';
        // //return Bucket::checkImageExist($file, 'patient_files', $src, 'no');
        // return Yii::$app->urlManager->createAbsoluteUrl([yii::getAlias('@api_bucket_image') . '/account/get-bucket-image', 'folder' => 'patient_files', 'image' => $file, 'src' => '', 'thumb' => 'no', 'access_token' => Yii::$app->request->headers->get('access-token')]);
        return Yii::$app->urlManager->createAbsoluteUrl([yii::getAlias('@api_bucket_image') . '/account/get-bucket-image', 'folder' => 'patient_files', 'image' => $file, 'src' => '', 'thumb' => 'no', 'access_token' => Yii::$app->request->headers->get('access-token')]);
//        $src = '';
//        if (!empty($file) && file_exists('./uploads/patient_files/' . $file)) {
//            $src = yii::getAlias('@patient_uploaded_file_path') . '/' . $file;
//        }
//        return $src;
    }

    public static function checkProfileThumbImageExist($profilePic)
    {
        $src = yii::getAlias('@user_default_image');
        //return Bucket::checkImageExist($profilePic, 'profile_picture', $src, 'yes');
        return Yii::$app->urlManager->createAbsoluteUrl([yii::getAlias('@api_bucket_image') . '/account/get-bucket-image', 'folder' => 'profile_picture', 'image' => $profilePic, 'src' => $src, 'thumb' => 'yes', 'access_token' => Yii::$app->request->headers->get('access-token')]);

//        $src = yii::getAlias('@user_default_image');
//        if (!empty($profilePic) && file_exists('./uploads/profile_picture/' . $profilePic)) {
//            $src = yii::getAlias('@profile_picture') . '/thumb/' . $profilePic;
//        }
//        return $src;
    }

    public static function checkThumbImageExist($pic, $folder)
    {
        $src = yii::getAlias('@user_default_image');
        //return Bucket::checkImageExist($pic, $folder, $src, 'yes');
        return Yii::$app->urlManager->createAbsoluteUrl([yii::getAlias('@api_bucket_image') . '/account/get-bucket-image', 'folder' => $folder, 'image' => $pic, 'src' => $src, 'thumb' => 'yes', 'access_token' => Yii::$app->request->headers->get('access-token')]);

//        $src = '';
//        if (!empty($pic) && file_exists('./uploads/' . $folder . '/' . $pic)) {
//            $src = yii::getAlias('@api_image_upload') . '/' . $folder . '/thumb/' . $pic;
//        }
//        return $src;
    }

    public static function checkImageExist($pic, $folder)
    {
        $src = '';
        //return Bucket::checkImageExist($pic, $folder, $src, 'no');
        return Yii::$app->urlManager->createAbsoluteUrl([yii::getAlias('@api_bucket_image') . '/account/get-bucket-image', 'folder' => $folder, 'image' => $pic, 'src' => $src, 'thumb' => 'no', 'access_token' => Yii::$app->request->headers->get('access-token')]);

//        $src = '';
//        if (!empty($pic) && file_exists('./uploads/' . $folder . '/' . $pic)) {
//            $src = yii::getAlias('@api_image_upload') . '/' . $folder . '/' . $pic;
//        }
//        return $src;
    }

    public static function checkLogoImageExist($pic, $user_id = '')
    {
        $src = yii::getAlias('@clinic_default_logo');
        $access_token = '';
        if ($user_id == '') {
            $access_token = Yii::$app->request->headers->get('access-token');
        } else {
            $userDevice = \common\models\UserDevices::find()->where(['user_id' => $user_id])->orderBy('id DESC')->one();
            if (!empty($userDevice)) {
                $access_token = $userDevice->access_token;
            }
        }
        return Yii::$app->urlManager->createAbsoluteUrl([yii::getAlias('@api_bucket_image') . '/account/get-bucket-image', 'folder' => 'logo', 'image' => $pic, 'src' => $src, 'thumb' => 'yes', 'access_token' => $access_token]);
    }


    public static function thumbnailCreate($param = array())
    {
        $source = './uploads/' . $param['folder'] . '/';
        $destination = './uploads/' . $param['folder'] . '/thumb/';
        $image = $param['image'];
        $thumbWidth = 250;
        $thumbHeight = 250;
        self::createThumb($source, $destination, $image, $thumbWidth, $thumbHeight);
    }

    public static function createThumb($source, $destination, $img, $thumbWidth, $thumbHeight)
    {
        $imgData = getImageSize($source . $img);

        $sType = $imgData['mime'];
        $sWidth = $imgData[0];
        $sHeight = $imgData[1];
        switch ($sType) {
            case 'image/gif':
                $simg = imagecreatefromgif($source . $img);
                break;

            case 'image/jpg':
            case 'image/jpeg':
                $simg = imagecreatefromjpeg($source . $img);

                break;
            case 'image/png':
                $simg = imagecreatefrompng($source . $img);
                break;
        }


        $dimg = imagecreatetruecolor($thumbWidth, $thumbHeight);
        //$dest="upload/dest/man3.jpg";
        imagecopyresampled($dimg, $simg, 0, 0, 0, 0, $thumbWidth, $thumbHeight, $sWidth, $sHeight);


        switch ($sType) {
            case 'image/gif':
                imagegif($dimg, $destination . $img);
                break;

            case 'image/jpg':
            case 'image/jpeg':
                imagejpeg($dimg, $destination . $img);

                break;
            case 'image/png':
                imagepng($dimg, $destination . $img);
                break;
        }

        imagedestroy($dimg);
        imagedestroy($simg);
    }

    public static function saveBase64Image($pic, $thumbPath, $imagePath)
    {
        $thumbWidth = 150;
        $thumbHeight = 150;
        $data = $pic;
        $data = substr($data, 1 + strrpos($data, ','));

        $randomString = substr(str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 5);
        $imageName = $randomString . time();
        $imageName = $imageName . '.jpg';
        $file = $imagePath . $imageName;
        //$thumbImagePath = '../../api/web/uploads/profile_picture/'. $imageName;
        if (!is_dir($thumbPath)) {
            mkdir($thumbPath, 0777, TRUE);
        }
        if (!is_dir($imagePath)) {
            mkdir($imagePath, 0777, TRUE);
        }
        // write the decoded file
        $save = file_put_contents($file, base64_decode($data));
        if ($save) {
            // @Utility::createThumb($imagePath, $thumbPath, $imageName, $thumbWidth, $thumbHeight);
            //@Utility::createThumb('./' . $path, './' . $path . '/thumb', $filename, 150, 150);
            return $imageName;
        } else {
            return false;
        }
    }

    public static function changeImageName($fileName)
    {
        $ext = pathinfo($fileName, PATHINFO_EXTENSION);
        $uniqueName = uniqid() . "-" . time();
        $newName = str_replace($fileName, $uniqueName, $fileName) . "." . $ext;
        return $newName;
    }

    public static function sendToAndroidUsers($androidUsers, $message, $responseData)
    {



        $gcm = Yii::$app->gcm;
        if (!is_array($androidUsers)) {
            $result = $gcm->send(
                $androidUsers,
                strip_tags($message),
                $responseData,
                [
                    'timeToLive' => 3
                ]
            );
        } else {

            $result = $gcm->sendMulti(
                $androidUsers,
                strip_tags($message),
                $responseData,
                [
                    'timeToLive' => 3
                ]
            );
        }
    }

    public static function sendToMulti($androidUsers, $iosDevelopment, $iosProduction, $message, $responseData)
    {
        if (!empty($androidUsers)) {
            Utility::sendToAndroidUsers($androidUsers, $message, $responseData);
        }
        if (!empty($iosDevelopment)) {
            Utility::sendToIosDevelopment($iosDevelopment, $message, $responseData);
        }
        if (!empty($iosProduction)) {
            Utility::sendToIosProduction($iosProduction, $message, $responseData);
        }
    }

    public static function getAddressByLatlang($lat, $lang)
    {
        $geolocation = floatval($lat) . ',' . floatval($lang);
        $request = 'http://maps.googleapis.com/maps/api/geocode/json?latlng=' . $geolocation . '&sensor=false';
        $file_contents = file_get_contents($request);
        $json_decode = json_decode($file_contents);

        if (!empty($json_decode->results[0]->formatted_address)) {
            return $json_decode->results[0]->formatted_address;
        } else {
            return false;
        }
    }

    public static function sendPushNotification($id, $message, $responseData, $badge = 0)
    {
        error_reporting(0);
        try {
            $userDevice = \common\models\UserDevices::find()->where(['user_id' => $id])->orderBy('id DESC')->one();
            //         print_r($userDevice);
            if (!empty($userDevice)) {
                $deviceId = $userDevice->device_id;
                //            $deviceId='APA91bGLXzKbWRaUZf0bLdea3R0I2yZEv8IMIqdvC-Ld27GMuJlGvoVt29zMolOmYVSedAf1U4WbCeBdcBmLCD03J1fRg1F9qsx3cKno5EcVaXFHi0laIP4';


                if (!empty($deviceId)) {
                    if ($userDevice->device_type == 'android') {
                        // $gcm = Yii::$app->gcm;
                        // $res = $gcm->send(
                        //     $deviceId,
                        //     $message,
                        //     $responseData,
                        //     [
                        //         'timeToLive' => 3
                        //     ]
                        // );
                        self::FcmPushNotification($deviceId, $message, $responseData);
                    }
                    // if ($userDevice->device_type == 'ios') {
                    //     if ($userDevice->certification_type == 'development') {
                    //         \Yii::$app->apns->environment = \bryglen\apnsgcm\Apns::ENVIRONMENT_SANDBOX;
                            
                    //         \Yii::$app->apns->pemFile = yii::getAlias('@pem_path') . '/' . 'dev.pem';
                    //     } else {
                    //         \Yii::$app->apns->environment = \bryglen\apnsgcm\Apns::ENVIRONMENT_PRODUCTION;
                    //         // \Yii::$app->apns->pemFile = yii::getAlias('@pem_path') . '/' . 'ccdist.pem';
                    //         \Yii::$app->apns->pemFile = yii::getAlias('@pem_path') . '/' . 'dist_new.pem';
                    //     }

                    //     $apns = \Yii::$app->apns;
                    //     $apns->send(
                    //         $deviceId,
                    //         $message,
                    //         $responseData,
                    //         [
                    //             'sound' => 'default',
                    //             'badge' => $badge
                    //         ]
                    //     );
                    // }
                    if ($userDevice->device_type == 'ios') {                        

                        self::sendPushNotificationViaP8(
                            $deviceId, $message, $responseData, $userDevice->certification_type, $userDevice->access_token
                    );
                    }
              
                }
            }
        } catch (Exception $e) { }
    }

    public static function sendPushNotificationToMulti($ids, $message, $responseData)
    {
        $userDevices = \common\models\UserDevices::getUserDevicesByIds($ids);
        $iosCustomerSandBox = [];
        $iosCustomerLive = [];
        $iosCustomer = [];
        $androidCustomer = [];
        $androidMover = [];
        if (!empty($userDevices)) {
            foreach ($userDevices as $userDevice) {
                if ($userDevice['device_type'] == 'android') {
                    if ($userDevice['role_type'] == 'mover') {
                        $androidMover[] = $userDevice['device_id'];
                    } else {
                        $androidCustomer[] = $userDevice['device_id'];
                    }
                } else {
                    if ($userDevice['certification_type'] == 'PROD' || $userDevice['certification_type'] == 'production' || $userDevice['certification_type'] == 'live') {
                        $iosCustomerLive[] = $userDevice['device_id'];
                    } else {
                        $iosCustomerSandBox[] = $userDevice['device_id'];
                    }
                }
            }
            if (!empty($androidMover)) {
                Yii::$app->gcm->apiKey = Yii::$app->params['moverNotificationKey'];
                $gcm = Yii::$app->gcm;
                $resp = $gcm->sendMulti(
                    $androidMover,
                    strip_tags($message),
                    $responseData
                );
                $gcm->resetGcmClient();
            }
            if (!empty($androidCustomer)) {
                Yii::$app->gcm->apiKey = Yii::$app->params['customerNotificationKey'];
                $gcm = Yii::$app->gcm;
                //                \yii\helpers\VarDumper::dump($androidCustomer);die;
                $resp = $gcm->sendMulti(
                    $androidCustomer,
                    strip_tags($message),
                    $responseData
                );
                $gcm->resetGcmClient();
            }
            if (!empty($iosCustomerLive)) {
                \Yii::$app->apns->environment = \bryglen\apnsgcm\Apns::ENVIRONMENT_PRODUCTION;
                \Yii::$app->apns->pemFile = yii::getAlias('@pem_path') . '/' . 'Teleportuj_live.pem';
                $apns = \Yii::$app->apns;
                $apns->sendMulti(
                    $iosCustomerLive,
                    strip_tags($message),
                    $responseData,
                    [
                        'sound' => 'default',
                        'badge' => 1
                    ]
                );
            }
            if (!empty($iosCustomerSandBox)) {
                \Yii::$app->apns->environment = \bryglen\apnsgcm\Apns::ENVIRONMENT_SANDBOX;
                \Yii::$app->apns->pemFile = yii::getAlias('@pem_path') . '/' . 'Teleportuj_sandbox.pem';
                $apns = \Yii::$app->apns;
                $apns->sendMulti(
                    $iosCustomerSandBox,
                    strip_tags($message),
                    $responseData,
                    [
                        'sound' => 'default',
                        'badge' => 1
                    ]
                );
            }
        }
        return true;
    }

    public static function getDistanceInMeters($param)
    {
        $userLatitude = $param['latFrom'];
        $userLongitude = $param['langFrom'];
        $itemLatitude = $param['latTo'];
        $itemLongitude = $param['langTo'];
        $earthRadius = 6371000;
        $sql = " SELECT (
                    (
                        6373 *
                        acos(
                            cos( radians( '{$userLatitude}' ) ) *
                            cos( radians($itemLatitude ) ) *
                            cos(
                                radians( $itemLongitude ) - radians( '{$userLongitude}' )		
                            ) +
                            sin(radians('{$userLatitude}' ) ) *		
                            sin(radians( $itemLatitude) )
                        )
                        )
                    )  as distance";
        $miles = \yii::$app->db->createCommand($sql)->queryScalar();
        return $miles * 1609.344;
    }

    public static function getGeoDistance($lat1, $lon1, $lat2, $lon2, $unit)
    {
        $theta = $lon1 - $lon2;
        $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        $dist = acos($dist);
        $dist = rad2deg($dist);
        $miles = $dist * 60 * 1.1515;
        $unit = strtoupper($unit);
        if ($unit == "K") {
            return ($miles * 1.609344);
        } else if ($unit == "N") {
            return ($miles * 0.8684);
        } else {
            return $miles;
        }
    }

    public static function getLatLangByAddress($address)
    {
        $latlangString = '';
        try {
            $Address = urlencode($address);
            $request_url = "http://maps.googleapis.com/maps/api/geocode/xml?address=" . $Address . "&sensor=true";
            $xml = simplexml_load_file($request_url) or die("url not loading");
            $status = $xml->status;
            if ($status == "OK") {
                $Lat = $xml->result->geometry->location->lat;
                $Lon = $xml->result->geometry->location->lng;
                $latlangString = "$Lat,$Lon";
                return $latlangString;
            } else {
                return $latlangString;
            }
        } catch (Exception $ex) {
            return $latlangString;
        }
    }

    public static function getConfig($key)
    {
        $sql = "Select value from setting where name='{$key}'";
        $value = \yii::$app->db->createCommand($sql)->queryScalar();
        if (!empty($value))
            return $value;
        else
            return null;
    }

    public static function changeValues($data, $content)
    {
        //        $logo = Yii::getAlias('@api_image') . '/email-template-logo.png';
        if (isset(yii::$app->language) && !empty(yii::$app->language)) {
            $language = self::getLanguage(yii::$app->language);
            if (!empty($language)) { }
        }
        foreach ($data as $key => $value)
            $content = str_replace($key, $value, $content);
        //        $content = str_replace('{%logo%}', $logo, $content);
        return $content;
    }

    public static function checkTemplateLogoExist($pic, $folder)
    {
        $src = Yii::getAlias('@clinic_default_email_logo');
        //return Bucket::checkImageExist($pic, $folder, $src, 'yes');
        return Yii::$app->urlManager->createAbsoluteUrl([yii::getAlias('@api_bucket_image') . '/account/get-bucket-image', 'folder' => $folder, 'image' => $pic, 'thumb' => 'yes', 'src' => $src, 'access_token' => Yii::$app->request->headers->get('access-token')]);

//        $src = Yii::getAlias('@clinic_default_email_logo');
//        if (!empty($pic) && file_exists('./uploads/' . $folder . '/thumb-' . $pic)) {
//            $src = yii::getAlias('@api_image_upload') . '/' . $folder . '/thumb-' . $pic;
//        }
//        return $src;
    }

    public static function changeTemplateContent($data, $image, $content)
    {
        if ($image) {
            $logo = Utility::checkTemplateLogoExist($image, 'logo/thumb');
        } else {
            $logo = Yii::getAlias('@api_image') . '/email-template-logo.png';
        }
        foreach ($data as $key => $value)
            $content = str_replace($key, $value, $content);
        $content = str_replace('{%logo%}', $logo, $content);
        return $content;
    }

    public static function sentTwilioMessage($data)
    {

        if (isset($data['country_code']) && $data['country_code'] != '') {
            if (substr($data['country_code'], 0, 1) != '+') {
                $country_code = "+" . $data['country_code'];
            } else {
                $country_code = $data['country_code'];
            }
        } else {
            $country_code = '+1';
        }

        try {
            $twillio = Yii::$app->twillio;
            $message = $twillio->getClient()->account->messages->sendMessage(
//                '+17032935362', // From a valid Twilio number  +12063954275
                '+12342354441', // From a valid Twilio number  +12063954275
                $country_code . $data['phone_number'], // Text this number
                $data['message']
            );
            return $message->sid;
        } catch (Exception $e) {
            return true;
        }
    }

    public static function converToTz($time = "", $toTz = '', $fromTz = '')
    {
        // timezone by php friendly values
        $date = new \DateTime($time, new \DateTimeZone($fromTz));
        $date->setTimezone(new \DateTimeZone($toTz));
        $time = $date->format('Y-m-d H:i:s');
        return $time;
    }

    /**
     * convert time zone to given format 
     */
    public static function converToTzFormat($format = 'Y-m-d', $time = "", $toTz = '', $fromTz = '')
    {
        // timezone by php friendly values
        $date = new \DateTime($time, new \DateTimeZone($fromTz));
        $date->setTimezone(new \DateTimeZone($toTz));
        $time = $date->format($format);
        return $time;
    }

    public static function checkClinicEmailLogoExist($pic, $user_id = '')
    {

        $src = yii::getAlias('@clinic_default_email_logo');
        $access_token = '';
        if ($user_id == '') {
            $access_token = Yii::$app->request->headers->get('access-token');
        } else {
            $userDevice = \common\models\UserDevices::find()->where(['user_id' => $user_id])->orderBy('id DESC')->one();
            if (!empty($userDevice)) {
                $access_token = $userDevice->access_token;
            }
        }
        return Yii::$app->urlManager->createAbsoluteUrl([yii::getAlias('@api_bucket_image') . '/account/get-bucket-image', 'folder' => 'logo', 'image' => $pic, 'src' => $src, 'thumb' => 'yes', 'access_token' => $access_token]);

        //        $src = yii::getAlias('@clinic_default_email_logo');
        //        //return Bucket::checkImageExist($pic, $folder, $src, 'yes');
        //        return Yii::$app->urlManager->createAbsoluteUrl([yii::getAlias('@api_bucket_image').'/account/get-bucket-image', 'folder' => $folder, 'image' => $pic, 'thumb' => 'yes', 'src' => $src,'access_token'=> Yii::$app->request->headers->get('access-token')]);
    }

    public static function clinicTemplateLogo()
    {
        return yii::getAlias('@clinic_default_email_logo');
    }

    public static function websiteLink()
    {
        return yii::getAlias('@base_url');
    }

    public static function csvErrorFilePath()
    {
        //return yii::getAlias('@csv_errors_file_path');
        $path = './uploads/patient/errors_files/';
        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }
        return Yii::getAlias('@webroot') . '/uploads/patient/errors_files';
    }

    public static function csvFileExist($csvErrorFileName)
    {
        //$src = yii::getAlias('@csv_errors_file_path');
        if (!empty($csvErrorFileName) && file_exists('./uploads/patient/errors_files/' . $csvErrorFileName)) {
            return $src = yii::getAlias('@csv_errors_file_path') . '/' . $csvErrorFileName;
        } else {
            return false;
        }
    }

    public static function csvErrorFileExist($csvErrorFileName)
    {
        //$src = yii::getAlias('@csv_errors_file_path');
        if (!empty($csvErrorFileName) && file_exists('./uploads/patient/errors_files/' . $csvErrorFileName)) {
            return Yii::getAlias('@webroot') . '/uploads/patient/errors_files/' . $csvErrorFileName;
        } else {
            return false;
        }
    }

    public static function startTime()
    {
        $str = '[{ 	"id": "00:00:00", 	"label": "12:00 AM" }, { 	"id": "00:15:00", 	"label": "12:15 AM" }, { 	"id": "00:30:00", 	"label": "12:30 AM" }, { 	"id": "00:45:00", 	"label": "12:45 AM" }, { 	"id": "01:00:00", 	"label": "01:00 AM" }, { 	"id": "01:15:00", 	"label": "01:15 AM" }, { 	"id": "01:30:00", 	"label": "01:30 AM" }, { 	"id": "01:45:00", 	"label": "01:45 AM" }, { 	"id": "02:00:00", 	"label": "02:00 AM" }, { 	"id": "02:15:00", 	"label": "02:15 AM" }, { 	"id": "02:30:00", 	"label": "02:30 AM" }, { 	"id": "02:45:00", 	"label": "02:45 AM" }, { 	"id": "03:00:00", 	"label": "03:00 AM" }, { 	"id": "03:15:00", 	"label": "03:15 AM" }, { 	"id": "03:30:00", 	"label": "03:30 AM" }, { 	"id": "03:45:00", 	"label": "03:45 AM" }, { 	"id": "04:00:00", 	"label": "04:00 AM" }, { 	"id": "04:15:00", 	"label": "04:15 AM" }, { 	"id": "04:30:00", 	"label": "04:30 AM" }, { 	"id": "04:45:00", 	"label": "04:45 AM" }, { 	"id": "05:00:00", 	"label": "05:00 AM" }, { 	"id": "05:15:00", 	"label": "05:15 AM" }, { 	"id": "05:30:00", 	"label": "05:30 AM" }, { 	"id": "05:45:00", 	"label": "05:45 AM" }, { 	"id": "06:00:00", 	"label": "06:00 AM" }, { 	"id": "06:15:00", 	"label": "06:15 AM" }, { 	"id": "06:30:00", 	"label": "06:30 AM" }, { 	"id": "06:45:00", 	"label": "06:45 AM" }, { 	"id": "07:00:00", 	"label": "07:00 AM" }, { 	"id": "07:15:00", 	"label": "07:15 AM" }, { 	"id": "07:30:00", 	"label": "07:30 AM" }, { 	"id": "07:45:00", 	"label": "07:45 AM" }, { 	"id": "08:00:00", 	"label": "08:00 AM" }, { 	"id": "08:15:00", 	"label": "08:15 AM" }, { 	"id": "08:30:00", 	"label": "08:30 AM" }, { 	"id": "08:45:00", 	"label": "08:45 AM" }, { 	"id": "09:00:00", 	"label": "09:00 AM" }, { 	"id": "09:15:00", 	"label": "09:15 AM" }, { 	"id": "09:30:00", 	"label": "09:30 AM" }, { 	"id": "09:45:00", 	"label": "09:45 AM" }, { 	"id": "10:00:00", 	"label": "10:00 AM" }, { 	"id": "10:15:00", 	"label": "10:15 AM" }, { 	"id": "10:30:00", 	"label": "10:30 AM" }, { 	"id": "10:45:00", 	"label": "10:45 AM" }, { 	"id": "11:00:00", 	"label": "11:00 AM" }, { 	"id": "11:15:00", 	"label": "11:15 AM" }, { 	"id": "11:30:00", 	"label": "11:30 AM" }, { 	"id": "11:45:00", 	"label": "11:45 AM" }, { 	"id": "12:00:00", 	"label": "12:00 PM" }, { 	"id": "12:15:00", 	"label": "12:15 PM" }, { 	"id": "12:30:00", 	"label": "12:30 PM" }, { 	"id": "12:45:00", 	"label": "12:45 PM" }, { 	"id": "13:00:00", 	"label": "01:00 PM" }, { 	"id": "13:15:00", 	"label": "01:15 PM" }, { 	"id": "13:30:00", 	"label": "01:30 PM" }, { 	"id": "13:45:00", 	"label": "01:45 PM" }, { 	"id": "14:00:00", 	"label": "02:00 PM" }, { 	"id": "14:15:00", 	"label": "02:15 PM" }, { 	"id": "14:30:00", 	"label": "02:30 PM" }, { 	"id": "14:45:00", 	"label": "02:45 PM" }, { 	"id": "15:00:00", 	"label": "03:00 PM" }, { 	"id": "15:15:00", 	"label": "03:15 PM" }, { 	"id": "15:30:00", 	"label": "03:30 PM" }, { 	"id": "15:45:00", 	"label": "03:45 PM" }, { 	"id": "16:00:00", 	"label": "04:00 PM" }, { 	"id": "16:15:00", 	"label": "04:15 PM" }, { 	"id": "16:30:00", 	"label": "04:30 PM" }, { 	"id": "16:45:00", 	"label": "04:45 PM" }, { 	"id": "17:00:00", 	"label": "05:00 PM" }, { 	"id": "17:15:00", 	"label": "05:15 PM" }, { 	"id": "17:30:00", 	"label": "05:30 PM" }, { 	"id": "17:45:00", 	"label": "05:45 PM" }, { 	"id": "18:00:00", 	"label": "06:00 PM" }, { 	"id": "18:15:00", 	"label": "06:15 PM" }, { 	"id": "18:30:00", 	"label": "06:30 PM" }, { 	"id": "18:45:00", 	"label": "06:45 PM" }, { 	"id": "19:00:00", 	"label": "07:00 PM" }, { 	"id": "19:15:00", 	"label": "07:15 PM" }, { 	"id": "19:30:00", 	"label": "07:30 PM" }, { 	"id": "19:45:00", 	"label": "07:45 PM" }, { 	"id": "20:00:00", 	"label": "08:00 PM" }, { 	"id": "20:15:00", 	"label": "08:15 PM" }, { 	"id": "20:30:00", 	"label": "08:30 PM" }, { 	"id": "20:45:00", 	"label": "08:45 PM" }, { 	"id": "21:00:00", 	"label": "09:00 PM" }, { 	"id": "21:15:00", 	"label": "09:15 PM" }, { 	"id": "21:30:00", 	"label": "09:30 PM" }, { 	"id": "21:45:00", 	"label": "09:45 PM" }, { 	"id": "22:00:00", 	"label": "10:00 PM" }, { 	"id": "22:15:00", 	"label": "10:15 PM" }, { 	"id": "22:30:00", 	"label": "10:30 PM" }, { 	"id": "22:45:00", 	"label": "10:45 PM" }, { 	"id": "23:00:00", 	"label": "11:00 PM" }, { 	"id": "23:15:00", 	"label": "11:15 PM" }, { 	"id": "23:30:00", 	"label": "11:30 PM" }, { 	"id": "23:45:00", 	"label": "11:45 PM" }]';
        $val = json_decode($str, TRUE);
        return $val;
    }

    public static function endtimeTime()
    {
        $str = '[{"id": "00:15:00", "label": "12:15 AM"},  {"id": "00:30:00", "label": "12:30 AM"},  {"id": "00:45:00", "label": "12:45 AM"},
        {"id": "01:00:00", "label": "01:00 AM"},  {"id": "01:15:00", "label": "01:15 AM"},  {"id": "01:30:00", "label": "01:30 AM"},  {"id": "01:45:00", "label": "01:45 AM"},
        {"id": "02:00:00", "label": "02:00 AM"},  {"id": "02:15:00", "label": "02:15 AM"},  {"id": "02:30:00", "label": "02:30 AM"},  {"id": "02:45:00", "label": "02:45 AM"},
        {"id": "03:00:00", "label": "03:00 AM"},  {"id": "03:15:00", "label": "03:15 AM"},  {"id": "03:30:00", "label": "03:30 AM"},  {"id": "03:45:00", "label": "03:45 AM"},
        {"id": "04:00:00", "label": "04:00 AM"},  {"id": "04:15:00", "label": "04:15 AM"},  {"id": "04:30:00", "label": "04:30 AM"},  {"id": "04:45:00", "label": "04:45 AM"},
        {"id": "05:00:00", "label": "05:00 AM"},  {"id": "05:15:00", "label": "05:15 AM"},  {"id": "05:30:00", "label": "05:30 AM"},  {"id": "05:45:00", "label": "05:45 AM"},
        {"id": "06:00:00", "label": "06:00 AM"},  {"id": "06:15:00", "label": "06:15 AM"},  {"id": "06:30:00", "label": "06:30 AM"},  {"id": "06:45:00", "label": "06:45 AM"},
        {"id": "07:00:00", "label": "07:00 AM"},  {"id": "07:15:00", "label": "07:15 AM"},  {"id": "07:30:00", "label": "07:30 AM"},  {"id": "07:45:00", "label": "07:45 AM"},
        {"id": "08:00:00", "label": "08:00 AM"},  {"id": "08:15:00", "label": "08:15 AM"},  {"id": "08:30:00", "label": "08:30 AM"},  {"id": "08:45:00", "label": "08:45 AM"},
        {"id": "09:00:00", "label": "09:00 AM"},  {"id": "09:15:00", "label": "09:15 AM"},  {"id": "09:30:00", "label": "09:30 AM"},  {"id": "09:45:00", "label": "09:45 AM"},
        {"id": "10:00:00", "label": "10:00 AM"},  {"id": "10:15:00", "label": "10:15 AM"},  {"id": "10:30:00", "label": "10:30 AM"},  {"id": "10:45:00", "label": "10:45 AM"},
        {"id": "11:00:00", "label": "11:00 AM"},  {"id": "11:15:00", "label": "11:15 AM"},  {"id": "11:30:00", "label": "11:30 AM"},  {"id": "11:45:00", "label": "11:45 AM"},
        {"id": "12:00:00", "label": "12:00 PM"},  {"id": "12:15:00", "label": "12:15 PM"},  {"id": "12:30:00", "label": "12:30 PM"},  {"id": "12:45:00", "label": "12:45 PM"},
        {"id": "13:00:00", "label": "01:00 PM"},  {"id": "13:15:00", "label": "01:15 PM"},  {"id": "13:30:00", "label": "01:30 PM"},  {"id": "13:45:00", "label": "01:45 PM"},
        {"id": "14:00:00", "label": "02:00 PM"},  {"id": "14:15:00", "label": "02:15 PM"},  {"id": "14:30:00", "label": "02:30 PM"},  {"id": "14:45:00", "label": "02:45 PM"},
        {"id": "15:00:00", "label": "03:00 PM"},  {"id": "15:15:00", "label": "03:15 PM"},  {"id": "15:30:00", "label": "03:30 PM"},  {"id": "15:45:00", "label": "03:45 PM"},
        {"id": "16:00:00", "label": "04:00 PM"},  {"id": "16:15:00", "label": "04:15 PM"},  {"id": "16:30:00", "label": "04:30 PM"},  {"id": "16:45:00", "label": "04:45 PM"},
        {"id": "17:00:00", "label": "05:00 PM"},  {"id": "17:15:00", "label": "05:15 PM"},  {"id": "17:30:00", "label": "05:30 PM"},  {"id": "17:45:00", "label": "05:45 PM"},
        {"id": "18:00:00", "label": "06:00 PM"},  {"id": "18:15:00", "label": "06:15 PM"},  {"id": "18:30:00", "label": "06:30 PM"},  {"id": "18:45:00", "label": "06:45 PM"},
        {"id": "19:00:00", "label": "07:00 PM"},  {"id": "19:15:00", "label": "07:15 PM"},  {"id": "19:30:00", "label": "07:30 PM"},  {"id": "19:45:00", "label": "07:45 PM"},
        {"id": "20:00:00", "label": "08:00 PM"},  {"id": "20:15:00", "label": "08:15 PM"},  {"id": "20:30:00", "label": "08:30 PM"},  {"id": "20:45:00", "label": "08:45 PM"},
        {"id": "21:00:00", "label": "09:00 PM"},  {"id": "21:15:00", "label": "09:15 PM"},  {"id": "21:30:00", "label": "09:30 PM"},  {"id": "21:45:00", "label": "09:45 PM"},
        {"id": "22:00:00", "label": "10:00 PM"},  {"id": "22:15:00", "label": "10:15 PM"},  {"id": "22:30:00", "label": "10:30 PM"},  {"id": "22:45:00", "label": "10:45 PM"},
        {"id": "23:00:00", "label": "11:00 PM"},  {"id": "23:15:00", "label": "11:15 PM"},  {"id": "23:30:00", "label": "11:30 PM"},  {"id": "23:45:00", "label": "11:45 PM"}]';
        $val = json_decode($str, TRUE);
        return $val;
    }

    public static function countryCodeList()
    {
        $json = '[ [ "Afghanistan (‫افغانستان‬‎)", "af", "93" ], [ "Albania (Shqipëri)", "al", "355" ], [ "Algeria (‫الجزائر‬‎)", "dz", "213" ], [ "American Samoa", "as", "1684" ], [ "Andorra", "ad", "376" ], [ "Angola", "ao", "244" ], [ "Anguilla", "ai", "1264" ], [ "Antigua and Barbuda", "ag", "1268" ], [ "Argentina", "ar", "54" ], [ "Armenia (Հայաստան)", "am", "374" ], [ "Aruba", "aw", "297" ], [ "Australia", "au", "61", 0 ], [ "Austria (Österreich)", "at", "43" ], [ "Azerbaijan (Azərbaycan)", "az", "994" ], [ "Bahamas", "bs", "1242" ], [ "Bahrain (‫البحرين‬‎)", "bh", "973" ], [ "Bangladesh (বাংলাদেশ)", "bd", "880" ], [ "Barbados", "bb", "1246" ], [ "Belarus (Беларусь)", "by", "375" ], [ "Belgium (België)", "be", "32" ], [ "Belize", "bz", "501" ], [ "Benin (Bénin)", "bj", "229" ], [ "Bermuda", "bm", "1441" ], [ "Bhutan (འབྲུག)", "bt", "975" ], [ "Bolivia", "bo", "591" ], [ "Bosnia and Herzegovina (Босна и Херцеговина)", "ba", "387" ], [ "Botswana", "bw", "267" ], [ "Brazil (Brasil)", "br", "55" ], [ "British Indian Ocean Territory", "io", "246" ], [ "British Virgin Islands", "vg", "1284" ], [ "Brunei", "bn", "673" ], [ "Bulgaria (България)", "bg", "359" ], [ "Burkina Faso", "bf", "226" ], [ "Burundi (Uburundi)", "bi", "257" ], [ "Cambodia (កម្ពុជា)", "kh", "855" ], [ "Cameroon (Cameroun)", "cm", "237" ], [ "Canada", "ca", "1", 1, [ "204", "226", "236", "249", "250", "289", "306", "343", "365", "387", "403", "416", "418", "431", "437", "438", "450", "506", "514", "519", "548", "579", "581", "587", "604", "613", "639", "647", "672", "705", "709", "742", "778", "780", "782", "807", "819", "825", "867", "873", "902", "905" ] ], [ "Cape Verde (Kabu Verdi)", "cv", "238" ], [ "Caribbean Netherlands", "bq", "599", 1 ], [ "Cayman Islands", "ky", "1345" ], [ "Central African Republic (République centrafricaine)", "cf", "236" ], [ "Chad (Tchad)", "td", "235" ], [ "Chile", "cl", "56" ], [ "China (中国)", "cn", "86" ], [ "Christmas Island", "cx", "61", 2 ], [ "Cocos (Keeling) Islands", "cc", "61", 1 ], [ "Colombia", "co", "57" ], [ "Comoros (‫جزر القمر‬‎)", "km", "269" ], [ "Congo (DRC) (Jamhuri ya Kidemokrasia ya Kongo)", "cd", "243" ], [ "Congo (Republic) (Congo-Brazzaville)", "cg", "242" ], [ "Cook Islands", "ck", "682" ], [ "Costa Rica", "cr", "506" ], [ "Côte d’Ivoire", "ci", "225" ], [ "Croatia (Hrvatska)", "hr", "385" ], [ "Cuba", "cu", "53" ], [ "Curaçao", "cw", "599", 0 ], [ "Cyprus (Κύπρος)", "cy", "357" ], [ "Czech Republic (Česká republika)", "cz", "420" ], [ "Denmark (Danmark)", "dk", "45" ], [ "Djibouti", "dj", "253" ], [ "Dominica", "dm", "1767" ], [ "Dominican Republic (República Dominicana)", "do", "1", 2, [ "809", "829", "849" ] ], [ "Ecuador", "ec", "593" ], [ "Egypt (‫مصر‬‎)", "eg", "20" ], [ "El Salvador", "sv", "503" ], [ "Equatorial Guinea (Guinea Ecuatorial)", "gq", "240" ], [ "Eritrea", "er", "291" ], [ "Estonia (Eesti)", "ee", "372" ], [ "Ethiopia", "et", "251" ], [ "Falkland Islands (Islas Malvinas)", "fk", "500" ], [ "Faroe Islands (Føroyar)", "fo", "298" ], [ "Fiji", "fj", "679" ], [ "Finland (Suomi)", "fi", "358", 0 ], [ "France", "fr", "33" ], [ "French Guiana (Guyane française)", "gf", "594" ], [ "French Polynesia (Polynésie française)", "pf", "689" ], [ "Gabon", "ga", "241" ], [ "Gambia", "gm", "220" ], [ "Georgia (საქართველო)", "ge", "995" ], [ "Germany (Deutschland)", "de", "49" ], [ "Ghana (Gaana)", "gh", "233" ], [ "Gibraltar", "gi", "350" ], [ "Greece (Ελλάδα)", "gr", "30" ], [ "Greenland (Kalaallit Nunaat)", "gl", "299" ], [ "Grenada", "gd", "1473" ], [ "Guadeloupe", "gp", "590", 0 ], [ "Guam", "gu", "1671" ], [ "Guatemala", "gt", "502" ], [ "Guernsey", "gg", "44", 1 ], [ "Guinea (Guinée)", "gn", "224" ], [ "Guinea-Bissau (Guiné Bissau)", "gw", "245" ], [ "Guyana", "gy", "592" ], [ "Haiti", "ht", "509" ], [ "Honduras", "hn", "504" ], [ "Hong Kong (香港)", "hk", "852" ], [ "Hungary (Magyarország)", "hu", "36" ], [ "Iceland (Ísland)", "is", "354" ], [ "India (भारत)", "in", "91" ], [ "Indonesia", "id", "62" ], [ "Iran (‫ایران‬‎)", "ir", "98" ], [ "Iraq (‫العراق‬‎)", "iq", "964" ], [ "Ireland", "ie", "353" ], [ "Isle of Man", "im", "44", 2 ], [ "Israel (‫ישראל‬‎)", "il", "972" ], [ "Italy (Italia)", "it", "39", 0 ], [ "Jamaica", "jm", "1876" ], [ "Japan (日本)", "jp", "81" ], [ "Jersey", "je", "44", 3 ], [ "Jordan (‫الأردن‬‎)", "jo", "962" ], [ "Kazakhstan (Казахстан)", "kz", "7", 1 ], [ "Kenya", "ke", "254" ], [ "Kiribati", "ki", "686" ], [ "Kosovo", "xk", "383" ], [ "Kuwait (‫الكويت‬‎)", "kw", "965" ], [ "Kyrgyzstan (Кыргызстан)", "kg", "996" ], [ "Laos (ລາວ)", "la", "856" ], [ "Latvia (Latvija)", "lv", "371" ], [ "Lebanon (‫لبنان‬‎)", "lb", "961" ], [ "Lesotho", "ls", "266" ], [ "Liberia", "lr", "231" ], [ "Libya (‫ليبيا‬‎)", "ly", "218" ], [ "Liechtenstein", "li", "423" ], [ "Lithuania (Lietuva)", "lt", "370" ], [ "Luxembourg", "lu", "352" ], [ "Macau (澳門)", "mo", "853" ], [ "Macedonia (FYROM) (Македонија)", "mk", "389" ], [ "Madagascar (Madagasikara)", "mg", "261" ], [ "Malawi", "mw", "265" ], [ "Malaysia", "my", "60" ], [ "Maldives", "mv", "960" ], [ "Mali", "ml", "223" ], [ "Malta", "mt", "356" ], [ "Marshall Islands", "mh", "692" ], [ "Martinique", "mq", "596" ], [ "Mauritania (‫موريتانيا‬‎)", "mr", "222" ], [ "Mauritius (Moris)", "mu", "230" ], [ "Mayotte", "yt", "262", 1 ], [ "Mexico (México)", "mx", "52" ], [ "Micronesia", "fm", "691" ], [ "Moldova (Republica Moldova)", "md", "373" ], [ "Monaco", "mc", "377" ], [ "Mongolia (Монгол)", "mn", "976" ], [ "Montenegro (Crna Gora)", "me", "382" ], [ "Montserrat", "ms", "1664" ], [ "Morocco (‫المغرب‬‎)", "ma", "212", 0 ], [ "Mozambique (Moçambique)", "mz", "258" ], [ "Myanmar (Burma) (မြန်မာ)", "mm", "95" ], [ "Namibia (Namibië)", "na", "264" ], [ "Nauru", "nr", "674" ], [ "Nepal (नेपाल)", "np", "977" ], [ "Netherlands (Nederland)", "nl", "31" ], [ "New Caledonia (Nouvelle-Calédonie)", "nc", "687" ], [ "New Zealand", "nz", "64" ], [ "Nicaragua", "ni", "505" ], [ "Niger (Nijar)", "ne", "227" ], [ "Nigeria", "ng", "234" ], [ "Niue", "nu", "683" ], [ "Norfolk Island", "nf", "672" ], [ "North Korea (조선 민주주의 인민 공화국)", "kp", "850" ], [ "Northern Mariana Islands", "mp", "1670" ], [ "Norway (Norge)", "no", "47", 0 ], [ "Oman (‫عُمان‬‎)", "om", "968" ], [ "Pakistan (‫پاکستان‬‎)", "pk", "92" ], [ "Palau", "pw", "680" ], [ "Palestine (‫فلسطين‬‎)", "ps", "970" ], [ "Panama (Panamá)", "pa", "507" ], [ "Papua New Guinea", "pg", "675" ], [ "Paraguay", "py", "595" ], [ "Peru (Perú)", "pe", "51" ], [ "Philippines", "ph", "63" ], [ "Poland (Polska)", "pl", "48" ], [ "Portugal", "pt", "351" ], [ "Puerto Rico", "pr", "1", 3, [ "787", "939" ] ], [ "Qatar (‫قطر‬‎)", "qa", "974" ], [ "Réunion (La Réunion)", "re", "262", 0 ], [ "Romania (România)", "ro", "40" ], [ "Russia (Россия)", "ru", "7", 0 ], [ "Rwanda", "rw", "250" ], [ "Saint Barthélemy (Saint-Barthélemy)", "bl", "590", 1 ], [ "Saint Helena", "sh", "290" ], [ "Saint Kitts and Nevis", "kn", "1869" ], [ "Saint Lucia", "lc", "1758" ], [ "Saint Martin (Saint-Martin (partie française))", "mf", "590", 2 ], [ "Saint Pierre and Miquelon (Saint-Pierre-et-Miquelon)", "pm", "508" ], [ "Saint Vincent and the Grenadines", "vc", "1784" ], [ "Samoa", "ws", "685" ], [ "San Marino", "sm", "378" ], [ "São Tomé and Príncipe (São Tomé e Príncipe)", "st", "239" ], [ "Saudi Arabia (‫المملكة العربية السعودية‬‎)", "sa", "966" ], [ "Senegal (Sénégal)", "sn", "221" ], [ "Serbia (Србија)", "rs", "381" ], [ "Seychelles", "sc", "248" ], [ "Sierra Leone", "sl", "232" ], [ "Singapore", "sg", "65" ], [ "Sint Maarten", "sx", "1721" ], [ "Slovakia (Slovensko)", "sk", "421" ], [ "Slovenia (Slovenija)", "si", "386" ], [ "Solomon Islands", "sb", "677" ], [ "Somalia (Soomaaliya)", "so", "252" ], [ "South Africa", "za", "27" ], [ "South Korea (대한민국)", "kr", "82" ], [ "South Sudan (‫جنوب السودان‬‎)", "ss", "211" ], [ "Spain (España)", "es", "34" ], [ "Sri Lanka (ශ්‍රී ලංකාව)", "lk", "94" ], [ "Sudan (‫السودان‬‎)", "sd", "249" ], [ "Suriname", "sr", "597" ], [ "Svalbard and Jan Mayen", "sj", "47", 1 ], [ "Swaziland", "sz", "268" ], [ "Sweden (Sverige)", "se", "46" ], [ "Switzerland (Schweiz)", "ch", "41" ], [ "Syria (‫سوريا‬‎)", "sy", "963" ], [ "Taiwan (台灣)", "tw", "886" ], [ "Tajikistan", "tj", "992" ], [ "Tanzania", "tz", "255" ], [ "Thailand (ไทย)", "th", "66" ], [ "Timor-Leste", "tl", "670" ], [ "Togo", "tg", "228" ], [ "Tokelau", "tk", "690" ], [ "Tonga", "to", "676" ], [ "Trinidad and Tobago", "tt", "1868" ], [ "Tunisia (‫تونس‬‎)", "tn", "216" ], [ "Turkey (Türkiye)", "tr", "90" ], [ "Turkmenistan", "tm", "993" ], [ "Turks and Caicos Islands", "tc", "1649" ], [ "Tuvalu", "tv", "688" ], [ "U.S. Virgin Islands", "vi", "1340" ], [ "Uganda", "ug", "256" ], [ "Ukraine (Україна)", "ua", "380" ], [ "United Arab Emirates (‫الإمارات العربية المتحدة‬‎)", "ae", "971" ], [ "United Kingdom", "gb", "44", 0 ], [ "United States", "us", "1", 0 ], [ "Uruguay", "uy", "598" ], [ "Uzbekistan (Oʻzbekiston)", "uz", "998" ], [ "Vanuatu", "vu", "678" ], [ "Vatican City (Città del Vaticano)", "va", "39", 1 ], [ "Venezuela", "ve", "58" ], [ "Vietnam (Việt Nam)", "vn", "84" ], [ "Wallis and Futuna", "wf", "681" ], [ "Western Sahara (‫الصحراء الغربية‬‎)", "eh", "212", 1 ], [ "Yemen (‫اليمن‬‎)", "ye", "967" ], [ "Zambia", "zm", "260" ], [ "Zimbabwe", "zw", "263" ], [ "Åland Islands", "ax", "358", 1 ] ]';
        $result = json_decode($json);
        $tmpCountryCodeList = [];
        foreach ($result as $i => $country) {
            $singleCountry = array(
                // 'index'=>       $i,
                'name' => $country[0],
                'iso2' => $country[1],
                'dialcode' => $country[2]
            );
            $tmpCountryCodeList[] = $singleCountry;
        }
        return $tmpCountryCodeList;
    }

    public static function degrees()
    {
        $str = '["MD","DO","NP","PA","LCSW","LCP","PHD","OMD","DPT","PT","DVM","VMD","DPM","DC","MBBS","MS (O&B)","MS (General Surgery)","DNB","DNB (General Surgery)","FNB","MEM","RN","RT"]';
        $val = json_decode($str, TRUE);
        return $val;
    }

    public static function TztoCode($time = "", $Tz = '')
    {
        $date = new \DateTime($time, new \DateTimeZone($Tz));
        $time = $date->format('T');
        return $time;
    }

    public static function getCurrentTimeZone($timeZone)
    {
        $date = new \DateTime(null, new \DateTimeZone($timeZone));
        $time = $date->format('Y-m-d H:i:s');
        return $time;
    }

    public static function encryptSrting($string, $key)
    {
        $model = new \common\models\Encrypter($key);
        return $string = $model->encrypt($string);
    }

    public static function decryptSrting($string, $key)
    {
        $model = new \common\models\Encrypter($key);
        return $string = $model->decrypt($string);
    }

    public static function checkRoomImageExist($pic, $folder)
    {
        $src = yii::getAlias('@images') . '/group-icon.jpg';
        //return Bucket::checkImageExist($pic, $folder, $src, 'no');
        return Yii::$app->urlManager->createAbsoluteUrl([yii::getAlias('@api_bucket_image') . '/account/get-bucket-image', 'folder' => $folder, 'image' => $pic, 'src' => $src, 'thumb' => 'yes', 'access_token' => Yii::$app->request->headers->get('access-token')]);
    }

    public static function checkChatMediaExist($fileName)
    {
        $src = yii::getAlias('@images') . '/group-icon.jpg';
        //return Bucket::checkImageExist($fileName, 'room-media', $src, 'no');
        return Yii::$app->urlManager->createAbsoluteUrl([yii::getAlias('@api_bucket_image') . '/account/get-bucket-image', 'folder' => 'room-media', 'image' => $fileName, 'src' => $src, 'thumb' => 'no', 'access_token' => Yii::$app->request->headers->get('access-token')]);
    }

    public static function getUserRole()
    {
        if (yii::$app->user->id) {
            return yii::$app->user->identity->user_role;
        }
        return '';
    }

    public static function getMediaSize($bytes)
    {
        if ($bytes >= 1048576) {
            $bytes = number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            $bytes = number_format($bytes / 1024, 2) . ' KB';
        } elseif ($bytes > 1) {
            $bytes = $bytes . ' bytes';
        } elseif ($bytes == 1) {
            $bytes = $bytes . ' byte';
        } else {
            $bytes = '0 bytes';
        }
        return $bytes;
    }

    public static function execPhpCommand($cmd)
    {
        if ($cmd) {
            $tmpcmd = sprintf(\yii::getAlias('@php_cmd'), $cmd);
            # for linux
            // exec($tmpcmd);
            # for windows
            pclose(popen($tmpcmd, 'r'));
        }
    }

    /**
     * @descH funtion will get the languge detail according to language pass in header in a request
     * @param type $langugeCode language code
     * @return type
     */
    public static function getLanguage($langugeCode)
    {
        return Languages::find()->byLanguageCode($langugeCode)->one();
    }

    /**
     * @descH fun() will convert date into locale language ehisch user has selected or send into api 
     * @param   date which need to be convert   
     *  @return converted date
     */
    public static function changeDateToLocale($date)
    {
        $language = 'en';
        if (isset(\Yii::$app->language)) {
            $language = \Yii::$app->language;
        }
        setlocale(LC_ALL, $language . '.UTF-8');
        $date = date('m/d/y', strtotime($date));
        $localeDate = strftime("%A %e %B %Y", strtotime($date));
        setlocale(LC_ALL, 'en');
        return $localeDate;
    }

    /**
     * @descH fun() will convert date into locale language ehisch user has selected or send into api 
     * @param   date which need to be convert   
     *  @return converted date
     */
    public static function changeTimeToLocale($dateTime)
    {
        $language = 'en';
        if (isset(\Yii::$app->language)) {
            $language = \Yii::$app->language;
        }
        setlocale(LC_ALL, $language . '.UTF-8');
        $date = date('m/d/y H:i:s', strtotime($dateTime));
        $localeDate = strftime("%R %p", strtotime($date));

        setlocale(LC_ALL, 'en');
        return $localeDate;
    }

    public static function getAppLinkUrl($id = '')
    {
        $url = yii::getAlias('@base_url') . '/app-link/';
        if ($id) {
            $url = $url . $id;
        }
        return $url;
    }

    public static function getAppLinkUrlForMsg($id = '')
    {
        $url = yii::getAlias('@base_url') . '/app-link/';
        if ($id) {
            $url = $url . $id;
        }
        return $url;
    }

    public static function getTimeDifference($dateTime1, $dateTime2)
    {
        $dateDiff = intval((strtotime($dateTime1) - strtotime($dateTime2)) / 60);
        $hours = intval($dateDiff / 60);
        return $hours;
    }

    public static function getTinyUrl($url)
    {
        try {
            $ch = curl_init();
            $timeout = 5;
            curl_setopt($ch, CURLOPT_URL, 'http://tinyurl.com/api-create.php?url=' . $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
            $new_url = curl_exec($ch);
            curl_close($ch);
            return $new_url;
        } catch (\Exception $ex) {
            return '';
        }
    }

    public static function FcmPushNotification($deviceId, $message, $notiData = array()) {
        try {            
            $notiData['message']=$message;           
            $url = 'https://fcm.googleapis.com/fcm/send';
            // $fields = array(
            //     'to' => $deviceId,
            //     'data' => $notiData,
            // );
            $fields = array(
                'to' => $deviceId,
                'notification' => [
                    "body" => $message,
                    "message" => $message
                ],
                'data' => $notiData,
            );
            $headers = array
                (
                'Authorization: key='.yii::getAlias('@fcm_key'),
                'Content-Type: application/json'
            );
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
            $result = curl_exec($ch);
            $data = json_decode($result);
            if ($result === FALSE) {
                die('Curl failed: ' . curl_error($ch));
            }
            if ($data->success == 1) {
                curl_close($ch);
                return true;
            } else {
                curl_close($ch);
                return false;
            }
        } catch (Exception $e) {
            print_r($e->getMessage());die;
            return false;
        }
    }
    
    public static function getDefaultClinic(){
        return Clinic::find()->where(['clinic_id'=>\yii::$app->params['defaultClincId']])->one();
    }
    
    public static function getDefaultAmericanClinic(){
        return Clinic::find()->where(['clinic_id'=>\yii::$app->params['defaultAmericanClincId']])->one();
    }

    public static function sendPushNotificationViaP8($deviceId, $message, $data, $certificationType,$accessToken) {
      
        try {
            if (!empty($deviceId) && $deviceId != "string" && $deviceId != "null") {
                $authKeyId = yii::getAlias('@pem_path') . '/' . 'AuthKey_RH2J42MD3Z.p8';
                $keyId = 'RH2J42MD3Z'; // Your Key ID
                $teamId ='SGXT4XJ4DG'; //Your Team ID (see Developer Portal)
                // $bundelId = 'com.codiant.enterprise.littlebunny'; // Your Bundle ID
                $bundelId = 'com.codiant.enterprise.ALShafe'; // Your Bundle ID

                $authKey = "$authKeyId";
                $arClaim = ['iss' => $teamId, 'iat' => time()];
                $arParam['p_key'] = file_get_contents($authKey);
                $arParam['header_jwt'] = \common\models\Jwt::encode($arClaim, $arParam['p_key'], $keyId, 'RS256');
                $body = $message; //body message
                $arSendData = array();
                $arSendData = $data; //Notification data
                $arSendData['aps']["sound"] = "default";
                $arSendData['aps']["mutable-content"] = 0;
                // $arSendData['aps']["badge"] = 1;

                // $arSendData['aps']['alert']['title'] = sprintf($data['notification_type']); // Notification title
                
                $arSendData['aps']['alert']['body'] = sprintf($body); // body text
                $sendDataJson = json_encode($arSendData);
                if ($certificationType == "development") {
                    $endPoint = 'https://api.development.push.apple.com/3/device';
                } else {
                    $endPoint = 'https://api.push.apple.com/3/device';
                }

                $ar_request_head[] = sprintf("content-type: application/json");
                $ar_request_head[] = sprintf("authorization: bearer %s", $arParam['header_jwt']);
                $ar_request_head[] = sprintf("apns-topic: %s", $bundelId);
                $dev_token = $deviceId;  // Device token
                $url = sprintf("%s/%s", $endPoint, $deviceId);
                $ch = curl_init($url);

                curl_setopt($ch, CURLOPT_POSTFIELDS, $sendDataJson);
                curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_2_0);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $ar_request_head);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
                $response = curl_exec($ch);
                $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                if (empty(curl_error($ch))) {
                    // echo "empty curl error \n";
                }
                curl_close($ch);
                return true;
            }
        } catch (Exception $e) {
            return false;
        }
    }
}
