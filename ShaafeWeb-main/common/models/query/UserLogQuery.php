<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[UserLog]].
 *
 * @see UserLog
 */
class UserLogQuery extends \yii\db\ActiveQuery
{
        
    public function byId($id) {
        return $this->andWhere('id =:id', ['id' => $id]);
    }
    public function notAdmin() {
        return $this->andWhere('user.user_role !=:user_role', ['user_role' =>'admin']);
    }
    public function bySearch($keyword) {
        return $this->andFilterWhere(['or', ['like', 'user.username', $keyword]]);
    }
    public function byType($type){
       return $this->andWhere('user.user_role = :user_role', ['user_role' => $type]);
   }
   public function byClinicId($clinic_id){
       return $this->andWhere(['IN', 'clinic.id', $clinic_id]);
      
   }
   
}
