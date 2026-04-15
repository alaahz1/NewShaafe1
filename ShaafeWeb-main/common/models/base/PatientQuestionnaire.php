<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient_questionnaire".
 *
 * @property integer $id
 * @property integer $doctor_questionnaire_id
 * @property integer $patient_id
 * @property string $answer
 * @property string $created_at
 *
 * @property DoctorQuestionnaire $doctorQuestionnaire
 * @property Patient $patient
 */
class PatientQuestionnaire extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'patient_questionnaire';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['doctor_questionnaire_id', 'patient_id'], 'integer'],
            [['answer'], 'string'],
            [['created_at'], 'safe']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'doctor_questionnaire_id' => 'Doctor Questionnaire ID',
            'patient_id' => 'Patient ID',
            'answer' => 'Answer',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctorQuestionnaire()
    {
        return $this->hasOne(DoctorQuestionnaire::className(), ['id' => 'doctor_questionnaire_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatient()
    {
        return $this->hasOne(Patient::className(), ['id' => 'patient_id']);
    }
}
