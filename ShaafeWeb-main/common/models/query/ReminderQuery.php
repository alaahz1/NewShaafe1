<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\Reminder]].
 *
 * @see \common\models\base\Reminder
 */
class ReminderQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\Reminder[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\Reminder|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
