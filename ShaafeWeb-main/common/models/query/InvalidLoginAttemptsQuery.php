<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\InvalidLoginAttempts]].
 *
 * @see \common\models\base\InvalidLoginAttempts
 */
class InvalidLoginAttemptsQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\InvalidLoginAttempts[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\InvalidLoginAttempts|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    public function byUserId($user_id){
         return $this->andWhere('user_id = :user_id', ['user_id' => $user_id]);
    }

    public function byTwoDates($start_date, $end_date){
         return $this->andWhere(['between', 'created_at', $start_date, $end_date ]);   
    }
}
