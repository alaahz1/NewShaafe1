<?php

namespace common\models;

use Yii;
use yii\data\ArrayDataProvider;
use yii\base\ErrorException;
use common\models\DoctorClinics;

/**
 * This is the model class for table "doctor_clinics".
 *
 * @property integer $id
 * @property integer $doctor_id
 * @property integer $clinic_id
 * @property string $status
 * @property string $created_at
 *
 * @property Doctor $doctor
 * @property Clinic $clinic
 */
class DoctorClinics extends \yii\db\ActiveRecord {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'doctor_clinics';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['doctor_id', 'clinic_id'], 'integer'],
            [['status'], 'string'],
            [['created_at'], 'safe'],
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
            'clinic_id' => 'Clinic ID',
            'status' => 'Status',
            'created_at' => 'Created At',
        ];
    }

    public static function find() {
        return new query\DoctorClinicsQuery(get_called_class());
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctor() {
        return $this->hasOne(Doctor::className(), ['id' => 'doctor_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClinic() {
        return $this->hasOne(Clinic::className(), ['id' => 'clinic_id']);
    }

    public static function removeDrClinicsByAttr($doctorId, $clinicId) {
        if (yii::$app->user->identity->user_role == 'clinic') {
            $delete = self::find()->where(['doctor_id' => $doctorId, 'clinic_id' => $clinicId])->one();
            $delete->delete();
        } else {
            $delete = self::deleteAll(['doctor_id' => $doctorId]);
        }
        return 1;
    }

    public function getClinicList($data=array()) {
        if(isset($data['doctor_id']) && $data['doctor_id'] != ''){
            $doctor_id = $data['doctor_id'];
            $doctor = Doctor::find()->byId($doctor_id)->one();
        }else{        
            $user_id = yii::$app->user->id;
            $doctor = Doctor::find()->byUserId($user_id)->one();
        }
        
        $list = self::find()->findByDoctorId($doctor->id)->byStatus('active')->all();

        $data = array();
        foreach ($list as $val) {
            $row['clinic'] = $val->clinic;
            $row['active_days'] = DoctorSchedule::getActiveDays($doctor->id, $val->clinic['id']);
            if($val->clinic->user->status == 'active'){
                $data[] = $row;
            }
        }
        return $data;
    }
    
    public function getClinicListApi($data=array()) {
        if(isset($data['doctor_id']) && $data['doctor_id'] != ''){
            $doctor_id = $data['doctor_id'];
            $doctor = Doctor::find()->byId($doctor_id)->one();
        }else{        
            $user_id = yii::$app->user->id;
            $doctor = Doctor::find()->byUserId($user_id)->one();
        }
        
        $list = self::find()->findByDoctorId($doctor->id)->byStatus('active')->all();

        $data = array();
        foreach ($list as $val) { 
            $clinic = $val->clinic;
            $dtl =array();
            $dtl['id'] = $clinic['id'];
//            $dtl['clinic_id'] = $clinic['clinic_id'];
            $dtl['clinic_name'] = $clinic['clinic_name'];
            $dtl['logo'] = \api\components\Utility::checkLogoImageExist($clinic['logo'], 'logo/thumb');
            $data[] = $dtl;
        }
        if($doctor->scheduler_controlled == 0){
            $is_schedule_editable = 'Yes';
        }else{
            $is_schedule_editable = 'No';
        }
        return array("items"=>$data,"is_schedule_editable"=>$is_schedule_editable);
    }
    
    /**
     * Fun() will use to get doctors specialities that asscociate with same clinic
     * @param type $data {clinic id}
     * @return speciaties array 
     */
    public static function doctorsSpeciality($data) {
        
        // Find all doctors of clinic
        $doctors = self::findAll(['clinic_id' => $data['id'], 'status' => 'active']);
        $specialities = []; // make array for store doctors speciality 
        $mainArray = []; // main array for store all specialties of doctors 
        if (!empty($doctors)) {
            foreach ($doctors as $key => $doctor) {
                $license = DoctorLicense::find()->select('state_id')->where(['doctor_id' => $doctor->doctor_id])->andWhere('expiration_date >= :currentdate', ['currentdate' => date('Y-m-d')])->all();
                
                if(!empty($license)){
                // Get all doctors specialities with asscociated clinic 
                $specialities[] = DoctorSpeciality::find()->select('speciality_id')->where(['doctor_id' => $doctor->doctor_id])->all();
                }
            }
            
            if (!empty($specialities)) {
                // find specialities name with specialitiy id
                $doctorSpecialities = []; // array for store all specialties values
                foreach ($specialities as $key => $speciality) {
                   // $doctorSpecialities = []; // array for store all specialties values                   
                    foreach ($speciality as $doctorSpeciality) {
                        // This loop will work on objects of array 
                         $doctorSpecialities [] = $doctorSpeciality->speciality_id ;
                       // $doctorSpecialities [] = Speciality::find()->where(['id' => $doctorSpeciality->speciality_id])->one();
                    }
                    //$mainArray [] = $doctorSpecialities; // asign array in main array
                }   
                 $uniqueArray = array_unique($doctorSpecialities);
                 return $doctorSpeciality = Speciality::find()->where(['in', 'id', $uniqueArray])->orderBy('name ASC')->all();
            }
        }
        return false;
    }
    
    /**
     * Fun() will use to get doctors medical license state that asscociate with same clinic
     * @param type $data {clinic id}
     * @return state array 
     */
    public static function doctorsLicenseStates($data) {
        
        // Find all doctors of clinic
        $doctors = self::findAll(['clinic_id' => $data['id'], 'status' => 'active']);
        $states = []; 
        $mainArray = []; 
        if (!empty($doctors)) {
            foreach ($doctors as $key => $doctor) {
                $states[] = DoctorLicense::find()->select('state_id')->where(['doctor_id' => $doctor->doctor_id])->andWhere('expiration_date >= :currentdate', ['currentdate' => date('Y-m-d')])->all();
            }
            if (!empty($states)) {
                foreach ($states as $key => $state) {
                    $doctorStates = []; 
                    foreach ($state as $doctorState) {
                        if(isset($data['country_id']) && $data['country_id'] != ''){
                            $doctorStates [] = State::find()->where(['id' => $doctorState->state_id])->andWhere('country_id = :country_id', ['country_id' => $data['country_id']])->one();
                        }else{
                            $doctorStates [] = State::find()->where(['id' => $doctorState->state_id])->one();
                        }
                    }
                    $mainArray [] = $doctorStates; 
                }
            }
            // below code to remove duplicate entries in array
            $valuesArray = [];
            $uniqArray = [];
            
            foreach ($mainArray as $explodArray) {
                foreach ($explodArray as $object) {
                    if (!in_array($object['id'], $valuesArray)) { // check value is not in array if no than push in array
                        $valuesArray[] = $object['id'];
                        $uniqArray[] = $object;
                    }
                }
            }
            $sortData = self::sortArray($uniqArray, 'state_name');    
            $newarray=array();
            foreach($sortData as $dt){
                if(isset($dt->id)){
                    $newarray[] = $dt;
                }
            };
            
            return $newarray; // return doctors medical lincense states array with uniq entries
            
        }
        return array();
    }
    /**
     * @author Sudhir Pandey <sudhirp@neuronsolutions.com>
     * Fun() will use to get doctors medical license state that asscociate with same clinic
     * @param type $data {clinic id}
     * @return state array 
     * @update Amir Ansari <amira@neuronsolutions.com> Dec 25, 2017
     */
    public static function doctorsLicenseCountry($data) {
        # Find all doctors of clinic
        $doctors = self::findAll(['clinic_id' => $data['id'], 'status' => 'active']);
        $country = []; 
        $mainArray = []; 
        if (!empty($doctors)) {
            foreach ($doctors as $key => $doctor) {
                $country[] = DoctorLicense::find()->select('country_id')->where(['doctor_id' => $doctor->doctor_id])->andWhere('expiration_date >= :currentdate', ['currentdate' => date('Y-m-d')])->all();
            }
            if (!empty($country)) {
                foreach ($country as $key => $cnt) {
                    $doctorStates = []; 
                    foreach ($cnt as $doctorState) {
                        $doctorStates [] = base\Country::find()->where(['country_id' => $doctorState->country_id])->one();
                    }
                    $mainArray [] = $doctorStates; 
                }
            }
            # below code to remove duplicate entries in array
            $valuesArray = [];
            $uniqArray = [];
            foreach ($mainArray as $explodArray) {
                foreach ($explodArray as $object) {
                   $objValue = array();
                    if (!in_array($object['country_id'], $valuesArray)) { // check value is not in array if no than push in array
                        $valuesArray[] = $object['country_id'];
                        $objValue['country_id']=$object['country_id'];
                        $objValue['country_name']=$object['country_name'];
                        $objValue['status']=$object['status'];
                        # check $object->states is set or not before count it - Dec 25, 2017
                        $objValue['isStateAvailable'] = isset($object->states) && count($object->states)>0 ? 1 : 0;
                        $uniqArray[] = $objValue;
                    }
                }
            }
            $sortData = self::sortArray($uniqArray, 'country_name');    
            $newarray=array();
            foreach($sortData as $dt){
              if(isset($dt['country_id'])){  
                $newarray[] = $dt;
              }
            };
            return $newarray; # return doctors medical lincense states array with uniq entries
        }
        return false;
    }
    
    /**
    * Sorting array of associative arrays - multiple row sorting using a closure.
    * See also: http://the-art-of-web.com/php/sortarray/
    *
    * @param array $data input-array
    * @param string|array $fields array-keys
    * @license Public Domain
    * @return array
    */
   public static function sortArray( $data, $field ) {
       $field = (array) $field;
       uasort( $data, function($a, $b) use($field) {
           $retval = 0;
           foreach( $field as $fieldname ) {
               if( $retval == 0 ) $retval = strnatcmp( $a[$fieldname], $b[$fieldname] );
           }
           return $retval;
       } );
       return $data;
   }

   /**
    * get clinic list via doctor's id ------------------- // 17-apr-2017-amir
    * @param $doctor_id
    * @return $list 
    */
   public static function getDoctorsClinicList($doctor_id) {
        try{
            $list = self::find()->findByDoctorId($doctor_id)->all();
            return $list;
        }
        catch(ErrorException $e){
            return false;
        }
    }


    /**
    * get last clinic via doctor's id ------------------- // 23-may-2017-amir
    * @param $doctor_id
    * @return $clinic 
    */
   public static function getDoctorsLastClinic($doctor_id) {
        try{
            $clinic = self::find()->findByDoctorId($doctor_id)->orderBy('id DESC')->one();
            return $clinic;
        }
        catch(ErrorException $e){
            return false;
        }
    }


    public static function deleteDoctorclinic($doctorId, $clinicId) {
        if (yii::$app->user->identity->user_role == 'clinic') {
            DoctorClinics::updateAll(['status' => 'deleted'], ['doctor_id' => $doctorId, 'clinic_id' => $clinicId]);
        } else {
            DoctorClinics::updateAll(['status' => 'deleted'], ['doctor_id' => $doctorId]);
            
        }
        return 1;
    }



}
