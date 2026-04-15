<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "doctors_title".
 *
 * @property int $id
 * @property string $title_id
 * @property string $title
 * @property int $language_id
 * @property string $created_at
 * @property string $updated_at
 */
class DoctorsTitle extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'doctors_title';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['title_id', 'title', 'language_id', 'created_at', 'updated_at'], 'required'],
            [['title'], 'string'],
            [['language_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['title_id'], 'string', 'max' => 100],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title_id' => 'Title ID',
            'title' => 'Title',
            'language_id' => 'Language ID',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\DoctorsTitleQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\DoctorsTitleQuery(get_called_class());
    }
}
