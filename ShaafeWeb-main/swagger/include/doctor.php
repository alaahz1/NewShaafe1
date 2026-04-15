<?php

$config = require_once('config.php');
echo json_encode([
    'resourcePath' => '/doctor',
    'basePath' => $config['basePath'],
    'apis' => [
        [
            'path' => '/doctor',
            'description' => 'Add Doctor',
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
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'username',
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'first_name',
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'last_name',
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
                            'name' => 'date_of_birth',
                            'description' => "yyyy-mm-dd",
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'gender',
                            'description' => "M/F",
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'country_code',
                            'paramType' => 'form',
                            'description' => 'country code',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'phone_number',
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'alt_country_code',
                            'paramType' => 'form',
                            'description' => 'country code',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'alternate_number',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'title',
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'medical_school',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'website',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'residency',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'fellowship',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'speciality_id',
                            'dataType' => 'integer',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'degree',
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'npi_number',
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
                            'name' => 'zipcode',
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
                            'name' => 'profile_picture',
                            'paramType' => 'form',
                            'required' => false,
                            'type' => 'file',
                        ],
                        [
                            'name' => 'mode_of_appointment',
                            'description' => 'clinic,video,phone',
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            //'value'=>'clinic,video,phone',
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'payment_mode',
                            'description' => 'paid/free',
                            'dataType' => 'integer',
                            'required' => true,
                            'allowMultiple' => false,
                            //'value'=>'paid/free',
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'update_questionnaire',
                            'description' => 'yes/no',
                            'dataType' => 'integer',
                            'required' => true,
                            'allowMultiple' => false,
                            //'value'=>'yes/no',
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'reason_for_visit',
                            'description' => 'yes/no',
                            'dataType' => 'integer',
                            'required' => true,
                            'allowMultiple' => false,
                            // 'value'=>'yes/no',
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'clinic_id',
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
//                              [
//                                   'name' => 'device_id',
//                                   'dataType' => 'string',
//                                   'required' => true,                                   
//                                   'allowMultiple' => false,
//                                   'paramType' => 'form'
//                               ],
//                                [
//                                   'name' => 'device_type',
//                                   'dataType' => 'string',
//                                   'required' => true,                                   
//                                   'allowMultiple' => false,
//                                   'paramType' => 'form'
//                               ],
//                     
                    ],
                    'summary' => 'create doctor',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'doctor',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor',
            'description' => 'Get doctor list',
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
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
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
                            'name' => 'speciality_id',
                            'description' => "search",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'country_id',
                            'description' => "search",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'state_id',
                            'description' => "search",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'sort_by',
                            'description' => "low_to_high / high_to_low",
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
                            'name' => 'expand',
                            'description' => "page",
                            'defaultValue' => "user,address,license,clinic,speciality",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'value' => 'user',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'clinic_id',
                            'description' => "clinic system generated id",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'doctor list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'doctorList',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/update-online-status',
            'description' => 'update online status',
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
                            'name' => 'status',
                            'description' => "status 0/1 : 0 for offline and 1 online",
                            'required' => false,
                            'dataType' => 'ineger',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ]
                    ],
                    'summary' => 'update online status',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'update online status',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/{id}',
            'description' => 'Delete doctor',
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
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'id',
                            'description' => "Doctor ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ],
                    ],
                    'summary' => 'Doctor delete',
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
            'path' => '/doctor/{id}',
            'description' => 'View doctor',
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
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'id',
                            'description' => "doctor ID",
                            'required' => false,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ],
                        [

                            'name' => "expand",
                            'defaultValue' => "user,address,clinic,license,speciality",
                            'paramType' => "query",
                            'description' => "fields you want in response user and user_profile",
                            'dataType' => "string",
                        ],
                    ],
                    'summary' => 'doctor view',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'doctor view',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/update/{id}',
            'description' => 'Update doctor',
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
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'id',
                            'description' => "doctor ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ],
                        [
                            'name' => 'first_name',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'last_name',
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
                            'name' => 'date_of_birth',
                            'description' => "date of birth",
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'gender',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'country_code',
                            'paramType' => 'form',
                            'description' => 'country code',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'phone_number',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'alt_country_code',
                            'paramType' => 'form',
                            'description' => 'country code',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'alternate_number',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'title',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'medical_school',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'website',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'residency',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'fellowship',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'speciality_id',
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'degree',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'npi_number',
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
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'state_id',
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'zipcode',
                            'dataType' => 'integer',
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
                            'name' => 'logo',
                            'paramType' => 'form',
                            'required' => false,
                            'type' => 'file',
                        ],
                        [
                            'name' => 'mode_of_appointment',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'payment_mode',
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'fees',
                            'dataType' => 'float',
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'update_questionnaire',
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'reason_for_visit',
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'clinic_id',
                            'dataType' => 'string',
                            'required' => false,
                            'allowMultiple' => false,
                            'paramType' => 'form'
                        ],
                    ],
                    'summary' => 'Save Doctor',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Update Doctor',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/clinic-list',
            'description' => 'get clinic list of selected doctor',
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
                        ]
                    ],
                    'summary' => 'clinic list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'clinic list',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/clinic-list-api',
            'description' => 'get clinic list of selected doctor',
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
                        ]
                    ],
                    'summary' => 'clinic list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'clinic list',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/make-favorite',
            'description' => 'Add a doctor in favorite list',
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
                            'name' => 'doctor_id',
                            'paramType' => 'query',
                            'description' => 'Doctor id',
                            'required' => true,
                            'type' => 'integer',
                        ],
                        [
                            'name' => 'patient_id',
                            'paramType' => 'query',
                            'description' => 'Patient',
                            'required' => true,
                            'type' => 'integer',
                        ]
                    ],
                    'summary' => 'Add a doctor in a favorite list',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Add a doctor in a favorite list',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
