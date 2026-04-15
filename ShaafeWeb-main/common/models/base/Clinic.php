<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "clinic".
 *
 * @property integer $id
 * @property string $clinic_id
 * @property integer $user_id
 * @property string $clinic_name
 * @property integer $contact_name
 * @property integer $number_of_doctors
 * @property string $logo
 * @property string $created_at
 * @property string $updated_at
 *
 * @property User $user
 * @property DoctorClinics[] $doctorClinics
 */
class Clinic extends \yii\db\ActiveRecord {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'clinic';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['user_id', 'contact_name', 'number_of_doctors', 'logo', 'created_at', 'clinic_id'], 'required'],
            [['user_id', 'number_of_doctors'], 'integer'],
            [['created_at', 'updated_at', 'clinic_key','emr_link','emr_list_id','booking_type','add_cart','number_of_cart','eazyscripts'], 'safe'],
            [['clinic_name', 'clinic_id'], 'string', 'max' => 50],
            ['logo', 'image', 'extensions' => 'jpg, jpeg, gif, png', 'checkExtensionByMimeType' => false, 'on' => ['insert', 'update']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'clinic_id' => 'Clinic ID',
            'user_id' => 'User ID',
            'clinic_name' => 'Clinic Name',
            'contact_name' => 'Contact Name',
            'number_of_doctors' => 'Number Of Doctors',
            'logo' => 'Logo',
            'number_of_cart' => 'Number Of Cart',
            'booking_type' => 'Booking Type',
            'add_cart' => 'Add Cart',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'emr_list_id' => 'Emr List Id',
        ];
    }
    
    /**
     * @inheritdoc
     */
    public static function find() {
        return new \common\models\query\ClinicQuery(get_called_class());
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser() {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSurvey() {
        return $this->hasOne(Survey::className(), ['clinic_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctorClinics() {
        return $this->hasMany(DoctorClinics::className(), ['clinic_id' => 'id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClinicAdmin() {
        return $this->hasMany(ClinicAdmin::className(), ['clinic_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClinicTool() {
        return $this->hasMany(ClinicTools::className(), ['clinic_id' => 'id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmrList() {
        return $this->hasOne(EmrList::className(), ['id' => 'emr_list_id']);
    }




}
