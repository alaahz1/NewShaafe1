<?php

namespace common\models;

use Yii;
use api\components\Utility;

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
class FlutterwaveDetail extends base\FlutterwaveDetail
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

     public function behaviors() {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'value' => Utility::getCurrentTimeZone('UTC'),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                ],
            ],
            
        ];
    }
    
    public static function saveDetail($post){
        $model = new FlutterwaveDetail();
        $model->app_booking_id = $post['app_booking_id'];
        $model->txref = $post['txref'];
        $model->request_param = $post['request_param'];
        $model->booking = $post['booking'];
        $model->payment = $post['payment'];
        $model->save(false);
        return true;
    }
}
