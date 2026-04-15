<?php
 
namespace console\controllers;
 
use yii;
use yii\console\Controller;

use common\models\armageddon\Armageddon;

use common\models\Patient;
use common\models\ArmageddonMyprevention;

use api\components\Utility;
use console\components\CmdLogger;

 
/**
 * ArmageddonController
 */
class ArmageddonController extends Controller {
 
    public function actionIndex() {
        echo "cron service runnning"."\n";
    }

    /**
     * - register patient
     * @param $patient_id  
     */
    public function actionRegister($patient_id){
        try{
            $patient = Patient::find()->byId($patient_id)->one();
            if(isset($patient['id'])){
                $armageddon = new Armageddon;

                $prevention = new ArmageddonMyprevention($armageddon);
                $res = $prevention->register($patient);

                // print_r($res);
            }
        }catch(\Exception $e){
            CmdLogger::errorLog("armageddon-Error",$e->__toString());
        }

    }

    /**
     * - authenticate patient
     * @param $patient_id  
     */
    public function actionAuthenticate($patient_id){
        try{
            $patient = Patient::find()->byId($patient_id)->one();
            if(isset($patient['id'])){
                $armageddon = new Armageddon;

                $prevention = new ArmageddonMyprevention($armageddon);
                $res = $prevention->authenticate($patient,'test_token');

                print_r($res);
            }
        }catch(\Exception $e){
            CmdLogger::errorLog("armageddon-Error",$e->__toString());
        }

    }



}