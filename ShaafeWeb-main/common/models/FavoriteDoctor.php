<?php

namespace common\models;

use Yii;
use api\components\Utility;

/**
 * This is the model class for table "favorite_doctor".
 *
 * @property integer $id
 * @property integer $patient_id
 * @property integer $doctor_id
 * @property integer $is_favorite
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Patient $patient
 * @property Doctor $doctor
 */
class FavoriteDoctor extends base\FavoriteDoctor {

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'favorite_doctor';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['patient_id', 'doctor_id', 'created_at', 'updated_at'], 'required'],
            [['patient_id', 'doctor_id', 'is_favorite'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['patient_id'], 'exist', 'skipOnError' => true, 'targetClass' => Patient::className(), 'targetAttribute' => ['patient_id' => 'id']],
            [['doctor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Doctor::className(), 'targetAttribute' => ['doctor_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'patient_id' => 'Patient ID',
            'doctor_id' => 'Doctor ID',
            'is_favorite' => 'Is Favorite',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function behaviors() {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new \yii\db\Expression("'" . date('Y-m-d H:i:s') . "'"),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
            ],
            [
                'class' => \api\components\LoggableBehavior::className(),
                'ignoredAttributes' => ['created_at', 'updated_at', 'created_by', 'updated_by'], // default []
                'ignorePrimaryKey' => true, // default false
                'ignorePrimaryKeyForActions' => ['insert', 'update'], //default [] Note: (if ignorePrimaryKey set to true, ignorePrimaryKeyForActions is empty will apply for all)
                'dateTimeFormat' => 'Y-m-d H:i:s', // default 'Y-m-d H:i:s'
            ]
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPatient() {
        return $this->hasOne(Patient::className(), ['id' => 'patient_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDoctor() {
        return $this->hasOne(Doctor::className(), ['id' => 'doctor_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\FavoriteDoctorQuery the active query used by this AR class.
     */
    public static function find() {
        return new \common\models\query\FavoriteDoctorQuery(get_called_class());
    }

    /**
     * @param type $doctorId
     * @param type $patientId
     * @descH function use for make favorite or unfavorite a doctor by patient 
     */
    public static function makeFavorite($doctorId, $patientId) {
        if(\yii::$app->user->identity->user_role=='patient'){
        if (!empty($doctorId) && !empty($patientId)) {
            $isDoctor = Doctor::find()->byId($doctorId)->one();
            $isPatient = Patient::find()->byId($patientId)->one();
            if (!empty($isDoctor) && !empty($isPatient)) {
                $model = self::find()->where(['doctor_id' => $doctorId, 'patient_id' => $patientId])->one();
                if (!empty($model)) {
                    $model->is_favorite = ($model->is_favorite === 1) ? 0 : 1;
                } else {
                    $model = new FavoriteDoctor();
                    $model->doctor_id = (int) $doctorId;
                    $model->patient_id = (int) $patientId;
                    $model->is_favorite = 1;
                }
                if ($model->save(false)) {
                    return [
                        'doctor_id' => $model->doctor_id,
                        'patient_id' => $model->patient_id,
                        'is_favorite' => $model->is_favorite,
                    ];
                }
                return Utility::apiError('201', 'invalid_params');
            }
            return Utility::apiError('201', 'invalid_params');
        }
        return Utility::apiError('201', 'invalid_params');
        }
        return Utility::apiError('403', 'invalid_user_access');
    }

}
