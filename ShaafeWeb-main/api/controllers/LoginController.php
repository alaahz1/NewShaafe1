<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use api\models\LoginForm;

class LoginController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => ['create', 'login-with-facebook', 'login-with-gplus']
                    ],
        ]);
    }

    public function actionCreate() { 
        $model = new LoginForm();
        $model->scenario = 'login';
        $rawData = Yii::$app->request->getRawBody();
        $data = json_decode($rawData, true);
        $model->load($data, '');
        if ($model->login()) {
            $user = $model->getUser();
            return $user;
        } else {
            return $model;
        }
    }

}
