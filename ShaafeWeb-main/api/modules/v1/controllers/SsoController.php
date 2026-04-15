<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use api\models\Sso;

class SsoController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => ['verify-sso','test']
                    ],
        ]);
    }

    /**
     *
     */
    public function actionClinicSsoKeys(){
        return Sso::getClinicSsoKeys();
    }

    /**
     * @desc add clinic sso key 
     */
    public function actionCreate(){
        $post = $this->requestParams;
        return Sso::addNewSso($post);
    }
    
    /**
     * @desc verify sso clinic 
     */
    public function actionVerifySso(){
        $post = $this->requestParams;        
        return Sso::verifySso($post);
    }

    
}
