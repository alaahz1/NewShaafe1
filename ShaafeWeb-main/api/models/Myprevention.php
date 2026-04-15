<?php 
namespace api\models;

use yii;

use api\components\Utility;

use common\models\Patient;
use common\models\armageddon\Armageddon;
use common\models\ArmageddonMyprevention;

/**
 * 
 */
class Myprevention
{
	/**
	 * - get my prevention url
	 * @param String $tokenParam
	 */
	public static function getPreventionUrl($tokenParam){

        if (\yii::$app->user->identity->user_role == 'patient') {
			$user_id = yii::$app->user->id;
        	try{

	            $patient = Patient::find()->byUserId($user_id)->one();
		        if(isset($patient['id'])){

		            $armageddon = new Armageddon;
	                $prevention = new ArmageddonMyprevention($armageddon);

		        	if(!$patient->armageddon_prevention_id){
		        		$patient = $prevention->register($patient);
		        	}

		        	$accessToken = \Yii::$app->request->headers->get($tokenParam);
	                $res = $prevention->authenticate($patient,$accessToken);

	                $res = json_decode(json_encode($res),1);
	                unset($res['data']); 
	                return $res; 
		        }else{
					return Utility::apiError('201', 'invalid_params');
		        }
        	}catch(\Exception $e){
        		return $e->__toString();
        		// return Utility::apiError('201', 'invalid_params');
        	}
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
		
    }


}