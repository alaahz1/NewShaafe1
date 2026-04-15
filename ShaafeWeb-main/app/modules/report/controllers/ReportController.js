!(function () {
    'use strict';

    function ReportController($scope, $rootScope, $state, $stateParams, $timeout, $filter, AdminService, Service, UtilityService, UtilityFactory,$translatePartialLoader) {

        $translatePartialLoader.addPart('report');
        $scope.currentPage = 1;
        $scope.searchUserName = '';
        $rootScope.showAdminTab = false;
        $rootScope.showClinicTab = false;

        /**
         * @var clinicListpage , clinicTotalPage ,loadingClinic 
         * use for imprve clinic list at time of doctor listing in admin
         */
        $scope.clinicListpage = 1;
        $scope.clinicTotalPage = 0;
        $scope.loadingClinic = false;

        /**
         * @var to hold assign clinic object
         */
         $scope.assignedClinic = {};

        /**
         * Clinic list
         */
        $scope.getAllClinics = function ($select, $event) {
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
                    UtilityService.showToast('error', error);
                });
            }
        };

        /*
         * doctor list
         */
        $scope.getDoctorsList = function (page) {
            if ($state.current.name === 'clinic.encountersDoctor' || $state.current.name === 'clinic.allDoctors') {
                $scope.clinic_id = ($rootScope.user.clinics.length) ? $rootScope.user.clinics[0].id : '';
            }
            $scope.doctorList = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = ($scope.selectedPageSize) ? $scope.selectedPageSize : 10;
            Service.httpGet('/doctor', {page: $scope.currentPage, page_size: $scope.selectedPageSize, expand: 'user,address,clinic', search: $scope.searchUserName, clinic_id: $scope.clinic_id}, function (response) {
                if (response.success) {
                    $scope.doctorList = response.data.items;
                    $scope.noRecordFound = (response.data.items.length) ? false : true;
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    $scope.selectedPageSize = $scope.pagination.numPerPage;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
            }, function (error) {
                $scope.listLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         *  Convert array to string
         */
        $scope.getClinicName = function (data) {
            var clinicName = '';
            if (data) {
                data.forEach(function (val) {
                    var clinic_name = (val.clinic_id) ? val.clinic_id.clinic_name : '';
                    clinicName += clinic_name + ', ';
                });
                return clinicName.replace(/,\s*$/, "");
            }
        };

        /*
         * patient list
         */
        $scope.getPatientsList = function (page) {
            if ($state.current.name === 'clinic.encountersPatient' || $state.current.name === 'clinic.allUsers') {
                console.log($rootScope.user);
                $scope.clinic_id = ($rootScope.user.clinics.length) ? $rootScope.user.clinics[0].id : '';
            }
            $scope.patientList = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = ($scope.selectedPageSize) ? $scope.selectedPageSize : 10;
            Service.httpGet('/patient', {page: $scope.currentPage, page_size: $scope.selectedPageSize, search: $scope.searchUserName, clinic_id: $scope.clinic_id, expand: 'user,address,clinic'}, function (response) {
                if (response.success) {
                    $scope.patientList = response.data.items;
                    $scope.noRecordFound = (response.data.items.length) ? false : true;
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    $scope.selectedPageSize = $scope.pagination.numPerPage;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
            }, function (error) {
                $scope.listLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        if ($state.current.name === 'admin.allUsers' || $state.current.name === 'admin.allClinics' || $state.current.name === 'admin.allDoctors') {
            $rootScope.showAdminTab = true;
        }
        if ($state.current.name === 'clinic.allUsers' || $state.current.name === 'clinic.allClinics' || $state.current.name === 'clinic.allDoctors') {
            $rootScope.showClinicTab = true;
        }


        if ($state.current.name === 'admin.encountersDoctor' ||
                $state.current.name === 'admin.allDoctors' ||
                $state.current.name === 'clinic.encountersDoctor' ||
                $state.current.name === 'clinic.allDoctors') {

            $scope.getDoctorsList();
        }
        if ($state.current.name === 'admin.encountersPatient' ||
                $state.current.name === 'admin.allUsers' ||
                $state.current.name === 'clinic.encountersPatient' ||
                $state.current.name === 'clinic.allUsers') {
            $scope.getPatientsList();
        }

        /**
         * @descH functoin will to call doctor list by selected clinic
         * @param {type} item
         * @param {type} model
         * @returns call doctor list by clinic
         */
        $scope.onSelectCallback = function (item, model) {   
            $scope.clinic_id = item.id;
            if ($state.current.name === 'admin.encountersPatient' ||
                    $state.current.name === 'admin.allUsers' ||
                    $state.current.name === 'clinic.encountersPatient' ||
                    $state.current.name === 'clinic.allUsers') {
                $scope.getPatientsList();
            }
            if ($state.current.name === 'admin.encountersDoctor' ||
                    $state.current.name === 'admin.allDoctors' ||
                    $state.current.name === 'clinic.encountersDoctor' ||
                    $state.current.name === 'clinic.allDoctors') {
                $scope.getDoctorsList();
            }

        }



    }
    angular.module('careclixApp.Admin').controller('ReportController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory', '$translatePartialLoader', ReportController]);
}());