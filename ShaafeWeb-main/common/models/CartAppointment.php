<?php

namespace common\models;

use Yii;


class CartAppointment extends base\CartAppointment
{
   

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
    public function behaviors() {
        return [
            [
                'class' => \api\components\LoggableBehavior::className(),
                'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
                'ignorePrimaryKey' => true, // default false
                'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
                'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
            ]
        ];
    }

    
}
