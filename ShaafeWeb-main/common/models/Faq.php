<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;
use Exception;
use api\components\Utility;
use common\models\FaqLanguage;

class Faq extends base\Faq {
    
    
    
    

    public function rules() {
        return [
            [['status'], 'required'],
            [['created_at', 'updated_at'], 'safe']
        ];
    }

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
        ];
    }

    public function fields() {
        $fields = parent::fields();
        $fields1 = [
            'question' => function ($model) {
                $language = isset(\Yii::$app->language)? Utility::getLanguage(\Yii::$app->language): Utility::getLanguage('en');
                if(!empty($language)){
                    $langId = $language->id;
                }else{
                    $langId = 1;
                }
                $name = '';
                $question = FaqLanguage::find()->where(['language_id' => $langId, 'faq_id' => $model->id])->one();
                if (!empty($question)) {
                    $name = $question->question;
                }
                return $name;
            },
            'answer' => function ($model) {
                 $language = isset(\Yii::$app->language)? Utility::getLanguage(\Yii::$app->language): Utility::getLanguage('en');
                if(!empty($language)){
                    $langId = $language->id;
                }else{
                    $langId = 1;
                }
                $name = '';
                $question = FaqLanguage::find()->where(['language_id' => $langId, 'faq_id' => $model->id])->one();
                if (!empty($question)) {
                    $name = $question->answer;
                }
                return $name;
            },
            'questions' => function($model) {
                return $model->questionAnswers;
            }
                ];
                return ArrayHelper::merge($fields1, $fields);
            }

            /**
             * get all questions
             * @return type
             */
            public static function getAllQuestions() {
                return Faq::find()->all();
            }

            /**
             * Create new
             * @param type $post
             * @return boolean|Exception
             */
            public static function createFaq($post) {
                $connection = \Yii::$app->db;
                $transaction = $connection->beginTransaction();
                try {
                    $faq = new Faq();
                    $faq->status = 'active';
                    if ($faq->save()) {
                        if (!empty($post['formData'])) {
                            foreach ($post as $value) {
                                if (isset($value['en']) && !empty($value['en'])) {
                                    $faqLan = new FaqLanguage();
                                    $language = Utility::getLanguage('en');
                                    $faqLan->faq_id = $faq->id;
                                    $faqLan->question = $value['en']['question'];
                                    $faqLan->answer = $value['en']['answer'];
                                    $sssssssaqLan->language_id = !empty($language) ? $language->id : 1;
                                    $faqLan->save();
                                }
                                if (isset($value['ar']) && !empty($value['ar'])) {
                                    $faqLan = new FaqLanguage();
                                    $language = Utility::getLanguage('ar');
                                    $faqLan->faq_id = $faq->id;
                                    $faqLan->question = $value['ar']['question'];
                                    $faqLan->answer = $value['ar']['answer'];
                                    $faqLan->language_id = !empty($language) ? $language->id : 1;
                                    $faqLan->save();
                                }
                            }
                            $transaction->commit();
                            return true;
                        }
                        $transaction->rollback();
                        return false;
                    }
                    $transaction->rollback();
                    return false;
                } catch (Exception $ex) {
                    $transaction->rollback();
                    print_r($ex); die;
                    return $ex;
                }
            }

            /**
             * Update cms
             * @param type $id
             * @param type $post
             * @return boolean|Exception
             */
            public static function updateFaq($id, $post) {

                $connection = \Yii::$app->db;
                $transaction = $connection->beginTransaction();
                try {
                    $cms = self::find()->where(['id' => $id])->one();
                    if (!empty($cms)) {
                        FaqLanguage::deleteAll(['faq_id' => $id]);
                        if (!empty($post['formData'])) {
                            foreach ($post as $value) {
                                if (isset($value['en']) && !empty($value['en'])) {
                                    $page = new FaqLanguage;
                                    $language = Utility::getLanguage('en');
                                    $page->faq_id = $id;
                                    $page->question = $value['en']['question'];
                                    $page->answer = $value['en']['answer'];
                                    $page->language_id = !empty($language) ? $language->id : 1;
                                    $page->save();
                                }
                                if (isset($value['ar']) && !empty($value['ar'])) {
                                    $page = new FaqLanguage;
                                    $language = Utility::getLanguage('ar');
                                    $page->faq_id = $id;
                                    $page->question = $value['ar']['question'];
                                    $page->answer = $value['ar']['answer'];
                                    $page->language_id = !empty($language) ? $language->id : 1;
                                    $page->save();
                                }
                            }
                            $transaction->commit();
                            return true;
                        }

                        $transaction->rollback();
                        return false;
                    }
                    $transaction->rollback();
                    return false;
                } catch (Exception $ex) {
                    $transaction->rollback();
                    return $ex;
                }
            }

            /**
             * Get cms detail
             * @param type $id
             * @return type
             */
            public static function faqDetail($id) {

                return FaqLanguage::find()->where(['faq_id' => $id])->all();
            }

        }
        