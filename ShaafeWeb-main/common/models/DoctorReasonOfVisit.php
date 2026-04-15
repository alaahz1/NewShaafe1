<?php

namespace common\models;

use Yii;
use api\components\Utility;

/**
 * This is the model class for table "doctor_reason_of_visit".
 *
 * @property integer $id
 * @property integer $doctor_id
 * @property integer $reason_of_visit_id
 * @property string $reason
 * @property string $created_at
 * @property string $status
 *
 * @property Doctor $doctor
 * @property ReasonOfVisit $reasonOfVisit
 */
class DoctorReasonOfVisit extends base\DoctorReasonOfVisit {

    public $reason_of_visit;

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'doctor_reason_of_visit';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['doctor_id', 'reason_of_visit_id'], 'integer'],
            [['reason', 'status'], 'string'],
            [['created_at'], 'safe'],
            [['doctor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Doctor::className(), 'targetAttribute' => ['doctor_id' => 'id']],
            [['reason_of_visit_id'], 'exist', 'skipOnError' => true, 'targetClass' => ReasonOfVisit::className(), 'targetAttribute' => ['reason_of_visit_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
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
     * @return DoctorReasonOfVisitQuery the active query used by this AR class.
     */
    public static function find() {
        return new query\DoctorReasonOfVisitQuery(get_called_class());
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'doctor_id' => 'Doctor ID',
            'reason_of_visit_id' => 'Reason Of Visit ID',
            'reason' => 'Reason',
            'created_at' => 'Created At',
            'status' => 'Status',
        ];
    }

    public function fields() {

        $fields = [
            'id',
            'reason_of_visit_id',
            'locale_reason' => function($model) {
                $reason = '';
                if (!empty($model->reason)) {
                    $reason = $model->reason;
                } else if (!empty($model->reasonOfVisit)) {
                    $reason = $model->reasonOfVisit->reason;
                }
                return $reason;
            },
            'reason' => function ($model) {
                return $model->reason;
            },
            'reason_of_visit' => function ($model) {
                $reason = $model->reasonOfVisit;
                if (!empty($reason)) {
                    if (isset(\Yii::$app->language)) {
                        $language = Utility::getLanguage(\Yii::$app->language);
                        if (!empty($language)) {
                            if (isset($reason->id) && !empty($reason->id)) {
                                $reasonByLang = ReasonOfVisitLanguage::find()->byLanguageId($language->id)->byReasonId($reason->id)->one();
                            }
                            if (!empty($reasonByLang)) {
                                $reason->reason = $reasonByLang->reason;
                            }
                        }
                    }
                }

                return $reason;
            },
            'created_at',
            'status'
        ];
        return $fields;
    }

    public static function findReasonsByAttr($attr) {
        $reuslt = self::find()->where($attr)->all();
        if (!empty($reuslt)) {
            return $reuslt;
        } else {
            return ReasonOfVisit::find()->all();
        }
    }

}
