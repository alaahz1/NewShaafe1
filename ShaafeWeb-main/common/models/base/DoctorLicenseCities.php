<?php

namespace common\models\base;

use Yii;

/** 
 */
class DoctorLicenseCities extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'doctor_license_cities';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['doctor_license_id', 'city_id'], 'integer'],            
            [['created_at'], 'safe'],
            [['doctor_license_id'], 'exist', 'skipOnError' => true, 'targetClass' => DoctorLicense::className(), 'targetAttribute' => ['doctor_license_id' => 'id']],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => Cities::className(), 'targetAttribute' => ['city_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'doctor_license_id' => 'Doctor License ID',
            'city_id' => 'Cityy ID',            
            'created_at' => 'Created At',
        ];
    }
   

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCity()
    {
        return $this->hasOne(Cities::className(), ['id' => 'city_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctorLicense()
    {
        return $this->hasOne(DoctorLicense::className(), ['id' => 'doctor_license_id']);
    }
 
}
