<?php
return [
    'components' => [
        'db' => [
            'class' => 'yii\db\Connection',
            'dsn' => 'mysql:host='.$_ENV['DB_HOST'].';dbname='.$_ENV['DB_DATABASE'],
            'username' => $_ENV['DB_USERNAME'],
            'password' => $_ENV['DB_PASSWORD'],
            'charset' => 'utf8', 
        ], 
        'mailer' => [ 
            'class' => 'yii\swiftmailer\Mailer',
            'viewPath' => '@common/mail',
            // send all mails to a file by default. You have to set
            // 'useFileTransport' to false and configure a transport
            // for the mailer to send real emails.
            'useFileTransport' => true,
        ],
        'twillio' => [
            'class' => 'bryglen\twillio\Twillio',
            'sid' => $_ENV['TWILLIO_SID'],
            'token' => $_ENV['TWILLIO_TOKEN'],
        ],
        'sendGrid' => [
		'class' => 'bryglen\sendgrid\Mailer',
		'username' => $_ENV['SENDGRID_USERNAME'],
		'password' => $_ENV['SENDGRID_PASSWORD'],
		//'viewPath' => '@app/views/mail', // your view path here
	   ],
       'gcm' => [
            'class' => 'bryglen\apnsgcm\Gcm',
            'apiKey' => 'AAAAZQpnu6I:APA91bEcI55PRy4uiOmMjxsKMfO5s975_RjR4BXCmHRHbhSNViM8DSjSzUNjogjrDK2ac8G3R6rR5Zb_pyTgKxbOXeOR2zhN9hhU_DdTki-YfPDryMh_YVu-LqP8QAGj__kK7EgmuTIv',
            'dryRun'=>false, //instead of sending just logs the message if true
            'enableLogging'=>true
        ],
        'apns' => [
        'class' => 'bryglen\apnsgcm\Apns',
        'environment' => \bryglen\apnsgcm\Apns::ENVIRONMENT_SANDBOX,
        'pemFile' => dirname(dirname(__DIR__)).'/api/web/dev.pem',
        // 'retryTimes' => 3,
        'options' => [
            'sendRetryTimes' => 5
            ]
        ],
        'apnsGcm' => [
            'class' => 'bryglen\apnsgcm\ApnsGcm',
            // custom name for the component, by default we will use 'gcm' and 'apns'
            //'gcm' => 'gcm',
            //'apns' => 'apns',
        ], 
           
    ],
];
