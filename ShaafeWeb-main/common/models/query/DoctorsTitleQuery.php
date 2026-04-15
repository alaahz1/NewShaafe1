<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\DoctorsTitle]].
 *
 * @see \common\models\base\DoctorsTitle
 */
class DoctorsTitleQuery extends \yii\db\ActiveQuery {
    /* public function active()
      {
      return $this->andWhere('[[status]]=1');
      } */

    /**
     * @inheritdoc
     * @return \common\models\base\DoctorsTitle[]|array
     */
    public function all($db = null) {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\DoctorsTitle|array|null
     */
    public function one($db = null) {
        return parent::one($db);
    }

    public function byLanguageId($id) {
        return $this->andWhere(['language_id' => $id]);
    }
    
    public function byTitleId($id) {
        return $this->andWhere(['title_id' => $id]);
    }

}
