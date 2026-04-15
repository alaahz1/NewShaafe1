!(function () {
    'use strict';

    function AppointmentReportController($scope, $rootScope, $state, $stateParams, $timeout, $filter, AdminService, appConstant, Service, UtilityService, UtilityFactory,$translatePartialLoader) {
        $translatePartialLoader.addPart('report');
        /**
         * @var clinicListpage , clinicTotalPage ,loadingClinic 
         * use to get clinic list
         */
        $scope.clinicListpage = 1;
        $scope.clinicTotalPage = 0;
        $scope.loadingClinic = false;
        $scope.slectedClinics = [];

        /**
         * @var patientListpage , patientTotalPage ,loadingPatient,slectedPatients,slectedPatients 
         * use to get patient list
         */

        $scope.patientListpage = 1;
        $scope.patientTotalPage = 0;
        $scope.loadingPatient = false;
        $scope.slectedPatients = [];
        /**
         * @var doctorListpage , doctorTotalPage ,loadingDoctor,slectedDoctors 
         * use to get doctor listing
         */
        $scope.doctorListpage = 1;
        $scope.doctorTotalPage = 0;
        $scope.loadingDoctor = false;
        $scope.slectedDoctors = [];
        /**
         * @var reasonListpage , reasonTotalPage ,loadingReason 
         * use for get reason list
         */
        $scope.reasonListpage = 1;
        $scope.reasonTotalPage = 0;
        $scope.loadingReason = false;
        $scope.slectedReasons = [];

        /**
         * @var groupListpage , groupTotalPage ,loadingGroup,slectedGroups
         * use to get Group list
         */

        $scope.groupListpage = 1;
        $scope.groupTotalPage = 0;
        $scope.loadingGroup = false;
        $scope.slectedGroups = [];

        /**
         * @var searchParamsObj
         */
        $scope.searchParamsObj = {clinic_id: '', patient_id: '', doctor_id: '', appointment_status: '', reason_for_visit: '', from_date: '', to_date: '', mode: '', search: '', sponsor: 'both'};
        $scope.searchParams = angular.copy($scope.searchParamsObj);
        /**
         * @var selectedParamsObj
         */
        $scope.selectedParamsObj = {clinic_name: '', patient_name: '', doctor_name: ''};
        $scope.selectedParams = angular.copy($scope.selectedParamsObj);
        $scope.ganratedReportParams1 = {};
        $scope.ganratedReportParams2 = {};
        /**
         * @var clinic_id ,patient_id ,doctor_id
         * this variable set for ui select 
         */
        $scope.clinic_id = {};
        $scope.patient_id = {};
        $scope.doctor_id = {};
        $scope.reason = {};
        $scope.group_id = {};
        $scope.showlist = false;

        /**
         * @var appointmentListPage , totalAppointments ,appointments,noRecordFound,pagination 
         * use to get appointment report
         */
        $scope.appointmentListPage = 1;
        $scope.totalAppointments = '';
        $scope.appointments = [];
        $scope.noRecordFound = false;
        $scope.pagination = false;

        $scope.listLoader = false;
        $scope.reportBtn = false;
        $scope.exoprtBtn = false;
        $scope.dateType = 'all';
        $scope.from_date = '';
        $scope.to_date = '';
        $scope.isSearch = false;
        

        $scope.fromDateoptions = {
            maxDate: new Date(),
        };
        $scope.toDateoptions = {
        };

        /*
         * Clinic list
         */
        $scope.getAllClinics = function ($select, $event) {
            if ($select && $select.open) {
                $scope.enableSelectLoader($select);
                var searchKeyword = '';
                var apiUrl = '/clinic';
                if ($rootScope.userRole == 'clinic_admin' || $rootScope.userRole == 'scheduler') {
                    apiUrl = '/clinic-admin/get-sch-clinic-list';
                }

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
                    $scope.disableSelectLoader($select);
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
        /**
         * @description fun() will on select clinic from clinic list 
         * @param {type} item
         * @param {type} model
         */
        $scope.onClinicSelect = function (item, model) {
            if (item) {
                $scope.searchParams.clinic_id = item.id;
                $scope.selectedParams.clinic_name = item.clinic_name;
            } else {
                $scope.searchParams.clinic_id = undefined;
                $scope.selectedParams.clinic_name = '';
            }
            $scope.slectedPatients = [];
            $scope.slectedDoctors = [];
            $scope.patient_id.selected = undefined;
            $scope.doctor_id.selected = undefined;
            $scope.group_id.selected = undefined;
            $scope.searchParams.patient_id = '';
            $scope.searchParams.doctor_id = '';

        }


        /*
         * Get all patients list
         */
        $scope.getPatients = function ($select, $event) {

            var apiUrl = '/patient';
            var searchKeyword = '';
            var clinic_id = ($scope.searchParams.clinic_id) ? $scope.searchParams.clinic_id : '';
            if ($rootScope.userRole == 'clinic') {
                clinic_id = $rootScope.user.clinics[0].id
            }
            if (!$event) {
                $scope.patientListpage = 1;
                $scope.slectedPatients = [];

            } else {
                $event.stopPropagation();
                $event.preventDefault();
                $scope.patientListpage++;
            }


            if ($select) {
                searchKeyword = $select.search;
            }
            var param =
                    {
                        page: $scope.patientListpage,
                        page_size: 30,
                        clinic_id: clinic_id,
                        search: searchKeyword,
                        orderbylname: 1,
                        status: 'active',
                        expand: 'user'
                    }
            if (clinic_id !== '' && clinic_id !== undefined) {
                $scope.enableSelectLoader($select);
                $scope.loadingPatient = true;
                Service.httpGet(apiUrl, param, function (response) {
                    $scope.disableSelectLoader($select);
                    if (response.success) {
                        if (response.data.items.length > 0) {
                            $scope.slectedPatients = $scope.slectedPatients.concat(response.data.items);
                            $scope.patientTotalPage = response.data._meta.pageCount;
                        }
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.loadingPatient = false;
                }, function (error) {
                    UtilityService.showToast('error', error);
                });
            }

        };

        /**
         * @description fun() will call on select patient from list
         * @param {type} item
         * @param {type} model
         */
        $scope.onPatientSelect = function (item, model) {
            if (item) {
                $scope.searchParams.patient_id = item.id;
                $scope.selectedParams.patient_name = item.user.first_name + ' ' + item.user.last_name;
            } else {
                $scope.searchParams.patient_id = undefined;
                $scope.selectedParams.patient_name = '';
            }

        }

        /*
         * Get all doctors list
         */
        $scope.getDoctors = function ($select, $event) {
            var apiUrl = '/doctor';
            var searchKeyword = '';
            var clinic_id = ($scope.searchParams.clinic_id) ? $scope.searchParams.clinic_id : '';
            if ($rootScope.userRole == 'clinic') {
                clinic_id = $rootScope.user.clinics[0].id
            }
            if (!$event) {
                $scope.doctorListpage = 1;
                $scope.slectedDoctors = [];

            } else {
                $event.stopPropagation();
                $event.preventDefault();
                $scope.doctorListpage++;
            }

            if ($select) {
                searchKeyword = $select.search;
            }

            var param =
                    {
                        page: $scope.doctorListpage,
                        page_size: 30,
                        clinic_id: clinic_id,
                        search: searchKeyword,
                        orderbylname: 1,
                        status: 'active',
                        expand: 'user'
                    }
            if (clinic_id !== '' && clinic_id !== undefined) {
                $scope.enableSelectLoader($select);
                $scope.loadingDoctor = true;
                Service.httpGet(apiUrl, param, function (response) {
                    $scope.disableSelectLoader($select);
                    if (response.success) {
                        if (response.data.items.length > 0) {
                            $scope.slectedDoctors = $scope.slectedDoctors.concat(response.data.items);
                            $scope.doctorTotalPage = response.data._meta.pageCount;
                        }
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.loadingDoctor = false;
                }, function (error) {
                    UtilityService.showToast('error', error);
                });
            }
        };
        /**
         * @description  fun() will call at the time of select a doctor from a list
         * @param {type} item
         * @param {type} model
         */
        $scope.onDoctorSelect = function (item, model) {
            if (item) {
                $scope.searchParams.doctor_id = item.id;
                $scope.selectedParams.doctor_name = item.user.first_name + ' ' + item.user.last_name;
            } else {
                $scope.searchParams.doctor_id = undefined;
                $scope.selectedParams.doctor_name = '';
            }

        };

        /**
         * @description  fun() will call to generate the appointment report by the selected search params
         * @param {type} page
         * @returns list of appointment
         */

        $scope.generateReport = function (page) {
            $scope.noRecordFound = false;

            $scope.pagination = '';
            $scope.appointmentListPage = (page) ? page : $scope.appointmentListPage;
            if ($rootScope.userRole == 'clinic') {
                $scope.searchParams.clinic_id = $rootScope.user.clinics[0].id
            }

            $scope.searchParams['page'] = $scope.appointmentListPage;
            if ($scope.form.$valid || $scope.isSearch) {
                $scope.listLoader = true;
                if (page) {
                    $scope.reportBtn = true;
                }
                $scope.ganratedReportParams1 = angular.copy($scope.searchParams);
                $scope.ganratedReportParams2 = angular.copy($scope.selectedParams);
                $scope.appointments = [];
                Service.httpGet('/appointment/report', $scope.searchParams, function (response) {
                    $scope.reportBtn = false;
                    $scope.showlist = true;
                    $scope.listLoader = false;
                    if (response.success) {
                        $scope.appointments = response.data.items;
                        angular.forEach($scope.appointments, function (val) {
                            val.date = UtilityService.changeDateToFormate(val.date);
                            if (val.start_time) {
                                var splitDate = val.start_time.split(" ");
                                val.start_time = UtilityService.convert24To12(splitDate[1]);
                            }
                        });

                        $scope.pagination = UtilityService.pagination(response.data._meta);
                        $scope.totalAppointments = (response.data.items.length) ? response.data._meta.totalCount : 0;
                        $scope.noRecordFound = (response.data.items.length) ? false : true;
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.loadingDoctor = false;
                }, function (error) {
                    UtilityService.showToast('error', error);
                });
            }
        }

        $scope.searchReport = function () {
            $scope.isSearch = true;
            $scope.generateReport();
        }
        /**
         * @description fun() will call to reset a report form
         */
        $scope.resetForm = function () {
            $scope.searchParams = angular.copy($scope.searchParamsObj);
            $scope.selectedParams = angular.copy($scope.selectedParamsObj);
            $scope.ganratedReportParams1 = {};
            $scope.ganratedReportParams2 = {};
            $scope.showlist = false;
            $scope.from_date = '';
            $scope.to_date = '';
            $scope.patient_id.selected = undefined;
            $scope.doctor_id.selected = undefined;
            $scope.clinic_id.selected = undefined;
            $scope.reason.selected = undefined;
            $scope.group_id.selected = undefined;
            $('.selectpicker').selectpicker('refresh');

        }
        /**
         * @description fun() will use to get all reson of visit
         * @param {type} $select
         * @param {type} $event
         * @returns reason for visit list
         */
        $scope.reasonOfVisit = function ($select, $event) {
            var apiUrl = '/reason/lists';
            var searchKeyword = '';
            var clinic_id = ($scope.searchParams.clinic_id) ? $scope.searchParams.clinic_id : '';
            if (!$event) {
                $scope.reasonListpage = 1;
                $scope.slectedReasons = [];

            } else {
                $event.stopPropagation();
                $event.preventDefault();
                $scope.reasonListpage++;
            }

            if ($select) {
                searchKeyword = $select.search;
            }
            var param =
                    {
                        page: $scope.reasonListpage,
                        page_size: 30,
                        search: searchKeyword,
                        orderbylname: 1,
                        status: 'active',
                        expand: 'user'
                    }
            if (clinic_id !== '' && clinic_id !== undefined) {
                $scope.enableSelectLoader($select);
                $scope.loadingReason = true;
                Service.httpGet(apiUrl, param, function (response) {
                    $scope.disableSelectLoader($select);
                    if (response.success) {
                        if (response.data.items.length > 0) {
                            $scope.slectedReasons = $scope.slectedReasons.concat(response.data.items);
                            $scope.reasonTotalPage = response.data._meta.pageCount;
                        }
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.loadingReason = false;
                }, function (error) {
                    UtilityService.showToast('error', error);
                });
            }
        };
        /**
         * call when select reason for visit
         * @param {type} item
         * @param {type} model
         */
        $scope.onReasonSelect = function (item, model) {
            if (item) {
                $scope.searchParams.reason_for_visit = item.locale_reason;
            } else {
                $scope.reason.selected = undefined;
                $scope.searchParams.reason_for_visit = '';
            }

        };

        /*
         * Get all group list 
         */
        $scope.getGroups = function ($select, $event) {
            angular.element('.ui-select-no-choice').hide();
            if ($select && $select.open) {
                var apiUrl = '/group';
                var searchKeyword = '';
                var clinic_id = ($scope.searchParams.clinic_id) ? $scope.searchParams.clinic_id : '';
                if ($rootScope.userRole == 'clinic') {
                    clinic_id = $rootScope.user.clinics[0].id
                }
                if (!$event) {
                    $scope.groupListpage = 1;
                    $scope.slectedGroups = [];

                } else {
                    $event.stopPropagation();
                    $event.preventDefault();
                    $scope.groupListpage++;
                }


                if ($select) {
                    searchKeyword = $select.search;
                }
                var param =
                        {
                            page: $scope.groupListpage,
                            page_size: 30,
                            clinic_id: clinic_id,
                            search: searchKeyword
                        }
                if (clinic_id !== '' && clinic_id !== undefined) {
                    $scope.enableSelectLoader($select);
                    $scope.loadingGroup = true;
                    $timeout(function() {
                        Service.httpGet(apiUrl, param, function (response) {
                            $scope.disableSelectLoader($select);
                            if (response.success) {
                                if (response.data.items.length > 0) {
                                    $scope.slectedGroups = $scope.slectedGroups.concat(response.data.items);
                                    $scope.groupTotalPage = response.data._meta.pageCount;
                                }else{
                                    angular.element('.ui-select-no-choice').hide();
                                }
                            } else {
                                UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                            }
                            $scope.loadingGroup = false;
                        }, function (error) {
                            UtilityService.showToast('error', error);
                        });
                    }, 10);
                }
            }
            

        };

        /**
         * @description fun() will call on select group from list
         * @param {type} item
         * @param {type} model
         */
        $scope.onGroupSelect = function (item, model) {
            if (item) {
                $scope.searchParams.group_id = item.id;
                $scope.selectedParams.group_name = item.group_name;
            } else {
                $scope.searchParams.group_id = undefined;
                $scope.selectedParams.group_name = '';
            }

        }




        /**
         * @description fun() will use to change date object to databse date
         * @param {type} type
         */
        $scope.changeDate = function (type) {
            if (type == 'from_date') {
                $scope.searchParams.from_date = UtilityService.dbDateFormate($scope.from_date);
                $scope.toDateoptions.minDate = $scope.from_date;
            } else {
                $scope.searchParams.to_date = UtilityService.dbDateFormate($scope.to_date);
            }

        };
        /**
         * @description fun() will use to date type
         * @param {type} type
         */
        $scope.changeDateType = function (type) {
            $scope.searchParams.from_date = '';
            $scope.searchParams.to_date = '';
            $scope.to_date = '';
            $scope.from_date = '';

        };

        /**
         * @description fun() will use to date type
         * @param {type} type
         */
        $scope.changeSponsor = function (type) {
            console.log($scope.searchParams.sponsor)
        };


        $scope.exportReport = function () {
            var params = {
                clinic_id: ($scope.searchParams.clinic_id) ? $scope.searchParams.clinic_id : '',
                patient_id: ($scope.searchParams.patient_id) ? $scope.searchParams.patient_id : '',
                doctor_id: ($scope.searchParams.doctor_id) ? $scope.searchParams.doctor_id : '',
                appointment_status: ($scope.searchParams.appointment_status) ? $scope.searchParams.appointment_status : '',
                reason_for_visit: ($scope.searchParams.reason_for_visit) ? $scope.searchParams.reason_for_visit : '',
                from_date: ($scope.searchParams.from_date) ? $scope.searchParams.from_date : '',
                to_date: ($scope.searchParams.to_date) ? $scope.searchParams.to_date : '',
                search: ($scope.searchParams.search) ? $scope.searchParams.search : '',
                mode: ($scope.searchParams.mode) ? $scope.searchParams.mode : ''
            }
            var url = appConstant.apiUrl + '/appointment/report-csv';
            url = [url, $.param(params)].join('?');

            var link = document.createElement('a');
            link.href = url;
            // link.download = data.original_media;
            link.dispatchEvent(new MouseEvent('click'));
            // window.open(url, '_blank');
        };

        $scope.enableSelectLoader = function ($select) {
            $select.spinnerEnabled = true;
            $select.refreshing = true;
        };
        $scope.disableSelectLoader = function ($select) {
            $select.spinnerEnabled = false;
        };


    }
    angular.module('careclixApp.Admin').controller('AppointmentReportController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', 'AdminService', 'appConstant', 'Service', 'UtilityService', 'UtilityFactory','$translatePartialLoader', AppointmentReportController]);
}());