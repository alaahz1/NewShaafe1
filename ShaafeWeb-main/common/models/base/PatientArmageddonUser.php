<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "patient_armageddon_user".
 *
 * @property int $id
 * @property int $user_id
 * @property string $data
 * @property string $sent_data
 * @property string $created_at
 * @property string $updated_at
 *
 * @property User $user
 */
class PatientArmageddonUser extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'patient_armageddon_user';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'data', 'sent_data', 'created_at', 'updated_at'], 'required'],
            [['user_id'], 'integer'],
            [['data', 'sent_data'], 'string'],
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
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
 

    /**
     * @inheritdoc
     * @return \common\models\query\PatientArmageddonUserQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\PatientArmageddonUserQuery(get_called_class());
    }
}
