<?php
$baseurl=$_ENV['BASE_URL'];
//$baseurl='http://careclix.codiant.com/';
// $baseurl='https://anywhere.careclix.com/';
Yii::setAlias('base_url', $baseurl);
Yii::setAlias('user_default_image', $baseurl.'/api/web/images/defaultUser.jpg');
Yii::setAlias('clinic_default_logo', $baseurl.'/api/web/images/logo.png');
Yii::setAlias('clinic_default_email_logo', $baseurl.'/api/web/images/email-template-logo.png');
Yii::setAlias('profile_picture', $baseurl.'/api/web/uploads/profile_picture/');
Yii::setAlias('api_image_upload', $baseurl.'/api/web/uploads/');
Yii::setAlias('images', $baseurl.'/api/web/images/');
Yii::setAlias('csv_users_path', dirname(dirname(__DIR__)).'/api/web/uploads/csv-users');
Yii::setAlias('uploads_path', dirname(dirname(__DIR__)).'/api/web/uploads');
Yii::setAlias('log_path', dirname(dirname(__DIR__)).'/console/runtime/logs');