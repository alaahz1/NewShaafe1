<?php
namespace common\behaviors;

use Yii;
use Exception;
use DateTime;
use yii\base\Behavior;
use yii\base\Application;
use yii\db\BaseActiveRecord;

use api\models\Bars83;
use common\models\PatientAppointment;

class PatientAppointmentStatusBehavior extends Behavior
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


	public function afterInsert()
	{
		$this->setNewAttributes($this->owner->attributes);
		$newAttributes = $this->getNewAttributes();
		
		$patientAppointment = PatientAppointment::find()->byId($newAttributes['id'])->one();
		Bars83::callSendAppointment($patientAppointment);


		$this->normalizeNewAttributes();
	}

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

		$patientAppointment = PatientAppointment::find()->byId($newAttributes['id'])->one();
		Bars83::callSendAppointment($patientAppointment);
		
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