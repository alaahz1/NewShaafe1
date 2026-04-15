<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "cart_appointment".
 *
 * @property integer $id
 * @property integer $cart_id
 * @property integer $patient_id
 * @property string $date
 * @property string $timezone
 * @property string $reason_of_visit
 * @property string $status
 * @property string $payment_status
 * @property string $payment_gateway
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Cart $cart
 * @property Patient $patient
 */
class CartAppointment extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'cart_appointment';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['cart_id', 'patient_id', 'date', 'timezone', 'reason_of_visit', 'status', 'payment_status', 'payment_gateway', 'created_at', 'updated_at'], 'required'],
            [['cart_id', 'patient_id'], 'integer'],
            [['date', 'created_at', 'updated_at'], 'safe'],
            [['reason_of_visit', 'status', 'payment_status'], 'string'],
            [['timezone'], 'string', 'max' => 100],
            [['payment_gateway'], 'string', 'max' => 50],
            [['cart_id'], 'exist', 'skipOnError' => true, 'targetClass' => Cart::className(), 'targetAttribute' => ['cart_id' => 'id']],
            [['patient_id'], 'exist', 'skipOnError' => true, 'targetClass' => Patient::className(), 'targetAttribute' => ['patient_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'cart_id' => 'Cart ID',
            'patient_id' => 'Patient ID',
            'date' => 'Date',
            'timezone' => 'Timezone',
            'reason_of_visit' => 'Reason Of Visit',
            'status' => 'Status',
            'payment_status' => 'Payment Status',
            'payment_gateway' => 'Payment Gateway',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCart()
    {
        return $this->hasOne(Cart::className(), ['id' => 'cart_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatient()
    {
        return $this->hasOne(Patient::className(), ['id' => 'patient_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\CartAppointmentQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\CartAppointmentQuery(get_called_class());
    }
}
