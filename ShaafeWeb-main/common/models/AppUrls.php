<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "app_urls".
 *
 * @property integer $id
 * @property integer $clinic_id
 * @property string $device_type
 * @property string $store_url
 * @property string $app_url
 */
class AppUrls extends base\AppUrls
{

	public function clinicAppUrl($request){
		$data =array();
		if(isset($request['clinic_id']) && isset($request['device_type']) && $request['device_type'] !='' && $request['clinic_id'] !=''){
			$data = Self::find()->byDeviceType($request['device_type'])->byClinicId($request['clinic_id'])->one();
		}
		return $data;
	}
}
