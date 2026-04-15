<?php

$dotenv = new \Dotenv\Dotenv(dirname(dirname(__DIR__)));
$dotenv->overload();
$dotenv->required([
'BASE_URL',
'DB_CONNECTION','DB_HOST','DB_DATABASE','DB_USERNAME',
'BUCKET_NAME','AWS_KEY','AWS_SECRET_KEY',
'JWT_SECRET_KEY','JWT_ALGO','JWT_ENCRYPT_KEY']
)->notEmpty();
$dotenv->required(['DB_PASSWORD']);


$baseurl=$_ENV['BASE_URL'];
Yii::setAlias('common', dirname(__DIR__));
Yii::setAlias('@api', dirname(dirname(__DIR__)) . '/api');
Yii::setAlias('api_image',  $baseurl.'/api/web/images');
Yii::setAlias('api_bucket_image',  'api/web/index.php/v1');
Yii::setAlias('frontend', dirname(dirname(__DIR__)) . '/frontend');
Yii::setAlias('backend', dirname(dirname(__DIR__)) . '/backend');
Yii::setAlias('console', dirname(dirname(__DIR__)) . '/console');
Yii::setAlias('csv_users_path', realpath(dirname(__DIR__).'/../api/web/uploads/csv-users'));
Yii::setAlias('pem_path', dirname(dirname(__DIR__)).'/api/web');
Yii::setAlias('api_uploads', $baseurl.'/api/web/uploads');

#localhost
Yii::setAlias('php_cmd',  'start /B cmd /C "php '.dirname(dirname(__DIR__)) . '/yii'. ' %s >NUL 2>NUL"' );
#codiant.com
// Yii::setAlias('php_cmd',  '/usr/local/bin/php '.dirname(dirname(__DIR__)) . '/yii'. ' %s > /dev/null 2>/dev/null &' );
#live
// Yii::setAlias('php_cmd',  'php '.dirname(dirname(__DIR__)) . '/yii'. ' %s > /dev/null 2>/dev/null &' ); 

Yii::setAlias('eazy_scripts_key',$_ENV['EAZY_SCRIPTS_KEY']);
Yii::setAlias('eazy_scripts_secret',$_ENV['EAZY_SCRIPTS_SECRET']);
Yii::setAlias('eazy_scripts_email',$_ENV['EAZY_SCRIPTS_EMAIL']);
Yii::setAlias('eazy_scripts_password',$_ENV['EAZY_SCRIPTS_PASSWORD']);
Yii::setAlias('eazy_scripts_subdomain',$_ENV['EAZY_SCRIPTS_SUBDOMAIN']);
Yii::setAlias('eazy_scripts_pass_enc_key',$_ENV['EAZY_SCRIPTS_PASS_ENC_KEY']);


Yii::setAlias('cc_emr_username',$_ENV['CC_EMR_USERNAME']);
Yii::setAlias('cc_emr_password',$_ENV['CC_EMR_PASSWORD']);

Yii::setAlias('c2md_emr_username',$_ENV['C2MD_EMR_USERNAME']);
Yii::setAlias('c2md_emr_password',$_ENV['C2MD_EMR_PASSWORD']);

Yii::setAlias('client_key_83_bar',$_ENV['CLIENT_KEY_83_BAR']);
Yii::setAlias('fcm_key','AAAAcY7bFhM:APA91bExd-haaWoD7ZRpGusUxU0NDsNRH9x1My-DLAGamD0wZ8hvQ-SGbrJfudpS8ub3YazwpXvUfGGjsCcCBChEPLTWYHwipjhPUxVQCt8esmZPgefedHcF5e71KTuAB5FpDyfKSQ_A');