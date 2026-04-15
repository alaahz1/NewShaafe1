<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\GoldenPayDetail]].
 *
 * @see \common\models\base\GoldenPayDetail
 */
class GoldenPayDetailQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\GoldenPayDetail[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    public function byAppBookingId($app_booking_id) {
        return $this->andWhere('app_booking_id = :app_booking_id', ['app_booking_id' => $app_booking_id]);
    }
    public function byPaymentKey($payment_key) {
        return $this->andWhere('payment_key = :payment_key', ['payment_key' => $payment_key]);
    }
    
    public function byPayment($status) {
        return $this->andWhere('payment = :payment', ['payment' => $status]);
    }
    
    public function byBooking($status) {
        return $this->andWhere('booking = :booking', ['booking' => $status]);
    }
    
    /**
     * @inheritdoc
     * @return \common\models\base\GoldenPayDetail|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
