<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "eprescribe_user".
 *
 * @property integer $id
 * @property integer $user_id
 * @property integer $data
 * @property string $created_at
 * @property string $updated_at
 *
 * @property User $user
 */
class EprescribeUser extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'eprescribe_user';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'data', 'created_at', 'updated_at'], 'required'],
            [['user_id'], 'integer'],
            [['data', 'sent_data'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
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
            'data' => 'Data',
            'sent_data' => 'Sent Data',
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
     * @return \common\models\query\EprescribeUserQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\EprescribeUserQuery(get_called_class());
    }
}
