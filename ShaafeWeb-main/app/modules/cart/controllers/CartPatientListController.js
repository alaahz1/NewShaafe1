!(function () {
    'use strict';

    function CartPatientListController($scope, $rootScope, $state, $stateParams, $timeout, $filter, AdminService, Service, UtilityService, UtilityFactory) {
        $scope.alphabets = UtilityFactory.alphabets();
        $scope.assignedClinic = {};
        /*
         * Search doctors by alphabets
         */
        $scope.alphabet = '';
        $scope.searchByAlphabet = function (alphabet, index) {
            $scope.alphabet = alphabet;
            angular.forEach($scope.alphabets, function (val) {
                angular.element('.alphabet_' + val).removeClass('active');
            });
            angular.element('.alphabet_' + alphabet).addClass('active');
            $scope.getDoctors();
        }
        $scope.resetAll = function () {
            angular.forEach($scope.alphabets, function (val) {
                angular.element('.alphabet_' + val).removeClass('active');
            });
            $scope.alphabetValue = null;
            $scope.alphabet = '';
            $scope.searchUserName = '';
            $scope.clinic_id = '';
            $scope.assignedClinic.selected = undefined;
            $scope.getDoctors();
        }
        
        /**
         * @descriptionH fun() will use to get clinic list when state is admin.doctorList
         * @param {type} $select
         * @param {type} $event
         * @returns {clinic list}
         */        
        $scope.allClinicsList = function ($select, $event) {
            if($select.open){
                var searchKeyword = '';
                var apiUrl = '/clinic';
                 if (!$event) {
                    $scope.clinicListpage = 1;
                    $scope.slectedClinics = [];

                } else {
                    $event.stopPropagation();
                    $event.preventDefault();
                    $scope.clinicListpage++;
                }

                if ($select) {
                    searchKeyword = $select.search;
                }
                var param =
                        {
                            page: $scope.clinicListpage,
                            page_size: 30,
                            search: searchKeyword,
                            orderbylname: 1,
                            status: 'active',
                        }

                $scope.loadingClinic = true;
                Service.httpGet(apiUrl, param, function (response) {
                    if (response.success) {
                        if (response.data.items.length > 0) {
                            $scope.slectedClinics = $scope.slectedClinics.concat(response.data.items);
                            $scope.clinicTotalPage = response.data._meta.pageCount;
                        }
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.loadingClinic = false;
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };
        
        
        $scope.onSelectCallback = function (item, model) {
            $scope.clinic_id = item.id;
            $scope.getDoctors();
        }
    }
    angular.module('careclixApp.Cart').controller('CartPatientListController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory', CartPatientListController])

}());