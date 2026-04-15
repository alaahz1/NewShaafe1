<?php

namespace common\models\eloquent;

use Yii;

class PatientAppointment extends \common\models\base\PatientAppointment
{


    /**
     * @descA get appointment list between date range of selected clinic 
     * - use query to improve performance 
     * @param $queryParams;
     * @return $dataProvider
     */
    public static function queryAllAppointmentsDateRangeByClinic($queryParams)
    {

        $selectCount = " count(`pa`.`id`) as `count`";

        $selectData = " `pa`.`id`,`pa`.`patient_id`,`pa`.`doctor_id`,`pa`.`status`,`pa`.`mode`,`pa`.`start_time`,`pa`.`end_time`,
                `pa`.`timezone`,`pa`.`utc_start_time`,`pa`.`utc_end_time`, `pa`.`is_instant_booking`, `pa`.`link` ";
        $selectData .= " ,convert_tz(`pa`.`utc_start_time`, '+00:00', '" . $queryParams['sessionGmt'] . "') as `start_client_time`";
        $selectData .= " ,convert_tz(`pa`.`utc_end_time`, '+00:00', '" . $queryParams['sessionGmt'] . "') as `end_client_time`";
        $selectData .= " ,DATE_FORMAT(convert_tz(`pa`.`utc_start_time`, '+00:00', '" . $queryParams['sessionGmt'] . "'),'%Y-%m-%d') as `client_date`";
        $selectData .= " ,`p`.`clinic_id`,`pa`.`reason_of_visit`";

        $where = " `pa`.`id` is not null";
        $where .= " AND `p`.`clinic_id` IN (" . $queryParams['clinic_id'] . ")";
        $where .= " AND `pa`.`status` IN (" . $queryParams['status'] . ")";
        if (isset($queryParams['payment_status'])) {
            $where .= " AND `pa`.`payment_status` IN (" . $queryParams['payment_status'] . ")";
        }
        $where .= " AND (`pa`.`utc_start_time` >= '" . $queryParams['fromUtc'] . "' AND `pa`.`utc_end_time` <= '" . $queryParams['toUtc'] . "')";

        if (isset($queryParams['patient_id'])) {
            $where .= " AND `p`.`id` IN (" . $queryParams['patient_id'] . ")";
        }

        if (isset($queryParams['doctor_id'])) {
            $where .= " AND `pa`.`doctor_id` IN (" . $queryParams['doctor_id'] . ")";
        }

        $groupBy = " ";
        if (isset($queryParams['group_by_date'])) {
            $groupBy = " GROUP BY `client_date`";
        }

        $orderBy = " `pa`.`start_time`";

        $sqlData = "SELECT %select_key%
                FROM `patient_appointment` as `pa`
                JOIN `patient` as `p` ON `p`.`id` = `pa`.`patient_id`
                WHERE $where
                $groupBy
                ORDER BY $orderBy
                ";

        if (isset($queryParams['pagination'])) {
            $pageSize = !empty($queryParams['page_size']) ? $queryParams['page_size'] : 10;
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
     * @descA get cartappointment list 
     * @param $queryParams;
     * @return $dataProvider
     */
    public static function queryAllCartAppointmentsByDateofCart($queryParams)
    {
        $selectCount = " count(`pa`.`id`) as `count`";

        $selectData = " `pa`.`id`,`pa`.`patient_id`,`pa`.`doctor_id`,`pa`.`status`,`pa`.`mode`,`pa`.`date`,`pa`.`reason_of_visit`,`pa`.`code`,`pa`.`cart_note`, `pa`.`cart_id`,`c`.`user_id` as clinic_user_id";

        $selectData .= " ,`p`.`clinic_id` ,`pa`.`utc_end_time`";

        $where = " `pa`.`id` is not null";
        if (isset($queryParams['cart_id']) && !empty($queryParams['cart_id'])) {
            $where .= " AND `pa`.`cart_id` IN (" . $queryParams['cart_id'] . ")";
        }
        if (isset($queryParams['clinic_ids']) && !empty($queryParams['clinic_ids'])) {
            $where .= " AND `pa`.`clinic_id` IN (" . $queryParams['clinic_ids'] . ")";
        }

        /*
         Please uncomment this code if 24 HRS expiry case need to impliment for cart type pending appointment 
        $currentTimeZone = \api\components\Utility::getCurrentTimeZone('UTC'); 
        $where .= " AND(`pa`.`status` IN('accept','approved','completed','entered') 
                        ||(
                            `pa`.`status` = 'pending' AND TIMESTAMPDIFF(
                                HOUR,
                                `pa`.`created_at`,
                                '".$currentTimeZone."'
                            ) < 24
                        )
                    )";
         */
        $where .= " AND (`pa`.`status` IN ('accept',
            'active',
            'approved',
            'completed',
            'entered') ";

        if (isset($queryParams['utc_date']) && !empty($queryParams['utc_date'])) {
            $where .= " OR (
		`pa`.`status` IN ('pending')
		AND (
			`pa`.`utc_end_time` > '" . $queryParams['utc_date'] . "'
			AND `pa`.`utc_end_time` != '0000-00-00 00:00:00'
		))";
        }
        $where .= " ) ";

        $where .= " AND `pa`.`booking_type`='cart'";
        //        $where .= " AND IF (`pa`.`status1`='pending', TIMESTAMPDIFF(HOUR, `pa`.`created_at`, '".$currentTimeZone."') < 24,'')";
        if (isset($queryParams['status']) && !empty($queryParams['status'])) {
            $where .= " AND `pa`.`status`='" . $queryParams['status'] . "'";
        }

        $sqlData = "SELECT %select_key%
                FROM `patient_appointment` as `pa`
                JOIN `patient` as `p` ON `p`.`id` = `pa`.`patient_id`
                JOIN `clinic` as `c` ON `pa`.`clinic_id` = `c`.`id`
                WHERE $where ORDER BY `pa`.`id` DESC , `pa`.`status`='pending' DESC
                ";

        if (isset($queryParams['pagination'])) {
            $pageSize = !empty($queryParams['page_size']) ? $queryParams['page_size'] : 10;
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
