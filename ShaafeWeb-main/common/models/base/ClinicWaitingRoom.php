<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "doctor_waiting_room".
 *
 * @property integer $id
 * @property integer $doctor_id
 * @property string $file_name
 * @property string $file_type
 * @property string $created_at
 * @property string $status
 *
 * @property Doctor $doctor
 */
class ClinicWaitingRoom extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'clinic_waiting_room';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['clinic_id'], 'integer'],
            [['created_at','original_name'], 'safe'],
            [['status'], 'string'],
            [['file_type'], 'string', 'max' => 50],
            [['clinic_id'], 'exist', 'skipOnError' => true, 'targetClass' => Clinic::className(), 'targetAttribute' => ['clinic_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'clinic_id' => 'Clinic ID',
            'file_name' => 'File Name',
            'original_name' => 'Original Name',
            'file_type' => 'File Type',
            'created_at' => 'Created At',
            'status' => 'Status',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClinic()
    {
        return $this->hasOne(Clinic::className(), ['id' => 'clinic_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\DoctorWaitingRoomQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\ClinicWaitingRoomQuery(get_called_class());
    }
}
