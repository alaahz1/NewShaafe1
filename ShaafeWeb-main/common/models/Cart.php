<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;
use api\components\Utility;

class Cart extends base\Cart {

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['name', 'reason_of_visit', 'questionnaire', 'add_note', 'payment_at_booking', 'created_by'], 'required'],
            [['created_by'], 'integer'],
            [['reason_of_visit', 'questionnaire', 'add_note', 'payment_at_booking'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['name'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function behaviors() {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                # insert utc time in created_at and updated_at 
                'value' => Utility::getCurrentTimeZone('UTC'),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => 'updated_at',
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

    public function fields() {
        $fields1 = parent::fields();
        $fields = array(
            'clinics' => function ($model) {
                $clinicArr = $model->cartClinics;
                if (!empty($model->cartClinics)) {
                    return $clinicArr;
                } else {
                    return [];
                }
            },
                    'doctors' => function ($model) {
                $doctorArr = $model->cartDoctors;
                if (!empty($model->cartDoctors)) {
                    return $doctorArr;
                } else {
                    return [];
                }
            },
                    
                );
                return ArrayHelper::merge($fields1, $fields);
    }
    
    public function extraFields() {
        $fields = [
            'total_doctors' => function ($model) {
                return (int) count($model->cartDoctors);
            },            
        ];
        return $fields;
    }

}
        