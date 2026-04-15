
!(function () {
    'use strict';

    function ClinicSsoController($scope, $rootScope, $state, $stateParams, $timeout, $filter, AdminService, Service, UtilityService, UtilityFactory,$translatePartialLoader,$translate) {

        var ssoForm = {key:''};

        /**
         * @var hold the clinic sso keys
         */
        $scope.clinicSsoKeys = false;
        $scope.ssoLoader = true;

        $scope.ssoForm = angular.copy(ssoForm);

        /**
         *
         */
        $scope.saveSsoKeys = function (){
            if ($scope.form.$valid) {
                $scope.btnSaveSso = true;
                Service.httpPost('/sso', $scope.ssoForm , function (response) {
                    $scope.allSelectedDoctor = [];
                    if (response.success) {
                        
                        console.log(response.data);
                        UtilityService.showToast('success', $filter('translate')('SSO_DETAILS_SUCCESSFULLY'));
                        $scope.getClinicSsoKeys();
                        $scope.ssoForm = angular.copy(ssoForm);
                    } else {

                        var msg = Message.getErrorMessage('api_error');
                        if(response.errors){
                            msg = (response.errors[0].field == 'key')?response.errors[0].message : msg;
                        }
                        UtilityService.showToast('error', msg);
                    }
                    $scope.btnSaveSso = false;
                }, function (error) {
                    $scope.btnSaveSso = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
           }
        }    

        /**
         *
         */
        $scope.getClinicSsoKeys = function () {
            $scope.ssoLoader = true;
            Service.httpGet('/sso/clinic-sso-keys', { }, function (response) {
                if (response.success) {
                        $scope.clinicSsoKeys = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.ssoLoader = false;
            }, function (error) {
                $scope.ssoLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });

        };


        $scope.getClinicSsoKeys();
        
    }
    angular.module('careclixApp.Clinic').controller('ClinicSsoController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory','$translatePartialLoader', '$translate', ClinicSsoController]);
}());