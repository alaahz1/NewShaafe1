<?php

namespace common\models;

use Yii;


class Group extends base\Group
{
   
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['group_name', 'clinic_id','copay'], 'required'],
            [['clinic_id'], 'integer'],
            [['copay'], 'number'],
            [['created_at', 'updated_at'], 'safe'],
            [['group_name'], 'string', 'max' => 150],
            [['clinic_id'], 'exist', 'skipOnError' => true, 'targetClass' => Clinic::className(), 'targetAttribute' => ['clinic_id' => 'id']],
            ['group_name','checkGroupName']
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

    public function checkGroupName($attribute, $params)
    {
        try{

            $query = self::find()->byClinicId($this->clinic_id)->bySameName($this->group_name);
            if($this->id){
                $query->byNotId($this->id);
            }
            $isExist = $query->all();
            
            if(!empty($isExist)){
                $this->addError($attribute, Yii::t('yii', '{attribute} "{value}" has already been taken.',['attribute'=>$this->attributeLabels()[$attribute],'value'=>$this->group_name]));
            }
        }catch(\Exception $e){
            throw new \Exception("Error Processing Group Name", 1);
        }
    }
    
}
