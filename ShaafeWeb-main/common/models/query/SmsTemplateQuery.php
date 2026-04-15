<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\SmsTemplate]].
 *
 * @see \common\models\base\SmsTemplate
 */
class SmsTemplateQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\SmsTemplate[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\SmsTemplate|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    public function byTitle($title) {
        return $this->andWhere('title = :title', ['title' => $title]);
    }

}
