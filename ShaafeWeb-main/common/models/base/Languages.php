<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "languages".
 *
 * @property integer $id
 * @property string $language_code
 * @property string $name
 * @property string $created_at
 * @property string $update_at
 */
class Languages extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'languages';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['language_code', 'name', 'created_at', 'updated_at'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['language_code'], 'string', 'max' => 50],
            [['name'], 'string', 'max' => 100],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'language_code' => 'Language Code',
            'name' => 'Name',
            'created_at' => 'Created At',
            'updated_at' => 'Update At',
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\LanguagesQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\LanguagesQuery(get_called_class());
    }
}
