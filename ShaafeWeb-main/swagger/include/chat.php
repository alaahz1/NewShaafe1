<?php

$config = require_once('config.php');
echo json_encode([
    'resourcePath' => '/chat-room',
    'basePath' => $config['basePath'],
    'apis' => [

        [
            'path' => '/chat-room/add-doctor-into-room',
            'description' => 'Add Doctor in room',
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
                            'description' => 'add doctor in room',
                            'required' => true,
                            'type' => 'add_doctor',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'Add Doctor in room',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Add Doctor in room',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/chat-room/re-request-for-room',
            'description' => 're-Request for room ',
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
                            'description' => 'Room params',
                            'required' => true,
                            'type' => 'room_request',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 're-Request for room',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 're-Request for room',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/chat-room/unread-count',
            'description' => 'Get unread count',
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
                        ]
                    ],
                    'summary' => 'Get unread count',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Get unread count',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/chat-room/{id}',
            'description' => 'View chat room',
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
                            'description' => 'room id',
                            'required' => true,
                            'type' => 'integer',
                            'paramType' => 'path'
                        ],
                    ],
                    'summary' => 'View chat room',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'View chat room',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/chat-room/check-room',
            'description' => 'Check room exist or not',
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
                            'name' => 'main_doctor',
                            'description' => 'Targeted Doctor id, to chat with',
                            'required' => true,
                            'type' => 'integer',
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'Check room exist or not',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Check Room',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/chat-room',
            'description' => 'Add New Room',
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
                            'description' => 'Room params',
                            'required' => true,
                            'type' => 'create_room',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'create new room',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Create Room',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/chat-room/send-message',
            'description' => 'Send message in a group',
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
                            'description' => 'Send message in a group',
                            'required' => true,
                            'type' => 'send_message',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'Send message in a group',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Send message in a group',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/chat-room/list',
            'description' => 'Chat room list',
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
                            'name' => 'search_string',
                            'description' => 'Search params',
                            'required' => false,
                            'type' => 'string',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'pagination',
                            'description' => 'if need pagination (0/1)',
                            'required' => true,
                            'type' => 'integer',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'page',
                            'description' => 'page',
                            'required' => true,
                            'type' => 'integer',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'page_size',
                            'description' => 'page size',
                            'required' => true,
                            'type' => 'integer',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'room_id',
                            'description' => 'send only if you want to update read status of room',
                            'required' => false,
                            'type' => 'integer',
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'Chat room list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Chat room list',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/chat-room/list-api',
            'description' => 'Chat room list',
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
                            'name' => 'search_string',
                            'description' => 'Search params',
                            'required' => false,
                            'type' => 'string',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'pagination',
                            'description' => 'if need pagination',
                            'required' => true,
                            'type' => 'integer',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'page',
                            'description' => 'page',
                            'required' => true,
                            'type' => 'integer',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'page_size',
                            'description' => 'page size',
                            'required' => true,
                            'type' => 'integer',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'room_id',
                            'description' => 'send only if you want to update read status of room',
                            'required' => false,
                            'type' => 'integer',
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'Chat room list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Chat room list',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        
        [
            'path' => '/chat-room/room-and-member',
            'description' => 'Chat room and room members of room',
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
                            'name' => 'room_id',
                            'description' => 'room id',
                            'required' => true,
                            'type' => 'integer',
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'Chat room and room members of room',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Chat room and room members of room',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/chat-room/room-chat-details',
            'description' => 'This api is used to fetch room details and chat messages ',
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
                            'name' => 'room_id',
                            'description' => 'room id',
                            'required' => true,
                            'type' => 'integer',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'page',
                            'description' => 'page',
                            'required' => true,
                            'type' => 'integer',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'ppage',
                            'description' => 'page size',
                            'required' => true,
                            'type' => 'integer',
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'Chat messages and  details of room',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Chat messages and  details of room',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/chat-room/send-media',
            'description' => 'Send media in group',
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
                            'name' => 'room_id',
                            'description' => 'room id',
                            'required' => true,
                            'type' => 'integer',
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'image',
                            'paramType' => 'form',
                            'description' => "Image extention must be(.png,jpeg,jpg,exel,txt, or pdf) ",
                            'required' => true,
                            'dataType' => 'file',
                        ],
                    ],
                    'summary' => 'Send media in group',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Send media in group',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/chat-room/update-room-name/{id}',
            'description' => 'Update room name',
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
                            'description' => 'room id',
                            'required' => true,
                            'type' => 'integer',
                            'paramType' => 'path'
                        ],
                        [
                            'name' => 'room_name',
                            'paramType' => 'query',
                            'description' => "Room name",
                            'required' => true,
                            'dataType' => 'string',
                        ],
                    ],
                    'summary' => 'Update room name',
                    'httpMethod' => 'PUT',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Update room name',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/chat-room/update-room-image',
            'description' => 'Update room image',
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
                            'name' => 'room_id',
                            'description' => 'room id',
                            'required' => true,
                            'type' => 'integer',
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'image',
                            'paramType' => 'form',
                            'description' => "Room Image",
                            'required' => true,
                            'dataType' => 'file',
                        ],
                    ],
                    'summary' => 'Update room image',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Update room image',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/chat-room/left-room',
            'description' => 'Left room',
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
                            'name' => 'room_id',
                            'description' => 'room id',
                            'required' => true,
                            'type' => 'integer',
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'left-room',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'left-room',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/chat-room/download-media',
            'description' => 'Download chat media',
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
                            'description' => 'Message id if it is media type',
                            'required' => true,
                            'type' => 'integer',
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'Download chat media',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Download media',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/doctor/get-doctor-patient-clinic',
            'description' => 'Add Doctor in room',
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
                            'name' => 'room_id',
                            'description' => 'Room id',
                            'required' => true,
                            'type' => 'integer',
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'expand',
                            'description' => 'user',
                            'required' => false,
                            'type' => 'string',
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'Doctor list for add invitee in chat',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Doctor list for add invitee in chat',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/chat-invitee',
            'description' => 'Invitee someone in chat',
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
                            'description' => 'invite somone in chat',
                            'required' => true,
                            'type' => 'chat_invitee',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'invite somone in chat',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'invite somone in chat',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/chat-room/check-room-api',
            'description' => 'Check room exist or not',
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
                            'name' => 'main_doctor',
                            'description' => 'Targeted Doctor id, to chat with',
                            'required' => true,
                            'type' => 'integer',
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'Check room exist or not',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Check Room',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
    ],
    'models' => [
        'create_room' => [
            'id' => 'create_room',
            'properties' => [
                'main_doctor' => [
                    'type' => 'integer'
                ],
                'reason' => [
                    'type' => 'string'
                ],
            ],
        ],
        'room_request' => [
            'id' => 'room_request',
            'properties' => [
                'room_id' => [
                    'type' => 'integer'
                ]
            ],
        ],
        'decline_request' => [
            'id' => 'decline_request',
            'properties' => [
                'room_id' => [
                    'type' => 'integer'
                ],
                'reason' => [
                    'type' => 'string'
                ],
            ],
        ],
        'add_doctor' => [
            'id' => 'add_doctor',
            'properties' => [
                'room_id' => [
                    'type' => 'integer'
                ],
                'doctor_id' => [
                    'type' => 'integer'
                ],
            ],
        ],
        'send_message' => [
            'id' => 'send_message',
            'properties' => [
                'room_id' => [
                    'type' => 'integer'
                ],
                'message' => [
                    'type' => 'string'
                ],
            ],
        ],
        'chat_invitee' => [
            'id' => 'send_message',
            'properties' => [
                'room_id' => [
                    'type' => 'integer'
                ],
                'email' => [
                    'type' => 'string'
                ],
            ],
        ],
    ],
    'apiVersion' => $config['apiVersion'],
    'swaggerVersion' => $config['swaggerVersion'],
]);
