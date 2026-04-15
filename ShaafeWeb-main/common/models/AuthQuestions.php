<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "auth_questions".
 *
 * @property int $id
 * @property string $question
 * @property string $created_at
 *
 * @property UserAuthQuestionAnswer[] $userAuthQuestionAnswers
 */
class AuthQuestions extends base\AuthQuestions
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['question', 'created_at'], 'required'],
            [['question'], 'string'],
            [['created_at'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'question' => 'Question',
            'created_at' => 'Created At',
        ];
    }
    
    public function fields() {
        $field = [
            'id',
            'question'
        ];
        return $field; 
        
    }
    
    public static function allQuestions(){
        return self::find()->all();
    }

   
}
