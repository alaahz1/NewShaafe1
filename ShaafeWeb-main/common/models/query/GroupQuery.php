<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\Group]].
 *
 * @see \common\models\base\Group
 */
class GroupQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\Group[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\Group|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    public function byId($id) {
        return $this->andWhere('id = :id', ['id' => $id]);
    }

    public function byNotId($id) {
        return $this->andWhere('id != :id', ['id' => $id]);
    }

    public function byClinicId($clinic_id) {
        return $this->andWhere('clinic_id = :clinic_id', ['clinic_id' => $clinic_id]);
    }

    public function bySameName($group_name){
        return $this->andWhere('group_name = :group_name', ['group_name' => $group_name]);
    }

    public function byName($group_name){
        return $this->andFilterWhere(['like','group_name',$group_name]);
    }

}
