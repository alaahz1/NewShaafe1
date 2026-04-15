<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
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
class ClinicQuestionnaire extends \yii\db\ActiveRecord
{  
    public $updated_at;
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'clinic_questionnaire';
    }
    
    /**
     * @inheritdoc
     */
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

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['clinic_id', 'questionnaire_id'], 'integer'],
            [['created_at'], 'safe'],
            [['clinic_id'], 'exist', 'skipOnError' => true, 'targetClass' => Clinic::className(), 'targetAttribute' => ['clinic_id' => 'id']],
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
            'clinic_id' => 'Clinic ID',
            'questionnaire_id' => 'Questionnaire ID',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctor()
    {
        return $this->hasOne(Clinic::className(), ['id' => 'clinic_id']);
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
//    public function getPatientQuestionnaires()
//    {
//        return $this->hasMany(PatientQuestionnaire::className(), ['doctor_questionnaire_id' => 'id']);
//    }

    /**
     * @inheritdoc
     * @return \common\models\query\DoctorQuestionnaireQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\DoctorQuestionnaireQuery(get_called_class());
    }
}
