<?php

namespace common\models;

use Yii;
use api\components\Utility;
use yii\data\ActiveDataProvider;

class PatientAppointmentRadiology extends base\PatientAppointmentRadiology {

    public function behaviors() {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'value' => Utility::getCurrentTimeZone('UTC'),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at'],
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['appointment_id', 'radiology_id'], 'integer'],
            [['other'], 'safe'],
        ];
    }

    public function fields() {
        $fields1 = parent::fields();
        $fields = [
            'radiology' => function ($model) {
                $radiology = $model->radiology;
                if (\Yii::$app->language) {
                    $language = Utility::getLanguage(\Yii::$app->language);
                    $languageId= !empty($language) ? $language->id : 1;                   
                    if (!empty($languageId)) {
                        $radiologyByLang = RadiologyLanguage::find()->byLanguage($languageId)->byRadiologyId($radiology['id'])->one();
                        if (!empty($radiologyByLang)) {
                            $radiology = $radiologyByLang;
                        }
                    }
                }
                
                return $radiology;
            },
        ];
        return \yii\helpers\ArrayHelper::merge($fields1, $fields);
    }

    public static function find() {
        return new query\PatientAppointmentRadiologyQuery(get_called_class());
    }
    /**
     * Add radiology for for patient appointment
     * @param type $post
     * @return boolean
     */
    public static function addRadiology($post) {
        if (isset($post['radiology']) && !empty($post['radiology'])) {
            foreach ($post['radiology'] as $value) {
                $model = New PatientAppointmentRadiology();
                $model->appointment_id = $post['appointment_id'];
                $model->radiology_id = $value;
                $model->save();
            }
        }
        if (isset($post['other_radiology']) && !empty($post['other_radiology'])) {
            $model = New PatientAppointmentRadiology();
            $model->appointment_id = $post['appointment_id'];
            $model->other = $post['other_radiology'];
            $model->save();
        }
        return true;
    }
    /**
     * Get patient radiology detail
     * @param type $data
     * @return ActiveDataProvider
     */
    public static function getPatientRadiology($data){
        $pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
        $patient = Patient::find()->byUserId(\yii::$app->user->id)->one();         
        $query = PatientAppointment::find()->where(['patient_id'=>$patient->id])
         ->Join('JOIN','patient_appointment_radiology', 'patient_appointment.id = patient_appointment_radiology.appointment_id')->groupBy('patient_appointment.id')->orderBy('patient_appointment.id DESC');
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $pageSize,
            ],             
        ]);
        $mainArray = [];
        if(!empty($dataProvider)){
            foreach ($dataProvider->getModels() as $key => $value) {
                $data = [];
                $data['appointment'] = $value;
                $data['radiology'] = PatientAppointmentRadiology::find()->where(['appointment_id'=>$value->id])->all();
                $data['doctor'] = Doctor::find()->where(['id'=>$value->doctor_id])->one();
                $data['clinic'] = Clinic::find()->where(['id' => $value->clinic_id])->one();
                $mainArray[]= $data;
            }
        }
        $dataProvider->setModels($mainArray);
        return $dataProvider;
    }
    /**
     * Get radiology detail
     * @param type $id
     * @return type
     */
    public static function getRadiologyDetail($id) {
        $appointment = PatientAppointment::find()->where(['id' => $id])->one();
        if (!empty($appointment)) {
            $mainArray = [];
            $clinic = Clinic::find()->where(['id' => $appointment->clinic_id])->one();
            $mainArray['appointment'] = $appointment;
            $mainArray['doctor'] = Doctor::find()->where(['id' => $appointment->doctor_id])->one();
            $mainArray['clinic'] = $clinic;
            $mainArray['clinic_address'] = $clinic->user->userAddresses;
            $mainArray['radiology'] = PatientAppointmentRadiology::find()->where(['appointment_id' => $appointment->id])->all();
            return $mainArray;
        }
        return Utility::apiError('201', 'invalid_params');
    }

}
