<?php

namespace api\models;

use Yii;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
use yii\imagine;
use Imagine\Image\ImageInterface;
use Imagine\Image\ImagineInterface;
use Imagine\Image\ManipulatorInterface;

/**
 * This is the model class for table "doctor_waiting_room".
 *
 * @property integer $id
 * @property integer $doctor_id
 * @property string $file_name
 * @property string $file_type
 * @property string $created_at
 * @property string $status
 *
 * @property Doctor $doctor
 */
class ClinicWaitingRoom extends \common\models\ClinicWaitingRoom {

    public $file_path;
    public $file_embeded_name;

    public static function getWaitingRoomSettings($data) {
        $pageSize = !empty($data['page_size']) ? $data['page_size'] : 10;
        $user_id = yii::$app->user->id;
        
        if(isset($data['clinic_id']) && !empty($data['clinic_id'])){
            $clinicId = $data['clinic_id'];
        }else{
            $clinicId = \common\models\Clinic::find()->select('id')->where(['user_id'=>$user_id])->scalar();
        }
        if (!empty($clinicId)) {
            $qry = self::find()->where(['clinic_id' => $clinicId, 'status' => 'active']);
            $dataProvider = new ActiveDataProvider([
                'query' => $qry,
                'pagination' => isset($data['no_pagination']) ? false : ['pageSize' => $pageSize],
                'sort' => [
                    'defaultOrder' => [
                        'id' => SORT_DESC,
                        'created_at' => SORT_DESC,
                    ]
                ],
            ]);
            return $dataProvider;
        } else {
            return \api\components\Utility::apiResponseError('user_not_found');
        }
    }

    public static function deleteWaitingRoomFile($id) {
        $file = self::findOne($id);
        if ($file) {
            $status = self::deleteWaitingFile($file->file_name);
            if ($file->file_type == 'Embed Url') {
                $status = true;
            }
//            if ($status) {
            if ($file->delete()) {
                return \api\components\Utility::apiSuccess('file_delete');
            }
//            }
            return \api\components\Utility::apiResponseError('file_not_delete');
        } else {
            return \api\components\Utility::apiResponseError('file_not_foud_try_again');
        }
    }

