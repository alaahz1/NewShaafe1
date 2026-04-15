<?php

namespace common\models;

use Yii;
use yii\web\UploadedFile;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;
use yii\imagine\Image;
use common\models\Privileges;
use common\models\User;
use common\models\UserDevices;
use mohorev\file\UploadBehavior;
use yii\helpers\ArrayHelper;
use common\models\ImageBehavior;
use common\models\UserPaymentSetting;
use common\models\BlockUsers;
use common\models\Patient;

class Clinic extends base\Clinic
{

    const CLINIC = 'clinic';

    public $detail;
    public $fees;
    public $is_blocked;

    public function rules()
    {
        return [
            [['clinic_name', 'number_of_doctors', 'number_of_doctors', 'clinic_id'], 'required'],
            ['clinic_id', 'uniqueClinicId', 'message' => 'Clinic id already exist.'],
            [['user_id', 'number_of_doctors'], 'integer'],
            [['created_at', 'updated_at', 'booking_type', 'add_cart', 'number_of_cart', 'clinic_key', 'emr_link', 'contact_name', 'e_prescribe', 'emr_list_id', 'allow_messaging', 'eazyscripts', 'is_blocked', 'email_sent_from', 'email_sent_from_name'], 'safe'],
            ['e_prescribe', 'validLink', 'message' => 'Please enter valid e-Prescribe Link', 'on' => ['createClinic', 'updateClinic']],
            ['emr_link', 'emrValidLink', 'message' => 'Please enter valid EMR Link', 'on' => ['createClinic', 'updateClinic']],
            [['clinic_name', 'clinic_id'], 'string', 'max' => 50],
            ['logo', 'file', 'skipOnEmpty' => true, 'extensions' => 'jpg, gif, png', 'on' => ['createClinic', 'updateClinic']],
        ];
    }

    public static function find()
    {
        return new query\ClinicQuery(get_called_class());
    }

    public function emrValidLink()
    {
        $regex_val = '/^(http[s]?:\/\/){0,1}(www\.){0,1}[a-zA-Z0-9\.\-]+\.[a-zA-Z]{2,5}[\.]{0,1}/';
        if (!preg_match($regex_val, $this->emr_link)) {
            return $this->addError('emr_link', 'Please enter valid EMR Link.');
        }
    }

    public function validLink()
    {
        $regex_val = '/^(http[s]?:\/\/){0,1}(www\.){0,1}[a-zA-Z0-9\.\-]+\.[a-zA-Z]{2,5}[\.]{0,1}/';
        if (!preg_match($regex_val, $this->e_prescribe)) {
            return $this->addError('e_prescribe', 'Please enter valid e-Prescribe Link.');
        }
    }

