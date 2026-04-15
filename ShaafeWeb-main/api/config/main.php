<?php
use \yii\web\Request;
$params = array_merge(
        require(__DIR__ . '/../../common/config/params.php'),
        require(__DIR__ . '/../../common/config/params-local.php'),
        require(__DIR__ . '/params.php'), require(__DIR__ . '/params-local.php'), 
        require(__DIR__ . '/../../common/config/message.php'),
        [require(__DIR__ . '/../../common/helpers/functions.php')]

);
$baseUrl = str_replace('/api/web', '', (new Request)->getBaseUrl());

return [
    'id' => 'app-api',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'api\controllers',
    'modules' => [
        'v1' => [
            'class' => 'api\modules\v1\Module',
        ],
    ],
    'components' => [
        'request' => [
            'baseUrl' => $baseUrl,
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'enableSession'=>false
        ],
        'log' => [
                    'traceLevel' => YII_DEBUG ? 3 : 0,
                    'targets' => [
                        [
                            'class' => 'yii\log\FileTarget',
                            'levels' => ['error', 'warning'],
                        ],
                        [
                            'class' => 'yii\log\FileTarget',
                            'levels' => ['info'],
                            'categories' => ['status_done'],
                            'logFile' => '@app/runtime/logs/status_done.log',
                            'maxFileSize' => 1024 * 2,
                            'maxLogFiles' => 20,
                        ],
                        [
                            'class' => 'yii\log\FileTarget',
                            'categories' => ['yii\swiftmailer\Logger::add'],
                        ]
                    ],
                ],
        'response' => [
            'on beforeSend' => function ($event) {
                                    Yii::createObject([
                                        'class' => 'common\rest\ResponseHandler',
                                        'event' => $event,
                                    ])->formatResponse();
                                },
                                   'format' => 'json'
        ],
//         'mailer' => [
//                     'class' => 'yii\swiftmailer\Mailer',
//                     'viewPath' => '@common/mail',
// //                    'transport' => [
// //                        'class' => 'Swift_SmtpTransport',
// //                        'host' => 'elite346.inmotionhosting.com',
// //                        'username' => 'user1@neuronsolutions.com',
// //                        'password' => 'test123',
// //                        'port' => '25',
// //                        'encryption' => 'tls',
// //                    ],
//                     'useFileTransport' => false,
//                     'enableSwiftMailerLogging' => true,
//                 ],
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            'viewPath' => '@common/mail',
            'useFileTransport' => false, //set this property to false to send mails to real email addresses
            'transport' => [
                'class' => 'Swift_SmtpTransport',
                'host' => 'mail.codiantdev.com',
                'username' => 'sendtestemail@codiantdev.com',
                'password' => 'sendtestemail@123',
                'port' => '587',
            ],
        ],
        'urlManager' => [
             'baseUrl' => $baseUrl,
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                [
                    'class' => 'yii\rest\UrlRule',
                    'pluralize' => false,
                    'controller' => ['v1/login',
                                     'v1/clinic',
                                     'v1/doctor',
                                     'v1/patient',
                                     'v1/patient-dependent',
                                     'v1/clinic-tools',
                                     'v1/doctor-tools',
                                     'v1/version-setting',
                                     'v1/discharge-summary',
                                     'v1/patient-portal',
                                     'v1/question',
                                     'v1/doctor-schedule',
                                     'v1/doctor-reason',
                                     'v1/reason',
                                     'v1/notification',
                                     'v1/appointment',
                                     'v1/doctor-invite-email',
                                     'v1/doctor-questionnaire',
                                     'v1/chat-room',
                                     'v1/message', 
                                     'v1/list',
                                     'v1/clinic-admin',
                                     'v1/guest-user',
                                     'v1/daily-appointments',
                                     'v1/csv-errors',
                                     'v1/chat-room',
                                     'v1/chat-invitee',
                                     'v1/nurse',
                                     'v1/csv-users',
                                     'v1/sftp-users',
                                     'v1/sso',
                                     'v1/prescription',
                                     'v1/group']
                ],
                '<module:\w+>/<controller:[-\w]+>/<action:[-\w]+>/<id:\d+>'=>'<module>/<controller>/<action>',                
                '<module:\w+>/<controller:\w+>/<action:\w+>/<status:\w+>'=>'<module>/<controller>/<action>',
                '<controller:\w+>/<action:\w+>'=>'<controller>/<action>',
                '<controller:\w+>/<action:\w+>/<id:\d+>'=>'<controller>/<action>',
                '<controller:\w+>/<id:\d+>'=>'<controller>/view',
                '<module:\w+>/<controller:\w+>/<action:\w+>'=>'<module>/<controller>/<action>',  
                '<module:\w+>/<controller:\w+>/<id:\d+>/<action:[-\w]+>'=>'<module>/<controller>/<action>',
            ],
        ], 
           'errorHandler' => [
       'errorAction' => 'site/error',
        ],
    ],
    'params' => $params,
];
