<?php
namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use api\models\PatientDependents;


class PatientDependentController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => []
                    ],
        ]);
    }
    
    /**
     * list fo patient dependent
     */
    public function actionIndex() {
        $data = $this->requestParams;
       return PatientDependents::getPatientDependentList($data);
    }

    /**
     * add patient dependent
     */
    public function actionCreate(){
        $post = $this->requestParams;
        return PatientDependents::createPatientDependent($post);
    }

    /**
     * delete patient dependent 
     */
    public function actionDelete($id) {
        return PatientDependents::deletePatientDependents($id);
    }

    /**
     * view patient dependent
     */
    public function actionView($id) {
        return PatientDependents::getPatientDependents($id);
    }

    /**
     * update patient dependent 
     */
    public function actionUpdate($id) {
        $post = $this->requestParams;
        return PatientDependents::updatePatientDependents($id,$post);
     }
}
