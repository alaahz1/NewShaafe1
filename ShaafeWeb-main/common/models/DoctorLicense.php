<?php

namespace common\models;

use Yii;
use common\models\query\DoctorLicenseQuery;
use common\models\DoctorLicenseCities;

/**
 * This is the model class for table "doctor_license".
 *
 * @property integer $id
 * @property integer $doctor_id
 * @property integer $state_id
 * @property string $expiration_date
 * @property string $status
 * @property string $created_at
 *
 * @property Doctor $doctor
 * @property State $state
 */
class DoctorLicense extends base\DoctorLicense {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'doctor_license';
    }

    /**
     * @inheritdoc
     * @return DoctorLicenseQuery the active query used by this AR class.
     */
    public static function find() {
        return new DoctorLicenseQuery(get_called_class());
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['doctor_id', 'country_id'], 'integer'],
            [['status'], 'string'],
            [['created_at', 'state_id','medical_license_number'], 'safe'],
            [['expiration_date'], 'string', 'max' => 10],
            [['doctor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Doctor::className(), 'targetAttribute' => ['doctor_id' => 'id']],
//            [['state_id'], 'exist', 'skipOnError' => true, 'targetClass' => State::className(), 'targetAttribute' => ['state_id' => 'id']],
        ];
    }

    public function behaviors() {
        return [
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
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'doctor_id' => 'Doctor ID',
            'state_id' => 'State ID',
            'country_id' => 'Country ID',
            'expiration_date' => 'Expiration Date',
            'status' => 'Status',
            'medical_license_number' => 'Medical License Number',
            'created_at' => 'Created At',
        ];
    }
    
     
    public static function updateLicense($doctor_id, $post) {
        DoctorLicense::removeLicenseByAttr(['doctor_id' => $doctor_id]);
        if (!empty($post)) {
            foreach ($post as $license) {
                $model = new DoctorLicense();
                $model->doctor_id = $doctor_id;
                $model->country_id = $license['country_id'];
                $model->state_id = $license['state_id'];
                $model->expiration_date = $license['expiration_date'];
                $model->medical_license_number = $license['medical_license_number'];
                if($model->save(false)){
                    DoctorLicenseCities::updateLicenseCities($model->id,$license['medical_license_city']);
                }
            }
            return true;
        }
        
    }

    public static function removeLicenseByAttr($attr) {
        $license = DoctorLicense::deleteAll($attr);
        return 1;
    }

}
