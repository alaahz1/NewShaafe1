<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\ChatRoom]].
 *
 * @see \common\models\base\ChatRoom
 */
class ChatRoomQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\ChatRoom[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\ChatRoom|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * @param $id
     * @return \common\models\base\ChatRoom|array|null
     */
    public function byId($id){
        return $this->andWhere('chat_room.id = :id', ['id' => $id]);
    }

    /**
     * @param $main_doctor
     * @return \common\models\base\ChatRoom|array|null
     */
    public function byMainDoctor($main_doctor){
        return $this->andWhere('main_doctor = :main_doctor', ['main_doctor' => $main_doctor]);
    }

    /**
     * @param $created_by
     * @return \common\models\base\ChatRoom|array|null
     */
    public function byCreatedBy($created_by){
        return $this->andWhere('chat_room.created_by = :created_by', ['created_by' => $created_by]);
    }

    /**
     * @param $patient_id
     * @return \common\models\base\ChatRoom|array|null
     */
    public function byPatientId($patient_id){
        return $this->andWhere('chat_room.patient_id = :patient_id', ['patient_id' => $patient_id]);
    }

    /**
     * @param $ids - array of ids 
     * @return \common\models\base\ChatRoom|array|null
     */
    public function byCreatedByIn($ids){
        return $this->andWhere(['in', 'chat_room.created_by', $ids]);
    }

    /**
     * @param $ids - array of ids 
     * @return \common\models\base\ChatRoom|array|null
     */
    public function byPatientIdIn($ids){
        return $this->andWhere(['in', 'chat_room.patient_id', $ids]);
    }

    /**
     * @param $status
     * @return \common\models\base\ChatRoom|array|null
     */
    public function byStatus($status){
        
        return $this->andWhere('chat_room.status = :status', ['status' => $status]);
    }

    /**
     * @param $status - array of status 
     * @return \common\models\base\ChatRoom|array|null
     */
    public function byStatusIn($status){
        return $this->andWhere(['in', 'chat_room.status', $status]);
    }

    /**
     * @param $searchString
     * @return \common\models\base\ChatRoom|array|null
     */
    public function likeRoomName($searchString){
        return $this->andFilterWhere([
            'or',
            ['like', 'chat_room.room_name', $searchString],
            ['like', 'chat_room.reason', $searchString],
        ]);
    }
    
    /**
     * @param $status
     * @return \common\models\base\ChatRoom|array|null
     */
    public function byClinicId($clinicId){
        return $this->andWhere('chat_room.status_update_by = :status_update_by', ['status_update_by' => $clinicId]);
    }

    /**
     * @param $searchString
     * @return \common\models\base\ChatRoom|array|null
     */
    public function likeRoomOrMember($searchString){
        return $this->join('left join','chat_room_member','chat_room_member.room_id = chat_room.id')
                    ->join('left join','user','user.id=chat_room_member.member_user_id')
                    ->andFilterWhere([
                        'or',
                        ['like', 'chat_room.room_name', $searchString],
                        ['like', 'chat_room.reason', $searchString],
                        ['like', 'user.first_name', $searchString],
                        ['like', 'user.last_name', $searchString],
                    ]);
    }


}
