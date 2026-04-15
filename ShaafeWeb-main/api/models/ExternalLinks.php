<?php

namespace api\models;

use Yii;
use yii\base\Model;
use api\components\Utility;
use common\models\CsvUsers;


class ExternalLinks extends Model
{
   
   /**
    * -create URL to download a aws object 
    * -
    */
    public static function getErrorCsvDownloadLink($data){
    	if(isset($data['id'])){
            $csvDetails = CsvUsers::find()->byDownloadToken($data['id'])->one();
            if(isset($csvDetails['id'])){
                if($csvDetails['fail_csv_url']!=''){
                    try{
                        $csvDetails->download_token = Yii::$app->security->generateRandomString(64);
                        $csvDetails->save();
                        return [
                                'link' => Yii::$app->urlManager->createAbsoluteUrl([yii::getAlias('@api_bucket_image').'/external-links/error-csv-download-link-once','access-token'=> $csvDetails->download_token]),
                                'name'=> $csvDetails->original_name
                            ];
                    }catch (\Exception $e){
                        return Utility::apiError('403', 'expired_link');
                    }
                }else{
                    return Utility::apiError('201', 'invalid_params');
                }
            }else{
                return Utility::apiError('201', 'invalid_params');
            }
        }else{
            return Utility::apiError('201', 'invalid_params');
        }         
    }
    
}
