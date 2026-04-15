<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "cart_doctors".
 *
 * @property integer $id
 * @property integer $cart_id
 * @property integer $doctor_id
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Cart $cart
 * @property Doctor $doctor
 */
class CartDoctors extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'cart_doctors';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['cart_id', 'doctor_id', 'created_at', 'updated_at'], 'required'],
            [['cart_id', 'doctor_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['cart_id'], 'exist', 'skipOnError' => true, 'targetClass' => Cart::className(), 'targetAttribute' => ['cart_id' => 'id']],
            [['doctor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Doctor::className(), 'targetAttribute' => ['doctor_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'cart_id' => 'Cart ID',
            'doctor_id' => 'Doctor ID',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCart()
    {
        return $this->hasOne(Cart::className(), ['id' => 'cart_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctor()
    {
        return $this->hasOne(Doctor::className(), ['id' => 'doctor_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\CartDoctorsQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\CartDoctorsQuery(get_called_class());
    }
}
