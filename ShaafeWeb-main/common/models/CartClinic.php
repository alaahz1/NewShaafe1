<?php

namespace common\models;

use Yii;

class CartClinic extends base\CartClinic {

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['cart_id', 'clinic_id'], 'required'],
            [['cart_id', 'clinic_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['cart_id'], 'exist', 'skipOnError' => true, 'targetClass' => Cart::className(), 'targetAttribute' => ['cart_id' => 'id']],
            [['clinic_id'], 'exist', 'skipOnError' => true, 'targetClass' => Clinic::className(), 'targetAttribute' => ['clinic_id' => 'id']],
        ];
    }

    public function behaviors() {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                # insert utc time in created_at and updated_at 
                'value' => \api\components\Utility::getCurrentTimeZone('UTC'),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => 'updated_at',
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

    public function fields() {
        $fields1 = parent::fields();
        $fields = [
                    'clinic_id' => function ($model) {
                        $clinicArr = $model->clinic;
                        if (!empty($model->clinic)) {
                            return $clinicArr;
                        } else {
                            return [];
                        }
                    },
                    'cart_id' => function ($model) {
                        $cartArr = $model->cart;
                        if (!empty($model->cart)) {
                            return $cartArr;
                        } else {
                            return [];
                        }
                    },
                ];
                return \yii\helpers\ArrayHelper::merge($fields1, $fields);
                
    }
    
    public static function selectedClinicsOfCart($post){        
        $clinic = self::find()->where(['cart_id'=>$post['cart_id']])->all();
        if(yii::$app->user->identity->user_role==='clinic'){
            $user = Clinic::find()->where(['user_id'=>yii::$app->user->id])->one();
            $clinic = self::find()->where(['cart_id'=>$post['cart_id'],'clinic_id'=>$user->id])->all();
        }
        return $clinic;
        
    }
    /**
     * @descH check whether the clinic cart limit is exceed or not
     * if cart limit is available than retrn true otherwice false
     */
    public static function checkClinicCartLimit($clinicId){
        $flag = true;
        $clinicDetail = Clinic::find()->byId($clinicId)->one();
        if(!empty($clinicDetail)){
            if($clinicDetail->add_cart === 1){                
                $cartClinic = \common\models\CartClinic::find()->byClinicId($clinicId)->all();
                $cartClinicCount = count($cartClinic);
                if($cartClinicCount >= $clinicDetail->number_of_cart){
                    $flag = false;
                }
            }else{
                $flag = false;
            }
        }
        return $flag;
    }
    
    
    
   
}
        