<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\ChatRoomMember]].
 *
 * @see \common\models\base\ChatRoomMember
 */
class ChatRoomMemberQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\ChatRoomMember[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\ChatRoomMember|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * @param $member_user_id
     * @return \common\models\base\ChatRoomMember|array|null
     */
    public function byMemberUserId($member_user_id){
        return $this->andWhere('member_user_id = :member_user_id', ['member_user_id' => $member_user_id]);
    }

    /**
     * @param $member_user_id
     * @return \common\models\base\ChatRoomMember|array|null
     */
    public function byMemberUserIdNot($member_user_id){
        return $this->andWhere('member_user_id != :member_user_id', ['member_user_id' => $member_user_id]);
    }

    /**
     * @param $room_id 
     * @return \common\models\base\ChatRoomMember|array|null
     */
    public function byRoom($room_id){
        return $this->andWhere('room_id = :room_id', ['room_id' => $room_id]);
    }

    /**
     * @param $status 
     * @return \common\models\base\ChatRoomMember|array|null
     */
    public function byStatus($status){
        return $this->andWhere('status = :status', ['status' => $status]);
    }
}
