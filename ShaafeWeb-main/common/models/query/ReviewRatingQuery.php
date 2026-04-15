<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\ReviewRating]].
 *
 * @see \common\models\base\ReviewRating
 */
class ReviewRatingQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\ReviewRating[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\ReviewRating|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
