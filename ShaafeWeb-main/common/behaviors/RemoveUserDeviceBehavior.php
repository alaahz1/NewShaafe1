<?php
namespace common\behaviors;

use Yii;
use Exception;
use DateTime;
use yii\base\Behavior;
use yii\base\Application;
use yii\db\BaseActiveRecord;

use common\models\UserDevices;

class RemoveUserDeviceBehavior extends Behavior
{

	private static $_oldAttributes;
	private static $_newAttributes;

	public function events()
	{
		return [
			// BaseActiveRecord::EVENT_AFTER_INSERT => 'afterInsert',
			BaseActiveRecord::EVENT_BEFORE_UPDATE => 'beforeUpdate',
			BaseActiveRecord::EVENT_AFTER_UPDATE => 'afterUpdate',
		];
	}


	/*public function afterInsert()
	{
		$this->setNewAttributes($this->owner->attributes);
		$newAttributes = $this->getNewAttributes();

		if($newAttributes['activation_date'] != null || $newAttributes['termination_date'] != null){
			$userDevice = UserDevices::deleteDeviceData(['user_id'=>$newAttributes['id']]);
		}
		$this->normalizeNewAttributes();
	}*/

	public function beforeUpdate()
	{
		$this->normalizeOldAttributes();
		$this->setOldAttributes($this->owner->getOldAttributes());
	}

	public function afterUpdate()
	{	
		
		$oldAttributes = $this->getOldAttributes();
		$this->setNewAttributes($this->owner->attributes);
		$newAttributes = $this->getNewAttributes();

		$newAttributes['activation_date'] = isset($newAttributes['activation_date'])?$newAttributes['activation_date']:null;
		$newAttributes['termination_date'] = isset($newAttributes['termination_date'])?$newAttributes['termination_date']:null;

		$oldAttributes['activation_date'] = isset($oldAttributes['activation_date'])?$oldAttributes['activation_date']:null;
		$oldAttributes['termination_date'] = isset($oldAttributes['termination_date'])?$oldAttributes['termination_date']:null;

		if($newAttributes['activation_date'] != null || $newAttributes['termination_date'] != null){
			if ($oldAttributes['activation_date'] !== $newAttributes['activation_date'] || $oldAttributes['termination_date'] !== $newAttributes['termination_date']) {
				UserDevices::deleteDeviceData(['user_id'=>$newAttributes['id']]);
			}
		}

		$oldAttributes['status'] = isset($oldAttributes['status'])? $oldAttributes['status']:null;
		$newAttributes['status'] = isset($newAttributes['status'])? $newAttributes['status']:null;

		if($oldAttributes['status'] !== $newAttributes['status']){
			UserDevices::deleteDeviceData(['user_id'=>$newAttributes['id']]);
		}
		$this->normalizeNewAttributes();
		$this->normalizeOldAttributes();

	}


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

	public function getNewAttributes()
	{
		return self::$_newAttributes;
	}

	public function setNewAttributes($attributes)
	{
		self::$_newAttributes = $attributes;
	}

	public function normalizeNewAttributes()
	{
		self::$_newAttributes = null;
	}

	public function getOldAttributes()
	{
		return self::$_oldAttributes;
	}

	public function setOldAttributes($attributes)
	{
		self::$_oldAttributes = $attributes;
	}

	public function normalizeOldAttributes()
	{
		self::$_oldAttributes = null;
	}

}