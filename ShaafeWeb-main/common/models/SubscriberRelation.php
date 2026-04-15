<?php

namespace common\models;

use Yii;


class SubscriberRelation extends base\SubscriberRelation
{
    

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['relation', 'created_at', 'updated_at'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['relation'], 'string', 'max' => 30],
        ];
    }

    
}
