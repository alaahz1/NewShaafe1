<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "golden_pay_detail".
 *
 * @property integer $id
 * @property string $app_booking_id
 * @property string $payment_key
 * @property string $created_at
 * @property string $updated_at
 */
class GoldenPayDetail extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'golden_pay_detail';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['app_booking_id', 'payment_key', 'created_at', 'updated_at'], 'required'],
            [['payment_key'], 'string'],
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
            'payment_key' => 'Payment Key',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\GoldenPayDetailQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\GoldenPayDetailQuery(get_called_class());
    }
}
