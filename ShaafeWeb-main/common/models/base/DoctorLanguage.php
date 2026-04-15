<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "doctor_speciality".
 *
 * @property integer $id
 * @property integer $doctor_id
 * @property integer $speciality_id
 * @property string $status
 * @property string $created_at
 *
 * @property Doctor $doctor
 * @property Speciality $speciality
 */
class DoctorLanguage extends \yii\db\ActiveRecord {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'doctor_language';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['doctor_id', 'language_id'], 'integer'],
            [['status'], 'string'],
            [['created_at'], 'safe']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'doctor_id' => 'Doctor ID',
            'language_id' => 'Language ID',
            'status' => 'Status',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctor() {
        return $this->hasOne(Doctor::className(), ['id' => 'doctor_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLanguage() {
        return $this->hasOne(Languages::className(), ['id' => 'language_id']);
    }

}
