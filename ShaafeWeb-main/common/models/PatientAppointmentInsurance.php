<?php
namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use api\components\Utility;

class PatientAppointmentInsurance extends base\PatientAppointmentInsurance {
    
       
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
        return new query\PatientAppointmentInsuranceQuery(get_called_class());
    }
    
   
    public static function addPatientAppointmentInsurance($post,$appointment_id) {
        if($post){
            $post=$post->getAttributes();
            $model= new PatientAppointmentInsurance();
            $model->patient_appointment_id = $appointment_id;
            if($model->load($post, '')){       
            if ($model->save()) {
                return true;
            } else {           
               return $model;
            }
            }else{
                return $model;
            }
        }
       
    }


}
