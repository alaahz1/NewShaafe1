<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "user_privileges".
 *
 * @property integer $id
 * @property integer $user_id
 * @property integer $privilege_id
 * @property string $created_at
 * @property string $updated_at
 *
 * @property User $user
 * @property Privileges $privilege
 */
class UserPrivileges extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'user_privileges';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'privilege_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe']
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
            'privilege_id' => 'Privilege ID',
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

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPrivilege()
    {
        return $this->hasOne(Privileges::className(), ['id' => 'privilege_id']);
    }
}
