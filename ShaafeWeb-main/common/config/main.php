<?php

return [
	'language' => 'en-US',
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'components' => [
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'i18n' => [
	        'translations' => [
	            'api*' => [
	                'class' => 'yii\i18n\PhpMessageSource',
	                'basePath' => '@common/messages',
	                'fileMap' => [
	                    'api' => 'api.php',
	                    'api/error' => 'error.php',
	                    'api/success' => 'success.php',
	                ],
	            ],
	            'yii' => [
	                'class' => 'yii\i18n\PhpMessageSource',
	                'basePath' => '@common/messages',
	                'fileMap' => [
	                    'yii' => 'yii.php',
	                ],
	            ]
	        ],
	    ],
    ],
];
