<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "favorite_doctor".
 *
 * @property integer $id
 * @property integer $patient_id
 * @property integer $doctor_id
 * @property integer $is_favorite
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Patient $patient
 * @property Doctor $doctor
 */
class FavoriteDoctor extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'favorite_doctor';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['patient_id', 'doctor_id', 'created_at', 'updated_at'], 'required'],
            [['patient_id', 'doctor_id', 'is_favorite'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['patient_id'], 'exist', 'skipOnError' => true, 'targetClass' => Patient::className(), 'targetAttribute' => ['patient_id' => 'id']],
            [['doctor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Doctor::className(), 'targetAttribute' => ['doctor_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'patient_id' => 'Patient ID',
            'doctor_id' => 'Doctor ID',
            'is_favorite' => 'Is Favorite',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatient()
    {
        return $this->hasOne(Patient::className(), ['id' => 'patient_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctor()
    {
        return $this->hasOne(Doctor::className(), ['id' => 'doctor_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\FavoriteDoctorQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\FavoriteDoctorQuery(get_called_class());
    }
}
