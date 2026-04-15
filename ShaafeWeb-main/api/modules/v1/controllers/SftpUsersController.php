<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use common\models\CsvUsers;
use common\models\ClinicSftpUser;

class SftpUsersController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => ['console-test']
                    ],
        ]);
    }

    public function actionCreate() {
        $params = $this->requestParams;
        return ClinicSftpUser::createClinicSftpUser($params);
    }
    
    public function actionIndex() {
        $params = $this->requestParams;
        $params['pagination'] = true;
        return \common\models\eloquent\ClinicSftpUser::queryAllClinicSftpUserList($params);
    }
    
    public function actionDelete($id) {
        return ClinicSftpUser::deleteClinicSftpUser($id);
    }
    
}