<?php

namespace common\models;

use Yii;
use yii\web\UploadedFile;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use api\components\Utility;
use common\models\UserAddress;
use common\models\Patient;
use common\models\Clinic;
use common\models\Privileges;
use common\models\ClinicAdmin;
use mohorev\file\UploadBehavior;
use common\models\EmailTemplate;
use common\models\SmsTemplate;
use api\models\Clinics;
use yii\data\ActiveDataProvider;
use common\models\ImageBehavior;
use \Exception;
use console\components\CmdUtility;
use common\models\Securities;
use common\models\NurseClinics;
use common\models\BlockUsers;
use common\models\TinyUrl;

//use UploadToAWSBehavior

/**
 * @desc User Model  
 */
class User extends base\User implements IdentityInterface {

    const STATUS_DELETED = 0;
    const STATUS_ACTIVE = 10;
    const ROLE_USER = 10;
    const PATIENT = 'patient';
    const DOCTOR = 'doctor';
    const CLINIC = 'clinic';

    public $imageFile;
    public $access_token;
    public $is_blocked;

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return '{{%user}}';
    }

    public static function find() {
        return new query\UserQuery(get_called_class());
    }

    /**
     * @inheritdoc
     */
    public function behaviors() {
        return [
            [
                'class' => TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new Expression('NOW()'),
            ],
            [
                'class' => ImageBehavior::className(),
                'attribute' => 'profile_picture',
                'folder' => 'profile_picture',
                'createThumbsOnSave' => true,
                'instanceByName' => true,
                'scenarios' => ['createDoctor', 'updateDoctor', 'createPatient', 'patientUpdate', 'createClinic', 'updateClinic'],
                'path' => '@webroot/uploads/profile_picture',
                'url' => '@webroot/uploads/profile_picture',
                'thumbPath' => '@webroot/uploads/profile_picture/thumb',
                'thumbUrl' => '@webroot/uploads/profile_picture/thumb',
                'path250' => '@webroot/uploads/profile_picture/thumb250',
                'url250' => '@webroot/uploads/profile_picture/thumb250',
                'thumbs' => [
                    'thumb' => ['width' => 150, 'quality' => 70],
                // 'preview' => ['width' => 150, 'height' => 150],
                ],
                'thumb250' => [
                    'thumb250' => ['width' => 250, 'quality' => 100],
                ],
            ],
            [
                'class' => \api\components\LoggableBehavior::className(),
                'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
                'ignorePrimaryKey' => true, // default false
                'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
                'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
            ],
            [
                'class' => \common\behaviors\ActivationLogBehavior::className(),
            ],
            [
                'class' => \common\behaviors\RemoveUserDeviceBehavior::className(),
            ]
        ];
    }

    /**
     * @inheritdoc
     *
     * @return array
     * @desc this function use to define rules of user table 
     */
    public function rules() {
        return [
            [['user_role', 'status'], 'string'],
            // [['username', 'auth_key', 'password', 'email'], 'required'],
            [['created_at', 'updated_at', 'is_blocked'], 'safe'],
            [['first_name', 'last_name', 'language'], 'string', 'max' => 50],
            [['fees'], 'number'],
            [['email'], 'email', 'skipOnEmpty' => true],
            // [['username', 'password_reset_token', 'email', 'password'], 'string', 'max' => 255],
            [['gender'], 'string', 'max' => 1],
            [['auth_key'], 'string', 'max' => 32],
            [['phone_number', 'alternate_number'], 'string', 'max' => 15],
            [['fax_number'], 'string', 'max' => 15, 'min' => 4],
            [['date_of_birth'], 'string', 'max' => 10],
            [['username', 'email'], 'required', 'on' => 'createClinic'],
            [['phone_number'], 'integer', 'on' => 'createClinic'],
            ['email', 'uniqueEmail', 'message' => 'Email already exist', 'on' => 'createClinic'],
            ['username', 'uniqueUsername', 'message' => 'Username already exist', 'on' => 'createClinic'],
            ['profile_picture', 'file', 'skipOnEmpty' => true, 'extensions' => 'jpg, gif, png,jpeg', 'on' => ['createClinic']],
            [['username', 'email'], 'required', 'on' => 'updateClinic'],
            [['email'], 'required', 'on' => 'createDoctor'],
            [['phone_number'], 'integer', 'on' => 'updateClinic'],
            [['fees'], 'safe', 'on' => 'updateClinic'],
            // ['email', 'uniqueEmail', 'message' => 'Email already exist', 'on' => 'updateClinic'],
            ['username', 'uniqueUsername', 'message' => 'Username already exist', 'on' => 'updateClinic'],
            ['profile_picture', 'file', 'skipOnEmpty' => true, 'extensions' => 'jpg, gif, png', 'on' => ['updateClinic']],
            [['username', 'first_name', 'last_name', 'gender', 'phone_number', 'date_of_birth'], 'required', 'on' => 'createPatient'],
            [['email', 'recieve_alert_on', 'send_message_on'], 'safe', 'on' => 'createPatient'],
            [['recieve_alert_on', 'send_message_on'], 'safe', 'on' => 'createDoctor'],
            [['recieve_alert_on', 'send_message_on'], 'safe', 'on' => 'createClinic'],
            [['phone_number', 'alternate_number'], 'integer', 'on' => 'createPatient'],
            ['email', 'uniqueEmail', 'message' => 'Email already exist', 'on' => 'createPatient'],
            ['username', 'uniqueUsername', 'message' => 'Username already exist', 'on' => 'createPatient'],
            ['phone_number', 'uniquePhoneNumber', 'message' => 'Phone number already exist', 'on' => 'createPatient'],
            ['profile_picture', 'file', 'skipOnEmpty' => true, 'extensions' => 'jpg, gif, png,jpeg', 'on' => ['createPatient']],
            [['username', 'first_name', 'last_name', 'gender', 'phone_number', 'date_of_birth'], 'required', 'on' => 'patientUpdate'],
            ['email', 'uniqueEmail', 'message' => 'Email already exist', 'on' => 'patientUpdate'],
            ['email', 'uniqueEmail', 'message' => 'Email already exist', 'on' => 'updateClinic'],
            ['phone_number', 'uniquePhoneNumber', 'message' => 'Phone number already exist', 'on' => ['updateDoctor', 'patientUpdate']],
            ['email', 'string', 'max' => 255, 'on' => 'patientUpdate'],
            ['username', 'uniqueUsername', 'message' => 'Username already exist', 'on' => 'patientUpdate'],
            // ['profile_picture', 'file', 'extensions' => 'jpg, gif, png', 'on' => ['patientUpdate']],
            ['profile_picture', 'file', 'skipOnEmpty' => true, 'extensions' => 'jpg, gif, png, jpeg', 'on' => ['patientUpdate']],
            [['first_name', 'last_name', 'gender', 'phone_number', 'date_of_birth'], 'required', 'on' => 'createDoctor'],
            ['email', 'uniqueEmail', 'message' => 'Email already exist', 'on' => 'createDoctor'],
            ['username', 'uniqueUsername', 'message' => 'Username already exist', 'on' => 'createDoctor'],
            ['profile_picture', 'file', 'skipOnEmpty' => true, 'extensions' => 'jpg, gif, png, jpeg', 'on' => ['createDoctor']],
            [['first_name', 'last_name', 'gender', 'phone_number', 'date_of_birth'], 'required', 'on' => 'updateDoctor'],
            [['phone_number', 'alternate_number'], 'integer', 'on' => 'updateDoctor'],
            // ['email', 'uniqueEmail', 'message' => 'Email already exist', 'on' => 'updateDoctor'],
            [['fees'], 'safe', 'on' => 'updateDoctor'],
            ['username', 'uniqueUsername', 'message' => 'Username already exist', 'on' => 'updateDoctor'],
            ['profile_picture', 'file', 'skipOnEmpty' => true, 'extensions' => 'jpg, gif, png, jpeg', 'on' => ['updateDoctor']],
            [['email'], 'email', 'on' => 'createDoctor'],
            [['phone_number', 'alternate_number'], 'string', 'max' => 15, 'min' => 4, 'on' => 'createDoctor'],
            ['phone_number', 'uniquePhoneNumber', 'message' => 'Phone number already exist', 'on' => 'createDoctor'],
            ['gender', 'checkGender', 'message' => 'Gender should be Either "M" or "F"', 'on' => 'createDoctor'],
            ['gender', 'checkGender', 'message' => 'Gender should be Either "M" or "F"', 'on' => 'createPatient'],
            [['phone_number', 'alternate_number'], 'string', 'max' => 15, 'min' => 4, 'on' => 'createPatient'],
            [['username', 'email'], 'required', 'on' => 'createEmailInvite'],
            [['first_name', 'last_name', 'username', 'phone_number'], 'required', 'on' => ['createClinicAdmin', 'updateClinicAdmin']],
            [['phone_number'], 'string', 'max' => 15, 'min' => 4, 'on' => ['createClinicAdmin', 'updateClinicAdmin']], //added
            [['username'], 'required', 'on' => ['createHciActivePatient', 'updatePatientCsv']],
            [['first_name', 'last_name', 'gender', 'phone_number', 'date_of_birth'], 'safe', 'on' => ['createHciActivePatient', 'updatePatientCsv']],
            ['date_of_birth', 'checkdob', 'message' => 'Invalid date of birth', 'on' => ['createHciActivePatient', 'updatePatientCsv']],
            ['phone_number', 'uniquePhoneNumber', 'message' => 'Phone number already exist', 'on' => ['createHciActivePatient', 'updatePatientCsv']],
            [['country_code', 'phone_number_iso', 'alt_country_code', 'alternate_number_iso'], 'safe'],
            [['country_code', 'phone_number_iso', 'alt_country_code', 'alternate_number_iso'], 'string', 'max' => 5],
            [['fax_country_code', 'fax_number_iso'], 'safe'],
            [['fax_country_code', 'fax_number_iso'], 'string', 'max' => 5, 'on' => ['createPatient', 'patientUpdate']],
            # set is_docsconnect_sso in safe mode
            [['is_docsconnect_sso'], 'safe'],
            [['first_name', 'last_name', 'username', 'phone_number'], 'required', 'on' => ['createNurse', 'updateNurse']],
            [['phone_number'], 'string', 'max' => 15, 'min' => 4, 'on' => ['createNurse', 'updateNurse']], //added
            [['activation_date', 'termination_date'], 'safe'],
            [['activation_date', 'termination_date'], 'activationDateValidation'],
        ];
    }

    public function fields() {
        $fields1 = parent::fields();
        unset($fields1['password_hash']);
        unset($fields1['auth_key']);
        unset($fields1['updated_at']);
        unset($fields1['password']);
        unset($fields1['password_reset_token']);
        unset($fields1['updated_at']);
        $fields = [
            'age' => function ($model) {
                return date_diff(date_create($model->date_of_birth), date_create('today'))->y;
            },
            'profile_picture' => function ($model) {
                $user = self::find()->byId($model->id)->one();
//                return $user->profile_picture;
                $profile_picture = \api\components\Utility::checkProfileImageExist($user->profile_picture);
                if ($user->user_role == 'clinic') {
                    $clinic = Clinic::find()->byUserId($user->id)->one();
                    $profile_picture = Utility::checkLogoImageExist($clinic->logo);
                }
                return $profile_picture;
                //return 'http://localhost/careclixnew/api/web/index.php/v1/account/get-bucket-image?folder=profile_picture&image=5ad08536480ec.jpeg&thumb=yes';
            },
            'profile_picture_file' => function ($model) {
                $user = self::find()->byId($model->id)->one();
                return $user->profile_picture;
            },
            'first_name' => function($model) {
                return ucwords($model->first_name);
            },
            'last_name' => function($model) {
                return ucwords($model->last_name);
            },
            'phone_number_iso' => function($model) {
                return strtolower($model->phone_number_iso);
            },
            'alternate_number_iso' => function($model) {
                return strtolower($model->alternate_number_iso);
            },
            'fax_number_iso' => function($model) {
                return strtolower($model->fax_number_iso);
            },
            'is_blocked' => function($model) {
                return BlockUsers::checkBlocked($model->id);
            }
        ];
        return ArrayHelper::merge($fields1, $fields);
    }

    public function extraFields() {
        $fields = [

            'cliniclist' => function ($model) {

                foreach ($model->clinicAdmin as $value) {
                    $value->clinic_id = $value->clinic;
                }
                return $model->clinicAdmin;
            },
            'address' => function ($model) {
                $addressArr = (!empty($model->userAddresses)) ? $model->userAddresses : '';

                if (!empty($addressArr)) {
                    foreach ($model->userAddresses as $key => $address) {
                        $addressArr[$key] = $address;
                        $addressArr[$key]['country_id'] = $address->country;
                        $addressArr[$key]['state_id'] = $address->state;
                    }
                    return $addressArr;
                } else {
                    return [];
                }
            },
                    'group' => function ($model) {
                $group = GroupPatient::find()->byPatientId($model->patients[0] . id)->one();
                if (!empty($group)) {
                    return $group;
                } else {
                    return [];
                }
            },
                ];
                return $fields;
            }

            public function uniqueEmail() {
                if (!empty($this->id)) {
                    $email = User::find()->uniqueEmail($this->id, $this->email)->all();
                } else {
                    $email = User::find()->uniqueEmail('', $this->email)->all();
                }
                if (count($email)) {
                    $this->addError('email', 'Email already exists.');
                }
            }

            public function checkGender() {
                $gender = ['M', 'F'];
                if (!empty($this->gender) && !in_array($this->gender, $gender)) {
                    return $this->addError('gender', 'Gender must be Either "M" or "F".');
                }
            }

            public function checkdob() {
                if (strtotime(date('Y-m-d', strtotime($this->date_of_birth))) >= strtotime(date('Y-m-d'))) {
                    return $this->addError('date_of_birth', 'Invalid date of birth');
                }
            }

