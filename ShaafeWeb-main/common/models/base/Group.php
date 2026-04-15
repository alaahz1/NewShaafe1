<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "group".
 *
 * @property integer $id
 * @property string $group_name
 * @property integer $clinic_id
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Clinic $clinic
 */
class Group extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'group';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['group_name', 'clinic_id', 'created_at', 'updated_at'], 'required'],
            [['clinic_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['group_name'], 'string', 'max' => 150],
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
            'group_name' => 'Group Name',
            'clinic_id' => 'Clinic ID',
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
     * @return \common\models\query\GroupQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\GroupQuery(get_called_class());
    }
}
