<?php

namespace common\models;

use Yii;


class SubscriberRelationLanguage extends base\SubscriberRelationLanguage
{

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

    
}