//        [
//            'path' => '/doctor/active-days/{id}',
//            'description' => 'View doctor',
//            'operations' => [
//                [
//                    'parameters' => [
//                        [
//                            'name' => 'access-token',
//                            'paramType' => 'header',
//                            'description' => 'Authentication Token',
//                            'required' => true,
//                            'type' => 'string',
//                            'format' => 'int64'
//                        ],
//                        [
//                            'name' => 'id',
//                            'description' => "Clinic ID",
//                            'required' => false,
//                            'dataType' => 'integer',
//                            'allowMultiple' => false,
//                            'value' => 'id',
//                            'paramType' => 'path'
//                        ],
//                        
//                    ],
//                    'summary' => 'active days',
//                    'httpMethod' => 'GET',
//                    'errorResponses' => [
//                    ],
//                    'nickname' => 'active days',
//                    "consumes" => [
//                        "application/json",
//                        "application/xml"
//                    ],
//                ],
//            ]
//        ],
        [
            'path' => '/doctor/active-days/{id}',
            'description' => 'View doctor',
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
                            'required' => false,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ],
                    ],
                    'summary' => 'active days',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'active days',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [

            'path' => '/doctor/upload-csv',
            'description' => 'upload-csv',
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
                            'name' => 'csv_file',
                            'paramType' => 'form',
                            'required' => false,
                            'type' => 'file',
                        ],
                    ],
                    'summary' => 'upload doctors via csv',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'upload doctors',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/waiting-room-settings',
            'description' => 'Get waiting-room-settings list',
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
                        ]
                    ],
                    'summary' => 'waiting-room-settings list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'waitingRoomSettingsList',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/delete-waiting-room-file/{id}',
            'description' => 'Delete doctor',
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
                            'description' => "file ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ],
                    ],
                    'summary' => 'file delete',
                    'httpMethod' => 'DELETE',
                    'errorResponses' => [
                    ],
                    'nickname' => 'fileDelete',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/upload-waiting-room-file',
            'description' => 'upload-waiting-room-file',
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
                            'name' => 'file_name',
                            'paramType' => 'form',
                            'required' => false,
                            'type' => 'file',
                        ],
                    ],
                    'summary' => 'upload-waiting-room-file',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'upload-waiting-room-file',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/{id}/reason-of-visit',
            'description' => 'Get reason List',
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
                            'name' => 'language',
                            'description' => "Should be (hi,en,az or ru)",
                            'required' => false,
                            'dataType' => 'string',
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'id',
                            'description' => "Doctor ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ],
                        [

                            'name' => "expand",
                            'defaultValue' => "reason",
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
            'path' => '/doctor/{id}/questionnaire-list',
            'description' => 'Get questionnaire List',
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
                            'description' => "Doctor ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ]
                    ],
                    'summary' => 'questionnaire list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'questionnaire',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/past-appointments',
            'description' => 'Past Appointments',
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
                            'name' => 'date',
                            'paramType' => 'query',
                            'description' => '2016-08-22',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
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
                    'summary' => 'Past Appointments',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Past Appointments',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/appointments-by-month',
            'description' => 'Appointments by month',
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
                            'name' => 'from_date',
                            'paramType' => 'query',
                            'description' => '2016-08-22',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'to_date',
                            'paramType' => 'query',
                            'description' => '2016-08-22',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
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
                    'summary' => 'Appointments by month',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Appointments by month',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/appointments-by-date',
            'description' => 'Appointments by date',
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
                            'name' => 'date',
                            'paramType' => 'query',
                            'description' => '2016-08-22',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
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

                            'name' => "expand",
                            'defaultValue' => "patient",
                            'paramType' => "query",
                            'description' => "",
                            'dataType' => "string",
                        ],
                    ],
                    'summary' => 'Appointments by month',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Appointments by month',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/{id}/review-ratinges',
            'description' => 'Doctor review ratings',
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
                            'description' => "Doctor ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ],
                        [

                            'name' => "expand",
                            'defaultValue' => "patient",
                            'paramType' => "query",
                            'description' => "",
                            'dataType' => "string",
                        ],
                        [

                            'name' => "page",
                            'defaultValue' => "1",
                            'paramType' => "query",
                            'description' => "",
                            'dataType' => "string",
                        ],
                    ],
                    'summary' => 'Doctor review ratings',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'reviewratings',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/pending-appointments',
            'description' => 'All pending Appointments',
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
                            'name' => 'date',
                            'paramType' => 'query',
                            'description' => 'Format Y-m-d H:i:s',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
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
                            'name' => 'expand',
                            'description' => "doctor,speciality,doctorreviews,address",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            //'value' => 'doctor,speciality,doctorreviews,address',
                            'defaultValue' => "doctor,speciality,doctorreviews,address",
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'All pending Appointments',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'All pending Appointments',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/other-appointments',
            'description' => 'other Appointments',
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
                            'name' => 'timezone',
                            'paramType' => 'query',
                            'description' => 'For example Asia/Calcutta',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'expand',
                            'description' => "doctor,speciality,doctorreviews,address",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            //'value' => 'doctor,speciality,doctorreviews,address',
                            'defaultValue' => "doctor,speciality,doctorreviews,address",
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'Other (except pending) appointments',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Other (except pending) appointments',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/accept-appointments-by-date',
            'description' => 'Appointments by date',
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
                            'name' => 'date',
                            'paramType' => 'query',
                            'description' => 'Format Y-m-d H:i:s',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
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

                            'name' => "expand",
                            'defaultValue' => "patient",
                            'paramType' => "query",
                            'description' => "",
                            'dataType' => "string",
                        ],
                    ],
                    'summary' => 'Accepted appointments by date',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Accepted appointments by date',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/titles',
            'description' => 'Doctor Title List',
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
                            'name' => 'language',
                            'description' => "language (should be en,az,ru or hi)",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                    ],
                    'summary' => 'Doctor Title List',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Doctor Title List',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/degrees',
            'description' => 'Doctor Degrees List',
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
                            'name' => 'language',
                            'description' => "language (should be en,az,ru or hi)",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                    ],
                    'summary' => 'Doctor Degrees List',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Doctor Degrees List',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/pending-appointment-count',
            'description' => 'Get pending appointment count',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Doctor Authentication Token',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'timezone',
                            'description' => "timezone (Asia/Kolkata)",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'date_time',
                            'description' => "date time should be (Y-m-d H:i:s)",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ]
                    ],
                    'summary' => 'Get pending appointment count',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Get pending appointment count',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/cart-appointment/get-doctor-cart-apmt',
            'description' => 'Get doctor urgent care appointment',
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
                            'name' => 'status',
                            'description' => "Status",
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
                        ]
                    ],
                    'summary' => 'Get doctor urgent care appointment',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Get doctor urgent care appointment',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/message-permission',
            'description' => 'Check messagging permission',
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
                    'summary' => 'Check messagging permission',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Check messagging permission of patient',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/prescription/add-prescription',
            'description' => 'Add Prescription',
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
                            'description' => 'Add Prescription',
                            'required' => true,
                            'type' => 'prescriptionModel',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'Add Prescription',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Add Prescription',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/upload-signature',
            'description' => 'Add Prescription',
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
                            'name' => 'filename',
                            'paramType' => 'form',
                            'required' => false,
                            'type' => 'file',
                        ],
                    ],
                    'summary' => 'Upload Signature',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Upload Signature',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/prescription/get-prescription',
            'description' => 'Get Prescription',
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
                            'name' => 'appointment_id',
                            'description' => 'Appointment id',
                            'required' => true,
                            'type' => 'integer',
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'Get prescription detail',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Get prescription detail',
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
            ]
        ],
        'prescriptionModel' => [             
            'properties' => [
                'appointment_id' => ['type' => 'string'],
                'disposition' => ['type' => 'string'],               
                'icd_code'=>['type'=>'array'],
                'other_icd_code'=>['type'=>'string'],
                'labTest'=>['type'=>'array'],
                'other_lab_test'=>['type'=>'string'],
                'radiology'=>['type'=>'array'],
                'other_radiology'=>['type'=>'string'],
                'medicine' => [
                    'type' => "medicines"
                ],
            ]
        ],
        'medicines'=>[             
            'properties'=>[
                'name'=>['type' => 'string'],
                'dose'=>['type' => 'string'],
                'route'=>['type' => 'string'],
                'dispense'=>['type' => 'string'],
                'refill'=>['type' => 'string'],
                'validity'=>['type' => 'string'],
                'frequency'=>['type' => 'string'],
                'form'=>['type' => 'string'],
            ]
        ]
    ],
    'apiVersion' => $config['apiVersion'],
    'swaggerVersion' => $config['swaggerVersion'],
]);
