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
class EmailTemplateLanguage extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'email_template_language';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['email_template_id', 'language_id', 'content', 'created_at'], 'required'],
            [['email_template_id', 'language_id'], 'integer'],
            [['language_id'], 'exist', 'skipOnError' => true, 'targetClass' => Languages::className(), 'targetAttribute' => ['language_id' => 'id']],
            [['email_template_id'], 'exist', 'skipOnError' => true, 'targetClass' => EmailTemplate::className(), 'targetAttribute' => ['email_template_id' => 'id']],
            [['content'], 'string'],
            [['created_at'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'email_template_id' => 'Email Template ID',
            'language_id' => 'Language ID',
            'content' => 'Content',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\EmailTemplateLanguageQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\EmailTemplateLanguageQuery(get_called_class());
    }
    
     /**
     * @return \yii\db\ActiveQuery
     */
    public function getLanguage()
    {
        return $this->hasOne(Languages::className(), ['id' => 'language_id']);
    }
}
