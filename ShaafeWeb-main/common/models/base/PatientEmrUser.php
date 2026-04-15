<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient_emr_user".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $data
 * @property string $sent_data
 * @property string $emr_type
 * @property string $created_at
 * @property string $updated_at
 */
class PatientEmrUser extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'patient_emr_user';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'data', 'sent_data', 'emr_type', 'created_at', 'updated_at'], 'required'],
            [['user_id'], 'integer'],
            [['data', 'sent_data', 'emr_type'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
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
            'data' => 'Data',
            'sent_data' => 'Sent Data',
            'emr_type' => 'Emr Type',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\PatientEmrUserQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\PatientEmrUserQuery(get_called_class());
    }
}
