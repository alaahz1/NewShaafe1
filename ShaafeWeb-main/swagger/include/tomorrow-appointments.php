<?php

$config = require_once('config.php');
echo json_encode([
    'resourcePath' => '/tomorrow-appointments',
    'basePath' => $config['basePath'],
    'apis' => [
        [
            'path' => '/tomorrow-appointments',
            'description' => 'country List',
            'operations' => [
                [
                    'parameters' => [
                    ],
                    'summary' => 'Tomorrow appointments',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'tomorrow appointments',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
    ],
    'models' => [
//         'login'=>[
//            'id' => 'login',
//            'properties' => [
//                'device_id'=>['type'=>'string'],
//                'device_type'=>['type'=>'string'],
//                'certification_type'=>['type'=>'string'],
//                'email'=>['type'=>'string'],
//                'password'=>['type'=>'string'],
//            ]
//        ],
        
    ],
    'apiVersion' => $config['apiVersion'],
    'swaggerVersion' => $config['swaggerVersion'],
]);
