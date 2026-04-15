<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\FlutterwaveDetail]].
 *
 * @see \common\models\base\FlutterwaveDetail
 */
class FlutterwaveDetailQuery extends \yii\db\ActiveQuery
{
    /* public function active()
      {
      return $this->andWhere('[[status]]=1');
      } */

    /**
     * @inheritdoc
     * @return \common\models\base\FlutterwaveDetail[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\FlutterwaveDetail|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    public function byTxref($txref)
    {
        return $this->andWhere(['txref' => $txref]);
    }

    public function byPayment($status)
    {
        return $this->andWhere('payment = :payment', ['payment' => $status]);
    }

    public function byBooking($status)
    {
        return $this->andWhere('booking = :booking', ['booking' => $status]);
    }
    public function byAppBookingId($app_booking_id)
    {
        return $this->andWhere('app_booking_id = :app_booking_id', ['app_booking_id' => $app_booking_id]);
    }
}
