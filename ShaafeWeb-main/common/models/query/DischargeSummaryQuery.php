<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[DoctorLicense]].
 *
 * @see DoctorLicense
 */
class DischargeSummaryQuery extends \yii\db\ActiveQuery
{
    public function byName($name)
    {
        return $this->andFilterWhere(['like','filename',$name]);
    }
    public function byOriginalName($name)
    {
        return $this->andFilterWhere(['like','original_name',$name]);
    }

    public function byAllId($ids) {
        return $this->andWhere(['IN', 'id', $ids]);
    }
    /**
     * @inheritdoc
     * @return DoctorLicense[]|array
     */
//    public function all($db = null)
//    {
//        return parent::all($db);
//    }

    /**
     * @inheritdoc
     * @return DoctorLicense|array|null
     */
//    public function one($db = null)
//    {
//        return parent::one($db);
//    }
}
