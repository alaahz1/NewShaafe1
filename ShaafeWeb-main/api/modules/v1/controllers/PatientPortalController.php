<?php

namespace api\modules\v1\controllers;

use Yii;
use yii\data\ActiveDataProvider;
use api\components\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use api\models\Portal;
use common\models\PatientPortal;


/**
 * PatientPortalController implements the CRUD actions for PatientPortal model.
 */
class PatientPortalController extends Controller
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
     * Lists all PatientPortal models.
     * @return mixed
     */
    public function actionIndex()
    {
        return Portal::getPatientPortalList($this->requestParams);
    }

    /**
     * Lists all PatientPortal of clinic.
     * @return mixed
     */
    public function actionGetClinicPatientPortalList()
    {   
        return Portal::getClinicPatientPortalList($this->requestParams);
    }

    /**
     * Displays a single PatientPortal model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new PatientPortal model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $post = $this->requestFormData;
        return Portal::AddPatientPortal($post);

    }


    /**
     * Creates a new PatientPortal model for clinic via clinic_admin.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionAddClinicPatientPortal()
    {
        $post = $this->requestFormData;
        return Portal::addClinicPatientPortal($post);

    }

    /**
     * Updates an existing PatientPortal model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing PatientPortal model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        return Portal::deletePortal($id);
    }

    /**
     * Finds the PatientPortal model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return PatientPortal the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = PatientPortal::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
