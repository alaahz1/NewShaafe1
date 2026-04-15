<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\EprescribePatientPharmacies]].
 *
 * @see \common\models\base\EprescribePatientPharmacies
 */
class EprescribePatientPharmaciesQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\EprescribePatientPharmacies[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\EprescribePatientPharmacies|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\EprescribePatientPharmacies|array|null
     */
    public function byPatient($patient_id)
    {
        return $this->andWhere(['patient_id'=>$patient_id]);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\EprescribePatientPharmacies|array|null
     */
    public function byPharmacy($pharmacy_id)
    {
        return $this->andWhere(['pharmacy_id'=>$pharmacy_id]);
    }
    
}
