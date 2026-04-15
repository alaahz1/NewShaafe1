<?php

namespace common\models\query;

use Yii;

class PatientFilesQuery extends \yii\db\ActiveQuery {

   
    public function byId($id) {
        return $this->andWhere('id = :id', ['id' => $id]);
    }

    public function byStatus($status) {
        return $this->andWhere('status = :status', ['status' => $status]);
    }
    public function byPatientId($id) {
        return $this->andWhere('patient_id = :patient_id', ['patient_id' => $id]);
    }

   
}
