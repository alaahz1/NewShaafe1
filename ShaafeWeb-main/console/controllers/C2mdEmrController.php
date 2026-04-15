<?php
 
namespace console\controllers;
 
use yii;
use yii\console\Controller;

use common\models\c2mdemr\C2mdEmr;
use common\models\Clinic;
use common\models\Doctor;
use common\models\Patient;
use common\models\EmrC2md;
use common\models\PatientAppointment;
use common\models\EmrPatientVisit;

use api\components\Utility;
use console\components\CmdLogger;

 
/**
 * C2mdEmrController
 */
class C2mdEmrController extends Controller {
 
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
                $c2mdEmr = new C2mdEmr(
                    yii::getAlias('@c2md_emr_username'),
                    yii::getAlias('@c2md_emr_password')
                );

                $emr = new EmrC2md($c2mdEmr);
                $emr->addPatient($patient);
            }
        }catch(\Exception $e){
            CmdLogger::errorLog("C2mdEmr-Error",$e->__toString());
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
                $c2mdEmr = new C2mdEmr(
                    yii::getAlias('@c2md_emr_username'),
                    yii::getAlias('@c2md_emr_password')
                );

                $emr = new EmrC2md($c2mdEmr);

                if($patient->c2mdemr_mrno){
                    #update patient if already exist
                    $emr->updatePatient($patient);            
                    
                }else{
                    # add a new patient if not exist
                    $emr->addPatient($patient);
                }
            }
        }catch(\Exception $e){
            CmdLogger::errorLog("C2mdEmr-Error",$e->__toString());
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
                $c2mdEmr = new C2mdEmr(
                    yii::getAlias('@c2md_emr_username'),
                    yii::getAlias('@c2md_emr_password')
                );

                $emr = new EmrC2md($c2mdEmr);

                $emr->updatePatient($patient);
            }
        }catch(\Exception $e){
            CmdLogger::errorLog("C2mdEmr-Error",$e->__toString());
        }

    }



}