    public static function deleteWaitingFile($file) {
        $file_path = './uploads/clinic/waiting_files/' . $file;
        if (!empty($file) && file_exists($file_path)) {
            if (unlink($file_path))
                return true;
        }
        return false;
    } 
//    public static function uploadWaitingRoomFile($post) {
//        $model = new \common\models\ClinicWaitingRoom();
//        $clinic_id = \common\models\Clinic::find()->select('id')->byUserId(\Yii::$app->user->id)->scalar();
//        $model->original_name = (isset($_FILES['file_name']['name'])) ? $_FILES['file_name']['name'] : '';
//        $model->clinic_id = $clinic_id;
//        $model->file_type = $post['file_type'];        
//        $model->scenario = 'insert';
//        if ($model->save()) {
//            return true;
//        } else {
//            return $model;
//        }
//    }
    
    
    public static function uploadWaitingRoomFile($post) {
        
        $ffmpeg = Yii::getAlias('@ffmpeg_url');
        
        $model = new \common\models\ClinicWaitingRoom();
        $clinic_id = \common\models\Clinic::find()->select('id')->byUserId(\Yii::$app->user->id)->scalar();
//        $model->setScenario('insert');
        $file = UploadedFile::getInstanceByName('file_name');

        $waitingFilePath = 'uploads/clinic/waiting_files/';
        if (!is_dir($waitingFilePath)) {
            mkdir($waitingFilePath, 0777, true);
        }
        $thumbPath = 'uploads/clinic/video_thumb/';
        if (!is_dir($thumbPath)) {
            mkdir($thumbPath, 0777, true);
        }

        $model->file_name = UploadedFile::getInstanceByName('file_name');
        $fileName = pathinfo($model->file_name, PATHINFO_FILENAME);
        $ext = pathinfo($model->file_name, PATHINFO_EXTENSION);

        $uploadFileName = preg_replace("/[^a-zA-Z0-9]/i", "", $fileName);
        $tempFileName = str_replace(" ", "", $uploadFileName);


        $fileName = $tempFileName . strtotime(date('Y-m-d H:i:s')) . '.' . $ext;
        $covertedFilName = $tempFileName . strtotime(date('Y-m-d H:i:s'));

        $model->file_name->saveAs('uploads/clinic/waiting_files/' . $fileName);
//        $aws = \common\models\Bucket::uploadImage('doctor/waiting_files', $fileName);
        
        if ($ext == 'mp4' || $ext == 'avi') {
            $model->file_name = $covertedFilName . ".mp4";
            $model->file_type = 'mp4';
        } else {
            $model->file_name = $fileName;
            $model->file_type = (isset($post['file_type']))?$post['file_type']:$ext;
        }

//        if ($ext == 'mp4' || $ext == 'avi') {
//            //folder path where video is saved
//            $video = Yii::getAlias('@webroot') . '/uploads/clinic/waiting_files/' . $fileName;
//            $newVideo = Yii::getAlias('@webroot') . '/uploads/clinic/waiting_files/' . $covertedFilName . ".mp4";
//            // folder path where thumb is saved , file name is saved with jpg extension
//            $image = Yii::getAlias('@webroot') . '/uploads/clinic/video_thumb/' . $covertedFilName . '.jpg';
//            // to create thumb form vidoe
//            $cmd = "$ffmpeg -i $video  -ss 00:00:03 -vframes 1  $image 2>&1";
//            exec($cmd, $output);
//            // to convert uploaded video into mp4
//            $cmd1 = "$ffmpeg -i $video -c:v libx264 -crf 19 $newVideo";
//            exec($cmd1, $output);
//            // to convert the thumb into 480x360 size
//            imagine\Image::thumbnail('uploads/clinic/video_thumb/' . $covertedFilName . '.jpg', 480, 360)->save('uploads/doctor/video_thumb/' . $covertedFilName . '.jpg', ['quality' => 100]);
//        }
        
        $model->original_name = (isset($_FILES['file_name']['name'])) ? $_FILES['file_name']['name'] : '';
        $model->clinic_id = $clinic_id;
        $model->file_type = $post['file_type'];        
//        $model->scenario = 'insert';
        if ($model->save()) {
            return true;
        } else {
            return $model;
        }
    }

    public static function saveEmbedUrl($post) {
        $model = new \common\models\CLinicWaitingRoom();
        $clinic_id = \common\models\Clinic::find()->select('id')->byUserId(\Yii::$app->user->id)->scalar();
        $model->file_name = $post['url'];
        $model->clinic_id = $clinic_id;
        $model->file_type = 'Embed Url';
        if ($model->save()) {
            return true;
        } else {
            return $model;
        }
    }

    public static function parseEmbedUrl($model) {
        $vidId = '';
        if ($model && $model->file_type == 'Embed Url') {

            if (strrpos($model->file_name, "youtube.com/watch?v=") !== false) {//https://m.youtube.com/watch?v=e3S9KINoH2M
                $vidId = substr($model->file_name, strrpos($model->file_name, 'youtube.com/watch?v=') + 20);
            } else if (strrpos($model->file_name, "youtube.com/watch/?v=") !== false) {//https://m.youtube.com/watch/?v=e3S9KINoH2M
                $vidId = substr($model->file_name, strrpos($model->file_name, 'youtube.com/watch/?v=') + 21);
            } else if (strrpos($model->file_name, "youtu.be") !== false) {
                $vidId = substr($model->file_name, strrpos($model->file_name, 'youtu.be') + 9);
            } else if (strrpos($model->file_name, "www.youtube.com/embed/") !== false) {
                $vidId = substr($model->file_name, strrpos($model->file_name, 'www.youtube.com/embed/') + 22);
            } else if (strrpos($model->file_name, "?v=") !== false) {// http://m.youtube.com/?v=tbBTNCfe1Bc
                //$scope.vidId = url.substr(url.indexOf("?v=") + 3, 11);
                $vidId = substr($model->file_name, strrpos($model->file_name, '?v=') + 14);
            } else {
                //console.warn("YouTubeUrlNormalize getVidId not a youTube Video: " + url);
                $vidId = null;
            }
            return $vidId;
        }
    }

}
