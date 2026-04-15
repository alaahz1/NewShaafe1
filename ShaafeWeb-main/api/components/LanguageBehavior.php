<?php
namespace api\components;

use Yii;
use yii\base\Behavior;

/**
 * 
 */
class LanguageBehavior extends Behavior
{
	public  $localeKey;
	public  $local = 'en';
	public function init()
	{
		parent::init();
		if (\Yii::$app->request->headers->get($this->localeKey)) {
                $local = Yii::$app->request->headers->get($this->localeKey);
                \Yii::$app->language = $local;
        }
	}
}		