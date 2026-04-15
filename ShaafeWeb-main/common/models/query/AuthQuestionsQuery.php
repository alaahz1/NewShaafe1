<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\AuthQuestions]].
 *
 * @see \common\models\base\AuthQuestions
 */
class AuthQuestionsQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\AuthQuestions[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\AuthQuestions|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
