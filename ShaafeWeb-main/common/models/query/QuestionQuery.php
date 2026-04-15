<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\Question]].
 *
 * @see \common\models\base\Question
 */
class QuestionQuery extends \yii\db\ActiveQuery
{
    public function byId($id)
    {
        return $this->andWhere(['id'=>$id]);
    }
    
    public function byStatusNotDeleted($value)
    {
        return $this->andFilterWhere(['!=','status',$value]);
    }
}
