<?php

namespace common\models\query;

use Yii;
use api\components\Utility;

class PatientAppointmentQuery extends \yii\db\ActiveQuery {

    public function byId($id) {
        return $this->andWhere('id = :id', ['id' => $id]);
    }

    public function byCode($code) {
        return $this->andWhere('code = :code', ['code' => $code]);
    }
    
    public function byAppBookingId($app_booking_id) {
        return $this->andWhere('app_booking_id = :app_booking_id', ['app_booking_id' => $app_booking_id]);
    }

    public function byPatientId($patient_id) {
        return $this->andWhere('patient_id = :patient_id', ['patient_id' => $patient_id]);
    }

    public function byDoctorId($doctor_id) {
        return $this->andWhere('doctor_id = :doctor_id', ['doctor_id' => $doctor_id]);
    }
    
    public function byClinicId($clinic_id) {
        return $this->andWhere('clinic_id = :clinic_id', ['clinic_id' => $clinic_id]);
    }

    public function pastDateCondition($queryParams) {
        return $this->andWhere('end_time < :date and patient_appointment.status !=:status ', ['date' => $queryParams['date'], 'status' => 'reject']);
    }

    public function pastUtcDateCondition($queryParams) {
        return $this->andWhere('((utc_end_time < :date and utc_end_time != :utc_end_time) and patient_appointment.status !=:status) OR patient_appointment.status =:completeStatus  ', ['date' => $queryParams['utc_date'],'utc_end_time'=>'0000-00-00 00:00:00', 'status' => 'reject',"completeStatus"=>'completed']);
    }
    public function pastUtcDateConditionTwoHours($queryParams) {
        return $this->andWhere('(( ((status =:pendingStatus and utc_end_time < :date) or (status !=:pendingStatus and utc_end_time < :datetowhours))) and patient_appointment.status !=:status) OR patient_appointment.status =:completeStatus  ', ['pendingStatus'=>'pending','datetowhours'=>$queryParams['utc_date_tow_hours'],'date' => $queryParams['utc_date'], 'status' => 'reject',"completeStatus"=>'completed']);
    }
    
    public function pastUtcDateConditionApi($queryParams) {
        return $this->andWhere('(utc_end_time < :date and patient_appointment.status !=:status)', ['date' => $queryParams['utc_date'], 'status' => 'reject']);
    }

    public function upcomingDateCondition($queryParams) {
        return $this->andWhere('end_time >= :date and status !=:status and status !=:cancelstatus', ['date' => $queryParams['date'], 'status' => 'reject', 'cancelstatus' => 'cancelled']);
    }

    public function upcomingUtcDateCondition($queryParams) {
        return $this->andWhere('((status = :pendingStatus and utc_end_time >= :date) or (status != :pendingStatus and utc_end_time >= :datetowhours)) and status !=:status and status !=:cancelstatus and status !=:completedstatus', ['pendingStatus'=>'pending', 'datetowhours' =>$queryParams['utc_date_two_hours'],'date' => $queryParams['utc_date'], 'status' => 'reject', 'cancelstatus' => 'cancelled','completedstatus'=>'completed']);
    }

