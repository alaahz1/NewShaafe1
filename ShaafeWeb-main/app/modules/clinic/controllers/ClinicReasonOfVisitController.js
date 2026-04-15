
!(function () {
    'use strict';

    function ClinicReasonOfVisitController($scope, $rootScope, $state, $stateParams, $timeout, $filter, AdminService, Service, UtilityService, UtilityFactory,$translatePartialLoader,$translate) {

        $translatePartialLoader.addPart('clinic');
        $scope.reasonList = [];
        $scope.currentPage = 1;
        $scope.isClinicHaveReasons = 0;
        $scope.reasonForm = {reason_of_visit_id: '', reason: ''};
        /*
         * Create Reason
         */
        $scope.createReason = function () {
            
            if ($scope.form.$valid) {
                $scope.reasonSaveBtn = true;
                $scope.selectReason = false ;
                Service.httpPost('/clinic-reason/create-reason', $scope.reasonForm, function (response) {
                    if (response.success) {
                        //$state.go('doctor.reasonOfVisit');
                        $state.go($scope.userRole + '.reasonOfVisit');
                        UtilityService.showToast('success', Message.getSuccessMessage('create_reason'));
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.reasonSaveBtn = false;
                }, function (error) {
                    $scope.reasonSaveBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };

        /*
         * Delete Reason
         */
        $scope.deleteReason = function (index, id) {
            Service.bootboxConfirm('reason_delete', function (response) {
                if (response) {
                    Service.httpDelete('/clinic-reason/delete-reason', id, function (response) {
                        if (response.success) {
                            $scope.getClinicReasonList($scope.currentPage);
                            UtilityService.showToast('success', Message.getSuccessMessage('delete_reason'));
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }, function (error) {
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    });
                }

            });
        };
        /*
         * Master Reason list
         */
        $scope.getReasonList = function () {
            $scope.reasonList = [];
            $scope.hideTr = true;
            $scope.reasonLoader = true;
            Service.httpGet('/reason/listing', {}, function (response) {
                if (response.success) {
                    $scope.reasonList = response.data;
                    $timeout(function () {
                        angular.element('.selectpicker').selectpicker();
                        angular.element('.selectpicker').selectpicker('refresh');
                    }, 1000);
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.reasonLoader = false;
                $scope.hideTr = false;
            }, function (error) {
                $scope.hideTr = false;
                $scope.reasonLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        if ($state.current.name === 'clinic.addReasonVisit') {
            $scope.getReasonList();
        }

        /*
         * Doctor Reason list
         */
        $scope.getClinicReasonList = function (page) {
            $scope.reasonLoader = true;
            $scope.hideTr = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = ($scope.selectedPageSize) ? $scope.selectedPageSize : 10;
            Service.httpGet('/clinic-reason', {expand: 'reason', page: $scope.currentPage, page_size: $scope.selectedPageSize}, function (response) {
                if (response.success) {
                    $scope.noRecordFound = (response.data.items.length) ? false : true;
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    $scope.selectedPageSize = $scope.pagination.numPerPage;
                    $scope.reasonList = response.data.items;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.hideTr = false;
                $scope.reasonLoader = false;
            }, function (error) {
                $scope.hideTr = false;
                $scope.reasonLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.reasonsList = function (page) {
            $scope.reasonLoader = true;
            $scope.hideTr = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = ($scope.selectedPageSize) ? $scope.selectedPageSize : 10;
            Service.httpGet('/reason/lists', {page: $scope.currentPage, page_size: $scope.selectedPageSize}, function (response) {
                if (response.success) {
                    $scope.noRecordFound = (response.data.items.length) ? false : true;
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    $scope.selectedPageSize = $scope.pagination.numPerPage;
                    $scope.reasonList = response.data.items;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.hideTr = false;
                $scope.reasonLoader = false;
            }, function (error) {
                $scope.hideTr = false;
                $scope.reasonLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }

        $scope.reasonsLists = function (page) {
             $scope.getClinicReasonList(page);             
            
        };
//        $scope.checkClinicHaveReason = function(){
//            Service.httpGet('/clinic-reason/check-clinic-have-reason', {clinic_id:$rootScope.user.clinics[0].id}, function (response) {
//                if (response.success) {
//                    if(parseInt(response.data) >0){
//                        $scope.isClinicHaveReasons = 1;
//                    }else{
//                        $scope.isClinicHaveReasons = 0;
//                    }
//                    $scope.reasonsLists(1);
//                }                
//            }, function (error) {
//                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
//            });
//        }

        if ($state.current.name === 'clinic.reasonOfVisit') {
            $scope.reasonsLists();
            $rootScope.me();
        }
        /*
         * Doctor selected reasons list
         */
        $scope.getClinicSelectedReasons = function () {
            //Service.httpGet('/doctor/reason-of-visit/' + $rootScope.user.doctors[0].id, {expand: 'reason'}, function (response) {
            Service.httpGet('/clinic-reason/reason-of-visit' , {expand: 'reason',clinic_id:$rootScope.user.clinics[0].id}, function (response) { 
                if (response.success) {
                    $timeout(function () {
                        if (response.data.length) {
                            $scope.slectedReasons(response.data);
                        }
                    }, 500);
                    $timeout(function () {
                        angular.element('.selectpicker').selectpicker();
                        angular.element('.selectpicker').selectpicker('refresh');
                    }, 1000);
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        if ($state.current.name == 'clinic.addReasonVisit') {
            $scope.getClinicSelectedReasons();
        }

        $scope.slectedReasons = function (data) {
            var reasonOfVisitArry = [];
            angular.forEach(data, function (reasonId) {
                if (reasonId.reason_of_visit_id) {
                    reasonId = reasonId.reason_of_visit_id.toString();
                    reasonOfVisitArry.push(reasonId);
                }
            });
            $scope.reasonForm.reason_of_visit_id = reasonOfVisitArry;
        }
    }
    angular.module('careclixApp.Admin').controller('ClinicReasonOfVisitController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory','$translatePartialLoader', '$translate', ClinicReasonOfVisitController]);
}());