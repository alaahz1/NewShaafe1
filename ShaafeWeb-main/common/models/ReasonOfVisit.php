<?php

namespace common\models;

use Yii;
use common\models\query\ReasonOfVisitQuery;
use api\components\Utility;
/**
 * This is the model class for table "reason_of_visit".
 *
 * @property integer $id
 * @property string $reason
 * @property string $created_at
 *
 * @property DoctorReasonOfVisit[] $doctorReasonOfVisits
 */
class ReasonOfVisit extends \yii\db\ActiveRecord
{
    public $locale_reason;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'reason_of_visit';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['reason'], 'string'],
            [['created_at','locale_reason'], 'safe'],
        ];
    }

    public function behaviors() {
        return [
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
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'reason' => 'Reason',
            'created_at' => 'Created At',
        ];
    }
    
     public function fields() {
        $fields = [
            
            'id',
            'locale_reason'=>function($model){
                return $model->reason;
            },
           'reason'=> function ($model){
            $reason = $model->reason;
                if(isset(\Yii::$app->language)){
                    $language = Utility::getLanguage(\Yii::$app->language);
                    if (!empty($language)) {
                        $reasonByLang = ReasonOfVisitLanguage::find()->byLanguageId($language->id)->byReasonId($model->id)->one();
                        if (!empty($reasonByLang)) {
                            $reason = $reasonByLang->reason;
                        }
                    }
                }
                return $reason;
            },            
            'created_at',
        ];
        return $fields;
    }
    

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctorReasonOfVisits()
    {
        return $this->hasMany(DoctorReasonOfVisit::className(), ['reason_of_visit_id' => 'id']);
    }

    /**
     * @inheritdoc
     * @return ReasonOfVisitQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new ReasonOfVisitQuery(get_called_class());
    }
}
