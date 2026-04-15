<?php

namespace console\models;

use Yii;
use yii\base\Model;
use yii\helpers\ArrayHelper;
use api\models\Patients;
use api\components\Utility;
use common\models\PatientEmrLog;
use common\models\CsvUsers;
use common\models\EmailTemplate;
use common\models\Bucket;
use console\components\CmdUtility;
use console\components\CmdLogger;
use console\models\SftpPatient;

class CsvPatient extends Model {

    /**
     * - proccess uploaded csv
     * @param $csv_id
     */
    public static function proceedCsv($csv_id) {
        try {

            $csvDetails = CsvUsers::find()->where(['id' => $csv_id])->andWhere(['<>', 'status', 'completed'])->one();
            if (!empty($csvDetails)) {
                $matchColumn = json_decode($csvDetails['match_columns'], true);
                $csvDetails->status = 'processing';
                $csvDetails->save(false);
                self::importCsv($matchColumn, $csvDetails);
            } else {
                throw new \Exception("Record not found", 1);
            }
        } catch (\Exception $e) {
            $error = $e->__toString();
            SftpPatient::sendCsvErrorsMailCmd('proceedCsv------->' . $error);
        }
    }

    /**
     * @for csv upload
     * @param $param,$appointmentId
     * @updateA 270118  
     */
    public static function importCsv($post, $csvDetails) {
        try {

            $dbCol = ['username', 'first_name', 'last_name', 'email', 'gender', 'country_code', 'phone_number', 'alt_country_code', 'alternate_number', 'date_of_birth', 'clinic', 'fax_country_code', 'fax_number', 'language', 'street', 'country', 'state', 'city', 'zipcode','subscriber_id','group_name','sponsor'];

            $csvName = $csvDetails['file_name'];
            // $filePath = yii::getAlias('@csv_users_path') . '/' . $csvName;
            $filePath = Bucket::registerStreamWrapper($csvName,'csv-users');
            if (($handle = fopen($filePath, "r")) !== FALSE) {

                $csvData = file($filePath, FILE_SKIP_EMPTY_LINES);

                fclose($handle);
                $csvData = array_filter($csvData, function($val) {
                    $tmp = preg_replace("/[^a-zA-Z0-9\s]/", "", $val);
                    $tmp = str_replace(" ", "", $tmp);
                    $tmp = str_replace("\n", "", $tmp);
                    return strlen($tmp) > 3;
                });

                $csv = array_map("str_getcsv", $csvData);
                $keys = array_shift($csv);


                foreach ($csv as $i => $row) {
                    $csv[$i] = array_combine($keys, $row);
                }


                $saveData = [];
                if (!empty($csv)) {
                    $i = 0;
                    foreach ($csv as $row) {
                        $saveData[$i] = SftpPatient::setMapData($row, $dbCol, $post);
                        $i++;
                    }
                }
                

                SftpPatient::insertPatient($saveData, $csvName, $csvDetails);

            }
        } catch (\Exception $e) {
            // $error = $e->__toString();
            SftpPatient::sendCsvErrorsMailCmd('importCsv------->' . $error);
        }
    }

    public static function iteratePatient($csv_id){
        try{
            $csvDetails = CsvUsers::find()->where(['id' => $csv_id])->andWhere(['<>', 'status', 'completed'])->one();
            if (!empty($csvDetails)) {
                $iteratorPatient = new \console\models\IteratorPatientCsv($csvDetails);
                $data = $iteratorPatient->setMatchColumnFromPost()->patientGenerator();
                var_dump($data);
                foreach ($data as $key => $value) {
                        echo round(memory_get_usage() / 1024 / 1024, 2) . ' MB'." | [$key]"."\n";
                        print_r($value);   
                }

                $csvDetails->success = $iteratorPatient->insertCount + $iteratorPatient->updateCount;
                $csvDetails->success_csv_url = $iteratorPatient->csvSuccessFileName;
                $csvDetails->fail = $iteratorPatient->failCount;
                $csvDetails->fail_csv_url = $iteratorPatient->csvErrorFileName;
                $csvDetails->total_record = $iteratorPatient->insertCount + $iteratorPatient->updateCount + $iteratorPatient->failCount;
                $csvDetails->status = 'completed';
                $csvDetails->download_token = Yii::$app->security->generateRandomString(64);
                $csvDetails->save(false);

                $iteratorPatient->sendCsvProceedMail();
                
                echo "insertCount : " . $iteratorPatient->insertCount."\n";
                echo "updateCount : " . $iteratorPatient->updateCount."\n";
                echo "failCount : " . $iteratorPatient->failCount."\n";

            }else{
                throw new \Exception("csv_id not found the id is :". $csv_id, 1);   
            }
        }catch(\Exception $e){
            CmdLogger::errorLog('csv error',$e->__toString());
        }
    }

   
}
