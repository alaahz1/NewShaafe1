<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "clinic_sftp_user".
 *
 * @property integer $id
 * @property string $username
 * @property string $password
 * @property integer $clinic_id
 * @property string $created_at
 * @property string $updated_at
 */
class ClinicSftpUser extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'clinic_sftp_user';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['username', 'password', 'clinic_id', 'created_at', 'updated_at'], 'required'],
            [['password'], 'string'],
            [['clinic_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['username'], 'string', 'max' => 150],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Username',
            'password' => 'Password',
            'clinic_id' => 'Clinic ID',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\ClinicSftpUserQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\ClinicSftpUserQuery(get_called_class());
    }
}
