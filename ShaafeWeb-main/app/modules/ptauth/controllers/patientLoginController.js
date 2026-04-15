
!(function () {
    'use strict';

    function patientLoginController($scope, $rootScope, $state, $stateParams, $timeout, $window, $ngBootbox, appConstant, Service, UtilityService, SocketService, FabricService,$location) {
         var userData;
         
         Service.httpPost('/login/patient-login', $location.search(), function (response) {

                if (response.success) {
                    userData = response.data;

                    if (userData.user_role === 'admin' && $state.current.name !== 'auth.adminLogin') {
                        UtilityService.showToast('error', Message.getErrorMessage('login_failed'));
                        return false;
                    }
                    if (userData.user_role !== 'admin' && $state.current.name === 'auth.adminLogin') {
                        UtilityService.showToast('error', Message.getErrorMessage('login_failed'));
                        return false;
                    }

                    UtilityService.setLocalStorage('userInfo', response.data);
                    UtilityService.removeLocalStorage('appointmentTempData');
                   if (userData.user_role === 'doctor') {
                        $state.go('doctor.todaySchedule');
                    } else if (userData.user_role === 'patient') {
                        var param=$location.search();                      
                        if(param.doctor_id != undefined && param.doctor_id != ''){
                          Service.httpPost('/login/doctor-detail', {"doctor_id":param.doctor_id}, function (response) {
                            if(response.success){
                              $state.go('patient.bookAppointment',{id: response.data.id});
                            }else
                              $state.go('patient.appointment');
                            }, function (error) {
                              $state.go('patient.appointment');
                            });
                        }else{
                          $state.go('patient.appointment');
                        }                        
                    } else {
                        UtilityService.removeLocalStorage('userInfo');
                        UtilityService.showToast('error', Message.getErrorMessage('login_failed'));
                    }

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('login_failed'));
                }

        }, function (error) {
            $scope.loginBtn = false;
            UtilityService.showToast('error', error.message);
        });

    }
    angular.module('careclixApp.Ptauth').controller('patientLoginController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$window', '$ngBootbox', 'appConstant', 'Service', 'UtilityService', 'SocketService', 'FabricService','$location', patientLoginController]);
}());