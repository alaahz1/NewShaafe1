<?php

namespace common\models\query;

use Yii;


class DoctorClinicsQuery extends \yii\db\ActiveQuery
{
   public function byId($id){
       return $this->andWhere('doctor_clinics.id = :id', ['id' => $id]);
   }
     public function byStatus($status){
       return $this->andWhere('doctor_clinics.status = :status', ['status' => $status]);
   }
   public function byNotStatus($status){
       return $this->andWhere('doctor_clinics.status != :status', ['status' => $status]);
   }
   
   public function byClinicId($clinic_id){
       return $this->andWhere('doctor_clinics.clinic_id = :clinic_id', ['clinic_id' => $clinic_id]);
   }
   
   public function findByDoctorId($doctor_id){
       return $this->andWhere('doctor_clinics.doctor_id = :doctor_id', ['doctor_id' => $doctor_id]);
   }
   
   public function byNotDoctorId($doctor_id){
       return $this->andWhere('doctor_clinics.doctor_id != :doctor_id', ['doctor_id' => $doctor_id]);
   }
   
   public function byDoctorId($doctor_id){
       return $this->andWhere('doctor_clinics.doctor_id = :doctor_id and status=:status', ['doctor_id' => $doctor_id,'status'=>'active']);
   }
  
}
