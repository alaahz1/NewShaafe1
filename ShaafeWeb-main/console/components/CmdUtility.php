<?php

namespace console\components;

use yii;
use api\components\Utility;
use api\models\Notification;
use api\models\UserNotification;
use \Exception;
use common\models\Sendgrid;
use common\models\Bucket;


class CmdUtility {	

    const DEVLOPER_EMAIL = "sudhirp@neuronsolutions.com";

	public static function checkClinicEmailLogoExist($pic, $folder) {
        $src = yii::getAlias('@clinic_default_email_logo');
        // if (!empty($pic) && file_exists(yii::getAlias('@csv_users_path') .'/'. $folder . '/thumb-' . $pic)) {
        //     $src = yii::getAlias('@api_image_upload') . '/' . $folder . '/thumb-' . $pic;
        // }
        // return $src;
        return Bucket::checkImageExistCmd('thumb-'.$pic,$folder,$src);
    }

    public static function websiteLink() {
        return yii::getAlias('@base_url');
    }

    public static function sendDevErrorsMail($subject, $content) {
        $admin_email = Utility::getConfig('admin_email');
        $to = self::DEVLOPER_EMAIL; 
        Utility::sendEmail($to, $admin_email, '', $subject, $content);
    }
    
     public static function getAppLinkUrl($id=''){
        $message = 'Click: ';
        $url =  $message.yii::getAlias('@base_url').'/app-link/';        
        if($id){
            $url = $url.$id;
        }
        return $url; 
    }


}