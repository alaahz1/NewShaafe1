<?php

namespace common\models;

use Yii;
use yii\web\UploadedFile;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use api\components\Utility;
use common\models\Bucket;

class CsvUsers extends base\CsvUsers {

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['file_name', 'status'], 'required'],
            [['user_type', 'status', 'match_columns', 'download_token'], 'string'],
            [['created_at', 'updated_at', 'filename', 'created_by', 'original_name', 'total_record', 'success', 'fail', 'clinic_id', 'download_token'], 'safe'],
            [['fail_csv_url', 'success_csv_url', 'original_name'], 'string', 'max' => 255],
            ['file_name', 'file', 'skipOnEmpty' => true, 'checkExtensionByMimeType' => false, 'extensions' => ['xls', 'csv'], 'on' => ['insert']],
        ];
    }

    public function behaviors() {
        return [
            [
                'class' => TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => Utility::getCurrentTimeZone('UTC'),
            ],
            [
                'class' => ImageBehavior::className(),
                'attribute' => 'file_name',
                'folder' => 'csv-users',
                'instanceByName' => true,
                'scenarios' => ['insert'],
                'createThumbsOnSave' => false,
                'path' => '@webroot/uploads/csv-users',
                'url' => '@webroot/uploads/csv-users'
            ],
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
     * @descH function will use to upload csv of patient 
     * @param type $userId logged in user id
     * @param type $post csv file
     * @return boolean
     */
    public static function uploadCsv($post, $userId) {
        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();

        try {
            $file = $_FILES;
            $model = new CsvUsers();
            $model->scenario = 'insert';
            if (!empty($file)) {
                $orginalName = $file['file_name']['name'];
                $model->user_type = $post['user_type'];
                $model->status = 'uploaded';
                $model->created_by = $userId;
                $model->original_name = $orginalName;
                if ($model->save()) {
                    $transaction->commit();
                    return true;
                }
                return false;
            }
            return false;
        } catch (\Exception $e) {
            $transaction->rollback();
            return Utility::apiError('201', 'invalid_params');
        }
    }

    public static function allUploadedCsv($userId, $post) {
        $pageSize = !empty($post['page_size']) ? $post['page_size'] : 10;
        $query = self::find()->where(['created_by' => $userId]);

        if (\yii::$app->user->identity->user_role == 'admin') {
            $query = self::find();
        }
        if (isset($post['file_name']) && $post['file_name'] != '') {
            $query->andWhere(['like', 'original_name', $post['file_name']]);
        }

        if (isset($post['status']) && $post['status'] != '') {
            $query->andWhere(['status' => $post['status']]);
        }

        if (!empty($post['from_date']) && empty($post['to_date'])) {
            $query->andWhere(" DATE(created_at) = '" . $post['from_date'] . "'");
        }

        if (!empty($post['from_date']) && !empty($post['to_date'])) {
            $query->andWhere("(DATE(created_at) >= '" . $post['from_date'] . "' AND DATE(created_at) <= '" . $post['to_date'] . "')");
        }
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $pageSize,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                    'created_at' => SORT_DESC,
                ]
            ],
        ]);
        return $dataProvider;
    }

    /**
     * @descH function will use to get uploaded csv columns
     * @param type $id
     * @return boolean
     */
    public static function csvHeaderColums($id) {
        $data = self::find()->byId($id)->byStatus('uploaded')->one();
        if (!empty($data)) {
             if (($getfile = fopen('uploads/csv-users/' . $data->file_name, "r")) !== false) {
//            if (($getfile = fopen(Bucket::registerStreamWrapper($data->file_name, 'csv-users'), "r")) !== false) {
                $csvFile = fgetcsv($getfile);
                if (!empty($csvFile)) {

                    $headers = array_unique($csvFile);
                    $headers = preg_replace("/[^a-zA-Z0-9*_ ]+/", "", $headers);
                    $res = ['headers' => $headers, 'filename' => $data->original_name];
                    return $res;
                }

                fclose($getfile);
            }
        } else {
            return false;
        }
    }

    /**
     * @descH function will to save matched columns of csv 
     * @param type $post 
     * @return type
     */
    public static function proceedCsv($post) {
        if (isset($post['id'])) {
            $record = self::find()->byId($post['id'])->byStatus('uploaded')->one();
            if (!empty($record)) {
                $record->match_columns = json_encode($post['columns']);
                $record->clinic_id = $post['clinicId'];
                $record->status = 'pending';
                if ($record->save(false)) {
                    return $record;
                }
            }
            return Utility::apiError('201', 'invalid_params');
        }
        return Utility::apiError('201', 'invalid_params');
    }

}
