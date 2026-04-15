<?php
namespace common\models;

use Yii;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use yii\behaviors\TimestampBehavior;

use api\components\Utility;

class PatientAppointmentPayment extends base\PatientAppointmentPayment {
    
       
    public function behaviors() {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'value' => new \yii\db\Expression("'" . date('Y-m-d H:i:s') . "'"),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at'],
                ],
            ],
            [
                'class' => \api\components\LoggableBehavior::className(),
                'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
                'ignorePrimaryKey' => true, // default false
                'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
                'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
            ]
        ];
    }
   
    public static function find() {
        return new query\PatientAppointmentPaymentQuery(get_called_class());
    }
    
   
    public static function addPaymentResponse($appointment_id,$status,$transaction_id,$amount) {
        
            $model= new PatientAppointmentPayment();
            $model->patient_appointment_id = $appointment_id;
            $model->status=$status;
            $model->transaction_id=$transaction_id;
            $model->amount=$amount;
            if ($model->save()) {
                return true;
            } else {           
               return $model;
            }
            
       
       
    }


}
