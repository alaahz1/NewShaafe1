<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "doctor_invite_email".
 *
 * @property integer $id
 * @property integer $doctor_id
 * @property string $name
 * @property string $email
 * @property string $created_at
 *
 * @property Doctor $doctor
 */
class DoctorInviteEmail extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'doctor_invite_email';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['doctor_id'], 'integer'],
            [['created_at'], 'safe'],
            [['name'], 'string', 'max' => 100],
            [['email'], 'string', 'max' => 50],
            [['doctor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Doctor::className(), 'targetAttribute' => ['doctor_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'doctor_id' => 'Doctor ID',
            'name' => 'Name',
            'email' => 'Email',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctor()
    {
        return $this->hasOne(Doctor::className(), ['id' => 'doctor_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\DoctorInviteEmailQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\DoctorInviteEmailQuery(get_called_class());
    }
}
