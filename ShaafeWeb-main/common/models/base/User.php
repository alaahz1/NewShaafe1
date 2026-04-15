<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "user".
 *
 * @property integer $id
 * @property string $user_role
 * @property string $first_name
 * @property string $last_name
 * @property string $username
 * @property string $gender
 * @property string $auth_key
 * @property string $password_hash
 * @property string $password_reset_token
 * @property string $email
 * @property string $password
 * @property string $phone_number
 * @property string $fax_number
 * @property string $alternate_number
 * @property string $date_of_birth
 * @property string $profile_picture
 * @property double $fees
 * @property string $language
 * @property integer $created_by
 * @property integer $updated_by
 * @property string $status
 * @property string $send_message_on
 * @property string $created_at
 * @property string $updated_at
 * @property string $recieve_alert_on
 */
class User extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_role', 'status', 'send_message_on'], 'string'],
            [['username', 'auth_key', 'password_hash', 'created_at', 'updated_at'], 'required'],
            [['date_of_birth', 'created_at', 'updated_at'], 'safe'],
            [['fees'], 'number'],
            [['created_by', 'updated_by'], 'integer'],
            [['first_name', 'last_name'], 'string', 'max' => 50],
            [['username', 'language'], 'string', 'max' => 100],
            [['gender'], 'string', 'max' => 1],
            [['auth_key'], 'string', 'max' => 32],
            [['password_hash', 'password_reset_token', 'email', 'password', 'profile_picture', 'recieve_alert_on'], 'string', 'max' => 255],
            [['phone_number', 'fax_number', 'alternate_number'], 'string', 'max' => 15],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['updated_by' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_role' => 'User Role',
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'username' => 'Username',
            'gender' => 'Gender',
            'auth_key' => 'Auth Key',
            'password_hash' => 'Password Hash',
            'password_reset_token' => 'Password Reset Token',
            'email' => 'Email',
            'password' => 'Password',
            'phone_number' => 'Phone Number',
            'fax_number' => 'Fax Number',
            'alternate_number' => 'Alternate Number',
            'date_of_birth' => 'Date Of Birth',
            'profile_picture' => 'Profile Picture',
            'fees' => 'Fees',
            'language' => 'Language',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'status' => 'Status',
            'send_message_on' => 'Send Message On',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'recieve_alert_on' => 'Recieve Alert On',
            'activation_date' => 'Activation Date',
            'termination_date' => 'Termination Date',
        ];
    }
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClinics()
    {
        return $this->hasMany(\common\models\Clinic::className(), ['user_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctors()
    {
        return $this->hasMany(Doctor::className(), ['user_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatients()
    {
        return $this->hasMany(Patient::className(), ['user_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestions()
    {
        return $this->hasMany(Question::className(), ['updated_by' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        //return $this->hasOne(User::className(), ['id' => 'created_by']);
        return \common\models\User::find()->where(['id' => $this->created_by])->one();
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUsers()
    {
        return $this->hasMany(User::className(), ['updated_by' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUpdatedBy()
    {
        //return $this->hasOne(User::className(), ['id' => 'updated_by']);
        return \common\models\User::find()->where(['id' => $this->updated_by])->one();
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserAddresses()
    {
        $key = yii::$app->params['encrypt_key'];
        $userAddress =   UserAddress::find()->select(
                [   
                    '*','street' => 'CAST(IFNULL(AES_DECRYPT(street, "'.$key.'"), street) AS CHAR(50))',
                    'zipcode' => 'CAST(IFNULL(AES_DECRYPT(zipcode, "'.$key.'"), zipcode) AS CHAR(50))',
                    'city' => 'CAST(IFNULL(AES_DECRYPT(city, "'.$key.'"), city) AS CHAR(50))'
                ])->where(['user_id' => $this->id])->all();        
        foreach ($userAddress as $useradd){
            $useradd->street = preg_replace('/[[:^print:]]/', "",  $useradd->street);
            $useradd->zipcode = preg_replace('/[[:^print:]]/', "",  $useradd->zipcode);
            $useradd->city = preg_replace('/[[:^print:]]/', "",  $useradd->city);
        }
        return $userAddress;
        //return $this->hasMany(UserAddress::className(), ['user_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserDevices()
    {
        return $this->hasMany(UserDevices::className(), ['user_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserNotifications()
    {
        return $this->hasMany(UserNotification::className(), ['from_user_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserPaymentSettings()
    {
        return $this->hasMany(UserPaymentSetting::className(), ['user_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserPrivileges()
    {
        return $this->hasMany(UserPrivileges::className(), ['user_id' => 'id']);
    }
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserPatients()
    {
        return $this->hasMany(Patient::className(), ['user_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserSettings()
    {
        return $this->hasMany(UserSetting::className(), ['user_id' => 'id']);
    }
    
    public function getClinicAdmin()
    {
        return $this->hasMany(ClinicAdmin::className(), ['user_id' => 'id']);
    }
    
}
