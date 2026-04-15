<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "nurse_clinics".
 *
 * @property integer $id
 * @property integer $clinic_id
 * @property integer $nurse_id
 * @property string $created_at
 *
 * @property Clinic $clinic
 * @property User $nurse
 */
class NurseClinics extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'nurse_clinics';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['clinic_id', 'nurse_id', 'created_at'], 'required'],
            [['clinic_id', 'nurse_id'], 'integer'],
            [['created_at'], 'safe'],
            [['clinic_id'], 'exist', 'skipOnError' => true, 'targetClass' => Clinic::className(), 'targetAttribute' => ['clinic_id' => 'id']],
            [['nurse_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['nurse_id' => 'id']],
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
            'nurse_id' => 'Nurse ID',
            'created_at' => 'Created At',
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
     * @return \yii\db\ActiveQuery
     */
    public function getNurse()
    {
        return $this->hasOne(User::className(), ['id' => 'nurse_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\NurseClinicsQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\NurseClinicsQuery(get_called_class());
    }
}
