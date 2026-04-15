<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "user_devices".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $device_id
 * @property integer $is_loggedin
 * @property string $device_type
 * @property string $certification_type
 * @property string $access_token
 * @property string $created_at
 * @property string $updated_at
 *
 * @property User $user
 */
class UserDevices extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'user_devices';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'is_loggedin'], 'integer'],
            [['device_id', 'device_type'], 'string'],
            [['created_at', 'updated_at','timezone'], 'safe'],
            [['certification_type', 'access_token'], 'string', 'max' => 255],
            [['timezone'], 'string', 'max' => 100],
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
            'device_id' => 'Device ID',
            'is_loggedin' => 'Is Loggedin',
            'device_type' => 'Device Type',
            'certification_type' => 'Certification Type',
            'access_token' => 'Access Token',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return \common\models\User::find()->where(['id' => $this->user_id])->one();        
        //return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
}
