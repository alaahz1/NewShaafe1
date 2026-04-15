<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient_appointment".
 * 
 */
class Radiology extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'radioloies';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name','created_at'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'created_at' => 'Created At',            
        ];
    }

    /**
     * @inheritdoc
     */
    public static function find() {
        return new \common\models\query\RadiologyQuery(get_called_class());
    }

    
}
