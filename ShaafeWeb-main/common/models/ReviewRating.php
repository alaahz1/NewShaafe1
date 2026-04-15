<?php

namespace common\models;

use Yii;
use common\models\Patient;
use api\components\Utility;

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
class ReviewRating extends base\ReviewRating {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'review_rating';
    }

    public function extraFields() {
        $fields = [
        'patient' => function ($model) {
          $patient = $model->patient;
            if (!empty($patient)) {
                $data = $model->patient->toArray();
                $user = $patient->user;
                unset($user['password'], $user['auth_key'], $user['password_hash'], $user['password_reset_token']);
                $data['user'] = $user;
                $data['user']['profile_picture'] = Utility::checkProfileImageExist($user->profile_picture);;
                return $data;
            } else {
                return $model->patient;
            }
         },
        ];
        return $fields;
    }

    public static function find() {
        return new query\ReviewRatingQuery(get_called_class());
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['doctor_id', 'patient_id', 'review'], 'required'],
            [['doctor_id', 'patient_id', 'rating'], 'integer'],
            [['review'], 'string'],
            [['created_at'], 'safe'],
            [['patient_id'], 'exist', 'skipOnError' => true, 'targetClass' => Patient::className(), 'targetAttribute' => ['patient_id' => 'id']],
            [['doctor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Doctor::className(), 'targetAttribute' => ['doctor_id' => 'id']],
        ];
    }

    public function behaviors() {
        return [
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
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'doctor_id' => 'Doctor ID',
            'patient_id' => 'Patient ID',
            'rating' => 'Rating',
            'review' => 'Review',
            'created_at' => 'Created At',
        ];
    }

    public static function findReviewsByAttr($attr) {
        $reviewData = self::find()->where($attr)->all();
        return $reviewData;
    }

   

}