    public function byutcStartTime($date,$timezone) {
        if ($date != '') {
            $starttime = date('Y-m-d H:i:s', strtotime($date . ' 00:00:00'));
            $endtime = date('Y-m-d H:i:s', strtotime($date . ' 23:59:59'));
            $toTz = 'UTC';
            $fromTz =$timezone; 
            $con_start_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($starttime, $toTz, $fromTz)));
            $con_end_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($endtime, $toTz, $fromTz)));
            return $this->andWhere('utc_start_time >= :startdate and utc_start_time < :enddate', ['startdate' => $con_start_time, 'enddate' => $con_end_time]);
        }
    }
    
    public function byutcStartTime2hrs($date,$timezone) {
        if ($date != '') {
            $starttime = date('Y-m-d H:i:s', strtotime($date . ' 00:00:00'));
            $endtime = date('Y-m-d H:i:s', strtotime($date . ' 23:59:59'));
            
            $toTz = 'UTC';
            $fromTz =$timezone; 
            $con_start_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($starttime, $toTz, $fromTz)));
            $con_end_time = date('Y-m-d H:i:s', strtotime(Utility::converToTz($endtime, $toTz, $fromTz)));
            $twoHourBacktime = date('Y-m-d H:i:s',strtotime('-2 hours',strtotime($con_start_time)));
            return $this->andWhere('(utc_start_time >= :startdate and utc_start_time < :enddate) or (utc_end_time >= :twoHrsBack and utc_end_time < :twoHrsStartdate)', ['startdate' => $con_start_time, 'enddate' => $con_end_time,'twoHrsBack' => $twoHourBacktime,'twoHrsStartdate'=>$con_start_time]);
        }
    }

    public function betweenDate($queryParams) {
        $starttime = date('Y-m-d H:i:s', strtotime($queryParams['from_date'] . ' 00:00:00'));
        $endtime = date('Y-m-d H:i:s', strtotime($queryParams['to_date'] . ' 23:59:59'));
        return $this->andWhere(['between', 'utc_start_time', $starttime, $endtime]);
    }

    public function byDate($date) {
        return $this->andWhere('date =:date and status!=:status', ['date' => $date, 'status' => 'reject']);
    }

    public function byscheduleId($schedule_id) {
        return $this->andWhere('doctor_schedule_id = :doctor_schedule_id', ['doctor_schedule_id' => $schedule_id]);
    }
    
    public function byscheduleIdIn($schedule_ids) {
        return $this->andFilterWhere(['in', 'doctor_schedule_id', $schedule_ids]);
    }

    public function byStatus($status) {
        return $this->andFilterWhere(['in', 'patient_appointment.status', $status]);
    }

    public function byNotInactivePatient($inactivePatient) {
        return $this->andWhere(['not in', 'patient_id', $inactivePatient]);
    }
    public function byTomorrowDate($tomorrow) {
        return $this->where('date = :date', ['date' => $tomorrow]);
    }
    public function byBetweenEndStartTime($tomorrowStartTime, $tomorrowEndTime) {
        return $this->andWhere(['between', 'utc_start_time', $tomorrowStartTime, $tomorrowEndTime]);
    }
    public function byPaymentGateway($payment_gateway){
        return $this->andWhere('payment_gateway = :payment_gateway', ['payment_gateway' => $payment_gateway]);
    }
    public function byPaymentGatewayIn($payment_gateway)
    {
        return $this->andWhere(['in', 'patient_appointment.payment_gateway', $payment_gateway]);
    }
    public function byPaymentStatus($payment_status){
        return $this->andWhere('payment_status = :payment_status', ['payment_status' => $payment_status]);
    }

    public function byPaymentStatusIn( $payment_status)
    {
        return $this->andWhere(['in', 'patient_appointment.payment_status', $payment_status]);
    }

    public function byBookingType($booking_type){
        return $this->andWhere('booking_type = :booking_type', ['booking_type' => $booking_type]);
    }

    public function byCartIn($cart_id) {
        return $this->andWhere(['in', 'patient_appointment.cart_id', $cart_id]);
    }
    
    public function byUTCTime($utcStartTime) {
        $con_start_time = date('Y-m-d H:i:s', strtotime($utcStartTime));
        return $this->andWhere('utc_start_time >= :utc_start_time',['utc_start_time'=>$con_start_time]);
    }
    
    public function byCartId($cartId) { 
        return $this->andWhere('cart_id = :cart_id', ['cart_id' => $cartId]);
    }
    
    public function byBetween24Hrs() {
        $currentTimeZone = \api\components\Utility::getCurrentTimeZone('UTC'); 
        return $this->andWhere('TIMESTAMPDIFF(HOUR,`created_at`,"'.$currentTimeZone.'") < 24');
    } 
}
