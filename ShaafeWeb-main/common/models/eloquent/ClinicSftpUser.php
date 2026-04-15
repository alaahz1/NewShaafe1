<?php

namespace common\models\eloquent;

use Yii;
use api\components\Utility;


class ClinicSftpUser extends \common\models\base\ClinicSftpUser {


    /**
     * - 
     */
    public static function queryAllClinicSftpUserList($queryParams){
        $selectCount = " count(`csu`.`id`) as `count`";

        $selectData = " `csu`.`id`,`csu`.`username`,`csu`.`clinic_id` ";
        
        $selectData .= " ,`c`.`clinic_name`";

        $where = " `csu`.`id` is not null";
        

        $orderBy = " `csu`.`id` ";
        $sqlData = "SELECT %select_key%
                FROM `clinic_sftp_user` as `csu`
                JOIN `clinic` as `c` ON `c`.`id` = `csu`.`clinic_id`
                WHERE $where
                ORDER BY $orderBy DESC
                ";

        if($queryParams['pagination']){
            $pageSize = !empty($queryParams['page_size']) ? $queryParams['page_size'] : 5;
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
        