<?php

namespace api\modules\v1\controllers;

use yii;
use yii\helpers\ArrayHelper;
use api\components\Utility;
use common\models\CmsPages;
use common\models\Faq;

class CmsController extends \api\components\Controller {

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
                    'authenticator' => [
                        'except' => ['get-faq-page','get-pravacy-poilicy-page','get-terms-condition-page','get-about-us-page']
                    ],
        ]);
    }

    #-

    public function actionIndex() {
        return CmsPages::getAllPages();
    }

    /**
     * update CMS
     * @param type $id
     * @return type
     */
    public function actionUpdateCms($id) {
        $post = $this->requestParams;
        return CmsPages::updateCms($id, $post);
    }

    /**
     * View cms
     * @param type $id
     * @return type
     */
    public function actionDetail($id) {

        return CmsPages::detailCms($id);
    }

    /**
     * get faq list
     * @return type
     */
    public function actionFaq() {
        return Faq::getAllQuestions();
    }

    /**
     * Create new faq
     * @return type
     */
    public function actionCreateFaq() {
        return Faq::createFaq($this->requestParams);
    }

    /**
     * Faq Detail
     * @param type $id
     * @return type
     */
    public function actionFaqDetail($id) {

        return Faq::faqDetail($id);
    }

    /**
     * update CMS
     * @param type $id
     * @return type
     */
    public function actionUpdateFaq($id) {
        $post = $this->requestParams;
        return Faq::updateFaq($id, $post);
    }

    public function actionGetFaqPage() {
        return Faq::getAllQuestions();
    }
    
    public function actionGetPravacyPoilicyPage() {
        return CmsPages::geCmsPage('privacy_policy');
    }
    
    public function actionGetTermsConditionPage() {
        
        return CmsPages::geCmsPage('terms_and_condition');
    }
    
    public function actionGetAboutUsPage() {
        
        return CmsPages::geCmsPage('about_us');
    }

}
