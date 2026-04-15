<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;
use yii\helpers\ArrayHelper;
use common\models\Patient;


/**
 * This is the model class for table "user_privileges".
 *
 * @property integer $id
 * @property integer $user_id
 * @property integer $privilege_id
 * @property string $created_at
 * @property string $updated_at
 *
 * @property User $user
 * @property Privileges $privilege
 */
class UserPrivileges extends \yii\db\ActiveRecord {

    public $name;
    public $url;

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'user_privileges';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['user_id', 'privilege_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            [['privilege_id'], 'exist', 'skipOnError' => true, 'targetClass' => Privileges::className(), 'targetAttribute' => ['privilege_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function behaviors(){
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


    public function fields() {
        return ArrayHelper::merge(parent::fields(), [
                    'name' => function($model) {
                        return $model->privilege->name;
                    },
                    'url' => function($model) {
                        if ($model->privilege->name == 'EMR') {
                            $clinic = Clinic::find()->where(['user_id' => $model->user_id])->one();
                            return $clinic->emr_link;
                        }
                    }
                ]);
            }

            /**
             * @return \yii\db\ActiveQuery
             */
            public function getUser() {
                //return $this->hasOne(User::className(), ['id' => 'user_id']);
                return \common\models\User::find()->where(['id' => $this->user_id])->one();
            }

            /**
             * @return \yii\db\ActiveQuery
             */
            public function getPrivilege() {
                return $this->hasOne(Privileges::className(), ['id' => 'privilege_id']);
            }

            public static function getClinicPriviliges($user_id, $post) {
                $user = User::find()->where(['id' => $user_id])->one();
                
                $patient = patient::find()->where(['id' => $post['patient_id']])->one();
                $clinic_user_id = Clinic::find()->where(['id' => $patient->clinic_id])->one();
                //$priviliges = self::find()->select(['privileges.name', 'privilege_id', 'user_privileges.id'])->where(['user_id' => $clinic_user_id->user_id])
                $role=$user->user_role;
                if(isset($user->user_role) && $user->user_role =='nurse'){
                    $role='patient';
                }
                $priviliges = self::find()->where(['user_id' => $clinic_user_id->user_id])
                                ->joinWith(['privilege'])
                                ->andWhere('privileges.type = :type', ['type' => $role])->all();
               
                return $priviliges;
            }

        }
        