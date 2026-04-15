<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "reason_of_visit_language".
 *
 * @property integer $id
 * @property integer $reason_id
 * @property integer $language_id
 * @property string $reason
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Languages $language
 * @property ReasonOfVisit $reason0
 */
class ReasonOfVisitLanguage extends base\ReasonOfVisitLanguage
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'reason_of_visit_language';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['reason_id', 'language_id', 'reason', 'created_at', 'updated_at'], 'required'],
            [['reason_id', 'language_id'], 'integer'],
            [['reason'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['language_id'], 'exist', 'skipOnError' => true, 'targetClass' => Languages::className(), 'targetAttribute' => ['language_id' => 'id']],
            [['reason_id'], 'exist', 'skipOnError' => true, 'targetClass' => ReasonOfVisit::className(), 'targetAttribute' => ['reason_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'reason_id' => 'Reason ID',
            'language_id' => 'Language ID',
            'reason' => 'Reason',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLanguage()
    {
        return $this->hasOne(Languages::className(), ['id' => 'language_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getReason0()
    {
        return $this->hasOne(ReasonOfVisit::className(), ['id' => 'reason_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\ReasonOfVisitLanguageQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\ReasonOfVisitLanguageQuery(get_called_class());
    }
}
