<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "tiny_url".
 *
 * @property integer $id
 * @property string $url
 * @property string $tiny_url
 * @property string $created_at
 * @property string $updated_at
 */
class TinyUrl extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'tiny_url';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['url', 'tiny_url', 'created_at', 'updated_at'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['url', 'tiny_url'], 'string', 'max' => 256],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'url' => 'Url',
            'tiny_url' => 'Tiny Url',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\TinyUrlQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\TinyUrlQuery(get_called_class());
    }
}
