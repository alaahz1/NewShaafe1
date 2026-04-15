<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\AthenaPatient]].
 *
 * @see \common\models\base\AthenaPatient
 */
class AthenaPatientQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\AthenaPatient[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\AthenaPatient|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
