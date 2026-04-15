<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use api\components\Utility;

/**
 * This is the model class for table "patient".
 *
 * @property integer $id
 * @property integer $user_id
 * @property integer $clinic_id
 * @property string $created_at
 *
 * @property User $user
 * @property User $user0
 */
class PatientSurveyFeedback extends base\PatientSurveyFeedback {

    public $updated_at;

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'patient_survey_feedback';
    }

    public function behaviors() {
        return [
            [
                'class' => TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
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

    public function extraFields() {
        $fields = [
            'question_answer' => function ($model) {
                   $question = $model->question->toArray();
                   $question['answer'] = $model->questionOptions;
                   return $question;
             }
        ];
        return $fields;
    }

    public static function find() {
        return new query\PatientQuery(get_called_class());
    }

}
