<?php

namespace common\models;

use Yii;
use yii\web\UploadedFile;

class UploadChatFile extends \yii\db\ActiveRecord {

    /**
     * @var UploadedFile
     */
    public $filename;

    public function rules() {
        return [
            [['filename'], 'safe'],
            [['filename'], 'file', 'skipOnEmpty' => false, 'extensions' => 'png, jpg, gif, pdf, xls, csv'],            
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
    

    public function UploadFile() {
        $uniquId = uniqid();
        
        if (!empty(UploadedFile::getInstanceByName('filename'))) {
            $this->filename = UploadedFile::getInstanceByName('filename');
            if(strtolower($this->filename->extension) == 'mp4'){
                return FALSE;
            }
            $imageName = $this->filename->baseName . '_' . $uniquId . '.' . $this->filename->extension;
            $this->filename->saveAs('uploads/chatFile/' . $imageName);
            $aws = Bucket::uploadImage('chatFile', $imageName);
              return $imageName;
        } else {
            return false;
        }
    }

}
