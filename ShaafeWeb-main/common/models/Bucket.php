<?php

namespace common\models;

use Yii;
use Aws\S3\S3Client;
use Aws\S3\Exception\S3Exception;
use Aws\Exception\AwsException;
use common\models\resize;
use yii\imagine;

/**
 * Bucket Model
 * used to move file to aws s3 bucket
 */
class Bucket extends \yii\base\Model {

    public function rules() {
        return [
        ];
    }

    public static function uploadBehaviourImage($imageObj) {
         
        if (!empty($imageObj->UploadedFile->name)) { 
            if (!empty($imageObj->path)) {
                $pathImg = self::putObjectInBucket($imageObj, $imageObj->path, 'original');
            }
            if (!empty($imageObj->thumbPath) && $imageObj->createThumbsOnSave) {
                $thumbImg = self::generateImageThumb(150, '', 70, $imageObj->UploadedFile->tempName, 'thumb-' . $imageObj->UploadedFile->name);
                $thumb150Img = self::putObjectInBucket($imageObj, $thumbImg, 'thumb150');
            }

            if (!empty($imageObj->thumb250) && $imageObj->createThumbsOnSave) {
                $thumbImg = self::generateImageThumb(250, 250, 100, $imageObj->UploadedFile->tempName, 'thumb-250' . $imageObj->UploadedFile->name);
                $thumb250Img = self::putObjectInBucket($imageObj, $thumbImg, 'thumb250');
            }
            return true;
        }
        return false;
    }

    public static function putObjectInBucket($imageObj, $thumbImg, $type) {

        try {
            $acl = 'private';
            if(isset($imageObj->folder) && $imageObj->folder == 'doctor/waiting_files'){
                $acl = 'public-read';
            }
            
            if(isset($imageObj->folder) && $imageObj->folder == 'clinic/waiting_files'){
                $acl = 'public-read';
            }
            
            $bucketName = \yii::$app->params['bucketName'];
            if ($type == 'original') {
                $bucketArray = array(
                    'Bucket' => $bucketName,
                    'Key' => 'uploads/' . $imageObj->folder . '/' . @$imageObj->UploadedFile->name,
                    'SourceFile' => $imageObj->UploadedFile->tempName,
                    'ACL' => $acl
                );
            } elseif ($type == 'thumb150') {
                $bucketArray = array(
                    'Bucket' => $bucketName,
                    'Key' => 'uploads/' . $imageObj->folder . '/thumb/thumb-' . $imageObj->UploadedFile->name,
                    'SourceFile' => $thumbImg,
                    'ACL' => $acl);
            } else {
                $bucketArray = array(
                    'Bucket' => $bucketName,
                    'Key' => 'uploads/' . $imageObj->folder . '/thumb250/thumb-250' . $imageObj->UploadedFile->name,
                    'SourceFile' => $thumbImg,
                    'ACL' => $acl);
            }

            $s3 = S3Client::factory(
                            array(
                                'credentials' => array(
                                    'key' => \yii::$app->params['aws_key'],
                                    'secret' => \yii::$app->params['aws_secret_key']
                                ),
                                'version' => 'latest',
                                'region' => 'me-south-1'
                            )
            );
            return $s3->putObject(
                            $bucketArray
            );
        } catch (\Exception $e) {
            return false;
        }
    }

    public static function deleteObject($imageObj) {
        $s3 = S3Client::factory(
                        array(
                            'credentials' => array(
                                'key' => \yii::$app->params['aws_key'],
                                'secret' => \yii::$app->params['aws_secret_key']
                            ),
                            'version' => 'latest',
                            'region' => 'me-south-1'
                        )
        );
        $bucketName = \yii::$app->params['bucketName'];
        $className = get_class($imageObj->owner);
        $model = $className::find()->where(['id' => $imageObj->owner->id])->one();
        $key = 'uploads/' . $imageObj->folder . '/' . $model->{$imageObj->attribute};
        $response = $s3->doesObjectExist($bucketName, $key);
        if ($response) {
            $result = $s3->deleteObject(array(
                'Bucket' => $bucketName,
                'Key' => $key
            ));
            return true;
        }
        return false;
    }

    public static function generateImageThumb($width, $height, $quality, $path, $imageName) {
        $width = $width;
        $height = $height;
        $quality = $quality;
        $mode = 'inset';
        $thumbPath = '/tmp/' . $imageName;
        
        if (!$width || !$height) {
            $image = \yii\imagine\Image::getImagine()->open($path);
            $ratio = $image->getSize()->getWidth() / $image->getSize()->getHeight();
            if ($width) {
                $height = ceil($width / $ratio);
            } else {
                $width = ceil($height * $ratio);
            }
        }
        // Fix error "PHP GD Allowed memory size exhausted".
        
        ini_set('memory_limit', '512M');
        \yii\imagine\Image::thumbnail($path, $width, $height, $mode)->save($thumbPath, ['quality' => $quality]);
        return $thumbPath;
    }

