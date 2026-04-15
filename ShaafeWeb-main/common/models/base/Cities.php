<?php

namespace common\models\base;

use Yii;

class Cities extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'cities';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id','country_id'], 'integer'],
            [['name','status'], 'string'],
            [['created_at'], 'safe'],            
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'country_id' => 'County ID',
            'name' => 'name',
            'status' => 'Status',
            'created_at' => 'Created At',
        ];
    }
    
}
