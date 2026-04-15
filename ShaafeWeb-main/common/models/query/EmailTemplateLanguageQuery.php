<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\EmailTemplateLanguage]].
 *
 * @see \common\models\base\EmailTemplateLanguage
 */
class EmailTemplateLanguageQuery extends \yii\db\ActiveQuery {
    /* public function active()
      {
      return $this->andWhere('[[status]]=1');
      } */

    /**
     * @inheritdoc
     * @return \common\models\base\EmailTemplateLanguage[]|array
     */
    public function all($db = null) {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\EmailTemplateLanguage|array|null
     */
    public function one($db = null) {
        return parent::one($db);
    }

    public function byLanguageId($id) {
        return $this->andWhere(['language_id' => $id]);
    }

    public function byEmailTemplateId($id) {
        return $this->andWhere(['email_template_id' => $id]);
    }

}
