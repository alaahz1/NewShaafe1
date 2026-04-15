<?php

namespace common\models\eloquent;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use api\components\Utility;

class ReasonOfVisit extends \common\models\base\ReasonOfVisit {

    public static function queryAllReasons($queryParams) {

        $pageSize = !empty($queryParams['page_size']) ? $queryParams['page_size'] : 10;

        $selectCount = " count(`rov`.`id`) as `count`";

        $selectData = " `rov`.`id`,`rov`.`reason`,`rovl`.`reason` as `locale_reason` ";

        $where = " (`rov`.`id` is not null)";
        $where .= " AND (`rovl`.`language_id`= ".$queryParams['language_id'].")";
         
        $sqlData = "SELECT %select_key%
                FROM `reason_of_visit` as `rov`
                JOIN `reason_of_visit_language` as `rovl` ON `rovl`.`reason_id`=`rov`.`id`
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

}
