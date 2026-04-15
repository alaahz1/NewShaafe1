<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;
use api\components\Utility;

class Reminder extends  base\Reminder
{
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'appointment_id', 'type', 'schedule_datetime', 'message', 'status'], 'required'],
            [['user_id'], 'integer'],
            [['type', 'message', 'metadata', 'status'], 'string'],
            [['metadata', 'schedule_datetime', 'created_at', 'updated_at'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function behaviors() {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                # insert utc time in created_at and updated_at 
                'value' => Utility::getCurrentTimeZone('UTC'),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => 'updated_at',
                ],
            ]
        ];
    }

    public static function queryAllReminder($queryParams) {

        $selectCount = " count(`r`.`id`) as `count`";

        $selectData = " `r`.*";

        $where = " `r`.`id` is not null";
        $where .= " AND `r`.`status` = 'active' ";
        $where .= " AND (`r`.`schedule_datetime` BETWEEN '".$queryParams['from_datetime']."' AND '".$queryParams['to_datetime']."' )";

        $sqlData = "SELECT %select_key%
                FROM `reminder` as `r`
                WHERE $where
                ";


        $pageSize = !empty($queryParams['page_size']) ? $queryParams['page_size'] : 10;
        $count = \yii::$app->db->createCommand(preg_replace('/%select_key%/', $selectCount, $sqlData))->queryScalar();
        $dataProvider = new \yii\data\SqlDataProvider([
            'sql' => preg_replace('/%select_key%/', $selectData, $sqlData),
            'totalCount' => $count,
            'pagination' => [
                    'pageSize' => $pageSize,
                ]
        ]);
        
        return $dataProvider;
        
    }

    
}
