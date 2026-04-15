<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "Questionnaire".
 *
 * @property integer $id
 * @property string $name
 * @property string $created_at
 *
 * @property DoctorQuestionnaire[] $doctorQuestionnaires
 */
class Questionnaire extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'questionnaire';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['created_at'], 'safe'],
            [['name'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctorQuestionnaires()
    {
        return $this->hasMany(DoctorQuestionnaire::className(), ['questionnaire_id' => 'id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\QuestionnaireQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\QuestionnaireQuery(get_called_class());
    }
}