//    public function validateFax() {
//        if (!empty($this->fax_number)) {
//            return $this->addError('fax_number', 'Gender must be Either "M" or.'.  strlen($this->fax_number));
//        }
//    }

            public function uniquePhoneNumber() {
                $key = yii::$app->params['encrypt_key'];
                if (!empty($this->id)) {
                    // $number = User::find()->select(['phone_number' => 'AES_DECRYPT(phone_number, "'.$key.'")'])->uniquePhoneNumber($this->id, $this->phone_number)->all();

                    $number = User::find()
                            ->select(['phone_number' => 'CAST(IFNULL(AES_DECRYPT(phone_number, "' . $key . '"),phone_number) AS CHAR(20))'])
                            ->where('status!=:status and id!=:id', ['status' => 'deleted', 'id' => $this->id])
                            ->andFilterHaving(['=', 'phone_number', $this->phone_number])
                            ->all();
                } else {

                    // $number = User::find()->select(['phone_number' => 'AES_DECRYPT(phone_number, "'.$key.'")'])->uniquePhoneNumber('', $this->phone_number)->all();
                    $number = User::find()
                            ->select(['phone_number' => 'CAST(IFNULL(AES_DECRYPT(phone_number, "' . $key . '"),phone_number) AS CHAR(20))'])
                            ->where('status!=:status', ['status' => 'deleted'])
                            ->andFilterHaving(['=', 'phone_number', $this->phone_number])
                            ->all();
                }
                if (count($number)) {
                    $this->addError('phone_number', 'Phone number already exists.');
                }
            }

            public function uniqueUsername() {
                if (!empty($this->id)) {
                    $username = User::find()->uniqueName($this->id, $this->username)->all();
                } else {
                    $username = User::find()->uniqueName('', $this->username)->all();
                }
                if (count($username)) {
                    $this->addError('username', 'Username already exists.');
                }
            }

            public function activationDateValidation() {
                if (!empty($this->activation_date) && !empty($this->termination_date)) {
                    $activationDate = new \DateTime($this->activation_date);
                    $terminationDate = new \DateTime($this->termination_date);
                    $interval = $activationDate->diff($terminationDate);

                    if ($interval->format('%R%a') < 0) {
                        // $this->addError('activation_date', 'Termination Date must be greater than Activation Date.');
                        $this->termination_date = '';
                    }
                }
            }

            /**
             * @inheritdoc
             */
            public static function findIdentity($id) {
                return static::findOne(['id' => $id, 'status' => self::STATUS_ACTIVE]);
            }

            /**
             * @inheritdoc
             */
            public static function findIdentityByAccessToken($token, $type = null) {
                if (empty($token)) {
                    return null;
                }
                $userDevice = UserDevices::findOne(['access_token' => $token]);
                if (!empty($userDevice)) {
                    $user = self::findOne(['id' => $userDevice->user_id]);

                    if ($user->user_role != 'admin') {
                        #open comment if single device login on process  
                        $access_detail = UserDevices::find()->byUserId($userDevice->user_id)->orderBy('id DESC')->one();
                        if ($access_detail->access_token != $token) {
                            return null;
                        }
                    }

                    $user->access_token = $token;
                    return $user;
                } else
                    return null;
//        throw new NotSupportedException('"findIdentityByAccessToken" is not implemented.');
            }

            /**
             * Finds user by username
             *
             * @param string $username
             * @return static|null
             */
            public static function findByUsername($username) {
                return static::findOne(['username' => $username, 'status' => self::STATUS_ACTIVE]);
            }

            /**
             * Finds user by password reset token
             *
             * @param string $token password reset token
             * @return static|null
             */
            public static function findByPasswordResetToken($token) {
                $expire = Yii::$app->params['user.passwordResetTokenExpire'];
                $parts = explode('_', $token);
                $timestamp = (int) end($parts);
                $new_time = $timestamp + $expire;
                if ($new_time < time()) {
                    // token expired
                    return null;
                }
                return static::findOne([
                            'password_reset_token' => $token,
                            'status' => 'active',
                                //'status' => self::STATUS_ACTIVE,
                ]);
            }

            /**
             * @inheritdoc
             */
            public function getId() {
                return $this->getPrimaryKey();
            }

            /**
             * @inheritdoc
             */
            public function getAuthKey() {
                return $this->auth_key;
            }

            /**
             * @inheritdoc
             */
            public function validateAuthKey($authKey) {
                return $this->getAuthKey() === $authKey;
            }

            /**
             * Validates password
             *
             * @param string $password password to validate
             * @return boolean if password provided is valid for current user
             */
            public function validatePassword($password) {
                try {
                    return Yii::$app->security->validatePassword($password, $this->password);
                } catch (Exception $e) {
                    return false;
                }
            }

            /**
             * Generates password hash from password and sets it to the model
             *
             * @param string $password
             */
            public function setPassword($password) {
                // return $this->password = Yii::$app->security->generatePasswordHash($password);
                return $this->password = (new Securities)->generatePasswordHash($password);
            }

            /**
             * Generates "remember me" authentication key
             */
            public function generateAuthKey() {
                $this->auth_key = Yii::$app->security->generateRandomString();
            }

            /**
             * Generates new password reset token
             */
            public function generatePasswordResetToken() {
                $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
            }

            /**
             * Removes password reset token
             */
            public function removePasswordResetToken() {
                $this->password_reset_token = null;
            }

            public static function findByEmail($email) {
                return static::find()->where(['email' => $email, 'status' => 'active'])->one();
            }

            public function generateAccessToken() {
                $this->auth_key = Yii::$app->security->generateRandomString(20);
            }

