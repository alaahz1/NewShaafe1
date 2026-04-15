<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use api\components\Utility;
use api\models\QuestionOptions;
use common\models\Survey;

/**
 * This is the model class for table "question".
 *
 * @property integer $id
 * @property string $name
 * @property integer $created_by
 * @property integer $updated_by
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
 *
 * @property User $createdBy
 * @property User $updatedBy
 * @property QuestionOptions[] $questionOptions
 */
class Question extends \common\models\Question {

    public function extraFields() {
        $fields = parent::extraFields();
        $fields = [
            'options' => function ($model) {
                return self::getQuestionOption($model);
            },
            'selected' => function ($model) {
                return PatientSurveyFeedback::getQuestionSelectedOption($model);
            }
        ];
        return $fields;
    }

    /**
     * create new question and its options
     * @param type $post
     * @return \api\models\User|\api\models\Patient|\api\models\UserAddress
     */
    public static function crateQuestion($post) {

        $model = new Question();
        if (!empty($post)) {
            $model->load($post, '');
            $model->created_by = Yii::$app->user->id;
            if (!$model->validate()) {
                return $model;
            }
            $connection = \Yii::$app->db;
            $transaction = $connection->beginTransaction();
            if ($model->save()) {
                $qst = $model->id;
                foreach ($post['options'] as $opt) {
                    $OptionModel = new QuestionOptions();
                    $OptionModel->load($opt, '');
                    $OptionModel->question_id = $qst;
                    if ($OptionModel->save()) {
                        
                    } else {
                        $transaction->rollBack();
                        return $OptionModel;
                    }
                }
                $transaction->commit();
                return Utility::apiSuccess('create_question');
            } else {
                $transaction->rollBack();
                return $model;
            }
        } else {
            return Utility::apiResponseError('invalid_params');
        }
    }

    /**
     * 
     * @param type $ques_id
     * @param type $post
     * @return mixed
     */

    public static function updateQuestion($ques_id, $post) {
        $model = Question::findOne($ques_id);
        if (!empty($post) && !empty($model)) {
            $model->load($post, '');
            $model->updated_by = yii::$app->user->id;
            $model->attributes = $post;
            if (!$model->validate()) {
                return $model;
            }
            $connection = \Yii::$app->db;
            $transaction = $connection->beginTransaction();
            if ($model->save()) {
                $res = QuestionOptions::deleteAll(['question_id' => $ques_id]);
                foreach ($post['options'] as $opt) {
                    $OptionModel = new QuestionOptions();
                    $OptionModel->load($opt, '');
                    $OptionModel->question_id = $ques_id;
                    if ($OptionModel->save()) {

                    } else {
                        $transaction->rollBack();
                        return $OptionModel;
                    }
                }
                $transaction->commit();
                return Utility::apiSuccess('update_question');
            } else {
                $transaction->rollBack();
                return $model;
            }
        } else {
            return Utility::apiResponseError('question_not_found');
        }
    }

