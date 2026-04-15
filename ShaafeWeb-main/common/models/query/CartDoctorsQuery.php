<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\CartDoctors]].
 *
 * @see \common\models\base\CartDoctors
 */
class CartDoctorsQuery extends \yii\db\ActiveQuery {
    /* public function active()
      {
      return $this->andWhere('[[status]]=1');
      } */

    /**
     * @inheritdoc
     * @return \common\models\base\CartDoctors[]|array
     */
    public function all($db = null) {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\CartDoctors|array|null
     */
    public function one($db = null) {
        return parent::one($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\CartDoctors|array|null
     */
    public function byClinic($clinicId) {
        return $this->andWhere('clinic_id =:clinic_id ', ['clinic_id' => $clinicId]);
    }

    public function byDoctor($doctorId) {
        return $this->andWhere('doctor_id =:doctor_id ', ['doctor_id' => $doctorId]);
    }

    public function byCart($cartId) {
        return $this->andWhere('cart_id =:cart_id ', ['cart_id' => $cartId]);
    }

    public function byDoctorOnline() {
        return $this->join('join', 'doctor d', 'd.id=cart_doctors.doctor_id')->andWhere(['is_online' => 1]);
    }

}
