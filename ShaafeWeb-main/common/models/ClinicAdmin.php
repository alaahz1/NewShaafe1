<?php

namespace common\models;

use Yii;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use api\components\Utility;
use common\models\TinyUrl;

/**
 * This is the model class for table "clinic_admin".
 *
 * @property integer $id
 * @property integer $user_id
 * @property integer $clinic_id
 *
 * @property Clinic $clinic
 * @property User $user
 */
class ClinicAdmin extends base\ClinicAdmin {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'clinic_admin';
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
    // public function rules()
    // {
    //     return [
    //         [['user_id', 'clinic_id'], 'required'],
    //         [['user_id', 'clinic_id'], 'integer'],
    //         [['clinic_id'], 'exist', 'skipOnError' => true, 'targetClass' => Clinic::className(), 'targetAttribute' => ['clinic_id' => 'id']],
    //         [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
    //     ];
    // }

    /**
     * @inheritdoc
     * @return \common\models\query\ClinicAdminQuery the active query used by this AR class.
     */
    public static function find() {
        return new \common\models\query\ClinicAdminQuery(get_called_class());
    }

    public function extraFields() {
        $fields = [
            'user' => function ($model) {
                return $model->user;
            },
            'address' => function ($model) {
                $addressArr = $model->user->userAddresses;
                if (!empty($addressArr)) {
                    foreach ($model->user->userAddresses as $key => $address) {
                        $addressArr[$key] = $address;
                        $addressArr[$key]['country_id'] = $address->country;
                        $addressArr[$key]['state_id'] = $address->state;
                    }
                    return $addressArr;
                } else {
                    return [];
                }
            },
                    'clinic' => function ($model) {
                $clinicArray = $model->clinic;
                if (!empty($clinicArray)) {
                    $clinicArray['logo'] = Utility::checkLogoImageExist($model->clinic->logo, 'logo/thumb');
                }
                return $clinicArray;
            },
                ];
                return $fields;
            }

            /*
             * Save clinic admin
             */

