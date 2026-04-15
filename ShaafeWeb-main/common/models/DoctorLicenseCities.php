<?php

namespace common\models;

use Yii;
use common\models\query\DoctorLicenseCitiesQuery;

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
class DoctorLicenseCities extends base\DoctorLicenseCities {

    /**
     * @inheritdoc
     * @return DoctorLicenseQuery the active query used by this AR class.
     */
    public static function find() {
        return new DoctorLicenseCitiesQuery(get_called_class());
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['doctor_license_id', 'city_id'], 'integer'],
            [['created_at'], 'safe'],
            [['doctor_license_id'], 'exist', 'skipOnError' => true, 'targetClass' => DoctorLicense::className(), 'targetAttribute' => ['doctor_license_id' => 'id']],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => Cities::className(), 'targetAttribute' => ['city_id' => 'id']],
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
            'doctor_license_id' => 'Doctor License ID',
            'city_id' => 'City ID',
            'created_at' => 'Created At',
        ];
    }

    public function fields() {

        $fields1 = parent::fields();
        $fields = [
            'city_id' => function($model) {
                return $model->city;
            }
        ];
        return \yii\helpers\ArrayHelper::merge($fields1, $fields);
    }

    public static function updateLicenseCities($licenseId, $cities) {
        $cities = explode(',', $cities);
        DoctorLicenseCities::removeLicenseByAttr(['doctor_license_id' => $licenseId]);

        if (!empty($cities)) {
            foreach ($cities as $city) {
                $isCity = Cities::find()->where(['id' => $city])->one();
                if (!empty($isCity)) {
                    $model = new DoctorLicenseCities();
                    $model->doctor_license_id = $licenseId;
                    $model->city_id = $city;
                    $model->save(false);
                }
            }
            return true;
        }
    }

    public static function removeLicenseByAttr($attr) {
        $license = DoctorLicenseCities::deleteAll($attr);
        return 1;
    }

}
