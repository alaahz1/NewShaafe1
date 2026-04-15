<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;

use api\components\Utility;
use common\models\PatientDependent;

class PatientDependents extends PatientDependent
{
   
    public static function getPatientDependentList($data){
        $key = yii::$app->params['encrypt_key'];
    	$pageSize = !empty($data['page_size']) ? $data['page_size'] : 5;
    	$query = PatientDependent::find()->customSelect()->byPatientId($data['patient_id'])->orderBy('dependent_name ASC');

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

    public static function createPatientDependent($post){
        if(!empty($post)){
	    	$model = new PatientDependent();
	    	$model->load($post, '');
            $key = yii::$app->params['encrypt_key'];
            $model->dependent_name = new \yii\db\Expression('AES_ENCRYPT("'.$post['dependent_name'].'","'.$key.'")');
            $model->relation = new \yii\db\Expression('AES_ENCRYPT("'.$post['relation'].'","'.$key.'")');
            $model->gender = new \yii\db\Expression('AES_ENCRYPT("'.$post['gender'].'","'.$key.'")');
            $model->other = new \yii\db\Expression('AES_ENCRYPT("'.$post['other'].'","'.$key.'")');
            $model->dob = new \yii\db\Expression('AES_ENCRYPT("'.$post['dob'].'","'.$key.'")');                    
	    	if($model->save()){
	    		return Utility::apiSuccess('create_patient_dependent');
	    	}else{
	    		return $model;
	    	}
    	}else{
    		return Utility::apiResponseError('invalid_params');
    	}
    }

    public static function deletePatientDependents($id){
    	$model = PatientDependent::find()->byId($id)->one();
    	if(!empty($model)){
    		if($model->delete()){
    			return true;
    		}else{
    			return false;
    		}
    	}else{
    		return Utility::apiResponseError('patient_dependent_not_found');
    	}
    }

    public static function getPatientDependents($id){
    	$model = PatientDependent::find()->byId($id)->one();
        if (!empty($model)) {
            return $model;
        } else
            return Utility::apiResponseError('patient_dependent_not_found');
    }
        

    public static function updatePatientDependents($id,$post){

	    $model = PatientDependent::find()->byId($id)->one();
    	if(!empty($post) && !empty($model)){

	    	$model->load($post, '');
            $key = yii::$app->params['encrypt_key'];
            $model->dependent_name = new \yii\db\Expression('AES_ENCRYPT("'.$post['dependent_name'].'","'.$key.'")');
            $model->relation = new \yii\db\Expression('AES_ENCRYPT("'.$post['relation'].'","'.$key.'")');
            $model->gender = new \yii\db\Expression('AES_ENCRYPT("'.$post['gender'].'","'.$key.'")');
            $model->other = new \yii\db\Expression('AES_ENCRYPT("'.$post['other'].'","'.$key.'")');
            $model->dob = new \yii\db\Expression('AES_ENCRYPT("'.$post['dob'].'","'.$key.'")');        

	    	if($model->save()){
	    		return Utility::apiSuccess('update_patient_dependent');
	    	}else{
	    		return $model;
	    	}
    	}else{
    		return Utility::apiResponseError('patient_dependent_not_found');
    	}
    }
    
}
