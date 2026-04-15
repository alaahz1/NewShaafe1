<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use api\components\Utility;

class PatientInsurance extends base\PatientInsurance {

    public function rules() {
        return [
            [['company_name', 'subscriber_id', 'subscriber_relationship'], 'required', 'on' => 'createInsurance'],
//            [['subscriber_id'], 'existSubscriberIdCmd', 'message' => 'This subscriber Id has already been taken.', 'on' => 'createInsurance'], // added
            // [['social_security_number'], 'unique', 'message' => 'This social security number has already been taken.', 'on' => 'createInsurance'], // added
            [['patient_id'], 'integer'],
            [['created_at','social_security_number'], 'safe'],
            [['company_name', 'subscriber_id', 'subscriber_relationship'], 'string', 'max' => 50],
            // [['social_security_number'], 'string', 'max' => 9],
            [['company_name', 'subscriber_id', 'subscriber_relationship'], 'required', 'on' => 'updateInsurance'], // added
//            ['subscriber_id', 'existSubscriberId', 'message' => 'This subscriber Id has already been taken.', 'on' => 'updateInsurance'], // added
            // ['social_security_number', 'existSocialSecurityNumber', 'message' => 'This social security number has already been taken.', 'on' => 'updateInsurance'], // added
            [['subscriber_id'], 'required', 'on' => 'createInsuranceCsv'], // added
//            ['subscriber_id', 'existSubscriberIdCmd', 'message' => 'This subscriber Id has already been taken.', 'on' => 'createInsuranceCsv'], // added
           
        ];
    }

