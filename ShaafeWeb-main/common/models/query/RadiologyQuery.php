<?php

namespace common\models\query;

use Yii;
use api\components\Utility;

class RadiologyQuery extends \yii\db\ActiveQuery {

    public function byId($id) {
        return $this->andWhere('id = :id', ['id' => $id]);
    } 
    
    public function byLanguage($id) {
        return $this->andWhere('language_id = :language_id', ['language_id' => $id]);
    } 
    
    public function byRadiologyId($id) {
        return $this->andWhere('radiology_id = :radiology_id', ['radiology_id' => $id]);
    } 
}
