<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\base\NotificationLanguages]].
 *
 * @see \common\models\base\NotificationLanguages
 */
class NotificationLanguagesQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\base\NotificationLanguages[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\base\NotificationLanguages|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    public function byLanguageId($id) {
        return $this->andWhere(['language_id' => $id]);
    }

    public function byNotificationId($id) {
        return $this->andWhere(['notification_id' => $id]);
    }    
}
