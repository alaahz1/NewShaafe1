<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "clinic_tools".
 *
 * @property integer $id
 * @property integer $clinic_id
 * @property string $name
 * @property string $link
 *
 * @property Clinic $clinic
 */
class DoctorTools extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'doctor_tools';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['clinic_id', 'name', 'link'], 'required'],
            [['clinic_id'], 'integer'],
            [['link'], 'string'],
            [['name'], 'string', 'max' => 150],
            [['clinic_id'], 'exist', 'skipOnError' => true, 'targetClass' => Clinic::className(), 'targetAttribute' => ['clinic_id' => 'id']],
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
            'name' => 'Name',
            'link' => 'Link',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClinic()
    {
        return $this->hasOne(Clinic::className(), ['id' => 'clinic_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\DoctorToolsQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\DoctorToolsQuery(get_called_class());
    }
}
