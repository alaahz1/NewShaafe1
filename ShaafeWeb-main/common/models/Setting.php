<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "setting".
 *
 * @property integer $id
 * @property string $name
 * @property string $value
 * @property string $created_at
 *
 * @property UserSetting[] $userSettings
 */
class Setting extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'setting';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['created_at'], 'safe'],
            [['name'], 'string', 'max' => 100],
            [['value'], 'string', 'max' => 255],
        ];
    }

    public function behaviors() {
        return [
            // [
            //     'class' => \api\components\LoggableBehavior::className(),
            //     'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
            //     'ignorePrimaryKey' => true, // default false
            //     'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
            //     'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
            // ]
        ];
    }


    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'value' => 'Value',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserSettings()
    {
        return $this->hasMany(UserSetting::className(), ['setting_id' => 'id']);
    }
}
