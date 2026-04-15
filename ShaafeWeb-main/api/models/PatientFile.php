<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
use common\models\PatientFiles;
use common\models\Patient;
use api\components\Utility;
use common\models\WebrtcLogFiles;

class PatientFile extends PatientFiles
{

    public $file_path;

    /**
     * add new discharge summary
     * @param type $post
     * @return UploadedFiles|boolean
     */
    public static function AddFile($post)
    {

        $model = new PatientFiles();
        $model->setScenario('insert');
        $patientId = Patient::getPatientIdByUserId();
        if (empty($patientId)) {
            Utility::apiResponseError('invalid_user_access');
        }
        $model->patient_id = $patientId;
        $model->original_name = (isset($_FILES['filename']['name'])) ? $_FILES['filename']['name'] : '';
        $model->attributes = $post;
        if ($model->save()) {
            return true;
        } else {
            return $model;
        }
    }


    /**
     * add new new medical record for patient
     * @param type $post
     * @return UploadedFiles|boolean
     */
    public static function AddPatientFile($post)
    {

        $model = new PatientFiles();
        $model->setScenario('insert');
        $patientId = $post['patient_id'];
        if (empty($patientId)) {
            Utility::apiResponseError('invalid_user_access');
        }
        $model->patient_id = $patientId;
        $model->original_name = (isset($_FILES['filename']['name'])) ? $_FILES['filename']['name'] : '';
        $model->attributes = $post;
        if ($model->save()) {
            return true;
        } else {
            return $model;
        }
    }

    /**
     * get all discharge summary list
     * @param type $data
     * @return type
     */
    public static function getPatientFileList($patientId, $timezone = 'UTC')
    {
        $pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
        if (!$patientId) {
            Utility::apiResponseError('invalid_user_access');
        }
        $qry = PatientFiles::find()->byPatientId($patientId)->byStatus('active');
        $dataProvider = new ActiveDataProvider([
            'query' => $qry,
            'pagination' => [
                'pageSize' => $pageSize,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                    'created_at' => SORT_DESC,
                ]
            ]
        ]);

        foreach ($dataProvider->getModels() as $obj) {
            $obj->created_at = date('Y-m-d H:i:s', strtotime(Utility::converToTz($obj->created_at, $timezone, 'UTC')));
        }

        return $dataProvider;
    }

    /**
     * delete a discharge summary
     * @param type $id
     * @return boolean
     */
    public static function deleteFile($id)
    {
        $model = self::findOne($id);
        if ($model) {
            $file = $model->filename;
            if ($model->delete()) {
                $path = Utility::checkPatientFileExist($file);

                if ($path) {
                    @unlink($path);
                    return true;
                }
                return true;
            }
        }
        return false;
    }

    public static function WebrtcLogFile($post)
    {

        $model = new WebrtcLogFiles();
        $model->setScenario('insert');
        $patientId = yii::$app->user->id;
        if (empty($patientId)) {
            Utility::apiResponseError('invalid_user_access');
        }
        $model->user_id = $patientId;
        $model->original_name = (isset($_FILES['filename']['name'])) ? $_FILES['filename']['name'] : '';
        $model->attributes = $post;
        if ($model->save()) {
            return true;
        } else {
            return $model;
        }
    }
}
