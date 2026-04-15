<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[DoctorLicense]].
 *
 * @see DoctorLicense
 */
class UserNotificationQuery extends \yii\db\ActiveQuery
{
        
    public function byToUserId($to_user_id) {
        return $this->andWhere('to_user_id =:to_user_id', ['to_user_id' => $to_user_id]);
    }
    
    public function byReadStatus($read_status) { 
        return $this->andWhere('read_status = :read_status', ['read_status' => $read_status]);
    }

   
}
