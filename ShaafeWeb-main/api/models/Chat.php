<?php

namespace api\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use api\models\Clinics;
use api\components\Utility;
use common\models\User;
use common\models\Doctor;
use common\models\Clinic;
use common\models\Patient;
use common\models\ChatRoom;
use common\models\ChatRequest;
use common\models\ChatInvitee;
use common\models\UserDevices;
use common\models\ChatReadStatus;
use common\models\ChatRoomMember;
use common\models\ChatRoomMessage;
use common\models\DoctorClinics;

/**
 * @since Dec 28, 2017
 * @descA Chat model
 */
class Chat extends Model
{

    /**
     * @var REQUEST_MESSAGE - this is the request message to chat with doctor to insert at the request time
     */
    const REQUEST_MESSAGE = 'Hello i would like to chat';

    /**
     * @var TYPE_INFO - this is the type of message
     * @var TYPE_NORMAL - this is the type of message
     */
    const TYPE_INFO = 'info';
    const TYPE_NORMAL = 'normal';
    const TYPE_MEDIA = 'media';

    /**
     * @var STATUS_PENDING - this is the status show identify
     */
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_ACCEPT = 'accept';
    const STATUS_DECLINE = 'decline';
    const STATUS_REJECT = 'reject';
    const STATUS_ENDCHAT = 'endchat';

    /**
     * @param $params,$patient
     * @return
     * @descA this is a private function to add new room
     */
    private static function addNewChatRoom($params, $patient)
    {
        $user_id = yii::$app->user->id;
        try {
            $chatRoom = ChatRoom::getRoomExist($patient->id, $params['main_doctor']);
            if (!empty($chatRoom)) {
                # return room if already exist
                return $chatRoom;
            } else {
                # create room if it does not exist
                # find doctor by id
                $doctor = Doctor::find()->byId($params['main_doctor'])->one();
                # check doctor is exist or not
                if (isset($doctor->id)) {
                    $connection = \Yii::$app->db;
                    $transaction = $connection->beginTransaction();
                    try {
                        # create new object for chatroom
                        $newRoom = new ChatRoom();
                        # assign values
                        $newRoom->load($params, '');
                        $newRoom->created_by = $user_id;
                        $newRoom->status = self::STATUS_PENDING;
                        $newRoom->main_doctor = $doctor->id;
                        $newRoom->status_update_by = $user_id;
                        $newRoom->patient_id = $patient->id;
                        $newRoom->invitee_key = Yii::$app->security->generateRandomString(10) . strtotime(date('Y-m-d H:i:s'));

                        if ($newRoom->validate() && $newRoom->save()) {
                            # generate private key for room message encryption and dcreption
                            $encKey = Yii::$app->security->generateRandomString(16);
                            $newRoom->private_key = $encKey;
                            $newRoom->save();

                            # new request for chat
                            $newChatRequest = new ChatRequest();
                            $newChatRequest->from_user_id = $newRoom->created_by;
                            $newChatRequest->room_id = $newRoom->id;
                            $newChatRequest->status = self::STATUS_PENDING;
                            if ($newChatRequest->validate() && $newChatRequest->save()) {
                                # insert a request info message in chat room message
                                // $chatMessage = new ChatRoomMessage();
                                // $chatMessage->room_id = $newRoom->id;
                                // $chatMessage->from_id = $newRoom->created_by;
                                // $chatMessage->message = Utility::encryptSrting(self::REQUEST_MESSAGE, $newRoom['private_key']);
                                // $chatMessage->message_type = self::TYPE_INFO;
                                // if ($chatMessage->validate() && $chatMessage->save()) {
                                //         # return newly created room
                                //     $transaction->commit();
                                //     return $newRoom;
                                // } else {
                                //     $transaction->rollback();
                                //     return $chatMessage;
                                // }
                                $transaction->commit();
                                return $newRoom;
                            } else {
                                $transaction->rollback();
                                return $newChatRequest;
                            }
                        } else {
                            $transaction->rollback();
                            return $newRoom;
                        }
                    } catch (\Exception $e) {
                        $transaction->rollback();
                        echo $e->getMessage();
                        return Utility::apiError('201', 'invalid_params');
                    }
                } else {
                    return Utility::apiError('201', 'invalid_params');
                }
            }
        } catch (\Exception $e) {
            return $e->__toString();
        }
    }

