<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
//use \common\models\User;
use api\components\Utility;
use common\models\DoctorReasonOfVisit;
use common\models\ReasonOfVisit;
use common\models\Doctor;
use common\models\query\DoctorReasonOfVisitQuery;

class DoctorReasonsOfVisit extends DoctorReasonOfVisit {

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
            }
        ];
        return $fields;
    }

    public static function createDoctorReasons($data) {
        if (!empty($data)) {
            $userId = Yii::$app->user->id;
            $doctorId = Doctor::find()->where(['user_id' => $userId])->one();

            if (!empty($doctorId)) {
                $alreadyExists = DoctorReasonOfVisit::find()->where('doctor_id = :doctor_id', [':doctor_id' => $doctorId->id])->all();
                if (!empty($alreadyExists)) {
                    foreach ($alreadyExists as $value) {
                        if ($value->reason_of_visit_id) {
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
                            $model = new DoctorReasonOfVisit();
                            $model->doctor_id = $doctorId->id;
                            $model->reason_of_visit_id = $reasonIds[$i];
                            $model->reason = '';
                            $model->save(false);
                        }
                    }
                }
                if (!empty($data['reason'])) {
                    
                    $key = yii::$app->params['encrypt_key'];
//                    $reason = new \yii\db\Expression('AES_ENCRYPT("'.trim($data['reason']).'","'.$key.'")');
                    
                    $model = new DoctorReasonOfVisit();
                    $model->doctor_id = $doctorId->id;
                    $model->reason_of_visit_id = '';
                    //$model->reason = trim($data['reason']);
                    $model->reason = $data['reason'];
                    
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
    public static function deleteDoctorVisitReason($id) {
        $userId = Yii::$app->user->id;
        $doctorId = Doctor::find()->where(['user_id' => $userId])->one();
        if (!empty($doctorId)) {
            $reasonDetail = DoctorReasonOfVisit::find()->where(['id' => $id, 'doctor_id' => $doctorId->id])->one();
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
        $docId = Doctors::find()->select('id')->where(['user_id' => $id])->scalar();
        $pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
        $query = self::find()
                ->select(['id', 'reason_of_visit_id', 'reason' => 'IFNULL(AES_DECRYPT(reason, "'.yii::$app->params['encrypt_key'].'"), reason)'])
                ->byStatus('active')->byDocId($docId)->with('reasonOfVisit');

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

}
