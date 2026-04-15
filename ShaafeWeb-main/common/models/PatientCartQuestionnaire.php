<?php

namespace common\models;

use Yii;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use yii\behaviors\TimestampBehavior;

use api\components\Utility;

class PatientCartQuestionnaire extends base\PatientCartQuestionnaire {

    public $question_id;

    public function behaviors() {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new \yii\db\Expression("'" . date('Y-m-d H:i:s') . "'"),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at'],
                ],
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
    public function rules() {
        return [
            [['clinic_questionnaire_id', 'patient_id'], 'integer'],
            [['answer'], 'string'],
            [['created_at'], 'safe']
        ];
    }

    public function fields() {
        return ArrayHelper::merge(parent::fields(), [
                    'question_id' => function($model) {
                        return self::getQuestionId($model->clinic_questionnaire_id);
                    },
                    'question' => function($model) {
                        return $model->clinicQuestionnaire->questionnaire;
                    },
                    'answer' => function($model) {
                        try{
                            $ans = unserialize($model->answer);
                            if(isset($ans['date_of_physical_exam']) && $ans['date_of_physical_exam']!=''){
                                $ans['date_of_physical_exam'] = date('Y-m-d',strtotime($ans['date_of_physical_exam']));
                            }
                            for($i=0;$i<=5;$i++){
                                if(isset($ans[$i]['date']) && $ans[$i]['date'] !=''){$ans[$i]['date'] = date('Y-m-d',strtotime($ans[$i]['date']));}
                            }
                            return $ans;                                                                                   
                        }  catch (\Exception $ex){
                            return array();
                        }
                    }
        ]);
    }

    public static function find() {
        return new query\PatientQuestionnaireQuery(get_called_class());
    }

    public static function QuestionnaireAnswers() {
        $ans = [];
        if (Yii::$app->user->identity->user_role === 'patient') {
            $userId = Yii::$app->user->id;
            $patient = \common\models\Patient::find()->where(['user_id' => $userId])->one();
            if ($patient) {
                $questions = self::getQuestionnaireIds($patient->clinic_id);
                if ($questions) {
                    
                    $ans = self::find()->where(['patient_id' => $patient->id])->andFilterWhere(['IN', 'clinic_questionnaire_id', $questions])->all();
                }
                return $ans;
            } else {
                return Utility::apiResponseError('patient_not_found');
            }
        }
    }

    public static function patientQuestionnaireAnswers($patient_id, $clinic_id) {
        $ans = [];
        $questions = self::getQuestionnaireIds($clinic_id);
        if ($questions) {
            $ans = self::find()->where(['patient_id' => $patient_id])->andFilterWhere(['IN', 'clinic_questionnaire_id', $questions])->all();
        }
        return $ans;
    }

    public static function getQuestionnaireIds($clinicId) {
        $res = \api\models\ClinicQuestionnaires::find()->select('id')->where(['clinic_id' => $clinicId])->all();
        $ques_id = array();
        foreach ($res as $key) {
            $ques_id[] = $key->id;
        }
        return $ques_id;
    }

    public static function getQuestionId($id) {
        $res = \api\models\DoctorQuestionnaires::find()->select('questionnaire_id')->where(['id' => $id])->scalar();
        return $res;
    }

    public static function addQuestionnaire($post, $patient_id) {
        if (count($post) > 0) {
            self::removeQuestionnaireByAttr(['patient_id' => $patient_id]);
            foreach ($post as $val) {
                if ($val['clinic_questionnaire_id'] != '') {
                    $model = new PatientCartQuestionnaire();
                    $model->clinic_questionnaire_id = $val['clinic_questionnaire_id'];
                    $model->patient_id = $patient_id;
                    if (!empty($val['answer'])) {
                        $model->answer = serialize($val['answer']);
                    }
                    $model->save(false);
                }
            }
        }
    }

    public static function removeQuestionnaireByAttr($attr) {
        $question = self::deleteAll($attr);
        return 1;
    }

}
