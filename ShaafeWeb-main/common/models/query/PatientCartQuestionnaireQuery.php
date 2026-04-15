<?php

namespace common\models\query;

use Yii;


class PatientCartQuestionnaireQuery extends \yii\db\ActiveQuery
{
   public function byId($id){
       return $this->andWhere('id = :id', ['id' => $id]);
   } 
  

   
   
   
}
