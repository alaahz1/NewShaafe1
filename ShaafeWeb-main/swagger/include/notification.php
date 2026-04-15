<?php

$config = require_once('config.php');
echo json_encode([
    'resourcePath' => '/reason',
    'basePath' => $config['basePath'],
    'apis' => [    
        [
            'path' => '/notification',
            'description' => 'Get notification list',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name'=> 'clinic-key',
                            'paramType'=> 'header',
                            'description'=> 'Clinic Authentication Token',
                            'required'=> false,
                            'type'=> 'string',
                            'format'=> 'int64'  
                        ],
                        [
                            'name' => 'timezone',
                            'paramType' => 'query',
                            'description' => 'For example Asia/Calcutta',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'user_id',
                            'description' => "user id (received notification)",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'read_status',
                            'description' => "read_status = 1 for update all unread status",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'path'
                        ],
                        
                    ],
                    'summary' => 'notification list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'notificationList',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/notification',
            'description' => 'add notification detail',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'body',
                            'description' => 'add params',
                            'required' => true,
                            'type' => 'add_notification',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'add notification detail',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'add notification detail',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/notification/{id}',
            'description' => 'Delete notification',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name'=> 'access-token',
                            'paramType'=> 'header',
                            'description'=> 'Authentication Token',
                            'required'=> false,
                            'type'=> 'string',
                            'format'=> 'int64'  
                        ],
                        [
                            'name'=> 'clinic-key',
                            'paramType'=> 'header',
                            'description'=> 'Clinic Authentication Token',
                            'required'=> false,
                            'type'=> 'string',
                            'format'=> 'int64'  
                        ],
                        [
                            'name' => 'id',
                            'description' => "notification ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value'=>'id',
                            'paramType' => 'path'
                        ],
                        
                   
                    ],
                    
                    'summary' => 'Delete notification',
                    'httpMethod' => 'DELETE',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Delete notification',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
    ],
    'models' => [
        'add_notification' => [
            'id' => 'add_notification',
            'properties' => [
                'notification_id' => ['type' => 'integer'],
                'to_user_id' => ['type' => 'integer'],
                'custom_fields' => [
                    'type' => "custom",
                ],
                
        ],
       ],
        'custom' => [
            'id' => 'custom',
            'properties' => [
                    'clinic_id' => [
                        'type' => 'integer'
                    ],
                    'doctor_id' => [
                        'type' => 'integer'
                    ],
                ],
        ],
    ],
    'apiVersion' => $config['apiVersion'],
    'swaggerVersion' => $config['swaggerVersion'],
]);
