<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[MessageRecipient]].
 *
 * @see MessageRecipient
 */
class MessageRecipientQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return MessageRecipient[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return MessageRecipient|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
