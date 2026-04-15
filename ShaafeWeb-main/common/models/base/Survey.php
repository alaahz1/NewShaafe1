<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "survey".
 *
 * @property integer $id
 * @property string $survey_text
 * @property string $survey_link
 * @property integer $clinic_id
 *
 * @property Clinic $clinic
 */
class Survey extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'survey';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['survey_text', 'survey_link', 'clinic_id'], 'required'],
            [['survey_text', 'survey_link'], 'string'],
            [['clinic_id'], 'integer'],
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
            'survey_text' => 'Survey Text',
            'survey_link' => 'Survey Link',
            'clinic_id' => 'Clinic ID',
            'send_in_mail' => 'Email the Survey to user after appointment is completed',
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
     * @return \common\models\query\SurveyQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\SurveyQuery(get_called_class());
    }
}
