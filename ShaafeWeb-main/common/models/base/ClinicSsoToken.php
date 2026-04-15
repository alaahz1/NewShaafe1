<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "clinic_sso_token".
 *
 * @property integer $id
 * @property integer $clinic_id
 * @property string $clinic_token
 * @property string $created_at
 * @property string $updated_at
 */
class ClinicSsoToken extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'clinic_sso_token';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['clinic_id', 'clinic_token', 'created_at', 'updated_at'], 'required'],
            [['clinic_id'], 'integer'],
            [['clinic_token'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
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
            'clinic_token' => 'Clinic Token',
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
     * @return \common\models\query\ClinicSsoTokenQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\ClinicSsoTokenQuery(get_called_class());
    }
}
