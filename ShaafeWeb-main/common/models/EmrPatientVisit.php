<?php

namespace common\models;

use Yii;
use api\components\Utility;


class EmrPatientVisit extends base\EmrPatientVisit
{

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['request', 'response'], 'string'],
            [['appointment_id'],'integer'],
            [['created_at', 'updated_at','appointment_id'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
        ];
    }

    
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
     * @descA this fucntion is used to get encounter number via appointmet id
     * @param $post
     * @return array
     */
    public static function getPatientAppointEncDetails($post){
        if(isset($post['appointment_id'])){
            $url='';
            $visit = self::find()->where(['appointment_id'=>$post['appointment_id']])->one();
            if(!empty($visit)){
                $response = json_decode($visit->response);
                if(isset($response->PatientEncno)){ 
                    $url='https://careclixemr.com/careclix_soap/frmSOAPChartDetails.aspx?Encno='.$response->PatientEncno;
                }
                return $url;
            }else{
                return Utility::apiError('201', 'invalid_params');
            }
        }else{
            return Utility::apiError('201', 'invalid_params');
        }
    }

}
