<?php
namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use api\models\ClinicTool;


class ClinicToolsController extends \api\components\Controller {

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
       return ClinicTool::getClinicToolsList($data);
    }

    /**
     * add patient dependent
     */
    public function actionCreate(){
        $post = $this->requestParams;
        return ClinicTool::createClinicTool($post);
    }

    /**
     * delete patient dependent 
     */
    public function actionDelete($id) {
        return ClinicTool::deleteClinicTool($id);
    }

    /**
     * view patient dependent
     */
    public function actionView($id) {
        return ClinicTool::getClinicTool($id);
    }

    /**
     * update patient dependent 
     */
    public function actionUpdate($id) {
        $post = $this->requestParams;
        return ClinicTool::updateClinicTool($id,$post);
     }
}
