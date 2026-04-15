<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use api\components\Utility;

/**
 * This is the model class for table "patient".
 *
 * @property integer $id
 * @property integer $user_id
 * @property integer $clinic_id
 * @property string $created_at
 *
 * @property User $user
 * @property User $user0
 */
class Patient extends base\Patient {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'patient';
    }

    public function behaviors() {
        return [
            [
                'class' => TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'value' => new Expression('NOW()'),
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

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['user_id', 'clinic_id','easy_script_id','sponsor'], 'integer'],
            [['ccemr_mrno','c2mdemr_mrno'],'string'],
            [['created_at','send_message_on','easy_script_id','ccemr_mrno','c2mdemr_mrno','sponsor'], 'safe'],
            [['clinic_id'], 'required', 'on' => ['adminScenario']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    public static function find() {
        return new query\PatientQuery(get_called_class());
    }

    /*public function fields(){
        $pFields = parent::fields();
        $fields = [
            
        ];
        return ArrayHelper::merge($pFields, $fields);
    }*/

    public function extraFields() {
        $fields = [

            'user' => function ($model) {
                $user =  \common\models\User::find()->byId($model->user->id)->one();
                return $user;
                //return $model;
            },
            'address' => function ($model) {
                $addressArr = $model->user->userAddresses;
                    // print_r($addressArr);
                    // die;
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
            'clinic' => function ($model) {
                return $model->clinic;
            },
            'insurance' => function ($model) {
                $key = yii::$app->params['encrypt_key'];
                return PatientInsurance::find()
                        ->customSelect()
                        ->where(['patient_id' => $model->id])->all();
                //return $model->patientInsurances;
            },

            'cc_emr_mr_no' => function ($model) {
                $patientEmrLog = \common\models\PatientEmrLog::find()->byPatientId($model->id)->orderBy('id desc')->one();
                if(isset($patientEmrLog['id'])){
                    $data = json_decode($patientEmrLog->data,true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        # JSON is valid
                        if(isset($data['Mrno']) && !empty($data['Mrno'])){ 
                            return $data['Mrno'];
                        }
                    }
                }
                return 0;
            },
            'group' => function ($model) {
                try{
                    $group = \common\models\eloquent\GroupPatient::queryOneGroupDetailsByPatientId($model->id);
                    return $group;
                }catch(\Exception $e){
                    return false;
                }
            },

        ];
        return $fields;
    }

            /**
             * @inheritdoc
             */
            public function attributeLabels() {
                return [
                    'id' => 'ID',
                    'user_id' => 'User ID',
                    'clinic_id' => 'Clinic ID',
                    'created_at' => 'Created At',
                ];
            }

            /**
             * @return \yii\db\ActiveQuery
             */
//            public function getUser() {
//                //return $this->hasOne(User::className(), ['id' => 'user_id']);
//               
//                 $data = \common\models\User::find()->where(['id' => $this->user_id])->one();
//                 print_r($data);
//                 die;
//            }

            /**
             * @return \yii\db\ActiveQuery
             */
            public function getUser0() {
                //return $this->hasOne(User::className(), ['id' => 'user_id']);
                return \common\models\User::find()->where(['id' => $this->user_id])->one();
            }

            public static function addClinic($user_id, $clinic_id, $sponsor=0) {
                $model = new Patient();
                $model->user_id = $user_id;
                $model->clinic_id = $clinic_id;
                $model->sponsor = $sponsor;
                if ($model->save(false)) {
                    return $model;
                } else {
                    return false;
                }
            }

            public static function updateClinic($user_id, $clinic_id, $sponsor=NULL) {
                $patient = self::findPatientByAttr(['user_id' => $user_id]);
                if (!empty($patient)) {
                    $patient->user_id = $user_id;
                    $patient->clinic_id = $clinic_id;
                    $patient->sponsor = ($sponsor === NULL) ? $patient->sponsor : $sponsor;
                    if ($patient->save(false)) {
                        return $patient;
                    } else {
                        return false;
                    }
                } else {
                    return false;
                }
            }

            public static function removePatientByAttr($attr) {
                $patient = Patient::deleteAll($attr);
                return 1;
            }

            public static function findPatientByAttr($attr) {
                $patient = Patient::find()->where($attr)->one();
                return $patient;
            }

            public static function findUserByPatientId($attr) {
                $patient = Patient::find()->where($attr)->one();
                if (!empty($patient)) {
                    return $patient->user;
                } else {
                    return "";
                }
            }

            public static function getClinicIdByClinicRefId($clinic_ref_id) {
                $clinic = Clinic::find()->where(['clinic_id' => $clinic_ref_id])->one();
                if (!empty($clinic)) {
                    return $clinic->id;
                } else {
                    return "";
                }
            }
            public static function getClinicIdByClinicId($clinicId) {
                $clinic = Clinic::find()->where(['id' => $clinicId])->one();
                if (!empty($clinic)) {
                    return $clinic->id;
                } else {
                    return "";
                }
            }

            public static function getClinicIdByClinicKey($clinic_key) {
                $clinic = Clinic::find()->where(['clinic_key' => $clinic_key])->one();
                if (!empty($clinic)) {
                    return $clinic->id;
                } else {
                    return "";
                }
            }

            public static function getPatientIdByUserId() {
                $patient = Patient::find()->byUserId(Yii::$app->user->id)->one();
                if (!empty($patient)) {
                    return $patient->id;
                } else {
                    return false;
                }
            }
            public static function updateMessageAlert($user_id,$post) {
                $patient = Patient::find()->byUserId($user_id)->one();
                if(!empty($patient)) {
                   $patient->send_message_on = $post['send_message_on'];
                   if($patient->save(false)) {
                       return true;
                   }
                   return false;
                }
            }
            
            public static function getAppointmentPermission($user_id) {
                if(yii::$app->user->identity->user_role=='patient'){
                    $patient = Patient::find()->byUserId($user_id)->one();
                    if(!empty($patient)){
                        $data = [];
                        $data['normal'] = ($patient->clinic->booking_type=='normal' || $patient->clinic->booking_type=='both') ? 1 : 0;
                        $data['urgentcare'] = ($patient->clinic->booking_type=='cart' || $patient->clinic->booking_type=='both') ? 1 : 0;
                        $data['both'] = ($patient->clinic->booking_type=='both') ? 1 : 0;
                        return $data;
                    }
                    return Utility::apiError('201', 'invalid_param');
                }elseif(yii::$app->user->identity->user_role=='nurse'){
                    $nurseClinic = NurseClinics::find()->byNurse(yii::$app->user->id)->one();
                    if(!empty($nurseClinic)){
                        $data = [];
                        $data['normal'] = ($nurseClinic->clinic->booking_type=='normal' || $nurseClinic->clinic->booking_type=='both') ? 1 : 0;
                        $data['urgentcare'] = ($nurseClinic->clinic->booking_type=='cart' || $nurseClinic->clinic->booking_type=='both') ? 1 : 0;
                        $data['both'] = ($nurseClinic->clinic->booking_type=='both') ? 1 : 0;
                        return $data;
                    }
                }
                return Utility::apiError('403', 'invalid_user_access');
            }
            
            
        }
        