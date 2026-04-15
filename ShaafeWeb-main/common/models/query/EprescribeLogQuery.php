<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\EprescribeLog]].
 *
 * @see \common\models\base\EprescribeLog
 */
class EprescribeLogQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\EprescribeLog[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\EprescribeLog|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
