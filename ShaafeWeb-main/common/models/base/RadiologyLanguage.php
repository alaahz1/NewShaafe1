<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient_appointment".
 * 
 */
class RadiologyLanguage extends \yii\db\ActiveRecord {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'radiology_language';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['name', 'created_at'], 'safe'],
            [['language_id','radiology_id'],'integer'],
            [['language_id'], 'exist', 'skipOnError' => true, 'targetClass' => Languages::className(), 'targetAttribute' => ['language_id' => 'id']],
            [['radiology_id'], 'exist', 'skipOnError' => true, 'targetClass' => Radiology::className(), 'targetAttribute' => ['radiology_id' => 'id']],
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
        return new \common\models\query\RadiologyQuery(get_called_class());
    }

    public function getRadiology() {
        return $this->hasOne(Radiology::className(), ['id' => 'radiology_id']);
    }
    
    public function getLanguage() {
        return $this->hasOne(Languages::className(), ['id' => 'language_id']);
    }

}
