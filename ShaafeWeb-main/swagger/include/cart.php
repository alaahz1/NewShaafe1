<?php

$config = require_once('config.php');
echo json_encode([
    'resourcePath' => '/cart',
    'basePath' => $config['basePath'],
    'apis' => [
            
        [
            'path' => '/cart',
            'description' => 'Cart list',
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
                            'name' => 'search',
                            'description' => "Search",
                            'required' => false,
                            'dataType' => 'string',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'page',
                            'description' => "Page",
                            'required' => true,
                            'dataType' => 'integer',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'page_size',
                            'description' => "Page Size",
                            'required' => true,
                            'dataType' => 'integer',
                            'paramType' => 'query'
                        ],
                        
                    ],
                    'summary' => 'Get list of cart',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Get list of cart',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/cart/detail/{id}',
            'description' => 'Cart Detail',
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
                            'description' => "Cart id",
                            'required' => true,
                            'dataType' => 'integer',
                            'paramType' => 'path'
                        ],
                        
                    ],
                    'summary' => 'Get cart detail',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Get cart detail',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/cart/request-cart-apointment',
            'description' => 'Book an appointment',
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
                            'type' => 'add_appointment',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'Book an appointment',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Book an appointment',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/cart/clinic-reason-list',
            'description' => 'Reason for visit list of clinic',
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
                    ],
                    'summary' => 'Clinic reason for visit list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Clinic reason for visit list',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/clinic-questionnaire/questionnaire-list',
            'description' => 'Questionnaire list of clinic',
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
                            'name' => 'clinic_id',
                            'paramType' => 'query',
                            'description' => 'Clinic id',
                            'required' => true,
                            'type' => 'integer',
                        ],
                    ],
                    'summary' => 'Questionnaire list of clinic',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Questionnaire list of clinic',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/cart-waiting-room-settings',
            'description' => 'Clinic waiting room settings',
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
                            'description' => "clinic id",
                            'required' => true,
                            'dataType' => 'integer',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'no_pagination',
                            'description' => "Always true",
                            'required' => true,
                            'dataType' => 'boolean',
                            'value' => 'true',                            
                            'paramType' => 'query'
                        ],
                        
                    ],
                    'summary' => 'Clinic waiting room settings',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Clinic waiting room settings',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/clinic-payment-info',
            'description' => 'Clinic payment information',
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
                        
                    ],
                    'summary' => 'Clinic payment information',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Clinic payment information',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/cart-appointment/accept-cart-request',
            'description' => 'Accept urgent care appointment by doctor',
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
                            'type' => 'accept_appointment',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'Book an appointment',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Book an appointment',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/cart-appointment/cart-entered-by',
            'description' => 'identify who enter in waiting room',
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
                            'description' => "Appointment id",
                            'required' => true,
                            'dataType' => 'integer',
                            'paramType' => 'query'
                        ],
                        
                    ],
                    'summary' => 'identify who enter in waiting room',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'identify who enter in waiting room',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],

    ],
    'models' => [
        'add_appointment' => [
            'id' => 'add_appointment',
            'properties' => [
                'appointment' => [
                    'type' => "appoint",
                ],
                'cart_id' => [
                    'type' => "integer",
                ],
                'reason' => [
                    'type' => 'string',
                ],
                'questionnaire' => [
                    'type' => 'question'
                ],
                'payment' => [
                    'type' => 'pay'
                ],
                'is_insurance' => [
                    'type' => 'string',
                    'description' => 'true/false'
                ]
            ]
        ],
        'appoint' => [
            'id' => 'appoint',
            'properties' => [
                'patient_id' => [
                    'type' => 'integer'
                ],
                'date' => [
                    'type' => 'string'
                ],
                'date_time' => [
                    'type' => 'string'
                ],
                'note' => [
                    'type' => 'string'
                ],
                'timezone' => [
                    'type' => 'string'
                ]
            ]
        ],
        'accept_appointment' => [
            'id' => 'accept_appointment',
            'properties' => [
                'appointment_id' => [
                    'type' => 'integer'
                ],
                'date' => [
                    'type' => 'string'
                ],
                'timezone' => [
                    'type' => 'string'
                ],
            ]
        ],
        'question' => [
            'id' => 'question',
            'properties' => [
                [
                    'type' => 'questdata'
                ],
                [
                    'type' => 'questdata'
                ],
                [
                    'type' => 'questdata'
                ],
            ]
        ],
        'pay' => [
            'id' => 'pay',
            'properties' => [
                'card' => [
                    'type' => 'card_detail'
                ],
            ]
        ],
        'questdata' => [
            'id' => 'questdata',
            'properties' => [
                'doctor_questionnaire_id' => [
                    'type' => 'integer'
                ],
                'answer' => [
                    'type' => 'string'
                ],
            ]
        ],
    ],
    'apiVersion' => $config['apiVersion'],
    'swaggerVersion' => $config['swaggerVersion'],
]);
