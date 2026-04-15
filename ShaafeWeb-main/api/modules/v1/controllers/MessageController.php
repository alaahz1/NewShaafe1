<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use common\models\base\County;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
use api\models\Doctors;
use api\models\Appointment;
use common\models\WhiteBoardImage;
use api\components\Utility;
use common\models\UserDevices;
use api\models\Messages;

class MessageController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => []
                    ],
        ]);
    }

    public function actionIndex() {
        $data = $this->requestParams;
        //return Doctors::getDoctorList($data);
    }

    
    public function actionCreate() {
//        $accessToken = Yii::$app->request->headers->get('access-token');
//        $fromUserId= '';
//        if(isset($accessToken)){
//          $userDevice = UserDevices::findUserByAttr(['access_token'=>$accessToken]);
//          if(!empty($userDevice)){
//              $fromUserId = $userDevice->user_id;
//          }
//        }
        $fromUserId = \yii::$app->user->id;
        $post = $this->requestParams;
        $message = Messages::saveMessage($fromUserId,$post);
        return $message;
    }
  
    public function actionMessageList($id){
        $dataProvider = Messages::messageList($id);
        return $dataProvider;
    } 
   
}
