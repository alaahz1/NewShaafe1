<?php

$config = require_once('config.php');
echo json_encode([
    'resourcePath' => '/doctor-invite',
    'basePath' => $config['basePath'],
    'apis' => [
        [
            'path' => '/doctor-invite-email',
            'description' => 'Create doctor invite email',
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
                            'type' => 'add_doctor_invite_email',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'Save Doctor invite email',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Save Doctor invite email',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor-invite-email/{id}',
            'description' => 'Delete doctor invite email',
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
                    'summary' => 'Delete Doctor invite email',
                    'httpMethod' => 'DELETE',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Doctor invite email delete',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor-invite-email',
            'description' => 'Get Doctor invite email list',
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
                            'defaultValue' => "",
                            'paramType' => "query",
                            'description' => "doctor",
                            'dataType' => "string",
                        ],
                        [
                            'name' => 'page',
                            'description' => "page",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'page_size',
                            'description' => "page",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'Doctor invite email list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Doctor invite email List',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
    ],
    'models' => [
        'add_doctor_invite_email' => [
            'id' => 'add_doctor_invite_email',
            'properties' => [
                'name' => [
                    'type' => 'string'
                ],
                'email' => [
                    'type' => 'string',
                ],
            ]
        ],
    ],
    'apiVersion' => $config['apiVersion'],
    'swaggerVersion' => $config['swaggerVersion'],
]);
