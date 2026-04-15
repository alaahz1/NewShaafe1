<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\UserSetting]].
 *
 * @see \common\models\UserSetting
 */
class UserSettingQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\UserSetting[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\UserSetting|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
