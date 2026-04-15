<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
//use \common\models\User;
use api\components\Utility;
use common\models\ClinicReasonOfVisit;
use common\models\ReasonOfVisit;
use common\models\Clinic;


class ClinicReasonsOfVisit extends ClinicReasonOfVisit {

    public function extraFields() {
        $fields = parent::extraFields();
        $fields = [
            'reason' => function ($model) {
            
                $reason = $model->reason;
                if (!empty($model->reasonOfVisit->reason)) {
                        if (isset(\Yii::$app->language)) {
                        $language = Utility::getLanguage(\Yii::$app->language);
                        if (!empty($language)) {
                            $reasonByLang = \common\models\ReasonOfVisitLanguage::find()->byLanguageId($language->id)->byReasonId($model->reason_of_visit_id)->one();
                            if (!empty($reasonByLang)) {
                                $reason = $reasonByLang->reason;
                            }
                        }
                    }
                }
                return $reason;
            
//                return !empty($model->reasonOfVisit->reason) ? $model->reasonOfVisit->reason : $model->reason;
            }
        ];
        return $fields;
    }

        public static function createClinicReasons($data) {
            
        if (!empty($data)) {
            $userId = Yii::$app->user->id;
            $clinicId = Clinic::find()->where(['user_id' => $userId])->one();
            if (!empty($clinicId)) {
                $alreadyExists = ClinicReasonOfVisit::find()->where('clinic_id = :clinic_id', [':clinic_id' => $clinicId->id])->all();
                if (!empty($alreadyExists)) {
                    foreach($alreadyExists as $value){
                        if($value->reason_of_visit_id){
                            $value->delete();
                        }
                    }
                }
                if (!empty($data['reason_of_visit_id'])) {
                    //$reasonIds = explode(',', $data['reason_of_visit_id']);
                    $reasonIds = $data['reason_of_visit_id'];
                    $idsCount = count($reasonIds);
                    for ($i = 0; $i < $idsCount; $i++) {
                        if (!empty($reasonIds[$i])) {
                            $model = new ClinicReasonOfVisit();
                            $model->clinic_id = $clinicId->id;
                            $model->reason_of_visit_id = $reasonIds[$i];
                            $model->reason = '';
                            $model->save(false);
                        }
                    }
                }
                if (!empty($data['reason'])) {
                    $model = new ClinicReasonOfVisit();
                     $model->clinic_id = $clinicId->id;
                    $model->reason_of_visit_id = '';
                    $model->reason = trim($data['reason']);
                    $model->save(false);
                }
                return true;
                // return $model;
            }
            return false;
        }
    }

    /**
     * delete a question
     * @param type $id
     * @return boolean
     */
    public static function deleteClinicVisitReason($id) {
        $userId = Yii::$app->user->id;
        $clinicId = Clinic::find()->where(['user_id' => $userId])->one();
        if (!empty($clinicId)) {
            $reasonDetail = ClinicReasonOfVisit::find()->where(['id' => $id, 'clinic_id' => $clinicId->id])->one();
            if (!empty($reasonDetail)) {
                if ($reasonDetail->delete()) {
                    return true;
                } else {
                    return false;
                }
            } else {
                // return Utility::apiResponseError('question_not_found');
                return true;
            }
            return false;
        }
    }

    public static function getReasonList($data, $id) {
        $clinicId = Clinic::find()->select('id')->where(['user_id' => $id])->scalar();
        $pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
        $query = self::find()->select(['id', 'reason_of_visit_id', 'reason'])->byStatus('active')->byClinic($clinicId)->with('reasonOfVisit');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $pageSize,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                    'created_at' => SORT_DESC,
                ]
            ],
        ]);
        return $dataProvider;
    }

    /*
     * This function is used patient side for api
     */

    public static function getDoctorReason($post) {
        $doctorId = $post['doctor_id'];
        $query = self::find()->select(['id', 'reason_of_visit_id', 'reason'])->byStatus('active')->byDocId($doctorId)->with('reasonOfVisit');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => false,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                //'created_at' => SORT_DESC,
                ]
            ],
        ]);
        return $dataProvider;
    }
    
    public static function checkClinicReason($post){
        return ClinicReasonOfVisit::find()->byClinic($post['clinic_id'])->count();
    }
    
    public static function getClinicAllReason($post){
        $userId = \yii::$app->user->id;
        $reason = [];
        if(\yii::$app->user->identity->user_role==='patient'){
            $patient = \common\models\Patient::find()->where(['user_id'=>$userId])->one();
            $reason = ClinicReasonOfVisit::find()->where(['clinic_id'=>$patient->clinic_id])->all();
        }else if(\yii::$app->user->identity->user_role==='nurse'){
            $nurse = \common\models\NurseClinics::find()->byNurse($userId)->one();
            $reason = ClinicReasonOfVisit::find()->where(['clinic_id'=>$nurse->clinic_id])->all();
        }
        if(!empty($reason)){
            return $reason;
        }else{
            return ReasonOfVisit::find()->all();
        }
    }

}
