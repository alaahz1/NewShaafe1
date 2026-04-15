<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\Speciality]].
 *
 * @see \common\models\base\Speciality
 */
class SpecialtyQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\Speciality[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\Speciality|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
    
     public function byStatus(){
       return $this->andWhere('status = :status', ['status' => 'active']);
   }
}