            public static function createClinicAdmin($post) {

                $connection = \Yii::$app->db;
                $transaction = $connection->beginTransaction();
                try {
                    $model = new User();
                    $model->scenario = 'createClinicAdmin';
                    $model->user_role = $post['clinic_role'];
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
                        $clinicAdmin = self::saveClinicAdminMultiple($post, $model->id);

                        if (!$clinicAdmin) {
                            $transaction->rollback();
                            return Utility::apiResponseError('clinic_admin_not_save');
                        }

                        $template = EmailTemplate::find()->byTitle('clinic_admin_create')->one();
                        $clinicName = (!empty($clinicAdmin->clinic)) ? $clinicAdmin->clinic->clinic_name : '-';
                        $clinicAdminRole = ($model->user_role == 'scheduler') ? 'Scheduler' : 'Clinic Admin';
                        // $clinicLogo = Utility::checkClinicEmailLogoExist($clinicAdmin->clinic->logo, 'logo/thumb');
//                        $link = Utility::getAppLinkUrl(); // added
//                        $link = TinyUrl::getTinyUrl(Utility::getAppLinkUrl());
                        $link = yii::getAlias('@base_url');
                       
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
                        $send = Utility::sendEmail($model->email, $admin_email, '', "Clinic Admin Create", $content);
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

            /*
             * Save clinic admin 
             */

            public static function saveClinicAdmin($post, $userId) {
                $model = new ClinicAdmin();
                $model->user_id = $userId;
                $model->load($post, '');
                if ($model->save()) {
                    return $model;
                } else {
                    return false;
                }
            }

            public static function saveClinicAdminMultiple($post, $userId) {
                if (!empty($post['clinic_id'])) {
                    foreach ($post['clinic_id'] as $clinic_id) {
                        $model = new ClinicAdmin();
                        $model->user_id = $userId;
                        $model->clinic_id = $clinic_id;
                        if (!$model->save()) {
                            return false;
                        }
                    }
                    return true;
                } else {
                    return false;
                }
            }

            public static function getClinicAdminList($data) {
                $pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
                $query = ClinicAdmin::find()
                        //->joinWith(['user'])
                        ->join('join', 'user', 'user.id = clinic_admin.user_id')
                        ->join('join', 'clinic', 'clinic.id = clinic_admin.clinic_id');
                //->joinWith(['clinic']);
                $query->andWhere(['IN', 'user.user_role', ['clinic_admin', 'scheduler']]);
                if (isset($data['search']) && $data['search'] != "") {
                    $query->bySearch($data['search']);
                }
                if (isset($data['search']) && $data['search'] != "") {
                    $query->orFilterWhere(['LIKE', 'CONCAT(user.first_name , " " , user.last_name)', $data['search']]);
                    //$query->orWhere(['LIKE', 'CONCAT(user.first_name , " " , user.last_name)', $data['search']]);
                }
                if (isset($data['search']) && $data['search'] != "") {
                    $query->bySearchName($data['search']);
                }
                if (isset($data['clinic_id']) && $data['clinic_id'] != "") {
                    //$query->orFilterWhere(['=', 'clinic_admin.clinic_id', $data['clinic_id']]);
                    $query->andWhere('clinic_admin.clinic_id =:clinic_id', ['clinic_id' => $data['clinic_id']]);
                }
                /*
                 * Search by alphabet
                 */
                if (isset($data['alphabet']) && $data['alphabet'] != "") {
                    $query->bySearchAlphabet($data['alphabet']);
                }
                //$query->orderBy('user.username ASC');
                $query->orderBy('user.first_name ASC');

                $dataProvider = new ActiveDataProvider([
                    'query' => $query,
                    'pagination' => ['pageSize' => $pageSize],
                    'sort' => [
                        'defaultOrder' => [
                            'id' => SORT_DESC,
                        // 'created_at' => SORT_DESC,
                        ]
                    ],
                ]);
                return $dataProvider;
            }

            /**
             * @author Sudhir pandey <sudhirp@neuronsolutions.com>
             * @param $data
             * @return object
             * @desc function use to search and get clinic admin  list 
             * @call ClinicAdminController/actionIndex ,
             * @update Dec 18, 2017 - Amir Ansari <amira@neuronsolutions.com>
             */
            public static function getClinicAdminListMutipleClinic($data) {
                $pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
                $query = User::find()
                        ->join('LEFT JOIN', 'clinic_admin', 'clinic_admin.user_id = user.id')
                        ->join('LEFT JOIN', 'clinic', 'clinic.id = clinic_admin.clinic_id'); 
                $query->andWhere(['IN', 'user.user_role', ['clinic_admin', 'scheduler']]);


                if (isset($data['search']) && $data['search'] != "") {
                    # search by usename 
                    $query->bySearchScheduler($data['search']);
//                    # search by clinic name 
//                    $query->bySearchClinicName($data['search']);
//                    # search by email
//                    $query->orFilterWhere(['like', 'user.email', $data['search']]);
//                    # search by phone number
//                    $query->orFilterWhere(['like', 'user.phone_number', $data['search']]);
                }

//                if (isset($data['search']) && $data['search'] != "") {
//                    $query->orFilterWhere(['LIKE', 'CONCAT(user.first_name , " " , user.last_name)', $data['search']]);
//                    //$query->orWhere(['LIKE', 'CONCAT(user.first_name , " " , user.last_name)', $data['search']]);
//                }

                if (isset($data['clinic_id']) && $data['clinic_id'] != "") {
                    //$query->orFilterWhere(['=', 'clinic_admin.clinic_id', $data['clinic_id']]);
                    $query->andWhere('clinic_admin.clinic_id =:clinic_id', ['clinic_id' => $data['clinic_id']]);
                }

                if (isset($data['alphabet']) && $data['alphabet'] != "") {
                    # Search by alphabet
                    $query->bySearchAlphabet($data['alphabet']);
                }

                //$query->orderBy('user.username ASC');
                $query->orderBy('user.first_name ASC');
                $query->groupBy('user.id');

                $dataProvider = new ActiveDataProvider([
                    'query' => $query,
                    'pagination' => ['pageSize' => $pageSize],
                    'sort' => [
                        'defaultOrder' => [
                            'id' => SORT_DESC,
                        // 'created_at' => SORT_DESC,
                        ]
                    ],
                ]);
                return $dataProvider;
            }

            public static function deleteClinicAdmin($id) {
                $model = self::find()->where(['id' => $id])->one();
                if (!empty($model)) {
                    $user = User::find()->where(['id' => $model->user_id])->one();
                    if (!empty($user)) {
                        $user->delete();
                    }
                    $model->delete();
                    return true;
                } else {
                    return false;
                }
            }

            /**
             * Delete clinic admin user via user_id : aug 11, 2017 amir
             * @param $id
             * @return boolean
             */
            public static function deleteClinicAdminUser($id) {
                $model = self::find()->where(['user_id' => $id])->one();
                if (!empty($model)) {
                    $user = User::find()->where(['id' => $model->user_id])->one();
                    if (!empty($user)) {
                        $user->delete();
                    }
                    $model->delete();
                    return true;
                } else {
                    return false;
                }
            }

            public static function getClinicAdminById($id) {
                $query = ClinicAdmin::find()
                        //->joinWith(['user'])
                        ->join('join', 'user', 'user.id = clinic_admin.user_id')
                        ->join('join', 'clinic', 'clinic.id = clinic_admin.clinic_id');
                //->joinWith(['clinic']);
                $query->where(['clinic_admin.id' => $id]);
                return $query->one();
            }

            public static function getClinicAdminByUserId($id) {
                $query = User::find()
                        ->join('left join', 'clinic_admin', 'clinic_admin.user_id = user.id')
                        ->join('left join', 'clinic', 'clinic.id = clinic_admin.clinic_id');
                $query->where(['user.id' => $id]);
                return $query->one();
            }

            public static function UpdateClinicAdmin($id, $post) {
                $user = User::find()->where(['id' => $id])->one();
                $user->scenario = 'updateClinicAdmin';
                $user->updated_by = yii::$app->user->id;
                $user->user_role = $post['clinic_role'];
                $user->load($post, '');
                if (!$user->validate()) {
                    if ($user->hasErrors()) {   //added 
                        return $user;
                    }
                }

                if ($user->save()) {
                    $updateAddress = UserAddress::updateAddress($user->id, $post);
                    self::deleteAll(['user_id' => $user->id]);

                    $clinicAdmin = self::saveClinicAdminMultiple($post, $user->id);

                    return true;
                } else {
                    return false;
                    // return Utility::apiResponseError('clinic_admin_not_save');
                }
            }

            public static function updateClinicAdminDetail($post, $userId) {
                $model = self::find()->where(['user_id' => $userId])->one();
                $model->clinic_id = $post['clinic_id'];
                $model->load($post, '');
                if ($model->save()) {
                    return $model;
                } else {
                    return false;
                }
            }

            public static function markClinicFavUnfav($post, $userId) {
                if (isset($post['clinic_id']) && !empty($post['clinic_id'])) {
                    $record = self::find()->where(['user_id' => $userId, 'clinic_id' => $post['clinic_id']])->one();
                    if (!empty($record)) {
                        $record->is_favorite = ($post['is_favorite']) ? 1 : 0;
                        if ($record->save(false)) {
                            return true;
                        }
                        return Utility::apiError('201', 'invalid_param');
                    }
                }
                return Utility::apiError('201', 'invalid_param');
            }

        }
        