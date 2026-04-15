<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\PatientEmrLog]].
 *
 * @see \common\models\base\PatientEmrLog
 */
class PatientEmrLogQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\PatientEmrLog[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\PatientEmrLog|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * @param $user_id
     * @return \common\models\base\PatientEmrLog|array|null
     */
    public function byPatientId($patient_id){
        return $this->andWhere('patient_id = :patient_id', ['patient_id' => $patient_id]);
    }

}
