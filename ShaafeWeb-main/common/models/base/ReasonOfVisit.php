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
class ReasonOfVisit extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'reason_of_visit';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
       return [
            [['reason'], 'string'],
            [['created_at'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'reason' => 'Reason',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctorReasonOfVisits()
    {
        return $this->hasMany(DoctorReasonOfVisit::className(), ['reason_of_visit_id' => 'id']);
    }

    /**
     * @inheritdoc
     * @return ReasonOfVisitQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\ReasonOfVisitQuery(get_called_class());
    }
}
