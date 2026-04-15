<?php

$config = require_once('config.php');
echo json_encode([
    'resourcePath' => '/message',
    'basePath' => $config['basePath'],
    'apis' => [
            
        [
            'path' => '/message',
            'description' => 'Save Message',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'filename',
                            'paramType' => 'form',
                            'required' => false,
                            'type' => 'file',
                        ],
                        [
                            'name' => 'type',
                            'paramType' => 'form',
                            'description' => 'Type of file (doc,pdf)',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'appointment_id',
                            'paramType' => 'form',
                            'description' => 'appointment_id',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'to_user_id',
                            'paramType' => 'form',
                            'description' => 'to_user_id',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'timezone',
                            'paramType' => 'form',
                            'description' => 'For example Asia/Kolkata',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'message',
                            'paramType' => 'form',
                            'description' => 'message',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        
                    ],
                    'summary' => 'Save Message',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Save Message',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
//        [
//            'path' => '/message',
//            'description' => 'Save Message',
//            'operations' => [
//                [
//                    'parameters' => [
//                        [
//                            'name' => 'access-token',
//                            'description' => "The user's access_token",
//                            'required' => true,
//                            'dataType' => 'string',
//                            'allowMultiple' => false,
//                            'paramType' => 'header'
//                        ],
//                        [
//                            'name' => 'body',
//                            'description' => 'Save Message',
//                            'required' => false,
//                            'type' => 'saveMessage',
//                            'paramType' => 'body'
//                        ],
//                    ],
//                    'summary' => 'Save Message',
//                    'httpMethod' => 'POST',
//                    'errorResponses' => [
//                    ],
//                    'nickname' => 'Save Message',
//                    "consumes" => [
//                        "application/json",
//                        "application/xml"
//                    ],
//                ],
//            ]
//        ],
        [
            'path' => '/message/{appointment_id}/message-list',
            'description' => 'Get Appointment Message',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'appointment_id',
                            'description' => "appointment ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'appointment_id',
                            'paramType' => 'path'
                        ],
                    ],
                    'summary' => 'Get Appointment Message',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Get Appointment Message',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
    ],
    'models' => [
//        'saveMessage' => [
//            'id' => 'saveMessage',
//            'properties' => [
//                'appointment_id' => ['type' => 'string'],
//                'to_user_id' => ['type' => 'string'],
//                'timezone' => ['type' => 'string'],
//                'message' => ['type' => 'string'],
//            ]
//        ],
    ],
    'apiVersion' => $config['apiVersion'],
    'swaggerVersion' => $config['swaggerVersion'],
]);
