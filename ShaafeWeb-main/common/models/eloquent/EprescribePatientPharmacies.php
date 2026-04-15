<?php

namespace common\models\eloquent;

use Yii;

class EprescribePatientPharmacies extends \common\models\base\EprescribePatientPharmacies
{
    
    public static function queryAllPharmacyByPatient($queryParams) {

        $pageSize = !empty($queryParams['page_size']) ? $queryParams['page_size'] : 10;

        $selectCount = " count(`epp`.`id`) as `count`";

        $selectData = " `epp`.`id`,`epp`.`patient_id`,`epp`.`pharmacy_id` ,`epp`.`pharmacy_details` ";

        $where = " (`epp`.`id` is not null)";
        $where .= " AND (`epp`.`patient_id`= ".$queryParams['patient_id'].")";

        if (isset($queryParams['search']) && $queryParams['search'] != "") {

        	$regxp = '"name":"([[:alpha:]]|[[:space:]])*'.$queryParams['search'].'([[:alpha:]]|[[:space:]])*"';
        	$regxp .= '|"address1":"([[:alpha:]]|[[:space:]]|[[:digit:]]|[,])*'.$queryParams['search'].'([[:alpha:]]|[[:space:]]|[[:digit:]]|[,])*"';
        	$regxp .= '|"city":"([[:alpha:]]|[[:space:]])*'.$queryParams['search'].'([[:alpha:]]|[[:space:]])*"';
        	$regxp .= '|"zip":"'.$queryParams['search'].'"';


            $where .= " AND ( `epp`.`pharmacy_details` REGEXP '".$regxp."' )";
        }
         
        $sqlData = "SELECT %select_key%
                FROM `eprescribe_patient_pharmacies` as `epp`
                WHERE $where                 
                ";

        if (isset($queryParams['pagination'])) {
            $count = \yii::$app->db->createCommand(preg_replace('/%select_key%/', $selectCount, $sqlData))->queryScalar();
            $dataProvider = new \yii\data\SqlDataProvider([
                'sql' => preg_replace('/%select_key%/', $selectData, $sqlData),
                'totalCount' => $count,
                'pagination' => [
                    'pageSize' => $pageSize,
                ]
            ]);
        } else {

            $dataProvider = new \yii\data\SqlDataProvider([
                'sql' => preg_replace('/%select_key%/', $selectData, $sqlData),
                // 'totalCount' => $count,
                'pagination' => false
            ]);
        }
        return $dataProvider;
    }


    /**
     * @descA query for Pharmacies ids s
     */
    public static function queryAllPharmaciesIdsOfPatient($queryParams){

        $selectData = " `epp`.`pharmacy_id`";
        $where = " (`epp`.`id` is not null)";
        $where .= " AND (`epp`.`patient_id`=".$queryParams['patient_id'].")";

        $sqlData = "SELECT %select_key%
                FROM `eprescribe_patient_pharmacies` as `epp`
                WHERE $where 

                ";       

        
        $result = \yii::$app->db->createCommand(preg_replace('/%select_key%/', $selectData, $sqlData))->queryColumn();
        return $result;  
    }
    
}
