<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use api\components\Utility;


class PatientAppointmentDischarge extends base\PatientAppointmentDischarge {
    
    public function behaviors() {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'value' => new Expression("'" . date('Y-m-d H:i:s') . "'"),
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

     public function rules()
    {
        return [
            [['appointment_id', 'discharge_id'], 'integer'],
            [['created_at'], 'safe'],
            [['appointment_id'], 'exist', 'skipOnError' => true, 'targetClass' => PatientAppointment::className(), 'targetAttribute' => ['appointment_id' => 'id']],
            [['discharge_id'], 'exist', 'skipOnError' => true, 'targetClass' => DischargeSummary::className(), 'targetAttribute' => ['discharge_id' => 'id']],
        ];
    }

    public function fields() {
        $fields1 = parent::fields();
        $fields = [
            'summary' => function ($model) {
                return $model->discharge;
            }
        ];
        return ArrayHelper::merge($fields1, $fields);
    }
    
    public static function find() {
        return new query\PatientAppointmentDischargeQuery(get_called_class());
    }

    

   
}
