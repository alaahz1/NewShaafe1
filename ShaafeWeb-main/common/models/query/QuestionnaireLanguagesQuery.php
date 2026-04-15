<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\QuestionnaireLanguages]].
 *
 * @see \common\models\base\QuestionnaireLanguages
 */
class QuestionnaireLanguagesQuery extends \yii\db\ActiveQuery {
    /* public function active()
      {
      return $this->andWhere('[[status]]=1');
      } */

    /**
     * @inheritdoc
     * @return \common\models\base\QuestionnaireLanguages[]|array
     */
    public function all($db = null) {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\QuestionnaireLanguages|array|null
     */
    public function one($db = null) {
        return parent::one($db);
    }

    public function byLanguageId($id) {
        return $this->andWhere(['language_id'=>$id]);
    }
    public function byQuestionnairId($id) {
        return $this->andWhere(['questionnaire_id'=>$id]);
    }

}
