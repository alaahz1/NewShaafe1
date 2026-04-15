<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "athena_patient".
 *
 * @property integer $id
 * @property integer $user_id
 * @property integer $athena_patient_id
 * @property string $response
 * @property string $created_at
 * @property string $updated_at
 *
 * @property User $user
 */
class AthenaPatient extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'athena_patient';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'athena_patient_id', 'response', 'created_at'], 'required'],
            [['user_id', 'athena_patient_id'], 'integer'],
            [['response'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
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
            'athena_patient_id' => 'Athena Patient ID',
            'response' => 'Response',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        //return \common\models\User::find($this->user_id);
        return \common\models\User::find()->where(['id' => $this->user_id])->one();
    }

    /**
     * @inheritdoc
     * @return \common\models\query\AthenaPatientQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\AthenaPatientQuery(get_called_class());
    }
}
