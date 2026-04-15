<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\db\ActiveRecord;
use api\components\Utility;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use common\models\Notification;
use common\models\Languages;
use common\models\NotificationLanguages;

/**
 * This is the model class for table "doctor".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $title
 * @property string $medical_school
 * @property string $website
 * @property string $residency
 * @property string $fellowship
 * @property integer $specialty_id
 * @property string $degree
 * @property string $npi_number
 * @property integer $reason_for_visit
 * @property integer $update_questionnaire
 * @property integer $payment_mode
 * @property string $mode_of_appointment
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
 *
 * @property User $user
 * @property Speciality $specialty
 * @property DoctorClinics[] $doctorClinics
 * @property DoctorLicense[] $doctorLicenses
 */
class UserNotification extends base\UserNotification {

    public function behaviors() {
        return [
            [
                'class' => TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at'],
                ],
                'value' => Utility::getCurrentTimeZone('UTC'),
            ],
                // [
                //     'class' => \api\components\LoggableBehavior::className(),
                //     'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
                //     'ignorePrimaryKey' => true, // default false
                //     'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
                //     'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
                // ]
        ];
    }

    public function rules() {
        return [
            [['notification_id', 'to_user_id', 'from_user_id'], 'integer'],
            [['read_status', 'status'], 'string'],
            [['created_at', 'custom_fields'], 'safe'],
        ];
    }

    public static function find() {
        return new query\UserNotificationQuery(get_called_class());
    }

    public static function addUserNotification($notification_id, $from_user_id, $custom_fields) {

        $user = User::find()->byType('admin')->all();
        foreach ($user as $val) {
            $notify = new UserNotification();
            $notify->notification_id = $notification_id;
            $notify->from_user_id = $from_user_id;
            $notify->custom_fields = $custom_fields;
            $notify->to_user_id = $val->id;
            $notify->save(false);
        }
        return true;
    }

    public static function getNotificationList($post, $language = '') {
        //$notify = self::find()->byToUserId($post['user_id'])->byReadStatus('unread');
        //$notify = self::find()->byToUserId($post['user_id'])->byReadStatus($status);

        $notify = self::find()->byToUserId($post['user_id']);

        $dataProvider = new ActiveDataProvider([
            'query' => $notify,
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ]
            ],
        ]);

        $data = array();

        $lang = Languages::find()->byLanguageCode($language)->one();
        if (!empty($lang)) {
            $language = $lang->id;
        }

        if ($dataProvider) {
            foreach ($dataProvider->getModels() as $val) {

                $val['custom_fields'] = json_decode($val['custom_fields'], true);
                $val['notification_id'] = Notification::find()->where(['id' => $val['notification_id']])->one();
                $val['notification_id']['message'] = self::getNotificationMessage($val, $post['timezone'], '', $language);
                $profile_image = User::find()->where(['id' => $val['from_user_id']])->one();
                if (isset($profile_image->profile_picture)) {
                    $val['from_user_id'] = Utility::checkProfileImageExist($profile_image->profile_picture);
                } else {
                    $val['from_user_id'] = yii::getAlias('@user_default_image');
                }
                $val['created_at'] = date('m/d/Y h:i A', strtotime(Utility::converToTz($val['created_at'], $post['timezone'], 'UTC')));

                //to check whether doctor_id,clinic_id or patient_id exists saved with this notification or not     
                if ($val['notification_id']['message'] != false) {
                    $data[] = $val;
                }
                //  $data[] = $val;
            }
            $dataProvider->setModels($data);

            #notification status update for api 
            if (isset($post['read_status']) && $post['read_status'] == 1) {
                $notifications = self::find()->where(['to_user_id' => $post['user_id'], 'read_status' => 'unread'])->all();
                if (!empty($notifications)) {
                    foreach ($notifications as $value) {
                        $value->read_status = 'read';
                        $value->save(false);
                    }
                }
            }
            return $dataProvider;
        } else {
            return Utility::apiResponseError('invalid_user_access');
        }
    }

    public static function getNotificationMessage($val, $timezone, $sendto = '', $language = '') {
        $patient_name = '';
        $time = '';
        /**
         * $sendToTimezone End user timezone
         */
        $sendToTimezone = ''; 
        /**
         * Get end user timezone 
         */
        
        if (!empty($sendto)) {  
            if(isset($val['to_user_id']) && $val['to_user_id'] !=''){
                $sendToTimezone = UserDevices::find()->byUserId($val['to_user_id'])->orderBy('id DESC')->one();
            }
        }
        
        
        $formatedLocaleTime = '';
        #if timezone is not set default is UTC
        $sendtoUserTimezone = isset($sendToTimezone['timezone']) ? $sendToTimezone['timezone'] : 'UTC';
        if (isset($val['custom_fields']['patient_id'])) {
            $patient = Patient::find()->where(['id' => $val['custom_fields']['patient_id']])->one();
            if (!empty($patient)) {
                if (isset($patient->user)) {
                    $patient_name = ucfirst($patient->user->first_name) . " " . ucfirst($patient->user->last_name);
                }
            } else {
                return false; // patient_id does not exist
            }
        }

        $doctor_name = '';
        if (isset($val['custom_fields']['doctor_id'])) {
            $doctor = Doctor::find()->where(['id' => $val['custom_fields']['doctor_id']])->one();
            if (!empty($doctor)) {
                $doctor_name = $doctor->title . '.' . " " . ucfirst($doctor->user->last_name);
            } else {
                return false; // doctor_id does not exist
            }
        }
        $clinic_name = '';
        if (isset($val['custom_fields']['clinic_id'])) {
            $clinic = Clinic::find()->where(['id' => $val['custom_fields']['clinic_id']])->one();
            if (!empty($clinic)) {
                $clinic_name = $clinic->clinic_name;
            } else {
                return false; // clinic_id does not exist
            }
        }
        $date_time = '';
        if (isset($val['custom_fields']['date_time'])) {
            
            if ($timezone != '') {
                $fromTz = $timezone;
            } else {
                $fromTz = 'UTC';
            }
            $toTz = 'UTC';
            if ($val['notification_id']['id'] == '4' || $val['notification_id']['id'] == '5' || $val['notification_id']['id'] == '6' || $val['notification_id']['id'] == '7') {
                $date_time = date('Y-m-d H:i:s', strtotime($val['custom_fields']['date_time']));

                if (empty($sendto)) {
                    if ($timezone != '') {
                        $date_time = Utility::converToTz($date_time, $timezone, 'UTC');
                    }
                } else {
                    /**
                     * change time to user's timezone who will get this notification
                     * $timezone logged in user timezone
                     * $sendtoUserTimezone end user's timezone who will get this notification
                     */
                    if(isset($val['custom_fields']['utc_start_time']) && $val['custom_fields']['utc_start_time']!=''){
                        $date_time = date('Y-m-d H:i:s', strtotime($val['custom_fields']['utc_start_time']));
                    }
                    $date_time = Utility::converToTz($date_time,$sendtoUserTimezone,'UTC');
                    
                }
            } else {
                /**   NEED TO SEND DATE TIME TO UTC ONLY **/
                if (empty($sendto)) {
                    if ($timezone != '') {
                        $fromTz = 'UTC';
                        $toTz = $timezone;
                    }
                    $sendtoUserTimezone = 'UTC'; 
                    $date_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($val['custom_fields']['date_time'], $fromTz, $toTz)));
                } else {
                   $sendtoUserTimezone = 'UTC'; 
                   if(isset($val['custom_fields']['utc_start_time']) && $val['custom_fields']['utc_start_time']!=''){
                     $date_time = $val['custom_fields']['utc_start_time'];
                    }
                }
                 
                 
            }
            /**
             * below condition for check whether we are post a notification or get if 
             * if $sendto is empty than change date into user timezone which has provided in api
             */
            $formatedLocaleTime = Utility::changeDateToLocale($date_time);

            $time = Utility::changeTimeToLocale($date_time);

            // $fromTimezone = Utility::TztoCode($date_time,$fromTz);
        }

        $message = '';
        $messageForChange = $val['notification_id']['message'];
        if (!empty($language)) {
            $langNotification = NotificationLanguages::find()->byNotificationId($val['notification_id']['id'])->byLanguageId($language)->one();
            if (!empty($langNotification)) {
                $messageForChange = $langNotification->notification_message;
            }
        }

        if ($val['notification_id']['subject'] == 'book_appointment' || $val['notification_id']['subject'] == 'cancel_appointment' || $val['notification_id']['subject'] == 'accept_appointment' || $val['notification_id']['subject'] == 'reject_appointment' || $val['notification_id']['subject'] == 'reschedule_appointment') {
 
            $data = json_decode($messageForChange, true);
            if (isset($sendto) && $sendto != "") {
                $message = $data[$sendto];
            } else {

                if (\yii::$app->user->identity->user_role == 'clinic') {
                    if (isset($data['clinic'])) {
                        $message = $data['clinic'];
                    }
                }
                if (\yii::$app->user->identity->user_role == 'doctor') {
                    if (isset($data['doctor'])) {
                        $message = $data['doctor'];
                    }
                }
                if (\yii::$app->user->identity->user_role == 'patient') {
                    if (isset($data['patient'])) {
                        $message = $data['patient'];
                    }
                }
            }
            if (\yii::$app->user->identity->user_role == 'clinic_admin' || \yii::$app->user->identity->user_role == 'scheduler') {
                if ($sendto != '' && isset($data[$sendto])) {
                    $message = $data[$sendto];
                }
            }
        } else {
            $message = $messageForChange;
        }

        $setTime = $sendtoUserTimezone;
        if (empty($sendto)) {
            $setTime = '';
        }
        $message = str_replace('{%patient_name%}', $patient_name, $message);
        $message = str_replace('{%doctor_last_name%}', $doctor_name, $message);
        $message = str_replace('{%clinic_name%}', $clinic_name, $message);
        //$message = str_replace('{%appointment_date%}', date('Y-m-d', strtotime($date_time)), $message);
        $message = str_replace('{%appointment_date%}', $formatedLocaleTime, $message);
        
        $message = str_replace('{%appointment_time%}', $time . ' ' . $setTime, $message);

        return $message;
    }

    public static function deleteNotification($id) {
        $model = self::find()->where(['id' => $id])->one();
        if (!empty($model)) {
            if ($model->delete()) {
                return true;
            }
        } else {
            return false;
        }
    }

    public static function enableEnterAppointment($post) {
        $user = User::find()->byType('admin')->all();
        $notification_id = Notification::find()->select('id')->where(['subject' => 'enter_appointment'])->one();
        foreach ($user as $val) {
            $notify = new UserNotification();
            $notify->notification_id = $notification_id['id'];
            $notify->from_user_id = $val->id;
            $notify->custom_fields = json_encode(array("doctor_id" => $post['doctor_id'], "patient_id" => $post['patient_id'], "appointment_id" => $post['id'], "date_time" => $post['utc_start_time']));
            $notify->to_user_id = Yii::$app->user->id;
            $notify->save(false);
        }
        return true;
    }

    public static function setNotificationStatusAsRead($post) {
        $notifications = self::find()->where(['to_user_id' => $post['user_id'], 'read_status' => 'unread'])->all();
        if (!empty($notifications)) {
            foreach ($notifications as $value) {
                $value->read_status = 'read';
                $value->save(false);
            }
            return true;
        } else {
            return false;
        }
    }

    public static function getAllUnreadNotifications($post) {
        $result = self::find()->byToUserId($post['user_id'])->byReadStatus('unread')->all();
        if (!empty($result)) {
            return count($result);
        } else {
            return false;
        }
    }

}