    public static function checkImageExist($image, $folder, $src, $thumb) {
        try {
            
            Yii::$app->response->format = 'text/html';
            $bucketName = \yii::$app->params['bucketName'];
            $s3 = S3Client::factory(
                            array(
                                'credentials' => array(
                                    'key' => \yii::$app->params['aws_key'],
                                    'secret' => \yii::$app->params['aws_secret_key']
                                ),
                                'version' => 'latest',
                                'region' => 'me-south-1'
                            )
            );

            if ($thumb == 'yes') {
                $key = 'uploads/' . $folder . '/thumb/thumb-' . $image;
                $response = $s3->doesObjectExist($bucketName, $key);
                if($response){
                    $result = $s3->getObject(array(
                        'Bucket' => $bucketName,
                        'Key' => $key
                    ));                    
                    header("Content-Type: {$result['ContentType']}");
                    header("Content-length: {$result['ContentLength']}");
                    echo $result['Body'];
                    die;
                }else{
                    echo "";
                    die;
                }
                
            } else {
                $key = 'uploads/' . $folder . '/' . $image;
                $response = $s3->doesObjectExist($bucketName, $key);
                if($response){
                    $result = $s3->getObject(array(
                        'Bucket' => $bucketName,
                        'Key' => $key
                    ));                    
                    header("Content-Type: {$result['ContentType']}");
                    header("Content-length: {$result['ContentLength']}");
                    echo $result['Body'];
                    die;
                }else{
                    echo "";
                    die;
                }                
            }
            //return $src;
        } catch (S3Exception $e) {
            echo $e->getMessage() . "\n";
        }
    }

    public static function checkImageExistCmd($image, $folder, $src) {
        try {
            
            $bucketName = \yii::$app->params['bucketName'];
            $s3 = S3Client::factory(
                            array(
                                'credentials' => array(
                                    'key' => \yii::$app->params['aws_key'],
                                    'secret' => \yii::$app->params['aws_secret_key']
                                ),
                                'version' => 'latest',
                                'region' => 'me-south-1'
                            )
            );
            
            $key = 'uploads/' . $folder . '/' . $image;
            $response = $s3->doesObjectExist($bucketName, $key);

            if($response){
                $result = $s3->getObjectUrl($bucketName,$key);                    
                return $result;
            }              
            
            return $src;
        } catch (\Exception $e) {
            return $src;
        }
    }

    public static function uploadImage($folderName, $imageName) {
        try {
            $bucketName = \yii::$app->params['bucketName'];
            $file = $_FILES;
            $s3 = S3Client::factory(
                            array(
                                'credentials' => array(
                                    'key' => \yii::$app->params['aws_key'],
                                    'secret' => \yii::$app->params['aws_secret_key']
                                ),
                                'version' => 'latest',
                                'region' => 'me-south-1'
                            )
            );

            if (!empty($folderName)) {
                $imageObject = $s3->putObject(
                        array(
                            'Bucket' => $bucketName,
                            'Key' => 'uploads/' . $folderName . '/' . $imageName,
                            'SourceFile' => '../../api/web/uploads/' . $folderName . '/' . $imageName,
                            'ACL' => 'private'
                        )
                );
            }
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * used to register stream for file read and write operation
     * and return stream s3 url
     * note: must use fclose after using this stream 
     */
    public static function registerStreamWrapper($file, $folder) {
        try {
            $bucketName = \yii::$app->params['bucketName'];
            $key = 'uploads/' . $folder . '/' . $file;
            $s3 = S3Client::factory(
                            array(
                                'credentials' => array(
                                    'key' => \yii::$app->params['aws_key'],
                                    'secret' => \yii::$app->params['aws_secret_key']
                                ),
                                'version' => 'latest',
                                'region' => 'me-south-1'
                            )
            );

            $s3->registerStreamWrapper();
            return "s3://$bucketName/$key";
            
        } catch (\Exception $e) {
            print_r($e);die;
        }
    }
    /**
     * -check object is exist or not
     * -and return s3 object 
     */
    public static function isFileExist($file, $folder) {
        try {
            $bucketName = \yii::$app->params['bucketName'];
            $s3 = S3Client::factory(
                            array(
                                'credentials' => array(
                                    'key' => \yii::$app->params['aws_key'],
                                    'secret' => \yii::$app->params['aws_secret_key']
                                ),
                                'version' => 'latest',
                                'region' => 'me-south-1'
                            )
            );

            
            $key = 'uploads/' . $folder . '/' . $file;
            $response = $s3->doesObjectExist($bucketName, $key);
            if($response){
                $result = $s3->getObject(array(
                    'Bucket' => $bucketName,
                    'Key' => $key
                ));                    
                return $result;
            }else{
                return false;
            }                
        } catch (\Exception $e) {
            return false;
        }
    }
    
    public static function deleteFile($path) {
        $s3 = S3Client::factory(
                        array(
                            'credentials' => array(
                                'key' => \yii::$app->params['aws_key'],
                                'secret' => \yii::$app->params['aws_secret_key']
                            ),
                            'version' => 'latest',
                            'region' => 'me-south-1'
                        )
        );
        $bucketName = \yii::$app->params['bucketName'];
        $key = $path;
        $response = $s3->doesObjectExist($bucketName, $key);
        if ($response) {
            $result = $s3->deleteObject(array(
                'Bucket' => $bucketName,
                'Key' => $key
            ));
            return true;
        }
        return false;
    }

}
