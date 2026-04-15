<?php
namespace common\models;

use api\components\Utility;
use Yii;

use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\data\ActiveDataProvider;



/**
 * This is the model class for table "user_log".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $ip_address
 * @property string $created_at
 *
 * @property User $user
 */

class UserLog extends base\UserLog
{

    public $updated_at;
    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'user_log';
    }

    
    public function behaviors() {
        return [
            [
                'class' => TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'value' => new Expression('NOW()'),
            ],
//            [
//                'class' => \api\components\LoggableBehavior::className(),
//                'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
//                'ignorePrimaryKey' => true, // default false
//                'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
//                'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
//            ]
        ];
    }

    public static function find() {
        return new query\UserLogQuery(get_called_class());
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['user_id'], 'integer'],
            [['created_at'], 'safe'],
            [['ip_address'], 'string', 'max' => 20]
        ];
    }

    public function fields() {
        $oldfields = parent::fields();
        $fields = [
                'user' => function ($model) {
                  $user = $model->user->toArray();
                  $user['clinics'] = [];
                  if($user['user_role']=='clinic'){
                     $user['clinics'] = $model->user->clinics; 
                  } 
                  unset($user['password'], $user['auth_key'], $user['password_hash'], $user['password_reset_token']);
                         return $user;
                }
        ];
        return \yii\helpers\ArrayHelper::merge($oldfields, $fields);
    }

    public function getUser()
    {
        return \common\models\User::find()->where(['id' => $this->user_id])->one();
        //return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
    public function getClinic()
    {
        //return $this->hasOne(User::className(), ['id' => 'user_id']);
        return \common\models\User::find()->where(['id' => $this->user_id])->one();
    }
    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'ip_address' => 'Ip Address',
            'created_at' => 'Created At',
        ];
    }
            
    /**
     * Method saveLog
     *
     * @return void
     */
    public static function saveLog(){
        $model = new UserLog();
        $model->user_id = Yii::$app->user->id;
        $model->ip_address = $_SERVER['REMOTE_ADDR'];
        $model->save(false);

    }

    public static function sssgetlogdetail($data) {

        $query = self::find()
                ->join('JOIN', 'user', 'user_log.user_id = user.id')->notAdmin();
        if (isset($data['search']) && $data['search'] != "") {
            $query->bySearch($data['search']);
        }
        if (isset($data['clinic_id']) && $data['clinic_id'] != "") {
            $query->joinWith('clinic');
            $query->byClinicId($data['clinic_id']);
        }
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
             'pagination' => [
                    'pageSize' => !empty($data['page_size']) ? $data['page_size'] : 10,
                ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ]
            ],
        ]);

        if (!empty($dataProvider->getModels())) {
            $mainArray= [];
            foreach ($dataProvider->getModels() as $value) {
                $data = [];
                $data['created_at'] = Utility::converToTz($value->created_at, 'EST', 'UTC');
                $data['id'] = $value->id;
                $data['ip_address'] = $value->ip_address;
                $data['user'] = $value->user;
                $data['user_id'] = $value->user_id;
                $mainArray [] = $data;
            }
            $dataProvider->setModels($mainArray);
        }
        return $dataProvider;
    }

}
