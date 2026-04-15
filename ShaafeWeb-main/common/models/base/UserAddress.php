<?php

namespace common\models\base;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "user_address".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $street
 * @property integer $country_id
 * @property integer $state_id
 * @property string $city
 * @property integer $zipcode
 * @property string $lat
 * @property string $long
 * @property string $created_at
 * @property string $updated_at
 *
 * @property User $user
 * @property Country $country
 * @property State $state
 */
class UserAddress extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'user_address';
    }
    
   

     public function behaviors() {
        return [
            [
                'class' => TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'country_id', 'state_id', 'zipcode'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['street'], 'string', 'max' => 150],
            [['city'], 'string', 'max' => 100],
            [['lat', 'long'], 'string', 'max' => 50]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'street' => 'Street',
            'country_id' => 'Country ID',
            'state_id' => 'State ID',
            'city' => 'City',
            'zipcode' => 'Zipcode',
            'lat' => 'Lat',
            'long' => 'Long',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @inheritdoc
     */        
    public static function find() {
        return new \common\models\query\UserAddressQuery(get_called_class());
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return \common\models\User::find()->where(['id' => $this->user_id])->one();
        //return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCountry()
    {
        return $this->hasOne(Country::className(), ['country_id' => 'country_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getState()
    {
        return $this->hasOne(State::className(), ['id' => 'state_id']);
    }
}
