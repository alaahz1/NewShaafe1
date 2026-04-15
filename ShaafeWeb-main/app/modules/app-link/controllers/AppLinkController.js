!(function () {
    'use strict';

    function AppLinkController($scope, $rootScope, $state, $timeout, $stateParams, $window, UtilityService, Service, Idle, $location, $translatePartialLoader, $translate) {

        $scope.init = function(){
            var apiUrl = '/list/get-app-links';

            var param ={
                        device_type : '',
                        clinic_id : $stateParams.clinic_id
            };

            var storeUrl = '';
            var appUrl = '';

            var userAgent = navigator.userAgent || navigator.vendor || window.opera;
            if (/android/i.test(userAgent)) {
                param.device_type='android';
                storeUrl = 'https://play.google.com/store/apps/details?id=com.caresclix&hl=en';
                appUrl = 'anywhere.careclix.com://';                

            }

            // iOS detection from: http://stackoverflow.com/a/9039885/177710
            if (/iPad|iPhone|iPod/.test(userAgent) && !window.MSStream) {
                 param.device_type='IOS';
                storeUrl = 'https://itunes.apple.com/us/app/careclix/id1207199871?mt=8';
                appUrl = 'UTZ5KNY8PD.com.careclix.CareClix';                 
            }    

            Service.httpGet(apiUrl, param, function (response) {
                if (response.success) {
                    if (response.data && Object.keys(response.data).length) {
                        storeUrl = response.data.store_url;
                        appUrl =  response.data.app_url;
                    }
                }

                $timeout(function () { window.location = storeUrl; }, 25);
                window.location = appUrl;  

            }, function (error) {
                $timeout(function () { window.location = storeUrl; }, 25);
                window.location = appUrl;
            });
        }
    
        $scope.init();   

    }
    angular.module('careclixApp').controller('AppLinkController', ['$scope', '$rootScope', '$state', '$timeout', '$stateParams', '$window', 'UtilityService', 'Service', 'Idle', '$location', '$translatePartialLoader', '$translate', AppLinkController]);
}());