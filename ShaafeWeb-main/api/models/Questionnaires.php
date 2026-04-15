<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use api\components\Utility;
use common\models\Questionnaire;
use common\models\PatientQuestionnaire;
use common\models\PatientAppointment;


class Questionnaires extends Questionnaire {

    public static function getQuestionnair() {
        $query = Questionnaire::find()->all();
        return $query;
    }

    public static function getPatientQuestionnaireAnswers($param){
    	$patient_id = $param['patient_id'];
        $doctor_id = $param['doctor_id'];
    	if(isset($param['appointment_id'])){
    		$appointment = PatientAppointment::find()->byId($param['appointment_id'])->one();
	        if (!empty($appointment) && $appointment->booking_type=='cart') {
	            return \common\models\PatientCartQuestionnaire::patientQuestionnaireAnswers($patient_id,$appointment->clinic_id);
	        } 
    	}
        return PatientQuestionnaire::patientQuestionnaireAnswers($patient_id, $doctor_id);
    }

}
