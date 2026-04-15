<?php

namespace common\models\base;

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
class AuthQuestions extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'auth_questions';
    }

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

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserAuthQuestionAnswers()
    {
        return $this->hasMany(UserAuthQuestionAnswer::className(), ['question_id' => 'id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\AuthQuestionsQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\AuthQuestionsQuery(get_called_class());
    }
}
