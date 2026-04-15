<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\BlockUsers]].
 *
 * @see \common\models\base\BlockUsers
 */
class BlockUsersQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\BlockUsers[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\BlockUsers|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }


    public function byUserId($user_id){
         return $this->andWhere('user_id = :user_id', ['user_id' => $user_id]);
    }

    public function byGreaterThanDate($date){
         return $this->andWhere(['>', 'created_at', $date ]);   
    }    
}
