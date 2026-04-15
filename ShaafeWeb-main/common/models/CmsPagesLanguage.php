<?php

namespace common\models;

use Yii;
use api\components\Utility;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "email_template_language".
 *
 * @property integer $id
 * @property integer $email_template_id
 * @property integer $language_id
 * @property string $content
 * @property string $created_at
 */
class CmsPagesLanguage extends base\CmsPagesLanguage {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'cms_pages_language';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['cms_id', 'language_id', 'title'], 'required'],
            [['cms_id', 'language_id'], 'integer'],
            [['language_id'], 'exist', 'skipOnError' => true, 'targetClass' => Languages::className(), 'targetAttribute' => ['language_id' => 'id']],
            [['cms_id'], 'exist', 'skipOnError' => true, 'targetClass' => CmsPages::className(), 'targetAttribute' => ['cms_id' => 'id']],
            [['title', 'content'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'cms_id' => 'CMS ID',
            'language_id' => 'Language ID',
            'titile' => 'Title',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function behaviors() {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                # insert utc time in created_at and updated_at 
                'value' => Utility::getCurrentTimeZone('UTC'),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => 'updated_at',
                ],
            ],
        ];
    }

    public function fields() {
        $fields = parent::fields();
        $fields1 = [
            'language' => function ($model) {

                return $model->language;
            }
        ];
        return ArrayHelper::merge($fields1, $fields);
    }

}
