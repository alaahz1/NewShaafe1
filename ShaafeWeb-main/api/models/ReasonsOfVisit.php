<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
//use \common\models\User;
use api\components\Utility;
use common\models\ReasonOfVisit;

class ReasonsOfVisit extends ReasonOfVisit {

    public function getReason($data) {
        $query = ReasonOfVisit::find()->all();
        return $query;
    }

    public static function allReasonOfVisit($post) {
        $pageSize = !empty($post['page_size']) ? $post['page_size'] : 10;
        $query = ReasonOfVisit::find();
        if (isset($post['search']) && !empty($post['search'])) {
            $query->byReason($post['search']);
        }
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $pageSize,
            ],
        ]);
        if (!empty($dataProvider)) {
            return $dataProvider;
        }
        return false;
    }

}
