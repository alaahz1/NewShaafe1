<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;

use api\components\Utility;
use common\models\VersionDetail;

class VersionSetting extends VersionDetail
{
   
    public static function getVersionDetailList($data){
    	$pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
    	$query = VersionDetail::find();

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
        return $dataProvider;         
    }

    public static function createVersionDetail($post){
    	if(!empty($post)){

	    	$model = new VersionDetail();
	    	$model->load($post, '');

	    	if($model->save()){
	    		return Utility::apiSuccess('create_version_detail');
	    	}else{
	    		return $model;
	    	}
    	}else{
    		return Utility::apiResponseError('invalid_params');
    	}
    }

    public static function deleteVersionDetail($id){
    	$model = VersionDetail::find()->byId($id)->one();
    	if(!empty($model)){
    		if($model->delete()){
    			return true;
    		}else{
    			return false;
    		}
    	}else{
    		return Utility::apiResponseError('version_detail_not_found');
    	}
    }

    public static function getVersionDetail($id){
    	$model = VersionDetail::find()->byId($id)->one();
        if (!empty($model)) {
            return $model;
        } else
            return Utility::apiResponseError('version_detail_not_found');
    }

    public static function updateVersionDetail($id,$post){

	$model = VersionDetail::find()->byId($id)->one();
    	if(!empty($post) && !empty($model)){

	    	$model->load($post, '');

	    	if($model->save()){
	    		return Utility::apiSuccess('update_clinic_tool');
	    	}else{
	    		return $model;
	    	}
    	}else{
    		return Utility::apiResponseError('version_detail_not_found');
    	}
    }
    
}
