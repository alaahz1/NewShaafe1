<?php

$cofig = require_once('config.php');
echo json_encode([
    'resourcePath' => '/test',
    'basePath' => $cofig['basePath'],
    'apis' => [
        [
            'path' => '/tester/json-test',
            'description' => 'Test',
            'operations' => [
                [
                    'parameters' => [
                        
                        [
                            'name' => 'body',
                            'description' => 'Test',
                            'required' => false,
                            'type' => 'orders',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'Test',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Test',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
    ],
    'models' => [
        'orders'=>[
            'id' => 'orders',
            'properties' => [
                'test' => [
                    'type'=>'day',
                    'desc'=>[
                        'type'=>'string'
                    ]
                ],
                'test1'=>[
                        'type'=>'string'
                    ],
            ]
        ],
        'day' => [
            
            'id' => 'day',
            'properties' => [
                
                    'name'=>[
                        'type'=>'string'
                    ],
                    'desc'=>[
                        'type'=>'string'
                    
                ],
            ]
        ]
    ],
    'apiVersion' => $cofig['apiVersion'],
    'swaggerVersion' => $cofig['swaggerVersion'],
]);
