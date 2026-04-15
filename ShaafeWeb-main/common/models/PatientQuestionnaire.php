<?php

namespace common\models;

use Yii;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use yii\behaviors\TimestampBehavior;

use api\components\Utility;

class PatientQuestionnaire extends base\PatientQuestionnaire {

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
            [['doctor_questionnaire_id', 'patient_id'], 'integer'],
            [['answer'], 'string'],
            [['created_at'], 'safe']
        ];
    }

    public function fields() {
        return ArrayHelper::merge(parent::fields(), [
                    'question_id' => function($model) {
                        return self::getQuestionId($model->doctor_questionnaire_id);
                    },
                    'question' => function($model) {
                        return $model->doctorQuestionnaire->questionnaire;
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
                            
                            if(!$ans){
                                $ans = '';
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

    public static function addQuestionnaire($post, $patient_id) {
        if (count($post) > 0) {
            self::removeQuestionnaireByAttr(['patient_id' => $patient_id]);
            foreach ($post as $val) {
                $model = new PatientQuestionnaire();
                $model->doctor_questionnaire_id=$val['doctor_questionnaire_id'];
                $model->patient_id=$patient_id;
                if(!empty($val['answer'])){
                  $model->answer= serialize($val['answer']);
                 }
                     $model->save(false);
            }
        }
    }

    public static function removeQuestionnaireByAttr($attr) {
        $question = self::deleteAll($attr);
        return 1;
    }

    public static function QuestionnaireAnswers($user_id,$doc_id,$params='') {
        $ans = [];
        $pat_id = \common\models\Patient::find()->select('id')->where(['user_id' =>$user_id])->scalar();
        if(\yii::$app->user->identity->user_role === 'nurse'){
            if(!empty($params['patient_id'])){
               $pat_id =  $params['patient_id'];
            }else{
                $pat_id = '';
            }
        }
        
        if ($pat_id) {
            $questions = self::getQuestionnaireIds($doc_id);
            if ($questions) {
                $ans = self::find()->where(['patient_id' => $pat_id])->andFilterWhere(['IN', 'doctor_questionnaire_id', $questions])->all();
            }
            return $ans;
        } else {
            return Utility::apiResponseError('patient_not_found');
        }
    }
    public static function patientQuestionnaireAnswers($patient_id,$doctor_id) {
        $ans = [];
        $questions = self::getQuestionnaireIds($doctor_id);
        if ($questions) {
            $ans = self::find()->where(['patient_id' => $patient_id])->andFilterWhere(['IN', 'doctor_questionnaire_id', $questions])->all();
        }
        return $ans;

    }

    public static function getQuestionnaireIds($doc_id) {
        $res = \api\models\DoctorQuestionnaires::find()->select('id')->where(['doctor_id' => $doc_id])->all();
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

}
