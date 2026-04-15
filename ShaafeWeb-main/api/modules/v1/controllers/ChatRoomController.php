<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use api\components\Utility;
use api\models\Chat;
use common\models\ChatRoom;
use common\models\ChatRoomMember;
use common\models\ChatReadStatus;

/**
 * @descA Chat Room controller
 */
class ChatRoomController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => [
                            'room-and-member-invitee',
                            'room-chat-details-for-invitee',
                            'list-for-invitee',
                            'send-message-invitee',
                            'send-media-invitee',
                            'download-media-invitee',
                        ]
                    ],
        ]);
    }

    /* public function actionIndex() {


      } */

    /**
     * @return mixed
     * @descA check room is exist or not
     */
    public function actionCheckRoom() {
        $params = $this->requestParams;
        if (Chat::getClinicPrevilige(yii::$app->user->id)) {
            return Chat::getChatIfRoomExist($params);
        } else {
            return Utility::apiError('201', 'no_permission');
        }
    }

    /**
     * @return mixed
     * @descA create new room
     */
    public function actionCreate() {
        $params = $this->requestParams;
        // var_dump($params);
        // die;
        return Chat::createChatRoom($params);
    }

    /**
     * @return mixed
     * @descA view room
     */
    public function actionView($id) {
        return Chat::getRoomById($id);
    }

    /**
     * @return mixed
     * @descA Room list
     */
    public function actionList() {
        $params = $this->requestParams;
        return Chat::getChatRoomList($params);
    }

    /**
     * @return mixed
     * @descA Room list
     */
    public function actionListApi() {
        $params = $this->requestParams;
        return Chat::getChatRoomListApi($params);
    }

    /**
     * @return mixed
     * @descA Unread Count
     */
    public function actionUnreadCount() {
        $params = $this->requestParams;
        return Chat::getUnreadCount($params);
    }

    /**
     * @return mixed
     * @descA Room list
     */
    public function actionRoomChatDetails() {
        $params = $this->requestParams;
        return Chat::getRoomChatMessage($params);
    }

    /**
     * @return mixed
     * @descA Accept chat request
     */
    public function actionAcceptChatRequest() {
        $params = $this->requestParams;
        return Chat::acceptChatRequest($params);
    }

    /**
     * @param $id
     * @return mixed
     * @descA Update room name
     */
    public function actionUpdateRoomName($id) {
        $params = $this->requestParams;
        return Chat::updateRoomName($id, $params);
    }

    /**
     * @return Boolean
     * @descA Update unread count
     */
    public function actionUpdateUnReadCount() {
        $params = $this->requestParams;
        return ChatReadStatus::updateStatus($params['room_id']);
    }

    /**
     * @return mixed
     * @descA Send message
     */
    public function actionSendMessage() {
        $params = $this->requestParams;
        return Chat::sendMessageToGroup($params);
    }

    public function actionSendMessageInvitee() {
        $params = $this->requestParams;
        if (isset($params['invitee_user_id']) && !empty($params['invitee_user_id'])) {
            $validMember = ChatRoomMember::find()->byMemberUserId($params['invitee_user_id'])->byRoom($params['room_id'])->one();
            if (!empty($validMember)) {
                return Chat::sendMessageToGroup($params, 'normal', $params['invitee_user_id']);
            }
            return Utility::apiError('403', 'invalid_user_access');
        }
        return Utility::apiError('201', 'invalid_params');
    }

    /**
     * @param $id
     * @return mixed
     * @descA Send message
     */
    public function actionRoomAndMember() {
        $params = $this->requestParams;
        return Chat::getRoomAndMember($params);
    }

    /**
     * @return mixed
     * @descA Decline chat request
     */
    public function actionDeclineChatRequest() {
        $params = $this->requestParams;
        return Chat::declineChatRequest($params);
    }

    /**
     * @return mixed
     * @descA Update Room Image
     */
    public function actionUpdateRoomImage() {
        $params = $this->requestFormData;
        return Chat::updateRoomImage($params);
    }

    /**
     * @descH fun() will use for re request for those declined by clinic
     * @return boolean
     */
    public function actionReRequestForRoom() {
        return Chat::reRequestForRoom($this->requestParams);
    }

    /**
     * @descH fun() will use for send media in during a chat
     * @return boolean
     */
    public function actionSendMedia() {
        return Chat::sendMedia($this->requestFormData);
    }

    /**
     * @descH fun() will use for send media in during a chat
     * @return boolean
     */
    public function actionDownloadMedia() {
        $post = $this->requestParams;
        return \common\models\ChatRoomMessage::downloadMedia($post['id']);
    }

    /**
     * @descH fun() will use for send media in during a chat
     * @return boolean
     */
    public function actionLeftRoom() {
        $post = $this->requestParams;
        return \common\models\ChatRoomMember::leftRoom($post);
    }

    /**
     * @descH function use to get userId
     * @return mixed
     */
    public function actionGetUserId() {
        $post = $this->requestParams;
        return Chat::getUserId($post['id']);
    }

    public function actionRoomAndMemberInvitee() {
        $params = $this->requestParams;
        if (isset($params['invitee_User_Id']) && !empty($params['invitee_User_Id'])) {
            $validMember = ChatRoomMember::find()->byMemberUserId($params['invitee_User_Id'])->byRoom($params['room_id'])->one();
            if (!empty($validMember)) {
                return Chat::getRoomAndMemberInvitee($params, $params['invitee_User_Id']);
            }
            return Utility::apiError('403', 'invalid_user_access');
        }
        return Utility::apiError('201', 'invalid_params');
    }

    /**
     * @return mixed
     * @descA Room chat details
     */
    public function actionRoomChatDetailsForInvitee() {
        $params = $this->requestParams;
        if (isset($params['user_id']) && !empty($params['user_id'])) {
            $validMember = ChatRoomMember::find()->byMemberUserId($params['user_id'])->byRoom($params['room_id'])->one();
            if (!empty($validMember)) {
                return Chat::getRoomChatMessage($params, $params['user_id']);
            }
            return Utility::apiError('403', 'invalid_user_access');
        }
        return Utility::apiError('201', 'invalid_params');
    }

    public function actionListForInvitee() {
        $params = $this->requestParams;
        if (isset($params['user_id']) && !empty($params['user_id'])) {
            $validMember = ChatRoomMember::find()->byMemberUserId($params['user_id'])->byRoom($params['room_id'])->one();
            if (!empty($validMember)) {
                return ChatRoom::find()->where(['id' => $params['room_id']])->one();
            }
            return Utility::apiError('403', 'invalid_user_access');
        }
        return Utility::apiError('201', 'invalid_params');
    }

    public function actionSendMediaInvitee() {
        $params = $this->requestFormData;
        if (isset($params['invitee_user_id']) && !empty($params['invitee_user_id'])) {
            $validMember = ChatRoomMember::find()->byMemberUserId($params['invitee_user_id'])->byRoom($params['room_id'])->one();
            if (!empty($validMember)) {
                return Chat::sendMedia($params, $params['invitee_user_id']);
            }
            return Utility::apiError('403', 'invalid_user_access');
        }
        return Utility::apiError('201', 'invalid_params');
    }

    /**
     * @descA this function is used to end chat by doctor
     * @return boolean
     */
    public function actionEndChat() {
        $params = $this->requestParams;
        return Chat::endChat($params);
    }

    /**
     * @descH fun() will use for send media in during a chat
     * @return boolean
     */
    public function actionDownloadMediaInvitee() {
        $post = $this->requestParams;
        return \common\models\ChatRoomMessage::downloadMedia($post['id']);
    }

    /**
     * @descA this function is used to add doctor into room 
     * @return mixed
     */
    public function actionAddDoctorIntoRoom() {
        $post = $this->requestParams;
        return Chat::addDoctorIntoRoom($post);
    }

    /**
     * @return mixed
     * @descA check room is exist or not
     */
    public function actionCheckRoomApi() {
        $params = $this->requestParams;
        return Chat::checkRoomIsAvailable($params);
    }

}
