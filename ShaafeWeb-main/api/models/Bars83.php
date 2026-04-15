<?php

namespace api\models;

use Yii;
use yii\base\Model;
use yii\helpers\ArrayHelper;



use common\models\PatientAppointment;
use common\models\Bar83Careclix;
use common\models\bar83\Bar83;
use common\models\Clinic;

    

use api\components\Utility;
use api\components\ApiLogger;

use console\components\CmdLogger;

/**
 * 
 */
final class Bars83 {

    /**
     * -run add patient command into emr
     * @param \common\models\Patient 
     */
    public static function callSendAppointment(PatientAppointment $patientAppointment){
        try {
            if(isset($patientAppointment['id'])){
                $clinic = Clinic::find()->byId($patientAppointment->clinic_id)->one();
                if($clinic->clinic_id != 'careclixbar'){
                    return false;
                }                
                $bar83 = new Bar83(Yii::getAlias('@client_key_83_bar'));
                $bar83Careclix = new Bar83Careclix($bar83);
                $res = $bar83Careclix->sendAppointment($patientAppointment);
                $log = array("83_bar_appointment_id"=>$patientAppointment['id'],'status'=>$patientAppointment['status']);
                ApiLogger::log("Error",print_r($res, true));
                ApiLogger::log("Error",print_r($log, true));
            }else{
                $e = new \Exception("Appointment not found - Bar83", 1);
                ApiLogger::errorLog("Error",$e->__toString());
            }
        }catch(\Exception $e){
            ApiLogger::errorLog("Error",$e->__toString());
        }
    }

    

    

}
