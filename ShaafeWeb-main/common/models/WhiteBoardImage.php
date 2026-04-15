<?php

namespace common\models;

use Yii;
use yii\web\UploadedFile;

class WhiteBoardImage extends \yii\db\ActiveRecord {

    /**
     * @var UploadedFile
     */
    public $imageFile;

    public function rules() {
        return [
            [['imageFile'], 'safe'],
            [['imageFile'], 'file', 'skipOnEmpty' => false, 'extensions' => 'png, jpg, gif'],
        ];
    }

    public function uploadImage() {
        $uniquId = uniqid();
        if (!empty(UploadedFile::getInstanceByName('imageFile'))) {
            $this->imageFile = UploadedFile::getInstanceByName('imageFile');
            $imageName = $this->imageFile->baseName . '_' . $uniquId . '.' . $this->imageFile->extension;
            $this->imageFile->saveAs('uploads/whiteboard/' . $imageName);
            $aws = Bucket::uploadImage('whiteboard', $imageName);
            return $imageName;
        } else {
            return false;
        }
    }

}
