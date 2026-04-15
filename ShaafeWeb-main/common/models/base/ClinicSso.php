<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "clinic_sso".
 *
 * @property integer $id
 * @property integer $clinic_id
 * @property string $key
 * @property string $secret
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Clinic $clinic
 */
class ClinicSso extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'clinic_sso';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['clinic_id', 'key', 'secret', 'created_at', 'updated_at'], 'required'],
            [['clinic_id'], 'integer'],
            [['key', 'secret'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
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
            'key' => 'Key',
            'secret' => 'Secret',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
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
     * @return \common\models\query\ClinicSsoQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\ClinicSsoQuery(get_called_class());
    }
}
