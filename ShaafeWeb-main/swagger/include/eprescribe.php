<?php

$config = require_once('config.php');
echo json_encode([
    'resourcePath' => '/login',
    'basePath' => $config['basePath'],
    'apis' => [        
        [
            'path' => '/eprescribe/add-patient-eazyscript-pharmacies',
            'description' => 'Add user in preffered pharmacy',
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
                            'name' => 'pharmacy_id',
                            'description' => "pharmacy id",
                            'required' => true,
                            'dataType' => 'integer',
                            'paramType' => 'query'
                        ], 
                    ],
                    'summary' => 'Add user in preffered pjharmacy',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Add user in preffered pjharmacy',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ], 
        [
            'path' => '/eprescribe/getall-eazyscript-pharmacies',
            'description' => 'Pharmacies List',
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
                            'description' => "patient_id",
                            'required' => false,
                            'dataType' => 'integer',                            
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'search',
                            'description' => "search",
                            'required' => false,
                            'dataType' => 'string',                            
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
                    ],
                    'summary' => 'Pharmacies List',
                    'httpMethod' => 'GET',
                    'nickname' => 'Pharmacies List',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ]
            ]
        ],
        [
            'path' => '/eprescribe/get-patient-eazyscript-pharmacies',
            'description' => 'Get patient pharmacies',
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
                    ],
                    'summary' => 'Get patient pharmacies',
                    'httpMethod' => 'GET',
                    'nickname' => 'Get patient pharmacies',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ]
            ]
        ],
        [
            'path' => '/eprescribe/remove-patient-eazyscript-pharmacies',
            'description' => 'Remove pharmacies',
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
                            'name' => 'pharmacy_id',
                            'description' => "pharmacy id",
                            'required' => true,
                            'dataType' => 'string',                            
                            'paramType' => 'query'
                        ],                        
                    ],
                    'summary' => 'Remove pharmacies',
                    'httpMethod' => 'GET',
                    'nickname' => 'Remove pharmacies',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ]
            ]
        ],
    ],
    'models' => [
        
    ],
    'apiVersion' => $config['apiVersion'],
    'swaggerVersion' => $config['swaggerVersion'],
]);
