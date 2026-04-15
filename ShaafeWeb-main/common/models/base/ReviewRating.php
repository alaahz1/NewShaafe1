<?php

namespace common\models\base;

use Yii;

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
class ReviewRating extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'review_rating';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['doctor_id', 'patient_id'], 'required'],
            [['doctor_id', 'patient_id', 'rating'], 'integer'],
            [['review'], 'string'],
            [['created_at'], 'safe'],
            [['patient_id'], 'exist', 'skipOnError' => true, 'targetClass' => Patient::className(), 'targetAttribute' => ['patient_id' => 'id']],
            [['doctor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Doctor::className(), 'targetAttribute' => ['doctor_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'doctor_id' => 'Doctor ID',
            'patient_id' => 'Patient ID',
            'rating' => 'Rating',
            'review' => 'Review',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\ReviewRatingQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\ReviewRatingQuery(get_called_class());
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatient()
    {
       return $this->hasOne(Patient::className(), ['id' => 'patient_id']);
    }
}
