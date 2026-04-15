<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "degrees".
 *
 * @property integer $id
 * @property string $degree_id
 * @property integer $language_id
 * @property string $degree
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Languages $language
 */
class Degrees extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'degrees';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['degree_id', 'language_id', 'degree', 'created_at', 'updated_at'], 'required'],
            [['language_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['degree_id', 'degree'], 'string', 'max' => 100],
            [['language_id'], 'exist', 'skipOnError' => true, 'targetClass' => Languages::className(), 'targetAttribute' => ['language_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'degree_id' => 'Degree ID',
            'language_id' => 'Language ID',
            'degree' => 'Degree',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLanguage()
    {
        return $this->hasOne(Languages::className(), ['id' => 'language_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\DegreesQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\DegreesQuery(get_called_class());
    }
}
