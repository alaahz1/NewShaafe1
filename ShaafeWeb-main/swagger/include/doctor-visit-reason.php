<?php

$config = require_once('config.php');
echo json_encode([
    'resourcePath' => '/doctorReason',
    'basePath' => $config['basePath'],
    'apis' => [
        [
            'path' => '/doctor-reason',
            'description' => 'Create Doctor visit reason',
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
                            'type' => 'add_doctor_reason',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'Save Doctor visit reason',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Save Doctor visit reason',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor-reason/{id}',
            'description' => 'Delete doctor reason',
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
                            'name' => 'id',
                            'description' => "doctor reason ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ],
                    ],
                    'summary' => 'Delete doctor visit reason',
                    'httpMethod' => 'DELETE',
                    'errorResponses' => [
                    ],
                    'nickname' => 'doctor reason delete',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor-reason',
            'description' => 'Get doctor-reason list',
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
                            'name' => "expand",
                            'defaultValue' => "reason",
                            'paramType' => "query",
                            'description' => "fields you want in response user and user_profile",
                            'dataType' => "string",
                        ],
                    ],
                    'summary' => 'doctor-reason list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'doctorReasonList',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
    ],
    'models' => [
        'add_doctor_reason' => [
            'id' => 'add_doctor_reason',
            'properties' => [
                'reason_of_visit_id' => [
                    'type' => 'string'
                ],
                'reason' => [
                    'type' => 'string',
                ],
            ]
        ],
    ],
    'apiVersion' => $config['apiVersion'],
    'swaggerVersion' => $config['swaggerVersion'],
]);
