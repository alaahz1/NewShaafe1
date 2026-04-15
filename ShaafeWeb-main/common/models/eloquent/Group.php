<?php

namespace common\models\eloquent;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use api\components\Utility;


class Group extends \common\models\base\Group {

    /**
     * get clinic's group list
     * @param $queryParams
     * @return \yii\data\SqlDataProvider|mixed
     */
    public static function queryAllGroupClinic($queryParams){

        $pageSize = !empty($queryParams['page_size']) ? $queryParams['page_size'] : 10;

        $selectCount = " count(`g`.`id`) as `count`";

        $selectData = " `g`.`id`,`g`.`group_name`,`g`.`clinic_id`,`g`.`copay`, (SELECT COUNT(1) FROM `group_patient` as `gp` JOIN `patient` as `p` ON `p`.`id`=`gp`.`patient_id` where `g`.id = `gp`.group_id) as `patient_count` ";

        $where = " (`g`.`id` is not null)";
        $where .= " AND (`g`.`clinic_id`=".$queryParams['clinic_id'].")";
        

        if (isset($queryParams['search']) && $queryParams['search'] != "") {
            $where .= " AND ( `g`.`group_name` LIKE '%".$queryParams['search']."%' )";
        }

        $orderBy = " `g`.`id` DESC ";

        $sqlData = "SELECT %select_key%
                FROM `group` as `g`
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
     * - get all patient by group
     * @param $queryParams
     * @return \yii\data\SqlDataProvider|mixed
     */
    public static function queryAllPatientByGroup($queryParams){
        $key = yii::$app->params['encrypt_key'];
        $having = ' 1 ';
        $pageSize = !empty($queryParams['page_size']) ? $queryParams['page_size'] : 10;

//        $selectCount = " count(`gp`.`id`) as `count`";

        $selectData = " `gp`.`id`,`gp`.`group_id`,`gp`.`patient_id`,
                 CAST(IFNULL(AES_DECRYPT(`u`.`first_name`, '".$key."'), `u`.`first_name`) AS CHAR(50)) as first_name, 
                 CAST(IFNULL(AES_DECRYPT(`u`.`last_name`, '".$key."'), `u`.`last_name`) AS CHAR(50)) as last_name,`u`.`username` as username";

        $where = " (`gp`.`id` is not null)";
        $where .= " AND (`gp`.`group_id`=".$queryParams['group_id'].")";
        

        if (isset($queryParams['search']) && $queryParams['search'] != "") {
            $having .= " AND (first_name LIKE '%".$queryParams['search']."%' 
                            OR last_name LIKE '%".$queryParams['search']."%'  
                            OR username LIKE '%".$queryParams['search']."%' )";
        }

        $orderBy = " `gp`.`id` DESC ";

        $sqlData = "SELECT %select_key%
                FROM `group_patient` as `gp`
                JOIN `patient` as `p` ON `p`.`id`=`gp`.`patient_id`
                JOIN `user` as `u` ON `u`.`id`=`p`.`user_id`
                WHERE $where 
                    HAVING $having
                ORDER BY $orderBy
                ";       

        if(isset($queryParams['pagination'])){
            $selectCount = "select count(*) From (".preg_replace('/%select_key%/', $selectData, $sqlData).") AS x";
            $count = \yii::$app->db->createCommand($selectCount)->queryScalar();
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
     * - get all patient of a clinic by group and non group
     * - not other group 
     * @param $queryParams
     * @return \yii\data\SqlDataProvider|mixed
     */
    public static function queryAllPatientByClinicByGroupAndNoGroup($queryParams){
        
        $key = yii::$app->params['encrypt_key'];
        
        $pageSize = !empty($queryParams['page_size']) ? $queryParams['page_size'] : 10;
        $selectData = " `p`.`id`,`gp`.`id` as is_added_group, `p`.`clinic_id`,`u`.`username`,
                 CAST(IFNULL(AES_DECRYPT( `u`.`first_name`, '".$key."'),  `u`.`first_name`) AS CHAR(50)) as first_name,
                 CAST(IFNULL(AES_DECRYPT( `u`.`last_name`, '".$key."'),  `u`.`last_name`) AS CHAR(50)) as last_name";
        
        $having = ' 1 ';
        $where = " (`p`.`id` is not null)";
        $where .= " AND (`p`.`clinic_id`=".$queryParams['clinic_id'].")";
        $where .= " AND (`gp`.`group_id`=".$queryParams['group_id']." OR `gp`.`group_id` is null)";
        

        if (isset($queryParams['search']) && $queryParams['search'] != "") {
             
            $having .= " AND ( 
                    `first_name` LIKE '%".$queryParams['search']."%' 
                    OR `last_name` LIKE '%".$queryParams['search']."%'  
                    OR `u`.`username` LIKE '%".$queryParams['search']."%' 
                    )";
        }

        $orderBy = " `gp`.`id` DESC ";

        $sqlData = "SELECT %select_key%
                FROM `patient` as `p` 
                LEFT JOIN `group_patient` as `gp` ON `gp`.`patient_id`=`p`.`id`
                JOIN `user` as `u` ON `u`.`id`=`p`.`user_id`
                WHERE $where 
                    HAVING $having
                ORDER BY $orderBy
                ";       

        if(isset($queryParams['pagination'])){
            $countQuery = "SELECT COUNT(1) FROM (".preg_replace('/%select_key%/', $selectData, $sqlData).") as record_count";
            $count = \yii::$app->db->createCommand($countQuery)->queryScalar();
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


    public static function queryAllPatientIdsOfGroup($queryParams){
        $patient_ids = (strlen($queryParams['patient_ids']) > 0) ? $queryParams['patient_ids'] : '0';

        $selectData = " `gp`.`patient_id`";
        $where = " (`gp`.`id` is not null)";
        $where .= " AND (`gp`.`patient_id` IN (".$patient_ids."))";

        $sqlData = "SELECT %select_key%
                FROM `group_patient` as `gp`
                WHERE $where 
                ";
        $result = \yii::$app->db->createCommand(preg_replace('/%select_key%/', $selectData, $sqlData))->queryColumn();
        return $result;  
    }


    /**
     * get group list
     * @param $queryParams
     * @return \yii\data\SqlDataProvider|mixed
     */
    public static function queryAllGroupList($queryParams){

        $pageSize = !empty($queryParams['page_size']) ? $queryParams['page_size'] : 10;

        $selectCount = " count(`g`.`id`) as `count`";

        $selectData = " `g`.`id`,`g`.`group_name`,`g`.`clinic_id`,`g`.`copay`, `c`.`clinic_name` ";

        $where = " (`g`.`id` is not null)";

        if(isset($queryParams['clinic_id']) && $queryParams['clinic_id'] != ""){
            $where .= " AND `g`.`clinic_id` IN (".$queryParams['clinic_id'].")";
        }
        if(isset($queryParams['group_id']) && $queryParams['group_id'] != ""){
            $where .= " AND `g`.`id` ='".$queryParams['group_id']."'";
        }
        
        if (isset($queryParams['search']) && $queryParams['search'] != "") {
            $where .= " AND ( `g`.`group_name` LIKE '%".$queryParams['search']."%' )";
        }

        $orderBy = " `g`.`id` DESC ";

        $sqlData = "SELECT %select_key%
                FROM `group` as `g`
                JOIN `clinic` as `c` ON `c`.`id`=`g`.`clinic_id`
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
        