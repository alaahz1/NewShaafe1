<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use api\components\Utility;
use common\models\UserNotification;
use common\models\Notification;
use common\models\UserDevices;

class UserNotifications extends UserNotification {

    public static function addDashboardNotification($post, $sendto = '') {

        if (!empty($post)) {
            if (isset($post['custom_fields']['appointment_id']) && !empty($post['custom_fields']['appointment_id'])) {

                $appointmentDetail = \common\models\PatientAppointment::find()->byId($post['custom_fields']['appointment_id'])->one();
                if (!empty($appointmentDetail)) {
                    if (!isset($post['custom_fields']['booking_type'])) {
                        $post['custom_fields']['booking_type'] = $appointmentDetail->booking_type;
                    }
                    $post['custom_fields']['entered_by'] = $appointmentDetail->entered_by;
                    $post['custom_fields']['utc_start_time'] = $appointmentDetail->utc_start_time;
                }
                

            }
            $model = new UserNotification();
            $model->from_user_id = Yii::$app->user->id;
            if ($model->load($post, '')) {
                $model->custom_fields = json_encode($post['custom_fields']);
                if (!$model->save(false)) {
                    return $model;
                } else {
                    self::sendPushNotification($post, $sendto);
                    return true;
                }
            } else {
                return Utility::apiError('201', 'notification_not_save');
            }
        } else {
            return false;
        }
    }

    public static function saveDailyNotification($post, $fromUserId) {

        if (!empty($post)) {
            $model = new UserNotification();
            $model->from_user_id = $fromUserId;
            if ($model->load($post, '')) {
                $model->custom_fields = json_encode($post['custom_fields']);
                if (!$model->save(false)) {
                    return $model;
                } else {
                    self::sendPushNotification($post);
                    return true;
                }
            } else {
                return Utility::apiError('201', 'notification_not_save');
            }
        } else {
            return false;
        }
    }

    public static function sendPushNotification($post, $sendto = '') {
        if (isset($post['timezone'])) {
            $timezone = $post['timezone'];
        } else {
            $timezone = 'UTC';
        }
        if (isset($post['to_user_id'])) {
            $id = $post['to_user_id'];
            $post['notification_id'] = Notification::find()->where(['id' => $post['notification_id']])->one();
            $user_devices = UserDevices::find()->byUserId($post['to_user_id'])->orderBy(['id' => SORT_DESC])->one();
            $languageId = '';
            if (!empty($user_devices)) {
                $languageId = $user_devices->language_id;
            }
            $message = UserNotification::getNotificationMessage($post, $timezone, $sendto, $languageId);
            $post['custom_fields']['notification_type'] = $post['notification_id']['subject'];

            $allUnreadNotify = self::find()->byToUserId($id)->byReadStatus('unread')->all();
            $badge = 0;
            if (count($allUnreadNotify) > 0) {
                $badge = count($allUnreadNotify);
            }
            $post['custom_fields']['badge'] = $badge;
            $responseData = $post['custom_fields'];
            Utility::sendPushNotification($id, $message, $responseData, $badge);
        }
    }

}
