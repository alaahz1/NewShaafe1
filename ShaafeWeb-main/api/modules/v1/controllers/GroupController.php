<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;

use common\models\Clinic;

use api\components\Utility;
use api\models\Groups;

/**
 * @desc group controller 
 */
class GroupController extends \api\components\Controller {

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

    public function actionIndex(){
        $data = $this->requestParams;
        return Groups::getGroupList($data);   
    }

    /**
     * - create new one 
     */
    public function actionCreate(){
        $data = $this->requestParams;
        return Groups::addNewGroup($data);
    }

    /**
     * - view  
     */
    public function actionView($id){
        return Groups::getGroup($id);
    }

    /**
     * - update  
     */
    public function actionUpdate($id){
        $data = $this->requestParams;
        return Groups::updateGroup($id,$data);
    }

    /**
     * - get clinic's group list
     */
    public function actionListClinicGroup() {
        $data = $this->requestParams;
        return Groups::getListClinicGroup($data);
    }
    /**
     * - get patients by group 
     */
    public function actionListPatientByGroup() {
        $data = $this->requestParams;
        return Groups::getListPatientByGroup($data);
    }

    /**
     * - get patients by group 
     */
    public function actionListPatientByGroupAndNoGroup() {
        $data = $this->requestParams;
        return Groups::getListPatientByGroupAndNoGroup($data);
    }
        
    /**
     * - update group patient 
     */
    public function actionUpdatePatientOfGroup() {
        $data = $this->requestParams;
        return Groups::addRemovePatientGroup($data);
    }
    /**
     * - patient group detail 
     */
    public function actionPatientGroupDetail() {
        $data = $this->requestParams;
        return Groups::patientGroupDetail($data);
    }
    
    

}
