<?php

namespace common\models\query;

use Yii;
use api\components\Utility;

class LabTestQuery extends \yii\db\ActiveQuery {

    public function byId($id) {
        return $this->andWhere('id = :id', ['id' => $id]);
    } 
    
    public function byLanguage($id) {
        return $this->andWhere('language_id = :language_id', ['language_id' => $id]);
    } 
    
    public function byLabTestId($id) {
        return $this->andWhere('lab_test_id = :lab_test_id', ['lab_test_id' => $id]);
    } 
}
