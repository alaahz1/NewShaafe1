<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "csv_users".
 *
 * @property int $id
 * @property string $file_name
 * @property string $user_type
 * @property string $status
 * @property string $total_recode
 * @property string $success
 * @property string $fail
 * @property string $fail_csv_url
 * @property string $success_csv_url
 * @property string $match_colums
 * @property string $created_at
 * @property string $updated_at
 */
class CsvUsers extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'csv_users';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [[ 'status'], 'required'],
            [['user_type', 'status', 'match_columns','download_token'], 'string'],
            [['created_at', 'updated_at', 'created_by', 'filename','original_name','total_record', 'success', 'fail','clinic_id','download_token'], 'safe'],
            [[ 'fail_csv_url', 'success_csv_url', 'original_name'], 'string', 'max' => 255]            
        ];
    }

    /**
     * @inheritdoc
     */
     public function attributeLabels() {
        return [
            'id' => 'ID',
            'file_name' => 'File Name',
            'created_by' => 'Created By',
            'original_name' => 'Original Name',
            'user_type' => 'User Type',
            'status' => 'Status',
            'total_record' => 'Total Record',
            'success' => 'Success',
            'fail' => 'Fail',
            'fail_csv_url' => 'Fail Csv Url',
            'success_csv_url' => 'Success Csv Url',
            'match_columns' => 'Match Columns',
            'clinic_id' => 'Clinic Id',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'download_token' => 'Download Token',
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\CsvUsersQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\CsvUsersQuery(get_called_class());
    }
    
    public function getCreatedBy()
    {
        //return $this->hasOne(User::className(), ['id' => 'created_by']);
        return \common\models\User::find()->where(['id' => $this->created_by])->one();
    }

}
