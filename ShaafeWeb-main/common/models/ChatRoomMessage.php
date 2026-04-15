<?php

namespace common\models;

use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use api\components\Utility;

/**
 * @author Amir Ansari <amira@neuronsolutions.com>
 * @desc Chat Room Message 
 */
class ChatRoomMessage extends base\ChatRoomMessage {

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['room_id', 'from_id', 'message_type'], 'required'],
            [['room_id', 'from_id'], 'integer'],
            [['message', 'message_type'], 'string'],
            [['created_at', 'updated_at', 'media_name', 'message', 'original_media', 'media_size'], 'safe'],
            [['from_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['from_id' => 'id']],
            [['room_id'], 'exist', 'skipOnError' => true, 'targetClass' => ChatRoom::className(), 'targetAttribute' => ['room_id' => 'id']],
            ['media_name', 'file', 'skipOnEmpty' => true,  'checkExtensionByMimeType'=>false, 'extensions' => ['jpg','png','jpeg','pdf','doc', 'docx'], 'on' => ['chatRoomMessage']]
        ];
    }

    /**
     * @inheritdoc
     */
    public function behaviors() {
        return [
            [
                'class' => ImageBehavior::className(),
                'attribute' => 'media_name',
                'folder' => 'room-media',
                'instanceByName' => true,
                'scenarios' => ['chatRoomMessage'],
                'createThumbsOnSave'=>false,
                'path' => '@webroot/uploads/room-media',
                'url' => '@webroot/uploads/room-media'
            ],
            [
                'class' => \api\components\LoggableBehavior::className(),
                'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
                'ignorePrimaryKey' => true, // default false
                'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
                'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
            ]
        ];
    }

    public function beforeSave($insert) {
        $this->created_at=Utility::getCurrentTimeZone('UTC');
        $this->updated_at=Utility::getCurrentTimeZone('UTC');
        if ($this->isNewRecord) {
            $room = ChatRoom::find()->where(['id' => $this->room_id])->one();
            if (!empty($room)) {
                $room->updated_at = Utility::getCurrentTimeZone('UTC'); 
                if ($room->save(false))
                    return true;
                    return false;
            }
        }
    }

    /**
     * @return mixed
     * @descA this function is used to return extra field with 
     */
    public function fields() {
        $fields1 = parent::fields();
        $fields = [
            'user' => function ($model) {
                $user = $model->from;
                if ($user->user_role == 'clinic') {
                    $clinic = Clinic::find()->byUserId($user->id)->one();
                    $user->profile_picture = Utility::checkLogoImageExist($clinic->logo);
                    $user->first_name = ucfirst($clinic->clinic_name);
                } else {
                    $user->profile_picture = Utility::checkProfileImageExist($user->profile_picture);
                }

                unset($user->auth_key);
                unset($user->password);
                unset($user->password_hash);
                unset($user->password_reset_token);
                return $user;
            },
            'message' => function($model) {
                if (!empty($model->message)) {
                    $msg = Utility::decryptSrting($model->message, $model->room->private_key);
                    if ($msg) {
                        # convert info message 
                        return ($model->message_type == 'info') ? self::formInfoMessage($model, $msg) : $msg;
                    }
                    return '';
                }
            },
            'media_url' => function($model) {
                return Utility::checkChatMediaExist($model->media_name);
            }
        ];
        return ArrayHelper::merge($fields1, $fields);
    }

    /**
     * @descA this function is used to convert info message in user readable form
     * @param $model, $message
     * @return text message  
     */
    public static function formInfoMessage($model, $message) {
        
        $fromUser = $model->from;
        if (strpos($message, '{%clinic_name%}') !== false) {
            $clinic = Clinic::find()->byUserId($fromUser->id)->one();
            $clinicName = ucwords($clinic->clinic_name);
            $message = str_replace('{%clinic_name%}', '<b>' . $clinicName . '</b>', $message);
        }
        if (strpos($message, '{%patient_name%}') !== false) {
            $patientName = ucwords($fromUser->first_name) . ' ' . ucwords($fromUser->last_name);
            $message = str_replace('{%patient_name%}', '<b>' . $patientName . '</b>', $message);
        }
        if (strpos($message, '{%scheduler_name%}') !== false) {
            $schedulerName = ucwords($fromUser->first_name) . ' ' . ucwords($fromUser->last_name);
            $message = str_replace('{%scheduler_name%}', '<b>' . $schedulerName . '</b>', $message);
        }
        if (strpos($message, '{%clinic_admin_name%}') !== false) {
            $clinicAdminName = ucwords($fromUser->first_name) . ' ' . ucwords($fromUser->last_name);
            $message = str_replace('{%clinic_admin_name%}', '<b>' . $clinicAdminName . '</b>', $message);
        }
        if (strpos($message, '{%doctor_name%}') !== false) {
            $doctor = Doctor::find()->byUserId($fromUser->id)->one();
            $doctorName = ucfirst($doctor->title) .'. '. ucfirst($fromUser->first_name) .' '. ucfirst($fromUser->last_name);
            $message = str_replace('{%doctor_name%}', '<b>'.$doctorName.'</b>', $message);
        }
        
        return $message;
    }

    public static function downloadMedia($id) {
        if (isset($id)) {
            $data = self::find()->byId($id)->one();
            if (!empty($data)) {
                return $data;
            }
            return false;
        } else {
            # if id is not set in params
            return Utility::apiError('201', 'invalid_params');
        }
    }
    /**
     * @descH get last message and time of message of room
     * @param $roomId
     * @return message and time
     */
    public static function lastMessageAndTime($roomId){
        $chatRoom = ChatRoom::find()->byId($roomId)->one();
        $data = [];
        if(!empty($chatRoom)){
            $isleft = ChatRoomMember::find()->where(['member_user_id' => \yii::$app->user->id, 'status' => 'left'])->byRoom($roomId)->one();
            if(!empty($isleft)){
                $leftTime = $isleft['left_time'];
                $message = self::find()->byRoom($roomId)->beforeLeftTime($leftTime)->orderBy('id desc')->limit(1)->all(); 
            }else{
                $message = self::find()->byRoom($roomId)->orderBy('id desc')->limit(1)->all(); 
            }
               
//            beforeLeftTime
            
            if(!empty($message)){
                $data['message'] = Utility::decryptSrting($message[0]['message'], $chatRoom['private_key']);
                if ($message[0]['message_type']=='info') {
                        $data['message'] = self::formInfoMessage($message[0], $data['message']);
                        $data['message'] = str_replace('<b>','',$data['message']);
                        $data['message'] = str_replace('</b>','',$data['message']);
                        $data['message'] = str_replace('<span>','',$data['message']);
                        $data['message'] = str_replace('</span>','',$data['message']);
                    }
                    if($message[0]['message_type']=='media'){
                        $data['message'] = $message[0]['original_media'];
                    }
                $data['time']=$message[0]['updated_at'];
                $data['message_type']=$message[0]['message_type'];
            }
        }
        return $data;
    }

}
