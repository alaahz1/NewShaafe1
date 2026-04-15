<?php
namespace common\models;

use yii;
use common\models\bar83\Bar83;
use common\models\Patient;
use common\models\PatientAppointment;

use api\components\ApiLogger;
use api\components\Utility;

/**
 * - 83 Bar  - Careclix
 * - this class can not be inherited 
 */
final class Bar83Careclix  {
	/**
	 * @var 
	 */
	protected $bar83;
    

    /**
     * -it will recieve Bar83 type object (required)
     * @param (object) \common\models\bar83\Bar83
     */
    public function __construct(Bar83 $bar83){
    	$this->bar83 = $bar83;
    }
    
	
	/**
	 * -send appointment status to 83bar  
	 * @param (object) \common\models\PatientAppointment
	 */
    public function sendAppointment(PatientAppointment $patientAppointment)
    {	
        try{           
            
            $postData = [
                'patient_id'            => $patientAppointment->patient_id,
                'appointment_id'        => $patientAppointment->id,
                'appointment_date'      => date("Y-m-d", strtotime($patientAppointment->utc_start_time)),
                // 'appointment_date'      => "2019-01-29",
                'appointment_time'      => date("H:i:s", strtotime($patientAppointment->utc_start_time)),
                // 'appointment_time'      => "02:00:00",
                'appointment_status'    => $patientAppointment->status
                // 'appointment_status'    => "pending"
            ];

            $response = $this->bar83->appointments($postData);

            if($response->getCode() == 200){
                return $response->getBody();
            }else{
                return $response->getBody();       
            }
            
        }catch(\Exception $e){
            throw new \Exception("Error 83bar sendAppointment", 1, $e);
        }
        
    }

    


}
