<?php

namespace common\models;

use Yii;
use api\components\Utility;

/**
 * This is the model class for table "clinic_reason_of_visit".
 *
 * @property integer $id
 * @property integer $clinic_id
 * @property integer $reason_of_visit_id
 * @property string $reason
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Clinic $clinic
 * @property ReasonOfVisit $reasonOfVisit
 */
class ClinicReasonOfVisit extends base\ClinicReasonOfVisit {

    public $reason_of_visit;

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'clinic_reason_of_visit';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['clinic_id'], 'required'],
            [['clinic_id', 'reason_of_visit_id'], 'integer'],
            [['reason', 'status', 'reason_of_visit_id'], 'string'],
            [['created_at', 'updated_at', 'status'], 'safe'],
            [['clinic_id'], 'exist', 'skipOnError' => true, 'targetClass' => Clinic::className(), 'targetAttribute' => ['clinic_id' => 'id']],
            [['reason_of_visit_id'], 'exist', 'skipOnError' => true, 'targetClass' => ReasonOfVisit::className(), 'targetAttribute' => ['reason_of_visit_id' => 'id']],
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
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'clinic_id' => 'Clinic ID',
            'reason_of_visit_id' => 'Reason Of Visit ID',
            'reason' => 'Reason',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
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

                return $reason;
            },
            'created_at',
            'status'
        ];
        return $fields;
    }

    public static function findReasonsByAttr($post) {
        $reuslt = self::find()->byClinic($post['clinic_id'])->all();
        if (!empty($reuslt)) {
            return $reuslt;
        } else {
            return ReasonOfVisit::find()->all();
        }
    }

}
