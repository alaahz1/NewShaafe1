<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "email_template".
 *
 * @property integer $id
 * @property string $title
 * @property string $content
 * @property string $created_at
 */
class EmailTemplate extends \yii\db\ActiveRecord {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'email_template';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['content'], 'string'],
            [['created_at'], 'safe'],
            [['title'], 'string', 'max' => 100]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'content' => 'Content',
            'created_at' => 'Created At',
        ];
    }

    public function getEmailTemplateLanguages() {
        return $this->hasMany(EmailTemplateLanguage::className(), ['email_template_id' => 'id']);
    }

}
