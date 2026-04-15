<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\PatientArmageddonUser]].
 *
 * @see \common\models\base\PatientArmageddonUser
 */
class PatientArmageddonUserQuery extends \yii\db\ActiveQuery {
    /* public function active()
      {
      return $this->andWhere('[[status]]=1');
      } */

    /**
     * @inheritdoc
     * @return \common\models\base\PatientArmageddonUser[]|array
     */
    public function all($db = null) {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\PatientArmageddonUser|array|null
     */
    public function one($db = null) {
        return parent::one($db);
    }
    
    public function byUserId($userId) {
        return $this->andWhere('user_id = :user_id', ['user_id' => $user_id]);
    }

}
