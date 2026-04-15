<?php

namespace common\models\query;

use Yii;


class DoctorScheduleQuery extends \yii\db\ActiveQuery
{
   public function byId($id){
       return $this->andWhere('id = :id', ['id' => $id]);
   }
   public function byStatus($status){
       return $this->andWhere('status = :status', ['status' => $status]);
   }
   public function byNotStatus($status){
       return $this->andWhere('status != :status', ['status' => $status]);
   }
   
   public function byDoctorId($doctor_id){
       return $this->andWhere('doctor_schedule.doctor_id = :doctor_id', ['doctor_id' => $doctor_id]);
   }
   
   public function byClinicId($clinic_id){
        return $this->andWhere('doctor_schedule.clinic_id = :clinic_id', ['clinic_id' => $clinic_id]);
   }
   
   public function byScheduleGroup($schedule_group){
        return $this->andWhere('schedule_group = :schedule_group', ['schedule_group' => $schedule_group]);
   }

   
   public function byday($day){
        return $this->andWhere('day = :day', ['day' => $day]);
   }
   
   public function byUtcday($day){
       if($day==0){$pastday=6;}else{$pastday=$day-1; }
       if($day==6){$futureday=0; }else{$futureday=$day+1;}
       return $this->andWhere('utc_day = :utc_day OR day= :day OR utc_day = :pastday OR utc_day = :futureday', ['utc_day'=>$day,'day' => $day,'pastday'=>$pastday,'futureday'=>$futureday]);
   }
   
   public function byDateRange($date){
        return $this->andWhere('start_date <= :date AND end_date >= :date' ,['date' => $date]);
   }
   
   public function byDateRangeNew($date){
       $preDate = date('Y-m-d', strtotime($date . ' -1 day'));
       $nextDate = date('Y-m-d', strtotime($date . ' +1 day'));        
       return $this->andWhere('(start_date <= :date AND end_date >= :date) or (start_date <= :predate AND end_date >= :predate) or (start_date <= :nextdate AND end_date >= :nextdate)' ,['date' => $date,'predate'=>$preDate,'nextdate'=>$nextDate]);
   }
   
   public function bysolt($start_time, $end_time,$day,$doctor_id) {
       return $this->orWhere('start_time <= :start_time AND end_time > :start_time AND day=:day' ,['start_time' => $start_time,'day'=>$day])
            ->orWhere('start_time < :end_time AND end_time > :end_time AND day=:day',['end_time' => $end_time,'day'=>$day])
            ->orWhere('start_time > :start_time  AND end_time < :end_time AND day=:day',['start_time' => $start_time,'end_time' => $end_time,'day'=>$day])
            ->andWhere('doctor_id = :doctor_id', ['doctor_id'=>$doctor_id]);
    }

   
   public function bySoltOnUpdate($start_time, $end_time,$day,$clinic_id,$doctor_id,$scheduleId) {
      return $this->orWhere('start_time <= :start_time AND end_time > :start_time AND day=:day' ,['start_time' => $start_time,'day'=>$day])
            ->orWhere('start_time < :end_time AND end_time > :end_time AND day=:day',['end_time' => $end_time,'day'=>$day])
            ->orWhere('start_time > :start_time  AND end_time < :end_time AND day=:day',['start_time' => $start_time,'end_time' => $end_time,'day'=>$day])
            ->andWhere('doctor_id = :doctor_id AND id != :id', ['doctor_id'=>$doctor_id,'id'=>$scheduleId]);
    }

    public function byBetweenStartEndDate($start_date,$end_date){
        return $this->orWhere('start_date >= :start_date AND start_date <= :end_date ' ,['start_date' => $start_date,'end_date'=>$end_date])
                    ->orWhere('end_date >= :start_date AND end_date <= :end_date ' ,['start_date' => $start_date,'end_date'=>$end_date])
                    ->orWhere('start_date >= :start_date AND end_date <= :end_date ' ,['start_date' => $start_date,'end_date'=>$end_date])
                    ->orWhere('start_date < :start_date AND end_date > :end_date ' ,['start_date' => $start_date,'end_date'=>$end_date]);
   }
   
    public function byBetweenStartEndDateValidation($start_date,$end_date,$day,$doctor_id){
        return $this->orWhere('start_date >= :start_date AND start_date <= :end_date AND day=:day' ,['start_date' => $start_date,'end_date'=>$end_date,'day'=>$day])
                    ->orWhere('end_date >= :start_date AND end_date <= :end_date AND day=:day' ,['start_date' => $start_date,'end_date'=>$end_date,'day'=>$day])
                    ->orWhere('start_date >= :start_date AND end_date <= :end_date AND day=:day' ,['start_date' => $start_date,'end_date'=>$end_date,'day'=>$day])
                    ->orWhere('start_date < :start_date AND end_date > :end_date AND day=:day' ,['start_date' => $start_date,'end_date'=>$end_date,'day'=>$day])
                    ->andWhere('doctor_id = :doctor_id', ['doctor_id'=>$doctor_id]);
   }
  
}

