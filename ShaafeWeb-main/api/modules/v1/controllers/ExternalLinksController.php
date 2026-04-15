<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use api\models\ExternalLinks;
use common\models\CsvUsers;
use common\models\Bucket;

class ExternalLinksController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => ['get-error-csv','error-csv-download-link-once']
                    ],
        ]);
    }

    /**
     * @desc add clinic sso key 
     */
    public function actionGetErrorCsv(){
        $data = $this->requestParams;
        return ExternalLinks::getErrorCsvDownloadLink($data);
    }
    
    /**
     *
     */  
    public function actionErrorCsvDownloadLinkOnce2(){
        $post = $_GET;
        $accessToken = $post['access-token'];      
        $csvDetails = CsvUsers::find()->byDownloadToken($accessToken)->one();             
        if(!empty($csvDetails)){
            $csvDetails->download_token ='';
            $csvDetails->save();
            
            $fileObject = Bucket::isFileExist($csvDetails->fail_csv_url,'csv-users/error-patient');
            if(!empty($fileObject)){

                $filename = $csvDetails->original_name;

                header('Content-type: application/csv');
                header('Content-Disposition: attachment; filename='.$filename);
                echo $fileObject['Body'];
                exit;
            }else{
                return false;
            }
        }else{
            return false;
        }        
        
    }

    /**
     *
     */  
    public function actionErrorCsvDownloadLinkOnce(){
        $post = $_GET;
        $accessToken = $post['access-token'];      
        $csvDetails = CsvUsers::find()->byDownloadToken($accessToken)->one();             
        if(!empty($csvDetails)){
            $csvDetails->download_token ='';
            $csvDetails->save();
            $filename = $csvDetails->original_name;
            
            $fileObject = './uploads/csv-users/error-patient/' . $csvDetails->fail_csv_url;
            if(file_exists($fileObject)) {
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="'.$filename.'"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($fileObject));
                flush(); // Flush system output buffer
                readfile($fileObject);
                exit;
            }else{
                exit;
            }
        }else{
            exit;
        }        
        
    }

}
