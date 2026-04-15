<?php
$baseurl=$_ENV['BASE_URL'];
//$baseurl='http://careclix.codiant.com/';
Yii::setAlias('base_url', $baseurl);
Yii::setAlias('user_default_image', $baseurl.'/api/web/images/defaultUser.jpg');
Yii::setAlias('clinic_default_logo', $baseurl.'/api/web/images/logo.png');
Yii::setAlias('clinic_default_email_logo', $baseurl.'/api/web/images/email-template-logo.png');
Yii::setAlias('profile_picture', $baseurl.'/api/web/uploads/profile_picture/');
Yii::setAlias('api_image_upload', $baseurl.'/api/web/uploads/');
Yii::setAlias('summary_file_path', $baseurl.'/api/web/uploads/summary/');
Yii::setAlias('portal_file_path', $baseurl.'/api/web/uploads/patient-portal/');
Yii::setAlias('waiting_file_default_path', $baseurl.'/api/web/images/default-video.jpg');
Yii::setAlias('waiting_file_path', $baseurl.'/api/web/uploads/doctor/waiting_files/');
Yii::setAlias('waiting_file_thumb_path', $baseurl.'/api/web/uploads/doctor/video_thumb/');
Yii::setAlias('patient_uploaded_file_path', $baseurl.'/api/web/uploads/patient_files/');
Yii::setAlias('csv_errors_file_path', $baseurl.'/api/web/uploads/patient/errors_files');
Yii::setAlias('appointment_key', '_shaafe');
Yii::setAlias('chat_file_path', $baseurl.'/api/web/uploads/chatFile/');
Yii::setAlias('images', $baseurl.'/api/web/images/');
Yii::setAlias('clinic_waiting_file_path', $baseurl.'/api/web/uploads/clinic/waiting_files/');
Yii::setAlias('clinic_waiting_file_thumb_path', $baseurl.'/api/web/uploads/clinic/video_thumb/');
Yii::setAlias('log_path', dirname(dirname(__DIR__)).'/api/runtime/logs');

Yii::setAlias('aws_bucket_name', $_ENV['BUCKET_NAME']);
Yii::setAlias('ffmpeg_url',  $_ENV['FFMPEG_URL']);
Yii::setAlias('pokitdok_client_id', $_ENV['POKITDOK_CLIENT_ID']);
Yii::setAlias('pokitdok_client_secret', $_ENV['POKITDOK_CLIENT_SECRET']);