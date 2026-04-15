
!(function () {
    'use strict';

    function ReasonOfVisitController($scope, $rootScope, $state, $stateParams, $timeout, $filter, AdminService, Service, UtilityService, UtilityFactory,$translatePartialLoader) {
        
        $translatePartialLoader.addPart('doctor');
        $scope.reasonList = [];
        $scope.currentPage = 1;
        $scope.reasonForm = {reason_of_visit_id: '', reason: ''};
        /*
         * Create Reason
         */
        $scope.createReason = function () {
            
            if ($scope.form.$valid) {
                $scope.reasonSaveBtn = true;
                $scope.selectReason = false ;
                Service.httpPost('/doctor-reason', $scope.reasonForm, function (response) {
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
                    Service.httpDelete('/doctor-reason', id, function (response) {
                        if (response.success) {
                            $scope.getDocReasonList($scope.currentPage);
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
        if ($state.current.name === 'doctor.addReasonVisit') {
            $scope.getReasonList();
        }

        /*
         * Doctor Reason list
         */
        $scope.getDocReasonList = function (page) {
            $scope.reasonLoader = true;
            $scope.hideTr = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = ($scope.selectedPageSize) ? $scope.selectedPageSize : 10;
            Service.httpGet('/doctor-reason', {expand: 'reason', page: $scope.currentPage, page_size: $scope.selectedPageSize}, function (response) {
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
            if ($rootScope.user.doctors[0].reason_for_visit) {
                $scope.getDocReasonList(page);
            } else {
                $scope.reasonsList(page);
            }
        };

        if ($state.current.name === 'doctor.reasonOfVisit') {
            $scope.reasonsLists();
            $rootScope.me();
        }
        /*
         * Doctor selected reasons list
         */
        $scope.getDocSelectedReasons = function () {
            //Service.httpGet('/doctor/reason-of-visit/' + $rootScope.user.doctors[0].id, {expand: 'reason'}, function (response) {
            Service.httpGet('/doctor/'+ $rootScope.user.doctors[0].id+'/reason-of-visit' , {expand: 'reason'}, function (response) { 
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
        if ($state.current.name == 'doctor.addReasonVisit') {
            $scope.getDocSelectedReasons();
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
    angular.module('careclixApp.Admin').controller('ReasonOfVisitController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory', '$translatePartialLoader',ReasonOfVisitController]);
}());