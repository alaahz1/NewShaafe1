<?php

namespace common\models\eloquent;

use Yii;


class CartDoctors extends \common\models\base\CartDoctors {


    /**
     * @descA query for clinic list (by clinic admin id )
     */
    public static function queryAllCartIdsOfDoctor($queryParams){

        $selectData = " `cd`.`cart_id`";
        $where = " (`cd`.`id` is not null)";
        $where .= " AND (`cd`.`doctor_id`=".$queryParams['doctor_id'].")";

        $sqlData = "SELECT %select_key%
                FROM `cart_doctors` as `cd`
                WHERE $where 
                ";       
        
        $result = \yii::$app->db->createCommand(preg_replace('/%select_key%/', $selectData, $sqlData))->queryColumn();
        return $result;  
    }

}
