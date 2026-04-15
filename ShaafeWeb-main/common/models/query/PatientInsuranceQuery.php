<?php
namespace common\models\query;

use Yii;


class PatientInsuranceQuery extends \yii\db\ActiveQuery
{
    
   public function one($db = null)
    {   
        
        $key = yii::$app->params['encrypt_key'];
        $this->select(
                [   
                    'patient_insurance.*',
                    'company_name' => 'CAST(IFNULL(AES_DECRYPT(company_name, "'.$key.'"), company_name) AS CHAR(100))',
                    'subscriber_id' => 'CAST(IFNULL(AES_DECRYPT(subscriber_id, "'.$key.'"),subscriber_id) AS CHAR(50))', 
                    'subscriber_relationship' => 'CAST(IFNULL(AES_DECRYPT(subscriber_relationship, "'.$key.'"),subscriber_relationship) AS CHAR(50))',
                    'social_security_number' => 'CAST(IFNULL(AES_DECRYPT(social_security_number, "'.$key.'"),social_security_number) AS CHAR(50))'
                ]);
        
        $model = parent::one($db);          
        
//        if(empty($model->first_name)){                        
//            $this->select(['*']);
//            $model = parent::one($db);
//        } 
        
        return $model;
    }
    
    public function byId($id){
       return $this->andWhere('id = :id', ['id' => $id]);
    } 
   
    public function byPatientId($patient_id) {
        return $this->andWhere('patient_id =:patient_id', ['patient_id' => $patient_id]);
    }
    
    public function customSelect(){
        $key = yii::$app->params['encrypt_key'];
        return $this->select([  
            'company_name' => 'CAST(IFNULL(AES_DECRYPT(company_name, "'.$key.'"), company_name) AS CHAR(100))',
            'subscriber_id' => 'CAST(IFNULL(AES_DECRYPT(subscriber_id, "'.$key.'"),subscriber_id) AS CHAR(50))', 
            'subscriber_relationship' => 'CAST(IFNULL(AES_DECRYPT(subscriber_relationship, "'.$key.'"),subscriber_relationship) AS CHAR(50))',
            'social_security_number' => 'CAST(IFNULL(AES_DECRYPT(social_security_number, "'.$key.'"),social_security_number) AS CHAR(50))'
        ]);
    }

   public function byFilterHavingSSN($ssn) {
        return $this->andFilterHaving(['=', 'social_security_number', $ssn]);
   }

   public function byFilterHavingSubscriberId($subscriber_id) {
        return $this->andFilterHaving(['=', 'subscriber_id', $subscriber_id]);
   }
   
   
}
