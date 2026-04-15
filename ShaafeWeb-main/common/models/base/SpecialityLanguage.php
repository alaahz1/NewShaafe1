<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "speciality_language".
 *
 * @property integer $id
 * @property integer $speciality_id
 * @property integer $language_id
 * @property string $speciality_name
 * @property string $careated_at
 * @property string $update_at
 *
 * @property Languages $language
 * @property Speciality $speciality
 */
class SpecialityLanguage extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'speciality_language';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['speciality_id', 'language_id', 'speciality_name', 'created_at', 'updated_at'], 'required'],
            [['speciality_id', 'language_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['speciality_name'], 'string', 'max' => 100],
            [['language_id'], 'exist', 'skipOnError' => true, 'targetClass' => Languages::className(), 'targetAttribute' => ['language_id' => 'id']],
            [['speciality_id'], 'exist', 'skipOnError' => true, 'targetClass' => Speciality::className(), 'targetAttribute' => ['speciality_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'speciality_id' => 'Speciality ID',
            'language_id' => 'Language ID',
            'speciality_name' => 'Speciality Name',
            'created_at' => 'Careated At',
            'updated_at' => 'Update At',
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
     * @return \yii\db\ActiveQuery
     */
    public function getSpeciality()
    {
        return $this->hasOne(Speciality::className(), ['id' => 'speciality_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\SpecialityLanguageQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\SpecialityLanguageQuery(get_called_class());
    }
}
