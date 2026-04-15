<?php

$config = require_once('config.php');
echo json_encode([
    'resourcePath' => '/question',
    'basePath' => $config['basePath'],
    'apis' => [
        
        [
            'path' => '/question',
            'description' => 'Create Question',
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
                            'name' => 'body',
                            'description' => 'add params',
                            'required' => true,
                            'type' => 'add_question',
                            'paramType' => 'body'
                        ],
                       
                    
                         
                   
                    ],
                    'summary' => 'Save Question',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Save Question',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        
        [
            'path' => '/question/update/{id}',
            'description' => 'Update Question',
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
                            'description' => "question ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value'=>'id',
                            'paramType' => 'path'
                        ],
                        [
                            'name' => 'body',
                            'description' => 'update params',
                            'required' => true,
                            'type' => 'add_question',
                            'paramType' => 'body'
                        ],
                       
                    
                         
                   
                    ],
                    'summary' => 'Update Question',
                    'httpMethod' => 'post',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Update Question',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/question',
            'description' => 'Get question list',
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
                            'defaultValue' => "options",
                            'paramType' => "query",
                            'description' => "fields you want in response user and user_profile",
                            'dataType' => "string",
                        ],
                    ],
                    'summary' => 'question list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'questionList',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/question/{id}',
            'description' => 'Delete Question',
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
                            'description' => "question ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value'=>'id',
                            'paramType' => 'path'
                        ],
                   
                    ],
                    
                    'summary' => 'Question delete',
                    'httpMethod' => 'DELETE',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Patients list',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ], 
         [
            'path' => '/question/{id}',
            'description' => 'View Question',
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
                            'description' => "question ID",
                            'required' => false,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ],
                        [
                            'name' => "expand",
                            'defaultValue' => "options",
                            'paramType' => "query",
                            'description' => "fields you want in response user and user_profile",
                            'dataType' => "string",
                        ]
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
    ],
    'models' => [
        'add_client' => [
            'properties' => [
                'username' => ['type' => 'string'],
                'email'=>['type'=>'string'],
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
        'add_question'=>[
            'id' => 'add_question',
            'properties' => [
                'name'=>[
                        'type'=>'string'
                    ],
                'options' => [
                    'type'=>'inner_add_question',
                ],
            ]
        ],
        'inner_add_question' => [
            'id' => 'inner_add_question',
            'properties' => [
                    'is_default'=>[
                        'type'=>'string'
                    ],
                    'value'=>[
                        'type'=>'string'
                    
                ],
            ]
        ]
        
    ],
    'apiVersion' => $config['apiVersion'],
    'swaggerVersion' => $config['swaggerVersion'],
]);
