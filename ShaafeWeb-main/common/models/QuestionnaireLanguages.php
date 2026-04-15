<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "questionnaire_languages".
 *
 * @property int $id
 * @property int $questionnaire_id
 * @property int $language_id
 * @property string $name
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Questionnaire $questionnaire
 * @property Languages $language
 */
class QuestionnaireLanguages extends base\QuestionnaireLanguages
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'questionnaire_languages';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'questionnaire_id', 'language_id', 'name', 'created_at', 'updated_at'], 'required'],
            [['id', 'questionnaire_id', 'language_id'], 'integer'],
            [['name'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['questionnaire_id'], 'exist', 'skipOnError' => true, 'targetClass' => Questionnaire::className(), 'targetAttribute' => ['questionnaire_id' => 'id']],
            [['language_id'], 'exist', 'skipOnError' => true, 'targetClass' => Languages::className(), 'targetAttribute' => ['language_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'questionnaire_id' => 'Questionnaire ID',
            'language_id' => 'Language ID',
            'name' => 'Name',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnaire()
    {
        return $this->hasOne(Questionnaire::className(), ['id' => 'questionnaire_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLanguage()
    {
        return $this->hasOne(Languages::className(), ['id' => 'language_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\QuestionnaireLanguagesQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\QuestionnaireLanguagesQuery(get_called_class());
    }
}
