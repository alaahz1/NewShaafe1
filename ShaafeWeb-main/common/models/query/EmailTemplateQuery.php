<?php

namespace common\models\query;

use Yii;

class EmailTemplateQuery extends \yii\db\ActiveQuery {

    public function byId($id) {
        return $this->andWhere('id = :id', ['id' => $id]);
    }

    public function byTitle($title) {
//        $template = \common\models\EmailTemplate::find()->where(['title'=>$title])->one();
//        if(isset(\yii::$app->language) && !empty(\yii::$app->language)){
//            $language = \api\components\Utility::getLanguage(\yii::$app->language);
//            if(!empty($language)){
//                return \common\models\EmailTemplateLanguage::find()->where(['email_template_id'=>$template->id,'language_id'=>$language->id]);
//            }
//        }
        return $this->andWhere('title = :title', ['title' => $title]);
    }
    
    public function byUserId($user_id) {
        return $this->andWhere('clinic.user_id = :user_id', ['user_id' => $user_id]);
    }

    public function byUsername($username) {
        return $this->andWhere('user.username = :username', ['username' => $username]);
    }

    public function bySearch($keyword) {
        return $this->andFilterWhere(['or', ['like', 'user.username', $keyword]]);
    }

    public function byType($type) {
        return $this->andWhere('user.user_role = :user_role', ['user_role' => $type]);
    }

    public function byStatusNotDeleted($status) {
        return $this->andWhere('status !=:status', ['status' => $status]);
    }

    public function byNotStatus($status) {
        return $this->andWhere('status != :status', ['status' => $status]);
    }

}
