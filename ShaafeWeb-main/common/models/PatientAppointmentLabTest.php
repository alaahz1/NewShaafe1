<?php

namespace common\models;

use Yii;
use api\components\Utility;
use yii\data\ActiveDataProvider;

class PatientAppointmentLabTest extends base\PatientAppointmentLabTest {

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
            [['appointment_id', 'lab_test_id'], 'integer'],
            [['other', 'created_at',], 'safe'],
        ];
    }

    public function fields() {

        $fields1 = parent::fields();
        $fields = [
            'lab_test' => function ($model) {
                $labTest = $model->labTest;
                return $labTest;
            },
        ];
        return \yii\helpers\ArrayHelper::merge($fields1, $fields);
    }

    public static function find() {
        return new query\PatientAppointmentLabTestQuery(get_called_class());
    }

    /**
     * Add lab test for patient as per appointment
     * @param type $post
     * @return boolean
     */
    public static function addLabTest($post) {
        if (isset($post['labTest']) && !empty($post['labTest'])) {
            foreach ($post['labTest'] as $value) {
                $model = New PatientAppointmentLabTest();
                $model->appointment_id = $post['appointment_id'];
                $model->lab_test_id = $value;
                $model->save();
            }
        }
        if (isset($post['other_lab_test']) && !empty($post['other_lab_test'])) {
            $model = New PatientAppointmentLabTest();
            $model->appointment_id = $post['appointment_id'];
            $model->other = $post['other_lab_test'];
            $model->save();
        }
        return true;
    }
    /**
     * Get patient lab test by appointment
     * @param type $data
     * @return ActiveDataProvider
     */
    public static function getPatientLabTest($data) {
        $pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
        $patient = Patient::find()->byUserId(\yii::$app->user->id)->one();
        $query = PatientAppointment::find()->where(['patient_id' => $patient->id])
                ->Join('JOIN','patient_appointment_lab_test', 'patient_appointment.id = patient_appointment_lab_test.appointment_id')->groupBy('patient_appointment.id')->orderBy('patient_appointment.id DESC');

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
                $data['lab_test'] = PatientAppointmentLabTest::find()->where(['appointment_id' => $value->id])->all();
                $data['doctor'] = Doctor::find()->where(['id' => $value->doctor_id])->one();
                $data['clinic'] = Clinic::find()->where(['id' => $value->clinic_id])->one();
                $mainArray[] = $data;
            }
        }
        $dataProvider->setModels($mainArray);
        return $dataProvider;
    }
    /**
     * Get patient loab test detail
     * @param type $id
     * @return type
     */
    public static function getLabTestDetail($id) {
        $appointment = PatientAppointment::find()->where(['id' => $id])->one();
        if (!empty($appointment)) {
            $mainArray = [];
            $clinic = Clinic::find()->where(['id' => $appointment->clinic_id])->one();
            $mainArray['appointment'] = $appointment;
            $mainArray['doctor'] = Doctor::find()->where(['id' => $appointment->doctor_id])->one();
            $mainArray['clinic'] = $clinic;
            $mainArray['clinic_address'] = $clinic->user->userAddresses;
            $mainArray['lab_test'] = PatientAppointmentLabTest::find()->where(['appointment_id' => $appointment->id])->all();
            return $mainArray;
        }
        return Utility::apiError('201', 'invalid_params');
    }

}
