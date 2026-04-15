<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\ChatRequest]].
 *
 * @see \common\models\base\ChatRequest
 */
class ChatRequestQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\ChatRequest[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\ChatRequest|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * @author Amir Ansari <amira@neuronsolutions.com>
     * @param $id
     * @return \common\models\base\ChatRequest|array|null
     */
    public function byId($id){
        return $this->andWhere('id = :id', ['id' => $id]);
    }

    /**
     * @author Amir Ansari <amira@neuronsolutions.com>
     * @param $from_user_id
     * @return \common\models\base\ChatRequest|array|null
     */
    public function byUser($from_user_id){
        return $this->andWhere('from_user_id = :from_user_id', ['from_user_id' => $from_user_id]);
    }

    /**
     * @author Amir Ansari <amira@neuronsolutions.com>
     * @param $room_id
     * @return \common\models\base\ChatRequest|array|null
     */
    public function byRoom($room_id){
        return $this->andWhere('room_id = :room_id', ['room_id' => $room_id]);
    }
}
