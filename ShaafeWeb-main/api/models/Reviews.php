<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use common\models\ReviewRating;
use common\models\PatientAppointment;

/**
 * This is the model class for table "review_rating".
 *
 * @property integer $id
 * @property integer $doctor_id
 * @property integer $patient_id
 * @property integer $rating
 * @property string $review
 * @property string $created_at
 */
class Reviews extends \common\models\ReviewRating {

    /**
     * get All review list for doctor
     * @param type $data
     * @return ActiveDataProvider
     */
    public static function getDoctorReviews($data) {
        $pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
        $query = ReviewRating::find()->where(['doctor_id' => $data['id']]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => $pageSize],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                    'created_at' => SORT_DESC,
                ]
            ],
        ]);
        return $dataProvider;
    }

    public static function saveReviewRating($patient_id, $post) {
        $model = new ReviewRating();
        $model->patient_id = $patient_id;
        $model->load($post, '');
        if ($model->validate()) {
            $model->save(false);
            self::saveRatingNotification($model->patient_id, $model->doctor_id, 'add_rating_review');
        } else {
            return $model;
        }
    }

    public static function saveRatingNotification($patient_id, $doctor_id, $notification_subject) {
        $notification_id = \common\models\Notification::find()->where(['subject' => $notification_subject])->one();  # 8 for add rating and review
        if (isset($notification_id['id'])) {
            $notification['notification_id'] = $notification_id['id'];
        } else {
            $notification['notification_id'] = 0;
        }
        $notification['custom_fields'] = array("patient_id" => $patient_id, "doctor_id" => $doctor_id);

        $doctorInfo = \common\models\Doctor::find()->where(['id' => $doctor_id])->one();
        $notification['to_user_id'] = $doctorInfo['user_id'];
        \api\models\UserNotifications::addDashboardNotification($notification);
    }

    public static function isRatingReview($patient_id, $doctor_id) {
        
        //$appointment = PatientAppointment::find()->where(['doctor_id' => $doctor_id, 'patient_id' => $patient_id,'status'=>'completed'])->all();
        $appointment = PatientAppointment::find()->where(['doctor_id' => $doctor_id, 'patient_id' => $patient_id])->all();
        if (!empty($appointment)) {
            $result = ReviewRating::find()->where(['doctor_id' => $doctor_id, 'patient_id' => $patient_id])->one();
            if (!empty($result)) {
                return false; // patient can not give rating and review
            } else {
                return true;  // patient can give rating and review
            }
        }else{
            // no appointment (completed) patient can not give rating and review
            return false;
        }
    }
    

}
