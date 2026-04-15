<?php

$config = require_once('config.php');
echo json_encode([
    'resourcePath' => '/dischargeSummary',
    'basePath' => $config['basePath'],
    'apis' => [

        [
            'path' => '/discharge-summary',
            'description' => 'Add discharge summary',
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
                            'name' => 'filename',
                            'paramType' => 'form',
                            'required' => false,
                            'type' => 'file',
                        ],
                        
                    ],
                    'summary' => 'create discharge summary',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'discharge summary',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],    
        [
            'path' => '/discharge-summary',
            'description' => 'get discharge summary list',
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
                            'description' => "search by filename",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'page',
                            'description' => "page",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'page_size',
                            'description' => "page",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'get discharge summary list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'discharge summary',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],  
        [
            'path' => '/discharge-summary/{id}',
            'description' => 'Delete discharge-summary',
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
                            'description' => "discharge-summary ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value'=>'id',
                            'paramType' => 'path'
                        ],
                   
                    ],
                    
                    'summary' => 'discharge-summary delete',
                    'httpMethod' => 'DELETE',
                    'errorResponses' => [
                    ],
                    'nickname' => 'discharge-summary delete',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ], 
    ],
    'models' => [
        
    ],
    'apiVersion' => $config['apiVersion'],
    'swaggerVersion' => $config['swaggerVersion'],
]);
