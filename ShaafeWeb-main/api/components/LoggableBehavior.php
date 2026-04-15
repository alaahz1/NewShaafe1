<?php
namespace api\components;

use Yii;
class LoggableBehavior extends \lisi4ok\auditlog\behaviors\LoggableBehavior
{
	public function getUserId()
	{
		if (isset(Yii::$app->user))
		{
			return Yii::$app->user->id;
		}
		else
		{
			return null;	
		}
	}
}