<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;

use api\models\Carts;

use common\models\CartClinic;
use common\models\CartDoctors;

class CartController extends \api\components\Controller {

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
     * @return object
     * @descS index action   
     */
    public function actionIndex() {
        
        $params = $this->requestParams;
        return Carts::getCartList($params);
    }

    /**
     * @return object
     * @descS create action   
     */
    public function actionCreate() {
        
        $params = $this->requestParams;
        return Carts::createCart($params);
    }  
    /**
     * @return object
     * @descH cart detail   
     */
    public function actionDetail() {
        $params = $this->requestParams;
        return Carts::cartDetails($params);
    }  
    /**
     * @return object
     * @descH cart detail   
     */
    public function actionSelectedClinics() {
        $params = $this->requestParams;
        return \common\models\CartClinic::selectedClinicsOfCart($params);
    }  
    
    /**
     * @return object
     * @descS update action   
     */
    public function actionUpdateCart($id) {
        return Carts::updateCart($id,$this->requestParams);
    }
    
    /**
     * @return object
     * @descS delete cart 
     */
    public function actionDeleteCart($id) {
        return Carts::deleteCart($id);
    }
    
    public function actionAddDoctorInCart(){
        return CartDoctors::addDoctorInCart($this->requestParams);
    }
    
    /**
     * @descH check where the clinic is already added into two or more cart and also check the cart limit of clinic
     * @param type $id
     */
    public function actionCheckClinicCartLimit($id){
        return CartClinic::checkClinicCartLimit($id);
    }
    
    public function actionCartView($id){
        return CartClinic::cartView($id);
    }
    
    public function actionCartDetail($id){
        return Carts::cartDetail($id);
    }
    
    public function actionCartDoctors(){
        $params = $this->requestParams;
        return CartDoctors::getCartDoctors($params);
    }

    /**
     * @desc request for cart booking
     * @return mixed 
     */
    public function actionRequestCartApointment(){
        $params = $this->requestParams;
        return Carts::requestCartApointment($params);
    }
    
    public function actionQuestionnaireList(){
        return \common\models\Questionnaire::find()->all();
    }
    /**
     * @desc reson list
     * @return mixed 
     */
    public function actionClinicReasonList(){
        return \api\models\ClinicReasonsOfVisit::getClinicAllReason($this->requestParams);
    }
    
    public function actionCheckIsAnyDoctorOnline(){
        return CartDoctors::checkIsAnyDoctorOnline($this->requestParams);
    }
    
    public function actionCheckDoctorInCart(){
        if(\yii::$app->user->identity->user_role==='doctor'){
            return CartDoctors::CheckDoctorInCart($this->requestParams,  \yii::$app->user->id);
        }
        return false;
        
    }

    public function actionCheckUcExpire(){
        $params = $this->requestParams;
        return Carts::checkUrgentCareExpireDate($params);
    }

    /**
     * @descH fun() will use to check clinic message permission of logged in user as doctor
     * Check clinic message permission
     * @return boolean 
     */
    public function actionMessagePermission() {
        return \common\models\Doctor::ckeckClinicMsgPermission(Yii::$app->user->id);
    }


}
