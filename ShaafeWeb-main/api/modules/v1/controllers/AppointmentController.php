<?php

namespace api\modules\v1\controllers;

use yii;
use yii\helpers\ArrayHelper;
use api\models\Doctors;
use api\models\Discharge;
use api\models\Appointment;
use common\models\WhiteBoardImage;
use common\models\UploadChatFile;
use common\models\EmrPatientVisit;
use api\components\Utility;
use api\models\Validate;
use api\models\GoldenPay;
use api\models\FlutterWave;

class AppointmentController extends \api\components\Controller
{

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors()
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'authenticator' => [
                'except' => ['balance', 'white-board-image', 'get-appointment', 'remove-block-slot', 'report-csv']
            ],
        ]);
    }

    #-

    public function actionIndex()
    {
        $data = $this->requestParams;
        return array(); //Doctors::getDoctorList($data);
    }

    public function actionView($id)
    {
        $appointment = Appointment::getAppointmentsById($id);
        if (isset($appointment->id)) {
            if (Validate::getAppointmentValidUser($appointment)) {
                return $appointment;
            } else {
                return Utility::apiError('403', 'invalid_user_access');
            }
        }
        return $appointment;
    }

    public function actionGetAppointment()
    {
        $appointment = Appointment::getAppointmentByCode($this->requestParams['code']);
        return $appointment;
    }

    public function actionByStatus()
    {
        $appointment = Appointment::getAppointmentByStatus($this->requestParams);
        return $appointment;
    }

    public function actionCreate()
    {

        $post = $this->requestParams;
        $appointment = new Appointment();
        return $appointment->addAppointment($post);
    }

    public function actionUpdate($id)
    {

        $post = $this->requestParams;
        $appointment = new Appointment();
        return $appointment->updateAppointment($id, $post);
    }

    public function actionDelete($id)
    {
        return Appointment::deleteAppointment($id);
    }

    #-

    public function actionStatusUpdate()
    {
        $post = $this->requestParams;
        return Appointment::updateStatus($post);
    }

    public function actionBalance()
    {
        $stripe = new \api\models\StripePayment();
        return $stripe->paynow();
    }

    public function actionWhiteBoardImage()
    {
        $model = new WhiteBoardImage();
        $saveImage = $model->uploadImage();
        if (!empty($saveImage)) {
            return $saveImage;
        } else {
            return Utility::apiError(201, 'image_upload_error');
        }
    }

    /*
     * Get clinic dicharge summary
     */

    public function actionClinicDischargeSummary()
    {
        $post = $this->requestParams;
        return Discharge::getClinicDischargeSummary($post);
    }

    public function actionSearchDischargeSummary()
    {
        $post = $this->requestParams;
        return Discharge::getClinicDischargeSummary($post);
    }

    public function actionSendDischargeSummary()
    {
        $post = $this->requestParams;
        return Discharge::sendDischargeSummary($post);
    }

    public function actionDischargeFileInfo()
    {
        $post = $this->requestParams;
        return Discharge::getPatientDischargeFileInfo($post);
    }

    public function actionUploadChatFile()
    {
        $model = new UploadChatFile();
        $saveImage = $model->UploadFile();
        if (!empty($saveImage)) {
            return yii::getAlias('@chat_file_path') . '/' . $saveImage;
        } else {
            return Utility::apiError(201, 'invalid_file_error');
        }
    }

    public function actionInstantBooking()
    {
        $post = $this->requestParams;
        $appointment = new Appointment();
        return $appointment->addInstantAppointment($post);
    }

    public function actionPokitdocApi()
    {
        $post = $this->requestFormData;
        $appointment = new Appointment();
        return $appointment->insurancePokitDoc($post);
    }

    public function actionVerifyInsurance()
    {
        $post = $this->requestParams;
        $appointment = new Appointment();
        return $appointment->veryfyInsuranceDetail($post);
    }

    /**
     * @descA This action is used to update payment status of golden pay   
     */
    public function actionGoldenpayStatus()
    {
        $post = $this->requestParams;
        return GoldenPay::checkAcknowledgement($post);
    }

    /**
     * @descA This action is used to remove block slot of appointment    
     */
    public function actionRemoveBlockSlot()
    {
        return Appointment::removeBlockAppointmentSlot();
    }

    /**
     * @descA function use to re booking appointment after payment done golden pay
     * @return response json
     */
    public function actionReBooking()
    {
        $post = $this->requestParams;
        return GoldenPay::reBookingAppointment($post);
    }

    /**
     * @descA function use to get patient appointment Encounter  details
     * @return mixed 
     */
    public function actionGetPatientAppointEncDetails()
    {
        $post = $this->requestParams;
        $clinicEmrCode = '';
        if (isset($post['appointment_id'])) {
            $appointment = Appointment::getAppointmentsById($post['appointment_id']);
            $patient = \common\models\Patient::find()->byId($appointment->patient_id)->one();
            if (!empty($patient->clinic->emrList)) {
                $clinicEmrCode = $patient->clinic->emrList->emr_code;
            }
        }
        if ($clinicEmrCode == 'C2MD2017' || $clinicEmrCode == 'Other') {
            return \api\models\Clinics::getEmrLink($patient->clinic->id);
        } else {
            return EmrPatientVisit::getPatientAppointEncDetails($post);
        }
    }

    public function actionReport()
    {
        $post = $this->requestParams;
        return Appointment::getAppointmentReport($post);
    }

    public function actionReportCsv()
    {
        $post = $this->requestParams;
        return Appointment::getAppointmentReportCsv($post);
    }

    /**
     * @descH function will work for add disposition behalf of appointment 
     * @return type
     */
    public function actionAddDisposition()
    {
        $post = $this->requestParams;
        return Appointment::updateDisposition($post);
    }

    /**
     * to get appointment count 
     * @return mixed|Array 
     */
    public function actionAppointmentStats()
    {
        $post = $this->requestParams;
        return Appointment::getAppointmentStats($post);
    }

    /**
     * to get appointment's related users for socket events 
     * @return mixed|Array 
     */
    public function actionAppointmentRelatedUsers()
    {
        $post = $this->requestParams;
        return Appointment::getAppointmentRelatedUsers($post);
    }

    /**
     * @descA This action is used to update payment status of flutterwave pay   
     */
    public function actionFlutterwaveStatus()
    {
        $post = $this->requestParams;

        return FlutterWave::checkAcknowledgement($post);
    }

    /**
     * @descA function use to re booking appointment after payment done golden pay
     * @return response json
     */
    public function actionFlutterwaveReBooking()
    {
        $post = $this->requestParams;
        return FlutterWave::reBookingAppointment($post);
    }
    
    public function actionDetail($id)
    {
        \common\models\PatientAppointment::appointmentDetail($id);
    }
}
