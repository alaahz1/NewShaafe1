<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "cart_clinic".
 *
 * @property integer $id
 * @property integer $cart_id
 * @property integer $clinic_id
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Cart $cart
 * @property Clinic $clinic
 */
class CartClinic extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'cart_clinic';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['cart_id', 'clinic_id', 'created_at', 'updated_at'], 'required'],
            [['cart_id', 'clinic_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['cart_id'], 'exist', 'skipOnError' => true, 'targetClass' => Cart::className(), 'targetAttribute' => ['cart_id' => 'id']],
            [['clinic_id'], 'exist', 'skipOnError' => true, 'targetClass' => Clinic::className(), 'targetAttribute' => ['clinic_id' => 'id']],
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
            'clinic_id' => 'Clinic ID',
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
    public function getClinic()
    {
        return $this->hasOne(Clinic::className(), ['id' => 'clinic_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\CartClinicQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\CartClinicQuery(get_called_class());
    }
}
