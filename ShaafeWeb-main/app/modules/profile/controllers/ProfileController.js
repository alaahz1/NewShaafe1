!(function () {
    'use strict';

    function ProfileController($scope, $state, $rootScope, UtilityService, Service) {
        $scope.formObj = {'current_password': '', 'new_password': '', 'confirm_password': ''};
        $scope.changePassForm = angular.copy($scope.formObj);
        $scope.userData = $rootScope.user;
        $scope.recieve_alert_on = {'email': false, 'sms': false};     
        $scope.messageAlert = $rootScope.user.send_message_on ;  
        /*
         * Create Clinic
         */
        $scope.changePassword = function () {
            if ($scope.form.$valid) {
                $scope.changeBtn = true;
                $scope.cancelBtn = true;
                Service.httpPost('/account/change-password', $scope.changePassForm, function (response) {
                    if (response.success) {
                        $scope.changePassForm = $scope.formObj;
                        $scope.resetForm();//Reset Form
                        UtilityService.showToast('success', Message.getSuccessMessage('change_password'));
                    } else {
                        UtilityService.showToast('error', ((response.errors.length) ? response.errors[0].message : Message.getErrorMessage('api_error')));
                    }
                    $scope.changeBtn = false;
                    $scope.cancelBtn = false;
                }, function (error) {
                    $scope.changeBtn = false;
                    $scope.cancelBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };

        /*
         * Reset Form
         */
        $scope.resetForm = function () {
            $scope.form.$setPristine();
            $scope.form.$setUntouched();
        };

        /*
         * Cancel 
         */
        $scope.redirectToDashboard = function () {
            if ($scope.userRole === 'admin') {
                $state.go('admin.doctorList');
            } else if ($scope.userRole === 'doctor') {
                $state.go('doctor.todaySchedule');
            } else if ($scope.userRole === 'clinic') {
                $state.go('clinic.dashboard');
            } else if ($scope.userRole === 'patient') {
                $state.go('patient.appointment');
            }
        };

        /*
         * Change review status 
         */
        $scope.clinicReviewStatus = function (isReviewed) {
            var clinic_id = $scope.userData.clinics[0].id;
            var is_reviewed = (isReviewed) ? "1" : "0";
            Service.httpGet('/clinic/review-status', {clinic_id: clinic_id, is_reviewed: is_reviewed}, function (response) {
                if (response.success) {
                    $scope.$parent.myProfileDetail.clinics[0]['is_reviewed'] = is_reviewed;
                    UtilityService.showToast('success', Message.getSuccessMessage(((isReviewed) ? 'disable_review_status' : 'enable_review_status')));
                } else {
                    $scope.is_reviewed = ((isReviewed) ? false : true);
                    UtilityService.showToast('error', ((response.errors.length) ? response.errors[0].message : Message.getErrorMessage('api_error')));
                }
            }, function (error) {
                $scope.is_reviewed = ((isReviewed) ? false : true);
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.$watch(function () {
            return $scope.$parent.myProfileDetail;
        },
                function (newVal, oldVal) {
                    $scope.myProfileDetail = $scope.$parent.myProfileDetail;
                    if (Object.keys($scope.myProfileDetail).length && $scope.$parent.user.user_role === 'clinic') {
                        $scope.is_reviewed = ((!$scope.$parent.myProfileDetail.clinics[0]['is_reviewed']) ? false : true);
                    }
                });



        /*
         * This function will be used for set message alert on alternate number or phone number
         * only for patient 
         */
        $scope.messageAlertOn = function (recieveOn) {
            $scope.messageAlert = '';
            Service.httpPost('/user/update-message-alert', {send_message_on: recieveOn}, function (response) {
                if (response.success) {
                    $rootScope.user.send_message_on = response.data;
                    $scope.messageAlert = response.data;
                    UtilityService.showToast('success', Message.getSuccessMessage('send_slected_number'));
                }
            }, function (error) {
                UtilityService.showToast('error', error.message);
            });
        };
        
        /*
         * Save alert settings
         */
        $scope.receiveAlertOn = function (type) {
             $scope.receive_alert = {'email': $scope.recieve_alert_on.email, 'sms': $scope.recieve_alert_on.sms};
            Service.httpPost('/user/receive-alert', {receive_alert: $scope.receive_alert}, function (response) {
                if (response.success) {
                    UtilityService.showToast('success', Message.getSuccessMessage('alert_settings_change'));
                }
            }, function (error) {
                UtilityService.showToast('error', error.message);
            });
            
        };
        
        /*
         * Get alert settings 
         */
        $scope.getAlertEmailsettings = function (type) {
            Service.httpPost('/user/email-sms-settings', {}, function (response) {
                if (response.success) {
                    if(response.data != null){
                    $scope.settingsAlerts = JSON.parse(response.data.recieve_alert_on);
                    $scope.recieve_alert_on.email = ($scope.settingsAlerts.email)?true:false;
                    $scope.recieve_alert_on.sms = ($scope.settingsAlerts.sms)?true:false;
                    }
                }
            }, function (error) {
                UtilityService.showToast('error', error.message);
            });
            
        };
        $scope.getAlertEmailsettings();
       
    }
    angular.module('careclixApp.Admin').controller('ProfileController', ['$scope', '$state', '$rootScope', 'UtilityService', 'Service', ProfileController]);
}());