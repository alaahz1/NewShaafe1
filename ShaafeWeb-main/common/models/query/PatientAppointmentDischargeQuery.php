<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\PatientAppointmentDischarge]].
 *
 * @see \common\models\base\PatientAppointmentDischarge
 */
class PatientAppointmentDischargeQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\PatientAppointmentDischarge[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\PatientAppointmentDischarge|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
    
    
    public function byAppointmentId($appointment_id){
       return $this->andWhere('appointment_id = :appointment_id', ['appointment_id' => $appointment_id]);
    }
    
    public function byDischargeId($discharge_id){
       return $this->andWhere('discharge_id = :discharge_id', ['discharge_id' => $discharge_id]);
    }
   
}
