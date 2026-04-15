<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "subscriber_relation".
 *
 * @property int $id
 * @property string $relation
 * @property string $created_at
 * @property string $updated_at
 *
 * @property SubscriberRelationLanguage[] $subscriberRelationLanguages
 */
class SubscriberRelation extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'subscriber_relation';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['relation', 'created_at', 'updated_at'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['relation'], 'string', 'max' => 30],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'relation' => 'Relation',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubscriberRelationLanguages()
    {
        return $this->hasMany(SubscriberRelationLanguage::className(), ['subscriber_relation_id' => 'id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\SubscriberRelationQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\SubscriberRelationQuery(get_called_class());
    }
}
