<?php
namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use api\models\DoctorTool;

/**
 *@author Amir Ansari <amira@neuronsolutions.com>
 *@desc Doctor Tools Controller 
 */
class DoctorToolsController extends \api\components\Controller {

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
       return DoctorTool::getDoctorToolsList($data);
    }

    /**
     * add patient dependent
     */
    public function actionCreate(){
        $post = $this->requestParams;
        return DoctorTool::createDoctorTool($post);
    }

    /**
     * delete patient dependent 
     */
    public function actionDelete($id) {
        return DoctorTool::deleteDoctorTool($id);
    }

    /**
     * view patient dependent
     */
    public function actionView($id) {
        return DoctorTool::getDoctorTool($id);
    }

    /**
     * update patient dependent 
     */
    public function actionUpdate($id) {
        $post = $this->requestParams;
        return DoctorTool::updateDoctorTool($id,$post);
    }

    /**
     *@author Amir Ansari <amira@neuronsolutions.com>
     *@desc get patient's doctor tool clinic wise
     */
    public function actionGetDoctorToolsClinic() {
        $queryParams = $this->requestParams;
        return DoctorTool::getDoctorToolsClinic($queryParams['doctorId']);
    }
}
