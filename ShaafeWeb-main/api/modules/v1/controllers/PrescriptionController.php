<?php

namespace api\modules\v1\controllers;

use yii;
use yii\helpers\ArrayHelper;

use common\models\PatientAppointment;

class PrescriptionController extends \api\components\Controller {
    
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
     * Add prescription
     * @return type
     */
    public function actionAddPrescription() {
        $post = $this->requestParams; 
        return PatientAppointment::addPrescription($post);
    } 
    /**
     * Get patient prescription for doctor
     * @return type
     */
    public function actionGetPrescription() {
        $post = $this->requestParams; 
        return PatientAppointment::getPrescription($post);
    } 
    /**
     * Get patient lab test for appoinment
     * @return type
     */
    public function actionGetPatientLabTest() {
        $post = $this->requestParams; 
        return \common\models\PatientAppointmentLabTest::getPatientLabTest($post);
    } 
     
    /**
     * Get patient lab test for prescription
     * @return type
     */
    public function actionGetPatientPrescription() {
        $post = $this->requestParams; 
        return \common\models\PatientAppointmentMedicine::getPatientPrescription($post);
    } 
    /**
     * Get patient prescription detail
     * @return type
     */
    public function actionPatientPrescriptionDetail($id) {
        $post = $this->requestParams; 
        return \common\models\PatientAppointmentMedicine::getPatientPrescriptionDetail($id);
    } 
    /**
     * Get patient lab test detail
     * @param type $id
     * @return type
     */
    public function actionPatientLabTestDetail($id) {
        return \common\models\PatientAppointmentLabTest::getLabTestDetail($id);
    }
    /**
     * Get patient radiology detail
     * @param type $id
     * @return type
     */
    public function actionPatientRadiologyDetail($id) {
        return \common\models\PatientAppointmentRadiology::getRadiologyDetail($id);
    } 
    /**
     * Get patient radiologies
     * @param type $id
     * @return type
     */
    public function actionPatientRadiologies() {
        $post = $this->requestParams; 
        return \common\models\PatientAppointmentRadiology::getPatientRadiology($post);
    }
    
    
}
