<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\CsvUsers]].
 *
 * @see \common\models\base\CsvUsers
 */
class CsvUsersQuery extends \yii\db\ActiveQuery {
    /* public function active()
      {
      return $this->andWhere('[[status]]=1');
      } */

    /**
     * @inheritdoc
     * @return \common\models\base\CsvUsers[]|array
     */
    public function all($db = null) {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\CsvUsers|array|null
     */
    public function one($db = null) {
        return parent::one($db);
    }

    public function byId($id) {
        return $this->andWhere(['id' => $id]);
    }
    
    public function byStatus($status) {
        return $this->andWhere(['status' => $status]);
    }

    public function byDownloadToken($download_token) {
        return $this->andWhere(['download_token' => $download_token]);
    }

    public function byOrignalName($original_name) {
        return $this->andWhere(['original_name' => $original_name]);
    }

    public function byClinicId($clinic_id) {
        return $this->andWhere(['clinic_id' => $clinic_id]);
    }

}
