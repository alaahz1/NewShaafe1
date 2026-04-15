<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\ClinicTools]].
 *
 * @see \common\models\base\ClinicTools
 */
class ClinicToolsQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\ClinicTools[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\ClinicTools|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    public function byId($id) {
        return $this->andWhere('id = :id', ['id' => $id]);
    }
    
    public function byClinicId($clinic_id) {
        return $this->andWhere('clinic_id = :clinic_id', ['clinic_id' => $clinic_id]);
    }
}
