<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient_files".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $filename
 * @property string $filetype
 * @property string $status
 * @property string $created_at
 *
 * @property Patient $patient
 */
class WebrtcLogFiles extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'webrtc_log_files';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id'], 'integer'],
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
            'user_id' => 'User ID',
            'filename' => 'Filename',
            'filetype' => 'Filetype',
            'status' => 'Status',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    // public function getPatient()
    // {
    //     return $this->hasOne(Patient::className(), ['id' => 'patient_id']);
    // }
}
