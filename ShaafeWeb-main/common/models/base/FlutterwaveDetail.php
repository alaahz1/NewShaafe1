<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "flutterwave_detail".
 *
 * @property int $id
 * @property string $app_booking_id
 * @property string $txref
 * @property string $request_param
 * @property int $payment
 * @property int $booking
 * @property string $created_at
 * @property string $updated_at
 */
class FlutterwaveDetail extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'flutterwave_detail';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['app_booking_id', 'txref', 'request_param'], 'required'],
            [['txref', 'request_param'], 'string'],
            [['payment', 'booking'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['app_booking_id'], 'string', 'max' => 150],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'app_booking_id' => 'App Booking ID',
            'txref' => 'Txref',
            'request_param' => 'Request Param',
            'payment' => 'Payment',
            'booking' => 'Booking',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\FlutterwaveDetailQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\FlutterwaveDetailQuery(get_called_class());
    }
}
