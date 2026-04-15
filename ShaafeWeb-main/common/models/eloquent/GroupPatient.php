<?php

namespace common\models\eloquent;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use api\components\Utility;


class GroupPatient extends \common\models\base\GroupPatient {

    
    /**
     * @desc get group details by patient Id
     * @param patient_id
     * @return array|mixed
     */
    public static function queryOneGroupDetailsByPatientId($patient_id){

        $selectData = " `gp`.`id`, `gp`.`group_id`, `g`.`group_name`, `g`.`clinic_id`,`g`.`copay` ";

        $where = " (`gp`.`id` is not null)";
        $where .= " AND (`gp`.`patient_id`=".$patient_id.")";

        $sqlData = "SELECT %select_key%
                FROM `group_patient` as `gp`
                JOIN `group` as `g` ON `g`.`id` = `gp`.`group_id`
                WHERE $where 

                ";       

        
        $result = \yii::$app->db->createCommand(preg_replace('/%select_key%/', $selectData, $sqlData))->queryOne();
        return $result;  
    }



}
        