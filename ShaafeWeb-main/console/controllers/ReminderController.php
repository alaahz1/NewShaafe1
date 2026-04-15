<?php
 
namespace console\controllers;
 
use yii;
use yii\console\Controller;

use console\models\BulkReminder;

use api\components\Utility;
use console\components\CmdLogger;

 
/**
 * ReminderController
 */
class ReminderController extends Controller {
 
    public function actionIndex() {
        echo "Reminder cron service runnning"."\n";
    }

    /**
     * - 
     * @param  
     */
    public function actionSendNotification(){
        try{
            $reminder = new BulkReminder;
            $reminder->sendReminderNotification();
        }catch(\Exception $e){
            echo "error";
            print_r($e->__toString());
            // CmdLogger::errorLog("Reminder-Error",$e->__toString());
        }

    }

    /*public function actionTest(){
        try{
            $appointment = \common\models\PatientAppointment::findAppointmentByAttr(['id' => 4817]);
            \api\models\ReminderNotification::addReminderNotification($appointment);
        }catch(\Exception $e){
            echo "error";
            print_r($e->__toString());
            // CmdLogger::errorLog("Reminder-Error",$e->__toString());
        }

    }*/


}