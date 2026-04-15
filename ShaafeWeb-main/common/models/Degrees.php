<?php

namespace common\models;

use Yii;
use api\components\Utility;

/**
 * This is the model class for table "degrees".
 *
 * @property integer $id
 * @property string $degree_id
 * @property integer $language_id
 * @property string $degree
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Languages $language
 */
class Degrees extends base\Degrees {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'degrees';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['degree_id', 'language_id', 'degree', 'created_at', 'updated_at'], 'required'],
            [['language_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['degree_id', 'degree'], 'string', 'max' => 100],
            [['language_id'], 'exist', 'skipOnError' => true, 'targetClass' => Languages::className(), 'targetAttribute' => ['language_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'degree_id' => 'Degree ID',
            'language_id' => 'Language ID',
            'degree' => 'Degree',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLanguage() {
        return $this->hasOne(Languages::className(), ['id' => 'language_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\DegreesQuery the active query used by this AR class.
     */
    public static function find() {
        return new \common\models\query\DegreesQuery(get_called_class());
    }

    public static function getDegrees() {
        if (isset(\Yii::$app->language)) {
            $language = Utility::getLanguage(\Yii::$app->language);
            if (!empty($language)) {
                $degrees = self::find()->byLanguageId($language->id)->all();
                if (!empty($degrees)) {
                    $mainArray = [];
                    foreach ($degrees as $value) {
                        $data = [];
                        $data['id'] = $value->degree_id;
                        $data['label'] = $value->degree;
                        $mainArray[] = $data;
                    }
                    return $mainArray;
                }
            }else{
                return self::defaultDegrees();
            }
        } else {
            return self::defaultDegrees();
        }
    }

    public static function defaultDegrees() {
        $language = Languages::find()->byLanguageCode('en')->one();
        $degrees = self::find()->byLanguageId($language->id)->all();
        if (!empty($degrees)) {
            $mainArray = [];
            foreach ($degrees as $value) {
                $data = [];
                $data['id'] = $value->degree_id;
                $data['label'] = $value->degree;
                $mainArray[] = $data;
            }
            return $mainArray;
        }
    }

}
