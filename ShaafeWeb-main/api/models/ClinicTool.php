<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;

use api\components\Utility;
use common\models\ClinicTools;

/**
 * @author Amir Ansari <amira@neuronsolutions.com>
 * @desc this class is used to perform action on clinic tools  
 */
class ClinicTool extends ClinicTools
{
    /**
     * @author Amir Ansari <amira@neuronsolutions.com>
     * @param $data
     * @return mixed
     * @desc function use to get clinic tools list 
     */
    public static function getClinicToolsList($data){
    	$pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
    	$query = ClinicTools::find()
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

    /**
     * @author Amir Ansari <amira@neuronsolutions.com>
     * @param $post
     * @return mixed
     * @desc function use to create clinic tools  
     */
    public static function createClinicTool($post){
    	if(!empty($post)){

	    	$model = new ClinicTools();
	    	$model->load($post, '');

	    	if($model->save()){
	    		return Utility::apiSuccess('create_clinic_tool');
	    	}else{
	    		return $model;
	    	}
    	}else{
    		return Utility::apiResponseError('invalid_params');
    	}
    }

    /**
     * @author Amir Ansari <amira@neuronsolutions.com>
     * @param $id
     * @return mixed
     * @desc function use to delete clinic tools   
     */
    public static function deleteClinicTool($id){
    	$model = ClinicTools::find()->byId($id)->one();
    	if(!empty($model)){
    		if($model->delete()){
    			return true;
    		}else{
    			return false;
    		}
    	}else{
    		return Utility::apiResponseError('clinic_tool_not_found');
    	}
    }

    /**
     * @author Amir Ansari <amira@neuronsolutions.com>
     * @param $id
     * @return mixed
     * @desc function use to get clinic tools   
     */
    public static function getClinicTool($id){
    	$model = ClinicTools::find()->byId($id)->one();
        if (!empty($model)) {
            return $model;
        } else
            return Utility::apiResponseError('clinic_tool_not_found');
    }

    /**
     * @author Amir Ansari <amira@neuronsolutions.com>
     * @param $id,$post
     * @return mixed
     * @desc function use to update clinic tool   
     */
    public static function updateClinicTool($id,$post){
	    $model = ClinicTools::find()->byId($id)->one();
    	if(!empty($post) && !empty($model)){

	    	$model->load($post, '');

	    	if($model->save()){
	    		return Utility::apiSuccess('update_clinic_tool');
	    	}else{
	    		return $model;
	    	}
    	}else{
    		return Utility::apiResponseError('clinic_tool_not_found');
    	}
    }
    
}
