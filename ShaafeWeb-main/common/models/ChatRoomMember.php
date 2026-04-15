<?php

namespace common\models;

use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use api\components\Utility;

/**
 * @author Amir Ansari <amira@neuronsolutions.com>
 * @desc Chat Room Member 
 */
class ChatRoomMember extends base\ChatRoomMember {

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['member_user_id', 'room_id'], 'required'],
            [['member_user_id', 'room_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['room_id'], 'exist', 'skipOnError' => true, 'targetClass' => ChatRoom::className(), 'targetAttribute' => ['room_id' => 'id']],
            [['member_user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['member_user_id' => 'id']],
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
            'user' => function ($model) {
                $user = $model->memberUser;
                $user->profile_picture = Utility::checkProfileImageExist($user->profile_picture);
                if ($user->user_role == 'clinic') {
                    $clinic = Clinic::find()->byUserId($user->id)->one();
                    $user->profile_picture = Utility::checkLogoImageExist($clinic->logo);
                    $user->first_name = ucfirst($clinic->clinic_name);
                }
                unset($user->auth_key);
                unset($user->password);
                unset($user->password_hash);
                unset($user->password_reset_token);
                return $user;
            }
        ];
        return ArrayHelper::merge($fields1, $fields);
    }
    
    
    /**
     * function wiil use for left the room
     * @param type $post
     * @return boolean
     */
    public static function leftRoom($post) {
        $userId = \yii::$app->user->id;
        $userRole = Utility::getUserRole();
        $userName = ucfirst(\yii::$app->user->identity->first_name).' '.ucfirst(\yii::$app->user->identity->last_name);
        if($userRole=='clinic'){
            $userData = Clinic::find()->where(['user_id'=>$userId])->one();
            $userName = ucfirst($userData['clinic_name']);
        }
        $roomId = $post['room_id'];        
        $chatRoom = ChatRoom::find()->byId($roomId)->one();
        $userDetail = User::find()->byId($userId)->one();
        if(\yii::$app->user->identity->user_role=='doctor'){
            if($userDetail->doctors[0]['id'] === $chatRoom->main_doctor){
                return Utility::apiError('403', 'invalid_user_access');
            }
        }else if(\yii::$app->user->identity->user_role=='patient'){
            if($userDetail->patients[0]['id'] === $chatRoom->patient_id){
                return Utility::apiError('403', 'invalid_user_access');
            }
        }
        if (isset($roomId) && !empty($roomId)) {
            $member = self::find()->where(['member_user_id' => $userId, 'room_id' => $roomId,'status'=>'join'])->one();
            if (!empty($member)) {
                $member->status = 'left';
                $member->left_time = Utility::getCurrentTimeZone('UTC');
                if ($member->save(false)) {
                    $chatMessage = new ChatRoomMessage();
                    $chatMessage->room_id = $roomId;
                    $chatMessage->from_id = $userId;
                    $chatMessage->message = Utility::encryptSrting("<b>$userName</b> has left group", $chatRoom->private_key);
                    $chatMessage->message_type = 'info';
                    if ($chatMessage->validate() && $chatMessage->save()) {
                        \api\models\Chat::messageReadStatus($chatMessage->id, $roomId);
                         return $chatMessage;
                    }
                }
               
            } else {
                return Utility::apiError('403', 'invalid_user_access');
            }
        }
        return Utility::apiError('201', 'invalid_params');
        
    }

}
