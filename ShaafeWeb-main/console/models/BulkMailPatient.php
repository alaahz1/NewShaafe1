<?php

namespace console\models;

use Yii;
use yii\helpers\ArrayHelper;
use api\components\Utility;

use common\models\Patient;
use common\models\Clinic;
use common\models\EmailTemplate;

use console\components\CmdUtility;
use console\components\CmdLogger;

/**
 * Bulk mailing
 * send bulk mail to clinic's patient 
 */

final class BulkMailPatient {

    /**
     * @property $clinic
     * to hold object of \common\models\Clinic
     */
    private $clinic;

    /**
     * @property $adminEmail
     */
    private $adminEmail;

    /**
     * @property $clinicLogo
     */
    private $logo;

    
    /**
     * @property $existMailId
     */
    public $patientCount = 0;

    /**
     * @property $existMailId
     */
    public $existMailIdCount = 0;

    /**
     * @property $existMailId
     */
    public $notExistMailIdCount = 0;


	/**
     * 
     * @param \common\models\Clinic $clinic
     * - 
     */
    public function __construct(Clinic $clinic) {
        $this->clinic = $clinic;
        $this->adminEmail = Utility::getConfig('admin_email');

        $clinicLogo = isset($this->clinic->logo)?$this->clinic->logo:'test001.jpg';
        $this->logo = CmdUtility::checkClinicEmailLogoExist($clinicLogo, 'logo/thumb');
    }

    /**
     * to send registration mail to patient of clinic
     * @return console\models\BulkMailPatient
     */
    public function sendRegistrationMail(){
        try{    
            foreach ($this->getPatients() as $key => $patient) {
                if (isset($patient['id']) && isset($patient['email'])) {
                    $link = CmdUtility::getAppLinkUrl();
                    $template = EmailTemplate::find()->byTitle('medicus_signup')->one();
                    

                    $data = [
                        '{%name%}' => ucfirst($patient['first_name']) . " " . ucfirst($patient['last_name']),
                        '{%username%}' => $patient['username'],
                        '{%logo%}' => $this->logo,
                        '{%link%}' => $link,
                        '{%clinic_name%}' => $this->clinic->clinic_name
                    ];


                    $content = Utility::changeValues($data, $template->content);
                    // Utility::sendEmail($patient['email'], $this->adminEmail, '', "SignUp Email", $content);

                    print_r($this->logo);
                    echo "\n";

                    $this->existMailIdCount++;
                }else{
                    $this->notExistMailIdCount++;
                }
                $this->patientCount++;
            }
            return $this;
        }catch(\Exception $e){
            $error = $e->__toString();
            CmdLogger::errorLog("Failed to send Bulk Mail ---------->", $error);
            return $e;
        }
    }

    /**
     * create patient iterator
     * notice : Do not make any change in this function
     */
    private function getPatients(){
        foreach ($this->getPatientChunks() as $key => $chunk) { 
            foreach ($chunk->getModels() as $key => $patient) {
                yield $patient;
            }
        }
    }

    /**
     * create patients chunks iterator
     * notice : Do not make any change in this function
     */
    private function getPatientChunks(){
        $param['clinic_id'] = $this->clinic->id;
        $param['pagination'] = true;
        $param['page_size'] = 100;
        $patients = \common\models\eloquent\Patient::queryAllPatientByClinic($param);
        $totalCount = $patients->totalCount;
        $perPage = $patients->count;
        $pageCount = ceil($totalCount / $perPage);
        $offset = 0;

        $tmpPagination = new \yii\data\Pagination(['totalCount' => $totalCount]);
        for($i=0; $i<$pageCount;$i++){
            $tmpPagination->setPage($i);
            $tmpPagination->setPageSize($perPage);
            
            $patients->setPagination($tmpPagination);
            $patients->refresh();

            yield $patients;
        }
        
    }


   
}
