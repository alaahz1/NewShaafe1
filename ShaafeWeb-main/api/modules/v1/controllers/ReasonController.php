<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
//use api\models\LoginForm;
use yii\data\ActiveDataProvider;
use common\models\ReasonOfVisit;

class ReasonController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => ['listing']
                    ],
        ]);
    }

    public function actionListing() {
        $reason = new \api\models\ReasonsOfVisit();
        $data = $this->requestParams;
        return $reason->getReason($data);
    }
    public function actionLists() {
        return \api\models\ReasonsOfVisit::allReasonOfVisit($this->requestParams);
    }

}
