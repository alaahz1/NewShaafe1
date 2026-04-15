<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient_portal".
 *
 * @property integer $id
 * @property string $filename
 * @property string $original_name
 * @property integer $created_by
 * @property string $created_at
 * @property string $status
 */
class PatientPortal extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'patient_portal';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['created_by'], 'integer'],
            [['created_at'], 'safe'],
            [['status'], 'string'],
            [['filename', 'original_name'], 'string', 'max' => 100],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'filename' => 'Filename',
            'original_name' => 'Original Name',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'status' => 'Status',
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\PatientPortalQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\PatientPortalQuery(get_called_class());
    }
}
