!(function () {
    'use strict';

    /**
     * - this controller is used to list out doctor's cart appointment
     */
    function CartAppointmentController($scope, $rootScope, $state, $timeout, Service, UtilityService, UtilityFactory,$translatePartialLoader) {

        $translatePartialLoader.addPart('doctor');

        /**
         * @var 
         */
        $scope.timezone = UtilityService.currentTimezone();
        $scope.currentDateTime = UtilityService.currentDateTime();
        /**
         * @var 
         */
        $scope.page = 1;
        $scope.loadingCartApmt = false;
        $scope.totalCartApmtPage = 0;
//      $scope.totalCartApmtCount = 0;
        $scope.cartAppointment = [];
        $scope.noRecordFound = false;
        $scope.showLoadMoreBtn = false;
        $scope.selectedClinic = null;
        
        /**
         * @var $scope.appointmentNote, $scope.appointmentReason show urgent care appointment notes and reason in popup
         */
        $scope.appointmentNote = '';
        $scope.appointmentReason = '';        

        /**
         * @var used to hold pagination and clinicList 
         */
        $scope.currentPage = 1;
        $scope.clinicList = [];

        /**
         * @var to fetch scheduler clinics
         */
        $scope.schClinic = {};
        $scope.schClinicPage = 1;
        $scope.totalSchClinicPage = 0;
        $scope.loadingSchClinic = false;
        $scope.schedulerClinics = [];
        /**
         * @var to fetch scheduler clinic for add appointment form
         */
        $scope.selectClinic = {};
        $scope.schFormClinicPage = 1;
        $scope.totalSchFormClinicPage = 0;
        $scope.loadingSchFormClinic = false;
        $scope.schedulerClinicsForm = [];
        
        /**
         * @descA get doctor's cart appointment list
         */
        $scope.getDoctorCartApmt = function (isSelect) {
            
            $scope.searchBtn = true;
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            if (isSelect) {
                $scope.page = 1;
                $scope.cartAppointment = [];
            }
            $scope.searchObj = {
                page: $scope.page,
                page_size: 12,
                clinic_id:$scope.selectedClinic,
                date : UtilityService.currentDateTime()
            }; 
            Service.httpGet('/cart-appointment/get-doctor-cart-apmt', $scope.searchObj, function (response) {
                if (response.success) {
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    angular.forEach(response.data.items, function (appointment) {
                        $scope.cartAppointment.push(appointment);
                    });
                    if(response.data.items.length > 0 ){
                        $scope.showLoadMoreBtn = ($scope.page === response.data._meta.pageCount) ? false : true;
                    }
                    $scope.noRecordFound = (response.data.items.length > 0 ) ? false : true;
                } else {
                    $scope.searchBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }

                $scope.listLoader = false;
                $scope.loadMoreBtn = false;
            }, function (error) {
                $scope.listLoader = false;
                $scope.loadMoreBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        if ($state.current.name === 'doctor.cartAppointment' || ($state.current.name === 'clinic.cartAppointment' && $rootScope.userRole === 'clinic' )) {
            $scope.getDoctorCartApmt();
        }        

        /*
         * LoadMore Doctors
         */
        $scope.loadMoreAppointment = function (page) {
            $scope.loadMoreBtn = true;
            $scope.page = page;
            $scope.getDoctorCartApmt();
        };
        

        $scope.acceptCartRequest = function (appointment_id, appCode) {
            var params = {
                appointment_id: appointment_id,
                timezone: $scope.timezone,
                date: $scope.currentDateTime
            }
//            angular.element('acceptBtnLoader_'+appointment_id).css('dispaly','block');
//            return false;
            Service.httpPost('/cart-appointment/accept-cart-request', params, function (response) {
                var cartAppointment = response.data;
                if (response.success) {
                    Service.httpGet('/appointment/status-update', {appointment_id: appointment_id, status: 'admit'}, function (response) {
                        if (response.success) {
                            $scope.prortc.sendNotification($rootScope.user.id, response.data.clinic_user_id, '', 'accept_appointment');
                            $scope.prortc.sendNotification($rootScope.user.id, response.data.patient_user_id, '', 'accept_appointment');


                            var tmpParams = {appointment_id: cartAppointment.id,cart_id:cartAppointment.cart_id,clinic_id:cartAppointment.clinic_id};
                            $scope.prortc.sendNotification($rootScope.user.id, '', tmpParams, 'cart_accepted_by_another_doctor');


                            $state.go('calling', {id: appCode});
                        }
                        $scope.getDoctorCartApmt();
                    }, function (error) {
                    });
                    
                    $timeout(function () {
                        $scope.prortc.admit($rootScope.user.id, appointment_id, appCode);
                    }, 5000);
                     
                    

                } else {
                    if (response.errors[0].message[0].message) {
                        UtilityService.showToast('error', response.errors[0].message[0].message);
                    } else {
                        UtilityService.showToast('error', getErrorMessage('api_error'));
                    }
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.$on('reset-cart-state', function (event) {
            $scope.getDoctorCartApmt();
        });
        
         /*
         * Change Appointment Status
         */
        $scope.openNotePopup = function (appData) {
            $scope.appointmentNote = (appData.cart_note) ? appData.cart_note : '-';
            $scope.appointmentReason = (appData.reason_of_visit) ? appData.reason_of_visit : '-';
            UtilityService.angularElementByID("noteModal").modal('show');
        };
        
        $scope.showprofilepage = function (appData) {
            UtilityService.angularElementByID('upcominappoinment').modal('hide');
            $timeout(function () {
                $state.go('doctor.patientProfile', {id: appData.patient_id.id}, {reload: true, inherit: false, notify: true});
            }, 500);

        }

        /**
         * Enable Ui-select loader
         */
        $scope.enableSelectLoader = function ($select) {
            $select.spinnerEnabled = true;
            $select.refreshing = true;
        };
        /**
         * Disable ui-select loader
         */
        $scope.disableSelectLoader = function ($select) {
            $select.spinnerEnabled = false;
        };

        /**
         * @desc call 
         */
        $scope.refreshPage = function () {
            $scope.showLoadMoreBtn = false;
            $scope.loadMoreBtn     = false;
            $scope.cartAppointment =[];
            $scope.getDoctorCartApmt(true);
        }

        $scope.titleCase = function (str) {
            return str.replace(/\w\S*/g, function (txt) {
                return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
            });
        }        
        /**
         * @descA get scheduler clinics
         * used to clinic dropdown at today-schedule
         * first clinic will be selected and fetch month's appointments 
         */
        $scope.getSchedulerClinics = function ($select, $event, open, page_size, callback) {
            if (open) {
                if ($select) {
                    $scope.enableSelectLoader($select);
                }
                var searchKeyword = '';
                if (!$event) {
                    $scope.schClinicPage = 1;
                    $scope.schedulerClinics = [];

                } else {
                    $event.stopPropagation();
                    $event.preventDefault();
                    $scope.schClinicPage++;
                }

                if ($select) {
                    searchKeyword = $select.search;
                }

                var param =
                        {
                            page: $scope.schClinicPage,
                            page_size: page_size || 30,
                            search: searchKeyword,
                            is_favorite: true
                        }
                $scope.loadingSchClinic = true;
                $timeout(function () {
                    Service.httpGet('/clinic-admin/get-sch-clinic-list', param, function (response) {
                        if (response.success) {
                            if (response.data.items.length > 0) {
                                $scope.schedulerClinics = $scope.schedulerClinics.concat(response.data.items);
                                $scope.totalSchClinicPage = response.data._meta.pageCount;
                            }

                            if (callback) {
                                callback();
                            }

                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                        $scope.loadingSchClinic = false;
                        if ($select) {
                            $scope.disableSelectLoader($select);
                        }
                    }, function (error) {
                        if ($select) {
                            $scope.disableSelectLoader($select);
                        }
                        UtilityService.showToast('error', error);
                    });
                }, 10);

            }
        }

        $scope.onSchClinicSelect = function (obj, model) {
            // $scope.dt = new Date();
            // uiCalendarConfig.calendars.myCalendar.fullCalendar('gotoDate', $scope.dt); // go to current date when clinic gets changed
            // $scope.todayApppointmentList = [];
            $scope.selectedClinic = obj ? obj.id : 'all';
            $scope.refreshPage();
        }

        if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') {
            $scope.getSchedulerClinics(false, false, true, false, function () {
                if ($scope.schedulerClinics.length > 0) {
                    $scope.schClinic.selected = $scope.schedulerClinics[0];
                    $scope.selectedClinic = $scope.schedulerClinics[0].id;
                    $scope.refreshPage();
                }
            });
        }

        


    }
    angular.module('careclixApp.Doctor').controller('CartAppointmentController', ['$scope', '$rootScope', '$state', '$timeout', 'Service', 'UtilityService', 'UtilityFactory', '$translatePartialLoader',CartAppointmentController]);
}());