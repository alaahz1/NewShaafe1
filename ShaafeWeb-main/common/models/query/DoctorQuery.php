<?php

namespace common\models\query;

use Yii;

class DoctorQuery extends \yii\db\ActiveQuery {

    public function byId($id) {
        return $this->andWhere('doctor.id = :id', ['id' => $id]);
    }

    public function byUserId($id) {
        return $this->andWhere('user_id = :user_id', ['user_id' => $id]);
    }

    public function byStatus($status) {
        return $this->andWhere('status = :status', ['status' => $status]);
    }

    public function bySearch($keyword) {
        return $this->andFilterWhere(['or', ['like', 'user.username', $keyword]]);
    }

    public function byClinicId($keyword) {
        return $this->andFilterWhere(['or', ['like', 'coctorClinics.clinic_id', $keyword]]);
    }

    public function byType($type) {
        return $this->andWhere('user.user_role = :user_role', ['user_role' => $type]);
    }

    public function byStatusNotDeleted($status) {
        return $this->andWhere('doctor.status !=:status', ['status' => $status]);
    }

    public function byNotStatus($status) {
        return $this->andWhere('status != :status', ['status' => $status]);
    }

    public function byAllId($doctor_id) {
        return $this->andWhere(['IN', 'doctor.id', $doctor_id]);
    }

    public function byAllUserId($user_id) {
        return $this->andWhere(['IN', 'user.id', $user_id]);
    }

    public function byAllUserIdNotIN($user_ids) {
        return $this->andWhere(['NOT IN', 'user.id', $user_ids]);
    }

    public function byDetailClinicId($clinic_id) {
        return $this->andWhere('doctor_clinics.clinic_id != :clinic_id', ['clinic_id' => $clinic_id]);
    }

    public function bydays($day, $clinic_id) {
        return $this->andWhere('doctor_schedule.day = :day AND doctor_schedule.clinic_id = :clinic_id', ['day' => $day, 'clinic_id' => $clinic_id]);
    }
    
    public function byDateRange($date){
        return $this->andWhere('doctor_schedule.start_date <= :date AND doctor_schedule.end_date >= :date' ,['date' => $date]);
    }
    
    public function byDateRangeNewDoc($date){
        $preDate = date('Y-m-d', strtotime($date . ' -1 day'));
       $nextDate = date('Y-m-d', strtotime($date . ' +1 day'));        
       return $this->andWhere('(doctor_schedule.start_date <= :date AND doctor_schedule.end_date >= :date) or (doctor_schedule.start_date <= :predate AND doctor_schedule.end_date >= :predate) or (doctor_schedule.start_date <= :nextdate AND doctor_schedule.end_date >= :nextdate)' ,['date' => $date,'predate'=>$preDate,'nextdate'=>$nextDate]);
   }
   
    public function byUtcDays($day, $clinic_id) {
        if($day==0){$pastday=6;}else{$pastday=$day-1; }
        if($day==6){$futureday=0; }else{$futureday=$day+1;}
        return $this->andWhere('(doctor_schedule.utc_day = :utc_day OR doctor_schedule.day = :day OR utc_day = :pastday OR utc_day = :futureday)', ['utc_day' => $day, 'day' => $day,'pastday'=>$pastday,'futureday'=>$futureday]);
    }
    
    public function byScheduleClinic($clinic_id) {
        return $this->andWhere('(doctor_schedule.clinic_id = :clinic_id)', ['clinic_id' => $clinic_id]);
    }

    public function bySearchAlphabet($alphabet) {
        return $this->andFilterWhere(['and', ['like', 'user.last_name', $alphabet . '%', false]]);
    }
    
    public function bySearchLastName($name) {
        return $this->andFilterWhere(['and', ['like', 'user.last_name', '%' . $name . '%', false]]);
    } 
    

    /**
     * select encrypted fields
     */
    public function customSelect(){
        $key = yii::$app->params['encrypt_key'];
        return $this->select([   
            'doctor.*',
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
        return $this->andFilterHaving(['like', 'username', $alphabet.'%', false]);
    }

    public function byFilterHavingLastName($name) {
        return $this->andFilterHaving(['like', 'last_name', $name.'%', false]);
    }
    
     public function byFilterHavingGender($gender) {
        return $this->andFilterWhere(['and', ['like', 'user.gender', '%' . $gender . '%', false]]);
    }

}
