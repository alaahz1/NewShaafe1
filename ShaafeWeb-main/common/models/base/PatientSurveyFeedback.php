<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient_survey_feedback".
 *
 * @property integer $id
 * @property integer $patient_id
 * @property integer $question_id
 * @property integer $question_options_id
 * @property string $created_at
 *
 * @property Question $question
 * @property QuestionOptions $questionOptions
 * @property Patient $patient
 */
class PatientSurveyFeedback extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'patient_survey_feedback';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['patient_id', 'question_id', 'question_options_id'], 'required'],
            [['patient_id', 'question_id', 'question_options_id'], 'integer'],
            [['created_at'], 'safe'],
            [['question_id'], 'exist', 'skipOnError' => true, 'targetClass' => Question::className(), 'targetAttribute' => ['question_id' => 'id']],
            [['question_options_id'], 'exist', 'skipOnError' => true, 'targetClass' => QuestionOptions::className(), 'targetAttribute' => ['question_options_id' => 'id']],
            [['patient_id'], 'exist', 'skipOnError' => true, 'targetClass' => Patient::className(), 'targetAttribute' => ['patient_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'patient_id' => 'Patient ID',
            'question_id' => 'Question ID',
            'question_options_id' => 'Question Options ID',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestion()
    {
        return $this->hasOne(Question::className(), ['id' => 'question_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionOptions()
    {
        return $this->hasOne(QuestionOptions::className(), ['id' => 'question_options_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatient()
    {
        return $this->hasOne(Patient::className(), ['id' => 'patient_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\PatientSurveyFeedbackQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\PatientSurveyFeedbackQuery(get_called_class());
    }
}
