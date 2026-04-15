<?php
namespace api\modules\v1\controllers;

use yii\helpers\ArrayHelper;
use api\components\Utility;
use common\models\NurseClinics;
use api\models\Appointment;

/**
 * @desc doctor controller 
 */
class NurseController extends \api\components\Controller {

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
     * 
     * @return object
     * @desc index action 
     */
#validate in function getdoctorlist according to role.
    public function actionIndex() {
        $data = $this->requestParams;
        return NurseClinics::nuresList($data);
    }

    /**
     * 
     * @return object
     * @desc create action 
     */
    public function actionCreate() {
        $post = $this->requestParams;
        if (\yii::$app->user->identity->user_role === 'admin') {
            return $clinicAdmin = NurseClinics::createNurse($post);
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    
    #- 
    /**
     * 
     * @param $id
     * @return object
     * @desc create action 
     */
    public function actionDelete($id) {
        return NurseClinics::deleteNurse($id);
    }

    /**
     * 
     * @param $id
     * @return object
     * @desc view action 
     */
    public function actionView($id) {
        return NurseClinics::getNurseId($id);
    }

    /**
     * 
     * @param $id
     * @return object
     * @desc update action 
     */
    public function actionUpdate($id) {
        return NurseClinics::updateNurse($id, $this->requestParams);
    }
    
    public function actionUpdatePassword($id) {
        $post = $this->requestParams;
         if(\yii::$app->user->identity->user_role == 'admin'){
            $userModel = new \common\models\User();
            $user = $userModel->adminChangePassword($id,$post);
            if($user) {
                return true;
            }
            return false;
        }else{
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

}
