<?php

namespace console\models;

use Yii;
use yii\helpers\ArrayHelper;
use api\components\Utility;

use common\models\Patient;
use common\models\EmailTemplate;
use common\models\User;
use common\models\UserNotification;

use console\components\CmdUtility;
use console\components\CmdLogger;

/**
 * Bulk reminder notifications 
 */

final class BulkReminder {
    

    /**
     * 
     * @param 
     * - 
     */
    public function __construct() {
        
    }

    /**
     * to send reminder notifications
     * @return console\models\BulkReminder
     */

    public function sendReminderNotification(){
        try{
            $adminEmail = Utility::getConfig('admin_email');

            $deleteReminderIds = [];
            foreach ($this->getUserReminder() as $key => $userReminder) {

                foreach ($userReminder as $userId => $reminders) {
                    $user = User::find()->byId($userId)->one();
                    if(isset($user['id'])){
                        $userAlert = json_decode($user->recieve_alert_on);
                        foreach ($reminders as $key => $reminder) {
                            array_push($deleteReminderIds,$reminder['id']);

                            if($reminder['type'] == 'email'){
                                if (!empty($userAlert) && $userAlert->email != '') {
                                    // echo "email\n";
                                    Utility::sendEmail($user->email, $adminEmail, '', "Appointment Reminder", $reminder['message']);
                                    // Utility::sendEmail('cc_codiant@mailinator.com', $adminEmail, '', "Appointment Reminder", $reminder['message']);
                                }
                            }else if($reminder['type'] == 'sms'){
                                if (!empty($userAlert) && $userAlert->sms != '') {
                                    echo "sms\n";
                                    $sms = [];
                                    if ($user->send_message_on == 'phone_number') {
                                        $sms['country_code'] = $user->country_code;
                                        $sms['phone_number'] = $user->phone_number;
                                    } else if (!empty($user->alternate_number)) {
                                        $sms['country_code'] = $user->alt_country_code;
                                        $sms['phone_number'] = $user->alternate_number;
                                    } else {
                                        $sms['country_code'] = $user->country_code;
                                        $sms['phone_number'] = $user->phone_number;
                                    }

                                    // $sms['country_code']    = '91';
                                    // $sms['phone_number']    = '8962518759';
                                    $sms['message']         = $reminder['message']; 
                                    Utility::sentTwilioMessage($sms);
                                }

                            }else if($reminder['type'] == 'push'){

                                    $allUnreadNotify = UserNotification::find()->byToUserId($user->id)->byReadStatus('unread')->all();
                                    $badge = 0;
                                    if (count($allUnreadNotify) > 0) {
                                        $badge = count($allUnreadNotify);
                                    }
                                    $responseData['custom_fields']['badge'] = $badge;
                                    $responseData['custom_fields']['notification_type'] = 'Appointment Reminder';
                                    $responseData['custom_fields']['appointment_id'] = $reminder['appointment_id'];
                                    
                                    Utility::sendPushNotification($user->id, $reminder['message'], $responseData, $badge);
                                    // echo "push\n";
                            } 
                        }
                    }
                }
            }

            print_r($deleteReminderIds);
            \common\models\Reminder::deleteAll(['in', 'id', $deleteReminderIds]);           
            return $this;
        }catch(\Exception $e){
            echo $error = $e->__toString();
            // CmdLogger::errorLog("Failed to send Bulk Reminder Notifications ---------->", $error);
            // return $e;
        }
    }


    /**
     * create reminder iterator user wise
     * notice : Do not make any change in this function
     */
    private function getUserReminder(){
        foreach ($this->getReminderChunks() as $key => $chunk) {
            $userReminder = []; 
            foreach ($chunk->getModels() as $key => $reminder) {
                $userReminder[$reminder['user_id']][] = $reminder;
            }
            yield $userReminder;
        }
    }

    /**
     * create reminder notifications chunks iterator
     * notice : Do not make any change in this function
     */
    private function getReminderChunks(){
        $currentDatetime = Utility::getCurrentTimeZone('UTC');
        $currentTimestamp = strtotime($currentDatetime);
        $rangeTimestamp = $currentTimestamp + (60*60*6);
        $rangeDatetime = date('Y-m-d H:i:s',$rangeTimestamp);

        $param['page_size'] = 100;
        $param['from_datetime'] = $currentDatetime;
        $param['to_datetime'] = $rangeDatetime;
        $reminders = \common\models\Reminder::queryAllReminder($param);
        $totalCount = $reminders->totalCount;
        $perPage = $reminders->count ? $reminders->count : 1;
        $pageCount = ceil($totalCount / $perPage);
        $offset = 0;

        $tmpPagination = new \yii\data\Pagination(['totalCount' => $totalCount]);
        for($i=0; $i<$pageCount;$i++){
            $tmpPagination->setPage($i);
            $tmpPagination->setPageSize($perPage);
            
            $reminders->setPagination($tmpPagination);
            $reminders->refresh();

            yield $reminders;
        }
        
    }


   
}
