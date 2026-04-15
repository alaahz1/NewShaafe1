<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "version_detail".
 *
 * @property integer $id
 * @property string $version_type
 * @property string $version_code
 * @property string $version_name
 * @property string $created_at
 * @property string $updated_at
 */
class VersionDetail extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'version_detail';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['version_type', 'version_code', 'version_name', 'created_at', 'updated_at'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['version_type'], 'string', 'max' => 250],
            [['version_code', 'version_name'], 'string', 'max' => 50],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'version_type' => 'Version Type',
            'version_code' => 'Version Code',
            'version_name' => 'Version Name',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\VersionDetailQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\VersionDetailQuery(get_called_class());
    }
}
