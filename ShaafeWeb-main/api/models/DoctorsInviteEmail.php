<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
use api\components\Utility;
use common\models\DoctorInviteEmail;
use common\models\query\DoctorInviteEmailQuery;

class DoctorsInviteEmail extends DoctorInviteEmail {
    
//    public static function createDoctorInviteEmail($post) {
//        $model = new DoctorInviteEmail();
//        $userId =  Yii::$app->user->id;
//        $doctorId = \common\models\Doctor::find()->where(['user_id'=> $userId])->one();
//        if (!empty($post)) {
//            $model->doctor_id = $doctorId->id;
//            $model->load($post, '');
//            if ($model->validate() && $model->save()) {
//                return $model->id;
//            } else {
//                return $model;
//            }
//        }
//    }
    
//   public static function getInviteEmailList($data,$docId){      
//       $pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
//        //$query = self::find()->byStatusNotDeleted('deleted');
//       $doctorId = \common\models\Doctor::find()->where(['user_id'=> $docId])->one();
//        $query = DoctorInviteEmail::find()->where(['doctor_id'=>$doctorId->id]);
//        $dataProvider = new ActiveDataProvider([
//            'query' => $query,
//            'pagination' => ['pageSize' => $pageSize],
//            'sort' => [
//                'defaultOrder' => [
//                    'id' => SORT_DESC,
//                    'created_at' => SORT_DESC,
//                ]
//            ],
//        ]);
//        return $dataProvider;
//   } 
    
//   public static function deleteDoctorInviteEmail($id){
//        $userId = Yii::$app->user->id;
//        $doctorId = \common\models\Doctor::find()->where(['user_id' => $userId])->one();
//        if (!empty($doctorId)) {
//            $inviteEmailDetail = DoctorInviteEmail::find()->where(['id' => $id, 'doctor_id' =>$doctorId->id])->one();
//            if (!empty($inviteEmailDetail)) {
//                if ($inviteEmailDetail->delete()) {
//                    return true;
//                } else {
//                    return false;
//                }
//            } else {
//                 //return Utility::apiResponseError('question_not_found');
//                return false;
//            }
//          return false ;  
//        }
//    }
   
    public static function getDoctgorbyid($resID){
        $result = DoctorInviteEmail::find()->where(['id'=>$resID]);
        return $result ; 
    }
}
