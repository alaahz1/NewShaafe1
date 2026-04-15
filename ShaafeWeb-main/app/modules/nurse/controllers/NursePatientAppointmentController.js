!(function () {
    'use strict';

    function NursePatientAppointmentController($scope, $rootScope, $state, $stateParams, $timeout, $filter, Service, UtilityService, UtilityFactory, $translatePartialLoader) {

        $translatePartialLoader.addPart('nurse');
        $scope.page = 1;
        $scope.doctorList = [];
        $scope.showPatientError = false;

        /**
         * @var patientListpage , patientTotalPage ,loadingPatient,slectedPatients,slectedPatients 
         * use to get patient list
         */

        $scope.patientListpage = 1;
        $scope.patientTotalPage = 0;
        $scope.loadingPatient = false;
        $scope.slectedPatients = [];
        $scope.patient_id = '';


        /**
         * @var cartListpage , cartTotalPage ,loadingCart,slectedCart,slectedCart 
         * use to get patient list
         */

        $scope.cartListpage = 1;
        $scope.cartTotalPage = 0;
        $scope.loadingCart = false;
        $scope.slectedCart = [];
        $scope.selectedCart = {};
        $scope.showCartError = false;

        /*
         * Get all doctores
         */
        $scope.getDoctores = function (isSelect, sortby) {

            $scope.searchBtn = true;
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            if (isSelect) {
                $scope.page = 1;
                $scope.doctorList = [];
            }
            $scope.searchObj = {
                page: $scope.page,
                page_size: 9,
                clinic_id: $rootScope.user.nurse.clinic_id,
                country_id: $scope.country_id,
                state_id: $scope.state_id,
                speciality_id: $scope.speciality_id,
                last_name: $scope.searchDoctorLastName,
                expand: "user,doctorreviews"
            };
            if ($scope.sort_by != '') {
                $scope.searchObj.sort_by = $scope.sort_by;
            }
            Service.httpGet('/doctor', $scope.searchObj, function (response) {
                if (response.success) {
                    $scope.searchBtn = false;
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    angular.forEach(response.data.items, function (doctor) {
                        $scope.doctorList.push(doctor);
                    });
                    $scope.showLoadMoreBtn = ($scope.page === response.data._meta.pageCount) ? false : true;
                    $scope.noRecordFound = ($scope.doctorList.length) ? false : true;
                    $scope.docLength = $scope.doctorList.length;
                } else {
                    $scope.searchBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }

                $scope.listLoader = false;
                $scope.loadMoreBtn = false;
                $scope.searchBtn = false;
            }, function (error) {
                $scope.listLoader = false;
                $scope.loadMoreBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        if ($state.current.name === 'nurse.doctorList') {
            $scope.getDoctores();
        }

        /**
         * @descH funtion will use to get which type of an appointment booking selected by nurse 
         * also call the patient list of accosiated clinic
         * @return redirect to listing according to type 
         */
        $scope.nurseBookingAppModel = function () {
            $scope.showPatientError = false;
            if ($scope.patient_id !== '') {
                $("input[name='nurseBookingModel']:checked").each(function () {
                    if ($(this).attr('value') == 'cartbooking') {
                        if ($scope.selectedCart.selected !== undefined) {
                             Service.httpGet('/cart/check-is-any-doctor-online', {cart_id: $scope.selectedCart.selected.id,'patient_id': $scope.patient_id}, function (response) {
                                if (response.success) {
                                    if (response.data) {
                                        $state.go('nurse.bookCartAppointment', {id: $scope.selectedCart.selected.id, 'patient': $scope.patient_id}); 
                                        
                                    } else {
                                        UtilityService.showToast('error', 'No doctor available online at this moment.Please try after sometime.');
                                    }
                                } else {
                                    UtilityService.showToast('error', response.errors.message);
                                }
                            }, function (error) {
                                UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                            });
                        } else {
                            $scope.showCartError = true;
                            return false;
                        }
                    } else {
                        $state.go('nurse.doctorListing',{id:$scope.patient_id});
                    }
                    setTimeout(function () {
                    angular.element('#appointmentWithModal').modal('hide');
                    angular.element('body').removeClass('modal-open');
                    angular.element('body').css('padding-right', '0px');
                    angular.element('.modal-backdrop').remove();
                }, 500);
                });
                
            }else{
                $scope.showPatientError = true;
            }

        };

        $scope.changeLanguage = function (langKey) {
            $translate.use(langKey);
        };

        /*
         * Get all patients list
         */
        $scope.getPatients = function ($select, $event) {
            var clinic_id = ''
            var apiUrl = '/patient';
            var searchKeyword = '';
            var clinic_id = ($rootScope.userRole === 'nurse') ? $rootScope.user.nurse.clinic_id : '';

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
            $scope.patient_id = item.id
            if (item) {
                $scope.showPatientError = false;
            } else {
                $scope.patient_id = undefined;
            }
        }


        /*
         * Get all patients list
         */
        $scope.getClinicCarts = function ($select, $event) {
            if ($select.open) {
                var apiUrl = '/cart';
                var searchKeyword = '';
                if (!$event) {
                    $scope.cartListpage = 1;
                    $scope.slectedCart = [];
                } else {
                    $event.stopPropagation();
                    $event.preventDefault();
                    $scope.cartListpage++;
                }

                if ($select) {
                    searchKeyword = $select.search;
                }

                var param =
                        {
                            page: $scope.cartListpage,
                            page_size: 30,
                            search: searchKeyword,
                        }
                $scope.loadingCart = true;
                $scope.enableSelectLoader($select);
                Service.httpGet(apiUrl, param, function (response) {
                    $scope.disableSelectLoader($select);
                    if (response.success) {
                        if (response.data.items.length > 0) {
                            $scope.slectedCart = $scope.slectedCart.concat(response.data.items);
                            $scope.cartTotalPage = response.data._meta.pageCount;
                        }
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.loadingCart = false;
                }, function (error) {
                    UtilityService.showToast('error', error);
                });
            }
        };

        $scope.changeBookingType = function (type) {

            if (type === 'cartbooking') {
                angular.element('#nurseCartListDiv').show();
                angular.element('#nursePateintListDiv').addClass('col-sm-6');
                
            } else {
                angular.element('#nurseCartListDiv').hide();
                angular.element('#nursePateintListDiv').removeClass('col-sm-6');
                angular.element('#nursePateintListDiv').addClass('col-sm-12');
            }
        }

        $scope.enableSelectLoader = function ($select) {
            $select.spinnerEnabled = true;
            $select.refreshing = true;
        };
        $scope.disableSelectLoader = function ($select) {
            $select.spinnerEnabled = false;
        };


    }
    angular.module('careclixApp.Nurse').controller('NursePatientAppointmentController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', 'Service', 'UtilityService', 'UtilityFactory', '$translatePartialLoader', NursePatientAppointmentController])

}());