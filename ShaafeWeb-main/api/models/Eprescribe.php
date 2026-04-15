<?php 
namespace api\models;

use yii;

use api\components\Utility;
use common\models\Doctor;
use common\models\Patient;
use common\models\eazyscripts\EazyScripts;
use common\models\EasyScriptEprescribe;
use common\models\EprescribePatientPharmacies;
/**
 * 
 */
class Eprescribe
{
	/**
	 * - get new rx url for doctor
	 * @param $patient_id
	 * @return string url 
	 */
	public static function getNewRxUrl($data){
		if(isset($data['patient_id'])){

			$user_id = yii::$app->user->id;
	        if (\yii::$app->user->identity->user_role == 'doctor') {
	        	try{

                            $doctor = Doctor::find()->byUserId($user_id)->one();
		            $patient = Patient::find()->byId($data['patient_id'])->one();
			        if(isset($patient['id'])){
			            $eazyScripts = new EazyScripts(
			                yii::getAlias('@eazy_scripts_key'),
			                yii::getAlias('@eazy_scripts_secret'),
			                yii::getAlias('@eazy_scripts_subdomain')
			            );

			            $ePrescribe = new EasyScriptEprescribe($eazyScripts);
			            $ePrescribe->authenticateDoctor($doctor);
			            $result = $ePrescribe->getAutoLoginUrlNewPrescription($patient);
			            return $result;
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
		}else{
			return Utility::apiError('201', 'invalid_params');
		}

    }


    public static function getPharmacies($params){
    	$user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'patient' || \yii::$app->user->identity->user_role == 'scheduler' ) {
        	try{

	            if(\yii::$app->user->identity->user_role == 'scheduler' && isset($params['patient_id']) ){
	           		$patient = Patient::find()->byId($params['patient_id'])->one();        				
        			
        		}else{
	           		$patient = Patient::find()->byUserId($user_id)->one();
        		}

		        if(isset($patient['id'])){
		            $eazyScripts = new EazyScripts(
		                yii::getAlias('@eazy_scripts_key'),
		                yii::getAlias('@eazy_scripts_secret'),
		                yii::getAlias('@eazy_scripts_subdomain')
		            );

		            $ePrescribe = new EasyScriptEprescribe($eazyScripts);
		            $searchKey = isset($params['search']) ? $params['search'] : '';
		            $query = $ePrescribe->authenticate()->getPharmacies($searchKey,1,0);

		            // print_r($query);
		            // die;

		            $page = isset($params['page']) ? $params['page'] : 1;
        			$ppage = isset($params['page_size']) ? $params['page_size'] : 10;

        			$totalCount = $query->total;
			        $pageCount = ceil($totalCount / $ppage);
			        $tmpOffset = $totalCount - ($page * $ppage);
			        $offset = ($tmpOffset) > 0 ? $tmpOffset : 0;
			        if ($tmpOffset > 0) {
			            $limit = $ppage;
			        } else {
			            $tmpLimit = $ppage + $tmpOffset;
			            if ($tmpLimit > 0) {
			                $limit = $ppage + $tmpOffset;
			            }
			        }

			        if (isset($limit)) {
		            	$result = $ePrescribe->getPharmacies($searchKey,$limit,$offset);
			        }else{
		            	$result = $ePrescribe->getPharmacies($searchKey,$ppage,0);
			        }

			        $absoluteUrl = Yii::$app->request->absoluteUrl;

			        $myPharmaciesIds = \common\models\eloquent\EprescribePatientPharmacies::queryAllPharmaciesIdsOfPatient(['patient_id'=>$patient->id]);
			        $pharmaciesArr = [];

			        foreach ($result->data as $key => $value) {
			        	$array = json_decode(json_encode($value), true);
			        	$array['is_added'] = in_array($array['id'], $myPharmaciesIds)?true:false;
			        	$pharmaciesArr[] = $array;
			        } 

		            $response = [
			            'items' => $pharmaciesArr,
			            '_links' => [
			                'self' => $absoluteUrl,
			            ],
			            '_meta' => [
			                'currentPage' => intval($page),
			                'pageCount' => intval($pageCount),
			                'perPage' => intval($ppage),
			                'totalCount' => intval($totalCount)
			            ]
			        ];
			        $queryParams = Yii::$app->request->queryParams;
			        if ($page < $pageCount) {
			            $queryParams['page'] = $page + 1;
			            $response['_links']['next'] = substr($absoluteUrl, 0, strpos($absoluteUrl, '?')) . '?' . http_build_query($queryParams);
			        }

			        if ($page > 1) {
			            $queryParams['page'] = $page - 1;
			            $response['_links']['prev'] = substr($absoluteUrl, 0, strpos($absoluteUrl, '?')) . '?' . http_build_query($queryParams);
			        }

		            return $response;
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

    /**
     * - get pharmacies from EXR Server (third party)
     * @param $params
     */
    public static function getPatientPharmacies($params){
    	$user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'patient' || \yii::$app->user->identity->user_role == 'scheduler') {
        	try{
        		
        		if(\yii::$app->user->identity->user_role == 'scheduler' && isset($params['patient_id']) ){
	           		$patient = Patient::find()->byId($params['patient_id'])->one();        				
        			
        		}else{
	           		$patient = Patient::find()->byUserId($user_id)->one();
        		}

		        if(isset($patient['id'])){
		            $eazyScripts = new EazyScripts(
		                yii::getAlias('@eazy_scripts_key'),
		                yii::getAlias('@eazy_scripts_secret'),
		                yii::getAlias('@eazy_scripts_subdomain')
		            );

		            $ePrescribe = new EasyScriptEprescribe($eazyScripts);
		            $searchKey = isset($params['search']) ? $params['search'] : '';
		            $query = $ePrescribe->authenticate()->getPatientPharmacies($patient, $searchKey ,1 , 0);

		            // print_r($query);
		            // die;

		            $page = isset($params['page']) ? $params['page'] : 1;
        			$ppage = isset($params['page_size']) ? $params['page_size'] : 10;

        			$totalCount = $query->total;
			        $pageCount = ceil($totalCount / $ppage);
			        $tmpOffset = $totalCount - ($page * $ppage);
			        $offset = ($tmpOffset) > 0 ? $tmpOffset : 0;
			        if ($tmpOffset > 0) {
			            $limit = $ppage;
			        } else {
			            $tmpLimit = $ppage + $tmpOffset;
			            if ($tmpLimit > 0) {
			                $limit = $ppage + $tmpOffset;
			            }
			        }

			        if (isset($limit)) {
		            	$result = $ePrescribe->getPatientPharmacies($patient, $searchKey, $limit, $offset);
			        }else{
		            	$result = $ePrescribe->getPatientPharmacies($patient, $searchKey, $ppage, 0);
			        }

			        $absoluteUrl = Yii::$app->request->absoluteUrl;



		            $response = [
			            'items' => $result->data,
			            '_links' => [
			                'self' => $absoluteUrl,
			            ],
			            '_meta' => [
			                'currentPage' => intval($page),
			                'pageCount' => intval($pageCount),
			                'perPage' => intval($ppage),
			                'totalCount' => intval($totalCount)
			            ]
			        ];
			        $queryParams = Yii::$app->request->queryParams;
			        if ($page < $pageCount) {
			            $queryParams['page'] = $page + 1;
			            $response['_links']['next'] = substr($absoluteUrl, 0, strpos($absoluteUrl, '?')) . '?' . http_build_query($queryParams);
			        }

			        if ($page > 1) {
			            $queryParams['page'] = $page - 1;
			            $response['_links']['prev'] = substr($absoluteUrl, 0, strpos($absoluteUrl, '?')) . '?' . http_build_query($queryParams);
			        }
			        
		            return $response;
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

    /**
     * - get pharmacies from local db
     * @param $params
     */
    public static function getPatientPharmaciesV2($params){
    	$user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'patient' || \yii::$app->user->identity->user_role == 'scheduler' || \yii::$app->user->identity->user_role == 'doctor') {
        	try{
        		
        		if((\yii::$app->user->identity->user_role == 'scheduler' || \yii::$app->user->identity->user_role == 'doctor') && isset($params['patient_id']) ){
	           		$patient = Patient::find()->byId($params['patient_id'])->one();        				
        			
        		}else{
	           		$patient = Patient::find()->byUserId($user_id)->one();
        		}


		        if(isset($patient['id'])){
		        	$params['pagination'] =  true;
		        	$params['patient_id'] =  $patient->id;
		        	$params['search'] =  isset($params['search'])?$params['search']:'';
        			$pharmacies = \common\models\eloquent\EprescribePatientPharmacies::queryAllPharmacyByPatient($params);

        			$pharmaciesArray = [];
        			foreach ($pharmacies->getModels() as $parmachy) {
        				$parmachy['pharmacy_details'] = json_decode($parmachy['pharmacy_details']);
        				$pharmaciesArray[] = $parmachy;
        			}

        			$pharmacies->setModels($pharmaciesArray);	
        			return $pharmacies;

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


    public static function addPatientPharmacies($params){
    	$user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'patient' || \yii::$app->user->identity->user_role == 'scheduler' ) {
        	try{	           
				if(\yii::$app->user->identity->user_role == 'scheduler' && isset($params['patient_id']) ){
	           		$patient = Patient::find()->byId($params['patient_id'])->one();        				
        			
        		}else{
	           		$patient = Patient::find()->byUserId($user_id)->one();
        		}
		        if(isset($patient['id'])){
		            $eazyScripts = new EazyScripts(
		                yii::getAlias('@eazy_scripts_key'),
		                yii::getAlias('@eazy_scripts_secret'),
		                yii::getAlias('@eazy_scripts_subdomain')
		            );

		            $postData = [
		              "addedIds" => [$params['pharmacy_id']],
		              "deletedIds" => []
		            ];

		            $ePrescribe = new EasyScriptEprescribe($eazyScripts);
		            $result = $ePrescribe->authenticate()->addPatientPharmacies($patient,$postData);
		            
		            return $result;
		            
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

    public static function addPatientPharmaciesV2($params){
    	$user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'patient' || \yii::$app->user->identity->user_role == 'scheduler' ) {
        	try{	           
				if(\yii::$app->user->identity->user_role == 'scheduler' && isset($params['patient_id']) ){
	           		$patient = Patient::find()->byId($params['patient_id'])->one();        				
        			
        		}else{
	           		$patient = Patient::find()->byUserId($user_id)->one();
        		}
		        if(isset($patient['id'])){
		            $eazyScripts = new EazyScripts(
		                yii::getAlias('@eazy_scripts_key'),
		                yii::getAlias('@eazy_scripts_secret'),
		                yii::getAlias('@eazy_scripts_subdomain')
		            );

		            $ePrescribe = new EasyScriptEprescribe($eazyScripts);
		            $ePrescribe->authenticate();

		            $pharmacy = $ePrescribe->getPharmacy($params['pharmacy_id']);

		            if($pharmacy){

		            	$ePrescribe = EprescribePatientPharmacies::find()->byPatient($patient->id)->byPharmacy($params['pharmacy_id'])->one();
		            	if(isset($ePrescribe['id'])){
			            	$ePrescribe->pharmacy_details = json_encode($pharmacy);
		            	}else{
			            	$ePrescribe = new EprescribePatientPharmacies;
			            	$ePrescribe->patient_id = $patient->id;
			            	$ePrescribe->pharmacy_id = $params['pharmacy_id'];
			            	$ePrescribe->pharmacy_details = json_encode($pharmacy);
		            	}
		            	$ePrescribe->save();

		            	$cmd = sprintf("easy-script/add-patient-pharmacies %s %s",$patient->id,$params['pharmacy_id']);
            			Utility::execPhpCommand($cmd);

		            	return $ePrescribe;
		            }else{
		            	return Utility::apiError('201', 'invalid_params');
		            }
		            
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



    public static function removePatientPharmacies($params){
    	$user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'patient' || \yii::$app->user->identity->user_role == 'scheduler') {
        	try{

				if(\yii::$app->user->identity->user_role == 'scheduler' && isset($params['patient_id']) ){
	           		$patient = Patient::find()->byId($params['patient_id'])->one();        				
        			
        		}else{
	           		$patient = Patient::find()->byUserId($user_id)->one();
        		}
        		
		        if(isset($patient['id'])){
		            $eazyScripts = new EazyScripts(
		                yii::getAlias('@eazy_scripts_key'),
		                yii::getAlias('@eazy_scripts_secret'),
		                yii::getAlias('@eazy_scripts_subdomain')
		            );

		            $postData = [
		              "addedIds" => [],
		              "deletedIds" => [$params['pharmacy_id']]
		            ];

		            $ePrescribe = new EasyScriptEprescribe($eazyScripts);
		            $result = $ePrescribe->authenticate()->addPatientPharmacies($patient,$postData);
		            
		            return $result;
		            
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

    public static function removePatientPharmaciesV2($params){
    	$user_id = yii::$app->user->id;
        if (\yii::$app->user->identity->user_role == 'patient' || \yii::$app->user->identity->user_role == 'scheduler') {
        	try{

				if(\yii::$app->user->identity->user_role == 'scheduler' && isset($params['patient_id']) ){
	           		$patient = Patient::find()->byId($params['patient_id'])->one();        				
        			
        		}else{
	           		$patient = Patient::find()->byUserId($user_id)->one();
        		}
        		
		        if(isset($patient['id'])){
		            
		            $ePrescribe = EprescribePatientPharmacies::find()->byPatient($patient->id)->byPharmacy($params['pharmacy_id'])->one();
	            	if(isset($ePrescribe['id'])){
		            	
	            		$ePrescribe->delete();
	            	}

	            	$cmd = sprintf("easy-script/remove-patient-pharmacies %s %s",$patient->id,$params['pharmacy_id']);
        			Utility::execPhpCommand($cmd);

	            	return $ePrescribe;
		            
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