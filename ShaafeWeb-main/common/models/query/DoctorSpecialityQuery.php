<?php

namespace common\models\query;

use Yii;


class DoctorSpecialityQuery extends \yii\db\ActiveQuery
{
   /**
     * @inheritdoc
     * @return DoctorLicense[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return DoctorLicense|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
    
    public function bySpecialityId($speciality_id){
       return $this->andWhere('speciality_id = :speciality_id', ['speciality_id' => $speciality_id]);
    }
  
}
