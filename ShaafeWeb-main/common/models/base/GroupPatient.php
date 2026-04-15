<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "group_patient".
 *
 * @property integer $id
 * @property integer $group_id
 * @property integer $patient_id
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Patient $patient
 * @property Group $group
 */
class GroupPatient extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'group_patient';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['group_id', 'patient_id', 'created_at', 'updated_at'], 'required'],
            [['group_id', 'patient_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['patient_id'], 'exist', 'skipOnError' => true, 'targetClass' => Patient::className(), 'targetAttribute' => ['patient_id' => 'id']],
            [['group_id'], 'exist', 'skipOnError' => true, 'targetClass' => Group::className(), 'targetAttribute' => ['group_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'group_id' => 'Group ID',
            'patient_id' => 'Patient ID',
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
    public function getGroup()
    {
        return $this->hasOne(Group::className(), ['id' => 'group_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\GroupPatientQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\GroupPatientQuery(get_called_class());
    }
}
