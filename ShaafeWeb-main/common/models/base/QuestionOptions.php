<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "question_options".
 *
 * @property integer $id
 * @property integer $question_id
 * @property integer $is_default
 * @property string $name
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Question $question
 */
class QuestionOptions extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'question_options';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['question_id', 'name'], 'required'],
            [['question_id', 'is_default'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['name'], 'string', 'max' => 255],
            [['question_id'], 'exist', 'skipOnError' => true, 'targetClass' => Question::className(), 'targetAttribute' => ['question_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'question_id' => 'Question ID',
            'is_default' => 'Is Default',
            'name' => 'Name',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestion()
    {
        return $this->hasOne(Question::className(), ['id' => 'question_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\QuestionOptionsQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\QuestionOptionsQuery(get_called_class());
    }
}
