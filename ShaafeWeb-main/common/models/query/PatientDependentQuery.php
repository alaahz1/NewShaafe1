<?php

namespace common\models\query;

use yii;

/**
 * This is the ActiveQuery class for [[\common\models\base\PatientDependent]].
 *
 * @see \common\models\base\PatientDependent
 */
class PatientDependentQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\PatientDependent[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\PatientDependent|array|null
     */
    public function one($db = null)
    {
        
        $key = \yii::$app->params['encrypt_key'];
        $this->select([   
                    'patient_dependent.*',
                    'dependent_name' => 'CAST(IFNULL(AES_DECRYPT(dependent_name, "'.$key.'"), dependent_name) AS CHAR(100))',
                    'dob' => 'CAST(IFNULL(AES_DECRYPT(dob, "'.$key.'"),dob) AS CHAR(20))', 
                    'relation' => 'CAST(IFNULL(AES_DECRYPT(relation, "'.$key.'"),relation) AS CHAR(20))',
                    'gender' => 'CAST(IFNULL(AES_DECRYPT(gender, "'.$key.'"),gender) AS CHAR(10))',
                    'other' => 'CAST(IFNULL(AES_DECRYPT(other, "'.$key.'"),other) AS CHAR(50))'
                ]);
        $model = parent::one($db);   
        
       // if(empty($model->first_name)){            
       //     $this->select(['user.*']);
       //     $model = parent::one($db);
       // }             
        return $model;
        

    }

    public function byId($id) {
        return $this->andWhere('id = :id', ['id' => $id]);
    }

    public function byPatientId($patient_id) {
        return $this->andWhere('patient_id = :patient_id', ['patient_id' => $patient_id]);
    }

    public function customSelect(){
        $key = yii::$app->params['encrypt_key'];
        return $this->select([   
            'patient_dependent.*',
            'dependent_name' => 'CAST(IFNULL(AES_DECRYPT(dependent_name, "'.$key.'"), dependent_name) AS CHAR(100))',
            'dob' => 'CAST(IFNULL(AES_DECRYPT(dob, "'.$key.'"),dob) AS CHAR(20))', 
            'relation' => 'CAST(IFNULL(AES_DECRYPT(relation, "'.$key.'"),relation) AS CHAR(20))',
            'gender' => 'CAST(IFNULL(AES_DECRYPT(gender, "'.$key.'"),gender) AS CHAR(10))',
            'other' => 'CAST(IFNULL(AES_DECRYPT(other, "'.$key.'"),other) AS CHAR(50))'
        ]);
    }

}
