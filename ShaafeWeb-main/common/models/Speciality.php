<?php

namespace common\models;

use Yii;
use common\models\query\SpecialtyQuery;
use api\components\Utility;

/**
 * This is the model class for table "speciality".
 *
 * @property integer $id
 * @property string $name
 * @property string $status
 * @property string $created_at
 *
 * @property Doctor[] $doctors
 */
class Speciality extends \yii\db\ActiveRecord {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'speciality';
    }

    public static function find() {
        return new query\SpecialtyQuery(get_called_class());
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['status'], 'string'],
            [['created_at', 'primary_care'], 'safe'],
            [['name'], 'string', 'max' => 50],
        ];
    }

    public function behaviors() {
        return [
            // [
            //     'class' => \api\components\LoggableBehavior::className(),
            //     'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
            //     'ignorePrimaryKey' => true, // default false
            //     'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
            //     'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
            // ]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'status' => 'Status',
            'primary_care' => 'Primary Care',
            'created_at' => 'Created At',
        ];
    }

    public function fields() {        
        $fields1 = parent::fields();
        $fields = [
            'name' => function($model) {
                $name = $model->name;
               if (\Yii::$app->language) {
                   $language = Utility::getLanguage(\Yii::$app->language);
                   if (!empty($language)) {
                       if (!empty($language)) {
                           if (!empty($language)) {
                               $speciality = SpecialityLanguage::find()->byLanguageId($language->id)->bySpecialityId($model->id)->one();
                               if (!empty($speciality)) {
                                   $name = $speciality->speciality_name;
                               }
                           }
                       }
                   }
               }
                return $name;
            }
        ];
        return \yii\helpers\ArrayHelper::merge($fields1, $fields);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctors() {
        return $this->hasMany(Doctor::className(), ['specialty_id' => 'id']);
    }

}
