<?php

namespace common\models\query;

use Yii;

class PatientQuery extends \yii\db\ActiveQuery {

    public function byId($id) {
        return $this->andWhere('patient.id = :id', ['id' => $id]);
    }
    public function byIdIn($ids) {
        return $this->andWhere(['in','id',$ids]);
    }
    public function byIdAndClinicId($id,$clinic_id) {
        return $this->andWhere('id = :id AND clinic_id=:clinic_id', ['id' => $id,'clinic_id'=>$clinic_id]);
    }

    public function byStatus($status) {
        return $this->andWhere('status = :status', ['status' => $status]);
    }
    
    public function byPatientUserId($user_id) {
        return $this->andWhere('user_id = :user_id', ['user_id' => $user_id]);
    }

    public function byUsername($username) {
        return $this->andWhere('user.username = :username', ['username' => $username]);
    }
    public function byUserId($id) {
        return $this->andWhere('user_id = :user_id', ['user_id' => $id]);
    }

    public function bySearch($keyword) {
        return $this->andFilterWhere(['or', ['like', 'user.username', $keyword]]);
    }
    public function byClinicId($id) {
        return $this->andWhere('clinic_id = :clinic_id', ['clinic_id'=>$id]);
    }
    public function byClinicIdsIn($ids) {
        return $this->andWhere(['in','clinic_id',$ids]);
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
    public function bySearchAlphabet($alphabet) {
        return $this->andFilterWhere(['and', ['like', 'user.last_name', $alphabet.'%', false]]);
    }    
    public function bySponsor($isSponsor) {
        
        return $this->andWhere('sponsor =:sponsor', ['sponsor' => $isSponsor]);
    }

    /**
     * select encrypted fields
     */
    public function customSelect(){
        $key = yii::$app->params['encrypt_key'];
        return $this->select([   
            'patient.*',
            'first_name' => 'CAST(IFNULL(AES_DECRYPT(`user`.`first_name`, "'.$key.'"), `user`.`first_name`) AS CHAR(50))',
            'last_name' => 'CAST(IFNULL(AES_DECRYPT(`user`.`last_name`, "'.$key.'"),`user`.`last_name`) AS CHAR(50))',
            'fullname'=>'CAST(CONCAT(IFNULL(AES_DECRYPT(`user`.`first_name`, "'.$key.'"), `user`.`first_name`)," ", IFNULL(AES_DECRYPT(`user`.`last_name`, "'.$key.'"),`user`.`last_name`)) AS CHAR(100))',
            'email'=>'CAST(IFNULL(AES_DECRYPT(`user`.`email`, "'.$key.'"),`user`.`email`) AS CHAR(100))',
            'phone_number'=>'CAST(IFNULL(AES_DECRYPT(`user`.`phone_number`, "'.$key.'"),`user`.`phone_number`) AS CHAR(20))',
            'username'=>'CAST(IFNULL(AES_DECRYPT(`user`.`username`, "'.$key.'"),`user`.`username`) AS CHAR(50))'
        ]);
    }

    /**
     * filter data using having 
     */
    public function customFilterHaving($search){
        return $this->andfilterHaving(['or',
           ['LIKE', 'fullname', $search],
           ['LIKE', 'email', $search],
           ['LIKE', 'username', $search],
           ['LIKE', 'phone_number', $search]
       ]);
    }

    public function byFilterHavingAlphabet($alphabet) {
        return $this->andFilterHaving(['like', 'last_name', $alphabet.'%', false]);
    }

    public function byFilterHavingPhoneNumber($phone_number) {
        return $this->andFilterHaving(['=', 'phone_number', $phone_number]);
    }
}
