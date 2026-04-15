<?php

namespace common\models;

use Yii;
use common\models\QuestionnaireLanguages;
use api\components\Utility;

/**
 * This is the model class for table "questionnaire".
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

    public function behaviors() {
        return [
            [
                'class' => \api\components\LoggableBehavior::className(),
                'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
                'ignorePrimaryKey' => true, // default false
                'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
                'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
            ]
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
    
     public function fields() {
        $field = [
            'id',
            'name' => function($model) {
                $name = $model->name;
                if (isset(\yii::$app->language) && !empty(\yii::$app->language)) {
                    $language = Utility::getLanguage(\yii::$app->language);
                    if (!empty($language)) {
                        $changedName = QuestionnaireLanguages::find()->byLanguageId($language->id)->byQuestionnairId($model->id)->one();
                        if (!empty($changedName)) {
                            $name = $changedName->name;
                        }
                    }
                }
                return $name;
            },
            'created_at'
        ];
        return $field;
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
