<?php

namespace common\models;

use Yii;
use yii\web\UploadedFile;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use api\components\Utility;
use common\models\UserAddress;
use common\models\Patient;
use common\models\Clinic;
use common\models\Privileges;
use common\models\ClinicAdmin;
use mohorev\file\UploadBehavior;
use common\models\EmailTemplate;
use api\models\Clinics;
use yii\data\ActiveDataProvider;
use common\models\ImageBehavior;
use \Exception;
use console\components\CmdUtility;
use common\models\Securities;
//use UploadToAWSBehavior
/**
 * User model
 *
 * @property integer $id
 * @property string $username
 * @property string $password_hash
 * @property string $password_reset_token
 * @property string $email
 * @property string $auth_key
 * @property integer $status
 * @property integer $created_at
 * @property integer $updated_at
 * @property string $password write-only password
 */

/**
 * @author Sudhir Pandey <sudhirp@neuronsolutions.com>
 * @desc User Model  
 */
class UploadTest extends \yii\base\Model {

    public static function find() {
        return new query\UserQuery(get_called_class());
    }    
    

    /**
     * @inheritdoc
     */
    public function behaviors() {
        return [
            [
                'class' => TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new Expression('NOW()'),
            ],
            [
                'class' => ImageBehavior::className(),                
                'attribute' => 'file_name',
                'folder' => 'test',
                'createThumbsOnSave'=>false,
                'instanceByName' => true,
                'scenarios' => ['insert'],
                'path' => '@webroot/uploads/test',
                'url' => '@webroot/uploads/test',                
            ],
            // [
            //     'class' => \api\components\LoggableBehavior::className(),
            //     'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
            //     'ignorePrimaryKey' => true, // default false
            //     'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
            //     'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
            // ]
        ];
    }

    /**
     * @inheritdoc
     *
     * @author Sudhir pandey <sudhirp@neuronsolutions.com>
     * @return array
     * @desc this function use to define rules of user table 
     * @update Amir Ansari <amira@neuronsolutions.com> - Dec 19, 2017
     */
    public function rules() {
        return [           
            ['file_name', 'file', 'skipOnEmpty' => true, 'extensions' => 'jpg, gif, png, jpeg', 'on' => ['insert']]            
        ];
    }


}
