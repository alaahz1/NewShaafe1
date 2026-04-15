<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "country".
 *
 * @property integer $country_id
 * @property string $country_name
 * @property string $status
 */
class Country extends \common\models\base\Country
{   
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'country';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['country_name'], 'required'],
            [['status'], 'string'],
            [['country_name'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'country_id' => 'Country ID',
            'country_name' => 'Country Name',
            'status' => 'Status',
        ];
    }

    public function fields() {
        $fields1 = parent::fields();
        $fields = [
            'isStateAvailable' => function ($model) {
                return count($model->states)>0?1:0;
            }
        ];
        return ArrayHelper::merge($fields1, $fields);
    }

    /**
     * check country and its states 
     */
    public static function checkCountriesStates($country_id,$state_id){
        $country = self::find()->where(['country_id'=>$country_id])->one();
        if(!empty($country) && count($country->states)){
            $state = \common\models\base\State::find()->where(['id'=>$state_id])->one();
            if(!empty($state)){
                if($state->country_id == $country_id){
                    return true;
                }else{
                    return false;
                }
            }else{
                return false;
            }
        }else{
            return true;
        }
    }


}
