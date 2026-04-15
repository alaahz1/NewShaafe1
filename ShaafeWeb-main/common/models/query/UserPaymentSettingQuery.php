<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\UserPaymentSetting]].
 *
 * @see \common\models\base\UserPaymentSetting
 */
class UserPaymentSettingQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\UserPaymentSetting[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\UserPaymentSetting|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
    
    public function byUserId($user_id) {
        return $this->andWhere('user_id = :user_id', ['user_id' => $user_id]);
    }

    public function byIsUsed() {
        return $this->andWhere('is_used = :is_used', ['is_used' => 1]);
    }

}
