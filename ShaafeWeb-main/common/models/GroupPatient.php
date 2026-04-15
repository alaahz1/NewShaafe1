<?php

namespace common\models;

use Yii;
use common\models\Patient;
use common\models\Group;

class GroupPatient extends base\GroupPatient {

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['group_id', 'patient_id'], 'required'],
            [['group_id', 'patient_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['patient_id'], 'exist', 'skipOnError' => true, 'targetClass' => Patient::className(), 'targetAttribute' => ['patient_id' => 'id']],
            [['group_id'], 'exist', 'skipOnError' => true, 'targetClass' => Group::className(), 'targetAttribute' => ['group_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function behaviors() {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'value' => \api\components\Utility::getCurrentTimeZone('UTC'),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                ],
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

    /**
     * add new group patient 
     */
    public static function addNewGroupPatient(Patient $patient, $group_id) {
        $alreadyIngroup = self::find()->byPatientId($patient->id)->one();
        if(!empty($alreadyIngroup)){
            $alreadyIngroup->delete();
        }
        $model = new self;
        $model->group_id = $group_id;
        $model->patient_id = $patient->id;
        if ($model->save(false)) {
            return $model;
        } else {
            return false;
        }
        
    }

    public static function removePatient($patientId) {
        $group = self::find()->byPatientId($patientId)->one();
        if (!empty($group)) {
            $group->delete();
            return true;
        }
        return true;
    }

}
