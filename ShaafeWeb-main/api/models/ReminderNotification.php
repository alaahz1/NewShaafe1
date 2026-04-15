<?php

namespace api\models;

use Yii;

use common\models\Reminder;
use common\models\PatientAppointment;
use common\models\Patient;
use common\models\Clinic;
use common\models\Doctor;
use common\models\EmailTemplate;
use common\models\SmsTemplate;

use api\components\Utility;
use console\components\CmdUtility; 


/**
 * reminder notification for patient 
 */
final class ReminderNotification {
    
    /**
     * add reminder notification 
     * when an appointment is accepted by any type of users
     * @param common\models\PatientAppointment $appointment
     */
    public static function addReminderNotification(PatientAppointment $appointment){
        if (isset($appointment['id'])) {
            
            $appointmentDatetime = $appointment->utc_start_time;
            $appointmentTimestamp = strtotime($appointmentDatetime);

            # minus 1 hour from appointment datetime
            $scheduleTimestamp = ($appointmentTimestamp - 3600);
            $scheduleDatetime = date('Y-m-d H:i:s',$scheduleTimestamp);
            
            $currentDatetime = Utility::getCurrentTimeZone('UTC');
            $currentTimestamp = strtotime($currentDatetime);
            
            
            
            if( ($appointmentTimestamp - $currentTimestamp) > 3600 ){

                $patient = Patient::find()->byId($appointment->patient_id)->one();
                $patientUser = $patient->user;
                $clinic = Clinic::find()->where(['id' => $patient->clinic_id])->one();
                $doctor = Doctor::find()->where(['id' => $appointment->doctor_id])->one();

                $startDateandTime = $appointment->start_time;
                $timezoneDetail = $appointment->timezone;
                $patientTimezone = Utility::TztoCode($startDateandTime, $timezoneDetail);

                $param['user_id']           = $patientUser->id;
                $param['appointment_id']    = $appointment->id;
                $param['schedule_datetime'] = $scheduleDatetime;
                $param['metadata']          = '';
                $param['status']            = 'active';
                $param['logo']              = Utility::checkClinicEmailLogoExist($clinic->logo, $clinic->user_id);
                $param['patient_name']      = ucfirst($patient->user->first_name) . " " . ucfirst($patient->user->last_name);
                $param['doctor_name']       = $doctor->title . '.' . " " . ucfirst($doctor->user->last_name);
                $param['clinic_name']       = ucwords($clinic->clinic_name);
                // $param['datetime']          = date('m-d-Y', strtotime($appointment->start_time)).' '.date('h:i A', strtotime($appointment->start_time)) . " " . $patientTimezone;
                $param['datetime']          = date('h:i A', strtotime($appointment->start_time)) . " " . $patientTimezone;


                self::addEmailReminderNotification($patient, $param);
                self::addSmsReminderNotification($patient, $param);
                self::addReminderPushNotification($patient, $param);

                return true;
            }else{
                return false;
            }
            
        } else {
            return Utility::apiError('201', 'invalid_params');
        } 
    }

    /**
     * used to add email reminder 
     * @param /common/models/Patient $patient
     * @param Array $param
     */
    private static function addEmailReminderNotification(Patient $patient, $param){

        $reminder = new Reminder();
        $reminderTemplate = EmailTemplate::find()->byTitle('reminder_patient_appointment')->one();

        $data = [
            '{%logo%}'          => $param['logo'],  
            '{%patient_name%}'  => $param['patient_name'],
            '{%doctor_name%}'   => $param['doctor_name'],
            '{%clinic_name%}'   => $param['clinic_name'],
            '{%datetime%}'      => $param['datetime'],
        ];
        
        $reminder->load($param, '');

        $reminder->type                 = 'email';
        $reminder->message              = Utility::changeValues($data, $reminderTemplate->content);

        $reminder->save();
        return $reminder;

    }

    /**
     * used to add sms reminder 
     * @param /common/models/Patient $patient
     * @param Array $param
     */
    private static function addSmsReminderNotification(Patient $patient, $param){
        $reminder = new Reminder();

        $template = SmsTemplate::find()->byTitle('reminder_patient_appointment')->one();
        $templateData = [
            '{%patient_name%}' => $param['patient_name'],
            '{%doctor_name%}' => $param['doctor_name'],
            '{%clinic_name%}' => $param['clinic_name'],
            '{%time%}' => $param['datetime'],
            '{%link%}' => "",//Utility::getAppLinkUrlForMsg()
        ];
        $message = Utility::changeValues($templateData, $template->content);

        $reminder->load($param, '');

        $reminder->type                 = 'sms';
        $reminder->message              = $message;

        $reminder->save();
        return $reminder;        
    }

    /**
     * used to add reminder push notifications 
     * @param /common/models/Patient $patient
     * @param Array $param
     */
    private static function addReminderPushNotification(Patient $patient, $param){
        $reminder = new Reminder();

        $message = sprintf('You have an appointment with %s today at %s',$param['doctor_name'],$param['datetime']);

        $reminder->load($param, '');

        $reminder->type                 = 'push';
        $reminder->message              = $message;

        $reminder->save();
        return $reminder;        
    }

    /**
     * Remove reminder notification. 
     * When an appointment is updated or canceled by any type of users.
     * @param common\models\PatientAppointment $appointment
     */
    public static function removeReminderNotification(PatientAppointment $appointment){
        if (isset($appointment['id'])) {
            return \common\models\Reminder::deleteAll(['appointment_id'=>$appointment['id']]);    
        } else {
            return Utility::apiError('201', 'invalid_params');
        } 
    }


    
}
