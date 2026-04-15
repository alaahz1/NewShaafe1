<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\CartClinic]].
 *
 * @see \common\models\base\CartClinic
 */
class CartClinicQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\CartClinic[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\CartClinic|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
    
    public function byClinicId($clinicId)
    {
        return $this->andWhere(['clinic_id'=>$clinicId]);
    }
    
    public function byCartId($cartId)
    {
        return $this->andWhere(['cart_id'=>$cartId]);
    }
    
    
}
