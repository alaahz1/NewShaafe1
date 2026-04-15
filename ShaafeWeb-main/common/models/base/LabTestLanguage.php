<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient_appointment".
 * 
 */
class LabTestLanguage extends \yii\db\ActiveRecord {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'lab_test_language';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['name', 'created_at'], 'safe'],
            [['language_id','lab_test_id'],'integer'],
            [['language_id'], 'exist', 'skipOnError' => true, 'targetClass' => Languages::className(), 'targetAttribute' => ['language_id' => 'id']],
            [['lab_test_id'], 'exist', 'skipOnError' => true, 'targetClass' => LabTest::className(), 'targetAttribute' => ['lab_test_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'language_id' => 'Language ID',
            'radiology_id' => 'Radiology ID',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @inheritdoc
     */
    public static function find() {
        return new \common\models\query\LabTestQuery(get_called_class());
    }

    public function getLabTest() {
        return $this->hasOne(LabTest::className(), ['id' => 'lab_test__id']);
    }
    
    public function getLanguage() {
        return $this->hasOne(Languages::className(), ['id' => 'language_id']);
    }

}
