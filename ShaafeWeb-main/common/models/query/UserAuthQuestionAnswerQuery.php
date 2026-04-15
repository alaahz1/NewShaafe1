<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\UserAuthQuestionAnswer]].
 *
 * @see \common\models\base\UserAuthQuestionAnswer
 */
class UserAuthQuestionAnswerQuery extends \yii\db\ActiveQuery {
    /* public function active()
      {
      return $this->andWhere('[[status]]=1');
      } */

    /**
     * @inheritdoc
     * @return \common\models\base\UserAuthQuestionAnswer[]|array
     */
    public function all($db = null) {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\UserAuthQuestionAnswer|array|null
     */
    public function one($db = null) {
        return parent::one($db);
    }

    public function byUserId($userId) {
        return $this->andWhere(['user_id'=>$userId]);
    }

}
