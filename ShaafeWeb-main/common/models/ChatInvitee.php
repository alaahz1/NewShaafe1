<?php

namespace common\models;

use Yii;
use api\components\Utility;

/**
 * This is the model class for table "chat_invitee".
 *
 * @property integer $id
 * @property integer $room_id
 * @property integer $user_id
 * @property integer $created_by
 * @property string $created_at
 * @property string $updated_at
 *
 * @property ChatRoom $room
 * @property User $user
 * @property User $createdBy
 */
class ChatInvitee extends base\ChatInvitee {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'chat_invitee';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['room_id', 'user_id', 'created_by', 'created_at', 'updated_at'], 'required'],
            [['room_id', 'user_id', 'created_by'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['room_id'], 'exist', 'skipOnError' => true, 'targetClass' => ChatRoom::className(), 'targetAttribute' => ['room_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'room_id' => 'Room ID',
            'user_id' => 'User ID',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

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
     * @return \yii\db\ActiveQuery
     */
    public function getRoom() {
        return $this->hasOne(ChatRoom::className(), ['id' => 'room_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser() {
        return \common\models\User::find()->where(['id' => $this->user_id])->one();
        //return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy() {
        //return $this->hasOne(User::className(), ['id' => 'created_by']);
        return \common\models\User::find()->where(['id' => $this->created_by])->one();
    }

    /**
     * @inheritdoc
     * @return \common\models\query\ChatInviteeQuery the active query used by this AR class.
     */
    public static function find() {
        return new \common\models\query\ChatInviteeQuery(get_called_class());
    }

    /**
     * @desc@ function will use to create new invitee in chat 
     * @param type $post
     * @return boolean
     */
    public static function createInvitee($post) {
        if (\yii::$app->user->identity->user_role == 'doctor') {


            if (isset($post['email']) && !empty($post['email'])) {
                $roomId = $post['room_id'];
                $email = $post['email'];
                /**
                 * condition will check whether the email is already add member id or not 
                 * if not than invitee proccess will continue
                 */
                if (!self::checkEmailIsMemberEmail($roomId, $email)) {
                    /**
                     * $isAlreadyGuestUser containt the already exist chat guest user in the system for the same email
                     */
                    $isAlreadyGuestUser = User::find()->where(['user_role' => 'chat_guest'])->byUserEmail($post['email'])->one();
                    if (!empty($isAlreadyGuestUser)) {
                        $isChatInvitee = ChatInvitee::find()->byRoomId($roomId)->byUserId($isAlreadyGuestUser->id)->one();
                        if (empty($isChatInvitee)) {
                            if (self::create($isAlreadyGuestUser->id, $roomId)) {
                                /**
                                 * send mail to user to let him know about chat  
                                 */
                                self::sendEmailToInvitee($roomId, $email);
                                return true;
                            }
                        }
                        return Utility::apiError('201', 'invitee_already_invited');
                    } else {
                        /**
                         * if user is not found inthe system then create new guest user for chat
                         */
                        $connection = \Yii::$app->db;
                        $transaction = $connection->beginTransaction();
                        try {
                            $model = new User();
                            $model->email = $post['email'];
                            $model->username = \yii::$app->security->generateRandomKey(10);
                            $model->user_role = 'chat_guest';
                            if ($model->save(false)) {

                                if (self::create($model->id, $post['room_id'])) {
                                    /**
                                     * send mail to user to let him know about chat  
                                     */
                                    self::sendEmailToInvitee($roomId, $email);
                                    $transaction->commit();
                                    return true;
                                }
                                $transaction->rollback();
                                return false;
                            } else {
                                $transaction->rollback();
                                return false;
                            }
                        } catch (\Exception $e) {

                            $transaction->rollback();
                            return $e->__toString(); //Utility::apiError('201', 'invalid_params');
                        }
                    }
                }
                return Utility::apiError('201', 'try_diffrent_email');
            }
            return Utility::apiError('201', 'invalid_params');
        }
         return Utility::apiError('403', 'invalid_user_access');
    }

    /**
     * @descH function to use save the user in db
     * @param type $invitee user id
     * @param type $roomId chat room id
     * @return boolean
     */
    public static function create($invitee, $roomId) {

        $model = new ChatInvitee();
        $model->user_id = $invitee;
        $model->room_id = $roomId;
        $model->created_by = \yii::$app->user->id; // created by user id
        if ($model->save(false)) {
//            $member = new ChatRoomMember();
//            $member->member_user_id = $invitee;
//            $member->room_id = $roomId;
//            $member->status = 'join';
//            $member->save(false);
            return true;
        }
        return false;
    }

    /**
     * @descH funtion to use for send mail to user to know him about chat 
     * @param type $roomId
     * @param type $email
     */
    public static function sendEmailToInvitee($roomId, $email) {
        $senderEmail = \yii::$app->params['adminEmail'];
        if (\yii::$app->user->identity->user_role == 'doctor') {
            if (!empty(\yii::$app->user->identity->email)) {
                $senderEmail = \yii::$app->user->identity->email;
            }
        }
        $doctorName = '';
        $doctor = Doctor::find()->where(['user_id' => \yii::$app->user->id])->one();
        if (!empty($doctor)) {
            $doctorName = $doctor['title'] . ' ' . ucfirst($doctor->user->first_name) . ' ' . ucfirst($doctor->user->last_name);
        }
        $chatRoom = ChatRoom::find()->where(['id' => $roomId])->one();
        if (!empty($chatRoom) && !empty($chatRoom->invitee_key)) {

            $invite_url = \Yii::$app->urlManager->createAbsoluteUrl('chat-invite/' . $chatRoom->invitee_key . '?email=' . $email);
            $template = \common\models\EmailTemplate::find()->byTitle('invitee_chat')->one();
            $logo = Utility::clinicTemplateLogo();
            $data = ['{%logo%}' => $logo,
                '{%invitee%}' => 'Invitee',
                '{%invite_link%}' => $invite_url,
                '{%doctor_name%}' => $doctorName,
            ];
            $content = Utility::changeValues($data, $template->content);
            $to = $email;

            Utility::sendEmail($to, $senderEmail, '', "Chat Invite", $content);
            return true;
        }
        return true;
    }

    /**
     * @descH function will use for check whether the email is members email
     * @param type $roomId
     * @param type $email
     * @return boolean
     */
    public static function checkEmailIsMemberEmail($roomId, $email) {
        $roomMembers = ChatRoomMember::find()->byRoom($roomId)->all();
        if (!empty($roomMembers)) {
            foreach ($roomMembers as $value) {
                if ($value->memberUser->email === $email) {
                    return true;
                    break;
                }
            }
            return false;
        }
        return false;
    }

}
