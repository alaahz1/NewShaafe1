<?php

namespace common\models;

use Yii;

class EprescribePatientPharmacies extends base\EprescribePatientPharmacies
{
    
    public function rules()
    {
        return [
            [['patient_id', 'pharmacy_id', 'pharmacy_details'], 'required'],
            [['patient_id', 'pharmacy_id'], 'integer'],
            [['pharmacy_details'], 'string'],
            [['patient_id'], 'exist', 'skipOnError' => true, 'targetClass' => Patient::className(), 'targetAttribute' => ['patient_id' => 'id']],
        ];
    }

    
}
