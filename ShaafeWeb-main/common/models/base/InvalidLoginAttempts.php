<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "invalid_login_attempts".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $ip_address
 * @property string $created_at
 *
 * @property User $user
 */
class InvalidLoginAttempts extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'invalid_login_attempts';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'ip_address', 'created_at'], 'required'],
            [['user_id'], 'integer'],
            [['created_at'], 'safe'],
            [['ip_address'], 'string', 'max' => 20],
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
            'ip_address' => 'Ip Address',
            'created_at' => 'Created At',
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
     * @return \common\models\query\InvalidLoginAttemptsQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\InvalidLoginAttemptsQuery(get_called_class());
    }
}