    /**
     * get All question list for admin
     * @param type $data
     * @return ActiveDataProvider
     */
    public static function getQuestionList($data) {
        $pageSize = !empty($data['page_size']) ? $data['page_size'] : 3;
        $query = self::find()->byStatusNotDeleted('deleted');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            //'pagination' => ['pageSize' => $pageSize],
            'pagination' => isset($data['is_pagination']) ? false : ['pageSize' => $pageSize] ,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                    'created_at' => SORT_DESC,
                ]
            ],
        ]);
        return $dataProvider;
    }

    /**
     * delete a question
     * @param type $id
     * @return boolean
     */
    public static function deleteQuestion($id) {
        $userDetail = self::find()->byId($id)->one();
        if (!empty($userDetail)) {
            if ($userDetail->delete()) {
                return true;
            } else {
                return false;
            }
        } else {
            return Utility::apiResponseError('question_not_found');
        }
    }

    /**
     * view question detail by id
     * @param type $id
     * @return type model
     */
    public static function getQuestion($id) {
        $quationDetail = self::find()->select(['id', 'name'])->byId($id)->one();
        if (!empty($quationDetail)) {
            return $quationDetail;
        } else
            return Utility::apiResponseError('question_not_found');
    }

    /**
     * get options of a question by id
     * @param type $model
     * @return type mixed array
     */
    public static function getQuestionOption($model) {
        if (!empty($model)) {
            $quationOptions = QuestionOptions::find()->select(['id', 'name', 'is_default'])->byQuestionId($model->id)->all();
            return $quationOptions;
        } else
            return Utility::apiResponseError('question_not_found');
    }
    
     public static function updateSurveyLink($post) {
        $user =  \common\models\User:: find()->byId(yii::$app->user->id)->one();
        if($user->user_role != 'clinic'){
            return Utility::apiResponseError('invalid_params');
        }
        
        $clinic = \common\models\Clinic::find()->byUserId($user->id)->one();
        if(!isset($clinic->id)){
            return Utility::apiResponseError('invalid_params');
        }
        
        $survey = Survey::find()->byClinicId($clinic->id)->one();
        if(isset($survey->id)){
            #update survey
            if(isset($post['text']) && $post['text'] != ''){
                $survey->survey_text = $post['text'];
                // $survey->save();
            }            
            if(isset($post['link']) && $post['link'] != ''){
                $survey->survey_link = $post['link'];
                // $survey->save();
            }
            if(isset($post['send_in_mail']) && $post['send_in_mail'] != ''){
                $survey->send_in_mail = $post['send_in_mail'];
            }  
            $survey->save();
            return true;
        }else{
            #insert survey
            $model = new Survey();
            $model->survey_link=$post['link'];
            $model->survey_text=$post['text'];
            $model->send_in_mail= (isset($post['send_in_mail'])) ? $post['send_in_mail'] :'';
            $model->clinic_id=$clinic->id;
            if($model->save(FALSE)){
                return true;
            }else{
                return false;
            }
        }
               
        
    }
    
    public static function getSurveyData() {        
        
        $data=array();
        $user =  \common\models\User:: find()->byId(yii::$app->user->id)->one();
        
        if($user->user_role == 'patient'){
                if($user->user_role != 'patient'){
                    return Utility::apiResponseError('invalid_params');
                }
                $patient = \common\models\Patient::find()->byUserId($user->id)->one();
                if(!isset($patient->id)){
                    return Utility::apiResponseError('invalid_params');
                }        
        
                $survey = Survey::find()->byClinicId($patient->clinic_id)->one();
        }else{               
                if($user->user_role != 'clinic'){
                    return Utility::apiResponseError('invalid_params');
                }

                $clinic = \common\models\Clinic::find()->byUserId($user->id)->one();
                if(!isset($clinic->id)){
                    return Utility::apiResponseError('invalid_params');
                }
                $survey = Survey::find()->byClinicId($clinic->id)->one();
        
        }
        
        if(isset($survey->id)){
            $text = $survey->survey_text;
            $link = $survey->survey_link;
            if (!preg_match("~^(?:f|ht)tps?://~i", $survey->survey_link)) {
                    $link = "//" . $survey->survey_link;
                }
            $str = '<a href="'.$link.'" target="_blank">click here</a>';
            $message = str_replace("click here",$str,$text);
            $str = '<a href="'.$link.'" target="_blank">Click here</a>';
            $message = str_replace("Click here",$str,$message);
            $str = '<a href="'.$link.'" target="_blank">Click Here</a>';
            $message = str_replace("Click Here",$str,$message);
            $str = '<a href="'.$link.'" target="_blank">CLICK HERE</a>';
            $message = str_replace("CLICK HERE",$str,$message);
            $data['send_in_mail'] = $survey->send_in_mail;
            $data['text'] = $text;
            $data['link'] = $link;
            $data['message'] = $message;  
        }      
        return $data;
        
    }
    
}
