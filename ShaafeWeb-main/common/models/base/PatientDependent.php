<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient_dependent".
 *
 * @property integer $id
 * @property integer $patient_id
 * @property string $dependent_name
 * @property string $dob
 * @property string $relation
 * @property string $gender
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Patient $patient
 */
class PatientDependent extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'patient_dependent';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['patient_id', 'dependent_name', 'dob', 'relation', 'gender', 'created_at', 'updated_at'], 'required'],
            [['patient_id'], 'integer'],
            [['dob', 'created_at', 'updated_at'], 'safe'],
            [['gender'], 'string'],
            [['dependent_name'], 'string', 'max' => 200],
            [['relation'], 'string', 'max' => 20],
            [['patient_id'], 'exist', 'skipOnError' => true, 'targetClass' => Patient::className(), 'targetAttribute' => ['patient_id' => 'id']],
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
            'dependent_name' => 'Dependent Name',
            'dob' => 'Dob',
            'relation' => 'Relation',
            'gender' => 'Gender',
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
     * @inheritdoc
     * @return \common\models\query\PatientDependentQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\PatientDependentQuery(get_called_class());
    }
}
