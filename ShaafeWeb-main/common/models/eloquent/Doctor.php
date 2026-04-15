<?php

namespace common\models\eloquent;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use common\models\DoctorSchedule;
use api\components\Utility;


class Doctor extends \common\models\base\Doctor {

    /**
     * @descA query for doctor (onlySelected Doctor )
     */
    public static function queryOneDoctorById($id,$select=''){
        if(!$select){
            $select = " `d`.`id`,`d`.`user_id`,`d`.`title`,`d`.`resource_id` ";
            $select .= " ,`u`.`user_role`, `u`.`first_name`, `u`.`last_name`, `u`.`gender`, `u`.`profile_picture`";
        }

        $where = " `d`.`id` is not null";
        $where .= " AND `d`.`id`=".$id;


        $sqlData = "SELECT %select_key%
                FROM `doctor` as `d`
                JOIN `user` as `u` ON `u`.`id` = `d`.`user_id`
                WHERE $where
                ";
        return \yii::$app->db->createCommand(preg_replace('/%select_key%/', $select, $sqlData))->queryOne();  
    }

    /**
     * get doctor's clinicIds in comma seprated group
     */
    public static function queryAllDoctorClinicById($id){

        $select = " GROUP_CONCAT(clinic_id) as clinic_ids ";
        $where = " `dc`.`id` is not null";
        $where .= " AND `dc`.`doctor_id`=".$id;


        $sqlData = "SELECT %select_key%
                FROM `doctor_clinics` as `dc`
                WHERE $where
                ";
        return \yii::$app->db->createCommand(preg_replace('/%select_key%/', $select, $sqlData))->queryOne();
    }        

}
        