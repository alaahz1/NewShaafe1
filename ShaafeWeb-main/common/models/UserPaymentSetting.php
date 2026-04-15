<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "user_payment_setting".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $payment_gateway
 * @property string $setting
 * @property string $created_at
 * @property string $updated_at
 */
class UserPaymentSetting extends base\UserPaymentSetting{
    /**
     * @inheritdoc
     */
    public static function tableName(){
        return 'user_payment_setting';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['user_id','is_used'], 'integer'],
            [['payment_gateway', 'setting'], 'string'],
            [['created_at', 'updated_at','is_used'], 'safe'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels(){
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'payment_gateway' => 'Payment Gateway',
            'setting' => 'Setting',
            'is_used' => 'Is Used',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
    
    public function behaviors(){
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
    
    /*
     * Save setting
     */
    public static function saveSettings($user_id,$post){
        self::removeSettingsByAttr(['user_id'=>$user_id]);
        $model= new UserPaymentSetting();
        $model->user_id = $user_id;
        $model->payment_gateway = 'stripe';
        $stripPrivateKey = (isset($post['stripe_private_key']) ? $post['stripe_private_key'] : '');
        $stripPublicKey = (isset($post['stripe_public_key']) ? $post['stripe_public_key'] : '');
        $model->setting = serialize(array('stripe_private_key' => $stripPrivateKey,'stripe_public_key' => $stripPublicKey));
        $model->save(false);
        return true;
    }

    /*
     * Save setting
     */
    public static function saveMultipleSettings($user_id,$post){
        self::removeSettingsByAttr(['user_id'=>$user_id]);
        if (isset($post['stripe_private_key']) && isset($post['stripe_public_key'])) {
                
            $model= new UserPaymentSetting();
            $model->user_id = $user_id;
            $model->payment_gateway = 'stripe';
            $stripPrivateKey = (isset($post['stripe_private_key']) ? $post['stripe_private_key'] : '');
            $stripPublicKey = (isset($post['stripe_public_key']) ? $post['stripe_public_key'] : '');
            $model->setting = serialize(array('stripe_private_key' => $stripPrivateKey,'stripe_public_key' => $stripPublicKey));
            $model->is_used = ($post['payment_gatway']=='stripe') ? 1 : 0;
            $model->save(false);
        }

        if (isset($post['authorize_private_key']) && isset($post['authorize_public_key'])) {
                
            $model= new UserPaymentSetting();
            $model->user_id = $user_id;
            $model->payment_gateway = 'authorize';
            $stripPrivateKey = (isset($post['authorize_private_key']) ? $post['authorize_private_key'] : '');
            $stripPublicKey = (isset($post['authorize_public_key']) ? $post['authorize_public_key'] : '');
            $model->setting = serialize(array('authorize_private_key' => $stripPrivateKey,'authorize_public_key' => $stripPublicKey));
            $model->is_used = ($post['payment_gatway']=='authorize') ? 1 : 0;
            $model->save(false);
        }

        if (isset($post['goldenpay_merchant_name']) && isset($post['goldenpay_authkey'])) {
                
            $model= new UserPaymentSetting();
            $model->user_id = $user_id;
            $model->payment_gateway = 'goldenpay';
            $stripPrivateKey = (isset($post['goldenpay_merchant_name']) ? $post['goldenpay_merchant_name'] : '');
            $stripPublicKey = (isset($post['goldenpay_authkey']) ? $post['goldenpay_authkey'] : '');
            $model->setting = serialize(array('goldenpay_merchant_name' => $stripPrivateKey,'goldenpay_authkey' => $stripPublicKey));
            $model->is_used = ($post['payment_gatway']=='goldenpay') ? 1 : 0;
            $model->save(false);
        }

        if (isset($post['singular_partner_key']) && isset($post['singular_partner_id'])) {
                
            $model= new UserPaymentSetting();
            $model->user_id = $user_id;
            $model->payment_gateway = 'singular_payment';
            $singular_partner_id = (isset($post['singular_partner_id']) ? $post['singular_partner_id'] : '');
            $singular_partner_key = (isset($post['singular_partner_key']) ? $post['singular_partner_key'] : '');
            $model->setting = serialize(array('singular_partner_key' => $singular_partner_key,'singular_partner_id' => $singular_partner_id));
            $model->is_used = ($post['payment_gatway']=='singular_payment') ? 1 : 0;
            $model->save(false);
        }        
        if (isset($post['flutterwave_public_key']) && isset($post['flutterwave_secret_key'])) {
                
            $model= new UserPaymentSetting();
            $model->user_id = $user_id;
            $model->payment_gateway = 'flutterwave';
            $flutterwavePublicKey = (isset($post['flutterwave_public_key']) ? $post['flutterwave_public_key'] : '');
            $flutterwaveSecretKey = (isset($post['flutterwave_secret_key']) ? $post['flutterwave_secret_key'] : '');
            $model->setting = serialize(array('flutterwave_public_key' => $flutterwavePublicKey,'flutterwave_secret_key' => $flutterwaveSecretKey));
            $model->is_used = ($post['payment_gatway']=='flutterwave') ? 1 : 0;
            $model->save(false);
        }        

        return true;
    }
    
    public static function removeSettingsByAttr($attr){
        $removeSetting = self::deleteAll($attr);       
         return true;
    }

}
