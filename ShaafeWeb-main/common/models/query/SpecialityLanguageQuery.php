<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\SpecialityLanguage]].
 *
 * @see \common\models\base\SpecialityLanguage
 */
class SpecialityLanguageQuery extends \yii\db\ActiveQuery {
    /* public function active()
      {
      return $this->andWhere('[[status]]=1');
      } */

    /**
     * @inheritdoc
     * @return \common\models\base\SpecialityLanguage[]|array
     */
    public function all($db = null) {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\SpecialityLanguage|array|null
     */
    public function one($db = null) {
        return parent::one($db);
    }

    public function byLanguageId($id) {
        return $this->andWhere(['language_id' => $id]);
    }

    public function bySpecialityId($id) {
        return $this->andWhere(['speciality_id' => $id]);
    }

}
