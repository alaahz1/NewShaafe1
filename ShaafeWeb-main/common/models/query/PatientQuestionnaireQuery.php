<?php

namespace common\models\query;

use Yii;


class PatientQuestionnaireQuery extends \yii\db\ActiveQuery
{
   public function byId($id){
       return $this->andWhere('id = :id', ['id' => $id]);
   } 
  

   
   
   
}
