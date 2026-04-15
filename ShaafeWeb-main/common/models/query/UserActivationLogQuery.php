<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\UserActivationLog]].
 *
 * @see \common\models\base\UserActivationLog
 */
class UserActivationLogQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\UserActivationLog[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\UserActivationLog|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
