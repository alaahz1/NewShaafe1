<?php

namespace common\models\query;

use Yii;
use api\components\Utility;

class RadiologyLanguageQuery extends \yii\db\ActiveQuery {

    public function byId($id) {
        return $this->andWhere('id = :id', ['id' => $id]);
    } 
    
    public function byLanguage($languageId) {
        return $this->andWhere('language_id = :language_id', ['language_id' => $languageId]);
    } 
}
