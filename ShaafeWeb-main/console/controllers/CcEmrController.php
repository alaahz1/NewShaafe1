<?php
 
namespace console\controllers;
 
use yii;
use yii\console\Controller;

use common\models\ccemr\CcEmr;
use common\models\Clinic;
use common\models\Doctor;
use common\models\Patient;
use common\models\EmrCareclix;
use common\models\PatientAppointment;
use common\models\EmrPatientVisit;

use api\components\Utility;
use console\components\CmdLogger;

 
/**
 * CmdUsersController
 */
class CcEmrController extends Controller {
 
    public function actionIndex() {
        echo "cron service runnning"."\n";
    }

    /**
     * - add patient
     * @param $patient_id  
     */
    public function actionAddPatient($patient_id){
        try{
            $patient = Patient::find()->byId($patient_id)->one();
            if(isset($patient['id'])){
                $ccEmr = new CcEmr(
                    yii::getAlias('@cc_emr_username'),
                    yii::getAlias('@cc_emr_password')
                );

                $emr = new EmrCareclix($ccEmr);
                $emr->addPatient($patient);
            }
        }catch(\Exception $e){
            CmdLogger::errorLog("CcEmr-Error",$e->__toString());
        }

    }

    /**
     * - add or update patient
     * @param $patient_id  
     */
    public function actionSavePatient($patient_id){
        try{
            $patient = Patient::find()->byId($patient_id)->one();
            if(isset($patient['id'])){
                $ccEmr = new CcEmr(
                    yii::getAlias('@cc_emr_username'),
                    yii::getAlias('@cc_emr_password')
                );

                $emr = new EmrCareclix($ccEmr);

                if($patient->ccemr_mrno){
                    #update patient if already exist
                    $emr->updatePatient($patient);            
                    
                }else{
                    # add a new patient if not exist
                    $emr->addPatient($patient);
                }
            }
        }catch(\Exception $e){
            CmdLogger::errorLog("CcEmr-Error",$e->__toString());
        }

    }

    /**
     * - update patient
     * @param $patient_id  
     */
    public function actionUpdatePatient($patient_id){
        try{
            $patient = Patient::find()->byId($patient_id)->one();
            if(isset($patient['id'])){
                $ccEmr = new CcEmr(
                    yii::getAlias('@cc_emr_username'),
                    yii::getAlias('@cc_emr_password')
                );

                $emr = new EmrCareclix($ccEmr);

                $emr->updatePatient($patient);
            }
        }catch(\Exception $e){
            CmdLogger::errorLog("CcEmr-Error",$e->__toString());
        }

    }


    public function actionUpdatePatientVisit($appointment_id){
        try{
            $appointment = PatientAppointment::find()->byId($appointment_id)->one();
            if(isset($appointment['id'])){

                #check appointment already visited or not 
                $isAlreadyVisit = EmrPatientVisit::find()->where(['appointment_id' => $appointment['id']])->one();

                if (isset($isAlreadyVisit['id'])) {
                    # if already exist
                    $e = new \Exception('Patient visit already exits in \common\models\EmrPatientVisit whose id is : '.$isAlreadyVisit['id']);
                    CmdLogger::log("CcEmr-log",$e->__toString());
                }else{
                    # if not
                    $clinic = Clinic::find()->byId($appointment->clinic_id)->one();
                    $doctor = Doctor::find()->byId($appointment->doctor_id)->one();
                    $patient = Patient::find()->byId($appointment->patient_id)->one();

                    if( isset($clinic['id']) && isset($doctor['id']) && isset($patient['id']) ){

                        $ccEmr = new CcEmr(
                            yii::getAlias('@cc_emr_username'),
                            yii::getAlias('@cc_emr_password')
                        );

                        $emr = new EmrCareclix($ccEmr);
                        $emr->updatePatientVisits($clinic, $doctor, $patient, $appointment);

                    }
                }

            }
        }catch(\Exception $e){
            CmdLogger::errorLog("CcEmr-Error",$e->__toString());
        }
    }


}