<?php

namespace common\models\query;

use Yii;


class DoctorScheduleDaysQuery extends \yii\db\ActiveQuery
{
   public function byId($id){
       return $this->andWhere('id = :id', ['id' => $id]);
   }
     public function byStatus($status){
       return $this->andWhere('status = :status', ['status' => $status]);
   }
   public function byNotStatus($status){
       return $this->andWhere('status != :status', ['status' => $status]);
   }
   

  
}
