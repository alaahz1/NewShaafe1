<?php
namespace common\models\query;

use Yii;


class PatientAppointmentInsuranceQuery extends \yii\db\ActiveQuery
{
   public function byId($id){
       return $this->andWhere('id = :id', ['id' => $id]);
   } 
   
   public function byPatientId($patient_id) {
        return $this->andWhere('patient_id =:patient_id', ['patient_id' => $patient_id]);
    }
  

   
   
   
}
