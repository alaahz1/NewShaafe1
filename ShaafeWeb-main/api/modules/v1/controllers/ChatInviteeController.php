<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use common\models\ChatInvitee;
use common\models\ChatRoom;
use api\models\Chat;

class ChatInviteeController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => ['check-guest-user']
                    ],
        ]);
    }
    /**
     * @descH function will use to add invitee in chat by doctor
     * @params room id and email
     * @return type
     */
    public function actionCreate() {
        return ChatInvitee::createInvitee($this->requestParams);
    }
    /**
     * @descH function will use to add invitee in chat by doctor
     * @params room id and email
     * @return type
     */
    public function actionCheckGuestUser() {
        return Chat::getGuestUser($this->requestParams);
    }

}
