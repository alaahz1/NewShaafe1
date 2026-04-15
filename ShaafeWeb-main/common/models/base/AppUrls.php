<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "app_urls".
 *
 * @property integer $id
 * @property integer $clinic_id
 * @property string $device_type
 * @property string $store_url
 * @property string $app_url
 */
class AppUrls extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'app_urls';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['clinic_id', 'device_type', 'store_url', 'app_url'], 'required'],
            [['clinic_id'], 'integer'],
            [['device_type'], 'string'],
            [['store_url', 'app_url'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'clinic_id' => 'Clinic ID',
            'device_type' => 'Device Type',
            'store_url' => 'Store Url',
            'app_url' => 'App Url',
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\AppUrlsQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\AppUrlsQuery(get_called_class());
    }
}
