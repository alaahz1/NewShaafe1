<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\PatientEmrUser]].
 *
 * @see \common\models\base\PatientEmrUser
 */
class PatientEmrUserQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\PatientEmrUser[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\PatientEmrUser|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    public function byUserId($user_id){
        return $this->andWhere('user_id = :user_id', ['user_id' => $user_id]);
    }

    public function byType($emr_type){
        return $this->andWhere('emr_type = :emr_type', ['emr_type' => $emr_type]);
    }
}
