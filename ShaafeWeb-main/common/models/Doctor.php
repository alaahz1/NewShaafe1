<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use api\components\Utility;
use common\models\DoctorSchedule;
use common\models\DoctorLanguage;
use common\models\ImageBehavior;
use yii\data\SqlDataProvider;

class Doctor extends base\Doctor
{

    public $schedule;
    public $appointment_count;
    public $doc_fee;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'doctor';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new Expression('NOW()'),
            ],
            [
                'class' => \api\components\LoggableBehavior::className(),
                'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
                'ignorePrimaryKey' => true, // default false
                'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
                'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'reason_for_visit', 'update_questionnaire', 'easy_script_status'], 'integer'],
            [['title', 'reason_for_visit', 'update_questionnaire', 'degree', 'mode_of_appointment'], 'required'],
            [['status', 'easy_script_pass', 'easy_script_uname'], 'string'],
            [['created_at', 'updated_at', 'website', 'is_insurance_accept', 'scheduler_controlled', 'is_online', 'is_login', 'resource_id', 'easy_script_status', 'easy_script_pass', 'easy_script_uname', 'signature'], 'safe'],
            [['title', 'degree', 'payment_mode'], 'string', 'max' => 50],
            [['medical_school', 'residency', 'fellowship'], 'string', 'max' => 100],
            [['npi_number'], 'string', 'max' => 10],
            [['mode_of_appointment'], 'string', 'max' => 150],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            [['title', 'degree'], 'required', 'on' => 'addDoctor'],
            ['npi_number', 'uniqueNpi', 'message' => 'Npi Number already exist', 'on' => 'addDoctor'],
            //            ['medical_license_number', 'uniqueMedicalLicenseNumber', 'message' => 'Medical license number already exist', 'on' => 'addDoctor'],
            ['npi_number', 'checkNpiNumberExists', 'message' => 'Npi Number already exist', 'on' => 'doctorUpdate'], //added
            //            ['medical_license_number', 'checkMedicalLicenseNumberExists', 'message' => 'Medical license number already exist', 'on' => 'doctorUpdate'], //added
        ];
    }

    public function fields()
    {

        $fields1 = parent::fields();
        $fields = [
            'user' => function ($model) {
                //$model->user->profile_picture = Utility::checkProfileImageExist($model->user->profile_picture);
                $user = $model->user;

                unset($user['password'], $user['auth_key'], $user['password_hash'], $user['password_reset_token']);

                return $user;
            },
            'address' => function ($model) {
                $addressArr = (!empty($model->user->userAddresses)) ? $model->user->userAddresses : '';

                if (!empty($addressArr)) {
                    foreach ($model->user->userAddresses as $key => $address) {
                        $addressArr[$key] = $address;
                        $addressArr[$key]['country_id'] = $address->country;
                        $addressArr[$key]['state_id'] = $address->state;
                    }
                    return $addressArr;
                } else {
                    return [];
                }
            },
            'license' => function ($model) {
                $licenseArr = [];
                if (!empty($model->doctorLicenses)) {
                    foreach ($model->doctorLicenses as $key => $license) {

                        $licenseArr[$key]['id'] = $license->id;
                        $licenseArr[$key]['status'] = $license->status;
                        $licenseArr[$key]['doctor_id'] = $license->doctor_id;
                        $licenseArr[$key]['country_id'] = $license->country;
                        $licenseArr[$key]['state_id'] = $license->state;
                        $licenseArr[$key]['medical_license_number'] = $license->medical_license_number;
                        $licenseArr[$key]['medical_license_city'] = $license->doctorLicenseCities;
                        if (!empty($licenseArr[$key]['medical_license_city'])) {
                            foreach ($licenseArr[$key]['medical_license_city'] as $value) {
                                $value->city_id = $value->city;
                            }
                        }
                        $date = date('m/d/Y', strtotime($license['expiration_date']));
                        $licenseArr[$key]['expiration_date'] = $date;
                    }
                    return $licenseArr;
                } else {
                    return [];
                }
            },
            'clinic' => function ($model) {
                if (isset(\yii::$app->user->identity->user_role) && \yii::$app->user->identity->user_role === 'patient') {
                    $patient = Patient::find()->where(['user_id' => \yii::$app->user->id])->one();
                    $clinicArr = DoctorClinics::find()->findByDoctorId($model->id)->byClinicId($patient->clinic_id)->byStatus('active')->all();
                    if (!empty($clinicArr)) {
                        foreach ($clinicArr as $key => $clinic) {
                            $clinicArr[$key]['clinic_id'] = $clinic->clinic;
                        }
                        return $clinicArr;
                    } else {
                        return [];
                    }
                } else {
                    $clinicArr = DoctorClinics::find()->findByDoctorId($model->id)->byStatus('active')->all();
                    if (!empty($clinicArr)) {
                        foreach ($clinicArr as $key => $clinic) {
                            $clinicArr[$key]['clinic_id'] = $clinic->clinic;
                        }
                        return $clinicArr;
                    } else {
                        return [];
                    }
                }
            },
            'speciality' => function ($model) {
                $specialityArr = $model->doctorSpecialities;
                if (!empty($model->doctorSpecialities)) {
                    foreach ($model->doctorSpecialities as $key => $speciality) {
                        $specialityArr[$key]['speciality_id'] = $speciality->speciality;
                    }
                    return $specialityArr;
                } else {
                    return [];
                }
            },
            'preferred_language' => function ($model) {
                $languageArr = $model->doctorLanguages;
                if (!empty($model->doctorLanguages)) {
                    foreach ($model->doctorLanguages as $key => $language) {
                        $languageArr[$key]['language_id'] = $language->language;
                    }
                    return $languageArr;
                } else {
                    return [];
                }
            },
            'doctorreviews' => function ($model) {
                $reviewRatings = $model->doctorReiews;
                $total = 0;
                $count = count($reviewRatings);
                $avg = '';
                foreach ($reviewRatings as $ratingData) {
                    $total += $ratingData->rating;
                }
                $avg = (($count != 0) ? round(($total / $count), 1) : 0);
                return array('avg' => $avg, 'total_reviews' => $count);
            },
            //Get patients favorite doctor
            'favrorite_doctors' => function ($model) {
                $data = [];
                if (!empty(\yii::$app->user->identity) && \yii::$app->user->identity->user_role === 'patient') {
                    # only for patient when patient will see the list of doctors at time of booking appointment and list of doctors
                    $patient = Patient::find()->where(['user_id' => \yii::$app->user->id])->one();
                    if (!empty($patient)) {
                        $data = FavoriteDoctor::findAll(['patient_id' => $patient['id'], 'doctor_id' => $model->id]);
                    }
                }
                return $data;
            },
            'is_favorite' => function ($model) {
                $data = [];
                if (!empty(\yii::$app->user->identity) && \yii::$app->user->identity->user_role === 'patient') {
                    # only for patient when patient will see the list of doctors at time of booking appointment and list of doctors
                    $patient = Patient::find()->where(['user_id' => \yii::$app->user->id])->one();
                    if (!empty($patient)) {
                        $data = FavoriteDoctor::findOne(['patient_id' => $patient['id'], 'doctor_id' => $model->id]);
                    }
                    if (!empty($data)) {
                        if ($data->is_favorite == 1) {
                            return true;
                        }
                    }
                }
                return false;
            },
            'easy_script_pass' => function ($model) {
                if (!empty(\yii::$app->user->identity) && \yii::$app->user->identity->user_role === 'admin') {
                    return $model->easy_script_pass;
                }
                return false;
            },
            'degree_value' => function ($model) {
                $degree = $model->degree;

                if (isset(\Yii::$app->language) && !empty(\Yii::$app->language)) {
                    $language = Utility::getLanguage(\Yii::$app->language);
                    if (!empty($language)) {
                        $degrees = Degrees::find()->select('degree')->byLanguageId($language->id)->byDegreeId($model->degree)->one();
                        if (!empty($degrees)) {
                            $degree = $degrees['degree'];
                        }
                    }
                }
                return $degree;
            },
            'translated_title' => function ($model) {
                $title = $model->title;
                if (isset(\Yii::$app->language)) {
                    $language = Utility::getLanguage(\Yii::$app->language);
                    if (!empty($language)) {
                        $titles = DoctorsTitle::find()->select('title')->byLanguageId($language->id)->byTitleId($model->title)->one();
                        if (!empty($titles)) {
                            $title = $titles['title'];
                        }
                    }
                }
                return $title;
            },
            'signature' => function ($model) {
                return !empty($model->signature) ? \Yii::getAlias('@api_uploads') . '/signature/' . $model->signature : '';
            },
            //        'schedulelist' => function ($model) {
            ////           print_r(Yii::$app->request->getRawBody());
            ////           die;
            //           return $model->doctorSchedules;           
            //        },
            'schedule',
            'appointment_count',
            'doc_fee'
        ];
        return ArrayHelper::merge($fields1, $fields);
        //return $fields;
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'title' => 'Title',
            'medical_school' => 'Medical School',
            'website' => 'Website',
            'residency' => 'Residency',
            'fellowship' => 'Fellowship',
            'degree' => 'Degree',
            'npi_number' => 'Npi Number',
            'reason_for_visit' => 'Reason For Visit',
            'update_questionnaire' => 'Update Questionnaire',
            'payment_mode' => 'Payment Mode',
            'mode_of_appointment' => 'Mode Of Appointment',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public static function find()
    {
        return new query\DoctorQuery(get_called_class());
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        //return $this->hasOne(User::className(), ['id' => 'user_id']);
        return \common\models\User::find()->where(['id' => $this->user_id])->one();
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctorSpecialities()
    {
        return $this->hasMany(DoctorSpeciality::className(), ['doctor_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctorClinics()
    {
        return $this->hasMany(DoctorClinics::className(), ['doctor_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctorLicenses()
    {
        return $this->hasMany(DoctorLicense::className(), ['doctor_id' => 'id']);
    }

    public function uniqueNpi()
    {
        if (!empty($this->npi_number)) {
            $npi_number = Doctor::find()->where(['npi_number' => $this->npi_number])->all();
        }
        if (count($npi_number)) {
            return $this->addError('npi_number', 'npi number already exists.');
        }
    }

    public function uniqueMedicalLicenseNumber()
    {
        if (!empty($this->medical_license_number)) {
            $licenseNumber = Doctor::find()->where(['medical_license_number' => $this->medical_license_number])->all();
        }
        if (count($licenseNumber)) {
            return $this->addError('medical_license_number', 'Medical license number already exists.');
        }
    }

    public static function updateDoctorDetail($user_id, $post)
    {

        $doctor = self::find()->byUserId($user_id)->one();

        if (!empty($doctor)) {
            $doctor->scenario = 'doctorUpdate';   // added
            $doctor->user_id = $user_id;
            // $doctor->attributes = $post;
            $modeofappointment = $doctor->mode_of_appointment;



            $doctor->load($post, '');
            if (yii::$app->user->identity->user_role == 'clinic' || yii::$app->user->identity->user_role == 'clinic_admin') {
                $doctor->mode_of_appointment = $modeofappointment;
            }

            if (!$doctor->validate()) {
                if ($doctor->hasErrors()) {  //added
                    return $doctor;
                }
            }
            if ($doctor->save(false)) {



                if (isset($post['license_detail'])) {
                    DoctorLicense::updateLicense($doctor->id, $post['license_detail']);
                }

                if (isset($post['clinic_id']) && $post['clinic_id'] != '') {
                    $clinicIdsCount = explode(',', $post['clinic_id']);
                    if (count($clinicIdsCount) == 1) {
                        $clinicId = $post['clinic_id'];
                    } else {
                        $clinicId = $post['clinic_id'];
                    }
                }

                // if(yii::$app->user->identity->user_role != 'doctor' && yii::$app->user->identity->user_role != 'clinic'){
                //                        if (yii::$app->user->identity->user_role == 'admin') {
                //                            if (isset($post['clinic_id']) && $post['clinic_id'] != '') {
                //
                //                                if (self::checkDoctorScheduleInClinics($doctor->id, explode(',', $post['clinic_id']))) {
                //                                    $doctor->addError('id', 'Can not remove clinic which has doctor\'s schedule.');
                //                                    return $doctor;
                //                                }
                //                            }
                //                        }
                // if (yii::$app->user->identity->user_role != 'doctor' && yii::$app->user->identity->user_role != 'clinic') {
                if (yii::$app->user->identity->user_role == 'admin') {
                    DoctorClinics::deleteDoctorclinic($doctor->id, $clinicId);
                    if (isset($post['clinic_id']) && !empty($post['clinic_id'])) {
                        $clinicAssgin = explode(',', $post['clinic_id']);
                        foreach ($clinicAssgin as $val) {
                            $doctorClinic = DoctorClinics::find()->byClinicId($val)->findByDoctorId($doctor->id)->one();
                            if (isset($doctorClinic->id)) {
                                $doctorClinic->status = 'active';
                                $doctorClinic->save(false);
                            } else {
                                $doctorClinic = new DoctorClinics();
                                $doctorClinic->doctor_id = $doctor->id;
                                $doctorClinic->clinic_id = $val;
                                $doctorClinic->status = 'active';
                                if ($val != '') {
                                    if (!$doctorClinic->save()) {
                                        return $doctorClinic;
                                    }
                                }
                            }
                        }
                    } else {

                        $defaultClinic = Utility::getDefaultClinic();
                        if (!empty($defaultClinic)) {
                            $doctorClinic = new DoctorClinics();
                            $doctorClinic->doctor_id = $doctor->id;
                            $doctorClinic->clinic_id = $defaultClinic->id;
                            $doctorClinic->status = 'active';
                            if (!$doctorClinic->save()) {
                                return $doctorClinic;
                            }
                        }
                    }
                }

                if (isset($post['speciality_id'])) {  // added to check speciality id
                    DoctorSpeciality::saveDoctorSpeciality($doctor->id, $post);
                }
                if (isset($post['language_id'])) {  // added to check language id
                    DoctorLanguage::saveDoctorLanguage($doctor->id, $post);
                }

                return $doctor;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public static function findDoctorByAttr($attr)
    {
        $doctor = self::find()->where($attr)->one();
        return $doctor;
    }

    /*
             * To check npi number already exists when update doctor profile
             */

    public function checkNpiNumberExists()
    {
        if (!empty($this->npi_number)) {
            $npi_number = self::find()->where('user_id != :user_id and npi_number = :npi_number', ['user_id' => $this->user_id, 'npi_number' => $this->npi_number])->all();
        }
        if (!empty($npi_number)) {
            return $this->addError('npi_number', 'This npi number already exists.');
        }
    }

    /*
             * To check medical license number already exists when update doctor profile
             */

    public function checkMedicalLicenseNumberExists()
    {
        if (!empty($this->medical_license_number)) {
            $licenseNumber = self::find()->where('user_id != :user_id and medical_license_number = :medical_license_number', ['user_id' => $this->user_id, 'medical_license_number' => $this->medical_license_number])->all();
        }
        if (!empty($licenseNumber)) {
            return $this->addError('medical_license_number', 'This medical license number number already exists.');
        }
    }

    public static function checkDoctorScheduleInClinics($doctorId, $clinicIds)
    {
        $schedules = DoctorSchedule::find()->byDoctorId($doctorId)->groupBy('clinic_id')->all();

        foreach ($schedules as $schedule) {
            $docotrClinic = DoctorClinics::find()->byClinicId($schedule->clinic_id)->findByDoctorId($doctorId)->byStatus('active')->one();
            if (isset($docotrClinic->id)) {
                if (!in_array($schedule->clinic_id, $clinicIds)) {
                    return true;
                }
            }
        }

        return false;
    }

    public static function ckeckClinicMsgPermission($userId)
    {
        $response = [];
        if (\yii::$app->user->identity->user_role === 'doctor') {
            $doctor = self::find()->select('id')->byUserId($userId)->one();
            $response['allow_messaging'] = 0;
            if (!empty($doctor)) {
                $doctorClinics = DoctorClinics::find()->byDoctorId($doctor['id'])->all();
                if (!empty($doctorClinics)) {
                    foreach ($doctorClinics as $key => $value) {
                        if (!empty($value->clinic)) {
                            if ($value->clinic->allow_messaging) {
                                $response['allow_messaging'] = 1;
                            }
                        }
                    }
                }
            }
            return $response;
        }
        return Utility::apiResponseError('invalid_user_access');
    }

    public static function uploadSignature($post)
    {
        $doctor = self::find()->where(['user_id' => \yii::$app->user->id])->one();

        if (!empty($doctor)) {
            $file_name = uniqid() . "-" . $_FILES['filename']['name'];
            $file_size = $_FILES['filename']['size'];
            $file_tmp = $_FILES['filename']['tmp_name'];
            $file_type = $_FILES['filename']['type'];

            $tmp = explode('.', $file_name);
            $file_ext = strtolower(end($tmp));

            $expensions = ["jpeg", "jpg", "png"];
            if (in_array($file_ext, $expensions) === false) {

                return Utility::apiError('201', 'invalid_params');
            }
            if ($file_size > 2097152) {

                return Utility::apiError('201', 'invalid_params');
            }

            $temp_path = \Yii::getAlias('@pem_path') . '/uploads/signature/';
            if (!is_dir($temp_path)) {

                mkdir($temp_path, 0777);
            }

            move_uploaded_file($file_tmp, $temp_path . '/' . $file_name);


            $doctor->signature = $file_name;
            if ($doctor->save(false)) {
                return \Yii::getAlias('@api_uploads') . '/signature/' . $doctor->signature;
            } else {
                return false;
            }
        }
    }

    /**
     * Get shaafe clinic doctors
     * @param type $request
     * @return SqlDataProvider
     */
    public static function getShaafeDoctors($request)
    {
        $clinic = Utility::getDefaultClinic();
        if (empty($clinic)) {
            return Utility::apiError(201, 'Invalid request param');
        }
        return self::getDoctorsByClinic($request, $clinic);
    }
    /**
     * Shaafe american clinic doctor
     * @param type $request
     * @return Doctors
     */
    public static function getShaafeAmericanDoctors($request)
    {
        $clinic = Utility::getDefaultAmericanClinic();
        if (empty($clinic)) {
            return Utility::apiError(201, 'Clinic not found');
        }
        return self::getDoctorsByClinic($request, $clinic);
    }

    /**
     * Get clinic doctors
     * @param type $request
     * @return SqlDataProvider
     */
    public static function getDoctorsByClinic($request, $clinic)
    {

        $where = '';
        if (isset($request['language']) && !empty($request['language'])) {
            $where .= " AND dl.language_id in ({$request['language']})";
        }

        if (isset($request['specialty']) && !empty($request['specialty'])) {
            $where .= " AND ds.speciality_id in ({$request['specialty']})";
        }

        if (isset($request['city']) && !empty($request['city'])) {
            $where .= " AND dlc.city_id in ({$request['city']})";
        }

        if (isset($request['gender']) && !empty($request['gender'])) {
            $where .= " AND u.gender = '{$request['gender']}'";
        }

        if (isset($request['gender']) && !empty($request['gender'])) {
            $where .= " AND u.gender = '{$request['gender']}'";
        }

        if (isset($request['appointment_mode']) && !empty($request['appointment_mode'])) {
            $where .= " AND doctor.mode_of_appointment LIKE '%{$request['appointment_mode']}%'";
        }

        $key = yii::$app->params['encrypt_key'];
        $query = "SELECT doctor.*, u.first_name,u.last_name,u.gender,u.fees,u.profile_picture,
                    (SELECT COALESCE(round(AVG(rating)),0) FROM review_rating WHERE doctor_id = doctor.id ) AS rating,
                    (SELECT count(id) FROM review_rating WHERE doctor_id = doctor.id AND review IS NOT NULL) AS review_count,
                    (SELECT GROUP_CONCAT(languages.name) FROM doctor_language INNER JOIN languages ON doctor_language.language_id = languages.id WHERE doctor_language.doctor_id = doctor.id ) AS languages
                            FROM doctor
                            INNER JOIN user u ON doctor.user_id = u.id
                            INNER JOIN user_address ua ON doctor.user_id = ua.user_id
                            INNER JOIN doctor_clinics dc ON doctor.id = dc.doctor_id                           
                            LEFT JOIN doctor_language dl ON doctor.id = dl.doctor_id                           
                            LEFT JOIN doctor_speciality ds ON doctor.id = ds.doctor_id 
                            INNER JOIN doctor_license ON doctor.id = doctor_license.doctor_id                           
                            LEFT JOIN doctor_license_cities dlc ON doctor_license.id = dlc.doctor_license_id
                            WHERE dc.clinic_id = {$clinic->id} {$where} group by doctor.id ORDER BY rating DESC";


        $count = "SELECT COUNT(DISTINCT doctor.id)                             
                            FROM doctor
                            INNER JOIN user u ON doctor.user_id = u.id
                            INNER JOIN user_address ua ON doctor.user_id = ua.user_id
                            INNER JOIN doctor_clinics dc ON doctor.id = dc.doctor_id
                            INNER JOIN doctor_license ON doctor.id = doctor_license.doctor_id                           
                            LEFT JOIN doctor_license_cities dlc ON doctor_license.id = dlc.doctor_license_id
                            LEFT JOIN doctor_language dl ON doctor.id = dl.doctor_id
                            LEFT JOIN doctor_speciality ds ON doctor.id = ds.doctor_id 
                            WHERE dc.clinic_id = {$clinic->id} {$where} ";

        $count = \Yii::$app->db->createCommand($count)->queryScalar();
        $dataProvider = new \yii\data\SqlDataProvider([
            'sql' => $query,
            'totalCount' => $count,
            'pagination' => ['pageSize' => 10],
        ]);
        $clinicFees = !empty($clinic->user->fees) ? $clinic->user->fees : '';
        $mainArray = [];
        if (!empty($dataProvider->getModels())) {
            foreach ($dataProvider->getModels() as $key => $doctor) {
                $doctor['signature'] = !empty($doctor['signature']) ? \Yii::getAlias('@api_uploads') . '/signature/' . $doctor['signature'] : '';
                $doctor['speciality_id'] = DoctorSpeciality::find()->where(['doctor_id' => $doctor['id']])->all();
                $doctor['mode_of_appointment'] = explode(',', $doctor['mode_of_appointment']);
                if ($doctor['payment_mode'] === 'paid') {
                    $doctor['fees'] = (!empty($doctor['fees']) && (int) $doctor['fees'] > 0) ? $doctor['fees'] : $clinicFees;
                } else {
                    $doctor['fees'] = '';
                }

                //                        $doctor['profile_picture'] = \Yii::$app->urlManager->createAbsoluteUrl([yii::getAlias('@api_bucket_image') . '/account/get-bucket-image', 'folder' => 'profile_picture', 'image' => $doctor['profile_picture'], 'src' => \yii::getAlias('@user_default_image'), 'thumb' => 'yes']);
                $doctor['profile_picture'] = Utility::checkProfileImageExist($doctor['profile_picture']);
                $mainArray[] = $doctor;
            }
        }
        $dataProvider->setModels($mainArray);
        return $dataProvider;
    }

    /**
     * Get Doctor detail 
     * @param type $clinicId
     * @param type $id
     * @return type
     */
    public static function doctorDetailById($id)
    {
        return self::find()->byId($id)->one();
    }
    /**
     * Get Doctor detail 
     * @param type $clinicId
     * @param type $id
     * @return type
     */
    public static function doctorDetailByIdAndClinic($id, $clinic)
    {
        if (!empty($clinic) && $clinic === 'shaafe-american') {
            $clinic = Utility::getDefaultAmericanClinic();
        } else {
            $clinic = Utility::getDefaultClinic();
        }
        $doctor =  self::find()->byId($id)->one();
        if (!empty($doctor)) {
            if ($doctor->payment_mode === 'paid') {
                $fee = (!empty($doctor->user->fees)) ? $doctor->user->fees : !empty($clinic->user->fees) ? $clinic->user->fees  : 0;
                $doctor->doc_fee = $fee;
            }
        }
        return $doctor;
    }

    /**
     * Method doctorDetailToAdmin
     *
     * @param $post $post [explicite description]
     *
     * @return void
     */
    public static function doctorDetailToAdmin($post)
    {
       
        $emailTemplate = \common\models\EmailTemplate::find()->byTitle('doctor_info')->one();
        $doctorTemplate = \common\models\EmailTemplate::find()->byTitle('doctor_registration')->one();
        $mainArray = [];
        if (isset($post['license_detail']) && !empty($post['license_detail'])) {
            foreach ($post['license_detail'] as $value) {
                $country = \common\models\Country::find()->select('country_name')->where(['country_id' => $value['license_country_id']])->one();
                $state = \common\models\State::find()->select('state_name')->where(['id' => $value['license_state_id']])->one();
                $value['license_country_id'] = !empty($country['country_name']) ? $country['country_name'] : '';
                $value['license_state_id'] = !empty($state['state_name']) ? $state['state_name'] : '';
                $value['expiration_date'] = date('d-M-Y', strtotime($value['expiration_date']));
                $mainArray[] = implode(' ', $value);
            }
        }
        $licence = '';
        if (!empty($mainArray)) {
            $licence = implode('   ,', $mainArray);
        }
        $emailData = [
            '{%country_code%}' => $post['country_code'],
            '{%phone_number%}' => $post['phone_number'],
            '{%first_name%}' => $post['first_name'],
            '{%username%}' => $post['username'],
            '{%last_name%}' => $post['last_name'],
            '{%dob%}' => isset($post['date_of_birth']) ?  date('d-M-Y', strtotime($post['date_of_birth'])) : '',
            '{%visit_type%}' => !empty($post['visit_type']) ? implode(',', $post['visit_type']) : '-',
            '{%clinic_type%}' => $post['clinic_type'],
            '{%title%}' => $post['title'],
            '{%preferred_language%}' => implode(',', $post['languageIds']),
            '{%specialities%}' => implode(',', $post['specialityIds']),
            '{%npi_number%}' => $post['npi_number'],
            '{%licence%}' => $licence,
            '{%email%}' => $post['email'],
            '{%degree%}' => $post['degree'],
            '{%logo%}' => Utility::clinicTemplateLogo(),
        ];
        if (!empty($emailTemplate)) {
            $admin_email = 'info@shaafe.com';

            $emailContent = Utility::changeValues($emailData, $emailTemplate->content);

            Utility::sendEmail($admin_email, 'info@shaafe.com', '', 'Doctor Info', $emailContent);
            if (!empty($doctorTemplate)) {
                $doctorEmailData = ['{%logo%}' => Utility::clinicTemplateLogo()];
                $doctorEmailContent = Utility::changeValues($doctorEmailData, $doctorTemplate->content);
                Utility::sendEmail($post['email'], 'info@shaafe.com', '', 'Doctor Registration', $doctorEmailContent);
            }
            return true;
        }
        return false;
    }
}
