<?php

namespace common\models\eloquent;

use Yii;


class Clinic extends \common\models\base\Clinic {

   /**
     * @descA query for clinic list (by clinic admin id )
     */
    public static function queryAllClinicListByClinicAdmin($queryParams,$pagination=false){

        $pageSize = !empty($queryParams['page_size']) ? $queryParams['page_size'] : 10;
        $orderBy = "";

        $selectCount = " count(`c`.`id`) as `count`";

        $selectData = " `c`.`id`,`c`.`clinic_id`,`c`.`clinic_key`,`c`.`user_id`,`c`.`clinic_name`,`c`.`contact_name`,`c`.`number_of_doctors`, `c`.`fees`,`c`.`logo`,`c`.`emr_link`,`c`.`emr_list_id`,`c`.`created_at` as clinic_created_at,`u`.`username`,`ca`.`is_favorite`,`c`.`booking_type`";

        $where = " (`c`.`id` is not null)";
        $where .= " AND (`u`.`user_role`='clinic' AND `u`.`status`!='deleted')";
        $where .= " AND (`ca`.`user_id`=".$queryParams['sch_user_id'].")";
        $where .= " AND (`u`.`status`= 'active')";

        if (isset($queryParams['search']) && $queryParams['search'] != "") {
            $where .= " AND (   `c`.`clinic_name` LIKE '%".$queryParams['search']."%' 
                            OR `u`.`username` LIKE '%".$queryParams['search']."%' 
                            OR `u`.`email` LIKE '%".$queryParams['search']."%'  
                            OR `u`.`email` LIKE '%".$queryParams['search']."%' 
                        )";
        }
        if(isset($queryParams['is_favorite']) && !empty($queryParams['is_favorite'])){
           $orderBy .= "`ca`.`is_favorite` DESC, "; 
        }
        if(isset($queryParams['alphabet']) && !empty($queryParams['alphabet'])){
           $where .=" AND `c`.`clinic_name` LIKE '".$queryParams['alphabet']."%'";
        }
        $orderBy .= "`c`.`clinic_name` ASC";

        $sqlData = "SELECT %select_key%
                FROM `clinic` as `c`
                JOIN `user` as `u` ON `c`.`user_id` = `u`.`id`
                JOIN `clinic_admin` as `ca` ON `ca`.clinic_id = `c`.`id`
                WHERE $where 
                ORDER BY $orderBy
                ";       

