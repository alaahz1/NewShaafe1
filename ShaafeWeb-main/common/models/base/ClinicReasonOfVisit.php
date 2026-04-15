<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "clinic_reason_of_visit".
 *
 * @property integer $id
 * @property integer $clinic_id
 * @property integer $reason_of_visit_id
 * @property string $reason
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Clinic $clinic
 * @property ReasonOfVisit $reasonOfVisit
 */
class ClinicReasonOfVisit extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'clinic_reason_of_visit';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['clinic_id', 'reason_of_visit_id'], 'required'],
            [['clinic_id', 'reason_of_visit_id'], 'integer'],
            [['reason','status'], 'string'],
            [['created_at', 'updated_at','status'], 'safe'],
            [['clinic_id'], 'exist', 'skipOnError' => true, 'targetClass' => Clinic::className(), 'targetAttribute' => ['clinic_id' => 'id']],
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
            'clinic_id' => 'Clinic ID',
            'reason_of_visit_id' => 'Reason Of Visit ID',
            'reason' => 'Reason',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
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
     * @return \yii\db\ActiveQuery
     */
    public function getReasonOfVisit()
    {
        return $this->hasOne(ReasonOfVisit::className(), ['id' => 'reason_of_visit_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\ClinicReasonOfVisitQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\ClinicReasonOfVisitQuery(get_called_class());
    }
}
