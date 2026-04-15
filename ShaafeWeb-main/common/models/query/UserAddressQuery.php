<?php

namespace common\models\query;

use yii;

/**
 * This is the ActiveQuery class for [[\common\models\base\UserAddress]].
 *
 * @see \common\models\base\UserAddress
 */
class UserAddressQuery extends \yii\db\ActiveQuery
{
    
    /**
     * @inheritdoc
     * @return \common\models\base\UserAddress[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\UserAddress|array|null
     */
    public function one($db = null)
    {
        $key = yii::$app->params['encrypt_key'];
        $this->select(
                [   
                    'user_address.*',
                    'street' => 'CAST(IFNULL(AES_DECRYPT(street, "'.$key.'"), street) AS CHAR(100))',
                    'city' => 'CAST(IFNULL(AES_DECRYPT(city, "'.$key.'"),city) AS CHAR(50))', 
                    'zipcode' => 'CAST(IFNULL(AES_DECRYPT(zipcode, "'.$key.'"),zipcode) AS CHAR(10))',
                ]);
        $model = parent::one($db);   
                
        return $model;
    }

    


}
