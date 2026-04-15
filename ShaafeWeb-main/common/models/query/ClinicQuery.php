<?php

namespace common\models\query;

use Yii;

class ClinicQuery extends \yii\db\ActiveQuery {

    public function byId($id) { 
        return $this->andWhere('clinic.id = :id', ['id' => $id]);
    }

    public function byClinicId($clinic_id) {
        return $this->andWhere('clinic_id =:clinic_id', ['clinic_id' => $clinic_id]);
    }

    public function byStatus($status) {
        return $this->andWhere('status = :status', ['status' => $status]);
    }

    public function byCountryState($country_id, $state_id) {
        return $this->andWhere('user_address.country_id =:country_id AND user_address.state_id =:state_id', ['country_id' => $country_id, 'state_id' => $state_id]);
    }
        
    public function byUserId($user_id) {
        return $this->andWhere('clinic.user_id = :user_id', ['user_id' => $user_id]);
    }

    public function byClinicKey($clinicKey) {
        
        return $this->andWhere('clinic.clinic_key = :clinic_key', ['clinic_key' => $clinicKey]);
        
       // return $this->Where('clinic.clinic_key = "'.$clinicKey.'"');
    }

    public function byUsername($username) {
        return $this->andWhere('user.username = :username', ['username' => $username]);
    }

    public function bySearch($keyword) {
        return $this->andFilterWhere(['or', ['like', 'user.username', $keyword]]);
    }

    public function byType($type) {
        return $this->andWhere('user.user_role = :user_role', ['user_role' => $type]);
    }

    public function byStatusNotDeleted($status) {
        return $this->andWhere('status !=:status', ['status' => $status]);
    }

    public function byNotStatus($status) {
        return $this->andWhere('status != :status', ['status' => $status]);
    }

    public function uniqueClinicId($id, $keyword) {
        if (!empty($id)) {
            return $this->andWhere('clinic.id!=:id and clinic.clinic_id=:clinic_id and user.status!=:status', ['id' => $id, 'clinic_id' => $keyword, 'status' => 'deleted']);
        } else {
            return $this->andWhere('clinic.clinic_id=:clinic_id and user.status!=:status', ['clinic_id' => $keyword, 'status' => 'deleted']);
        }
    }
    public function bySearchAlphabet($alphabet) {
        return $this->andFilterWhere(['and', ['like', 'clinic_name', $alphabet . '%', false]]);
    }
    
    public function bySearchName($clinicName) {
        return $this->orFilterWhere(['like', 'clinic_name', $clinicName]);
    }
    
}
