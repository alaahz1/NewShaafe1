<?php

namespace common\models\query;

use Yii;
use api\components\Utility;

class PatientAppointmentRadiologyQuery extends \yii\db\ActiveQuery {

    public function byId($id) {
        return $this->andWhere('id = :id', ['id' => $id]);
    } 
}
