<?php

namespace common\models\base;

use Yii;


/**
 * This is the model class for table "email_template_language".
 *
 * @property integer $id
 * @property integer $email_template_id
 * @property integer $language_id
 * @property string $content
 * @property string $created_at
 */
class FaqLanguage extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'faq_language';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['faq_id', 'language_id', 'question','answer'], 'required'],
            [['faq_id', 'language_id'], 'integer'],
            [['language_id'], 'exist', 'skipOnError' => true, 'targetClass' => Languages::className(), 'targetAttribute' => ['language_id' => 'id']],
            [['faq_id'], 'exist', 'skipOnError' => true, 'targetClass' => Faq::className(), 'targetAttribute' => ['faq_id' => 'id']],
            [['question','answer'], 'string'],
            [['created_at','updated_at'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'faq_id' => 'Faq ID',
            'language_id' => 'Language ID',
            'question' => 'Question',
            'answer' => 'Answer',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\EmailTemplateLanguageQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\FaqLanguageQuery(get_called_class());
    }
    
     /**
     * @return \yii\db\ActiveQuery
     */
    public function getLanguage()
    {
        return $this->hasOne(Languages::className(), ['id' => 'language_id']);
    }
}
