<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use common\models\CsvUsers;
use api\components\Utility;

class CsvUsersController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => ['console-test','sftp-web-cron','locale']
                    ],
        ]);
    }

    /**
     * @descH function will use for upload bulk user in a system user iether patient or or a doctor
     * this function will use by clinic or super admin
     * @return boolean
     */
    public function actionUploadCsv() {
        
        return CsvUsers::uploadCsv($this->requestFormData, yii::$app->user->id);
    }

    public function actionIndex() {
        return CsvUsers::allUploadedCsv(yii::$app->user->id, $this->requestParams);
    }

    public function actionGetCsvHeaderColums() {
        $post = $this->requestParams;
        return CsvUsers::csvHeaderColums($post['id']);
    }

    /*public function actionProceedCsv() {

        $csv = CsvUsers::proceedCsv($this->requestParams);
        if(isset($csv['id'])){
            $csv_id = $csv['id'];
            $commandPath = realpath(dirname(__DIR__) . '/../../../yii');
            
            if ($csv['user_type'] == 'patient') {
                $cmd = 'php ' . $commandPath . ' cmd-users/import-patient ' . $csv_id;
                // $cmd = '/usr/local/bin/php '.$commandPath.' cmd-users/import-patient '.$csv_id;
            } else {
                $cmd = 'php ' . $commandPath . ' cmd-users/import-doctor ' . $csv_id;
                // $cmd = '/usr/local/bin/php '.$commandPath.' cmd-users/import-patient '.$csv_id;
            }

            // exec($cmd.' > /dev/null 2>/dev/null &');
            pclose(popen('start /B cmd /C "'.$cmd.' >NUL 2>NUL"', 'r'));

            return true;
        } else {
            return $csv;
        }
    }*/

    public function actionProceedCsv() {

        $csv = CsvUsers::proceedCsv($this->requestParams);
        if(isset($csv['id'])){
            $csv_id = $csv['id'];
            
            if ($csv['user_type'] == 'patient') {
                $cmd = 'cmd-users/import-patient '.$csv_id;
            } else {
                $cmd = 'cmd-users/import-doctor '.$csv_id;
            }
            Utility::execPhpCommand($cmd);
            return true;
        } else {
            return $csv;
        }
    }

    /*public function actionSftpWebCron(){
        $logFile = fopen("/usr/share/nginx/html/api/web/uploads/csv-users/sftplog.txt", "w") or die("Unable to open file!");
        fwrite($logFile, "Cron start:".date('Y-m-d H:i:s'));
        fclose($logFile);
        $commandPath = realpath(dirname(__DIR__) . '/../../../yii');
        $cmd = 'php ' . $commandPath . ' cmd-users/import-sftp-eligibility';
        // $cmd = '/usr/local/bin/php '.$commandPath.' cmd-users/import-sftp-eligibility ';

        // exec($cmd.' > /dev/null 2>/dev/null &');
        pclose(popen('start /B cmd /C "'.$cmd.' >NUL 2>NUL"', 'r'));
        return true;
    }*/

    public function actionLocale(){

        
        $cmd = 'cmd-users';
        Utility::execPhpCommand($cmd);
        die;
        // \Yii::$app->language = 'ar';

        // return Utility::apiError('201','doctor_not_save');
        
        // $model = new \common\models\AthenaPatient;

        // $model->save();
        // return $model;

    }

}
