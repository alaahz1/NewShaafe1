<?php

$config = require_once('config.php');
echo json_encode([
    'resourcePath' => '/login',
    'basePath' => $config['basePath'],
    'apis' => [
        
        [
            'path' => '/login',
            'description' => 'Login User',
            'operations' => [
                [
                    'parameters' => [
                        
                        [
                            'name' => 'body',
                            'description' => 'Login User',
                            'required' => false,
                            'type' => 'login',
                            'paramType' => 'body'
                        ],
                         
                    ],
                    'summary' => 'Login User',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Login User',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/login/plessen',
            'description' => 'Login User',
            'operations' => [
                [
                    'parameters' => [
                        
                        [
                            'name' => 'body',
                            'description' => 'Login User',
                            'required' => false,
                            'type' => 'login',
                            'paramType' => 'body'
                        ],
                         
                    ],
                    'summary' => 'Login User',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Login User',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/account/update-version',
            'description' => 'Login User',
            'operations' => [
                [
                    'parameters' => [
                        
                        [
                            'name' => 'body',
                            'description' => 'Login User',
                            'required' => false,
                            'type' => 'login',
                            'paramType' => 'body'
                        ],
                         
                    ],
                    'summary' => 'Login User',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Login User',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/account/webrtc-detail',
            'description' => 'Get Version Detail',
            'operations' => [
                [
                    'parameters' => [
                    ],
                    'summary' => 'Get Version Detail',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Version',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/login/peak',
            'description' => 'Login User',
            'operations' => [
                [
                    'parameters' => [
                        
                        [
                            'name' => 'body',
                            'description' => 'Login User',
                            'required' => false,
                            'type' => 'login',
                            'paramType' => 'body'
                        ],
                         
                    ],
                    'summary' => 'Login User',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Login User',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/login/telemed',
            'description' => 'Login User',
            'operations' => [
                [
                    'parameters' => [
                        
                        [
                            'name' => 'body',
                            'description' => 'Login User',
                            'required' => false,
                            'type' => 'login',
                            'paramType' => 'body'
                        ],
                         
                    ],
                    'summary' => 'Login User',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Login User',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/login/vetnow',
            'description' => 'Login User',
            'operations' => [
                [
                    'parameters' => [                        
                        [
                            'name' => 'body',
                            'description' => 'Login User',
                            'required' => false,
                            'type' => 'login',
                            'paramType' => 'body'
                        ],
                         
                    ],
                    'summary' => 'Login User',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Login User',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/login/careclick',
            'description' => 'Login User',
            'operations' => [
                [
                    'parameters' => [                        
                        [
                            'name' => 'body',
                            'description' => 'Login User',
                            'required' => false,
                            'type' => 'login',
                            'paramType' => 'body'
                        ],
                         
                    ],
                    'summary' => 'Login User',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Login User',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/login/ida',
            'description' => 'Login User',
            'operations' => [
                [
                    'parameters' => [                        
                        [
                            'name' => 'body',
                            'description' => 'Login User',
                            'required' => false,
                            'type' => 'login',
                            'paramType' => 'body'
                        ],
                         
                    ],
                    'summary' => 'Login User',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Login User',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/login/oncallmed',
            'description' => 'Login User',
            'operations' => [
                [
                    'parameters' => [                        
                        [
                            'name' => 'body',
                            'description' => 'Login User',
                            'required' => false,
                            'type' => 'login',
                            'paramType' => 'body'
                        ],
                         
                    ],
                    'summary' => 'Login User',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Login User',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/login/medicus',
            'description' => 'Login User',
            'operations' => [
                [
                    'parameters' => [                        
                        [
                            'name' => 'body',
                            'description' => 'Login User',
                            'required' => false,
                            'type' => 'login',
                            'paramType' => 'body'
                        ],
                         
                    ],
                    'summary' => 'Login User',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Login User',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/login/ezaccess',
            'description' => 'Login User',
            'operations' => [
                [
                    'parameters' => [                        
                        [
                            'name' => 'body',
                            'description' => 'Login User',
                            'required' => false,
                            'type' => 'login',
                            'paramType' => 'body'
                        ],
                         
                    ],
                    'summary' => 'Login User',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Login User',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/login/rightway',
            'description' => 'Login User',
            'operations' => [
                [
                    'parameters' => [                        
                        [
                            'name' => 'body',
                            'description' => 'Login User',
                            'required' => false,
                            'type' => 'login',
                            'paramType' => 'body'
                        ],
                         
                    ],
                    'summary' => 'Login User',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Login User',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/login/texasvein',
            'description' => 'Login User',
            'operations' => [
                [
                    'parameters' => [
                        
                        [
                            'name' => 'body',
                            'description' => 'Login User',
                            'required' => false,
                            'type' => 'login',
                            'paramType' => 'body'
                        ],
                         
                    ],
                    'summary' => 'Login User',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Login User',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/login/medico',
            'description' => 'Login User',
            'operations' => [
                [
                    'parameters' => [
                        
                        [
                            'name' => 'body',
                            'description' => 'Login User',
                            'required' => false,
                            'type' => 'login',
                            'paramType' => 'body'
                        ],
                         
                    ],
                    'summary' => 'Login User',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Login User',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/login/logout',
            'description' => 'Logout',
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
                        ]
                    ],
                    'summary' => 'Logout',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Logout',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],           
        [
            'path' => '/login/forgot',
            'description' => 'Account Forgot',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'body',
                            'description' => 'Account Forgot',
                            'required' => false,
                            'type' => 'forgot_password',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'Account Forgot',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Account Forgot',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
       [
            'path' => '/login/reset-password',
            'description' => 'Reset Password',
            'operations' => [
                [
                    'parameters' => [

                        [
                            'name' => 'body',
                            'description' => 'Reset Password',
                            'required' => false,
                            'type' => 'reset_password',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'Reset Password',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Reset Password',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/account/change-password',
            'description' => 'Account Change Password',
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
                            'description' => 'Account Change Password',
                            'required' => false,
                            'type' => 'change_password',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'Account Change Password',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Account Change Password',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/account/me',
            'description' => 'get detail from access token',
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
                    'summary' => 'get detail',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'detail',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/account/twilio-test',
            'description' => 'Twilio Test',
            'operations' => [
                [
                    'parameters' => [
                         [
                            'name' => 'body',
                            'description' => 'Account Change Password',
                            'required' => false,
                            'type' => 'twilio_test',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'Twilio Test',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Twilio Test',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/account/encrypted-filter',
            'description' => 'get encrypted filter for radiology',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'UUID',
                            'description' => "UUID code",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],                        
                    ],
                    'summary' => 'get encrypted detail',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'detail',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
//        [
//            'path' => '/account/validate-patient-form',
//            'description' => 'Validate email, username, clinic id',
//            'operations' => [
//                [
//                    'parameters' => [
//                       [
//                            'name' => 'body',
//                            'description' => 'Validate email, username, clinic id',
//                            'required' => false,
//                            'type' => 'validate_patient_signup',
//                            'paramType' => 'body'
//                        ],
//                    ],
//                    'summary' => 'Validate email, username, clinic id',
//                    'httpMethod' => 'POST',
//                    'nickname' => 'CheckClinicID',
//                    "consumes" => [
//                        "application/json",
//                        "application/xml"
//                    ],
//                ]
//            ]
//        ],
        [
            'path' => '/account/get-logs',
            'description' => 'Login User',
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
                    'summary' => 'Users log',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Users log',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/account/change-language',
            'description' => 'Change user language',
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
                            'description' => 'Language to change, EX:["en","hi"]',
                            'required' => false,
                            'type' => 'change_language',
                            'paramType' => 'body'
                        ],                                            
                    ],
                    'summary' => 'Change user language',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'detail',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ], 
        [
            'path' => '/login/armageddon',
            'description' => 'Armageddon Login',
            'operations' => [
                [
                    'parameters' => [
                        
                        [
                            'name' => 'body',
                            'description' => 'Armageddon Login User',
                            'required' => false,
                            'type' => 'armageddon',
                            'paramType' => 'body'
                        ],
                         
                    ],
                    'summary' => 'Armageddon Login User',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Armageddon Login User',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
    
    ],
    'models' => [
         'login'=>[
            'id' => 'login',
            'properties' => [
                'device_id'=>['type'=>'string'],
                'device_type'=>['type'=>'string'],
                'certification_type'=>['type'=>'string'],
                'username'=>['type'=>'string'],
                'password'=>['type'=>'string'],                
                'timezone'=>['type'=>'string']                
            ]
        ],
         'armageddon'=>[
            'id' => 'armageddon',
            'properties' => [
                'username'=>['type'=>'string'],
                'password'=>['type'=>'string']                
            ]
        ],
        'forgot_password' => [
            'properties' => [
                'email' => [
                    'uniqueItems' => false,
                    'type' => 'string',
                    'required' => true
                ],
                'phone' => [
                    'uniqueItems' => false,
                    'type' => 'string',
                    'required' => true
                ],
                'country_code' => [
                    'uniqueItems' => false,
                    'type' => 'string',
                    'required' => true
                ],
                'is_app' => [
                    'uniqueItems' => false,
                    'type' => 'boolean',
                    'required' => true
                ]
            ],
            'id' => 'forgot_password',
            'type' => 'any',
            'required' => false
        ],
        'reset_password' => [
            'id' => 'resetPassword',
            'properties' => [
                'password_reset_token' => ['type' => 'string'],
                'password' => ['type' => 'string'],
                'confirm_password' => ['type' => 'string'],
            ]
        ],
        'change_password' => [
            'id' => 'change_password',
            'properties' => [
                'current_password' => ['type' => 'string'],
                'new_password' => ['type' => 'string'],
                'confirm_password' => ['type' => 'string'],
            ]
        ],
        'twilio_test' => [
            'id' => 'twilio_test',
            'properties' => [
                 'phone_number' => ['type' => 'string'],
                'message' => ['type' => 'string'],
            ]
        ],        
        'change_language' => [
            'id' => 'change_language',
            'properties' => [
                 'language' => ['type' => 'string'],
            ]
        ],
//        'validate_patient_signup' => [
//            'id' => 'validate_patient_signup',
//            'properties' => [
//                'username' => ['type' => 'string'],
//                'email' => ['type' => 'string'],
//                'clinic_id' => ['type' => 'string'],
//            ]
//        ],
        
    ],
    'apiVersion' => $config['apiVersion'],
    'swaggerVersion' => $config['swaggerVersion'],
]);
