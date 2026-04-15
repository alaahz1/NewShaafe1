<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "subscriber_relation_language".
 *
 * @property int $id
 * @property int $subscriber_relation_id
 * @property int $language_id
 * @property string $locale_relation
 * @property string $created_at
 * @property string $updated_at
 *
 * @property SubscriberRelation $subscriberRelation
 * @property Languages $language
 */
class SubscriberRelationLanguage extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'subscriber_relation_language';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['subscriber_relation_id', 'language_id', 'locale_relation', 'created_at', 'updated_at'], 'required'],
            [['subscriber_relation_id', 'language_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['locale_relation'], 'string', 'max' => 30],
            [['subscriber_relation_id'], 'exist', 'skipOnError' => true, 'targetClass' => SubscriberRelation::className(), 'targetAttribute' => ['subscriber_relation_id' => 'id']],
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
            'subscriber_relation_id' => 'Subscriber Relation ID',
            'language_id' => 'Language ID',
            'locale_relation' => 'Locale Relation',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubscriberRelation()
    {
        return $this->hasOne(SubscriberRelation::className(), ['id' => 'subscriber_relation_id']);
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
     * @return \common\models\query\SubscriberRelationLanguageQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\SubscriberRelationLanguageQuery(get_called_class());
    }
}
