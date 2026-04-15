<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
use common\models\Message;
use common\models\MessageRecipient;
use api\components\Utility;

class Messages extends Message {

    public static function saveMessage($fromUserId, $post) {
        $message = new Message();
        $messageRecipient = new MessageRecipient();
        $message->load($post, '');
        $messageRecipient->load($post, '');
        if (!$message->validate()) {
            return $message;
        }
        if (!$messageRecipient->validate()) {
            return $messageRecipient;
        }
        if(preg_match('/http(s?)\:\/\//i', $post['message']) ) {
           $message->type='media'; 
        }
        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();
        try {
            if ($message->save()) {
                $messageRecipient->message_id = $message->id;
                $messageRecipient->from_user_id = (isset($post['from_user_id'])) ? : $fromUserId;
                if ($messageRecipient->save()) {
                    $transaction->commit();
                    $message = $message->toArray();
                    $message['messageRecipient'] = $messageRecipient;
                    return $message;
                } else {
                    return Utility::apiError('201', 'message_not_save');
                }
            } else {
                return Utility::apiError('201', 'message_not_save');
            }
        } catch (Exception $ex) {
            $transaction->rollback();
            return $ex;
        }
    }
    
    public static function messageList($appointmentId){ 
        $query = Message::find()->where(['appointment_id'=>$appointmentId]);    
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 15,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                    'created_at' => SORT_DESC,
                ]
            ],
        ]);
        return $dataProvider;
    }
}
