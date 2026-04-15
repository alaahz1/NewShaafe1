<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "user_auth_question_answer".
 *
 * @property int $id
 * @property int $user_id
 * @property int $question_id
 * @property string $answer
 * @property string $created_at
 * @property string $update_at
 *
 * @property User $user
 * @property AuthQuestions $question
 */
class UserAuthQuestionAnswer extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'user_auth_question_answer';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'question_id', 'answer', 'created_at', 'update_at'], 'required'],
            [['user_id', 'question_id'], 'integer'],
            [['answer'], 'string'],
            [['created_at', 'update_at'], 'safe'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            [['question_id'], 'exist', 'skipOnError' => true, 'targetClass' => AuthQuestions::className(), 'targetAttribute' => ['question_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'question_id' => 'Question ID',
            'answer' => 'Answer',
            'created_at' => 'Created At',
            'update_at' => 'Update At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestion()
    {
        return $this->hasOne(AuthQuestions::className(), ['id' => 'question_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\UserAuthQuestionAnswerQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\UserAuthQuestionAnswerQuery(get_called_class());
    }
}
