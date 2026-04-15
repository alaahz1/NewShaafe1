<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "emr_list".
 *
 * @property integer $id
 * @property string $emr_name
 * @property string $created_at
 * @property string $updated_at
 */
class EmrList extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'emr_list';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['created_at', 'updated_at'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['emr_name'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'emr_name' => 'Emr Name',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\EmrListQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\EmrListQuery(get_called_class());
    }
}
