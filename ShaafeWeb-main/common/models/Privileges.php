<?php

namespace common\models;

use Yii;
use common\models\Privileges;

/**
 * This is the model class for table "privileges".
 *
 * @property integer $id
 * @property string $type
 * @property string $name
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
 *
 * @property UserPrivileges[] $userPrivileges
 */
class Privileges extends base\Privileges
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'privileges';
    }
     public static function find() {
        return new query\PrivilegesQuery(get_called_class());
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['type', 'status'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['name'], 'string', 'max' => 50],
        ];
    }

    public function behaviors() {
        return [
            [
                'class' => \api\components\LoggableBehavior::className(),
                'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
                'ignorePrimaryKey' => true, // default false
                'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
                'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
            ]
        ];
    }


    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'type' => 'Type',
            'name' => 'Name',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserPrivileges()
    {
        return $this->hasMany(UserPrivileges::className(), ['privilege_id' => 'id']);
    }
    
     public static function savePrivileges($user_id, $post) {

        if (isset($post['doctor_privileges'])) {
            $doctor_privileges = explode(',', $post['doctor_privileges']);
            $patient_privileges = explode(',', $post['patient_privileges']);
            $privilegesdata = array_merge($doctor_privileges, $patient_privileges);

            foreach ($privilegesdata as $val) {
                $privileges = new base\UserPrivileges();
                $privileges->user_id = $user_id;
                $privileges->privilege_id = $val;
                $privileges->created_at = date('Y-m-d H:i:s');
                $privileges->save();
            }
            return true;
        }else{
            return false;
        }
    }
     public static function updatePrivileges($user_id, $post) {

        if (isset($post['doctor_privileges'])) {
            Privileges::removePrivilegesByAttr(['user_id'=>$user_id]);
            $doctor_privileges = explode(',', $post['doctor_privileges']);
            $patient_privileges = explode(',', $post['patient_privileges']);
            $privilegesdata = array_merge($doctor_privileges, $patient_privileges);

            foreach ($privilegesdata as $val) {
                $privileges = new base\UserPrivileges();
                $privileges->user_id = $user_id;
                $privileges->privilege_id = $val;
                $privileges->created_at = date('Y-m-d H:i:s');
                $privileges->save();
            }
            return true;
        }else{
            return false;
        }
    }
    
    public static function removePrivilegesByAttr($attr) 
    {
        $address = UserPrivileges::deleteAll($attr);
        
         return 1;
    }
}
