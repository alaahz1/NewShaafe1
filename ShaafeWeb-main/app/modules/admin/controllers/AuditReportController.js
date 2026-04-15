!(function() {
    'use strict';

    function AuditReportController($scope, $rootScope, $state, $stateParams, $timeout, AdminService, UtilityFactory, UtilityService, Service,$translatePartialLoader) {
        
        $translatePartialLoader.addPart('admin');
        $scope.auditList = [];
        $scope.currentPage = 1;
        $scope.isUserNameExist = false;
        $scope.noRecordFound = false;
     
        /*
         * Get clinic list
         */
        $scope.getAuditReport = function(page) {
            $scope.auditList = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = ($scope.selectedPageSize) ? $scope.selectedPageSize : 10;
            Service.httpGet('/list/user-log', {page: $scope.currentPage,
                page_size: $scope.selectedPageSize,expand:'clinic',
                search: $scope.searchUserName, clinic_id: $scope.clinic_id}, function(response) {
                if (response.success) {
                    $scope.auditList = response.data.items;
                    //console.log($scope.auditList);
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    $scope.noRecordFound = (response.data.items.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
            }, function(error) {
                $scope.listLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });

        };
        
        $scope.getAuditReport();
    }
    angular.module('careclixApp.Admin').controller('AuditReportController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', 'AdminService', 'UtilityFactory', 'UtilityService', 'Service','$translatePartialLoader', AuditReportController]);
}());