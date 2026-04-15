<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
use \common\models\Speciality;
use api\components\Utility;

class Specialities extends Speciality {

   public static function getAllSpeciality() { 
        $data = Speciality::find()->byStatus()->orderBy('name')->all();       
        return $data;
    }

}
