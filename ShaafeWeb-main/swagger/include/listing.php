<?php

$config = require_once('config.php');
echo json_encode([
    'resourcePath' => '/list',
    'basePath' => $config['basePath'],
    'apis' => [
        
        [
            'path' => '/list/country',
            'description' => 'country List',
            'operations' => [
                [
                    'parameters' => [
                    ],
                    'summary' => 'Login User',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Country',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],

        [
            'path' => '/list/country-code-list',
            'description' => 'country code List',
            'operations' => [
                [
                    'parameters' => [
                    ],
                    'summary' => 'Country Code List',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Country',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],

        [
            'path' => '/list/states/{id}',
            'description' => 'State List',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'id',
                            'description' => "notification id",
                            'dataType' => 'string',
                            'required' => true,
                            'paramType' => 'path'
                        ]
                    ],
                    'summary' => 'State List',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'State',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/list/privileges',
            'description' => 'privileges List',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'type',
                            'description' => 'privileges Type',
                            'required' => true,
                            'dataType' => 'string',
                            'paramType' => 'query'
                        ]                  
                        
                        
                        
                        
                        
                    ],
                    'summary' => 'Privileges',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Privileges',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/list/clinic',
            'description' => 'Get active clinic list',
            'operations' => [
                [
                    'parameters' => [
                    ],
                    'summary' => 'clinic list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'clinicList',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],                         
        [
            'path' => '/list/speciality',
            'description' => 'Get active clinic list',
            'operations' => [
                [
                    'parameters' => [
                    ],
                    'summary' => 'speciality list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'specialty List',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/list/user-log',
            'description' => 'user log List',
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
                        ],
                    'summary' => 'user log List',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'State',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/list/licence-states-api/{id}',
            'description' => 'states api',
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
                                    'name' => 'id',
                                    'description' => "system generated clinic_id",
                                    'required' => true,
                                    'dataType' => 'integer',
                                    'allowMultiple' => false,
                                    'value' => 'id',
                                    'paramType' => 'path'
                                ],
                                [
                                    'name' => 'country_id',
                                    'description' => "generated country_id",
                                    'required' => true,
                                    'dataType' => 'integer',
                                    'allowMultiple' => false,
                                    'value' => 'id',
                                    'paramType' => 'query'
                                ],
                        ],
                    'summary' => 'States Api',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'States Api',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/list/licence-countries/{id}',
            'description' => 'country api',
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
                                    'name' => 'id',
                                    'description' => "system generated clinic_id",
                                    'required' => true,
                                    'dataType' => 'integer',
                                    'allowMultiple' => false,
                                    'value' => 'id',
                                    'paramType' => 'path'
                                ],
                        ],
                    'summary' => 'country Api',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Country Api',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/list/doctors-specialities-api/{id}',
            'description' => 'specialities api',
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
                                    'name' => 'id',
                                    'description' => "system generated clinic_id ",
                                    'required' => true,
                                    'dataType' => 'integer',
                                    'allowMultiple' => false,
                                    'value' => 'id',
                                    'paramType' => 'path'
                                ],
                        ],
                    'summary' => 'specialities api',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'specialities api',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/list/questionnaire',
            'description' => 'Get questionnaire List',
            'operations' => [
                [
                    'parameters' => [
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
            'path' => '/list/clinic-priviliges',
            'description' => 'specialities api',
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
                                    'name' => 'patient_id',
                                    'description' => "system generated patient_id ",
                                    'required' => true,
                                    'dataType' => 'integer',
                                    'allowMultiple' => false,
                                    'value' => 'id',
                                    'paramType' => 'query'
                                ],
                        ],
                    'summary' => 'specialities api',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'specialities api',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/list/languages',
            'description' => 'Get languages List',
            'operations' => [
                [
                    'parameters' => [
                    ],
                    'summary' => 'languages list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'languages',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/list/language-list',
            'description' => 'Language List',
            'operations' => [
                [
                    'parameters' => [
                    ],
                    'summary' => 'Language List',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Language',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/list/city-list',
            'description' => 'City List',
            'operations' => [
                [
                    'parameters' => [
                    ],
                    'summary' => 'City List',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'City',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/list/radioloies',
            'description' => 'Get radioloies List',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'language',
                            'paramType' => 'header',
                            'description' => 'language code',
                            'required' => false,
                            'type' => 'string',                            
                        ],
                    ],
                    'summary' => 'radioloies list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'radioloies',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/list/lab-test',
            'description' => 'Get Lab Test List',
            'operations' => [
                [
                    'parameters' => [
                         [
                            'name' => 'language',
                            'paramType' => 'header',
                            'description' => 'language code',
                            'required' => false,
                            'type' => 'string',                            
                        ],
                    ],
                    'summary' => 'Lab test list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'lab test',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/list/icd-codes',
            'description' => 'Icd codes List',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'search',
                            'paramType' => 'header',
                            'description' => 'language code',
                            'required' => false,
                            'type' => 'string',                            
                        ],
                    ],
                    'summary' => 'Icd codes List',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Country',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
    ],
    'models' => [
//         'login'=>[
//            'id' => 'login',
//            'properties' => [
//                'device_id'=>['type'=>'string'],
//                'device_type'=>['type'=>'string'],
//                'certification_type'=>['type'=>'string'],
//                'email'=>['type'=>'string'],
//                'password'=>['type'=>'string'],
//            ]
//        ],
        
    ],
    'apiVersion' => $config['apiVersion'],
    'swaggerVersion' => $config['swaggerVersion'],
]);