    public function behaviors() {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'value' => new \yii\db\Expression("'" . date('Y-m-d H:i:s') . "'"),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at'],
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

    /**
     * @return mixed
     * @descA this function is used to return extra field with 
     */
    public function fields() {
        $fields1 = parent::fields();

        $fields = [
            'local_subscriber_relationship' => function ($model) {
                $language = Utility::getLanguage(\Yii::$app->language);
                if (!empty($language)) {
                    $params['language_id'] = $language->id;
                }else{
                    $params['language_id'] = 1;
                }
                $params['relation'] = $model->subscriber_relationship;
                $relationship =  \common\models\eloquent\SubscriberRelation::queryOneRelation($params);

                return !empty($relationship)?$relationship['locale_relation']:NULL;
            }
        ];

        return ArrayHelper::merge($fields1, $fields);
    }


    public static function find() {
        return new query\PatientInsuranceQuery(get_called_class());
    }

    /*
     * This function gets called two times
     * 1. when patients insurance details are saved first time at the time of creating patient
     * in user model function setPatientData->PatientInsurance::saveInsurance
     * 2. second time when patient profile is updated  
     * in this class updateInsurance function ,see below 
     */

    public static function saveInsurance($user_id, $post) {
        $model = new PatientInsurance();
        $model->scenario = 'createInsurance';
        $model->patient_id = $user_id;
        if ($model->load($post, '')) {
                if($model->validate()){

                    $key = yii::$app->params['encrypt_key'];
                    $model->company_name = new \yii\db\Expression('AES_ENCRYPT("'.$model->company_name.'","'.$key.'")');
                    $model->subscriber_id = new \yii\db\Expression('AES_ENCRYPT("'.$model->subscriber_id.'","'.$key.'")');
                    $model->subscriber_relationship = new \yii\db\Expression('AES_ENCRYPT("'.$model->subscriber_relationship.'","'.$key.'")');
                    // $model->social_security_number = new \yii\db\Expression('AES_ENCRYPT("'.$model->social_security_number.'","'.$key.'")');
                    if ($model->save(false)) {
                        return true;
                    } else {
                        return $model;
                    }
                }else{
                    return $model;
                }
            
        } else {
            return $model;
        }
    }

    /*
     * This function gets called in User class (common/models/user ) 
     * in function updatePatient PatientInsurance::updateInsurance
     */

    public static function updateInsurance($patient_id, $post) {

        if(isset($post['is_insurence'])){
            #delete if is_insurence is no
            if ($post['is_insurence'] == 'no') {
                self::deleteAll(['patient_id' => $patient_id]);
                return true;
            } else {
                $insurance = self::findInsuranceByAttr(['patient_id' => $patient_id]);
                if (!empty($insurance)) {
                    $insurance->scenario = 'updateInsurance'; // added when update
                    $insurance->patient_id = $patient_id;
                    $insurance->load($post, '');

                    if($insurance->validate()){

                        $key = yii::$app->params['encrypt_key'];
                        $insurance->company_name = new \yii\db\Expression('AES_ENCRYPT("'.$insurance->company_name.'","'.$key.'")');
                        $insurance->subscriber_id = new \yii\db\Expression('AES_ENCRYPT("'.$insurance->subscriber_id.'","'.$key.'")');
                        $insurance->subscriber_relationship = new \yii\db\Expression('AES_ENCRYPT("'.$insurance->subscriber_relationship.'","'.$key.'")');
                        // $insurance->social_security_number = new \yii\db\Expression('AES_ENCRYPT("'.$insurance->social_security_number.'","'.$key.'")');

                        if ($insurance->save(false)) { 
                            return true;
                        } else {
                            return $insurance;
                        }
                    }else{
                        return $insurance;
                    }
                } else {
                    if (isset($post['subscriber_id']) || isset($post['company_name']) || isset($post['subscriber_relationship']) || isset($post['social_security_number'])) {
                        return self::saveInsurance($patient_id, $post);
                    }
                }
            }
        }
    }

    public static function findInsuranceByAttr($attr) {
        return self::find()->where($attr)->one();
    }

    public static function checkInsurance($post) {

        if (isset($post['id'])) {
            $patient = Patient::find()->where(['user_id' => $post['id']])->one();
        } else if (isset($post['userId'])) {
            $patient = Patient::find()->where(['user_id' => $post['userId']])->one();
        }
        if (!empty($post['subscriber_id'])) {
            if (!empty($patient)) {
                $patientData = self::find()->where('subscriber_id =:subscriber_id  and patient_id!=:patient_id', ['subscriber_id' => $post['subscriber_id'], 'patient_id' => $patient->id])->all();
            } else {

                $patientData = self::find()->where('subscriber_id =:subscriber_id ', ['subscriber_id' => $post['subscriber_id']])->all();
            }
            $exist = (count($patientData)) ? true : false;
            return $exist;
        }
    }

    public static function checkSocialSecurityOld($post) {
        if (isset($post['id'])) {
            $patient = Patient::find()->where(['user_id' => $post['id']])->one();
        } else if (isset($post['userId'])) {
            $patient = Patient::find()->where(['user_id' => $post['userId']])->one();
        }
        if (!empty($post['social_security_number'])) {
            if (!empty($patient)) {
                $patientData = self::find()->where('social_security_number =:social_security_number  and patient_id!=:patient_id', ['social_security_number' => $post['social_security_number'], 'patient_id' => $patient->id])->all();
            } else {
                $patientData = self::find()->where('social_security_number =:social_security_number ', ['social_security_number' => $post['social_security_number']])->all();
            }
            $exist = (count($patientData)) ? true : false;
            return $exist;
        }
    }

    public static function checkSocialSecurity($post) {
        if (isset($post['id'])) {
            $patient = Patient::find()->where(['user_id' => $post['id']])->one();
        } else if (isset($post['userId'])) {
            $patient = Patient::find()->where(['user_id' => $post['userId']])->one();
        }
        if (!empty($post['social_security_number'])) {
            $query = self::find()->customSelect()->byFilterHavingSSN($post['social_security_number']);
            if (!empty($patient)) {
                    $query->where('patient_id!=:patient_id', ['patient_id' => $patient->id]);
            } 

            $patientData = $query->all();
            $exist = (count($patientData)) ? true : false;
            return $exist;
        }
    }

    /*
     * Subscriber Id exist or not 
     */

    public function existSubscriberId($attribute, $params) {
        $subscriberId = $this->subscriber_id;

        $model = self::find()->customSelect()
                ->where('patient_id != :patient_id', ['patient_id' => $this->patient_id])
                ->byFilterHavingSubscriberId($subscriberId)
                ->all();
        if (!empty($model)) {
            return $this->addError('subscriber_id', 'This subscriber Id has already been taken.');
        } else {
            return true;
        }
    }

    public function existSubscriberIdCmd($attribute, $params) {
        $subscriberId = $this->subscriber_id;
        
        $model = self::find()->customSelect()
                ->byFilterHavingSubscriberId($subscriberId)
                ->all();
        if (!empty($model)) {
            return $this->addError('subscriber_id', 'This subscriber Id has already been taken.');
        } else {
            return true;
        }
    }

    /*
     * Social security number exist or not 
     */

    public function existSocialSecurityNumber($attribute, $params) {
        $socialSecurityNumber = $this->social_security_number;
        $user_id = Yii::$app->user->id;

        $model = self::find()->where('patient_id != :patient_id and social_security_number = :social_security_number', ['patient_id' => $this->patient_id, 'social_security_number' => $socialSecurityNumber])->all();
        if (!empty($model)) {
            return $this->addError('social_security_number', 'This social security number has already been taken.');
        } else {
            return true;
        }
    }

}
