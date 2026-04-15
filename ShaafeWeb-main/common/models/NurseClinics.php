<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use api\components\Utility;
use common\models\User;
use common\models\BlockUsers;
use common\models\TinyUrl;

/**
 * This is the model class for table "nurse_clinics".
 *
 * @property integer $id
 * @property integer $clinic_id
 * @property integer $nurse_id
 * @property string $created_at
 *
 * @property Clinic $clinic
 * @property User $nurse
 */
class NurseClinics extends base\NurseClinics {

    public $is_blocked;

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['clinic_id', 'nurse_id'], 'required'],
            [['clinic_id', 'nurse_id'], 'integer'],
            [['created_at', 'is_blocked'], 'safe'],
            [['clinic_id'], 'exist', 'skipOnError' => true, 'targetClass' => Clinic::className(), 'targetAttribute' => ['clinic_id' => 'id']],
            [['nurse_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['nurse_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'clinic_id' => 'Clinic ID',
            'nurse_id' => 'Nurse ID',
            'created_at' => 'Created At',
        ];
    }

    public function behaviors() {
        return [
            // [
            //     'class' => TimestampBehavior::className(),
            //     'createdAtAttribute' => 'created_at',
            //     'value' => new Expression('NOW()'),
            // ],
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
        $fields = array(
            'nurse_id' => function ($model) {
                //$model->user->profile_picture = Utility::checkProfileImageExist($model->user->profile_picture);
                $user = $model->nurse;

                unset($user['password'], $user['auth_key'], $user['password_hash'], $user['password_reset_token']);
                return $user;
            },
            'clinic_id' => function ($model) {
                return $model->clinic;
            },
            'is_blocked' => function($model) {
                return BlockUsers::checkBlocked($model->nurse->id);
            }
        );
        return ArrayHelper::merge($fields1, $fields);
        //return $fields;
    }

    public function extraFields() {
        $fields = [

            'address' => function ($model) {
                $addressArr = $model->nurse->userAddresses;
                if (!empty($addressArr)) {
                    foreach ($model->nurse->userAddresses as $key => $address) {
                        $addressArr[$key] = $address;
                        $addressArr[$key]['country_id'] = $address->country;
                        $addressArr[$key]['state_id'] = $address->state;
                    }
                    return $addressArr;
                } else {
                    return [];
                }
            },
                ];
                return $fields;
            }

            public static function nuresList($post) {
                $pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
                $query = self::find()->customSelect()->join('JOIN', 'user', 'user.id = nurse_clinics.nurse_id');;
                if (isset($post['search']) && $post['search'] != "") {
                    $query->bySearchName($post['search']);
                }
                if (isset($post['search']) && $post['search'] != "") {
                    $query->byUsername($post['search']);
                }
                if (isset($post['clinic_id']) && $post['clinic_id'] != "") {
                    $query->andWhere(['clinic_id' => $post['clinic_id']]);
                }
                if (isset($post['alphabet']) && $post['alphabet'] != "") {                    
                    $query->byFilterHavingAlphabet($post['alphabet']);
                }
                $dataProvider = new ActiveDataProvider([
                    'query' => $query,
                    'pagination' => [
                        'pageSize' => $pageSize,
                    ],
                    'sort' => [
                        'defaultOrder' => [
                            'id' => SORT_DESC,
                        ]
                    ],
                ]);

                if (!empty($dataProvider)) {
                    return $dataProvider;
                }
                return false;
            }

            public static function createNurse($post) {
                $connection = \Yii::$app->db;
                $transaction = $connection->beginTransaction();
                try {
                    $model = new User();
                    $model->scenario = 'createNurse';
                    $model->user_role = 'nurse';
                    $model->username = $post['username'];
                    $password = Yii::$app->security->generateRandomString(8);
                    $model->setPassword($password);
                    $model->generateAccessToken();
                    $model->created_by = Yii::$app->user->id;
                    $model->send_message_on = 'phone_number';
                    $model->load($post, '');
                    if (!$model->validate()) {
                        if ($model->hasErrors()) {   //added 
                            return $model;
                        }
                    }
                    if ($model->save()) {
                        $address = UserAddress::saveAddress($model->id, $post);
                        if (!$address) {
                            $transaction->rollback();
                            return Utility::apiResponseError('clinic_admin_not_save');
                        }

                        // $clinicAdmin = self::saveClinicAdmin($post, $model->id);
                        if(isset($post['clinic_id']) && empty($post['clinic_id'])){
                            $clinic = Utility::getDefaultClinic();
                            if(!empty($clinic)){
                                $post['clinic_id'] = $clinic->id;
                            }
                        }
                        $nurseClinic = self::saveClinicOfNurse($post, $model->id);

                        if (!$nurseClinic) {
                            $transaction->rollback();
                            return Utility::apiResponseError('clinic_admin_not_save');
                        }

                        $template = EmailTemplate::find()->byTitle('clinic_admin_create')->one();
                        $clinicName = (!empty($nurseClinic->clinic)) ? $nurseClinic->clinic->clinic_name : '-';
                        $clinicAdminRole = 'Nurse';
                        // $clinicLogo = Utility::checkClinicEmailLogoExist($clinicAdmin->clinic->logo, 'logo/thumb');
//                        $link = Utility::getAppLinkUrl(); // added
//                        $link = TinyUrl::getTinyUrl(Utility::getAppLinkUrl());
                        $link = \yii::getAlias('@base_url');
                        $data = [
                            '{%name%}' => $model->first_name,
                            '{%username%}' => $model->username,
                            '{%password%}' => $password, // changed 
                            // '{%logo%}' => $clinicLogo,
                            '{%link%}' => $link,
                            '{%role%}' => $clinicAdminRole,
                            '{%clinic_name%}' => $clinicName];
                        $content = Utility::changeTemplateContent($data, '', $template->content);

                        $admin_email = Utility::getConfig('admin_email');
                        $send = Utility::sendEmail($model->email, $admin_email, '', "Nurse Create", $content);
                        // if(!$send){                             
                        //     $transaction->rollback();
                        //     return Utility::apiResponseError('clinic_admin_not_save');
                        // }      
                        $transaction->commit();
                        return $model;
                    } else {
                        return false;
                        // return Utility::apiResponseError('clinic_admin_not_save');
                    }
                } catch (Exception $ex) {
                    $transaction->rollback();
                    return $ex;
                }
            }

            public static function saveClinicOfNurse($post, $userId) {

                if (!empty($post['clinic_id'])) {
                    $isAlredyClinic = self::find()->where(['nurse_id' => $userId])->one();
                    if (!empty($isAlredyClinic)) {
                        $isAlredyClinic->clinic_id = $post['clinic_id'];
                        $isAlredyClinic->save();
                    } else {
                        $model = new NurseClinics();
                        $model->nurse_id = $userId;
                        $model->clinic_id = $post['clinic_id'];
                        $model->created_at = date('Y-m-d h:i:s');
                        if (!$model->save()) {
                            return false;
                        }
                    }

                    return true;
                } else {
                    return false;
                }
            }

            public static function getNurseId($id) {
                return self::find()->where(['nurse_id' => $id])->one();
            }

            public static function updateNurse($id, $post) {
                $user = User::find()->where(['id' => $id])->one();
                $user->scenario = 'updateNurse';
                $user->updated_by = yii::$app->user->id;
                $user->load($post, '');
                if (!$user->validate()) {
                    if ($user->hasErrors()) {   //added 
                        return $user;
                    }
                }
                if ($user->save()) {

                    $updateAddress = UserAddress::updateAddress($user->id, $post);
                    $clinicAdmin = self::saveClinicOfNurse($post, $user->id);

                    return true;
                } else {
                    return false;
                }
            }

            public static function deleteNurse($id) {
                $nurse = User::find()->where(['id' => $id, 'user_role' => 'nurse'])->one();
                if (!empty($nurse)) {
                    $nurse->delete();
                    return true;
                }
                return false;
            }

            public static function getNurseDetailForLogin($nurseId) {
                $nurseArray = [];
                $nurse = self::find()->where(['nurse_id' => $nurseId])->one();
                if (!empty($nurse)) {
                    $nurseArray['nurse_id'] = $nurse->nurse_id;
                    $nurseArray['clinic_id'] = $nurse->clinic->id;
                    $nurseArray['clinic_name'] = ucfirst($nurse->clinic->clinic_name);
                    $nurseArray['clinic_email'] = $nurse->clinic->user->email;
                    $nurseArray['clinic_phone_number'] = $nurse->clinic->user->phone_number;
                    $nurseArray['clinic_fees'] = $nurse->clinic->user->fees;
                    $nurseArray['booking_type'] = $nurse->clinic->booking_type;
                    $nurseArray['clinic_logo'] = \api\components\Utility::checkLogoImageExist($nurse->clinic->logo, $nurseId);
                    $nurseArray['clinic_user_id'] = $nurse->clinic->user_id;
                }
                return $nurseArray;
            }

        }
        