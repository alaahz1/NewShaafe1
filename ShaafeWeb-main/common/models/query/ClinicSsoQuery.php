<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\ClinicSso]].
 *
 * @see \common\models\base\ClinicSso
 */
class ClinicSsoQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\ClinicSso[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\ClinicSso|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\ClinicSso|array|null
     */
    public function byClinicId($clinic_id) {
        return $this->andWhere('clinic_id =:clinic_id', ['clinic_id' => $clinic_id]);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\ClinicSso|array|null
     * - Note:- used `key` becaue key is reserved keyword in mysql|mariaDB 
     */
    public function byKey($key) {
        return $this->andWhere('`key` =:key', ['key' => $key]);
    }

    public function uniqueKey($id, $keyword) {   
        if (!empty($id)) {
            return $this->andWhere('id!=:id and `key`=:key', ['id' => $id, 'key' => $keyword]);
        } else {
            return $this->andWhere('`key`=:key', ['key' => $keyword]);
        }
    }


}
