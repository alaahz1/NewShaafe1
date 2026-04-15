<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\ClinicAdmin]].
 *
 * @see \common\models\ClinicAdmin
 */
class ClinicAdminQuery extends \yii\db\ActiveQuery
{
    /*public function active() 
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\ClinicAdmin[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\ClinicAdmin|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
    
    public function byUserId($user_id) {
        return $this->andWhere('user_id =:user_id', ['user_id' => $user_id]);
    }
    
    public function byClinicId($id) {
        return $this->andWhere('clinic_id =:clinic_id', ['clinic_id' => $id]);
    }

    public function byUsername($username) {
        return $this->andWhere('user.username = :username', ['username' => $username]);
    }

    public function bySearch($keyword) {
        return $this->andFilterWhere(['or', ['like', 'user.username', $keyword]]);
    }
    
    public function bySearchName($clinicName) {
        return $this->orFilterWhere(['like', 'clinic.clinic_name', $clinicName]);
    }
    public function bySearchAlphabet($alphabet) {
        return $this->andFilterWhere(['and', ['like', 'user.username', $alphabet . '%', false]]);
    }
}
