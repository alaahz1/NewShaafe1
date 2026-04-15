<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\TinyUrl]].
 *
 * @see \common\models\base\TinyUrl
 */
class TinyUrlQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\TinyUrl[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\TinyUrl|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    public function byUrl($url){
         return $this->andWhere('url = :url', ['url' => $url]);
    }
}
