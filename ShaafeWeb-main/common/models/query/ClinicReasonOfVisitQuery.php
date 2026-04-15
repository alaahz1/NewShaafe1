<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\ClinicReasonOfVisit]].
 *
 * @see \common\models\base\ClinicReasonOfVisit
 */
class ClinicReasonOfVisitQuery extends \yii\db\ActiveQuery {
    /* public function active()
      {
      return $this->andWhere('[[status]]=1');
      } */

    /**
     * @inheritdoc
     * @return \common\models\base\ClinicReasonOfVisit[]|array
     */
    public function all($db = null) {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\ClinicReasonOfVisit|array|null
     */
    public function one($db = null) {
        return parent::one($db);
    }

    public function byStatus($val) {
        return $this->andWhere(['status' => $val]);
    }

    public function byClinic($val) {
        return $this->andWhere(['clinic_id' => $val]);
    }

    public function byId($id) {
        return $this->andWhere(['id' => $id]);
    }

}
