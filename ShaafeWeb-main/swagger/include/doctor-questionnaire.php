<?php

$config = require_once('config.php');
echo json_encode([
    'resourcePath' => '/doctor-questionnaire',
    'basePath' => $config['basePath'],
    'apis' => [    
        [
            'path' => '/doctor-questionnaire',
            'description' => 'Post Doctor questinnaires',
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
                            'description' => 'add params (array [ ] )',
                            'required' => true,
                            'type' => 'add_doctor_questinnaires',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'Save Doctor questinnaires',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Save Doctor questinnaires',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],  
    ],
    'models' => [
        'add_doctor_questinnaires' => [
            'id' => 'add_doctor_questinnaires',
            'properties' => [
//                'reason_of_visit_id' => [
//                    'type' => 'string'
//                ],
//                'reason' => [
//                    'type' => 'string',
//                ],
            ]
        ],
    ],
    'apiVersion' => $config['apiVersion'],
    'swaggerVersion' => $config['swaggerVersion'],
]);