    public function behaviors()
    {
        return [
            [
                'class' => ImageBehavior::className(),
                'attribute' => 'logo',
                'folder' => 'logo',
                'instanceByName' => true,
                'scenarios' => ['createClinic', 'updateClinic'],
                'path' => '@webroot/uploads/logo',
                'url' => '@webroot/uploads/logo',
                'createThumbsOnSave' => true,
                'thumbPath' => '@webroot/uploads/logo/thumb',
                'thumbUrl' => '@webroot/uploads/logo/thumb',
                'path250' => '@webroot/uploads/logo/thumb250',
                'url250' => '@webroot/uploads/logo/thumb250',
                'thumbs' => [
                    'thumb' => ['width' => 150, 'quality' => 100],
                    //    'preview' => ['width' => 200, 'height' => 200],
                ],
                'thumb250' => [
                    'thumb250' => ['width' => 250, 'quality' => 100],
                ],
            ],
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new \yii\db\Expression("'" . date('Y-m-d H:i:s') . "'"),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
            ],
            [
                'class' => \api\components\LoggableBehavior::className(),
                'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
                'ignorePrimaryKey' => true, // default false
                'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
                'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
            ]
        ];
    }

    public function fields()
    {
        $fields1 = parent::fields();
        $fields = [
            'logo' => function ($model) {
                if (isset(yii::$app->user->identity->id)) {
                    $user_id = yii::$app->user->identity->id;
                } else {
                    $user_id = '';
                }
                $clinic = self::find()->byId($model->id)->one();
                return \api\components\Utility::checkLogoImageExist($clinic->logo, $user_id);
                //return 'http://localhost/careclixnew/api/web/index.php/v1/account/get-bucket-image?folder=profile_picture&image=5ad08536480ec.jpeg&thumb=yes';
            },
            'logo_file' => function ($model) {
                $clinic = self::find()->byId($model->id)->one();
                return $clinic->logo;
            },
            'clinic_iso_code' => function ($model) {
                return $model->user->phone_number_iso;
            },
            'clinic_country_code' => function ($model) {
                return $model->user->country_code;
            },
            'clinic_number' => function ($model) {
                return $model->user->phone_number;
            },
            'clinicEmail' => function ($model) {
                return $model->user->email;
            },
            'privileges' => function ($model) {
                $privilegesArr = $model->user->userPrivileges;
                if (!empty($model->user->userPrivileges)) {
                    foreach ($model->user->userPrivileges as $key => $privilage) {
                        $privilegesArr[$key]['privilege_id'] = $privilage->privilege;
                    }
                    return $privilegesArr;
                } else {
                    return [];
                }
            },
            'emr_list_id' => function ($model) {
                return $model->emrList;
            },
            'is_blocked' => function ($model) {
                return BlockUsers::checkBlocked($model->user->id);
            }
        ];
        return ArrayHelper::merge($fields1, $fields);
    }

    public function extraFields()
    {
        $fields = [
            'user' => function ($model) {
                unset($model->user->password);
                unset($model->user->password_hash);
                unset($model->user->password_reset_token);
                return $model->user;
            },
            'address' => function ($model) {
                $addressArr = $model->user->userAddresses;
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
            'privileges' => function ($model) {
                $privilegesArr = $model->user->userPrivileges;
                if (!empty($model->user->userPrivileges)) {
                    foreach ($model->user->userPrivileges as $key => $privilage) {
                        $privilegesArr[$key]['privilege_id'] = $privilage->privilege;
                    }
                    return $privilegesArr;
                } else {
                    return [];
                }
            },
            'payment_settings' => function ($model) {
                $settings = $model->user->userPaymentSettings;
                if (!empty($model->user->userPaymentSettings)) {
                    foreach ($model->user->userPaymentSettings as $key => $setting) {
                        $settings[$key]['setting'] = unserialize($setting->setting);
                    }
                    return $settings;
                } else {
                    return [];
                }
            },
        ];
        return $fields;
    }

    public function uniqueClinicId()
    {
        if (!empty($this->id)) {
            $clinic = self::find()->join('JOIN', 'user', 'clinic.user_id = user.id')->uniqueClinicId($this->id, $this->clinic_id)->all();
        } else {
            $clinic = self::find()->join('JOIN', 'user', 'clinic.user_id = user.id')->uniqueClinicId('', $this->clinic_id)->all();
        }

        if (count($clinic)) {
            $this->addError('clinic_id', 'Clinic ID already exist.');
        }
    }

    public static function findUserByClinicId($attr)
    {
        $clinic = Clinic::find()->where($attr)->one();
        if (!empty($clinic)) {
            return User::find()->byId($clinic->user_id)->one();
        } else {
            return "";
        }
    }

    //    public static function saveClinicDetail($user_id, $post) {
    //        $clinic = new Clinic();
    //        $clinic->user_id = $user_id;
    //        $clinic->clinic_key = Yii::$app->security->generateRandomString(10);
    //        //$clinic->scenario = 'createClinic';
    //        
    //        $clinic->load($post, '');
    //        
    //        if ($clinic->save(false)) {
    //            return true;
    //        } else {
    //            return false;
    //        }
    //    }

    public static function updateClinicDetail($user_id, $post)
    {
        $clinic = self::findClinicByAttr(['user_id' => $user_id]);
        if (!empty($clinic)) {
            $clinic->user_id = $user_id;
            $clinic->load($post, '');
            if ($clinic->save(false)) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public static function findClinicByAttr($attr)
    {
        $patient = Clinic::find()->where($attr)->one();
        return $patient;
    }

    /**
     * This function will check limit when clinic add new doctor 
     * @param logged in clinic id  
     * @return false || data
     * if return data it will able to add new doctor else cant add new doctor
     */
    public static function doctorLimit($post)
    {
        $limit = self::find()->select('number_of_doctors')->where(['id' => $post['clinicId']])->one();
        $count = DoctorClinics::find()->where(['clinic_id' => $post['clinicId']])->all();
        if (count($count) >= $limit['number_of_doctors']) {
            return false;
        } else {
            return $count;
        }
    }

    public static function getClinicPaymentMethod($id)
    {
        $clinic = Clinic::find()->byId($id)->one();
        if (empty($clinic)) return \api\components\Utility::apiError(401, 'invalid_user_access');

        $paymentSetting = UserPaymentSetting::find()->byUserId($clinic->user_id)->byIsUsed()->one();
        if (empty($paymentSetting)) return \api\components\Utility::apiError(400, 'user_payment_not_found');

        $paymentSetting->setting = unserialize($paymentSetting->setting);
        return $paymentSetting;
    }

    public static function clinicFees($id)
    {
        $fees = '';
        $clinic = Clinic::find()->byId($id)->one();
        if (empty($clinic)) {
            return \api\components\Utility::apiResponseError('invalid_user_access');
        }
        $user = user::find()->select('fees')->byId($clinic['user_id'])->one();
        if (!empty($user)) {
            $fees = $user->fees;
        }
        return array("fees" => $fees);
    }

    public static function isAnyClinicHasAuthForCart()
    {
        if (\yii::$app->user->identity->user_role === 'admin') {
            $isAuth = Clinic::find()->where(['add_cart' => 1])->andWhere(['booking_type' => ['both', 'cart']])->count();
        } else if (\yii::$app->user->identity->user_role === 'clinic') {
            $isAuth = Clinic::find()->where(['add_cart' => 1, 'user_id' => \yii::$app->user->id])->andWhere(['booking_type' => ['both', 'cart']])->count();
        }
        if ($isAuth) {
            return true;
        }
        return false;
    }

    public static function changeStatus($post)
    {

        $clinicDetail = Clinic::find()->byId($post['id'])->one();
        $userDetail = User::find()->byId($clinicDetail->user_id)->one();
        if (!empty($userDetail)) {
            $userDetail->status = $post['status'];
            $userDetail->save();

            if ($userDetail->status == 'inactive') {
                $patient_access = UserDevices::find()->where(['user_id' => $clinicDetail->user_id])->orderBy(['id' => SORT_DESC])->one();
                if ($patient_access) {
                    $patient_access->access_token = null;
                    $patient_access->save();
                }

                # Logout patients of clinc
                // $clinic_patients = Patient::find()->byClinicId($post['id'])->all();
                // foreach ($clinic_patients as $patient) {
                //     UserDevices::deleteAll('user_id = :user_id',['user_id'=>$patient->user_id]);
                // }
            }

            return true;
        } else {
            return false;
        }
    }
    /**
     * Check whether doctor is exist in given clinic or not
     * @param type $post
     * @return type
     */
    public static function checkDoctorExistInClinic($post){
        $isDoctorExist = DoctorClinics::find()->where(['doctor_id'=>$post['doctor_id'],'clinic_id'=>$post['clinic_id']])->one();
        return !empty($isDoctorExist) ? true : false;
    }
}
