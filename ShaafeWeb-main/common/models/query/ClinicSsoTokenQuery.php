<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\ClinicSsoToken]].
 *
 * @see \common\models\base\ClinicSsoToken
 */
class ClinicSsoTokenQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\ClinicSsoToken[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\ClinicSsoToken|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\ClinicSsoToken|array|null
     */
    public function byClinicToken($clinic_token) {
        return $this->andWhere('clinic_token =:clinic_token', ['clinic_token' => $clinic_token]);
    }
}
