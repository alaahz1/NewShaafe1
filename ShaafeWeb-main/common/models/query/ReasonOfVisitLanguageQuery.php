<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\ReasonOfVisitLanguage]].
 *
 * @see \common\models\base\ReasonOfVisitLanguage
 */
class ReasonOfVisitLanguageQuery extends \yii\db\ActiveQuery {
    /* public function active()
      {
      return $this->andWhere('[[status]]=1');
      } */

    /**
     * @inheritdoc
     * @return \common\models\base\ReasonOfVisitLanguage[]|array
     */
    public function all($db = null) {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\ReasonOfVisitLanguage|array|null
     */
    public function one($db = null) {
        return parent::one($db);
    }

    public function byReasonId($id) {
        return $this->andWhere(['reason_id' => $id]);
    }

    public function byLanguageId($id) {
        return $this->andWhere(['language_id' => $id]);
    }
    public function byReason($reason) {
        return $this->andWhere(['reason' => $reason]);
    }

}
