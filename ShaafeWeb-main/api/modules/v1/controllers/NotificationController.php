<?php

namespace api\modules\v1\controllers;

use Yii;
use yii\data\ActiveDataProvider;
use api\components\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use common\models\UserNotification;
use api\models\UserNotifications;

class NotificationController extends Controller {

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
        $post = $this->requestParams;
        $language='en';
        if(isset(\Yii::$app->language)){
            $language = \Yii::$app->language;
        }
        $result = UserNotification::getNotificationList($post,$language);
        return $result;
    }

    public function actionChangeNotificationStatus() {
        $post = $this->requestParams;
        return UserNotification::setNotificationStatusAsRead($post);
    }

    public function actionView($id) {
        return $this->render('view', [
                    'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate() {
        $post = $this->requestParams;
        return UserNotifications::addDashboardNotification($post);
    }

    public function actionDelete($id) {
        return UserNotifications::deleteNotification($id);
    }

    public function actionEnableEnterAppointment() {
        $post = $this->requestParams;
        return UserNotification::enableEnterAppointment($post);
    }
    
//    public function actionGetAllNotification(){
//        $post = $this->requestParams;
//        $result = UserNotification::getNotificationList($post);
//        return $result;
//    }
    /*
     * Get all unread notifications 
     */
    public function actionAllUnreadNotifications(){
      $post = $this->requestParams;
      $result = UserNotification::getAllUnreadNotifications($post);
      return $result;
    }
}
