<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\ChatReadStatus]].
 *
 * @see \common\models\base\ChatReadStatus
 */
class ChatReadStatusQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\ChatReadStatus[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\ChatReadStatus|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }


    /**
     * @param $user_id
     * @return \common\models\base\ChatReadStatus|array|null
     */
    public function byUserId($user_id){
        return $this->andWhere('user_id = :user_id', ['user_id' => $user_id]);
    }

    /**
     * @param $user_id
     * @return \common\models\base\ChatReadStatus|array|null
     */
    public function byRoomId($room_id){
        return $this->andWhere('room_id = :room_id', ['room_id' => $room_id]);
    }

    /**
     * @param $ids - array of ids 
     * @return \common\models\base\ChatReadStatus|array|null
     */
    public function byRoomIdsIn($ids){
        return $this->andWhere(['in', 'room_id', $ids]);
    }


}
