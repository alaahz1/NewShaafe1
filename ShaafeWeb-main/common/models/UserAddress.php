<?php

namespace common\models;

use Yii;
use common\models\Country;

class UserAddress extends base\UserAddress {

    
    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['created_at', 'updated_at', 'lat', 'long', 'street', 'state_id', 'zipcode'], 'safe'],
            [['zipcode'], 'string', 'max' => 6, 'min' => 4],
            // [['zipcode'], 'zipCodeValidation'],
            [['city'], 'string', 'max' => 100],
            [['city', 'country_id'], 'required'],
            [['user_id', 'country_id', 'state_id'], 'integer'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']]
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
    
    

    /*
     * Update User Address
     */

    public static function saveAddress($user_id, $post) {
        $checkCountriesStates = Country::checkCountriesStates($post['country_id'],$post['state_id']);
        if($checkCountriesStates){
            $model = new UserAddress();
            $model->user_id = $user_id;
            $model->load($post, '');
            $model->setLatLongbyAddress($post);
            if ($model->save(FALSE)) {
                $key = yii::$app->params['encrypt_key'];
                if(isset($post['city'])){
                $model->city = new \yii\db\Expression('AES_ENCRYPT("'.$post['city'].'","'.$key.'")');
                }
                if(isset($post['zipcode'])){
                $model->zipcode = new \yii\db\Expression('AES_ENCRYPT("'.$post['zipcode'].'","'.$key.'")');
                }
                if(isset($post['street'])){
                $model->street = new \yii\db\Expression('AES_ENCRYPT("'.$post['street'].'","'.$key.'")');
                }
                //$model->country_id = new \yii\db\Expression('AES_ENCRYPT("'.$post['country_id'].'","'.$key.'")');
                //$model->state_id = new \yii\db\Expression('AES_ENCRYPT("'.$post['state_id'].'","'.$key.'")'); 
                $model->save(false);
                
                return $model;
            } else {
                return false;
            }
        }else{
            return false;
        }
    }

    /*
     * Update User Address cmd
     */
    public static function updateAddressCmd($user_id, $post) {
        
        $userAddress = self::findAddressByAttr(['user_id' => $user_id]);
        $country_id = isset($post['country_id'])?$post['country_id']:$userAddress['country_id'];
        $state_id  =isset($post['state_id'])?$post['state_id']:(($country_id==223)?$userAddress['state_id']:0);
        $checkCountriesStates = Country::checkCountriesStates($country_id,$state_id);
        if($checkCountriesStates){
            if ($userAddress) {
                $userAddress->user_id = $user_id;
                $post['state_id'] = $state_id?$state_id:NULL;
                $userAddress->load($post, '');
                $detail = $userAddress->toArray();
                $userAddress->setLatLongbyAddress($detail);

                $key = yii::$app->params['encrypt_key'];
                $userAddress->city = new \yii\db\Expression('AES_ENCRYPT("'.$userAddress->city.'","'.$key.'")');
                $userAddress->zipcode = new \yii\db\Expression('AES_ENCRYPT("'.$userAddress->zipcode.'","'.$key.'")');
                $userAddress->street = new \yii\db\Expression('AES_ENCRYPT("'.$userAddress->street.'","'.$key.'")');

                if ($userAddress->save(false)) {
                    return $userAddress;
                } else {
                    return false;
                }
            } else {
                return false;
            }
        }else{
            return false;
        }
    }

    /*
     * Update User Address
     */

    public static function updateAddress($user_id, $post) {
        
        $userAddress = self::findAddressByAttr(['user_id' => $user_id]);
        $country_id = isset($post['country_id'])?$post['country_id']:$userAddress['country_id'];
        $state_id = isset($post['state_id'])?$post['state_id']:$userAddress['state_id'];
        $checkCountriesStates = Country::checkCountriesStates($country_id,$state_id);
        if($checkCountriesStates){
            if ($userAddress) {
                $userAddress->user_id = $user_id;
                $userAddress->load($post, '');
                $detail = $userAddress->toArray();
                $userAddress->setLatLongbyAddress($detail);
                if ($userAddress->save()) {
                    $key = yii::$app->params['encrypt_key'];
                    if(isset($post['city'])){
                        $userAddress->city = new \yii\db\Expression('AES_ENCRYPT("'.$post['city'].'","'.$key.'")');
                    }
                    if(isset($post['zipcode'])){
                        $userAddress->zipcode = new \yii\db\Expression('AES_ENCRYPT("'.$post['zipcode'].'","'.$key.'")');
                    }
                    if(isset($post['street'])){
                        $userAddress->street = new \yii\db\Expression('AES_ENCRYPT("'.$post['street'].'","'.$key.'")');
                    }
                    //$model->country_id = new \yii\db\Expression('AES_ENCRYPT("'.$post['country_id'].'","'.$key.'")');
                    //$model->state_id = new \yii\db\Expression('AES_ENCRYPT("'.$post['state_id'].'","'.$key.'")'); 
                    $userAddress->save(false);
                    return $userAddress;
                } else {
                    return false;
                }
            } else {
                return false;
            }
        }else{
            return false;
        }
    }

    public static function findAddressByAttr($attr) {
        return self::find()->where($attr)->one();
    }

    public static function removeAddressByAttr($attr) {
        $address = UserAddress::deleteAll($attr);
        return 1;
    }

    public function byCountryId($country_id) {
        return $this->andWhere('country_id = :country_id', ['country_id' => $country_id]);
    }

    public function setLatLongbyAddress($post) {
        
        if(isset($post['country_id']) && $post['country_id'] != ''){
        $address = '';
        if (isset($post['street']) && $post['street'] != '') {
            $address.=$post['street'] . ", ";
        }
        if (isset($post['city']) && $post['city'] != '') {
            $address.=$post['city'] . ", ";
        }
        if (isset($post['state_id']) && $post['state_id'] != '') {
            $state = base\State::find()->select('state_name')->andWhere('id = :id', ['id' => $post['state_id']])->one();
            $address.=$state->state_name . ", ";
        }
        if (isset($post['country_id']) && $post['country_id'] != '') {
            $country = base\Country::find()->select('country_name')->andWhere('country_id = :country_id', ['country_id' => $post['country_id']])->one();
            $address.=$country->country_name . ", ";
        }
        if (isset($post['zipcode']) && $post['zipcode'] != '') {
            $address.=$post['zipcode'];
        }

        $location = \api\components\Utility::getLatLangByAddress($address);
        if (!empty($location)) {
            $latlong = explode(',', $location);
            if (!empty($latlong)) {
                $this->lat = $latlong[0];
                $this->long = $latlong[1];
            }
        }
        }
        return true;
    }
    /*
     * To check zipcode min and max length
     */
    public function zipCodeValidation($attribute) {
        if (!preg_match('/^[0-9]{4,6}$/', $this->$attribute)) {
            $this->addError($attribute, 'Zipcode length must be maximum 6 and minimum 4.');
        }
    }

}
