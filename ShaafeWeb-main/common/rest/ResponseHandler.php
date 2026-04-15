<?php

namespace common\rest;

use Yii;
/**
 * response handler for REST API
 *
 * Class ResponseHandler
 * @package common\components
 */
class ResponseHandler
{
    public $event;

    public function formatResponse()
    {
//        \yii\helpers\VarDumper::dump($this->event->sender->statusCode,10,true); die;
        $response = $this->event->sender;
        if ($response->statusCode === 200) {
            $response->data = [
                'success' => true,
                'data' => $response->data,
                'errors' => []
            ];
            $response->statusCode = 200;
        } elseif ($response->statusCode === 204) {
            $response->data = [
                'success' => true,
                'data' => [],
                'errors' => []
            ];
            $response->statusCode = 200;
        } elseif ($response->statusCode === 422) {
            $response->data = [
                'success' => false,
                'data' => [],
                'errors' => $response->data
                
            ];
            $response->statusCode = 200;
        } elseif ($response->statusCode === 401) {
            $response->data = [
                'success' => false,
                'data' => [],
                'errors' => [
                    [
                       // 'field' => 'access_token',
                        'message' => \yii\helpers\ArrayHelper::getValue($response->data, 'message')
                    ]
                ],
                
            ];
          //  $response->statusCode = 200;
        } elseif ($response->statusCode === 403) {
            $response->data = [
                'success' => false,
                'data' => [],
                'errors' => [
                    [
                       // 'field' => 'access_token',
                        'message' => \yii\helpers\ArrayHelper::getValue($response->data, 'message')
                    ]
                ],
                
            ];
          //  $response->statusCode = 200;
        } elseif ($response->statusCode === 429) {
            $response->data = [
                'success' => false,
                'data' => [],
                'errors' => [
                    [
                        'field' => 'access_token',
                        'message' => \yii\helpers\ArrayHelper::getValue($response->data, 'message')
                    ]
                ]
            ];
            $response->statusCode = 200;
        }elseif ($response->statusCode === 500) {
//        \yii\helpers\VarDumper::dump($response->data,10,true); die;
            $response->data = [
                'success' => false,
                'data' => [],
                'errors' => [
                    [
                        'message' => $response->data
                    ]
                ]
            ];
            $response->statusCode = 200;
        }elseif ($response->statusCode === 402) {
//        \yii\helpers\VarDumper::dump($response->data,10,true); die;
            $response->data = [
                'success' => false,
                'data' => [],
                'errors' => [
                    [
                        'message' => $response->data
                    ]
                ]
            ];
            $response->statusCode = 200;
        }elseif (\YII_DEBUG) {
            $response->data = [
                'success' => false,
                'data' => [],
                'errors' => $response->data
            ];
            $response->statusCode = 200;
        }
    }
    public function logResponse()
    {
        $response = $this->event->sender;
        
        $request = [
                    'request_route'=>yii::$app->requestedRoute,
                    'raw_body' =>Yii::$app->request->getRawBody(),
                    'bod_param' =>Yii::$app->request->getBodyParams()
                ];
        $response=[
            'response_sent'=>$response->data
        ];
        
        $model= new \common\models\ApiLog();
        
        $model->service=yii::$app->requestedRoute;
        $model->request_raw=json_encode($request);
        $model->response_raw=json_encode($response);
        $model->fk_ud_id=\yii::$app->user->id;
        $model->ip=\yii::$app->request->userIP;
        $model->date=date("Y-m-d H:i:s");
       $model->save(FALSE);
        
    }
} 