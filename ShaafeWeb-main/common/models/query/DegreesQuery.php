<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\Degrees]].
 *
 * @see \common\models\base\Degrees
 */
class DegreesQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\Degrees[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\Degrees|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
    
    public function byLanguageId($id) {
        return $this->andWhere(['language_id' => $id]);
    }
    public function byDegreeId($id) {
        return $this->andWhere(['degree_id' => $id]);
    }
}
