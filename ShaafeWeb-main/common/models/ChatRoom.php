<?php

namespace common\models;

use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use api\components\Utility;  

/**
 * @descA Chat Room 
 */
class ChatRoom extends base\ChatRoom {
    
    
    
    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['created_by', 'reason', 'status', 'main_doctor', 'patient_id'], 'required'],
            [['created_by', 'status_update_by', 'main_doctor', 'patient_id'], 'integer'],
            [['status', 'private_key'], 'string'],
            [['created_at', 'updated_at', 'status_update_by', 'room_name', 'private_key', 'image', 'invitee_key'], 'safe'],
            [['room_name', 'reason'], 'string', 'max' => 255],
            [['main_doctor'], 'exist', 'skipOnError' => true, 'targetClass' => Doctor::className(), 'targetAttribute' => ['main_doctor' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['patient_id'], 'exist', 'skipOnError' => true, 'targetClass' => Patient::className(), 'targetAttribute' => ['patient_id' => 'id']],
            ['image', 'file', 'skipOnEmpty' => true, 'extensions' => 'jpg, gif, png', 'on' => ['imageupdate']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function behaviors() {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                # insert utc time in created_at and updated_at 
                'value' => Utility::getCurrentTimeZone('UTC'),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => 'updated_at',
                ],
            ],            
            [
                'class' => \common\models\ImageBehavior::className(),                
                'attribute' => 'image',
                'folder' => 'room-image',
                'instanceByName' => true,
                'scenarios' => ['imageupdate'],
                'path' => '@webroot/uploads/room-image',
                'url' => '@webroot/uploads/room-image',
                'createThumbsOnSave'=>true,
                'thumbPath' => '@webroot/uploads/room-image/thumb',
                'thumbUrl' => '@webroot/uploads/room-image/thumb',
                'path250' => '@webroot/uploads/room-image/thumb250',
                'url250' => '@webroot/uploads/room-image/thumb250',
                'thumbs' => [
                    'thumb' => ['width' => 150, 'quality' => 70],
                    // 'preview' => ['width' => 150, 'height' => 150],
                ],
                'thumb250' => [
                    'thumb250' => ['width' => 250, 'quality' => 100],
                ],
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

    /**
     * @return mixed
     * @descA this function is used to return extra field with 
     */
    public function fields() {
        $fields1 = parent::fields();
        $fields = [
            'main_doctor' => function ($model) {
                $main_doctor = $model->mainDoctor;
                $main_doctor->user_id = $main_doctor->user;
                $main_doctor->user_id->profile_picture = Utility::checkProfileImageExist($main_doctor->user_id->profile_picture);
                unset($main_doctor->user_id->auth_key);
                unset($main_doctor->user_id->password);
                unset($main_doctor->user_id->password_hash);
                unset($main_doctor->user_id->password_reset_token);
                return $main_doctor;
            },
            'patient' => function ($model) {
                $patient = $model->patient;
                $patient->user_id = $patient->user;
                $patient->user_id->profile_picture = Utility::checkProfileImageExist($patient->user_id->profile_picture);
                unset($patient->user_id->auth_key);
                unset($patient->user_id->password);
                unset($patient->user_id->password_hash);
                unset($patient->user_id->password_reset_token);
                return $patient;
            },
            'created_by' => function ($model) {
                $createdBy = $model->createdBy;
                $createdBy->profile_picture = Utility::checkProfileImageExist($createdBy->profile_picture);
                unset($createdBy->auth_key);
                unset($createdBy->password);
                unset($createdBy->password_hash);
                unset($createdBy->password_reset_token);
                return $createdBy;
            },
            'clinic' => function ($model) {
                $patient = $model->patient;
                $patient->clinic->logo = Utility::checkLogoImageExist($patient->clinic->logo);
                return $patient->clinic;
            },
            'private_key' => function ($model) {
                return null;
            },
            'room_image_url' => function ($model) {
                if(!empty($model->image)){
                    return Utility::checkRoomImageExist($model->image, 'room-image');
                }
                return $src = \yii::getAlias('@images').'/group-icon.jpg';
                
            },
            'room_members' => function($model) {
                try {
                    $room_members = ChatRoomMember::find()->byRoom($model->id)->byMemberUserIdNot(yii::$app->user->id)->all();
                    return $room_members;
                } catch (\Exception $e) {
                    return [];
                }
            },
            'join_status' => function ($model) {
                $validMember = ChatRoomMember::find()->byMemberUserId(yii::$app->user->id)->byRoom($model->id)->one();
                if (isset($validMember['id'])) {
                    return $validMember['status'];
                } else {
                    return '';
                }
            },
            'is_not_accepted_by_me' => function($model){
              if (yii::$app->user->id && (\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler' || \yii::$app->user->identity->user_role == 'clinic')) {
                  if($model->status === 'approved'){
                      if($model->status_update_by != yii::$app->user->id){
                          return true;
                      }
                  }
              }
              return false;
            },
            'unread_message_count' => function($model){
              if (yii::$app->user->id) {
                  return self::getUnreadCount($model->id,yii::$app->user->id);
              }
              return 0;
            },
            'recent_chat' => function($model){
              return ChatRoomMessage::lastMessageAndTime($model->id);
            },
            
        ];

        return ArrayHelper::merge($fields1, $fields);
    }

    /**
     * @return mixed
     * @descA this function is used to return extra field when parameter passed in url
     */
    public function extraFields() {
        $fields = [
        ];

        return $fields;
    }

    /**
     * @param $patient_id , $main_doctor
     * @return \common\models\base\ChatRoom|array|null
     * @descA this function is used to check room is exist or not for perticular patient and doctor 
     */
    public static function getRoomExist($patient_id, $main_doctor) {
        $data = self::find()->byPatientId($patient_id)->byMainDoctor($main_doctor)->one();
        if (!empty($data)) {
            return $data;
        } else {
            return false;
        }
    }

    /**
     * @param $room_id , $user_id
     * @return mixed
     * @descA this function is used to get unread count IN room  
     */
    public static function getUnreadCount($room_id=0,$user_id=0) {
        if ($user_id && $room_id) {
            try {
                $chatUnreadStatusCountInRoom = ChatReadStatus::find()->byUserId($user_id)->byRoomId($room_id)->count();
                return $chatUnreadStatusCountInRoom;
            } catch (\Exception $e) {
                return $e->__toString();
            }
        } else {
            return 0;
        }
    }
            

}
        