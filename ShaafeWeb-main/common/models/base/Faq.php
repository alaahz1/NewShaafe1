<?php

namespace common\models\base;
use Yii;

/**
 * This is the model class for table "clinic".
 *
 * @property integer $id
 * @property string $clinic_id
 * @property integer $user_id
 * @property string $clinic_name
 * @property integer $contact_name
 * @property integer $number_of_doctors
 * @property string $logo
 * @property string $created_at
 * @property string $updated_at
 *
 * @property User $user
 * @property DoctorClinics[] $doctorClinics
 */
class Faq extends \yii\db\ActiveRecord {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'faq';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['status'], 'required'],
            [['status'], 'strring'],
            [['created_at', 'updated_at'], 'safe']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At'
        ];
    }
    
    /**
     * @inheritdoc
     */
    public static function find() {
        return new \common\models\query\FaqQuery(get_called_class());
    }
    /**
     * @inheritdoc
     */
    public function getQuestionAnswers() {
        return $this->hasMany(FaqLanguage::className(), ['faq_id' => 'id']);
    }
}
