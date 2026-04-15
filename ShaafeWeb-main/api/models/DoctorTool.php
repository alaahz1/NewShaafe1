<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;

use api\components\Utility;
use common\models\DoctorTools;
use common\models\Doctor;
use common\models\DoctorClinics;

/**
 *@author Amir Ansari <amira@neuronsolutions.com>
 *@desc Doctor Tools model to perform acton on Doctor tools 
 */
class DoctorTool extends DoctorTools
{
   
    public static function getDoctorToolsList($data){
    	$pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
    	$query = DoctorTools::find()
                ->byClinicId($data['clinic_id']);
        $query->orderBy('name ASC');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => $pageSize],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                    'created_at' => SORT_DESC,
                ]
            ],
        ]);

        foreach ($dataProvider->getModels() as $tool){
            if (!preg_match("~^(?:f|ht)tps?://~i", $tool['link'])) {
                $tool['link'] = "http://" . $tool['link'];
            }
        }

        return $dataProvider;         
    }

    public static function createDoctorTool($post){
    	if(!empty($post)){

	    	$model = new DoctorTools();
	    	$model->load($post, '');

	    	if($model->save()){
	    		return Utility::apiSuccess('create_doctor_tool');
	    	}else{
	    		return $model;
	    	}
    	}else{
    		return Utility::apiResponseError('invalid_params');
    	}
    }

    public static function deleteDoctorTool($id){
    	$model = DoctorTools::find()->byId($id)->one();
    	if(!empty($model)){
    		if($model->delete()){
    			return true;
    		}else{
    			return false;
    		}
    	}else{
    		return Utility::apiResponseError('doctor_tool_not_found');
    	}
    }

    public static function getDoctorTool($id){
    	$model = DoctorTools::find()->byId($id)->one();
        if (!empty($model)) {
            return $model;
        } else
            return Utility::apiResponseError('doctor_tool_not_found');
    }

    public static function updateDoctorTool($id,$post){

	$model = DoctorTools::find()->byId($id)->one();
    	if(!empty($post) && !empty($model)){

	    	$model->load($post, '');

	    	if($model->save()){
	    		return Utility::apiSuccess('update_clinic_tool');
	    	}else{
	    		return $model;
	    	}
    	}else{
    		return Utility::apiResponseError('doctor_tool_not_found');
    	}
    }

    /**
     *@author Amir Ansari <amira@neuronsolutions.com>
     *@param $doctor_id
     *@return array
     *@desc Doctor Tools model to perform acton on Doctor tools 
     */
    public static function getDoctorToolsClinic($doctor_id){
        $doctor = Doctor::find()->byId($doctor_id)->one();
        $clinicIdList = [];
        if(!empty($doctor)){
            $clinic = DoctorClinics::find()->findByDoctorId($doctor->id)->byStatus('active')->all();
            $i = 0;
            foreach ($clinic as $value) {
                $doctorTools =  DoctorTools::find()->byClinicId($value->clinic->id)->all();

                if(!empty($doctorTools)){

                    foreach ($doctorTools as $tool){
                        if (!preg_match("~^(?:f|ht)tps?://~i", $tool['link'])) {
                            $tool['link'] = "http://" . $tool['link'];
                        }
                    }
                    
                    $clinicIdList[$i]['id'] = $value->clinic->id;
                    $clinicIdList[$i]['clinic_id'] = $value->clinic->clinic_id;
                    $clinicIdList[$i]['clinic_name'] = $value->clinic->clinic_name;
                    $clinicIdList[$i]['clinic_tools'] = $doctorTools;
                    $i++;
                }
            }    
        }                       
        return $clinicIdList;
    }

    
}
