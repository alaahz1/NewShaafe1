<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "discharge_summary".
 *
 * @property integer $id
 * @property string $filename
 * @property string $original_name
 * @property integer $created_by
 * @property string $created_at
 * @property string $status
 *
 * @property User $createdBy
 */
class DischargeSummary extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'discharge_summary';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['created_by'], 'integer'],
            [['created_at'], 'safe'],
            [['status'], 'string'],
            [['filename', 'original_name'], 'string', 'max' => 100],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'filename' => 'Filename',
            'original_name' => 'Original Name',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'status' => 'Status',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        //return $this->hasOne(User::className(), ['id' => 'created_by']);
        return \common\models\User::find()->where(['id' => $this->created_by])->one();
    }
}