//    public function setClinicData($post) {
//        $connection = \Yii::$app->db;
//        $transaction = $connection->beginTransaction();
//        try {
//            if ($this->save()) {
//
//                $address = UserAddress::saveAddress($this->id, $post);
//                if (!$address) {
//                    $transaction->rollback();
//                    return Utility::apiResponseError('patient_not_save');
//                }
//
//
//                //$clinic = Clinic::saveClinicDetail($this->id, $post);
//                $privileges = Privileges::savePrivileges($this->id, $post);
//
////                if (!$clinic) {
////                    $transaction->rollback();
////                    return Utility::apiResponseError('clinic_not_save');
////                }
//
//
//
//                $template = EmailTemplate::find()->byTitle('signUp')->one();
//                $data = ['{%user%}' => $this->username, '{%password%}' => $this->password];
//                $content = Utility::changeValues($data, $template->content);
//                $admin_email = Utility::getConfig('admin_email');
//                if (Utility::sendEmail($this->email, $admin_email, '', "SignUp Email", $content)) {
//                    $transaction->commit();
//                    return true;
//                } else
//                    return Utility::apiError('201', 'clinic_not_save');
//            } else {
//                return $this;
//            }
//        } catch (Exception $ex) {
//            $transaction->rollback();
//            return $ex;
//        }
//    }

            public function setPatientData($post) {
                $connection = \Yii::$app->db;
                $transaction = $connection->beginTransaction();
                try {


                    // set email and sms alert settings and phone number priority for receiving messages
                    $tmp_recieve_alert_on = ['email' => true, 'sms' => false];
                    if (isset($post['recieve_alert']) && !empty($post['recieve_alert'])) {

                        $tmp_recieve_alert_on['email'] = isset($post['recieve_alert']['email']) && $post['recieve_alert']['email'] == 'true' ? true : false;
                        $tmp_recieve_alert_on['sms'] = isset($post['recieve_alert']['sms']) && $post['recieve_alert']['sms'] == 'true' ? true : false;
                    }

                    $this->recieve_alert_on = json_encode($tmp_recieve_alert_on);
                    $this->send_message_on = 'phone_number';


                    if ($this->save()) {

                        $key = yii::$app->params['encrypt_key'];
                        if (isset($post['first_name'])) {
                            $this->first_name = new \yii\db\Expression('AES_ENCRYPT("' . $post['first_name'] . '","' . $key . '")');
                        }
                        if (isset($post['last_name'])) {
                            $this->last_name = new \yii\db\Expression('AES_ENCRYPT("' . $post['last_name'] . '","' . $key . '")');
                        }
                        if (isset($post['date_of_birth'])) {
                            $this->date_of_birth = new \yii\db\Expression('AES_ENCRYPT("' . $post['date_of_birth'] . '","' . $key . '")');
                        }
                        if (isset($post['phone_number'])) {
                            $this->phone_number = new \yii\db\Expression('AES_ENCRYPT("' . $post['phone_number'] . '","' . $key . '")');
                        }
                        if (isset($post['gender'])) {
                            $this->gender = new \yii\db\Expression('AES_ENCRYPT("' . $post['gender'] . '","' . $key . '")');
                        }
                        $this->save(false);

                        $address = UserAddress::saveAddress($this->id, $post);
                        if (!$address) {
                            $transaction->rollback();
                            echo 1;
                            die;
                            return Utility::apiResponseError('patient_not_save');
                        }
                        $patientClinic = new Patient();
                        $patientClinic = Patient::addClinic($this->id, $post['clinic_id']);
                        if (!$patientClinic) {
                            $transaction->rollback();
                            echo 2;
                            die;
                            return Utility::apiResponseError('patient_not_save');
                        } else {
                            try {
                                if (isset($post['group_id']) && $post['group_id'] != '') {
                                    $patientGroup = \common\models\GroupPatient::addNewGroupPatient($patientClinic, $post['group_id']);
                                    if (!$patientGroup) {
                                        $transaction->rollback();
                                        echo 3;
                                        die;
                                        return Utility::apiResponseError('patient_not_save');
                                    }
                                }
                            } catch (\Exception $e) {
                                $transaction->rollback();
                                echo 4;
                                die;
                                return Utility::apiResponseError('patient_not_save');
                            }
                        }

                        if ($patientClinic->clinic->clinic_id == 'RWH2017') {
                            $this->recieve_alert_on = json_encode(array('email' => false, 'sms' => false));
                            $this->save();
                        }

                        #patient insurance  
                        if (isset($post['is_insurence']) && $post['is_insurence'] == 'yes') {
                            $insurance = PatientInsurance::saveInsurance($patientClinic->id, $post);
                            if (is_object($insurance)) {
                                $transaction->rollback();
                                return $insurance; // Utility::apiResponseError('patient_not_save');
                            }
                        }


                        if (yii::$app->user->id) {
                            #if clinic add doctor then save notification detail 
                            if (yii::$app->user->identity->user_role == 'clinic') {
                                $custom_fields = json_encode(array("clinic_id" => $post['clinic_id'], "patient_id" => $patientClinic->id));
                                UserNotification::addUserNotification(3, Yii::$app->user->id, $custom_fields);
                            }
                        }

                        if (isset($post['password']) && !empty($post['password'])) {
                            $password = $post['password'];
                        } else {
                            $newPassword = Yii::$app->security->generateRandomString(8);
                            $this->setPassword($newPassword);
                            $password = $newPassword;
                        }

                        if (!empty($password)) {
                            if ($patientClinic->clinic->clinic_id != 'RWH2017' && $patientClinic->clinic->clinic_id != 'healthlink') {
                                if ($tmp_recieve_alert_on['sms']) {
                                    $messageData = [];
                                    if (isset($post['phone_number']) && isset($post['country_code'])) {
                                        $messageData['country_code'] = $post['country_code'];
                                        $messageData['phone_number'] = $post['phone_number'];


                                        $template = SmsTemplate::find()->byTitle('signUp')->one();
                                        $data = [
                                            '{%patient_name%}' => ucfirst($post['first_name']) . " " . ucfirst($post['last_name']),
                                            '{%clinic_name%}' => $patientClinic->clinic->clinic_name,
                                            '{%username%}' => $post['username'],
                                            '{%password%}' => $password,
                                            '{%link%}' => TinyUrl::getTinyUrl(Utility::getAppLinkUrlForMsg($patientClinic->clinic->id)), //Utility::getAppLinkUrlForMsg($patientClinic->clinic->id)
                                        ];
                                        $content = Utility::changeValues($data, $template->content);
                                        $messageData['message'] = $content;

                                        Utility::sentTwilioMessage($messageData);
                                    }
                                }
                            }
                        }



                        $template = EmailTemplate::find()->byTitle('signUp')->one();
                        $clinicName = (!empty($patientClinic->clinic)) ? $patientClinic->clinic->clinic_name : '-';
                        $clinicLogo = Utility::checkClinicEmailLogoExist($patientClinic->clinic->logo, $patientClinic->clinic->user_id);

//                        $link = Utility::getAppLinkUrl($patientClinic->clinic->id); // added
                        $link = TinyUrl::getTinyUrl(Utility::getAppLinkUrl($patientClinic->clinic->id));
                        if ($link == '') {
                            $link = yii::getAlias('@base_url');
                        }
                        if (isset($post['first_name']) && isset($post['last_name'])) {
                            $name = ucfirst($post['first_name']) . " " . ucfirst($post['last_name']);
                        } else {
                            $name = $post['username'];
                        }

                        $data = [
                            '{%name%}' => $name,
                            '{%username%}' => $this->username,
                            '{%password%}' => $password, // changed 
                            '{%logo%}' => $clinicLogo,
                            '{%link%}' => $link,
                            '{%clinic_name%}' => $clinicName];
                        $content = Utility::changeValues($data, $template->content);


                        $admin_email = Utility::getConfig('admin_email');
                        if (isset($patientClinic->clinic->email_sent_from) && !empty($patientClinic->clinic->email_sent_from)) {
                            $admin_email = $patientClinic->clinic->email_sent_from;
                        }
                        $this->sendPSignupMailToClinic($patientClinic, $data, $admin_email);

                        if (!empty($this->email)) {
                            $transaction->commit();

                            if ($patientClinic->clinic->clinic_id == 'healthlink' || $patientClinic->clinic->clinic_id == 'RWH2017') {
                                return $patientClinic;
                            } else {
                                if ($tmp_recieve_alert_on['email']) {
                                    $emailSent = Utility::sendEmail($this->email, $admin_email, '', "SignUp Email", $content);
                                    return $patientClinic;
//                                    if ($emailSent) {
//                                        return $patientClinic;
//                                        #send mail to clinic
//                                    } else {
//                                        echo 6;
//                                        die;
//                                        return Utility::apiError('201', 'patient_not_save');
//                                    }
                                } else {
                                    return $patientClinic;
                                }
                            }
                        } else {

                            $transaction->commit();
                            return $patientClinic;
                        }
                    } else {
                        return null;
                    }
                } catch (Exception $ex) {
                    $transaction->rollback();
                    return $ex;
                }
            }

            /**
             * this function is used to send mail to clinic-user when new patient signup
             * created at - sep 06, 2017
             * @param $clinic_id,$data    
             */
            public function sendPSignupMailToClinic($patientClinic, $data, $admin_email) {
                $clinicUser = $patientClinic->clinic->user;
                $clinicUserEmail = $clinicUser->email;


                $template = EmailTemplate::find()->byTitle('signUpClinic')->one();
                if (!empty($template)) {
                    $content = Utility::changeValues($data, $template->content);
                    if (Utility::sendEmail($clinicUserEmail, $admin_email, '', "New patient added", $content)) {
                        return true;
                    } else {
                        return false;
                    }
                }
            }

