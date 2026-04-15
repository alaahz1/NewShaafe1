<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\NurseClinics]].
 *
 * @see \common\models\base\NurseClinics
 */
class NurseClinicsQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\NurseClinics[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\NurseClinics|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
    
    public function bySearchName($search){
        return $this->join('join', 'user us', 'us.id=nurse_clinics.nurse_id')->orFilterWhere(['LIKE', 'CONCAT(us.first_name , " " , us.last_name)', $search]);
    }
    public function byUsername($search){
        return $this->join('join', 'user u', 'u.id=nurse_clinics.nurse_id')->orFilterWhere(['LIKE', 'u.username', $search]);
    }
    
    public function byNurse($nurse){
        return $this->andWhere('nurse_id =:nurse_id',['nurse_id'=>$nurse]);
    }
    
    public function byFilterHavingAlphabet($alphabet) {
        return $this->andFilterHaving(['like', 'last_name', $alphabet.'%', false]);
    }
    
     public function customSelect(){
        $key = \yii::$app->params['encrypt_key'];
        return $this->select([   
            'nurse_clinics.*',
            'first_name' => 'CAST(IFNULL(AES_DECRYPT(`user`.`first_name`, "'.$key.'"), `user`.`first_name`) AS CHAR(50))',
            'last_name' => 'CAST(IFNULL(AES_DECRYPT(`user`.`last_name`, "'.$key.'"),`user`.`last_name`) AS CHAR(50))',
            'fullname'=>'CAST(CONCAT(IFNULL(AES_DECRYPT(`user`.`first_name`, "'.$key.'"), `user`.`first_name`)," ", IFNULL(AES_DECRYPT(`user`.`last_name`, "'.$key.'"),`user`.`last_name`)) AS CHAR(100))',
            'email'=>'CAST(IFNULL(AES_DECRYPT(`user`.`email`, "'.$key.'"),`user`.`email`) AS CHAR(100))',
            'phone_number'=>'CAST(IFNULL(AES_DECRYPT(`user`.`phone_number`, "'.$key.'"),`user`.`phone_number`) AS CHAR(20))',
            'username'=>'CAST(IFNULL(AES_DECRYPT(`user`.`username`, "'.$key.'"),`user`.`username`) AS CHAR(50))'
        ]);
    }
    
}
