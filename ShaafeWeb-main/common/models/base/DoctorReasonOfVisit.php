<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "speciality".
 *
 * @property integer $id
 * @property string $name
 * @property string $status
 * @property string $created_at
 *
 * @property Doctor[] $doctors
 */
class DoctorReasonOfVisit extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'doctor_reason_of_visit';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['doctor_id', 'reason_of_visit_id'], 'integer'],
            [['reason', 'status'], 'string'],
            [['created_at'], 'safe'],
            [['doctor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Doctor::className(), 'targetAttribute' => ['doctor_id' => 'id']],
            [['reason_of_visit_id'], 'exist', 'skipOnError' => true, 'targetClass' => ReasonOfVisit::className(), 'targetAttribute' => ['reason_of_visit_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'doctor_id' => 'Doctor ID',
            'reason_of_visit_id' => 'Reason Of Visit ID',
            'reason' => 'Reason',
            'created_at' => 'Created At',
            'status' => 'Status',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctor()
    {
        return $this->hasOne(Doctor::className(), ['id' => 'doctor_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getReasonOfVisit()
    {
        return $this->hasOne(ReasonOfVisit::className(), ['id' => 'reason_of_visit_id']);
    }

    /**
     * @inheritdoc
     * @return DoctorReasonOfVisitQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\DoctorReasonOfVisitQuery(get_called_class());
    }
}
