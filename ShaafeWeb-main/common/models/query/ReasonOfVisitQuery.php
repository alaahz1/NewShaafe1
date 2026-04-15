<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[ReasonOfVisit]].
 *
 * @see ReasonOfVisit
 */
class ReasonOfVisitQuery extends \yii\db\ActiveQuery {
    /* public function active()
      {
      return $this->andWhere('[[status]]=1');
      } */

    public function byDoctorId($doctor_id) {
        return $this->andWhere('doctor_id = :doctor_id', ['doctor_id' => $doctor_id]);
    }
    
    public function byReason($reason) {
        return $this->andFilterWhere(['or', ['like', 'reason', $reason]]);
    }

    /**
     * @inheritdoc
     * @return ReasonOfVisit[]|array
     */
    public function all($db = null) {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return ReasonOfVisit|array|null
     */
    public function one($db = null) {
        return parent::one($db);
    }

}
