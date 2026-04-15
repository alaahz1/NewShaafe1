<?php

namespace common\models\query;

use Yii;


class PrivilegesQuery extends \yii\db\ActiveQuery
{
    
    public function byName($name){
         return $this->andWhere('name = :name', ['name' => $name]); 
    }
    
    public function byType($type){
         return $this->andWhere('type = :type', ['type' => $type]); 
    }
    
    
    
    
  
   public function byUserEmail($value){
       return $this->andWhere('email = :email', ['email' => $value]); 
   }
   
   public function byId($id){
       return $this->andWhere('id = :id', ['id' => $id]);
   }
   public function byStatus($status){
       return $this->andWhere('status = :status', ['status' => $status]);
   }
   public function byStatusNotDeleted($status){
       return $this->andWhere('status !=:status', ['status' => $status]);
   }
//   public function byType($type){
//       return $this->andWhere('user_role = :user_role', ['user_role' => $type]);
//   }
   public function byNotStatus($status){
       return $this->andWhere('status != :status', ['status' => $status]);
   }
//   public function byName($name){
//       return $this->andWhere("username like '%".$name."%' ");
//   }
   public function byRole($role){
       return $this->andWhere('role = :role', ['role' => $role]);
   }
   public function searchbyName($name){
       return $this->andWhere("username like '%".$name."%' ");
   }
    public function bySearch($keyword) {
        return $this->andFilterWhere(['or', ['like', 'username', $keyword]]);
    }
}
