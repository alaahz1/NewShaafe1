<?php

namespace api\modules\v1\controllers;

use yii;
use yii\web\Controller;
use common\models\base\County;
use common\models\DoctorSchedule;
use common\models\User;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
use api\models\Patients;
use api\models\PatientFile;
use api\models\DoctorSchedules;
use api\components\Utility;
use common\models\PatientInsurance;
use api\models\Appointment;
use common\models\PatientAppointment;
use common\models\ReviewRating;
use api\models\Reviews;
use common\models\Patient;
use api\models\Question;
use api\models\PatientSurveyFeedback;
use common\models\PatientQuestionnaire;
use common\models\UserPrivileges;
use common\models\Doctor;
use common\models\DoctorReasonOfVisit;
use common\models\Clinic;
use api\models\Validate;
use api\models\Questionnaires;
use common\models\Csv;

/**
 * @desc patient controller 
 */
class PatientController extends \api\components\Controller
{

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors()
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'authenticator' => [
                'except' => ['patient-sign-up', 'sign-up', 'sign-up-plessen', 'sign-up-peak', 'sign-up-telemed', 'sign-up-vetnow', 'sign-up-medicus', 'sign-up-ezaccess', 'sign-up-rightway', 'sign-up-texasvein', 'sign-up-oncallmed', 'sign-up-medico', 'sign-up-careclick', 'sign-up-ida', 'sign-up-doctortouch']
            ],
            'corsFilter'  => [
                'class' => \yii\filters\Cors::className(),
                'only' => ['patient-sign-up', 'sign-up'],
                'cors'  => [
                    // restrict access to domains:
                    'Origin'                           => ['*'],
                    'Access-Control-Request-Method'    => ['POST', 'GET'],
                    'Access-Control-Allow-Credentials' => true,
                    'Access-Control-Max-Age'           => 3600,                 // Cache (seconds)
                ],
            ],

        ]);
    }

    /**
     * @return array/object
     * @desc index action 
     */
    public function actionIndex()
    {
        if (Validate::permissionToAccessPatient($this->requestParams)) {

            return Patients::getPatientsList($this->requestParams, $this->clinicId);
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * @return array/object
     * @desc create action 
     */
    public function actionCreate()
    {
        $post = $this->requestFormData;
        $clinic = new Patients();
        return $clinic->cratePatient($post);
    }

    /**
     * @return array/object
     * @desc api signup patient 
     */
    public function actionSignUp()
    {
        try {

            $post = $this->requestFormData;
            if (isset($post['clinic_id']) && !empty($post['clinic_id'])) {
                $getClinicId = Patient::getClinicIdByClinicRefId($post['clinic_id']);
                $post['clinic_id'] = $getClinicId;
                if (!$getClinicId) {
                    return Utility::apiError(201, 'invalid_clinic_id');
                    //return Utility::apiResponseError('invalid_clinic_id');
                }
            }
            $clinic = new Patients();

            $result = $clinic->cratePatient($post);

            if (isset($result->id) && $result->id != '') {
                return $result;
                //                return self::getlogindetail($post);
            } else {
                return $result;
            }
        } catch (\Exception $e) {
            return Utility::apiError(201, 'invalid_params');
        }
    }

    /**
     * @return array/object
     * @desc api signup patient for plessen 
     */
    public function actionSignUpPlessen()
    {
        $post = $this->requestFormData;
        if (isset($post['clinic_id'])) {
            $post['clinic_ref_id'] = 'PMG2017';
            if ($post['clinic_id'] != $post['clinic_ref_id']) {
                return Utility::apiError(201, 'invalid_clinic_id');
            }
            $clinic = new Patients();
            $result = $clinic->cratePatient($post);
            if (isset($result->id) && $result->id != '') {
                return self::getlogindetail($post);
            } else {
                return $result;
            }
        } else {
            return Utility::apiError(201, 'invalid_clinic_id');
        }
    }

    /**
     * @return array/object
     * @desc api signup patient for peak 
     */
    public function actionSignUpPeak()
    {
        $post = $this->requestFormData;
        if (isset($post['clinic_id'])) {
            $post['clinic_ref_id'] = 'careclix_peak';
            if ($post['clinic_id'] != $post['clinic_ref_id']) {
                return Utility::apiError(201, 'invalid_clinic_id');
            }
            $clinic = new Patients();
            $result = $clinic->cratePatient($post);
            if (isset($result->id) && $result->id != '') {
                return self::getlogindetail($post);
            } else {
                return $result;
            }
        } else {
            return Utility::apiError(201, 'invalid_clinic_id');
        }
    }

        
    /**
     * Method actionSignUpTelemed
     *
     * @return void
     */
    public function actionSignUpTelemed()
    {
        $post = $this->requestFormData;
        if (isset($post['clinic_id'])) {
            $post['clinic_ref_id'] = 'careclix_telemed';
            if ($post['clinic_id'] != $post['clinic_ref_id']) {
                return Utility::apiError(201, 'invalid_clinic_id');
            }
            $clinic = new Patients();
            $result = $clinic->cratePatient($post);
            if (isset($result->id) && $result->id != '') {
                return self::getlogindetail($post);
            } else {
                return $result;
            }
        } else {
            return Utility::apiError(201, 'invalid_clinic_id');
        }
    }

    /**
     * @return array/object
     * @desc api signup patient for vetnow 
     */
    public function actionSignUpVetnow()
    {
        $post = $this->requestFormData;
        if (isset($post['clinic_id'])) {
            $post['clinic_ref_id'] = 'Vetnow';
            if ($post['clinic_id'] != $post['clinic_ref_id']) {
                return Utility::apiError(201, 'invalid_clinic_id');
            }
            $clinic = new Patients();
            $result = $clinic->cratePatient($post);
            if (isset($result->id) && $result->id != '') {
                return self::getlogindetail($post);
            } else {
                return $result;
            }
        } else {
            return Utility::apiError(201, 'invalid_clinic_id');
        }
    }

    /**
     * @return array/object
     * @desc api signup patient for medicus 
     */
    public function actionSignUpMedicus()
    {
        $post = $this->requestFormData;
        if (isset($post['clinic_id'])) {
            $post['clinic_ref_id'] = 'MedicusOnDemand';
            if ($post['clinic_id'] != $post['clinic_ref_id']) {
                return Utility::apiError(201, 'invalid_clinic_id');
            }
            $clinic = new Patients();
            $result = $clinic->cratePatient($post);
            if (isset($result->id) && $result->id != '') {
                return self::getlogindetail($post);
            } else {
                return $result;
            }
        } else {
            return Utility::apiError(201, 'invalid_clinic_id');
        }
    }

    /**
     * @return array/object
     * @desc api signup patient for exaccess 
     */
    public function actionSignUpEzaccess()
    {
        $post = $this->requestFormData;
        if (isset($post['clinic_id'])) {
            $post['clinic_ref_id'] = 'EZAccessMD';
            if ($post['clinic_id'] != $post['clinic_ref_id']) {
                return Utility::apiError(201, 'invalid_clinic_id');
            }
            $clinic = new Patients();
            $result = $clinic->cratePatient($post);
            if (isset($result->id) && $result->id != '') {
                return self::getlogindetail($post);
            } else {
                return $result;
            }
        } else {
            return Utility::apiError(201, 'invalid_clinic_id');
        }
    }

    /**
     * @return array/object
     * @desc api signup patient for rightway 
     */
    public function actionSignUpRightway()
    {
        $post = $this->requestFormData;
        if (isset($post['clinic_id'])) {
            $post['clinic_ref_id'] = 'RWH2017';
            if ($post['clinic_id'] != $post['clinic_ref_id']) {
                return Utility::apiError(201, 'invalid_clinic_id');
            }
            $clinic = new Patients();
            $result = $clinic->cratePatient($post);
            if (isset($result->id) && $result->id != '') {
                return self::getlogindetail($post);
            } else {
                return $result;
            }
        } else {
            return Utility::apiError(201, 'invalid_clinic_id');
        }
    }

    /**
     * @return array/object
     * @desc api signup patient for Texasvein 
     */
    public function actionSignUpTexasvein()
    {
        $post = $this->requestFormData;
        if (isset($post['clinic_id'])) {
            $clinicRefArray = ['tveina'];
            if (!in_array($post['clinic_id'], $clinicRefArray)) {
                return Utility::apiError(201, 'invalid_clinic_id');
            }
            $post['clinic_ref_id'] = $post['clinic_id'];
            $clinic = new Patients();
            $result = $clinic->cratePatient($post);
            if (isset($result->id) && $result->id != '') {
                return self::getlogindetail($post);
            } else {
                return $result;
            }
        } else {
            return Utility::apiError(201, 'invalid_clinic_id');
        }
    }

    /**
     * @return array/object
     * @desc api signup patient for OnCallMED 
     */
    public function actionSignUpOncallmed()
    {
        $post = $this->requestFormData;
        if (isset($post['clinic_id'])) {
            $post['clinic_ref_id'] = 'OnCallMED';
            if ($post['clinic_id'] != $post['clinic_ref_id']) {
                return Utility::apiError(201, 'invalid_clinic_id');
            }
            $clinic = new Patients();
            $result = $clinic->cratePatient($post);
            if (isset($result->id) && $result->id != '') {
                return self::getlogindetail($post);
            } else {
                return $result;
            }
        } else {
            return Utility::apiError(201, 'invalid_clinic_id');
        }
    }

    /**
     * @return array/object
     * @desc api signup patient for DigitalMedico 
     */
    public function actionSignUpMedico()
    {
        $post = $this->requestFormData;
        if (isset($post['clinic_id'])) {
            $post['clinic_ref_id'] = 'medicodigital';
            if ($post['clinic_id'] != $post['clinic_ref_id']) {
                return Utility::apiError(201, 'invalid_clinic_id');
            }
            $clinic = new Patients();
            $result = $clinic->cratePatient($post);
            if (isset($result->id) && $result->id != '') {
                return self::getlogindetail($post);
            } else {
                return $result;
            }
        } else {
            return Utility::apiError(201, 'invalid_clinic_id');
        }
    }

    public function actionSignUpDoctortouch()
    {
        $post = $this->requestFormData;
        if (isset($post['clinic_id'])) {
            $post['clinic_ref_id'] = 'doctor_touch';
            if ($post['clinic_id'] != $post['clinic_ref_id']) {
                return Utility::apiError(201, 'invalid_clinic_id');
            }
            $clinic = new Patients();
            $result = $clinic->cratePatient($post);
            if (isset($result->id) && $result->id != '') {
                return self::getlogindetail($post);
            } else {
                return $result;
            }
        } else {
            return Utility::apiError(201, 'invalid_clinic_id');
        }
    }

    public function actionSignUpCareclick()
    {
        $post = $this->requestFormData;
        if (isset($post['clinic_id'])) {
            $clinicRefArray = ['CareClickB', 'CareClickP'];
            if (!in_array($post['clinic_id'], $clinicRefArray)) {
                return Utility::apiError(201, 'invalid_clinic_id');
            }
            $post['clinic_ref_id'] = $post['clinic_id'];

            $clinic = new Patients();
            $result = $clinic->cratePatient($post);
            if (isset($result->id) && $result->id != '') {
                return self::getlogindetail($post);
            } else {
                return $result;
            }
        } else {
            return Utility::apiError(201, 'invalid_clinic_id');
        }
    }

    /**
     * @return array/object
     * @desc api signup patient for OnCallMED 
     */
    public function actionSignUpIda()
    {
        $post = $this->requestFormData;
        if (isset($post['clinic_id'])) {
            $post['clinic_ref_id'] = 'IDAH';
            if ($post['clinic_id'] != $post['clinic_ref_id']) {
                return Utility::apiError(201, 'invalid_clinic_id');
            }
            $clinic = new Patients();
            $result = $clinic->cratePatient($post);
            if (isset($result->id) && $result->id != '') {
                return self::getlogindetail($post);
            } else {
                return $result;
            }
        } else {
            return Utility::apiError(201, 'invalid_clinic_id');
        }
    }

    /**
     * @return array/object
     * @desc api signup patient for athena 
     */
    // public function actionSignUpAthena () {
    //     $post = $this->requestFormData;
    //     $post['clinic_ref_id'] = 'Athena';
    //     $clinic = new Patients();
    //     $result = $clinic->cratePatient($post);
    //     if (isset($result->id) && $result->id != '') {
    //         return self::getlogindetail($post);
    //     } else {
    //         return $result;
    //     }
    // }

    /**
     * @return array/object
     * @desc get log in details 
     */
    public static function getlogindetail($post)
    {
        $clinics = [];
        $patients = [];
        $insurance = [];
        $userArr = [];
        if (!(isset($post['password']) && $post['password'] != '')) {
            $post['password'] = Patients::getMyPassword();
        }
        $loginModel = new \common\models\LoginForm();
        $loginModel->load($post, '');
        //$loginModel->role=$post['role'];
        if ($loginModel->validate()) {
            if ($loginModel->login()) {
                \common\models\UserLog::saveLog();
                $user = $loginModel->getUserdetail();
                $userDevice = new \common\models\UserDevices();
                $deviceData = $userDevice->addUserDevice($user->id, $post);
                $doctor = $user->doctors;
                $patients = $user->userPatients;
                $clinics = $user->clinics;

                $userArr = $user->toArray();
                $userArr['profile_picture'] = Utility::checkProfileImageExist($user['profile_picture']);
                $userArr['recieve_alert_on'] = json_decode($userArr['recieve_alert_on']);

                unset($userArr['password'], $userArr['password_hash'], $userArr['password_reset_token']);
                $userArr['user_device'] = $deviceData;
                if ($userArr['user_role'] == 'clinic') {
                    $userArr['clinics'] = $clinics;
                }
                if ($userArr['user_role'] == 'doctor') {
                    $userArr['doctors'] = $doctor;
                    $doctorclinic = $doctor[0]->doctorClinics[0]->clinic;
                    $detail = array();
                    foreach ($doctor[0]->doctorClinics as $val) {
                        $val->clinic->logo = Utility::checkLogoImageExist($val->clinic->logo, 'logo');
                        $val->clinic->user_id = $val->clinic->user;
                        $detail[] = $val->clinic;
                    }
                    $userArr['doctor_clinics'] = $detail;
                }
                if ($userArr['user_role'] == 'patient') {
                    $userArr['patients'] = $patients;
                }
                #patient login
                if ($userArr['user_role'] == 'patient' && !empty($patients)) {
                    $userArr['patients'][0]['clinic_id'] = \common\models\Clinic::find()->byId($patients[0]->clinic_id)->one();
                }
                return $userArr;
            }
        } else {
            return $loginModel;
        }
    }

    /**
     * @return array/object
     * @desc patient signup 
     */
    public function actionPatientSignUp()
    {
        $post = $this->requestFormData;
        $clinic = new Patients();
        return $clinic->cratePatient($post);
    }

    /**
     * @param $id
     * @return array/object
     * @desc update action
     */
    public function actionUpdate($id)
    {
        $post = $this->requestFormData;
        if (Validate::permissionToUpdatePatient($id)) {
            # check whether clinic with this clinic_id (primary key) exists or not
            if (isset($post['clinic_id'])) {
                $getClinic = Clinic::find()->where(['id' => $post['clinic_id']])->one();
                if (empty($getClinic)) {
                    return Utility::apiError(201, 'invalid_clinic_id');
                }
            }

            $data = array();
            $clinic = new Patients();
            $result = $clinic->updatePatients($id, $post);

            if ($result->hasErrors()) {  #added
                return $result;
            }
            if (isset($result->id) && $result->id != '') {
                $patient = Patients::getPatient($result->id, $result->clinic_id);
                // $image =  Utility::checkProfileImageExist($patient->user->profile_picture);

                $data['patient'] = $patient->user;
                return $data;
            } else {
                return $result;
            }
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * @param $id
     * @return array/object
     * @desc delete action
     */
    public function actionDelete($id)
    {

        if (Validate::permissionToDeletePatient($id)) {
            return Patients::deletePatient($id, $this->clinicId);
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    /**
     * @param $id
     * @return array/object
     * @desc view action
     */
    public function actionView($id)
    {
        return Patients::getPatient($id, $this->clinicId);
    }

    /**
     * @return array/object
     * @desc this function is used to insert patient via csv upload
     */
    public function actionUploadCsv()
    {
        $csv_array = array();
        $file = UploadedFile::getInstanceByName('csv_file');
        return Patients::importCsv($file);
    }

    /**
     * @return array/object
     * @desc this function is used to insert patient via csv upload forl wellnet clinic
     */
    public function actionUploadWellnetCsv()
    {
        $csv_array = array();
        $file = UploadedFile::getInstanceByName('csv_file');
        return Patients::importWellnetCsv($file);
    }

    /**
     * @return array/object
     * @desc this function is used to save feedback
     */
    public function actionFeedback()
    {
        $post = $this->requestParams;
        return PatientSurveyFeedback::saveFeedback($post);
    }

    /**
     * @return array/object
     * @desc this function is used to add patient files 
     */
    public function actionAddFile()
    {
        $post = $this->requestFormData;
        return PatientFile::AddFile($post);
    }

    /**
     * @return array/object
     * @desc this function is used to add patient files 
     */
    public function actionAddPatientFile()
    {
        $post = $this->requestFormData;
        return PatientFile::AddPatientFile($post);
    }

    /**
     * @return array/object
     * @desc Upload patient file from api
     */
    public function actionAddFileApi()
    {
        $post = $this->requestFormData;

        $fileType = array(
            'application/msword' => 'DOC',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'DOC',
            'image/jpeg' => 'IMAGE',
            'image/jpg' => 'IMAGE',
            'image/png' => 'IMAGE',
            'image/gif' => 'IMAGE',
            'text/plain' => 'TEXT',
            'application/pdf' => 'PDF',
            'video/avi' => 'AVI',
            'audio/wav' => 'WAV'
        );

        foreach ($fileType as $key => $value) {
            if ($key == $_FILES['filename']['type']) {
                $post['filetype'] = $value;
            }
        }
        return PatientFile::AddFile($post);
    }

    /**
     * @return mixed
     * @desc Lists Patient Uploaded files.
     */
    public function actionUploadedFiles($id)
    {
        $query = $this->requestParams;
        if (isset($query['timezone']) && $query['timezone'] != '') {
            $timezone = $query['timezone'];
        } else {
            $timezone = 'UTC';
        }
        return PatientFile::getPatientFileList($id, $timezone);
    }

    /**
     * @param $id
     * @return array/object
     * @desc this function is used to delete patient file 
     */
    public function actionDeleteFile($id)
    {
        return PatientFile::deleteFile($id, $this->clinicId);
    }

    /**
     * @return array/object
     * @desc this function is used get doctor schedule  
     */
    public function actionScheduleByDoctor()
    {
        $query = $this->requestParams;
        if (!isset($query['date'])) {
            return Utility::apiError('201', 'request_parameter_empty');
        }
        if (!isset($query['day'])) {
            $query['day'] = date('w', strtotime($query['date']));
        }
        if (isset($query['doctor_id']) && isset($query['day'])) {
            $user_id = Yii::$app->user->id;
            return DoctorSchedules::getDoctorScheduleByDoctor($user_id, $query);
        } else {
            return Utility::apiError('201', 'request_parameter_empty');
        }
    }

    // public function actionProfilePicDelete($id){
    //     return Patients::deletePatientProfilePic($id);
    // }

    /**
     * @param $id
     * @return array/object
     * @desc this function is used to find patient insurance  
     */
    public function actionInsurenceDetail($id)
    {
        return PatientInsurance::findInsuranceByAttr(['patient_id' => $id]);
    }

    /**
     * @return array/object
     * @desc Api side patient insurance detail  
     */
    public function actionPatientInsuranceApi($id)
    {
        return PatientInsurance::findInsuranceByAttr(['patient_id' => $id]);
    }

    /**
     * @param $id 
     * @return array/object
     * @desc this function is used to get QuestionnaireAnswers
     */
    public function actionQuestionnaireAnswer($id)
    {
        $doctor_id = $id;
        return PatientQuestionnaire::QuestionnaireAnswers(Yii::$app->user->id, $doctor_id, $this->requestParams);
    }

    /**
     * @return array/object
     * @desc this function is used to patient QuestionnaireAnswers
     */
    public function actionPatientQuestionnaireAns()
    {
        $queryParams = $this->requestParams;
        return Questionnaires::getPatientQuestionnaireAnswers($queryParams);
    }

    /**
     * @return boolean/array/object
     * @desc Get patient questionnaire answers doctor side for api
     */
    public function actionQuestionnaireAnsApi()
    {
        $queryParams = $this->requestParams;
        $user_id = Yii::$app->user->id;
        $doctor = Doctor::find()->where(['user_id' => $user_id])->one();
        if (!empty($doctor)) {
            $queryParams['doctor_id'] = $doctor->id;
            return Questionnaires::getPatientQuestionnaireAnswers($queryParams);
        } else {
            return false;
        }
    }

    /**
     * @return array/object
     * @desc this function is used to get past appointment 
     */
    public function actionPastAppointments()
    {
        $queryParams = $this->requestParams;
        $user_id = Yii::$app->user->id;

        if (empty($queryParams['date'])) {
            return Utility::apiError('201', 'request_parameter_empty');
        }
        return Appointment::getPastAppointments(Yii::$app->user->identity, $queryParams);
    }

    /**
     * @return array/object
     * @desc this function is used to get past appointmentApi 
     */
    public function actionPastAppointmentsApi()
    {
        $queryParams = $this->requestParams;
        $user_id = Yii::$app->user->id;

        if (empty($queryParams['date'])) {
            return Utility::apiError('201', 'request_parameter_empty');
        }
        return Appointment::getPastAppointmentsApi(Yii::$app->user->identity, $queryParams);
    }

    /**
     * @return array/object
     * @desc this function is used to get upcomming appointment 
     */
    public function actionUpcomingAppointments()
    {
        $queryParams = $this->requestParams;
        $user_id = Yii::$app->user->id;
        if (empty($queryParams['date'])) {
            return Utility::apiError('201', 'request_parameter_empty');
        }
        return Appointment::getUpcomingAppointments($user_id, $queryParams);
    }

    /**
     * @return array/object
     * @desc this function is used to get upcomming appointment 
     */
    public function actionUpcomingAppointmentsV2()
    {
        $queryParams = $this->requestParams;
        $user_id = Yii::$app->user->id;
        if (empty($queryParams['date'])) {
            return Utility::apiError('201', 'request_parameter_empty');
        }
        return Appointment::getUpcomingAppointmentsV2($user_id, $queryParams);
    }

    /**
     * @return array/object
     * @desc this function is used to save review  
     */
    public function actionReview()
    {
        $post = $this->requestParams;
        $user_id = Yii::$app->user->id;
        $patientDetail = Patient::findPatientByAttr(['user_id' => $user_id]);

        if (empty($patientDetail)) {
            return Utility::apiError('201', 'invalid_user_access');
        }

        if (!empty($patientDetail->clinic)) {
            if ($patientDetail->clinic->is_reviewed) {
                return Utility::apiError('201', 'clinic_review_disabled');
            }
        }
        $checkReview = ReviewRating::findReviewsByAttr(['patient_id' => $patientDetail->id, 'doctor_id' => $post['doctor_id']]);
        if (!empty($checkReview)) {
            return Utility::apiError('201', 'review_already_submitted');
        }
        return Reviews::saveReviewRating($patientDetail->id, $post);
    }

    /**
     * @return boolean
     * @desc this function is used to check phone number   
     */
    public function actionCheckPhoneNumber()
    {
        $post = $this->requestParams;
        return Patients::checkPhoneNumber($post);
    }

    /**
     * @param $id
     * @return array/object
     * @desc this function is used to get questionAnswersByPatientId
     */
    public function actionQuestionAnswers($id)
    {
        return PatientSurveyFeedback::questionAnswersByPatientId($id);
    }

    /**
     * @param $id
     * @return array/object
     * @desc this function is used to get getEncryptedCode
     */
    public function actionEncryptedCode($id)
    {
        return Patients::getEncryptedCode($id);
    }

    /**
     * @return array/object
     * @desc 
     */
    public function actionWaitingRoomSettings()
    {
        return \api\models\DoctorWaitingRoom::getWaitingRoomSettings($this->requestParams);
    }

    /**
     * @param type $id the user id which password will update 
     * @return boolean true||false 
     * @desc Function will use by admin for update patient password in the system 
     */
    public function actionUpdatePassword($id)
    {
        $post = $this->requestParams;
        $patient = \common\models\Patient::findOne(['id' => $id]);
        $userModel = new \common\models\User();
        $user = $userModel->adminChangePassword($patient->user->id, $post);
        if ($user) {
            return true;
        }
        return false;
    }

    /**
     * @return array/object 
     * @desc this function is used to change status 
     */
    public function actionChangeStatus()
    {
        $post = $this->requestParams;
        return Patients::changeStatus($post);
    }

    /**
     * @return array/objcet
     * @desc check patient insurance policy (Subscriber ID) 
     */
    public function actionCheckInsurance()
    {
        $post = $this->requestParams;
        return PatientInsurance::checkInsurance($post);
    }

    /**
     * @return array/objcet
     * @desc Check Social security number of patient  
     */
    public function actionCheckSocialSecurity()
    {
        $post = $this->requestParams;
        return PatientInsurance::checkSocialSecurity($post);
    }

    /**
     * @return array/objcet
     * @info only for patient 
     * @desc this function will use for set message alert on alternate number or phone number
     */
    public function actionUpdateMessageAlert()
    {
        $post = $this->requestParams;

        return Patient::updateMessageAlert(\Yii::$app->user->id, $post);
    }

    /**
     * @return user_id
     * @desc this function is used to get patient user-id
     */
    public function actionGetPatientUserId()
    {
        $post = $this->requestParams;
        $patient = Patient::find()->byId($post['patient_id'])->one();
        return $patient['user_id'];
    }

    /**
     * @return array/object 
     * @desc this method is used to ckeck whether patient has given 
     *       rating and review to particular doctor or not  
     */
    public function actionIsRatingReview($id)
    {
        $user_id = \Yii::$app->user->id;
        $patient_id = Patient::find()->where(['user_id' => $user_id])->one();
        return Reviews::isRatingReview($patient_id->id, $id);
    }

    /**
     * @return array/object 
     * @info For api only
     * @desc Get patient's all appointments
     */
    public function actionAppointments()
    {
        $post = $this->requestParams;
        return PatientAppointment::getAllAppointments($post);
    }

    /**
     * @return array/object
     * @desc Get doctor's reason of visit
     */
    public function actionGetDoctorReason()
    {
        $post = $this->requestParams;
        // return \api\models\DoctorReasonsOfVisit::getDoctorReason($post);
        return DoctorReasonOfVisit::findReasonsByAttr(['doctor_id' => $post['doctor_id']]);
    }

    /**
     * @param $id 
     * @return array/object
     * @desc this function is used to check clinic questionnaire status
     */
    public function actionClnicQuestionnairStatus($id)
    {
        return Patients::clinicQuestionnairStatus($id);
    }

    /**
     * @return array/object
     * @descA this function is used to fetch patient for chat module
     */
    public function actionGetPatientChat()
    {
        if (Validate::permissionToAccessPatient($this->requestParams)) {
            return Patients::getPatientsList($this->requestParams, $this->clinicId, true);
        } else {
            return Utility::apiError('403', 'invalid_user_access');
        }
    }

    public function actionSendMailTesting()
    {
        $res = Utility::sendEmail("malvikas@neuronsolutions.com", "sudhirp@neuronsolutions.com", '', "SignUp Email", "<a>testing...</a>");
        print_r($res);
        die;
    }

    /**
     * @descA this function is used to check patient Mrno
     */
    public function actionCheckMrnoPatient()
    {
        $post = $this->requestParams;
        return Patients::checkMrnoPatient($post);
    }

    public function actionCsv()
    {
        $post = $this->requestParams;
        // $data = \console\models\CsvPatient::uploadCsv2($post);
    }

    /**
     * @return array/object
     * @desc this function is used to get patient upcomming cart appointment 
     */
    public function actionCartUpcomingAppointments()
    {
        $queryParams = $this->requestParams;
        $user_id = Yii::$app->user->id;
        if (empty($queryParams['date'])) {
            return Utility::apiError('201', 'request_parameter_empty');
        }
        return Appointment::getCartUpcomingAppointments($user_id, $queryParams);
    }

    /**
     * @return array/object
     * @desc 
     */
    public function actionCartWaitingRoomSettings()
    {

        return \api\models\ClinicWaitingRoom::getWaitingRoomSettings($this->requestParams);
    }
    /**
     * @return array/object
     * @desc get current payment info of clinic of a logged in user
     */
    public function actionClinicPaymentInfo()
    {
        return \api\models\Patients::clinicPaymentInfo(Yii::$app->user->id);
    }


    public function actionUploadCsvDob()
    {
        return Patients::UploadCsvDob();
    }

    /**
     * @descH fun() will use to check clinic message permission of logged in user as patient
     * Check clinic message permission
     * @return boolean 
     */
    public function actionMessagePermission()
    {
        return Patients::ckeckClinicMsgPermission(Yii::$app->user->id);
    }

    public function actionMyprevention()
    {
        $tokenParam = $this->tokenParam ? $this->tokenParam : 'access-token';
        return \api\models\Myprevention::getPreventionUrl($tokenParam);
    }

    /**
     * Get patient pending appointments count
     * @return type
     */
    public function actionPendingAppointmentsCount()
    {
        return PatientAppointment::getPatPendingAppsCount($this->requestParams, yii::$app->user->id);
    }

    /**
     * Get patient Privileges
     * @return type
     */
    public function actionMyPrivileges()
    {
        return \api\models\UserPrivileges::getPatientPrivileges();
    }

    /**
     * Get patient clinic appointment permision
     * @return object
     */
    public function actionAppointmentPermission()
    {
        if (yii::$app->user->identity->user_role == 'patient' || yii::$app->user->identity->user_role == 'nurse') {
            return Patient::getAppointmentPermission(yii::$app->user->id);
        }
        return Utility::apiError('403', 'invalid_user_access');
    }
    /***
     * api for ios
     */
    public function actionPrivilegesApp()
    {
        $data = array();
        if (yii::$app->user->identity->user_role == 'patient' || yii::$app->user->identity->user_role == 'nurse') {
            $data['appointment_permission'] = Patient::getAppointmentPermission(yii::$app->user->id);
        }
        $data['appointment'] = array("appointment" => 1);
        $data['message_permission'] = Patients::ckeckClinicMsgPermission(Yii::$app->user->id);
        $data['settings'] = array("settings" => 1);
        $data['privileges'] = \api\models\UserPrivileges::getPatientPrivileges();
        return $data;
    }
}
