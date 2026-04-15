<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\db\ActiveRecord;
use api\components\Utility;
use yii\helpers\ArrayHelper;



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
class Notification extends base\Notification
{
   
    public function behaviors() { 
        return [
            [
                'class' => TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at'],
                ],
                'value' => new Expression('NOW()'),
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
    
}
