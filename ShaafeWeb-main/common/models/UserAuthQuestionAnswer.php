<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use api\components\Utility;

/**
 * This is the model class for table "user_auth_question_answer".
 *
 * @property int $id
 * @property int $user_id
 * @property int $question_id
 * @property string $answer
 * @property string $created_at
 * @property string $update_at
 *
 * @property User $user
 * @property AuthQuestions $question
 */
class UserAuthQuestionAnswer extends base\UserAuthQuestionAnswer
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'user_auth_question_answer';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'question_id', 'answer'], 'required'],
            [['user_id', 'question_id'], 'integer'],
            [['answer'], 'string'],
            [['created_at', 'update_at'], 'safe'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            [['question_id'], 'exist', 'skipOnError' => true, 'targetClass' => AuthQuestions::className(), 'targetAttribute' => ['question_id' => 'id']],
        ];
    }
    
     public function behaviors() {
        return [
            [
                'class' => TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new Expression('NOW()'),
            ],
        ];
    }
    
    public function fields() {
        $field = [
            'id',
            'question_id',
            'question'=>function($model){
            return $model->question;
          },  
        ];
        return $field;
    }

    public static function getUserQuestions($userId){
       $userQuestionAns = self::find()->byUserId($userId)->orderBy(new Expression('rand()'))->limit(2)->all();
       if(!empty($userQuestionAns)){
           return $userQuestionAns;
       }else{
           
           return AuthQuestions::find()->all();
       }
    }
    
    public static function saveQuestionsAns($post,$userId){
        if(!empty($post)){       
            $key = \yii::$app->params['encrypt_key'];
            foreach ($post as $value){
                $model = new common\models\UserAuthQuestionAnswer();
                $model->question_id = $value['id'];
                $model->user_id = $userId;
                $model->answer = new \yii\db\Expression('AES_ENCRYPT("'.$value['answer'].'","'.$key.'")');
                $model->save(false);
            }
            return true;
        }
        return false;
    }
    
    public static function checkAnswer($post,$userId){
        $isUsersExiext = self::find()->byUserId($userId)->all();
        if(!empty($isUsersExiext)){
            if(!empty($post)){
                
            }
            return Utility::apiError('201', 'invalid_params');
        }
        return Utility::apiError('401', 'invalid_user');
    }
    
}
