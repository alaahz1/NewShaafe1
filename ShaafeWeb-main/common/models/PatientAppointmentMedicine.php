<?php

namespace common\models;

use Yii;
use api\components\Utility;
use yii\data\ActiveDataProvider;

class PatientAppointmentMedicine extends base\PatientAppointmentMedicine {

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
            [['appointment_id'], 'integer'],
            [['name', 'dose', 'form', 'created_at', 'route', 'frequency', 'dispense', 'validity', 'refill'], 'safe'],
        ];
    }

    public static function find() {
        return new query\PatientAppointmentMedicineQuery(get_called_class());
    }
    /**
     * Add Medicine for patient
     * @param type $post
     * @return boolean
     */
    public static function addMedicine($post) {
        if (isset($post['medicine']) && !empty($post['medicine'])) {
            foreach ($post['medicine'] as $value) {
                $model = New PatientAppointmentMedicine();
                $model->appointment_id = $post['appointment_id'];
                $medicine = '';
                if (isset($value['medicine']) && !empty($value['medicine'])) {
                    $medicine = $value['medicine'];
                } else if (isset($value['name']) && !empty($value['name'])) {
                    $medicine = $value['name'];
                }
                if (!empty($medicine)) {
                    $model->name = $medicine;
                    $model->dose = !empty($value['dose']) ? $value['dose'] : '';
                    $model->form = !empty($value['form']) ? $value['form'] : '';
                    $model->route = !empty($value['route']) ? $value['route'] : '';
                    $model->frequency = !empty($value['frequency']) ? $value['frequency'] : '';
                    $model->dispense = !empty($value['dispense']) ? $value['dispense'] : '';
                    $model->validity = !empty($value['validity']) ? $value['validity'] : '';
                    $model->refill = !empty($value['validity']) ? $value['refill'] : '';
                    $model->save();
                }
            }
            return true;
        }
    }
    /**
     * Get the prescription for patient 
     * @param type $data
     * @return ActiveDataProvider
     */
    public static function getPatientPrescription($data) {
        $pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
        $patient = Patient::find()->byUserId(\yii::$app->user->id)->one();
        $query = PatientAppointment::find()->where(['patient_id' => $patient->id])
                ->Join('JOIN','patient_appointment_medicine', 'patient_appointment.id = patient_appointment_medicine.appointment_id')->groupBy('patient_appointment.id')->orderBy('patient_appointment.id DESC');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $pageSize,
            ],
        ]);
        $mainArray = [];
        if (!empty($dataProvider)) {
            foreach ($dataProvider->getModels() as $key => $value) {
                $data = []; 
                $data['appointment'] = $value;
                $data['medicine'] = $value->patientAppointmentMedicine;
                $data['doctor'] = Doctor::find()->where(['id' => $value->doctor_id])->one();
                $data['clinic'] = Clinic::find()->where(['id' => $value->clinic_id])->one();

                $mainArray[] = $data;
            }
        }
        $dataProvider->setModels($mainArray);
        return $dataProvider;
    }
    
    /**
     * Get Patient prescription detail
     * @param type $id
     * @return type
     */
    public static function getPatientPrescriptionDetail($id) {
        $appointment = PatientAppointment::find()->byId($id)->one();
        if (!empty($appointment)) {
            $mainArray = [];
            $clinic = Clinic::find()->where(['id' => $appointment->clinic_id])->one();
            $mainArray['appointment'] = $appointment;
            $mainArray['doctor'] = Doctor::find()->where(['id' => $appointment->doctor_id])->one();
            $mainArray['clinic'] = $clinic;
            $mainArray['medicine'] = PatientAppointmentMedicine::find()->where(['appointment_id' => $appointment->id])->all();
            return $mainArray;
        }
        return Utility::apiError('201', 'invalid_params');
    }

}