    /**
     * @param $params
     * @return
     * @descA this function is used to create chat room according to logged in user's role
     */
    public static function createChatRoom($params)
    {
        $user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'patient') {
            if (isset($params['main_doctor'])) {
                $patient = Patient::find()->byUserId($user_id)->one();
                # create room
                return self::addNewChatRoom($params, $patient);
            } else {
                return Utility::apiError('201', 'invalid_params');
            }
        } else if (\yii::$app->user->identity->user_role == 'clinic') {
            if (isset($params['main_doctor']) && isset($params['patient_id'])) {
                $patient = Patient::find()->byId($params['patient_id'])->one();
                # create room
                $room = self::addNewChatRoom($params, $patient);
                # accept request
                return self::acceptChatRequest(['room_id' => $room->id]);
            } else {
                return Utility::apiError('201', 'invalid_params');
            }
        } else if (\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler') {
            return false;
        } else if (\yii::$app->user->identity->user_role == 'doctor') {
            return false;
        } else {
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * @param $member_user_id, $room_id
     * @return boolean
     * @descA this function is used to add chat room member
     */
    private static function addChatRoomMember($member_user_id, $room_id)
    {
        # check member already exist
        $rommMember = ChatRoomMember::find()->byMemberUserId($member_user_id)->byRoom($room_id)->one();
        if (isset($rommMember['id'])) {
            return true;
        } else {
            $model = new ChatRoomMember();
            # assign variables
            $model->member_user_id = $member_user_id;
            $model->room_id = $room_id;
            if ($model->validate() && $model->save()) {
                return true;
            } else {
                return $model;
            }
        }
    }

    /**
     * @param $params
     * @return mixed
     * @descA this function is used to get room chat if exist
     */
    public static function getChatIfRoomExist($params)
    {
        $user_id = yii::$app->user->id;

        if (\yii::$app->user->identity->user_role == 'patient') {
            if (isset($params['main_doctor'])) {
                try {
                    $patient = Patient::find()->byUserId($user_id)->one();
                    $chatRoom = ChatRoom::getRoomExist($patient->id, $params['main_doctor']);
                    if (!empty($chatRoom)) {
                        # return room if already exist
                        return $chatRoom;
                    } else {
                        return Utility::apiError('201', 'room_not_found');
                    }
                } catch (\Exception $e) {
                    return $e->__toString();
                }
            } else {
                return Utility::apiError('201', 'invalid_params');
            }
        } else if (\yii::$app->user->identity->user_role == 'clinic') {
            if (isset($params['main_doctor']) && isset($params['patient_id'])) {
                try {
                    $clinic = Clinic::find()->byUserId($user_id)->one();
                    $patient = Patient::find()
                        ->byClinicId($clinic->id)
                        ->byId($params['patient_id'])
                        ->one();
                    $chatRoom = ChatRoom::getRoomExist($patient->id, $params['main_doctor']);
                    if (!empty($chatRoom)) {
                        # return room if already exist
                        return $chatRoom;
                    } else {
                        return Utility::apiError('201', 'room_not_found');
                    }
                } catch (\Exception $e) {
                    return $e->__toString();
                }
            } else {
                return Utility::apiError('201', 'invalid_params');
            }
        } else if (\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler') { } else if (\yii::$app->user->identity->user_role == 'doctor') {
            return [];
        } else {
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * @param $params
     * @return mixed
     * @descA this function is used to get room chat by Id
     */
    public static function getRoomById($id)
    {
        $user_id = yii::$app->user->id;

        if (\yii::$app->user->identity->user_role == 'patient') {
            try {
                $patient = Patient::find()->byUserId($user_id)->one();
                $chatRoom = ChatRoom::find()->byPatientId($patient->id)->byId($id)->one();
                if (!empty($chatRoom)) {
                    # return room if already exist
                    return $chatRoom;
                } else {
                    return Utility::apiError('201', 'room_not_found');
                }
            } catch (\Exception $e) {
                return $e->__toString();
            }
        } else if (\yii::$app->user->identity->user_role == 'clinic') {
            try {
                $clinic = Clinic::find()->byUserId($user_id)->one();
                $patient = Patient::find()
                    ->byClinicId($clinic->id)
                    ->byId($params['patient_id'])
                    ->one();
                $chatRoom = ChatRoom::find()->byPatientId($patient->id)->byId($id)->one();
                if (!empty($chatRoom)) {
                    # return room if already exist
                    return $chatRoom;
                } else {
                    return Utility::apiError('201', 'room_not_found');
                }
            } catch (\Exception $e) {
                return $e->__toString();
            }
        } else if (\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler') { } else if (\yii::$app->user->identity->user_role == 'doctor') {
            return [];
        } else {
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * @param $params
     * @return mixed
     * @descA this function is used to get chat list
     */
    public static function getChatRoomList($params)
    {
        $pageSize = !empty($params['page_size']) ? $params['page_size'] : 10;
        $user_id = yii::$app->user->id;
        # if logged in user is patient
        if (\yii::$app->user->identity->user_role == 'patient') {
            try {
                $patient = Patient::find()->byUserId($user_id)->one();
                $query = ChatRoom::find()->byPatientId($patient->id);
                if (!empty($params['search_string'])) {
                    $query->likeRoomOrMember($params['search_string']);
                }
                $query->orderBy(['chat_room.updated_at' => SORT_DESC]);

                if (isset($params['room_id'])) {
                    # delete unread status if $params['room_id'] is set
                    ChatReadStatus::updateStatus($params['room_id']);
                }

                if (isset($params['pagination']) && $params['pagination'] != '') {
                    # if pagination is true
                    $dataProvider = new ActiveDataProvider([
                        'query' => $query,
                        'pagination' => [
                            'pageSize' => $pageSize,
                        ]
                    ]);
                    return $dataProvider;
                } else {
                    $chatRoomList = $query->all();
                    if (!empty($chatRoomList)) {
                        # return room list
                        return $chatRoomList;
                    } else {
                        return [];
                    }
                }
            } catch (\Exception $e) {
                return $e->__toString();
            }
        } else if (\yii::$app->user->identity->user_role == 'clinic') {
            try {

                $clinic = Clinic::find()->byUserId($user_id)->one();
                $patients = Patient::find()
                    ->byClinicId($clinic->id)
                    // ->byStatusNotDeleted('deleted')
                    ->all();
                $patientIds = [];
                foreach ($patients as $patient) {
                    $patientIds[] = $patient->id;
                }

                $query = ChatRoom::find()->byPatientIdIn($patientIds);
                if (isset($params['search_string']) && !empty($params['search_string'])) {
                    $query->likeRoomOrMember($params['search_string']);
                }
                $query->orderBy(['chat_room.updated_at' => SORT_DESC]);


                if (isset($params['pagination']) && $params['pagination'] != '') {
                    # if pagination is true
                    $dataProvider = new ActiveDataProvider([
                        'query' => $query,
                        'pagination' => [
                            'pageSize' => $pageSize,
                        ]
                    ]);
                    return $dataProvider;
                } else {
                    $chatRoomList = $query->all();
                    if (!empty($chatRoomList)) {
                        # return room list
                        return $chatRoomList;
                    } else {
                        return [];
                    }
                }
            } catch (\Exception $e) {
                return Utility::apiError('201', 'invalid_params');
            }
        } else if (\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler') {
            # fetch chat list
            return self::getClinicAdminChatList($params);
        } else if (\yii::$app->user->identity->user_role == 'doctor') {
            try {

                $doctor = Doctor::find()->byUserId($user_id)->one();
                # at doctor side fetch only approved messages requests
                $query = ChatRoom::find()
                    ->join('join', 'chat_room_member crm', 'crm.room_id=chat_room.id')
                    ->where(['crm.member_user_id' => $user_id])
                    // ->byMainDoctor($doctor->id)
                    ->byStatus(self::STATUS_APPROVED);
                if (isset($params['search_string']) && !empty($params['search_string'])) {
                    $query->likeRoomOrMember($params['search_string']);
                }
                if (isset($params['clinic_id']) && !empty($params['clinic_id'])) {
                    $clinic = Clinic::find()->byUserId($params['clinic_id'])->one();
                    $patients = Patient::find()
                        ->byClinicId($clinic->id)
                        ->all();
                    $patientIds = [];
                    foreach ($patients as $patient) {
                        $patientIds[] = $patient->id;
                    }

                    $query->byPatientIdIn($patientIds);
                }
                $query->orderBy(['chat_room.updated_at' => SORT_DESC]);

                if (isset($params['room_id'])) {
                    # delete unread status if $params['room_id'] is set
                    ChatReadStatus::updateStatus($params['room_id']);
                }

                if (isset($params['pagination']) && $params['pagination'] != '') {
                    # if pagination is true
                    $dataProvider = new ActiveDataProvider([
                        'query' => $query,
                        'pagination' => [
                            'pageSize' => $pageSize,
                        ]
                    ]);
                    return $dataProvider;
                } else {
                    $chatRoomList = $query->all();
                    if (!empty($chatRoomList)) {
                        # return room list
                        return $chatRoomList;
                    } else {
                        return [];
                    }
                }
            } catch (\Exception $e) {

                return Utility::apiError('201', 'invalid_params');
            }
        } else {
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * @descA add member when request is accepted
     * @param $chatRoom, $user_id
     * @return object
     */
    private static function addMemberWithPermission($chatRoom, $user_id, $patients)
    {
        # add chat member into room
        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();
        try {
            #1 insert patient user to chatRoomMember
            $patientMember = self::addChatRoomMember($patients['user_id'], $chatRoom['id']);
            if (is_object($patientMember)) {
                $transaction->rollback();
                # throw eception if patient did not added into room
                throw new Exception("Having trouble to add patient into room", 1);
            }

            #2 insert doctor user to chatRoomMember
            $doctor = Doctor::find()->byId($chatRoom['main_doctor'])->one();
            if (isset($doctor['id'])) {

                $doctorUser = $doctor->user;
                $doctorMember = self::addChatRoomMember($doctorUser->id, $chatRoom->id);
                if (is_object($doctorMember)) {
                    $transaction->rollback();
                    # throw eception if doctor did not added into room
                    throw new Exception("Having trouble to add doctor into room", 1);
                }
            } else {
                # if doctor not found
                $transaction->rollback();
                return Utility::apiError('201', 'invalid_params');
            }

            #3 insert clinic user to chatRoomMember
            $clinicMember = self::addChatRoomMember($user_id, $chatRoom['id']);
            if (is_object($patientMember)) {
                $transaction->rollback();
                # throw eception if clinic did not added into room
                throw new Exception("Having trouble to add clinic into room", 1);
            }
            # set chatRoom status approved
            $chatRoom->status = self::STATUS_APPROVED;
            $chatRoom->status_update_by = $user_id;
            $chatRoom->save();
            # set chatRequest accept
            $chatRequest = ChatRequest::find()->byRoom($chatRoom['id'])
                ->limit(1)
                ->orderBy('id desc')
                ->one();
            if (isset($chatRequest['id'])) {
                $chatRequest->status = self::STATUS_ACCEPT;
                $chatRequest->save();
            }
            $transaction->commit();
            $requestParams = [];
            $requestParams['room_id'] = $chatRoom->id;
            $requestParams['message'] = 'Request accepted you can now start chatting.';
            self::sendMessageToGroup($requestParams, self::TYPE_INFO);
            return $chatRoom;
        } catch (\Exception $e) {
            # if get any exception during database insertion
            $transaction->rollback();
            return $e->__toString();
        }
    }

    /**
     * @param $params
     * @descA this function is used to accept chat request
     */
    public static function acceptChatRequest($params)
    {
        if (isset($params['room_id'])) {
            $chatRoom = ChatRoom::find()->byId($params['room_id'])->one();
            if (isset($chatRoom['id']) && $chatRoom['status'] != self::STATUS_APPROVED) {
                $user_id = yii::$app->user->id;
                if (\yii::$app->user->identity->user_role == 'clinic') {
                    try {

                        $clinic = Clinic::find()->byUserId($user_id)->one();
                        $patients = Patient::find()
                            ->byClinicId($clinic->id)
                            ->byId($chatRoom['patient_id'])
                            ->one();
                        if (isset($patients['id'])) {

                            return self::addMemberWithPermission($chatRoom, $user_id, $patients);
                        } else {
                            # if patient does not belongs to logged in clinic
                            return Utility::apiError('403', 'invalid_user_access');
                        }
                    } catch (\Exception $e) {
                        return Utility::apiError('201', 'invalid_params');
                    }
                } else if (\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler') {
                    # if logged in uesr is clinic_admin or scheduler
                    $patients = Patient::find()->byId($chatRoom['patient_id'])->one();
                    if (Validate::permissionByClinicId($patients['clinic_id'])) {
                        return self::addMemberWithPermission($chatRoom, $user_id, $patients);
                    } else {
                        # if patient does not belongs to logged in clinic
                        return Utility::apiError('403', 'invalid_user_access');
                    }
                } else {
                    # if logged in user is neither clinic , clinic_admin nor scheduler
                    return Utility::apiError('403', 'invalid_user_access');
                }
            } else {
                # if chat room does not exist or already approved
                return Utility::apiError('201', 'invalid_params');
            }
        } else {
            # if room_id is not set in params s
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * @descA set room status decline and send set reason
     * @param $params, $chatRoom, $user_id
     * @return object
     */
    private static function setDeclineRoom($params, $chatRoom, $user_id)
    {
        # set chatRoom status decline
        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();
        try {
            $chatRoom->status = self::STATUS_DECLINE;
            $chatRoom->status_update_by = $user_id;
            $chatRoom->save();

            # set chatRequest reject
            $chatRequest = ChatRequest::find()->byRoom($chatRoom['id'])
                ->limit(1)
                ->orderBy('id desc')
                ->one();
            if (isset($chatRequest['id'])) {
                $chatRequest->status = self::STATUS_REJECT;
                $chatRequest->save();
            }
            $declineReason = 'Decline reason: ' . $params['reason'];

            $chatMessage = new ChatRoomMessage();
            $chatMessage->room_id = $chatRoom->id;
            $chatMessage->from_id = $user_id;
            $chatMessage->message = Utility::encryptSrting($declineReason, $chatRoom['private_key']);
            $chatMessage->message_type = self::TYPE_INFO;
            if ($chatMessage->validate() && $chatMessage->save()) {
                # return newly created room
                $transaction->commit();
                self::messageReadStatusDecline($chatMessage->id, $chatRoom->id, $chatRoom->patient->user_id);
                return $chatRoom;
            } else {
                $transaction->rollback();
                return $chatMessage;
            }

            return $chatRoom;
        } catch (\Exception $e) {
            # if get any exception during database insertion
            $transaction->rollback();
            return $e->__toString();
        }
    }

    /**
     * @param $params
     * @descA this function is used to decline chat request
     */
    public static function declineChatRequest($params)
    {
        if (isset($params['room_id']) && $params['reason']) {
            $chatRoom = ChatRoom::find()->byId($params['room_id'])->one();
            if (isset($chatRoom['id']) && $chatRoom['status'] != self::STATUS_APPROVED) {
                $user_id = yii::$app->user->id;
                if (\yii::$app->user->identity->user_role == 'clinic') {
                    try {

                        $clinic = Clinic::find()->byUserId($user_id)->one();
                        $patients = Patient::find()
                            ->byClinicId($clinic->id)
                            ->byId($chatRoom['patient_id'])
                            ->one();
                        if (isset($patients['id'])) {
                            # calling setDeclineRoom
                            return self::setDeclineRoom($params, $chatRoom, $user_id);
                        } else {
                            # if patient does not belongs to logged in clinic
                            return Utility::apiError('403', 'invalid_user_access');
                        }
                    } catch (\Exception $e) {
                        return Utility::apiError('201', 'invalid_params');
                    }
                } else if (\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler') {
                    # if logged in uesr is clinic_admin or scheduler

                    $patient = Patient::find()->byId($chatRoom['patient_id'])->one();
                    if (Validate::permissionByClinicId($patient['clinic_id'])) {
                        # set chatRoom status decline
                        return self::setDeclineRoom($params, $chatRoom, $user_id);
                    } else {
                        # if patient does not belongs to logged in clinic_admin
                        return Utility::apiError('403', 'invalid_user_access');
                    }
                } else {
                    # if logged in user is neither clinic , clinic_admin nor scheduler
                    return Utility::apiError('403', 'invalid_user_access');
                }
            } else {
                # if chat room does not exist or already approved
                return Utility::apiError('201', 'invalid_params');
            }
        } else {
            # if room_id is not set in params s
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * @param $roomId
     * @return \common\models\base\ChatRoomMember|array|null
     * @descA this function is used to fetch user chat_room_member
     */
    private static function getChatRoomMemberNotMe($roomId, $userId = '')
    {
        if ($userId == '') {
            $userId = \yii::$app->user->id;
        }
        return ChatRoomMember::find()->byRoom($roomId)->byMemberUserIdNot($userId)->byStatus('join')->all();
    }

    /**
     * @param $roomId
     * @return \common\models\base\ChatRoomMessage|array|null
     * @descA this function is used to fetch user chat_messages
     */
    private static function getMessagesOfRoom($roomId, $params = [], $user_id = '')
    {
        if ($user_id == '') {
            $user_id = \yii::$app->user->id;
        }

        $page = isset($params['page']) ? $params['page'] : 1;
        $ppage = isset($params['ppage']) ? $params['ppage'] : 15;

        $leftTime = '';
        $isleft = ChatRoomMember::find()->where(['member_user_id' => \yii::$app->user->id, 'status' => 'left'])->byRoom($roomId)->one();
        $query = ChatRoomMessage::find()->byRoom($roomId);
        if (!empty($isleft)) {
            $query->beforeLeftTime($isleft['left_time']);
        }
        $totalCount = $query->count();
        $pageCount = ceil($totalCount / $ppage);
        $tmpOffset = $totalCount - ($page * $ppage);
        $offset = ($tmpOffset) > 0 ? $tmpOffset : 0;
        if ($tmpOffset > 0) {
            $limit = $ppage;
        } else {
            $tmpLimit = $ppage + $tmpOffset;
            if ($tmpLimit > 0) {
                $limit = $ppage + $tmpOffset;
            }
        }

        if (isset($limit)) {
            $query->limit($limit)->offset($offset);
        }
        $items = $query->all();
        $absoluteUrl = Yii::$app->request->absoluteUrl;
        $response = [
            'items' => $items,
            '_links' => [
                'self' => $absoluteUrl,
            ],
            '_meta' => [
                'currentPage' => intval($page),
                'pageCount' => intval($pageCount),
                'perPage' => intval($ppage),
                'totalCount' => intval($totalCount)
            ]
        ];
        $queryParams = Yii::$app->request->queryParams;
        if ($page < $pageCount) {
            $queryParams['page'] = $page + 1;
            $response['_links']['next'] = substr($absoluteUrl, 0, strpos($absoluteUrl, '?')) . '?' . http_build_query($queryParams);
        }

        if ($page > 1) {
            $queryParams['page'] = $page - 1;
            $response['_links']['prev'] = substr($absoluteUrl, 0, strpos($absoluteUrl, '?')) . '?' . http_build_query($queryParams);
        }


        return $response;
    }

    /**
     * @param $params
     * @descA this function is used to get chat room messages and room member
     */
    public static function getRoomChatMessage($params, $user_id = '')
    {
        if ($user_id == '') {
            $user_id = yii::$app->user->id;
        }
        if (isset($params['room_id'])) {
            $data = [];
            $chatRoom = ChatRoom::find()->byId($params['room_id'])->one();

            if (isset($chatRoom['id'])) {
                # delete unread status of messages
                ChatReadStatus::updateStatus($chatRoom['id']);
            }

            if (isset($chatRoom['id']) && $chatRoom['status'] == self::STATUS_APPROVED) {
                $validMember = ChatRoomMember::find()->byMemberUserId($user_id)->byRoom($chatRoom['id'])->one();
                if (isset($validMember['id'])) {
                    try {
                        $messages = self::getMessagesOfRoom($chatRoom['id'], $params, $user_id);
                        // if (isset($messages['items']) && !empty($messages['items'])) {
                        //     /**
                        //      * if the timezone is set then replace time of message with the given timezone
                        //      */
                        //     if (isset($params['timezone']) && !empty($params['timezone'])) {
                        //         foreach ($messages['items'] as $message) {
                        //             $message->created_at = date('Y-m-d H:i:s', strtotime(Utility::converToTz($message->created_at, $params['timezone'], 'UTC')));
                        //         }
                        //     }
                        // }

                        $data['chat_messages'] = $messages;
                        return $data;
                    } catch (\Exception $e) {
                        return $e->__toString();
                    }
                } else {
                    # if not a valid member
                    // return self::validMemberClinicAndScheduler($chatRoom['id']); // this is returning room and member
                    # return blank data of messages
                    $data['chat_messages'] = [
                        'items' => [],
                        '_links' => [],
                        '_meta' => [
                            'currentPage' => 0,
                            'pageCount' => 0,
                            'perPage' => 0,
                            'totalCount' => 0
                        ]
                    ];

                    return $data;
                }
            } else if (isset($chatRoom['id'])) {
                # if chat room is not approved
                # if looged in user is patient
                if (\yii::$app->user->identity->user_role == 'patient') {
                    $patient = Patient::find()->byUserId($user_id)->one();
                    if ($patient->id == $chatRoom['patient_id']) {
                        try {
                            $data['chat_messages'] = self::getMessagesOfRoom($chatRoom['id']);
                            return $data;
                        } catch (\Exception $e) {
                            return $e->__toString();
                        }
                    } else {
                        return Utility::apiError('403', 'invalid_user_access');
                    }
                } else if (\yii::$app->user->identity->user_role == 'doctor') {
                    # if logged in user is doctor
                    $dcotor = Doctor::find()->byUserId($user_id)->one();
                    if ($dcotor->id == $chatRoom['main_doctor']) {
                        try {
                            $data['chat_messages'] = self::getMessagesOfRoom($chatRoom['id']);
                            return $data;
                        } catch (\Exception $e) {
                            return $e->__toString();
                        }
                    } else {
                        return Utility::apiError('403', 'invalid_user_access');
                    }
                } else if (\yii::$app->user->identity->user_role == 'clinic') {
                    # if logged in user is clinic
                    try {
                        $clinic = Clinic::find()->byUserId($user_id)->one();
                        $patients = Patient::find()
                            ->byId($chatRoom['patient_id'])
                            ->byClinicId($clinic->id)
                            ->one();
                        if (isset($patients['id'])) {
                            try {
                                $data['chat_messages'] = self::getMessagesOfRoom($chatRoom['id']);
                                return $data;
                            } catch (\Exception $e) {
                                return $e->__toString();
                            }
                        } else {
                            # if patient does not belongs to logged in clinic
                            return Utility::apiError('403', 'invalid_user_access');
                        }
                    } catch (\Exception $e) {
                        return $e->__toString();
                        // return Utility::apiError('201', 'invalid_params');
                    }
                } else if (\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler') {
                    #get clinic id from patient id
                    $patientDtl = Patient::find()->byId($chatRoom['patient_id'])->one();
                    if (Validate::permissionByClinicId($patientDtl['clinic_id'])) {
                        $data['chat_messages'] = self::getMessagesOfRoom($chatRoom['id']);
                        return $data;
                    } else {
                        # if patient does not belongs to logged in clinic_admin
                        return Utility::apiError('403', 'invalid_user_access');
                    }
                } else {
                    # if user type is not valid
                    return Utility::apiError('403', 'invalid_user_access');
                }
            } else {
                # if chat room does not exist
                return Utility::apiError('201', 'invalid_params');
            }
        } else {
            # if room_id is not set in params s
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * @param $id, $params
     * @descA this function is used to update room name
     */
    public static function updateRoomName($id, $params)
    {
        if (isset($params['room_name'])) {
            $userIdentity = \yii::$app->user->identity->user_role;
            $chatRoom = ChatRoom::find()->byId($id)->one();
            if (isset($chatRoom['id']) && $chatRoom['status'] == self::STATUS_APPROVED) {
                $user_id = yii::$app->user->id;
                $validMember = ChatRoomMember::find()->byMemberUserId($user_id)->byRoom($chatRoom['id'])->one();
                if (isset($validMember['id'])) {
                    try {
                        $oldRoomName = !empty($chatRoom['room_name']) ? $chatRoom['room_name'] : $chatRoom['reason'];
                        $chatRoom->room_name = ucfirst($params['room_name']);
                        $chatRoom->save();
                        $msgParams = [];
                        $updatedBy = '';
                        switch ($userIdentity) {
                            case 'clinic':
                                $updatedBy = '{%clinic_name%}';
                                break;
                            case 'patient':
                                $updatedBy = '{%patient_name%}';
                                break;
                            case 'scheduler':
                                $updatedBy = '{%scheduler_name%}';
                                break;
                            case 'clinic_admin':
                                $updatedBy = '{%clinic_admin_name%}';
                                break;
                            case 'doctor':
                                $updatedBy = '{%doctor_name%}';
                                break;
                            default:
                                $updatedBy = 'Someone';
                        }
                        $msgParams['message'] = "$updatedBy has changed the room name from $oldRoomName to $chatRoom->room_name.";
                        $msgParams['room_id'] = $chatRoom->id;
                        return self::sendMessageToGroup($msgParams, self::TYPE_INFO);
                    } catch (\Exception $e) {
                        return $e->__toString();
                    }
                } else {
                    # if not a valid member
                    return Utility::apiError('403', 'invalid_user_access');
                }
            } else {
                # if chat room does not exist or already approved
                return Utility::apiError('201', 'invalid_params');
            }
        } else {
            # if room_name is not set in params s
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * @param $params
     * @descA this function is used to send message into group
     * @descH This function will use when
     *  1.new request in room
     *  2.someone send message in room
     *  3.someone update the of group
     */
    public static function sendMessageToGroup($params, $type = self::TYPE_NORMAL, $user_id = '')
    {
        if (isset($params['room_id']) and isset($params['message'])) {
            $chatRoom = ChatRoom::find()->byId($params['room_id'])->one();

            if (isset($chatRoom['id']) && $chatRoom['status'] == self::STATUS_APPROVED) {
                if ($user_id == '') {
                    $user_id = yii::$app->user->id;
                }

                $validMember = ChatRoomMember::find()->byMemberUserId($user_id)->byRoom($chatRoom['id'])->one();

                if (isset($validMember['id'])) {
                    $connection = \Yii::$app->db;
                    $transaction = $connection->beginTransaction();
                    try {
                        $chatMessage = new ChatRoomMessage();
                        $chatMessage->room_id = $chatRoom->id;
                        $chatMessage->from_id = $user_id;
                        $chatMessage->message = Utility::encryptSrting($params['message'], $chatRoom['private_key']);
                        $chatMessage->message_type = $type;
                        if ($chatMessage->validate() && $chatMessage->save()) {

                            self::messageReadStatus($chatMessage->id, $chatRoom->id);

                            # return newly created room
                            $transaction->commit();
                            return $chatMessage;
                        } else {

                            $transaction->rollback();
                            return $chatMessage;
                        }
                    } catch (\Exception $e) {

                        $transaction->rollback();
                        return $e->__toString();
                    }
                } else {
                    # if not a valid member
                    return Utility::apiError('403', 'invalid_user_access');
                }
            } else {
                # if chat room does not exist or already approved
                return Utility::apiError('201', 'invalid_params');
            }
        } else {
            # if room_id is not set in params s
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * @param $params
     * @descA this function is get room and its member
     */
    public static function getRoomAndMember($params, $user_id = '')
    {
        if ($user_id == '') {
            $user_id = yii::$app->user->id;
        }
        if (isset($params['room_id'])) {
            $data = [];
            $chatRoom = ChatRoom::find()->byId($params['room_id'])->one();
            if (isset($chatRoom['id']) && $chatRoom['status'] == self::STATUS_APPROVED) {
                $validMember = ChatRoomMember::find()->byMemberUserId($user_id)->byRoom($chatRoom['id'])->one();
                if (isset($validMember['id'])) {
                    try {

                        $data['chat_room'] = $chatRoom;
                        $data['chat_room_member'] = self::getChatRoomMemberNotMe($chatRoom['id'], $user_id);
                        $data['status'] = $validMember['status'];
                        $doctorStatus = self::checkDoctorClinicStatus($chatRoom);
                        if (!$doctorStatus) {
                            $data['chat_room']['status'] = 'decline';
                        }
                        return $data;
                    } catch (\Exception $e) {
                        return $e->__toString();
                    }
                } else {
                    # if not a valid member
                    return self::validMemberClinicAndScheduler($chatRoom['id']);
                    //                    return Utility::apiError('403', 'invalid_user_access');
                }
            } else if (isset($chatRoom['id'])) {
                # if chat room is not approved
                # if looged in user is patient
                if (\yii::$app->user->identity->user_role == 'patient') {
                    $patient = Patient::find()->byUserId($user_id)->one();
                    if ($patient->id == $chatRoom['patient_id']) {
                        try {

                            $data['chat_room'] = $chatRoom;
                            $data['chat_room_member'] = self::getChatRoomMemberNotMe($chatRoom['id'], $user_id);
                            return $data;
                        } catch (\Exception $e) {
                            return $e->__toString();
                        }
                    } else {
                        return Utility::apiError('403', 'invalid_user_access');
                    }
                } else if (\yii::$app->user->identity->user_role == 'doctor') {
                    # if logged in user is doctor
                    $dcotor = Doctor::find()->byUserId($user_id)->one();
                    if ($dcotor->id == $chatRoom['main_doctor']) {
                        try {

                            $data['chat_room'] = $chatRoom;
                            $data['chat_room_member'] = self::getChatRoomMemberNotMe($chatRoom['id'], $user_id);

                            return $data;
                        } catch (\Exception $e) {
                            return $e->__toString();
                        }
                    } else {
                        return Utility::apiError('403', 'invalid_user_access');
                    }
                } else if (\yii::$app->user->identity->user_role == 'clinic') {
                    # if logged in user is clinic
                    try {
                        $clinic = Clinic::find()->byUserId($user_id)->one();
                        $patients = Patient::find()
                            ->byId($chatRoom['patient_id'])
                            ->byClinicId($clinic->id)
                            ->one();
                        if (isset($patients['id'])) {
                            try {

                                $data['chat_room'] = $chatRoom;
                                $data['chat_room_member'] = self::getChatRoomMemberNotMe($chatRoom['id'], $user_id);

                                return $data;
                            } catch (\Exception $e) {
                                return $e->__toString();
                            }
                        } else {
                            # if patient does not belongs to logged in clinic
                            return Utility::apiError('403', 'invalid_user_access');
                        }
                    } catch (\Exception $e) {
                        return $e->__toString();
                        // return Utility::apiError('201', 'invalid_params');
                    }
                } else if (\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler') {

                    #get clinic id from patient id
                    $patientDtl = Patient::find()->byId($chatRoom['patient_id'])->one();
                    if (Validate::permissionByClinicId($patientDtl['clinic_id'])) {
                        $data['chat_room'] = $chatRoom;
                        $data['chat_room_member'] = self::getChatRoomMemberNotMe($chatRoom['id'], $user_id);
                        return $data;
                    } else {
                        # if patient does not belongs to logged in clinic_admin
                        return Utility::apiError('403', 'invalid_user_access');
                    }
                } else {
                    # if user type is not valid
                    return Utility::apiError('403', 'invalid_user_access');
                }
            } else {
                # if chat room does not exist
                return Utility::apiError('201', 'invalid_params');
            }
        } else {
            # if room_id is not set in params s
            return Utility::apiError('201', 'invalid_params');
        }
    }

    public static function getRoomAndMemberInvitee($params, $user_id = '')
    {
        if ($user_id == '') {
            $user_id = yii::$app->user->id;
        }
        if (isset($params['room_id'])) {
            $data = [];
            $chatRoom = ChatRoom::find()->byId($params['room_id'])->one();
            if (isset($chatRoom['id'])) {
                $validMember = ChatRoomMember::find()->byMemberUserId($user_id)->byRoom($chatRoom['id'])->one();
                if (isset($validMember['id'])) {
                    try {

                        $data['chat_room'] = $chatRoom;
                        $data['chat_room_member'] = self::getChatRoomMemberNotMe($chatRoom['id'], $user_id);
                        $data['status'] = $validMember['status'];
                        return $data;
                    } catch (\Exception $e) {
                        return $e->__toString();
                    }
                } else {
                    # if not a valid member
                    return self::validMemberClinicAndScheduler($chatRoom['id']);
                    //                    return Utility::apiError('403', 'invalid_user_access');
                }
            } else {
                # if chat room does not exist
                return Utility::apiError('201', 'invalid_params');
            }
        } else {
            # if room_id is not set in params s
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * @descH fun() will use for save an entry behalf of message for each member of room.
     * @param type $messageId
     * @param type $roomId
     * @return boolean
     */
    public static function messageReadStatus($messageId, $roomId)
    {
        $members = self::getChatRoomMemberNotMe($roomId);
        if (!empty($members)) {
            foreach ($members as $member) {
                $model = new ChatReadStatus();
                $model->user_id = $member->member_user_id;
                $model->message_id = $messageId;
                $model->room_id = $roomId;
                $model->status = 'unread';
                $model->save(false);
            }
            return true;
        }
        return false;
    }

    /**
     * @descA set unread count for patient in decline case.
     * @return boolean
     */
    public static function messageReadStatusDecline($messageId = false, $roomId = false, $userId = false)
    {
        $members = self::getChatRoomMemberNotMe($roomId);
        if ($messageId && $roomId && $userId) {
            $model = new ChatReadStatus();
            $model->user_id = $userId;
            $model->message_id = $messageId;
            $model->room_id = $roomId;
            $model->status = 'unread';
            $model->save(false);
        }
        return false;
    }

    /**
     * @descH function will use for the re request for room that one has declined by clinic
     * @param type $params
     * @return boolean
     */
    public static function reRequestForRoom($params)
    {
        if (isset($params['room_id']) && !empty($params['room_id'])) {
            $roomId = $params['room_id'];
            $userId = \yii::$app->user->id;
            $request = ChatRequest::find()->where(['room_id' => $params['room_id']])->one();
            if (!empty($request)) {
                try {
                    $chatRoom = ChatRoom::find()->byId($roomId)->one();
                    $request->status = self::STATUS_PENDING;
                    if ($request->save()) {
                        /**
                         * Process to insert a new message info message to rerequest
                         */
                        $chatRoom->status = self::STATUS_PENDING;
                        $chatRoom->save();
                        $member = ChatRoomMember::find()->where(['member_user_id' => $userId, 'room_id' => $roomId, 'status' => 'left'])->one();
                        if (isset($member['id'])) {
                            $member->status = 'join';
                            $member->save(false);
                        }
                        return $chatRoom;
                    }
                } catch (\Exception $e) {
                    return $e->__toString();
                    // return Utility::apiError('201', 'invalid_params');
                }
            } else {
                # if user type is not valid
                return Utility::apiError('403', 'invalid_user_access');
            }
        } else {
            # if room_id is not set in params
            return Utility::apiError('201', 'invalid_params');
        }
    }

    public static function sendMedia($params, $user_id = '')
    {
        if ($user_id == '') {
            $user_id = \yii::$app->user->id;
        }
        $validMember = ChatRoomMember::find()->byMemberUserId($user_id)->byRoom($params['room_id'])->byStatus('join')->one();
        if (!empty($validMember)) {
            $image = $_FILES;
            if (!empty($image) && !empty($params['room_id'])) {

                $connection = \Yii::$app->db;
                $transaction = $connection->beginTransaction();
                $chatRoom = ChatRoom::find()->byId($params['room_id'])->one();
                $mediaSize = Utility::getMediaSize($image['media_name']['size']);
                try {
                    $originalName = $image['media_name']['name'];
                    //                    $fileName = Utility::changeImageName($originalName);
                    //$image->saveAs($path . '/' . $fileName);                    
                    $chatMessage = new ChatRoomMessage();
                    $chatMessage->scenario = 'chatRoomMessage';
                    $chatMessage->room_id = $chatRoom->id;
                    $chatMessage->from_id = $user_id;
                    $chatMessage->message = '';
                    $chatMessage->message_type = self::TYPE_MEDIA;
                    $chatMessage->original_media = $originalName;
                    $chatMessage->media_size = $mediaSize;


                    if ($chatMessage->save()) {
                        self::messageReadStatus($chatMessage->id, $chatRoom->id);
                        $transaction->commit();

                        $chatMessage = ChatRoomMessage::find()->byId($chatMessage->id)->one();
                        return $chatMessage;
                    } else {
                        $transaction->rollback();
                        return $chatMessage;
                    }
                } catch (\Exception $e) {
                    $transaction->rollback();
                    return $e->__toString();
                }
            } else {
                return Utility::apiError('201', 'invalid_params');
            }
        }
        return Utility::apiError('201', 'invalid_params');
    }

    /**
     * @descH this function is used to update group image
     * @param $post
     * @return \common\models\base\ChatRoomMessage|array|null
     */
    public static function updateRoomImage($post)
    {
        if (!empty($post['room_id'])) {
            try {
                $userIdentity = \yii::$app->user->identity->user_role;
                $chatRoom = ChatRoom::find()->where(['id' => $post['room_id']])->one();
                if (isset($chatRoom['id'])) {
                    $chatRoom->scenario = 'imageupdate';
                    $chatRoom->load($post, '');
                    $chatRoom->save();
                    $msgParams = [];
                    $updatedBy = '';
                    switch ($userIdentity) {
                        case 'clinic':
                            $updatedBy = '{%clinic_name%}';
                            break;
                        case 'patient':
                            $updatedBy = '{%patient_name%}';
                            break;
                        case 'scheduler':
                            $updatedBy = '{%scheduler_name%}';
                            break;
                        case 'clinic_admin':
                            $updatedBy = '{%clinic_admin_name%}';
                            break;
                        case 'doctor':
                            $updatedBy = '{%doctor_name%}';
                            break;
                        default:
                            $updatedBy = 'Someone';
                    }
                    $msgParams['message'] = "$updatedBy changed the group image.";
                    $msgParams['room_id'] = $chatRoom->id;
                    if (isset($post['room_detail']) && $post['room_detail'] == 1) {
                        $chat_message = self::sendMessageToGroup($msgParams, self::TYPE_INFO);
                        $chat_room = ChatRoom::find()->where(['id' => $post['room_id']])->one();
                        return array("chat_room" => $chat_room, "chat_message" => $chat_message);
                    } else {
                        return self::sendMessageToGroup($msgParams, self::TYPE_INFO);
                    }
                } else {
                    return Utility::apiError('201', 'invalid_params');
                }
            } catch (\Exception $e) {
                return $e->__toString();
            }
        } else {
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * @descH this private function is used to unlink group icon
     * @param $image
     */
    private static function unlinkOldImage($image)
    {
        if (!empty($image) && file_exists('./uploads/room-image/' . $image)) {
            $path = './uploads/room-image';
            unlink($path . '/' . $image);
        }
    }

    /**
     * @param $params
     * @return mixed
     * @descA this function is used to get unread count
     */
    public static function getUnreadCount($params)
    {
        $user_id = yii::$app->user->id;
        try {
            $rooms = [];

            if (\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler') {
                return self::getUnreadCountScheduler($user_id);
            } else {
                $myRooms = self::getChatRoomList([]);
                foreach ($myRooms as $key => $myRoom) {
                    $roomKey = 'room_' . $myRoom->id;
                    $rooms[$key]['id'] = $myRoom->id;
                    $count = ChatReadStatus::find()->byUserId($user_id)->byRoomId($myRoom->id)
                        ->count();
                    $rooms[$key]['count'] = intval($count);
                }
                // $chatUnreadStatusCount = ChatReadStatus::find()->byUserId($user_id)->byRoomIdsIn($rooms)
                //         ->groupBy('room_id')
                //         ->count();
                return $rooms;
            }
        } catch (\Exception $e) {
            return $e->__toString();
        }
    }

    public static function getUnreadCountScheduler($user_id = '')
    {
        $data = array();
        $list = ChatReadStatus::find()->select(['COUNT(1) AS cnt', 'room_id'])->byUserId($user_id)->groupBy('room_id')->all();
        foreach ($list as $key => $val) {
            $data[$key]['id'] = $val['room_id'];
            $data[$key]['count'] = $val['cnt'];
        }
        return $data;
    }

    /**
     * @param $params
     * @return mixed
     * @descA this function is used to get unread count IN room
     */
    public static function getUnreadCountInRoom($params)
    {
        $user_id = yii::$app->user->id;
        if (isset($params['room_id'])) {
            try {
                $chatUnreadStatusCountInRoom = ChatReadStatus::find()->byUserId($user_id)->byRoomId($params['room_id'])->count();
                return ['chatUnreadStatusCountInRoom' => $chatUnreadStatusCountInRoom];
            } catch (\Exception $e) {
                return $e->__toString();
            }
        } else {
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     *
     * @param type $param
     * @desc get clinic admin or scheduer chat list according to clinic id
     */
    private static function getClinicAdminChatList($param)
    {
        try {
            $user_id = yii::$app->user->id;
            $clinicIds = [];
            if (isset($param['clinic_id']) && $param['clinic_id'] != '') {
                $clinicIds[] = $param['clinic_id'];
            } else {
                $clinics = Clinics::getSchedulerClinics($user_id);
                if (!empty($clinics)) {
                    foreach ($clinics as $key => $clinic) {
                        $clinicIds[] = $clinic->id;
                    }
                }
            }
            $ids = implode(',', $clinicIds);
            $connection = Yii::$app->getDb();
            $search = '';
            if (isset($param['search_string'])) {
                $search = " AND (cr.room_name like '%" . $param['search_string'] . "%' OR cr.reason like '%" . $param['search_string'] . "%')";
            }
            $command = $connection->createCommand(
                "
                SELECT
                `cr`.`id`,`cr`.`created_by`,`cr`.`image`,`cr`.`reason`,`cr`.`status`,`cr`.`room_name`,
                `p`.`clinic_id`
                FROM
                    chat_room AS cr
                JOIN patient AS p
                ON
                    cr.patient_id = p.id                
                WHERE
                    `p`.`clinic_id` IN ($ids) $search
                ORDER BY
                    `cr`.`updated_at`
                DESC"
            );

            $chatRoomList = $command->queryAll();

            //            $patients = Patient::find()
            //                    ->byClinicIdsIn($clinicIds)
            //                     ->byStatusNotDeleted('deleted')
            //                    ->all();
            //            $patientIds = [];
            //            foreach ($patients as $patient) {
            //                $patientIds[] = $patient->id;
            //            }
            //
            //            $chatRoomList = ChatRoom::find()->byPatientIdIn($patientIds);
            //
            //            if (isset($param['search_string'])) {
            //                $chatRoomList->likeRoomOrMember($param['search_string']);
            //            }
            //            $chatRoomList = $chatRoomList->orderBy([
            //                        'chat_room.updated_at' => SORT_DESC
            //                    ])
            //                    ->all();
            if (!empty($chatRoomList)) {
                # return room list
                $mainArray = [];
                foreach ($chatRoomList as $key => $value) {
                    $data = [];
                    $data = $value;
                    $data['created_by'] = User::find()->byId($value['created_by'])->one();
                    $data['room_members'] = ChatRoomMember::find()->byRoom($value['id'])->byMemberUserIdNot(yii::$app->user->id)->all();
                    $data['room_image_url'] = !empty($value['image']) ? Utility::checkRoomImageExist($value['image'], 'room-image') : \yii::getAlias('@images') . '/group-icon.jpg';
                    $joinStatus = ChatRoomMember::find()->byMemberUserId(\yii::$app->user->id)->byRoom($value['id'])->one();
                    $data['join_status'] = !empty($joinStatus) ? $joinStatus['status'] : '';
                    $data["unread_message_count"] = ChatRoom::getUnreadCount($value['id'], yii::$app->user->id);
                    $mainArray[] = $data;
                }
                return $mainArray;
            } else {
                return [];
            }
        } catch (\Exception $e) {

            return $e->__toString();
        }
    }

    public static function getUserId($id)
    {
        $user = \common\models\User::find()->where(['id' => $id])->one();
        $userDetail = [];
        if (!empty($user)) {
            if ($user->user_role == 'patient') {
                $userData = Patient::find()->where(['user_id' => $id])->one();
                $userDetail['user_id'] = $userData->id;
            } elseif ($user->user_role == 'doctor') {
                $userData = Doctor::find()->where(['user_id' => $id])->one();
                $userDetail['user_id'] = $userData->id;
            }
            $userDetail['user_role'] = $user->user_role;
            return $userDetail;
        } else {
            return Utility::apiError('201', 'invalid_params');
        }
    }

    public static function validMemberClinicAndScheduler($roomId)
    {
        $data = array();
        $user_id = \yii::$app->user->id;
        $chatRoom = ChatRoom::find()->byId($roomId)->one();

        $patientDtl = Patient::find()->byId($chatRoom['patient_id'])->one();
        if (Validate::permissionByClinicId($patientDtl['clinic_id'])) {
            $data['chat_room'] = $chatRoom;
            $data['chat_room_member'] = self::getChatRoomMemberNotMe($chatRoom['id']);
            $data['chat_permission'] = false;
            $acceptedBy = ucfirst($chatRoom->statusUpdateBy->first_name) . ' ' . ucfirst($chatRoom->statusUpdateBy->last_name);
            if ($chatRoom->statusUpdateBy->user_role == 'clinic') {
                $clinic = Clinic::find()->where(['user_id' => $chatRoom->statusUpdateBy->id])->one();
                $acceptedBy = ucfirst($clinic->clinic_name);
            }
            $data['accepted_by'] = $acceptedBy;
            return $data;
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * @descH fun() will use for get guest user for room
     * @param $invitee_key , $email
     * @return boolean
     */
    public static function getGuestUser($post)
    {
        if (isset($post['invitee_key']) && isset($post['email'])) {
            $InviteeDtl = self::checkValidGuestUser($post['invitee_key'], $post['email']);
            if (isset($InviteeDtl['room']) && isset($InviteeDtl['user'])) {
                $isAlreadyMember = ChatRoomMember::find()->byMemberUserId($InviteeDtl['user']->id)->byRoom($InviteeDtl['room']->id)->one();
                if (empty($isAlreadyMember)) {
                    $model = new ChatRoomMember();
                    $model->member_user_id = $InviteeDtl['user']->id;
                    $model->room_id = $InviteeDtl['room']->id;
                    $model->status = 'join';
                    $model->save();
                }
                #get room member list
                $room_members = ChatRoomMember::find()->byRoom($InviteeDtl['room']->id)->byMemberUserIdNot($InviteeDtl['user']->id)->all();
                $InviteeDtl['room_members'] = $room_members;
                return $InviteeDtl;
            }
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    public static function checkValidGuestUser($invitee_key, $email)
    {
        if (!empty($invitee_key)) {
            $room = ChatRoom::find()->where(['invitee_key' => $invitee_key])->one();
            if (!empty($room)) {
                $roomId = $room->id;
                $user = User::find()->where(['email' => $email, 'user_role' => 'chat_guest'])->one();
                if (isset($user->id)) {
                    $validInvitee = ChatInvitee::find()->byUserId($user->id)->byRoomId($roomId)->one();
                    if (isset($validInvitee->id)) {

                        $userDevice = new UserDevices();
                        $userDevice->user_id = $user->id;
                        $userDevice->is_loggedin = 1;
                        $userDevice->device_type = 'web';
                        $post['email'] = $email;
                        $userDevice->generateAccessToken($post, $user);
                        $userDevice->save(false);
                        //                        $deviceData = $userDevice->addUserDevice($user->id, $post);

                        return array('room' => $room, 'user' => $user, 'user_device' => $userDevice);
                    }
                }
                return Utility::apiError('403', 'invalid_user_access');
            }
            return Utility::apiError('403', 'invalid_user_access');
        }
        return Utility::apiError('201', 'invalid_params');
    }

    /**
     * @param $params
     * @descA this function is used to end chat
     */
    public static function endChat($params)
    {
        if (isset($params['room_id'])) {
            $chatRoom = ChatRoom::find()->byId($params['room_id'])->one();
            if (isset($chatRoom['id']) && $chatRoom['status'] == self::STATUS_APPROVED) {
                $user_id = yii::$app->user->id;
                if (\yii::$app->user->identity->user_role == 'doctor') {
                    $docotrDtl = Doctor::find()->byUserId($user_id)->one();
                    if ($chatRoom['main_doctor'] == $docotrDtl->id) {
                        try {
                            $validMember = ChatRoomMember::find()->byMemberUserId($user_id)->byRoom($chatRoom['id'])->one();
                            if (isset($validMember['id'])) {
                                # set chatRoom status end chat
                                $chatRoom->status = self::STATUS_ENDCHAT;
                                $chatRoom->status_update_by = $user_id;
                                $chatRoom->save();
                                return $chatRoom;
                            } else {
                                # if patient does not belongs to logged in clinic
                                return Utility::apiError('403', 'invalid_user_access');
                            }
                        } catch (\Exception $e) {
                            return $e->__toString();
                        }
                    } else {
                        return Utility::apiError('403', 'invalid_user_access');
                    }
                } else {
                    # if logged in user is not a doctor
                    return Utility::apiError('403', 'invalid_user_access');
                }
            } else {
                # if chat room does not exist or already approved
                return Utility::apiError('201', 'invalid_params');
            }
        } else {
            # if room_id is not set in params s
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * @descA this function is used to add doctor into room
     * @param $post
     * @return \common\models\base\ChatRoomMessage|array|null
     */
    public static function addDoctorIntoRoom($post)
    {
        if (!empty($post['room_id']) && !empty($post['doctor_id'])) {
            $user_id = yii::$app->user->id;
            $userIdentity = \yii::$app->user->identity->user_role;

            $chatRoom = ChatRoom::find()->byId($post['room_id'])->one();
            $doctor = Doctor::find()->byId($post['doctor_id'])->one();
            if (isset($chatRoom['id']) && isset($doctor['id'])) {

                $validMember = ChatRoomMember::find()->byMemberUserId($user_id)->byRoom($chatRoom['id'])->one();
                if (isset($validMember['id'])) {
                    try {
                        $connection = \Yii::$app->db;
                        $transaction = $connection->beginTransaction();

                        $doctorUser = $doctor->user;
                        $doctorMember = self::addChatRoomMember($doctorUser->id, $chatRoom->id);
                        if (is_object($doctorMember)) {
                            $transaction->rollback();
                            return $doctorMember;
                        }
                        // $chatRoom->save();
                        $msgParams = [];
                        $addedBy = '';
                        switch ($userIdentity) {
                            case 'clinic':
                                $addedBy = '{%clinic_name%}';
                                break;
                            case 'patient':
                                $addedBy = '{%patient_name%}';
                                break;
                            case 'scheduler':
                                $addedBy = '{%scheduler_name%}';
                                break;
                            case 'clinic_admin':
                                $addedBy = '{%clinic_admin_name%}';
                                break;
                            case 'doctor':
                                $addedBy = '{%doctor_name%}';
                                break;
                            default:
                                $addedBy = 'Someone';
                        }
                        $msgParams['message'] = "$addedBy added " . ucfirst($doctor->title) . ". " . ucfirst($doctorUser->first_name) . " " . ucfirst($doctorUser->last_name);
                        $msgParams['room_id'] = $chatRoom->id;
                        $transaction->commit();
                        $message = self::sendMessageToGroup($msgParams, self::TYPE_INFO);

                        return ['room' => $chatRoom, 'message' => $message];
                    } catch (\Exception $e) {
                        $transaction->rollback();
                        return $e->__toString();
                    }
                } else {
                    return Utility::apiError('403', 'invalid_user_access');
                }
            } else {
                return Utility::apiError('201', 'invalid_params');
            }
        } else {
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * @param $params
     * @return mixed
     * @descA this function is used to get room chat if exist
     */
    public static function checkRoomIsAvailable($params)
    {
        $user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'patient') {
            if (isset($params['main_doctor'])) {
                try {
                    $patient = Patient::find()->byUserId($user_id)->one();
                    $chatRoom = ChatRoom::getRoomExist($patient->id, $params['main_doctor']);
                    if (!empty($chatRoom)) {
                        # return room if already exist
                        return [
                            'is_room_available' => true,
                            'item' => $chatRoom
                        ];
                    } else {
                        return [
                            'is_room_available' => false,
                            'item' => array()
                        ];
                    }
                } catch (\Exception $e) {
                    return $e->__toString();
                }
            } else {
                return Utility::apiError('201', 'invalid_params');
            }
        }
    }

    /**
     * @param $params
     * @return mixed
     * @descH this function is use for modify the chat list data for mobile user
     */
    public static function getChatRoomListApi($params)
    {
        $pageSize = !empty($params['page_size']) ? $params['page_size'] : 10;
        $user_id = yii::$app->user->id;
        # if logged in user is patient
        if (\yii::$app->user->identity->user_role == 'patient') {
            try {
                $patient = Patient::find()->byUserId($user_id)->one();
                $query = ChatRoom::find()->byPatientId($patient->id);
                if (isset($params['search_string']) && !empty($params['search_string'])) {
                    $query->likeRoomOrMember($params['search_string']);
                }
                $query->orderBy(['chat_room.updated_at' => SORT_DESC]);

                if (isset($params['room_id'])) {
                    # delete unread status if $params['room_id'] is set
                    ChatReadStatus::updateStatus($params['room_id']);
                }

                if (isset($params['pagination']) && $params['pagination'] != '') {
                    # if pagination is true
                    $dataProvider = new ActiveDataProvider([
                        'query' => $query,
                        'pagination' => [
                            'pageSize' => $pageSize,
                        ]
                    ]);
                    $returnData = self::modifyChatList($dataProvider->getModels());
                    $dataProvider->setModels($returnData);
                    return $dataProvider;
                } else {
                    $chatRoomList = $query->all();
                    if (!empty($chatRoomList)) {
                        # return room list
                        return $data = self::modifyChatList($chatRoomList);
                    } else {
                        return [];
                    }
                }
            } catch (\Exception $e) {
                return $e->__toString();
            }
        } else if (\yii::$app->user->identity->user_role == 'doctor') {
            try {
                $doctor = Doctor::find()->byUserId($user_id)->one();
                # at doctor side fetch only approved messages requests
                $query = ChatRoom::find()
                    ->join('join', 'chat_room_member crm', 'crm.room_id=chat_room.id')
                    ->where(['crm.member_user_id' => $user_id])
                    // ->byMainDoctor($doctor->id)
                    ->byStatus(self::STATUS_APPROVED);
                if (isset($params['search_string']) && $params['search_string'] != '') {
                    $query->likeRoomOrMember($params['search_string']);
                }
                if (isset($params['clinic_id']) && !empty($params['clinic_id'])) {
                    $clinic = Clinic::find()->byUserId($params['clinic_id'])->one();
                    $patients = Patient::find()
                        ->byClinicId($clinic->id)
                        ->all();
                    $patientIds = [];
                    foreach ($patients as $patient) {
                        $patientIds[] = $patient->id;
                    }

                    $query->byPatientIdIn($patientIds);
                }
                $query->orderBy(['chat_room.updated_at' => SORT_DESC]);

                if (isset($params['room_id'])) {
                    # delete unread status if $params['room_id'] is set
                    ChatReadStatus::updateStatus($params['room_id']);
                }

                if (isset($params['pagination']) && $params['pagination'] != '') {
                    # if pagination is true
                    $dataProvider = new ActiveDataProvider([
                        'query' => $query,
                        'pagination' => [
                            'pageSize' => $pageSize,
                        ]
                    ]);
                    $returnData = self::modifyChatList($dataProvider->getModels());
                    $dataProvider->setModels($returnData);
                    return $dataProvider;
                } else {
                    $chatRoomList = $query->all();
                    if (!empty($chatRoomList)) {
                        # return room list
                        return $data = self::modifyChatList($chatRoomList);
                    } else {
                        return [];
                    }
                }
            } catch (\Exception $e) {

                return Utility::apiError('201', 'invalid_params');
            }
        } else {
            return Utility::apiError('201', 'invalid_params');
        }
    }

    /**
     * @param $data array
     * @return mixed
     * @descH this function is use for modify the chat list data for mobile user
     */
    public static function modifyChatList($data)
    {

        $mainArray = [];
        if (!empty($data)) {
            foreach ($data as $key => $value) {

                $data = [];
                $data['id'] = $value['id'];
                $data['reason'] = $value['reason'];
                $roomImage = \yii::getAlias('@images') . '/group-icon.jpg';
                if (!empty($value['image'])) {
                    $roomImage = Utility::checkRoomImageExist($value['image'], 'room-image');
                }
                $data['room_image_url'] = $roomImage;
                $data['room_name'] = $value['room_name'];
                $data['status'] = $value['status'];
                $data['main_doctor'] = $value['main_doctor'];
                $data['patient_id'] = $value['patient_id'];
                if (isset($value->patient->clinic) && !empty($value->patient->clinic)) {
                    $data['allow_messaging'] = $value->patient->clinic->allow_messaging;
                } else {
                    $data['allow_messaging'] = 0;
                }
                $data['unread_message_count'] = ChatRoom::getUnreadCount($value['id'], yii::$app->user->id);
                $data['member_join_status'] = '';
                $validMember = ChatRoomMember::find()->byMemberUserId(yii::$app->user->id)->byRoom($value['id'])->one();
                if (!empty($validMember['id'])) {
                    $data['member_join_status'] = $validMember['status'];
                }
                $data['recent_chat'] = ChatRoomMessage::lastMessageAndTime($value['id']);
                $data['group_member'] = self::getRoomMembers($value['id']);
                $mainArray[] = $data;
            }
        }
        return $mainArray;
    }

    /**
     * @param $roomId
     * @return details of members
     * @descH get the members of the room
     */
    public static function getRoomMembers($roomId)
    {
        $members = ChatRoomMember::find()->byRoom($roomId)->byMemberUserIdNot(yii::$app->user->id)->all();
        $mainArray = [];
        if (!empty($members)) {
            foreach ($members as $value) {
                $data = [];
                $data['id'] = $value['id'];
                $data['user_role'] = $value->memberUser->user_role;
                $data['first_name'] = $value->memberUser->first_name;
                $data['last_name'] = $value->memberUser->last_name;
                $data['username'] = $value->memberUser->username;
                $data['member_status'] = $value->status;
                $data['left'] = $value->left_time;
                $data['profile_picture'] = Utility::checkProfileImageExist($value->memberUser->profile_picture);
                $mainArray[] = $data;
            }
        }
        return $mainArray;
    }

    /*
     * @param $doctorId
     * @return boolean value ture/false
     * @desc Delete all chat of selected doctor.
     */

    public static function deleteDoctorChat($doctorId)
    {
        $model = ChatRoom::find()->where(['main_doctor' => $doctorId])->all();
        foreach ($model as $val) {
            self::deleteChatRoomWithDetail($val['id']);
        }
    }

    /*
     * @param $doctorId
     * @return boolean value ture/false
     * @desc Delete all chat of selected doctor.
     */

    public static function deletePatientChat($patientId)
    {
        $model = ChatRoom::find()->where(['patient_id' => $patientId])->all();
        foreach ($model as $val) {
            self::deleteChatRoomWithDetail($val['id']);
        }
    }

    public static function deleteChatRoomWithDetail($roomId)
    {
        $model = ChatRoom::find()->where(['id' => $roomId])->one();
        if (!empty($model)) {
            #delete chat room message
            ChatRoomMessage::deleteAll(['room_id' => $roomId]);
            #delete chat read status
            ChatReadStatus::deleteAll(['room_id' => $roomId]);
            #delete chat invitee
            ChatInvitee::deleteAll(['room_id' => $roomId]);
            #delete chat room member 
            ChatRoomMember::deleteAll(['room_id' => $roomId]);
            #delete chat request
            ChatRequest::deleteAll(['room_id' => $roomId]);
            #delete chat room
            $model->delete();
            return true;
        } else {
            return false;
        }
    }

    /**
     * Ckeck patient clinic message permission at the time of initiate a chat 
     * @param type $userId
     * @return boolean
     */
    public static function getClinicPrevilige($userId)
    {
        if (\yii::$app->user->identity->user_role == 'patient') {
            $patient = Patient::find()->byUserId($userId)->one();
            if ($patient->clinic->allow_messaging) {
                return true;
            }
            return false;
        } else if (\yii::$app->user->identity->user_role == 'clinic') {
            $clinic = Clinic::find()->byUserId($userId)->one();
            if ($clinic->allow_messaging) {
                return true;
            }
            return false;
        }
        return false;
    }

    public static function checkDoctorClinicStatus($chatRoom)
    {
        $chatRoom['patient_id'];
        $patient = Patient::find()->byId($chatRoom['patient_id'])->one();
        if (!isset($patient->id)) {
            return false;
        }
        $clinic_id = $patient['clinic_id'];
        $valid = DoctorClinics::find()->byClinicId($clinic_id)->byDoctorId($chatRoom['main_doctor'])->one();
        if (!isset($valid->id)) {
            return false;
        }

        return true;
    }
}
