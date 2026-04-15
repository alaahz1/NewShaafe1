<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\FavoriteDoctor]].
 *
 * @see \common\models\base\FavoriteDoctor
 */
class FavoriteDoctorQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\FavoriteDoctor[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\FavoriteDoctor|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
