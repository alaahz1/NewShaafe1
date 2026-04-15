<?php

namespace common\models\query;

use Yii;

class UserQuery extends \yii\db\ActiveQuery {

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
        $key = yii::$app->params['encrypt_key'];
        $this->select(
                [   
                    'user.*',
                    'first_name' => 'CAST(IFNULL(AES_DECRYPT(first_name, "'.$key.'"), first_name) AS CHAR(50))',
                    'last_name' => 'CAST(IFNULL(AES_DECRYPT(last_name, "'.$key.'"),last_name) AS CHAR(50))', 
                    'date_of_birth' => 'CAST(IFNULL(AES_DECRYPT(date_of_birth, "'.$key.'"),date_of_birth) AS CHAR(20))',
                    'phone_number' => 'CAST(IFNULL(AES_DECRYPT(phone_number, "'.$key.'"),phone_number) AS CHAR(20))',
                    'gender' => 'CAST(IFNULL(AES_DECRYPT(gender, "'.$key.'"),gender) AS CHAR(10))'
                ]);
        $model = parent::one($db);   
        // if(isset($model->id)){
        //     $model->first_name = preg_replace('/[[:^print:]]/', "",  $model->first_name);
        //     $model->last_name = preg_replace('/[[:^print:]]/', "",  $model->last_name);    
        // }
//        if(empty($model->first_name)){            
//            $this->select(['user.*']);
//            $model = parent::one($db);
//        }             
        return $model;
    }

    public function byUserEmail($value) {
        return $this->andWhere('email = :email', ['email' => $value]);
    }

    public function byUserName($value) {
        //return $this->andWhere('username = :username AND status =:status ' , ['username' => $value,'status'=>'active']);
        return $this->andWhere('username = :username' , ['username' => $value]);
    }

    public function byId($id) {
        return $this->andWhere('id = :id', ['id' => $id]);
    }
    public function byClinicId($id) {
        return $this->andWhere('clinic_id = :clinic_id', ['clinic_id' => $id]);
    }

    public function byStatus($status) {
        return $this->andWhere('status = :status', ['status' => $status]);
    }

    public function byStatusNotDeleted($status) {
        return $this->andWhere('status !=:status', ['status' => $status]);
    }

    public function byType($type) {
        return $this->andWhere('user_role = :user_role', ['user_role' => $type]);
    }

    public function byNotStatus($status) {
        return $this->andWhere('status != :status', ['status' => $status]);
    }

    public function byName($name) {
        return $this->andWhere("username like '%" . $name . "%' ");
    }

    public function byRole($role) {
        return $this->andWhere('role = :role', ['role' => $role]);
    }

    public function searchbyName($name) {
        return $this->andWhere("username like '%" . $name . "%' ");
    }

    public function bySearch($keyword) {
        return $this->andFilterWhere(['or', ['like', 'username', $keyword]]);
    }
    
    public function bySearchScheduler($keyword) {
        return $this->andFilterWhere(['or', 
                                        ['like', 'username', $keyword],
                                        ['like', 'clinic.clinic_name', $keyword],
                                        ['like', 'user.email', $keyword],
                                        ['like', 'user.phone_number', $keyword],
                                        ['LIKE', 'CONCAT(user.first_name , " " , user.last_name)', $keyword]
                                    ]);
    }

    public function uniqueName($id, $keyword) {   // added username for checking user role is not 'guest'
        if (!empty($id)) {
            return $this->andWhere('id!=:id and username=:username and status!=:status and user_role!=:user_role', ['id' => $id, 'username' => $keyword, 'status' => 'deleted','user_role' =>'guest']);
        } else {
            return $this->andWhere('username=:username and status!=:status and user_role!=:user_role', ['username' => $keyword, 'status' => 'deleted','user_role' =>'guest']);
        }
    }

    public function uniqueEmail($id, $keyword) { // added username for checking user role is not 'guest'
        if (!empty($keyword)) {
            if (!empty($id)) {
                return $this->andWhere('id!=:id and email=:email and status!=:status and user_role!=:user_role and user_role!=:user_role_chat' , ['id' => $id, 'email' => $keyword, 'status' => 'deleted','user_role' =>'guest','user_role_chat' =>'chat_guest']);
            } else {
                return $this->andWhere('email=:email and status!=:status and user_role!=:user_role and user_role!=:user_role_chat', ['email' => $keyword, 'status' => 'deleted','user_role'=>'guest','user_role_chat' =>'chat_guest']);
            }
        }
        return false;
    }
    public function uniquePhoneNumber($id, $keyword) {
        if (!empty($keyword)) {
            if (!empty($id)) {
                return $this->andWhere('id!=:id and phone_number=:phone_number and status!=:status', ['id' => $id, 'phone_number' => $keyword, 'status' => 'deleted']);
            } else {
                return $this->andWhere('phone_number=:phone_number and status!=:status', ['phone_number' => $keyword, 'status' => 'deleted']);
            }
        }
        return false;
    }

    public function checkUniqueClinicId($post) {
        if (!empty($post['id'])) {
            return $this->andWhere('clinic.user_id!=:user_id AND  clinic.clinic_id=:clinic_id AND user.status=:status', ['user_id' => $post['id'], 'clinic_id' => $post['clinic_ref_id'], 'status' => 'active']);
        } else {
            return $this->andWhere('clinic.clinic_id=:clinic_id AND user.status=:status', ['clinic_id' => $post['clinic_ref_id'], 'status' => 'active']);
        }
    }

    public function checkUniqueEmail($post) {
        if (!empty($post['id'])) {
            return $this->andWhere('id!=:id and email=:email and status!=:status and user_role!=:user_role and user_role!=:user_role_chat', ['id' => $post['id'], 'email' => $post['email'], 'status' => 'deleted','user_role' =>'guest','user_role_chat' =>'chat_guest']);
        } else {
            return $this->andWhere('email =:email and status!=:status and user_role!=:user_role and user_role!=:user_role_chat', ['email' => $post['email'], 'status' => 'deleted', 'user_role' =>'guest','user_role_chat' =>'chat_guest']);
        }
    }

    public function checkUniqueUsername($post) {
        if (!empty($post['id'])) {
            return $this->andWhere('id!=:id and username=:username and status!=:status', ['id' => $post['id'], 'username' => $post['username'], 'status' => 'deleted']);
        } else {
            return $this->andWhere('username=:username and status!=:status', ['username' => $post['username'], 'status' => 'deleted']);
        }
    }
    public function checkUniquePhoneNumber($post) {
        if (!empty($post['id'])) {
            return $this->customSelect()->andWhere('id!=:id and status!=:status', ['id' => $post['id'], 'status' => 'deleted'])->andFilterHaving(['=', 'phone_number', $post['phone_number']]);
        } else {
            return $this->customSelect()->andWhere('status!=:status', ['status' => 'deleted'])->andFilterHaving(['=', 'phone_number', $post['phone_number']]);;
        }
    }


    public function bySearchClinicName($clinicName) {
        return $this->orFilterWhere(['like', 'clinic.clinic_name', $clinicName]);
    }

    
    public function bySearchAlphabet($alphabet) {
        return $this->andFilterWhere(['and', ['like', 'user.username', $alphabet . '%', false]]);
    }
    
     public function byFilterHavingPhoneNumber($phone_number) {
        return $this->andFilterHaving(['=', 'phone_number', $phone_number]);
    }
    
    public function customSelect()
    {   
        $key = yii::$app->params['encrypt_key'];
        return $this->select(
                [   
                    'user.*',
                    'first_name' => 'CAST(IFNULL(AES_DECRYPT(first_name, "'.$key.'"), first_name) AS CHAR(50))',
                    'last_name' => 'CAST(IFNULL(AES_DECRYPT(last_name, "'.$key.'"),last_name) AS CHAR(50))', 
                    'date_of_birth' => 'CAST(IFNULL(AES_DECRYPT(date_of_birth, "'.$key.'"),date_of_birth) AS CHAR(20))',
                    'phone_number' => 'CAST(IFNULL(AES_DECRYPT(phone_number, "'.$key.'"),phone_number) AS CHAR(20))',
                    'gender' => 'CAST(IFNULL(AES_DECRYPT(gender, "'.$key.'"),gender) AS CHAR(10))'
                ]);
        
    }


    

}
