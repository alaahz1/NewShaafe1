<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "user_activation_log".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $activation_date
 * @property string $termination_date
 * @property integer $created_by
 * @property string $created_at
 * @property string $updated_at
 *
 * @property User $user
 */
class UserActivationLog extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'user_activation_log';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'created_by', 'created_at', 'updated_at'], 'required'],
            [['user_id', 'created_by'], 'integer'],
            [['activation_date', 'termination_date', 'created_at', 'updated_at'], 'safe'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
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
            'activation_date' => 'Activation Date',
            'termination_date' => 'Termination Date',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\UserActivationLogQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\UserActivationLogQuery(get_called_class());
    }
}
