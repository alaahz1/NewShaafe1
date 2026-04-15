<?php

namespace api\modules\v1\controllers;

use Yii;
use yii\data\ActiveDataProvider;
use api\components\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use api\models\Discharge;
use common\models\DischargeSummary;


/**
 * DischargeSummaryController implements the CRUD actions for DischargeSummary model.
 */
class DischargeSummaryController extends Controller
{
    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

   public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => []
                    ],
        ]);
    }
    /**
     * Lists all DischargeSummary models.
     * @return mixed
     */
    public function actionIndex()
    {
        return Discharge::getDischargeSummaryList($this->requestParams);
    }


    /**
     * Lists all DischargeSummary of clinic.
     * @return mixed
     */
    public function actionGetClinicDischargeSummaryList()
    {   
        return Discharge::getClinicDischargeSummaryList($this->requestParams);
    }


    /**
     * Creates a new DischargeSummary model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $post = $this->requestFormData;
        return Discharge::AddDischargeSummery($post);

    }

    public function actionAddAdminDischargeSummery()
    {
        $post = $this->requestFormData;
        return Discharge::AddDischargeSummery($post);

    }

    /**
     * Creates a new DischargeSummary model for clinic via clinic_admin.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionAddClinicDischargeSummery()
    {
        $post = $this->requestFormData;
        return Discharge::AddClinicDischargeSummery($post);

    }

    /**
     * Deletes an existing DischargeSummary model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        return Discharge::deleteSummary($id);
    }

    /**
     * Finds the DischargeSummary model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return DischargeSummary the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = DischargeSummary::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