        if($pagination){
            $count = \yii::$app->db->createCommand(preg_replace('/%select_key%/', $selectCount, $sqlData))->queryScalar();
            $dataProvider = new \yii\data\SqlDataProvider([
                'sql' => preg_replace('/%select_key%/', $selectData, $sqlData),
                'totalCount' => $count,
                'pagination' => [
                        'pageSize' => $pageSize,
                    ]
            ]);
        }else{
            
            $dataProvider = new \yii\data\SqlDataProvider([
                'sql' => preg_replace('/%select_key%/', $selectData, $sqlData),
                // 'totalCount' => $count,
                'pagination' => false
            ]);
            
        }
        return $dataProvider;  
    }

    /**
     * @descA query for clinic list (by clinic admin id )
     */
    public static function queryAllClinicIdsOfClinicAdmin($queryParams){

        $selectData = " `c`.`id`";
        $where = " (`c`.`id` is not null)";
        $where .= " AND (`u`.`user_role`='clinic' AND `u`.`status`!='deleted')";
        $where .= " AND (`ca`.`user_id`=".$queryParams['sch_user_id'].")";

        if (isset($queryParams['clinic_id']) && $queryParams['clinic_id'] != "") {
            $where .= " AND (`c`.`id`=".$queryParams['clinic_id'].")";
        }

        $sqlData = "SELECT %select_key%
                FROM `clinic` as `c`
                JOIN `user` as `u` ON `c`.`user_id` = `u`.`id`
                JOIN `clinic_admin` as `ca` ON `ca`.clinic_id = `c`.`id`
                WHERE $where 

                ";       

        
        $result = \yii::$app->db->createCommand(preg_replace('/%select_key%/', $selectData, $sqlData))->queryColumn();
        return $result;  
    }

    /**
     * @desc get clinic details by clinic id
     * @param clinic_id
     * @return array|mixed
     */
    public static function queryOneClinicDetailsByClinicId($clinic_id){

        $selectData = " `c`.`id`, `c`.`clinic_name`, `c`.`contact_name`, `c`.`logo`, `u`.`email` ";

        $where = " (`c`.`id` is not null)";
        $where .= " AND (`c`.`id`=".$clinic_id.")";
        $where .= " AND (`u`.`user_role`='clinic' AND `u`.`status`!='deleted')";

        $sqlData = "SELECT %select_key%
                FROM `clinic` as `c`
                JOIN `user` as `u` ON `c`.`user_id` = `u`.`id`
                WHERE $where 

                ";       

        
        $result = \yii::$app->db->createCommand(preg_replace('/%select_key%/', $selectData, $sqlData))->queryOne();
        return $result;  
    }

    /**
     * @descA query for clinic list for all clinic
     * @param $queryParams
     * @return dataProvider|object
     */
    public static function queryAllGetClinicsAssingTo($queryParams){

        $pageSize = !empty($queryParams['page_size']) ? $queryParams['page_size'] : 10;

        $selectCount = " count(`c`.`id`) as `count`";

        $selectData = " `c`.`id`,`c`.`clinic_id`,`c`.`clinic_key`,`c`.`user_id`,`c`.`clinic_name`,`c`.`contact_name`,`c`.`number_of_doctors`, `c`.`fees`,`c`.`logo`,`c`.`emr_link`,`c`.`emr_list_id`,`c`.`add_cart` ";
        $where = " (`c`.`id` is not null)";
        

        if (isset($queryParams['search']) && $queryParams['search'] != "") {
            $where .= " AND (   `c`.`clinic_name` LIKE '%".$queryParams['search']."%' 
                        )";
        }

        if (isset($queryParams['except_clinic_id']) && $queryParams['except_clinic_id'] != "") {
            $where .= " AND (   `c`.`id` NOT IN (".$queryParams['except_clinic_id'].") 
                        )";
        }

        if (isset($queryParams['clinic_id_in']) && $queryParams['clinic_id_in'] != "") {
            $where .= " AND (   `c`.`id` IN (".$queryParams['clinic_id_in'].") 
                        )";
        }



        $orderBy = " `c`.`clinic_name`";

        $sqlData = "SELECT %select_key%
                FROM `clinic` as `c`
                JOIN `user` as `u` ON `c`.`user_id` = `u`.`id`
                WHERE $where 
                ORDER BY $orderBy
                ";       

        if(isset($queryParams['pagination'])){
            $count = \yii::$app->db->createCommand(preg_replace('/%select_key%/', $selectCount, $sqlData))->queryScalar();
            $dataProvider = new \yii\data\SqlDataProvider([
                'sql' => preg_replace('/%select_key%/', $selectData, $sqlData),
                'totalCount' => $count,
                'pagination' => [
                        'pageSize' => $pageSize,
                    ]
            ]);
        }else{
            
            $dataProvider = new \yii\data\SqlDataProvider([
                'sql' => preg_replace('/%select_key%/', $selectData, $sqlData),
                // 'totalCount' => $count,
                'pagination' => false
            ]);
            
        }
        return $dataProvider;  
    }


    /**
     * @descA query for clinic list of clinic admin
     * @param $queryParams
     * @return dataProvider|object
     */
    public static function queryAllGetClinicsAssingToCA($queryParams){

        $pageSize = !empty($queryParams['page_size']) ? $queryParams['page_size'] : 10;
        $orderBy = '';

        $selectCount = " count(`c`.`id`) as `count`";

        $selectData = " `c`.`id`,`c`.`clinic_id`,`c`.`clinic_key`,`c`.`user_id`,`c`.`clinic_name`,`c`.`contact_name`,`c`.`number_of_doctors`, `c`.`fees`,`c`.`logo`,`c`.`emr_link`,`c`.`emr_list_id`,`c`.`add_cart` ";
        $where = " (`c`.`id` is not null)";
        $where .= " AND (`ca`.`user_id`=".$queryParams['sch_user_id'].")";
        

        if (isset($queryParams['search']) && $queryParams['search'] != "") {
            $where .= " AND (   `c`.`clinic_name` LIKE '%".$queryParams['search']."%' 
                        )";
        }

        if (isset($queryParams['except_clinic_id']) && $queryParams['except_clinic_id'] != "") {
            $where .= " AND (   `c`.`id` NOT IN (".$queryParams['except_clinic_id'].") 
                        )";
        }

        if (isset($queryParams['clinic_id_in']) && $queryParams['clinic_id_in'] != "") {
            $where .= " AND (   `c`.`id` IN (".$queryParams['clinic_id_in'].") 
                        )";
        }
        if(isset($queryParams['is_favorite']) && !empty($queryParams['is_favorite'])){
           $orderBy .= "`ca`.`is_favorite` DESC, "; 
        }

            $where .= " AND ( `u`.`status`='active')";

        $orderBy .= " `c`.`clinic_name`";

        $sqlData = "SELECT %select_key%
                FROM `clinic` as `c`
                JOIN `user` as `u` ON `c`.`user_id` = `u`.`id`
                JOIN `clinic_admin` as `ca` ON `ca`.clinic_id = `c`.`id`
                WHERE $where 
                ORDER BY $orderBy
                ";       

        if(isset($queryParams['pagination'])){
            $count = \yii::$app->db->createCommand(preg_replace('/%select_key%/', $selectCount, $sqlData))->queryScalar();
            $dataProvider = new \yii\data\SqlDataProvider([
                'sql' => preg_replace('/%select_key%/', $selectData, $sqlData),
                'totalCount' => $count,
                'pagination' => [
                        'pageSize' => $pageSize,
                    ]
            ]);
        }else{
            
            $dataProvider = new \yii\data\SqlDataProvider([
                'sql' => preg_replace('/%select_key%/', $selectData, $sqlData),
                // 'totalCount' => $count,
                'pagination' => false
            ]);
            
        }
        return $dataProvider;  
    }


}
                