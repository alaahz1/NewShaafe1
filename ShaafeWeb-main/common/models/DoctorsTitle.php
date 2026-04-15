<?php

namespace common\models;

use Yii;
use api\components\Utility;

/**
 * This is the model class for table "doctors_title".
 *
 * @property int $id
 * @property string $title_id
 * @property string $title
 * @property int $language_id
 * @property string $created_at
 * @property string $updated_at
 */
class DoctorsTitle extends base\DoctorsTitle {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'doctors_title';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['title_id', 'title', 'language_id', 'created_at', 'updated_at'], 'required'],
            [['title'], 'string'],
            [['language_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['title_id'], 'string', 'max' => 100],
            [['language_id'], 'exist', 'skipOnError' => true, 'targetClass' => Languages::className(), 'targetAttribute' => ['language_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'title_id' => 'Title ID',
            'title' => 'Title',
            'language_id' => 'Language ID',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\DoctorsTitleQuery the active query used by this AR class.
     */
    public static function find() {
        return new \common\models\query\DoctorsTitleQuery(get_called_class());
    }

    public function getLanguage() {
        return $this->hasOne(Languages::className(), ['id' => 'language_id']);
    }

    public static function getTitles() {
        if (isset(\Yii::$app->language) && !empty(\Yii::$app->language)) {
            $language = Utility::getLanguage(\Yii::$app->language);
            if (!empty($language)) {
                $titles = self::find()->byLanguageId($language->id)->all();
                if (!empty($titles)) {
                    $mainArray = [];
                    foreach ($titles as $value) {
                        $data = [];
                        $data['id'] = $value->title_id;
                        $data['label'] = $value->title;
                        $mainArray[] = $data;
                    }
                    return $mainArray;
                }
            }else{
               return self::defaultTitles();
            }
        } else {
            return self::defaultTitles();
        }
    }

    public static function defaultTitles() {
        $language = Languages::find()->byLanguageCode('en')->one();
        $titles = self::find()->byLanguageId($language->id)->all();
        if (!empty($titles)) {
            $mainArray = [];
            foreach ($titles as $value) {
                $data = [];
                $data['id'] = $value->title_id;
                $data['label'] = $value->title;
                $mainArray[] = $data;
            }
            return $mainArray;
        }
    }

}
