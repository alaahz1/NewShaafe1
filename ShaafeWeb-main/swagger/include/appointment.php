<?php

$config = require_once('config.php');
echo json_encode([
    'resourcePath' => '/appointment',
    'basePath' => $config['basePath'],
    'apis' => [
        [
            'path' => '/appointment',
            'description' => 'Create patient appointment',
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
                    'summary' => 'add patient appointment',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'add patient appointment',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/appointment/update/{id}',
            'description' => 'reschedule patient appointment',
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
                            'description' => "appointment ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value'=>'id',
                            'paramType' => 'path'
                        ],
                        [
                            'name' => 'body',
                            'description' => 'add params',
                            'required' => true,
                            'type' => 'reschedule_appointment',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'reschedule patient appointment',
                    'httpMethod' => 'PUT',
                    'errorResponses' => [
                    ],
                    'nickname' => 'reschedule patient appointment',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/appointment/{id}',
            'description' => 'get Appointment by id',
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
                            'description' => "appointment ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ],
                    ],
                    'summary' => 'add patient appointment',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'add patient appointment',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/appointment/get-appointment',
            'description' => 'get Appointment by meeting code',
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
                            'name' => 'code',
                            'description' => "meeting code",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'get Appointment by meeting code',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'get Appointment by meeting code',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/appointment/status-update',
            'description' => 'accept and reject appointment',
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
                            'name' => 'appointment_id',
                            'dataType' => 'integer',
                            'required' => true,
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'status',
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'description' => '(accept,reject,cancelled,entered,admit)',
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'accept and reject appointment',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'acceptRejectAppointment',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/appointment/by-status/',
            'description' => 'get appointment list by status',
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
                            'name' => 'status',
                            'dataType' => 'string',
                            'required' => true,
                            'allowMultiple' => false,
                            'description' => '(accept,reject)',
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'get appointment list by status',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'acceptRejectAppointment',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/appointment/white-board-image',
            'description' => 'Upload white board image',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'imageFile',
                            'paramType' => 'form',
                            'description' => "Image",
                            'required' => false,
                            'dataType' => 'file',
                            'paramType' => 'form'
                        ],
                    ],
                    'summary' => 'Upload white board image',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Upload white board image',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/appointment/clinic-discharge-summary',
            'description' => 'Get clinic discharge summary list',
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
                            'description' => "Appointment ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value'=>'id',
                            'paramType' => 'query'
                        ],
                   
                    ],
                    
                    'summary' => 'Clinic discharge-summary list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Clinic discharge-summary list',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/appointment/discharge-file-info',
            'description' => 'get discharge file patient side by appointment id',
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
                            'description' => "appointment ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'is_pagination',
                            'description' => "Pagination (true or false)",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            //'value' => 'id',
                            'defaultValue' => 'false',
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'get discharge file patient side',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'get discharge file patient side',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/appointment/report',
            'description' => 'Appointment Report',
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
                            'name' => 'patient_id',
                            'description' => "Patient ID",
                            'required' => false,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'Patient Id',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'clinic_id',
                            'description' => "Clinic ID",
                            'required' => false,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'Clinic Id',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'doctor_id',
                            'description' => "Doctor ID",
                            'required' => false,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'Doctor Id',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'reason_for_visit',
                            'description' => "Reason for Visit",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'value' => 'Reason for visit',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'mode',
                            'description' => "Mode",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'value' => 'Mode',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'appointment_status',
                            'description' => "Appointment Status",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'value' => 'Appointment Status',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'from_date',
                            'description' => "From Date",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'value' => 'From Date',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'to_date',
                            'description' => "To Date",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'value' => 'To Date',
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
                    'summary' => 'Appointment Report List',
                    'httpMethod' => 'GET',
                    'nickname' => 'ReportList',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ]
            ]
        ],
        [
            'path' => '/appointment/report-csv',
            'description' => 'Appointment Report CSV Download',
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
                            'name' => 'patient_id',
                            'description' => "Patient ID",
                            'required' => false,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'Patient Id',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'clinic_id',
                            'description' => "Clinic ID",
                            'required' => false,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'Clinic Id',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'doctor_id',
                            'description' => "Doctor ID",
                            'required' => false,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'Doctor Id',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'reason_for_visit',
                            'description' => "Reason for Visit",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'value' => 'Reason for visit',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'mode',
                            'description' => "Mode",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'value' => 'Mode',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'appointment_status',
                            'description' => "Appointment Status",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'value' => 'Appointment Status',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'from_date',
                            'description' => "From Date",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'value' => 'From Date',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'to_date',
                            'description' => "To Date",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'value' => 'To Date',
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
                    'summary' => 'Appointment Report List',
                    'httpMethod' => 'GET',
                    'nickname' => 'Report List',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ]
            ]
        ],
        [
            'path' => '/appointment/instant-booking',
            'description' => 'Create patient Instant appointment',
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
                            'type' => 'add_instant_appointment',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'add patient appointment',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'add patient instant appointment',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/appointment/verify-insurance',
            'description' => 'verify patient insurance detail',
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
                            'type' => 'insurance_detail',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'verify patient insurance detail',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'verify patient insurance detail',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/appointment/add-disposition',
            'description' => 'Add disposition',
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
                            'name' => 'body',
                            'description' => 'add params',
                            'required' => true,
                            'type' => 'add_disposition',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'Add disposition',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Add disposition',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/appointment/appointment-stats',
            'description' => 'get Appointment stats of given datetime to end of the day',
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
                            'name' => 'from_datetime',
                            'description' => "From date time (2018-09-13 13:00:00)",
                            'required' => true,
                            'dataType' => 'string',
                            'value' => '2018-09-13 13:00:00',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'timezone',
                            'description' => "timezone (Asia/Kolkata)",
                            'required' => true,
                            'dataType' => 'string',
                            'value' => 'Asia/Kolkata',
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'get Appointment stats of given datetime to end of the day',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Appointment stats',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        
        [
            'path' => '/appointment/clinic-discharge-summary',
            'description' => 'Create patient appointment',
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
                            'description' => 'appointment id',
                            'required' => true,
                            'type' => 'integer', 
                            'paramType' => 'query',
                        ],
                    ],
                    'summary' => 'Get appointment discharge summary',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Get appointment discharge summary',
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
        'insurance_detail' =>[
            'id' => 'insurance_detail',
            'properties' => [
                'doctor_id' => [
                    'type' => 'integer'
                ],
                'patient_id' => [
                    'type' => 'integer'
                ],
            ],
        ],
        'reschedule_appointment' => [
            'id' => 'reschedule_appointment',
            'properties' => [
                'appointment' => [
                    'type' => "appoint",
                ],
                'reason' => [
                    'type' => 'string',
                ]
            ]
        ],
        'add_instant_appointment' => [
            'id' => 'add_appointment',
            'properties' => [
                'appointment' => [
                    'type' => "instant_appoint",
                ],
                'reason' => [
                    'type' => 'string',
                ],
                'questionnaire' => [
                    'type' => 'instant_question'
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
                'doctor_id' => [
                    'type' => 'integer'
                ],
                'patient_id' => [
                    'type' => 'integer'
                ],
                'date' => [
                    'type' => 'string'
                ],
                'start_time' => [
                    'type' => 'string'
                ],
                'end_time' => [
                    'type' => 'string'
                ],
                'mode' => [
                    'type' => 'string'
                ],
                'doctor_schedule_id' => [
                    'type' => 'integer'
                ],
                'timezone' => [
                    'type' => 'string'
                ]
            ]
        ],
        'instant_appoint' => [
            'id' => 'appoint',
            'properties' => [
                'doctor_id' => [
                    'type' => 'integer'
                ],
                'patient_id' => [
                    'type' => 'integer'
                ],
                'date_time' => [
                    'type' => 'string',
                    'description' => 'YYYY-MM-DD HH:mm:ss',
                ],
                'mode' => [
                    'type' => 'string'
                ],
                'timezone' => [
                    'type' => 'string'
                ]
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
        'instant_question' => [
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
        'pay' => [
            'id' => 'pay',
            'properties' => [
                'amount' => [
                    'type' => 'integer'
                ],
                'token' => [
                    'type' => 'string'
                ],
                'card' => [
                    'type' => 'card_detail'
                ],
            ]
        ],
        'card_detail' => [
            'id' => 'card_detail',
            'properties' => [
                'card_cvv_number' => [
                    'type' => 'string'
                ],
                'card_month' => [
                    'type' => 'string'
                ],
                'card_name' => [
                    'type' => 'string'
                ],
                'card_number' => [
                    'type' => 'string'
                ],
                'card_year' => [
                    'type' => 'string'
                ],
                'cvv_number' => [
                    'type' => 'string'
                ],
                'month' => [
                    'type' => 'string'
                ],
                'year' => [
                    'type' => 'string'
                ],
            ]
        ],
        'add_disposition' => [
            'id' => 'add_disposition',
            'properties' => [
                'appointment_id' => [
                    'type' => 'integer'
                ],
                'disposition' => [
                    'type' => 'string'
                ],
            ]
        ],
    ],
    'apiVersion' => $config['apiVersion'],
    'swaggerVersion' => $config['swaggerVersion'],
]);
