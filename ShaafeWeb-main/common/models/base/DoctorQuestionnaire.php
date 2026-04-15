<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "doctor_questionnaire".
 *
 * @property integer $id
 * @property integer $doctor_id
 * @property integer $questionnaire_id
 * @property string $created_at
 *
 * @property Doctor $doctor
 * @property Questionnaire $questionnaire
 * @property PatientQuestionnaire[] $patientQuestionnaires
 */
class DoctorQuestionnaire extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'doctor_questionnaire';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['doctor_id', 'questionnaire_id'], 'integer'],
            [['created_at'], 'safe'],
            [['doctor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Doctor::className(), 'targetAttribute' => ['doctor_id' => 'id']],
            [['questionnaire_id'], 'exist', 'skipOnError' => true, 'targetClass' => Questionnaire::className(), 'targetAttribute' => ['questionnaire_id' => 'id']],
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
            'questionnaire_id' => 'Questionnaire ID',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctor()
    {
        return $this->hasOne(Doctor::className(), ['id' => 'doctor_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnaire()
    {
        return $this->hasOne(Questionnaire::className(), ['id' => 'questionnaire_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatientQuestionnaires()
    {
        return $this->hasMany(PatientQuestionnaire::className(), ['doctor_questionnaire_id' => 'id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\DoctorQuestionnaireQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\DoctorQuestionnaireQuery(get_called_class());
    }
}
