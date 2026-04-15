<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\ChatRoomMessage]].
 *
 * @see \common\models\base\ChatRoomMessage
 */
class ChatRoomMessageQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\ChatRoomMessage[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\ChatRoomMessage|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * @param $room_id 
     * @return \common\models\base\ChatRoomMessage|array|null
     */
    public function byRoom($room_id){
        return $this->andWhere('room_id = :room_id', ['room_id' => $room_id]);
    }
    /**
     * @param $id 
     * @return \common\models\base\ChatRoomMessage|array|null
     */
    public function byId($id){
        return $this->andWhere('id = :id', ['id' => $id]);
    }
    /**
     * @param $id 
     * @return \common\models\base\ChatRoomMessage|array|null
     */
    public function beforeLeftTime($time){
        return $this->andWhere(['<', 'created_at', $time]);
    }
}
