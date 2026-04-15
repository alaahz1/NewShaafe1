<?php

namespace common\models\eloquent;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use api\components\Utility;

class SubscriberRelation extends \common\models\base\SubscriberRelation {

    /**
     * get all locale relationship
     * @param $queryParams
     * @return Array
     */
    public static function queryAllRelations($queryParams) {

        $selectData = " `sr`.`id`,`sr`.`relation`,`srl`.`locale_relation` as `locale_relation` ";

        $where = " (`sr`.`id` is not null)";
        $where .= " AND (`srl`.`language_id`= ".$queryParams['language_id'].")";
         
        $sqlData = "SELECT %select_key%
                FROM `subscriber_relation` as `sr`
                JOIN `subscriber_relation_language` as `srl` ON `srl`.`subscriber_relation_id`=`sr`.`id`
                WHERE $where                 
                ";

        

        $dataProvider = new \yii\data\SqlDataProvider([
            'sql' => preg_replace('/%select_key%/', $selectData, $sqlData),
            // 'totalCount' => $count,
            'pagination' => false
        ]);
        
        return $dataProvider;
    }

    /**
     * get one locale relationship
     * @param $queryParams
     * @return Array
     */
    public static function queryOneRelation($queryParams) {

        $selectData = " `sr`.`id`,`sr`.`relation`,`srl`.`locale_relation` as `locale_relation` ";

        $where = " (`sr`.`id` is not null)";
        $where .= " AND (`sr`.`relation`='".$queryParams['relation']."' OR `sr`.`relation`='Other')";
        $where .= " AND (`srl`.`language_id`= ".$queryParams['language_id'].")";
         
        $sqlData = "SELECT %select_key%
                FROM `subscriber_relation` as `sr`
                JOIN `subscriber_relation_language` as `srl` ON `srl`.`subscriber_relation_id`=`sr`.`id`
                WHERE $where                 
                ";
        return \yii::$app->db->createCommand(preg_replace('/%select_key%/', $selectData, $sqlData))->queryOne();
    }



}
