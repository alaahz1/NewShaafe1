<?php
 
namespace console\controllers;
 
use Yii;
use yii\console\Controller;
use common\models\ChatReadStatus;
use common\models\CsvUsers;
use common\models\EmailTemplate;
use common\models\Clinic;
use common\models\eazyscripts\EazyScripts;

use console\models\CsvDoctor;
use console\components\CmdUtility;
use console\components\CmdLogger;
use console\models\CsvPatient;
use console\models\SftpPatient;

use api\components\Utility;

 
/**
 * CmdUsersController
 */
class CmdUsersController extends Controller {
 
    public function actionIndex() {
       echo "cron service runnning"."\n";

       echo var_dump(Yii::getVersion());
       
    }

    /**
     * Import Patient using mapping variables 
     */
    public function actionImportPatient($csv_id){
        // CsvPatient::proceedCsv($csv_id);
        CsvPatient::iteratePatient($csv_id);
    }
    
    /**
     * Import Doctor using mapping variables
     */
    public function actionImportDoctor($csv_id){
        CsvDoctor::proceedCsv($csv_id);
    }

    /**
     * import patient from sftp file s
     */
    public function actionImportSftpEligibility(){
       try{
           
           $filesPath = SftpPatient::scanSftpUserDirectoryAndExecute();
           if(!empty($filesPath)){
            foreach ($filesPath as  $file) {
                try{

                    SftpPatient::iteratePatient($file['csv_users_id'],$file['file_path']);
                }catch(\Exception $e){
                    $error = $e->__toString();
                    CmdLogger::errorLog("SftpPatient::iteratePatient------->", $error);
                }
            }
           }else{
               throw new \Exception("Did not get any new file using SftpPatient::scanSftpUserDirectoryAndExecute()", 1);
           }  
        }catch(\Exception $e){
            // $error = $e->__toString();
             // CmdLogger::errorLog("scanSftpUserDirectoryAndExecute------->", $error);
        }
    }

    
    public function actionMedicusMailing(){
        printf("Do you realy want to send Registrasion mail to Patient's of medicus.\n");
        $confirm = readline("Please confirm (Y/N) :");
        
        
        if(preg_match('/^y|Y$/', $confirm)){
            printf("You have 5 secs to abort (Ctrl+c) \n");
            $seconds = 5;
            for ($i = $seconds; $i > 0; --$i) {
               echo $i;
               usleep(250000);
               echo '.';
               usleep(250000);
               echo '.';
               usleep(250000);
               echo '.';
               usleep(250000);
            }

            // die("\nYou don't have permision to run this command \n");

            $clinic_id = 149;
            $clinic = Clinic::find()->byId($clinic_id)->one();
            $bulkMailPatient = new \console\models\BulkMailPatient($clinic);

            $bulkMailPatient->sendRegistrationMail();      


            echo "\n";
            echo "patientCount : ".$bulkMailPatient->patientCount;
            echo "\n";
            echo "existMailIdCount : ".$bulkMailPatient->existMailIdCount;
            echo "\n";
            echo "notExistMailIdCount : ".$bulkMailPatient->notExistMailIdCount;
            echo "\n";

        }else if(preg_match('/^n|N$/', $confirm)){
            echo "bye";
        }else{
            echo "Wrong choice." . $confirm;
        }

    }

    

}