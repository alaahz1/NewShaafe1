<?php

$config = require_once('config.php');
echo json_encode([
    'resourcePath' => '/doctor-schedule',
    'basePath' => $config['basePath'],
    'apis' => [

        [
            'path' => '/doctor-schedule',
            'description' => 'Add Doctor schedule',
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
                            'name' => 'body',
                            'description' => "Doctor Schedule",
                            'type' => 'schedule',
                            'paramType' => 'body'
                        ]
                    ],
                    'summary' => 'Doctor Schedule',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Doctor Schedule',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],    
        [
            'path' => '/doctor-schedule',
            'description' => 'View Doctor schedule',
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
                            'name' => 'clinic_id',
                            'description' => "clinic_id",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'day',
                            'description' => "day",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'timezone',
                            'paramType' => 'query',
                            'description' => 'For example Asia/Calcutta',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                    ],
                    'summary' => 'Doctor Schedule',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Doctor Schedule',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ], 
        [
            'path' => '/doctor-schedule/{id}',
            'description' => 'Delete doctor-schedule',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name'=> 'access-token',
                            'paramType'=> 'header',
                            'description'=> 'Authentication Token',
                            'required'=> true,
                            'type'=> 'string',
                            'format'=> 'int64'  
                        ],
                        [
                            'name' => 'id',
                            'description' => "doctor-schedule ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value'=>'id',
                            'paramType' => 'path'
                        ],
                   
                    ],
                    
                    'summary' => 'doctor-schedule delete',
                    'httpMethod' => 'DELETE',
                    'errorResponses' => [
                    ],
                    'nickname' => 'doctor-schedule delete',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ], 
        
        [
            'path' => '/doctor-schedule/{id}',
            'description' => 'doctor-schedule update',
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
                            'name' => 'id',
                            'description' => "doctor-schedule group ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value'=>'id',
                            'paramType' => 'path'
                        ],
                        [
                            'name' => 'body',
                            'description' => "Doctor Schedule",
                            'type' => 'scheduleUpdate',
                            'paramType' => 'body'
                        ]
                    ],
                    
                    'summary' => 'doctor-schedule update',
                    'httpMethod' => 'PUT',
                    'errorResponses' => [
                    ],
                    'nickname' => 'doctor-schedule update',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/doctor-schedule/doctor-all-days-schedule',
            'description' => 'View Doctor\'s all days schedule',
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
                            'name' => 'clinic_id',
                            'description' => "system generated clinic_id",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'doctor_id',
                            'description' => "system generated doctor_id",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'day',
                            'description' => "Day from 0 to 6",
                            'required' => false,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'timezone',
                            'paramType' => 'query',
                            'description' => 'For example Asia/Calcutta',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                    ],
                    'summary' => 'Doctor Schedule',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Doctor Schedule',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor-schedule/doctor-all-schedule-by-date',
            'description' => 'View Doctor\'s all schedule by date',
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
                            'name' => 'clinic_id',
                            'description' => "system generated clinic_id",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'doctor_id',
                            'description' => "system generated doctor_id",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'date',
                            'description' => "date : YYYY-mm-dd",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'timezone',
                            'description' => "For example Asia/Calcutta",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'Doctor Schedule',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Doctor Schedule',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor-schedule/doctor-schedule-by-date',
            'description' => 'View Doctor\'s schedule by date',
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
                            'name' => 'clinic_id',
                            'description' => "system generated clinic_id",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'doctor_id',
                            'description' => "system generated doctor_id",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'date',
                            'description' => "date : YYYY-mm-dd",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'timezone',
                            'description' => "For example Asia/Calcutta",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'Doctor Schedule',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Doctor Schedule',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
    ],
    'models' => [
        'schedule'=>[
            'properties'=>[                
                'doctor_id'=>['type'=>'integer'],
                'clinic_id'=>['type'=>'integer'],
                'start_time'=>['type'=>'string'],
                'end_time'=>['type'=>'string'],
                'duration'=>['type'=>'string'],
                'days'=>['type'=>'string'],
                'timezone'=>['type'=>'string'],
                'start_date'=>['type'=>'string'],
                'end_date'=>['type'=>'string'],
            ]
        ],
        'scheduleUpdate'=>[
            'properties'=>[                
                'doctor_id'=>['type'=>'integer'],
                'clinic_id'=>['type'=>'integer'],
                'start_time'=>['type'=>'string'],
                'end_time'=>['type'=>'string'],
                'duration'=>['type'=>'string'],
                'days'=>['type'=>'string'],
                'timezone'=>['type'=>'string'],
                'start_date'=>['type'=>'string'],
                'end_date'=>['type'=>'string'],
            ]
        ],
    ],
    'apiVersion' => $config['apiVersion'],
    'swaggerVersion' => $config['swaggerVersion'],
]);
