<?php

$config = require_once('config.php');
echo json_encode([
    'resourcePath' => '/daily-appointments',
    'basePath' => $config['basePath'],
    'apis' => [
        [
            'path' => '/daily-appointments',
            'description' => 'Daily appointments',
            'operations' => [
                [
                    'parameters' => [
                    ],
                    'summary' => 'Daily appointments',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'daily appointments',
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
