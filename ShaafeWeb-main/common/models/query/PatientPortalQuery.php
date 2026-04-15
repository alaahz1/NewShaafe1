<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\PatientPortal]].
 *
 * @see \common\models\base\PatientPortal
 */
class PatientPortalQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\PatientPortal[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\PatientPortal|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    public function byOriginalName($name)
    {
        return $this->andFilterWhere(['like','original_name',$name]);
    }

    public function byCreatedBy($id)
    {
        return $this->andWhere(['=','created_by',$id]);
    }

}
