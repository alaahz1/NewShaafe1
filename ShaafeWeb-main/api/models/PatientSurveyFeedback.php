<?php

namespace api\models;

use Yii;
use yii\data\ActiveDataProvider;
//use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use api\components\Utility;

/**
 * This is the model class for table "PatientSurveyFeedback".
 *
 * @property integer $id
 * @property integer $user_id
 * @property integer $clinic_id
 * @property string $created_at
 *
 * @property User $user
 * @property User $user0
 */
class PatientSurveyFeedback extends \common\models\PatientSurveyFeedback {

    public static function saveFeedback($post) {

        $patient_id = self::getPatientId(\Yii::$app->user->id);
        if ($patient_id) {
            $conection = \Yii::$app->db;
            $transaction = $conection->beginTransaction();
            try {
                self::deleteAll(['patient_id'=>$patient_id]);
                foreach ($post as $data) {
                    $model = new PatientSurveyFeedback();
                    $model->load($data, '');
                    //$recd = self::findOne(['patient_id'=>$patient_id,'question_id'=>$data['question_id']]);
                    //if(!$recd){
                        $model->patient_id = $patient_id;
                        if ($model->save()) {

                        } else {
                            $transaction->rollback();
                            return $model;
                        }
                    //}
                }
                $transaction->commit();
                return Utility::apiSuccess('feedback_save');
            } catch (Exception $e) {
                $transaction->rollBack();
                return Utility::apiResponseError('feedback_not_save');
            }
        } else {
            return Utility::apiResponseError('patient_not_found');
        }
    }

    public static function getPatientId($user_id) {
        return \common\models\Patient::find()->select('id')->where(['user_id' => $user_id])->scalar();
    }
    
    /**
     * get selected options of a question by id
     * @param type $model
     * @return type mixed array
     */
    public static function getQuestionSelectedOption($model) {
        if (!empty($model)) {
            $patient_id = self::getPatientId(\Yii::$app->user->id);
            $selectedOptions = PatientSurveyFeedback::find()->select(['question_options_id'])->where(['question_id'=>$model->id,'patient_id'=>$patient_id])->scalar();
            return $selectedOptions;
        } else
            return Utility::apiResponseError('question_not_found');
    }
    
     public static function questionAnswersByPatientId($id) {
         $query = self::find()->where(['patient_id'=>$id]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            //'pagination' => ['pageSize' => $pageSize],
            'pagination' => false ,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                    'created_at' => SORT_DESC,
                ]
            ],
        ]);
        return $dataProvider;
    }

}
