<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[DoctorReasonOfVisit]].
 *
 * @see DoctorReasonOfVisit
 */
class DoctorReasonOfVisitQuery extends \yii\db\ActiveQuery {
    
    public function byStatus($val)
    { 
        return $this->andWhere(['status'=>$val]);
    }
    
    public function byDocId($val)
    {
        return $this->andWhere(['doctor_id'=>$val]);
    }

    /**
     * @inheritdoc
     * @return DoctorReasonOfVisit[]|array
     */
    public function all($db = null) {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return DoctorReasonOfVisit|array|null
     */
    public function one($db = null) {
        return parent::one($db);
    }

    public function byId($id) {
        return $this->andWhere(['id' => $id]);
    }

}
