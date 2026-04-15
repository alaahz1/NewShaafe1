<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient_files".
 *
 * @property integer $id
 * @property integer $patient_id
 * @property string $filename
 * @property string $filetype
 * @property string $status
 * @property string $created_at
 *
 * @property Patient $patient
 */
class PatientFiles extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'patient_files';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['patient_id'], 'integer'],
            [['status','filetype'], 'string'],
            [['filename'], 'string', 'max' => 100],
            [['created_at'], 'safe']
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
            'filename' => 'Filename',
            'filetype' => 'Filetype',
            'status' => 'Status',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatient()
    {
        return $this->hasOne(Patient::className(), ['id' => 'patient_id']);
    }
}