//    public function updatePatient($post) {
//        if ($this->save()) {
//            $updateAddress = UserAddress::updateAddress($this->id, $post);
//            $patient = Patient::updateClinic($this->id, $post['clinic_id']);
//            return $this;
//        } else {
//            return null;
//        }
//    }

            public function updatePatient($post) {

                if ($this->save(false)) {
                    $key = yii::$app->params['encrypt_key'];
                    if (isset($post['first_name'])) {
                        $this->first_name = new \yii\db\Expression('AES_ENCRYPT("' . $post['first_name'] . '","' . $key . '")');
                    }
                    if (isset($post['last_name'])) {
                        $this->last_name = new \yii\db\Expression('AES_ENCRYPT("' . $post['last_name'] . '","' . $key . '")');
                    }
                    if (isset($post['date_of_birth'])) {
                        $this->date_of_birth = new \yii\db\Expression('AES_ENCRYPT("' . $post['date_of_birth'] . '","' . $key . '")');
                    }
                    if (isset($post['phone_number'])) {
                        $this->phone_number = new \yii\db\Expression('AES_ENCRYPT("' . $post['phone_number'] . '","' . $key . '")');
                    }
                    if (isset($post['gender'])) {
                        $this->gender = new \yii\db\Expression('AES_ENCRYPT("' . $post['gender'] . '","' . $key . '")');
                    }
                    $this->save(false);

                    $updateAddress = UserAddress::updateAddress($this->id, $post);

                    if (yii::$app->user->identity->user_role == 'clinic') {
                        $user_id = yii::$app->user->id;
                        $clinic = Clinic::find()->byUserId($user_id)->one();
                        $patient = Patient::updateClinic($this->id, $post['clinic_id']);
                    } else {
                        $patient = Patient::updateClinic($this->id, $post['clinic_id']);
                    }

                    if (isset($post['group_id']) && !empty($post['group_id'])) {
                        if (isset($patient)) {
                            $patientGroup = \common\models\GroupPatient::addNewGroupPatient($patient, $post['group_id']);
                            if (!$patientGroup) {
                                return Utility::apiResponseError('patient_not_save');
                            }
                        }
                    }

                    if (isset($patient->id)) {
                        $updateInsurance = PatientInsurance::updateInsurance($patient->id, $post);
                        //if (!empty($updateInsurance) && !$updateInsurance) {
                        if (is_object($updateInsurance)) {
                            if ($updateInsurance->hasErrors()) { // added
                                return $updateInsurance;
                            }
                        }
                    }
                    return $this;
                } else {
                    return null;
                }
            }

            public function updateClinic($post) {
                if ($this->save()) {
                    $updateAddress = UserAddress::updateAddress($this->id, $post);
                    $clinic = Clinic::updateClinicDetail($this->id, $post);
                    $privileges = Privileges::updatePrivileges($this->id, $post);
                    return $this;
                } else {
                    return null;
                }
            }

            public function updateDoctor($post) {
                if ($this->save()) {
                    $updateAddress = UserAddress::updateAddress($this->id, $post);
                    $doctor = Doctor::updateDoctorDetail($this->id, $post);
                    if ($doctor->hasErrors()) {   //added to check npi number
                        return $doctor;
                    }
                    if ($doctor) {
                        return true;
                    } else {
                        return false;
                    }
                } else {
                    return null;
                }
            }

            public function upload() {
                $this->imageFile->saveAs('uploads/' . $this->imageFile->baseName . '.' . $this->imageFile->extension);
                return true;
            }

            public function deleteUser() {
                if ($this->delete()) {
                    return true;
                } else {
                    return Utility::apiResponseError('please_try_again');
                }
            }

            public static function findUserByAttr($attr) {
                return self::find()->where($attr)->one();
            }

            public static function findUserByDoctorId($attr) {
                $doctor = Doctor::find()->where($attr)->one();
                if (!empty($doctor)) {
                    return $doctor->user;
                } else {
                    return "";
                }
            }

            public static function findUserByPatientId($attr) {
                $patient = Patient::find()->where($attr)->one();
                if (!empty($patient)) {
                    return User::find()->byId($patient->user_id)->one();
                } else {
                    return "";
                }
            }

            public static function validateUniqueFields($post) {

                $validateArr = ['clinic_ref_id' => false, 'email' => false, 'username' => false, 'phone_number' => false, 'social_security_number' => false, 'subscriber_id' => false, 'group_name' => false];
                if (isset($post['clinic_ref_id'])) {  // added
                    $clinicData = User::find()
//                            ->joinWith('clinics')
                                    ->join('JOIN', 'clinic', 'clinic.user_id = user.id')
                                    ->checkUniqueClinicId($post)->one();
                }

                if (!empty($post['email'])) {
                    $userEmailData = User::find()->checkUniqueEmail($post)->one();
                } else {
                    $userEmailData = '';
                }

                $userUsernameData = User::find()->checkUniqueUsername($post)->one();
                if (isset($post['clinic_ref_id']) && !empty($clinicData)) { // edited  
                    if (isset($post['clinic_ref_id']) && !empty($clinicData->clinics)) {
                        if (strtolower($clinicData->clinics[0]['clinic_id']) == strtolower($post['clinic_ref_id'])) {
                            $validateArr['clinic_ref_id'] = true;
                        }
                    }
                }

                if (!empty($post['group_name'])) {
                    $clinic_id = '';
                    if ($validateArr['clinic_ref_id']) {
                        $clinic_id = $clinicData->clinics[0]['id'];
                    } else if (empty($clinicData)) {
                        $clinic_id = $post['clinic_ref_id'];
                    }
                    $group = \common\models\Group::find()->bySameName(trim($post['group_name']))->byClinicId($clinic_id)->one();
                    if (isset($group['id'])) {
                        $validateArr['group_name'] = true;
                    }
                } else {
                    $validateArr['group_name'] = true;
                }

                if (!empty($userEmailData)) {
                    if (isset($post['email']) && strtolower($userEmailData->email) == strtolower($post['email'])) {
                        $validateArr['email'] = true;
                    }
                }
                if (!empty($userUsernameData)) {
                    if (isset($post['username']) && strtolower($userUsernameData->username) == strtolower($post['username'])) {
                        $validateArr['username'] = true;
                    }
                }

                if (!empty($post['phone_number'])) {
                    $checkPhoneNumber = User::find()->checkUniquePhoneNumber($post)->one();
                    if (!empty($checkPhoneNumber)) {
                        $validateArr['phone_number'] = true;
                    }
                }
                if (!empty($post['subscriber_id'])) {
                    $patientInsuranceData = PatientInsurance::checkInsurance($post);
                    if ($patientInsuranceData) {
                        $validateArr['subscriber_id'] = true;
                    }
                }
                if (!empty($post['social_security_number'])) {
                    $patientSocialSecurityData = PatientInsurance::checkSocialSecurity($post);
                    if ($patientSocialSecurityData) {
                        $validateArr['social_security_number'] = true;
                    }
                }
                return $validateArr;
            }

            public static function removePatientsByClinicId($clinic_id) {
                //Delete patients
                $patients = Patient::find()->byClinicId($clinic_id)->all();
                if (!empty($patients)) {
                    foreach ($patients as $data) {
                        $patient = self::findOne(['id' => $data->user_id]);
                        if (!empty($patient)) {
                            $patient->delete();
                        }
                    }
                }
                return true;
            }

            public static function removeDoctorsByClinicId($clinic_id) {
                //Delete doctors
                $doctors = DoctorClinics::find()->byClinicId($clinic_id)->all();
                if (!empty($doctors)) {
                    foreach ($doctors as $data) {
                        $res = DoctorClinics::find()->where(['doctor_id' => $data->doctor_id])->andFilterWhere(['!=', 'clinic_id', $clinic_id])->all();

                        if ($res) {
                            DoctorClinics::findOne(['id' => $data->id])->delete();
                            //  return true;
                        } else {
                            $doct = Doctor::find()->byId($data->doctor_id)->one(); // \api\models\Doctors::findOne($data->doctor_id);
                            if ($doct) {
                                $one = self::findOne($doct->user_id);
                                if (!empty($one)) {
                                    $one->delete();
                                }
                                // return true;
                            }
                        }
                    }
                    return true;
                } else {
                    return true;
                }
            }

            /**
             * Function will use by admin for update any user password in the system 
             * user type may be {clinic ,doctor,or patient} 
             * @param type $id that is user id and post data $post contain new password
             * also send updated password to doctor or clinic on there register email 
             * in case of patient updated password will send on patient contact number
             * @return boolean true||false 
             */
            public function adminChangePassword($userId, $post) {
                $user = self::find()->where(['id' => $userId])->one();

                $user->password = $this->setPassword($post['new_password']);
                $userAlert = json_decode($user->recieve_alert_on);
                if ($user->save()) {


                    if ($user->user_role == 'patient') {
                        $patient = Patient::find()->byUserId($user->id)->one();
                        $clinicInfo = Clinic::find()->where(['id' => $patient->clinic_id])->one();
                        if ($clinicInfo->clinic_id == 'healthlink') {
                            return true;
                        }
                    }

                    if (!empty($userAlert) && $userAlert->sms != '') {
                        $messageData = [];
                        if ($user->send_message_on == 'phone_number') {
                            $messageData['country_code'] = $user->country_code;
                            $messageData['phone_number'] = $user->phone_number;
                        } else if (!empty($user->alternate_number)) {
                            $messageData['country_code'] = $user->alt_country_code;
                            $messageData['phone_number'] = $user->alternate_number;
                        } else {
                            $messageData['country_code'] = $user->country_code;
                            $messageData['phone_number'] = $user->phone_number;
                        }

                        $template = SmsTemplate::find()->byTitle('passwordUpdate')->one();
                        $data = [
                            '{%patient_name%}' => ucfirst($user->first_name) . " " . ucfirst($user->last_name),
                            '{%username%}' => $user->username,
                            '{%password%}' => $post['new_password'],
                            '{%link%}' => TinyUrl::getTinyUrl(Utility::getAppLinkUrlForMsg())
                        ];
                        $content = Utility::changeValues($data, $template->content);
                        $messageData['message'] = $content;

                        Utility::sentTwilioMessage($messageData);
                    }
                    if ($user->email != '') {
                        $template = EmailTemplate::find()->byTitle('passwordUpdate')->one();

                        //$userName = ($user->first_name . " " . $user->last_name) ? $user->first_name . " " . $user->last_name : $user->username;
                        $admin_email[0] = Utility::getConfig('admin_email');
                        $admin_email[1] = '';
                        $logo = '';
                        if ($user->user_role == 'doctor') {
                            $userName = $user->doctors[0]->title . " " . $user->last_name; // added
                            $doctor = Doctor::find()->byUserId($user->id)->one();
                            $doctor_clinics = DoctorClinics::find()->byDoctorId($doctor->id)->byStatus('active')->all();
                            if (count($doctor_clinics) == 1) {
                                if (isset($doctor_clinics[0]->clinic->logo) && !empty($doctor_clinics[0]->clinic->logo)) {
                                    $logo = Utility::checkClinicEmailLogoExist($doctor_clinics[0]->clinic->logo, $doctor_clinics[0]->clinic->user_id);
                                }
                                if (isset($doctor_clinics[0]->clinic->email_sent_from) && !empty($doctor_clinics[0]->clinic->email_sent_from)) {
                                    $admin_email[0] = $doctor_clinics[0]->clinic->email_sent_from;
                                    $admin_email[1] = $doctor_clinics[0]->clinic->email_sent_from_name;
                                }
                            } else {
                                $logo = Utility::clinicTemplateLogo();
                            }
                        } else if ($user->user_role == 'patient') {
                            $userName = $user->first_name . " " . $user->last_name; // added                    
                            $logo = Utility::checkTemplateLogoExist($user->patients[0]->clinic->logo, 'logo');
                        } else if ($user->user_role == 'clinic') {
                            $userName = $user->username;  // added                    
                            $logo = Utility::checkTemplateLogoExist($user->clinics[0]->logo, 'logo');
                        } else if ($user->user_role == 'clinic_admin' || $user->user_role == 'scheduler') {
                            $userName = $user->first_name . " " . $user->last_name; // added
                            $login_id = $user->id;
                            $clinic_admin_detail = \common\models\ClinicAdmin::find()->byUserId($login_id)->one();
                            $logodtl = $clinic_admin_detail->clinic->logo;
                            $logo = Utility::checkTemplateLogoExist($logodtl, 'logo');
                        } else if ($user->user_role == 'nurse') {
                            $userName = $user->first_name . " " . $user->last_name; // added  
                            $clinicInfo = NurseClinics::find()->byNurse($user->id)->one();
                            $logodtl = $clinicInfo->clinic->logo;
                            $logo = Utility::checkTemplateLogoExist($logodtl, 'logo');
                        }

                        $data = ['{%logo%}' => $logo, '{%user%}' => $userName, '{%password%}' => $post['new_password']];
                        $content = Utility::changeValues($data, $template->content);
                        if ($user->user_role == 'patient') {
                            $admin_email = \common\models\PatientAppointment::getPatientClinicEmail($patient);
                        }

                        if (!empty($userAlert) && $userAlert->email != '') {
                            Utility::sendEmail($user->email, $admin_email[0], '', "Password Changed", $content, $admin_email[1]);
                        }
                    }
                    return true;
                }
                return false;
            }

            public static function saveAlert($userId, $post) {
                $model = self::find()->where(['id' => $userId])->one();
                if (!empty($model)) {
                    $model->recieve_alert_on = json_encode($post['receive_alert']);
                    if ($model->save(false)) {
                        return true;
                    }
                } else {
                    return false;
                }
            }

            public static function getAlertSettings($userId) {
                $model = self::find()->where(['id' => $userId])->one();
                if (!empty($model->recieve_alert_on)) {
                    return $model;
                }
            }

            public static function updateMessageAlert($user_id, $post) {
                $model = self::find()->where(['id' => $user_id])->one();
                if (!empty($model)) {
                    $model->send_message_on = $post['send_message_on'];
                    if ($model->save(false)) {
                        return $model->send_message_on;
                    }
                    return false;
                }
            }

            /*
             * Create invite email
             */

            public static function createDoctorInviteEmail($post, $returnModel = '') {
                $model = new User();
                //$model->scenario = 'createEmailInvite';

                $userId = Yii::$app->user->id;
                if (strcasecmp(Yii::$app->user->identity->email, $post['email']) == 0) {
                    return Utility::apiError('201', 'diffrent_email_invitee');
                }
                $query = User::find()->where(['email' => $post['email'], 'user_role' => 'guest', 'created_by' => $userId]);
                if ($query->count() > 0) {
                    return Utility::apiError('201', 'diffrent_email_invitee');
                }

                if (!empty($post)) {
                    $model->user_role = 'guest';
                    $model->created_by = $userId;
                    $model->username = uniqid() . "-" . time();
                    $model->first_name = $post['username'];
                    $model->load($post, '');
                    //if ($model->validate() && $model->save()) {
                    if ($model->save()) {

                        $key = yii::$app->params['encrypt_key'];
                        $model->first_name = new \yii\db\Expression('AES_ENCRYPT("' . $model->first_name . '","' . $key . '")');
                        $model->save(false);
                        if ($returnModel == 1) {
                            return $model;
                        }
                        return true;
                    } else {
                        return false;
                    }
                }
            }

            /*
             * Get invite email list
             */

            public static function getInviteEmailList($data, $docUserId) {
                $pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
                //$query = self::find()->byStatusNotDeleted('deleted');
                $query = User::find()->customSelect()->where(['user_role' => 'guest', 'created_by' => $docUserId]);
                $dataProvider = new ActiveDataProvider([
                    'query' => $query,
                    //'pagination' => ['pageSize' => $pageSize],
                    'pagination' => isset($data['no_pagination']) ? false : ['pageSize' => $pageSize],
                    'sort' => [
                        'defaultOrder' => [
                            'id' => SORT_DESC,
                            'created_at' => SORT_DESC,
                        ]
                    ],
                ]);
                return $dataProvider;
            }

            /*
             * Delete email invite 
             */

            public static function deleteDoctorInviteEmail($id) {
                $userId = Yii::$app->user->id;
                $inviteEmailDetail = User::find()->where(['id' => $id, 'user_role' => 'guest', 'created_by' => $userId])->one();
                if (!empty($inviteEmailDetail)) {
                    if ($inviteEmailDetail->delete()) {
                        return true;
                    } else {
                        return false;
                    }
                } else {
                    return false;
                }
            }

            /**
             * @descA used to set patient data when console command run
             * @param $post
             * @return mixed
             */
            public function setPatientDataCmd($post) {
                $connection = \Yii::$app->db;
                $transaction = $connection->beginTransaction();
                try {


                    // set email and sms alert settings and phone number priority for receiving messages
                    $tmp_recieve_alert_on = ['email' => true, 'sms' => false];
                    if (isset($post['recieve_alert']) && !empty($post['recieve_alert'])) {

                        $tmp_recieve_alert_on['email'] = isset($post['recieve_alert']['email']) && $post['recieve_alert']['email'] == 'true' ? true : false;
                        $tmp_recieve_alert_on['sms'] = isset($post['recieve_alert']['sms']) && $post['recieve_alert']['sms'] == 'true' ? true : false;
                    }

                    $this->recieve_alert_on = json_encode($tmp_recieve_alert_on);
                    $this->send_message_on = 'phone_number';

                    $key = yii::$app->params['encrypt_key'];
                    $this->first_name = new \yii\db\Expression('AES_ENCRYPT("' . $this->first_name . '","' . $key . '")');
                    $this->last_name = new \yii\db\Expression('AES_ENCRYPT("' . $this->last_name . '","' . $key . '")');
                    $this->date_of_birth = new \yii\db\Expression('AES_ENCRYPT("' . $this->date_of_birth . '","' . $key . '")');
                    $this->phone_number = new \yii\db\Expression('AES_ENCRYPT("' . $this->phone_number . '","' . $key . '")');
                    $this->gender = new \yii\db\Expression('AES_ENCRYPT("' . $this->gender . '","' . $key . '")');

                    if ($this->save(false)) {

                        $address = UserAddress::saveAddress($this->id, $post);
                        if (!$address) {
                            $transaction->rollback();
                            $obj = new UserAddress;
                            $obj->addError('error', 'State is reqired or State name doesn\'t exist in given country.');
                            return $obj;
                        }
                        $patientClinic = new Patient();
                        $patientClinic = Patient::addClinic($this->id, $post['clinic_id'], $post['sponsor']);
                        if (!$patientClinic) {
                            $transaction->rollback();
                            return Utility::apiError(402, 'patient_not_save');
                        } else {
                            try {
                                if (isset($post['group_id']) && $post['group_id'] != '') {
                                    $patientGroup = \common\models\GroupPatient::addNewGroupPatient($patientClinic, $post['group_id']);
                                    if (!$patientGroup) {
                                        $transaction->rollback();
                                        return Utility::apiError(402, 'patient_not_save');
                                    }
                                }
                            } catch (\Exception $e) {
                                $transaction->rollback();
                                return Utility::apiError(402, 'patient_not_save');
                            }
                        }

                        if ($patientClinic->clinic->clinic_id == 'RWH2017') {
                            $this->recieve_alert_on = json_encode(array('email' => false, 'sms' => false));
                            $this->save();
                        }


                        #patient insurance  
                        if (isset($post['is_insurence']) && $post['is_insurence'] == 'yes') {
                            $insurance = PatientInsurance::saveInsurance($patientClinic->id, $post);
                            if (is_object($insurance)) {
                                $transaction->rollback();
                                return $insurance; // Utility::apiError(402,'patient_not_save');
                            }
                        }

                        if (isset($post['password'])) {
                            $password = $post['password'];
                        } else {
                            $password = $this->password;
                        }

                        if (!empty($password)) {
                            if ($patientClinic->clinic->clinic_id != 'RWH2017' && $patientClinic->clinic->clinic_id != 'healthlink') {
                                if ($tmp_recieve_alert_on['sms']) {
                                    $messageData = [];
                                    if (isset($post['phone_number']) && isset($post['country_code'])) {
                                        $messageData['country_code'] = $post['country_code'];
                                        $messageData['phone_number'] = $post['phone_number'];

                                        $template = SmsTemplate::find()->byTitle('signUp')->one();
                                        $data = [
                                            '{%patient_name%}' => ucfirst($post['first_name']) . " " . ucfirst($post['last_name']),
                                            '{%clinic_name%}' => $patientClinic->clinic->clinic_name,
                                            '{%username%}' => $post['username'],
                                            '{%password%}' => $password,
                                            '{%link%}' => TinyUrl::getTinyUrl(Utility::getAppLinkUrlForMsg($patientClinic->clinic->id))
                                        ];
                                        $content = Utility::changeValues($data, $template->content);
                                        $messageData['message'] = $content;

                                        Utility::sentTwilioMessage($messageData);
                                    }
                                }
                            }
                        }

                        $template = EmailTemplate::find()->byTitle('signUp')->one();
                        $clinicName = (!empty($patientClinic->clinic)) ? $patientClinic->clinic->clinic_name : '-';
                        $clinicLogo = CmdUtility::checkClinicEmailLogoExist($patientClinic->clinic->logo, 'logo/thumb');

                        $link = CmdUtility::websiteLink(); // added
                        $data = [
                            '{%name%}' => $post['first_name'] . " " . $post['last_name'],
                            '{%username%}' => $this->username,
                            '{%password%}' => $password, // changed 
                            '{%logo%}' => $clinicLogo,
                            '{%link%}' => $link,
                            '{%clinic_name%}' => $clinicName];
                        $content = Utility::changeValues($data, $template->content);


                        $admin_email = Utility::getConfig('admin_email');

                        $this->sendPSignupMailToClinic($patientClinic, $data, $admin_email);

                        if (!empty($this->email)) {
                            $transaction->commit();

                            if ($patientClinic->clinic->clinic_id == 'healthlink' || $patientClinic->clinic->clinic_id == 'RWH2017') {
                                return $patientClinic;
                            } else {
                                if ($tmp_recieve_alert_on['email']) {

                                    if (Utility::sendEmail($this->email, $admin_email, '', "SignUp Email", $content)) {
                                        #send mail to clinic
                                        return $patientClinic;
                                    } else {
                                        return Utility::apiError('201', 'patient_not_save');
                                    }
                                } else {
                                    return $patientClinic;
                                }
                            }
                        } else {
                            $transaction->commit();
                            return $patientClinic;
                        }
                    } else {

                        return $this;
                    }
                } catch (Exception $ex) {
                    $transaction->rollback();
                    return $ex;
                }
            }

            /**
             * update patient cmd
             */
            public function updatePatientInfoCmd($post) {
                $key = yii::$app->params['encrypt_key'];
                $this->first_name = new \yii\db\Expression('AES_ENCRYPT("' . $this->first_name . '","' . $key . '")');
                $this->last_name = new \yii\db\Expression('AES_ENCRYPT("' . $this->last_name . '","' . $key . '")');
                $this->date_of_birth = new \yii\db\Expression('AES_ENCRYPT("' . $this->date_of_birth . '","' . $key . '")');
                $this->phone_number = new \yii\db\Expression('AES_ENCRYPT("' . $this->phone_number . '","' . $key . '")');
                $this->gender = new \yii\db\Expression('AES_ENCRYPT("' . $this->gender . '","' . $key . '")');

                if ($this->save(false)) {
                    $address = UserAddress::updateAddressCmd($this->id, $post);
                    if (!$address) {
                        $this->addError('address', 'State is reqired or State name doesn\'t exist in given country.');
                    }

                    $patient = Patient::updateClinic($this->id, $post['clinic_id'], $post['sponsor']);
                    if (!$patient) {
                        $transaction->rollback();
                        $this->addError('clinic', 'Error in Clinic updated.');
                    } else {
                        if (isset($post['group_id']) && $post['group_id'] != '') {
                            $patientGroup = \common\models\GroupPatient::addNewGroupPatient($patient, $post['group_id']);
                            if (!$patientGroup) {
                                $transaction->rollback();
                                $this->addError('group', 'Error in group update.');
                            }
                        }
                    }

                    if (isset($patient->id)) {
                        $post['is_insurence'] = '';
                        $updateInsurance = PatientInsurance::updateInsurance($patient->id, $post);
                        if (is_object($updateInsurance)) {
                            if ($updateInsurance->hasErrors()) {
                                return $updateInsurance;
                            }
                        } 
                    }

                    return $this;
                } else {
                    return null;
                }
            }

        }
        