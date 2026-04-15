<?php
namespace common\models;

use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;

use api\components\Utility;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use common\models\Securities;
use common\models\EmailTemplate;

/**
 * This is the model class for table "setting".
 *
 * @property integer $id
 * @property string $name
 * @property string $value
 * @property string $created_at
 *
 * @property UserSetting[] $userSettings
 */
class ClinicSftpUser extends base\ClinicSftpUser
{
    

    public function behaviors() {
        return [
            [
                'class' => TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new Expression('NOW()'),
            ],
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
     public function rules()
    {
        return [
            [['username', 'password', 'clinic_id'], 'required'],
            [['username'], 'unique'],
            [['password'], 'string', 'max' => 64],
            [['clinic_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['username'], 'string', 'max' => 120],
        ];
    }
    
    public static function createClinicSftpUser($param){
        
    try {
            if(isset($param['clinic_id']) && $param['clinic_id'] !=''){
                $clinic = Clinic::find()->byId($param['clinic_id'])->one();
                if(isset($clinic->id)){
                    
//                    $clinicExist=self::find()->where(['clinic_id'=>$param['clinic_id']])->one(); 
//                    if(isset($clinicExist->id)){
//                       return Utility::apiError('201', 'clinic_sftp_user_exist');
//                    }
                    
                    if(!preg_match("/^\S*$/", $param['username']))
                    {
                        return Utility::apiError('201', 'invalid_user_name');
                    }
                    
                    if(!preg_match("/^[A-Za-z0-9]+(?:[ _-][A-Za-z0-9]+)*$/", $param['username']))
                    {
                        return Utility::apiError('201', 'invalid_user_name');
                    }   
                    
                    if(!preg_match("/^\S*$/", $param['password']))
                    {
                        return Utility::apiError('201', 'invalid_password');
                    }
                    
//                    if(!preg_match("/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{10,}$/", $param['password']))
//                    {
//                        return Utility::apiError('201', 'invalid_password');
//                    }    
                    
                    if(!preg_match("/^[a-zA-Z0-9\_\-\#\?\!\@\$\%\^\*]{10,}$/", $param['password']))
                    {
                        return Utility::apiError('201', 'invalid_password');
                    }                     
                    
                    $sftpAccount = new ClinicSftpUser();
                    $sftpAccount->username = $param['username'];
                    $sftpAccount->password = (new Securities)->generatePasswordHash($param['password']);
                    $sftpAccount->clinic_id = $param['clinic_id'];
                    if ($sftpAccount->validate() && $sftpAccount->save()) {
                        $cmd = sprintf("sudo /home/ubuntu/add_sftp_user.sh %s %s  2>&1",$param['username'],$param['password']);
                        exec($cmd,$output);  
                        if(isset($output[0]) && $output[0]!=''){
                            Yii::$app->response->statusCode = 201;
                            return ['message' => $output[0]];
                        }  
                        if(isset($clinic->user->email)){
                            #send username and password to email
                            $admin_email = Utility::getConfig('admin_email');
                            $logo = Yii::getAlias('@api_image') . '/email-template-logo.png';
                            $data = [
                                '{%logo%}' => $logo,
                                '{%username%}' => $param['username'],
                                '{%password%}' => $param['password'], // changed 
                                '{%clinic_name%}' => $clinic->clinic_name];
                            $template = EmailTemplate::find()->byTitle('sftpUser')->one();                            
                            $content = Utility::changeValues($data, $template->content);
                            Utility::sendEmail($clinic->user->email, $admin_email, '', "SFTP Account", $content);
                        }
                        return $sftpAccount;
                    } else {
                        return $sftpAccount;
                    }
                }else{
                     return Utility::apiError('201', 'invalid_params');
                }
            }else{
                return Utility::apiError('201', 'invalid_params');
            }
        } catch (\Exception $e) {
            return Utility::apiError('201', 'invalid_params');
        }
       
    }
         
    public static function deleteClinicSftpUser($id){
        $sftp = self::find()->where(['id'=>$id])->one();
        if($sftp->id){
            $cmd = sprintf("sudo /home/ubuntu/delete_sftp_user.sh %s 2>&1",$sftp->username);
            exec($cmd,$output); 
            return self::deleteAll(['id'=>$id]);
        }
        return false;
    }
    
}
