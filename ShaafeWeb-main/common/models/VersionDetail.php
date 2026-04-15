<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;
use api\components\Utility;
//use lisi4ok\auditlog\behaviors\LoggableBehavior;

class VersionDetail extends base\VersionDetail
{

    public function behaviors() {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new \yii\db\Expression("'" . date('Y-m-d H:i:s') . "'"),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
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
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['version_type', 'version_code', 'version_name'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['version_type'], 'string', 'max' => 250],
            [['version_code', 'version_name'], 'string', 'max' => 50],
        ];
    }

    public static function updateVersion($post){ 
        if($post['token'] == 'rlQN5xwoQj0sOnj7SmMoBkYbJOdK4Uj-M-fWZ2E2TkVNquRWqEmEDD0LG0NjrjTW'){
            $versionDetail  =   VersionDetail::find()->where(
                                    [
                                        'version_type' => $post['version_type']
                                    ])->one();
            if(empty($versionDetail)){
                $versionDetail = new VersionDetail();
            }

            $versionDetail->version_type = $post['version_type'];
            $versionDetail->version_code = $post['version_code'];
            $versionDetail->version_name = $post['version_name'];
            $versionDetail->save(false);
            return true;
        }else{
            return Utility::apiError(201,'invalid_params');
        }
    }    

}
