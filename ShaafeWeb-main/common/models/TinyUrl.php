<?php

namespace common\models;

use Yii;
use api\components\Utility;

class TinyUrl extends base\TinyUrl
{
    const URL_REGEX = '(https?:\/\/(\S*?\.\S*?))([\s)\[\]{},;"\':<]|\.\s|$)';

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['url', 'tiny_url'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['url', 'tiny_url'], 'string', 'max' => 256],
        ];
    }

    public function behaviors() {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                # insert utc time in created_at and updated_at 
                'value' => Utility::getCurrentTimeZone('UTC'),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => 'updated_at',
                ],
            ]
        ];
    }

    


    
    /**
     * create tiny Url from tinyurl.com
     */
    public static function generateTinyUrl($url) {
        try {
            $ch = curl_init();
            $timeout = 5;
            curl_setopt($ch, CURLOPT_URL, 'http://tinyurl.com/api-create.php?url=' . $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
            $new_url = curl_exec($ch);
            curl_close($ch);
            return $new_url;
        } catch (\Exception $ex) {
           return ''; 
        }
    }

    /**
     * insert a tiny url in databases
     * @param String $url
     * @return common\models\TinyUrl $model
     */
    public static function createTinyUrl($url){
        $model = new self;
        $model->url = $url;
        $model->tiny_url = self::generateTinyUrl($url);
        $model->save(); 
        return $model; 
    }

    /**
     * update tiny url in database
     * @param common\models\TinyUrl $model
     * @param String $url
     * @return common\models\TinyUrl $model
     */
    public static function updateTinyUrl(self $model, $url){
        $model->url = $url;
        $model->tiny_url = self::generateTinyUrl($url);
        $model->save(); 
        return $model; 
    }

    /**
     * get tiny urls
     * @param String $url
     * @return String tiny_url
     * 
     */
    public static function getTinyUrl($url){
        return '';
        if(preg_match('/'. self::URL_REGEX .'/i', $url )){

            $model = self::find()->byUrl($url)->orderBy('id DESC')->one();
            if(isset($model['id'])){
                if(preg_match('/'. self::URL_REGEX .'/i', $model->tiny_url )){
                    return $model->tiny_url;
                }else{
                    $tinyUrl = self::updateTinyUrl($model, $url);
                    return $tinyUrl->tiny_url;    
                }
            }else{
                $tinyUrl = self::createTinyUrl($url);
                return $tinyUrl->tiny_url;
            }
        }else{
//            throw new \Exception("Invalid url", 1);
            return '';
        }
    }




}
