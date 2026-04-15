<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "clinic_admin".
 *
 * @property integer $id
 * @property integer $user_id
 * @property integer $clinic_id
 *
 * @property Clinic $clinic
 * @property User $user
 */
class ClinicAdmin extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'clinic_admin';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'clinic_id'], 'required'],
            [['user_id', 'clinic_id'], 'integer'],
            [['is_favorite'], 'safe'],
            [['clinic_id'], 'exist', 'skipOnError' => true, 'targetClass' => Clinic::className(), 'targetAttribute' => ['clinic_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'clinic_id' => 'Clinic ID',
            'is_favorite' => 'Is Favorite',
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
    public function getUser()
    {
        return \common\models\User::find()->where(['id' => $this->user_id])->one();
        //return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\ClinicAdminQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\ClinicAdminQuery(get_called_class());
    }
}
