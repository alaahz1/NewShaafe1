<?php

$config = require_once('config.php');
echo json_encode([
    'resourcePath' => '/clinic',
    'basePath' => $config['basePath'],
    'apis' => [

        [
            'path' => '/clinic',
            'description' => 'Add Clinic',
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
                            'name' => 'profile_picture',
                            'paramType' => 'form',
                            'required' => false,
                            'type' => 'file',
                        ],
                        [
                            'name' => 'username',
                            'description' => "usernme",
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'email',
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'clinic_name',
                            'description' => "clinic name",
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'contact_name',
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'phone_number',
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'street',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'country_id',
                            'dataType' => 'integer',
                             'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'state_id',
                            'dataType' => 'integer',
                             'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'city',
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'zipcode',
                            'dataType' => 'integer',
                             'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'clinic_id',
                            'dataType' => 'integer',
                             'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'number_of_doctors',
                            'dataType' => 'integer',
                             'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'doctor_privileges',
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'patient_privileges',
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'logo',
                            'paramType' => 'form',
                            'required' => false,
                            'type' => 'file',
                        ],
//                        [
//                            'name' => 'device_id',
//                            'dataType' => 'string',
//                            'required' => true,
//                            'allowMultiple' => false,
//                            'paramType' => 'form'
//                        ],
//                        [
//                            'name' => 'device_type',
//                            'dataType' => 'string',
//                            'required' => true,
//                            'allowMultiple' => false,
//                            'paramType' => 'form'
//                        ],
                    ],
                    'summary' => 'create clinic',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'clinic',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
         [
            'path' => '/clinic/update/{id}',
            'description' => 'Add Clinic',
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
                            'description' => "Clinic ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value'=>'id',
                            'paramType' => 'path'
                        ],
                        [
                            'name' => 'imageFiles',
                            'paramType' => 'form',
                            'required' => false,
                            'type' => 'file',
                        ],
                        [
                            'name' => 'username',
                            'description' => "usernme",
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'email',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'clinic_name',
                            'description' => "clinic name",
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'contact_name',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'phone_number',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'street',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'country_id',
                            'dataType' => 'integer',
                             'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'state_id',
                            'dataType' => 'integer',
                             'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'city',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'zipcode',
                            'dataType' => 'integer',
                             'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'clinic_id',
                            'dataType' => 'integer',
                             'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'number_of_doctors',
                            'dataType' => 'integer',
                             'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'doctor_privileges',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'patient_privileges',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'fees',
                            'dataType' => 'float',
                             'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'logo',
                            'paramType' => 'form',
                            'required' => false,
                            'type' => 'file',
                        ],
//                        [
//                            'name' => 'device_id',
//                            'dataType' => 'string',
//                            'required' => true,
//                            'allowMultiple' => false,
//                            'paramType' => 'form'
//                        ],
//                        [
//                            'name' => 'device_type',
//                            'dataType' => 'string',
//                            'required' => true,
//                            'allowMultiple' => false,
//                            'paramType' => 'form'
//                        ],
                    ],
                    'summary' => 'Update clinic',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'clinic',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/clinic',
            'description' => 'Clinic List',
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
                            'description' => "search",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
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
                        [
                            'name' => "expand",
                            'defaultValue' => "user,address,privileges",
                            'paramType' => "query",
                            //'description' => "fields you want in response user and user_profile",
                            'dataType' => "string",
                        ],
                    ],
                    'summary' => 'Clinic List',
                    'httpMethod' => 'GET',
                    'nickname' => 'ClinicList',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ]
            ]
        ],
         
        [
            'path' => '/clinic/{id}',
            'description' => 'Delete patient',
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
                            'description' => "Clinic ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ],
                    ],
                    'summary' => 'Patients delete',
                    'httpMethod' => 'DELETE',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Patients list',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/clinic/{id}',
            'description' => 'View clinic',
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
                            'description' => "clinic ID",
                            'required' => false,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ],
                        [

                            'name' => "expand",
                            'defaultValue' => "user,address,privileges",
                            'paramType' => "query",
                            'description' => "fields you want in response user and user_profile",
                            'dataType' => "string",
                        ],
                    ],
                    'summary' => 'clinic view',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'clinic view',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/clinic/doctor-schedule',
            'description' => 'Get all schedule list of selected doctor',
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
                            'name' => 'date',
                            'dataType' => 'string',
                            'required' => true,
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
                    'summary' => 'schedule list',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'schedulelist',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/clinic/doctor-schedule-appointment',
            'description' => 'Get all appointment list of selected schedule',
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
                            'name' => 'schedule_id',
                            'dataType' => 'integer',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'date',
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                       [
                            'name' => "expand",
                            'defaultValue' => "patient",
                            'paramType' => "query",
                            //'description' => "fields you want in response user and user_profile",
                            'dataType' => "string",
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
                    'summary' => 'appointment list of selected slot',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'appointmentList',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/clinic/{id}/patient-list',
            'description' => 'Get Patient List',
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
                            'description' => "Clinic ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value'=>'id',
                            'paramType' => 'path'
                        ],
                        [
                            'name' => "expand",
                            'defaultValue' => "user",
                            'paramType' => "query",
                            'description' => "",
                            'dataType' => "string",
                        ],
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
        [
            'path' => '/clinic/review-status',
            'description' => 'Change review status for doctors',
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
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'is_reviewed',
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'query',
                             'description' => "0/1 (1 for disabled and 0 for enabled)",
                        ],
                    ],
                    'summary' => 'Change review status for doctors',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'reviewStatus',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/clinic/is-reviewed/{id}',
            'description' => 'View clinic review and rating settings',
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
                            'description' => "clinic ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ],
                    ],
                    'summary' => 'View clinic review and rating settings',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'clinic settings',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/clinic/clinic-payment-method/{id}',
            'description' => 'get clinic clinic payment method',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'id',
                            'description' => "System Generated Clinic ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ],
                    ],
                    'summary' => 'get clinic payment method',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'clinic payment method',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
    ],
    'models' => [
        'add_client' => [
            'properties' => [
                'username' => ['type' => 'string'],
                'email' => ['type' => 'string'],
                'clinic_name' => ['type' => 'string'],
                'password' => ['type' => 'string'],
                'confirm_password' => ['type' => 'string'],
                'contact_name' => ['type' => 'string'],
                'phone_number' => ['type' => 'string'],
                'street' => ['type' => 'string'],
                'country_id' => ['type' => 'integer'],
                'state_id' => ['type' => 'integer'],
                'city' => ['type' => 'string'],
                'zipcode' => ['type' => 'integer'],
                'clinic_id' => ['type' => 'integer'],
                'number_of_doctors' => ['type' => 'integer'],
                'logo' => ['type' => 'string']
            ],
        ],
    ],
    'apiVersion' => $config['apiVersion'],
    'swaggerVersion' => $config['swaggerVersion'],
]);
