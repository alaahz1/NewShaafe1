<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "cart".
 *
 * @property integer $id
 * @property string $name
 * @property string $reason_of_visit
 * @property string $questionnaire
 * @property string $add_note
 * @property string $payment_at_booking
 * @property string $created_at
 * @property string $updated_at
 *
 * @property CartAppointment[] $cartAppointments
 * @property CartClinic[] $cartClinics
 * @property CartDoctors[] $cartDoctors
 */
class Cart extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'cart';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'reason_of_visit', 'questionnaire', 'add_note', 'payment_at_booking', 'created_at', 'updated_at'], 'required'],
            [['reason_of_visit', 'questionnaire', 'add_note', 'payment_at_booking'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['name'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'reason_of_visit' => 'Reason Of Visit',
            'questionnaire' => 'Questionnaire',
            'add_note' => 'Add Note',
            'payment_at_booking' => 'Payment At Booking',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCartAppointments()
    {
        return $this->hasMany(CartAppointment::className(), ['cart_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCartClinics()
    {
        return $this->hasMany(CartClinic::className(), ['cart_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCartDoctors()
    {
        return $this->hasMany(CartDoctors::className(), ['cart_id' => 'id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\CartQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\CartQuery(get_called_class());
    }
}
