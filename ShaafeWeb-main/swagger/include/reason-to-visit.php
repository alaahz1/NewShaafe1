<?php

$config = require_once('config.php');
echo json_encode([
    'resourcePath' => '/reason',
    'basePath' => $config['basePath'],
    'apis' => [    
        [
            'path' => '/reason/listing',
            'description' => 'Get reason List',
            'operations' => [
                [
                    'parameters' => [
                    ],
                    'summary' => 'reason list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'reason',
                    "consumes" => [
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
