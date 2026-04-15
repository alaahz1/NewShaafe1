<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\QuestionOptions]].
 *
 * @see \common\models\base\QuestionOptions
 */
class QuestionOptionsQuery extends \yii\db\ActiveQuery
{
    public function byQuestionId($value)
    {
        return $this->andWhere(['question_id'=>$value]);
    }
}
