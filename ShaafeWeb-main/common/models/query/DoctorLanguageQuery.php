<?php

namespace common\models\query;

use Yii;


class DoctorLanguageQuery extends \yii\db\ActiveQuery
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
    
    public function byLanguageId($language){
       return $this->andWhere('language_id = :language_id', ['language_id' => $language]);
    }
  
}
