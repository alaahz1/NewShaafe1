<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\Cart]].
 *
 * @see \common\models\base\Cart
 */
class CartQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\Cart[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\Cart|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * @param $clinicIds|array of clinic ids 
     * @return \common\models\base\Cart|array|null
     */
    public function byClinicIds($clinicIds){
        return $this->join('join', 'cart_clinic c_c', 'c_c.cart_id=cart.id')->andWhere(['in', 'c_c.clinic_id', $clinicIds]);
    }

    
    public function byId($id) {
        return $this->andWhere('cart.id = :id', ['id' => $id]);
    }

    public function byName($name){
        return $this->andFilterWhere(['like','name',$name]);
    }
    
    public function byCreated($createdBy){
        return $this->andWhere('created_by =:created_by ',['created_by'=>$createdBy]);
    }
    
    public function byClinic($clinicId){
        return $this->andWhere('clinic_id =:clinic_id',['clinic_id'=>$clinicId]);
    }
    
    public function bySearchAlphabet($alphabet) {
        return $this->andFilterWhere(['and', ['like', 'name', $alphabet.'%', false]]);
    }    


}
