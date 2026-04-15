<?php

namespace common\models;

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
class EmailTemplateLanguage extends base\EmailTemplateLanguage
{
    

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['email_template_id', 'language_id', 'content', 'created_at'], 'required'],
            [['email_template_id', 'language_id'], 'integer'],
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

    
}
