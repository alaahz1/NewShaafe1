<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\ChatInvitee]].
 *
 * @see \common\models\base\ChatInvitee
 */
class ChatInviteeQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\ChatInvitee[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\ChatInvitee|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
    
    public function byRoomId($roomId){
        return $this->andWhere(['room_id'=>$roomId]);
    }
    
    public function byUserId($userId){
        return $this->andWhere(['user_id'=>$userId]);
    }
}
