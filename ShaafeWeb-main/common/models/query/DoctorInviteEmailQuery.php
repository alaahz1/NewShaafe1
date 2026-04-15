<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\DoctorInviteEmail]].
 *
 * @see \common\models\DoctorInviteEmail
 */
class DoctorInviteEmailQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\DoctorInviteEmail[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\DoctorInviteEmail|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
