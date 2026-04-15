<?php

namespace common\models\eloquent;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use api\components\Utility;


class Patient extends \common\models\base\Patient {

    /**
     * @descA query for patient (onlySelected Patient )
     */
    public static function queryOnePatientById($id,$select=''){
        $key = yii::$app->params['encrypt_key'];
        if(!$select){
            $select = " `p`.`id`,`p`.`user_id`,`p`.`health_id` ";
            $select .= " ,`u`.`user_role`, 
                    CAST(IFNULL(AES_DECRYPT(u.first_name, '".$key."'), u.first_name) AS CHAR(50)) as first_name,
                     CAST(IFNULL(AES_DECRYPT(u.last_name, '".$key."'), u.last_name) AS CHAR(50)) as last_name,
                    CAST(IFNULL(AES_DECRYPT(u.gender, '".$key."'), u.gender) AS CHAR(10)) as gender,
                    `u`.`profile_picture`";
        }

        $where = " `p`.`id` is not null";
        $where .= " AND `p`.`id`=".$id;


        $sqlData = "SELECT %select_key%
                FROM `patient` as `p`
                JOIN `user` as `u` ON `u`.`id` = `p`.`user_id`
                WHERE $where
                ";
        return \yii::$app->db->createCommand(preg_replace('/%select_key%/', $select, $sqlData))->queryOne();  
    }

    /**
     * @descA query for patient by username
     */
    public static function queryOnePatientByUsername($username,$select=''){
        $key = yii::$app->params['encrypt_key'];
        if(!$select){
            $select = " `p`.`id`,`p`.`user_id`,`p`.`health_id` ";
            $select .= " ,`u`.`user_role`,
                    `u`.`username` , `u`.`profile_picture`,
                    CAST(IFNULL(AES_DECRYPT(`u`.`first_name`, '".$key."'), `u`.`first_name`) AS CHAR(50)) as first_name,
                    CAST(IFNULL(AES_DECRYPT(`u`.`last_name`, '".$key."'), `u`.`last_name`) AS CHAR(50)) as last_name,
                    CAST(IFNULL(AES_DECRYPT(`u`.`gender`, '".$key."'), u.gender) AS CHAR(10)) as gender
                    ";
        }

        $where = " `p`.`id` is not null";
        $where .= " AND `u`.`username`= '$username' ";


        $sqlData = "SELECT %select_key%
                FROM `patient` as `p`
                JOIN `user` as `u` ON `u`.`id` = `p`.`user_id`
                WHERE $where
                ";
        return \yii::$app->db->createCommand(preg_replace('/%select_key%/', $select, $sqlData))->queryOne();  
    }

    /**
     * @descA query for patient by username
     */
    public static function queryOnePatientByFnameLname($first_name,$last_name,$select=''){
        $key = yii::$app->params['encrypt_key'];
        if(!$select){
            $select = " `p`.`id`,`p`.`user_id`,`p`.`health_id` ";
            $select .= " ,`u`.`user_role`,`u`.`username` , `u`.`email`,
                    CAST(IFNULL(AES_DECRYPT(`u`.`first_name`, '".$key."'), `u`.`first_name`) AS CHAR(50)) as first_name,
                    CAST(IFNULL(AES_DECRYPT(`u`.`last_name`, '".$key."'), `u`.`last_name`) AS CHAR(50)) as last_name,
                    CAST(IFNULL(AES_DECRYPT(`u`.`phone_number`, '".$key."'), u.phone_number) AS CHAR(10)) as phone_number,
                    CAST(IFNULL(AES_DECRYPT(`u`.`gender`, '".$key."'), u.gender) AS CHAR(10)) as gender
                    ";
        }

        $where = " `p`.`id` is not null";
        $having = " 1 ";
        $having .= " AND `first_name`= '$first_name' ";
        $having .= " AND `last_name`= '$last_name' ";


        $sqlData = "SELECT %select_key%
                FROM `patient` as `p`
                JOIN `user` as `u` ON `u`.`id` = `p`.`user_id`
                WHERE $where
                HAVING $having
                ";
        return \yii::$app->db->createCommand(preg_replace('/%select_key%/', $select, $sqlData))->queryOne();  
    }

    /**
     * @descA get all patient by clinic 
     * - use query to improve performance 
     * @param $queryParams;
     * @return $dataProvider
     */
    public static function queryAllPatientByClinic($queryParams) {

        $selectCount = " count(`p`.`id`) as `count`";

        $key = yii::$app->params['encrypt_key'];
        $selectData = " `p`.`id`,`p`.`user_id`,`p`.`health_id`,`p`.`clinic_id` ";
        $selectData .= " ,`u`.`user_role`,`u`.`username` , `u`.`email`,
                CAST(IFNULL(AES_DECRYPT(`u`.`first_name`, '".$key."'), `u`.`first_name`) AS CHAR(50)) as first_name,
                CAST(IFNULL(AES_DECRYPT(`u`.`last_name`, '".$key."'), `u`.`last_name`) AS CHAR(50)) as last_name,
                CAST(IFNULL(AES_DECRYPT(`u`.`phone_number`, '".$key."'), u.phone_number) AS CHAR(10)) as phone_number,
                CAST(IFNULL(AES_DECRYPT(`u`.`gender`, '".$key."'), u.gender) AS CHAR(10)) as gender
                ";
        

        $where = " `p`.`id` is not null";
        $where .= " AND `p`.`clinic_id`=".$queryParams['clinic_id'];


        $sqlData = "SELECT %select_key%
                FROM `patient` as `p`
                JOIN `user` as `u` ON `u`.`id` = `p`.`user_id`
                WHERE $where
                ";

        if(isset($queryParams['pagination'])){
            $pageSize = !empty($queryParams['page_size']) ? $queryParams['page_size'] : 10;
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
        