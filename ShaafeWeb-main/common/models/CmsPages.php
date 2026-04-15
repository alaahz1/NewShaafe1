<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;
use Exception;
use common\models\CmsPagesLanguage;
use api\components\Utility;

class CmsPages extends base\CmsPages
{

    public function rules()
    {
        return [
            [['status'], 'required'],
            [['created_at', 'updated_at', 'slug'], 'safe']
        ];
    }

    public static function find()
    {
        return new query\CmsQuery(get_called_class());
    }

    public function behaviors()
    {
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

    public function fields()
    {
        $fields = parent::fields();
        $fields1 = [

            'title' => function ($model) {
                $languageCode = '';
                if (Yii::$app->request->get('lang')) {
                    $languageCode = (Yii::$app->request->get('lang')) ? Yii::$app->request->get('lang') : 'en';
                } else {
                    $languageCode = isset(\Yii::$app->language) ? \Yii::$app->language : 'en';
                }
                $language =  Utility::getLanguage($languageCode);
                if (!empty($language)) {
                    $langId = $language->id;
                } else {
                    $langId = 1;
                }
                $name = '';
                $title = CmsPagesLanguage::find()->where(['language_id' => $langId, 'cms_id' => $model->id])->one();
                if (!empty($title)) {
                    $name = $title->title;
                }
                return $name;
            },
            'content' => function ($model) {

                $languageCode = '';
                if (Yii::$app->request->get('lang')) {
                    $languageCode = (Yii::$app->request->get('lang')) ? Yii::$app->request->get('lang') : 'en';
                } else {
                    $languageCode = isset(\Yii::$app->language) ? \Yii::$app->language : 'en';
                }
                $language =  Utility::getLanguage($languageCode);
                
                if (!empty($language)) {
                    $langId = $language->id;
                } else {
                    $langId = 1;
                }
                $name = '';
                $title = CmsPagesLanguage::find()->where(['language_id' => $langId, 'cms_id' => $model->id])->one();
                if (!empty($title)) {
                    $name = $title->content;
                }
                return $name;
            },
            'pages' => function ($model) {
                return $model->pages;
            },
            'language_key' => function ($model) {
                $languageCode = '';
                if (Yii::$app->request->get('lang')) {
                    $languageCode = (Yii::$app->request->get('lang')) ? Yii::$app->request->get('lang') : 'en';
                } else {
                    $languageCode = isset(\Yii::$app->language) ? \Yii::$app->language : 'en';
                }
                $language =  Utility::getLanguage($languageCode);
                
                if (!empty($language)) {
                    $langId = $language->id;
                } else {
                    $langId = 1;
                }
                return $langId;
            }
        ];
        return ArrayHelper::merge($fields1, $fields);
    }

    public static function getAllPages()
    {
        return self::find()->all();
    }

    /**
     * Update cms
     * @param type $id
     * @param type $post
     * @return boolean|Exception
     */
    public static function updateCms($id, $post)
    {

        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();
        try {
            $cms = self::find()->where(['id' => $id])->one();
            if (!empty($cms)) {
                CmsPagesLanguage::deleteAll(['cms_id' => $id]);
                if (!empty($post['formData'])) {
                    foreach ($post as $value) {
                        if (isset($value['en']) && !empty($value['en'])) {
                            $page = new CmsPagesLanguage;
                            $language = Utility::getLanguage('en');
                            $page->cms_id = $id;
                            $page->content = $value['en']['content'];
                            $page->title = $value['en']['title'];
                            $page->language_id = !empty($language) ? $language->id : 1;
                            $page->save();
                        }
                        if (isset($value['ar']) && !empty($value['ar'])) {
                            $page = new CmsPagesLanguage;
                            $language = Utility::getLanguage('ar');
                            $page->cms_id = $id;
                            $page->content = $value['ar']['content'];
                            $page->title = $value['ar']['title'];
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
    public static function detailCms($id)
    {

        return CmsPagesLanguage::find()->where(['cms_id' => $id])->all();
    }
    /**
     * Get cms page for frontent
     * @param type $slug
     * @return type
     */
    public static function geCmsPage($slug)
    {
        return self::find()->where(['slug' => $slug])->one();
    }
}
