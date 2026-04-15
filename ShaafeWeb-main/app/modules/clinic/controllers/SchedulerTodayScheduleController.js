!(function () {
    'use strict';

    function SchedulerTodayScheduleController($scope, $rootScope, $state, $stateParams, $timeout, AdminService, UtilityFactory, UtilityService, Service, uiCalendarConfig, $translatePartialLoader, $window, $translate) {
        $translatePartialLoader.addPart('clinic');
        $scope.dt = new Date();

        $rootScope.userRole = UtilityService.getUserRole();

        $scope.currentDateTime = UtilityService.currentDateTime();
        $scope.country = [];
        $scope.states = [];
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
         * @var to fetch doctor's list for add appointment form
         */
        $scope.selectDoctor = {}
        $scope.doctorPage = 1;
        $scope.totalDoctorPage = 0;
        $scope.loadingDoctor = false;
        $scope.doctorListForm = [];

        /**
         * @var 
         */
        $scope.noRecordFound = false;
        $scope.defaultCountryAndState = UtilityService.defaultCountryAndState();
        $scope.timezone = UtilityService.currentTimezone();

        $scope.pageLoader = true;
        $scope.todayApppointmentList = [];
        $scope.submitType = "addNew";
        $scope.addEditTitle = "ADD_A_NEW_APPOINTMENT";
        $scope.rightBarCurruentDate = '';
        setTimeout(function () {
            $scope.rightBarCurruentDate = UtilityService.viewAppointmentCurrentDate($rootScope.selectedLanguage);
        }, 500);


        /**
         * @var
         */
        $scope.upcomingApppointmentList = [];
        /**
         * @var
         */
        $scope.isNormalBActive = false;
        $scope.isInstantBActive = false;


        /**
         * @var appointment counts 
         */
        $scope.pendingCount = 0;
        $scope.acceptedCount = 0;
        $scope.enteredCount = 0;
        $scope.completedCount = 0;

        $scope.insurenceDetail = {};
        $scope.doctorAcceptInsurance = '';
        $scope.paymentMethod = 'stripe';
        $scope.clinicfees = '';
        $scope.cardYears = UtilityFactory.cardYears();
        $scope.paymentKey = '';
        $scope.term = {accept_terms_condition: false};
        $scope.cardObj = angular.copy({
            card_number: '',
            month: '',
            year: '',
            card_name: '',
            cvv_number: ''
        });
        $scope.cardForm = angular.copy($scope.cardObj);
        $scope.groupInfo = [];
        $scope.localeList = angular.copy(UtilityFactory.goldenPayLocale()); //-- 26122017
        $scope.cardTypelist = angular.copy(UtilityFactory.goldenPayCardType()); //-- 26122017
        $scope.goldenpayObj = angular.copy({
            locale: 'en',
            cardType: 'v'
        }); //-- 26122017
        
        $scope.clinicBookingType = 'both';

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
            $scope.getAppointmentsDateRangeByClinic();

            $scope.getPendingAppointmentsDateByClinic(false);
            $scope.getAcceptAppointmentsDateByClinic(false);
        }

        /**
         * @desc on calendar date select
         */
        $scope.onDateChange = function (date) {
            $scope.dt = date;
            $scope.getPendingAppointmentsDateByClinic(false);
            $scope.getAcceptAppointmentsDateByClinic(false);
        }

        /**
         * @desc on calendar date select
         */
        $scope.onMonthChange = function (currentMonthYear) {
            var monthYearArr = currentMonthYear.split(' '),
                    date = '01' + '-' + monthYearArr[0] + ' ' + monthYearArr[1],
                    dateObj = UtilityService.startAndEndDateOfMonth(date);
            $scope.calendarDate = dateObj;
            $scope.getAppointmentsDateRangeByClinic();

        }


        /*
         * Country list
         */
        $scope.countryList = function () {
            Service.httpGet('/list/country', {}, function (response) {
                if (response.success) {
                    $scope.country = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        if ($state.current.name !== 'admin.clinicList') {
            $timeout(function () {
                $scope.countryList();
            }, 1500)
        }

        $scope.countryListLicence = function (clinicId) {
            $scope.country_id = '';
            Service.httpGet('/list/licence-countries', clinicId, function (response) {
                if (response.success) {
                    $scope.country = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.getStatesLicence = function (clinicId) {
            $scope.stateLoader = true;
            Service.httpGet('/list/licence-states', clinicId, function (response) {
                if (response.success) {
                    $scope.pageLoader = false;
                    $scope.states = response.data;
                    if (response.data.length > 0) {
                        $scope.isStateAvailable = true;
                    } else {
                        $scope.isStateAvailable = false;
                    }

                } else {
                    $scope.isStateAvailable = false;
                    $scope.states = []
                    // UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.stateLoader = false;
            }, function (error) {
                $scope.isStateAvailable = false;
                $scope.stateLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * State list by country id
         */
        $scope.getStates = function (country_id, isSelectCountry) {
            
            if (!country_id) {
                $scope.states = [];
                return false;
            }
            //  $scope.pageLoader = true;
            $scope.stateLoader = true;
            Service.httpGet('/list/states', country_id, function (response) {
                $scope.stateLoader = true;
                if (response.success) {
                    $scope.pageLoader = false;
                    $scope.states = response.data;
                    if (response.data.length > 0) {
                        $scope.isStateAvailable = true;
                    } else {
                        $scope.isStateAvailable = false;
                    }

                } else {
                    $scope.isStateAvailable = false;
                    $scope.states = []
                    // UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.stateLoader = false;
            }, function (error) {
                $scope.isStateAvailable = false;
                $scope.stateLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };








        $scope.uiConfig = {
            calendar: {
                height: 'auto',
                editable: false,
                schedulerLicenseKey: 'GPL-My-Project-Is-Open-Source',
                header: {
                    left: 'prev',
                    center: 'title',
                    right: 'next'
                },
                // eventClick: $scope.showAppointments,
                // eventDrop: $scope.alertOnDrop,
                // eventResize: $scope.alertOnResize,
                dayClick: function (date, allDay, jsEvent, view) {
                    $scope.onDateChange(date.format());
                    angular.element('.fc-day-top').removeClass('selected-date');
                    angular.element('.fc-day-top[data-date="' + date.format() + '"]').addClass('selected-date');
                },
            }
        };
        $scope.calEventsExt = {
            color: '#f00',
            textColor: 'yellow'
                    //events: []
        };
        $scope.eventsF = function (start, end, timezone, callback) {
            var s = new Date(start).getTime() / 1000;
            var e = new Date(end).getTime() / 1000;
            var m = new Date(start).getMonth();
            var Y = new Date(start).getYear();
            if ($scope.eventClick) {
                var currentMonthYear = $(".fc-center h2").text();
                $scope.onMonthChange(currentMonthYear);
            }
            callback($scope.events);
            $scope.eventClick = true;
        };

        $scope.eventSources = [$scope.calEventsExt, $scope.eventsF, []];

        $scope.getCurrentMonth = function (currentMonthYear) {
            var monthYearArr = currentMonthYear.split(' '),
                    date = '01' + '-' + monthYearArr[0] + ' ' + monthYearArr[1],
                    dateObj = UtilityService.startAndEndDateOfMonth(date);
            $scope.calendarDate = dateObj;
            $scope.getAppointmentsByMonthByClinic();
        };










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
            $scope.dt = new Date();
            uiCalendarConfig.calendars.myCalendar.fullCalendar('gotoDate', $scope.dt); // go to current date when clinic gets changed
            $scope.todayApppointmentList = [];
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

        $scope.getAppointmentsDateRangeByClinic = function () {
            //console.log("selectedclinc",$scope.selectedClinic);
            if ($scope.selectedClinic != undefined) {

                angular.element('.fc-day-top').removeClass('pending-appointment');
                angular.element('.fc-day-top').removeClass('selected-date');

                var dateObj = ($scope.calendarDate) ? $scope.calendarDate : UtilityService.startAndEndDateOfMonth();
                var params = {
                    clinic_id: $scope.selectedClinic,
                    from_date: dateObj.start,
                    to_date: dateObj.end,
                    timezone: $scope.timezone,
                }

                Service.httpGet('/clinic-admin/appointments-date-range-by-clinic', params, function (response) {
                    if (response.success) {
                        angular.forEach(response.data.items, function (obj) {
                            if (obj.status == 'pending' && (obj.end_client_time >= $scope.currentDateTime)) {
                                var tmpDate = new Date(obj.start_client_time);
                                angular.element('.fc-day-top[data-date="' + moment(tmpDate).format('YYYY-MM-DD') + '"]').addClass('pending-appointment');
                            }
                        });
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };

        $scope.getAppointmentsDateByClinic = function (dateObj, callback) {
            $scope.upcomingApppointmentList = [];
            $scope.appointmentLoader = true;
            dateObj = (dateObj) ? dateObj : $scope.dt;
            var params = {
                clinic_id: $scope.selectedClinic,
                date: moment(dateObj).format('YYYY-MM-DD'),
                timezone: $scope.timezone,
            }
            Service.httpGet('/clinic-admin/appointments-date-by-clinic', params, function (response) {
                if (response.success) {

                    if (params.date == moment().format('YYYY-MM-DD')) {
                        $scope.todayApppointmentList = response.data.items
                    }
                    $scope.upcomingApppointmentList = response.data.items;

                    if (callback) {
                        callback()
                    }

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.appointmentLoader = false;
            }, function (error) {
                $scope.appointmentLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };


        $scope.pendingAppointmentPage = 1;
        $scope.pendingApppointmentList = [];
        $scope.totalPendingAppointmentPage = 0;
        $scope.totalPendingCount = 0;
        /**
         * @descA get pending appointment 
         */
        $scope.getPendingAppointmentsDateByClinic = function ($event, dateObj, callback) {

            if (!$event) {
                $scope.pendingAppointmentPage = 1;
                $scope.pendingApppointmentList = [];

            } else {
                $scope.pendingAppointmentPage++;
            }

            dateObj = (dateObj) ? dateObj : $scope.dt;
            var params = {
                page: $scope.pendingAppointmentPage,
                clinic_id: $scope.selectedClinic,
                date: moment(dateObj).format('YYYY-MM-DD'),
                timezone: $scope.timezone,
            }
            $scope.pendingAppointmentLoader = true;
            Service.httpGet('/clinic-admin/pending-appointments-date-by-clinic', params, function (response) {
                if (response.success) {
                    if (response.data.items.length > 0) {
                        $scope.pendingApppointmentList = $scope.pendingApppointmentList.concat(response.data.items);
                        $scope.totalPendingAppointmentPage = response.data._meta.pageCount;
                        $scope.totalPendingCount = response.data._meta.totalCount;
                    } else {
                        $scope.totalPendingCount = 0;
                    }
                    if (callback) {
                        callback();
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.pendingAppointmentLoader = false;
            }, function (error) {
                UtilityService.showToast('error', error);
            });
        }

        $scope.acceptAppointmentPage = 1;
        $scope.acceptApppointmentList = [];
        $scope.totalAcceptAppointmentPage = 0;
        $scope.totalAcceptCount = 0;
        /**
         * @descA get pending appointment 
         */
        $scope.getAcceptAppointmentsDateByClinic = function ($event, dateObj, callback) {

            dateObj = (dateObj) ? dateObj : $scope.dt;
            var params = {
                page: $scope.acceptAppointmentPage,
                clinic_id: $scope.selectedClinic,
                date: moment(dateObj).format('YYYY-MM-DD'),
                timezone: $scope.timezone,
            }


            if (!$event) {
                $scope.acceptAppointmentPage = 1;
                $scope.acceptApppointmentList = [];
                if (params.date == moment().format('YYYY-MM-DD')) {
                    $scope.todayApppointmentList = [];
                }
            } else {
                $scope.acceptAppointmentPage++;
            }

            $scope.pendingAppointmentLoader = true;
            Service.httpGet('/clinic-admin/accepted-appointments-date-by-clinic', params, function (response) {
                if (response.success) {
                    if (response.data.items.length > 0) {

                        if (params.date == moment().format('YYYY-MM-DD')) {
                            $scope.todayApppointmentList = $scope.todayApppointmentList.concat(response.data.items);
                        }
                        $scope.acceptApppointmentList = $scope.acceptApppointmentList.concat(response.data.items);
                        $scope.totalAcceptAppointmentPage = response.data._meta.pageCount;
                        $scope.totalAcceptCount = response.data._meta.totalCount;
                    } else {
                        $scope.totalAcceptCount = 0;
                    }
                    if (callback) {
                        callback();
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.pendingAppointmentLoader = false;
            }, function (error) {
                UtilityService.showToast('error', error);
            });
        }





        /*
         * Change Appointment Status
         */
        $scope.changeStatus = function (status, id) {
            $scope.apLoader = true;
            $('#acceptbtn_' + id).attr("disabled", true);
            $('#accept_' + id).attr("disabled", true); // to disable multiple click
            Service.httpGet('/appointment/status-update', {
                appointment_id: id,
                status: status
            }, function (response) {
                if (response.success) {
                    $scope.apLoader = false;
                    if (status == 'reject') {
                        UtilityService.showToast('success', Message.getSuccessMessage('status_change_reject'));
                    } else {
                        UtilityService.showToast('success', Message.getSuccessMessage('status_change_accept'));
                    }
                    $scope.refreshPage();


                    /*if(status == 'reject'){
                     $scope.prortc.sendNotification($rootScope.user.id,response.data.clinic_user_id,'', 'cancel_appointment');
                     $scope.prortc.sendNotification($rootScope.user.id,response.data.patient_user_id,'', 'cancel_appointment');
                     }else{
                     $scope.prortc.sendNotification($rootScope.user.id,response.data.clinic_user_id,'', 'accept_appointment');
                     $scope.prortc.sendNotification($rootScope.user.id,response.data.patient_user_id,'', 'accept_appointment');
                     }*/

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.apLoader = false;
            }, function (error) {
                $scope.apLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.showprofilepageNewTab = function (patient_id) {
            UtilityService.angularElementByID('upcominappoinment-show').modal('hide');
            $timeout(function () {
                window.open('clinic/patient-profile/' + patient_id, '_blank');
            }, 500);

        }

        $scope.formateTime = function (dateTime) {
            if (dateTime) {
                return UtilityService.formateTime(dateTime);
            }
        };













        /*----------------add appointment--------------------------------*/
        $scope.reasons = [];
        $scope.specialities = [];
        $scope.selectPatient = {};
        $scope.appointmentFormObj = angular.copy({
            'appointment': {
                doctor_schedule_id: '',
                doctor_id: '',
                patient_id: '',
                date: '',
                start_time: '',
                end_time: '',
                timezone: UtilityService.currentTimezone()
            },
            reason: '',
            questionnaire: '',
            payment: {
                token: $scope.client_key,
                amount: $scope.amount,
                card: ''
            },
            'is_insurance': false
        });
        $scope.appointmentForm = $scope.appointmentFormObj;

        $scope.bookingOptions = {
            changeYear: true,
            changeMonth: true,
            yearRange: '1900:-0',
            dateFormat: "mm/dd/yy",
            minDate: new Date(),
            // maxDate: 'today',
            showWeeks: false
        };
        $scope.appointment_date = new Date();

        $scope.modeOfCommunication = [];

        $scope.titleCase = function (str) {
            return str.replace(/\w\S*/g, function (txt) {
                return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
            });
        }

        $scope.changeBdayFormat = function (date) {
            return moment(date).format('MM/DD/YYYY');
        }

        $scope.speciallityList = function (clinic_id) {
            Service.httpGet('/list/doctors-specialities', clinic_id, function (response) {
                if (response.success) {
                    $scope.specialities = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', error);
            });
        };

        $scope.createAppointment = function (doc) {
            $scope.submitType = "addNew";
            $scope.addEditTitle = "ADD_A_NEW_APPOINTMENT";
            $scope.selectClinic.selected = undefined;
            $scope.selectPatient.selected = undefined;
            $scope.selectDoctor.selected = undefined;
            $scope.doctor_id = '';
            $scope.clinic_id = '';
            $scope.doctor_id = '';
            $scope.appointment_date = new Date();
            $scope.fiveMinSlotes = [];
            $scope.fifteenMinSlotes = [];
            $scope.thirtyMinSlotes = [];
            $scope.fortyfiveMinSlotes = [];
            $scope.sixtyMinSlotes = [];
            $scope.patient = [];
            $scope.specialities = [];
            $scope.reasons = [];

            $scope.telephoneMode = false;
            $scope.videoMode = false;
            $scope.clinicMode = false;
            $scope.appointmentForm.reason = '';

            $scope.appointmentForm.booking_type = 'normal';
            $scope.booking_type = 'normal';

            $scope.appointmentForm = angular.copy($scope.appointmentFormObj);
            $scope.appointmentFrmAll.$setPristine();
            $scope.appointmentFrmAll.$setUntouched();

            angular.element('#addAppoinment').modal('show');

        };

        $scope.PatientPage = 1;
        $scope.totalPatientPage = 0;
        $scope.loadingPatient = false;
        $scope.getpatientName = function ($select, $event, open, patient_id, callback) {
            var clinic_id = $scope.clinic_id;

            if (clinic_id && open) {
                if ($select) {
                    $scope.enableSelectLoader($select)
                }
                var searchKeyword = '';
                if (!$event) {
                    $scope.PatientPage = 1;
                    $scope.patient = [];

                } else {
                    $event.stopPropagation();
                    $event.preventDefault();
                    $scope.PatientPage++;
                }

                if ($select) {
                    searchKeyword = $select.search;
                }

                var param =
                        {
                            page: $scope.PatientPage,
                            page_size: 30,
                            clinic_id: clinic_id,
                            patient_id: patient_id || '',
                            search: searchKeyword,
                            orderbylname: 1,
                            status: 'active',
                            expand: 'user'
                        }
                $scope.loadingPatient = true;
                $timeout(function () {
                    Service.httpGet('/patient', param, function (response) {
                        if ($select) {
                            $scope.disableSelectLoader($select)
                        }
                        if (response.success) {
                            if (response.data.items.length > 0) {
                                $scope.patient = $scope.patient.concat(response.data.items);
                                $scope.totalPatientPage = response.data._meta.pageCount;
                            }

                            if (callback) {
                                callback();
                            }

                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                        $scope.loadingPatient = false;
                    }, function (error) {
                        if ($select) {
                            $scope.disableSelectLoader($select)
                        }
                        UtilityService.showToast('error', error);
                    });
                }, 10);

            }
        }

        /**
         * @descA get scheduler clinics 
         * used to clinic dropdown at today-schedule at
         * in add appointment form   
         */
        $scope.getschedulerClinicsForm = function ($select, $event, open, clinic_id, callback) {
            if (open) {
                if ($select) {
                    $scope.enableSelectLoader($select);
                }
                var searchKeyword = '';
                if (!$event) {
                    $scope.schFormClinicPage = 1;
                    $scope.schedulerClinicsForm = [];

                } else {
                    $event.stopPropagation();
                    $event.preventDefault();
                    $scope.schFormClinicPage++;
                }

                if ($select) {
                    searchKeyword = $select.search;
                }

                var param =
                        {
                            page: $scope.schFormClinicPage,
                            page_size: 30,
                            clinic_id: clinic_id || '',
                            search: searchKeyword,
                            is_favorite: true
                        }
                $scope.loadingSchFormClinic = true;
                $timeout(function () {
                    Service.httpGet('/clinic-admin/get-sch-clinic-list', param, function (response) {
                        if ($select) {
                            $scope.disableSelectLoader($select);
                        }
                        if (response.success) {
                            if (response.data.items.length > 0) {
                                $scope.schedulerClinicsForm = $scope.schedulerClinicsForm.concat(response.data.items);
                                $scope.totalSchFormClinicPage = response.data._meta.pageCount;
                            }

                            if (callback) {
                                callback();
                            }

                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                        $scope.loadingSchFormClinic = false;
                    }, function (error) {
                        if ($select) {
                            $scope.disableSelectLoader($select);
                        }
                        UtilityService.showToast('error', error);
                    });
                }, 10);

            }
        }


        /**
         * @desc get doctor's list 
         * for add appointment form
         */
        $scope.getDoctorName = function ($select, $event, open, doctor_id, callback) {
            var clinic_id = $scope.clinic_id;

            if (clinic_id && open) {

                if ($select) {
                    $scope.enableSelectLoader($select)
                }
                var searchKeyword = '';
                if (!$event) {
                    $scope.doctorPage = 1;
                    $scope.doctorListForm = [];

                } else {
                    $event.stopPropagation();
                    $event.preventDefault();
                    $scope.doctorPage++;
                }

                if ($select) {
                    searchKeyword = $select.search;
                }

                var param =
                        {
                            page: $scope.doctorPage,
                            page_size: 30,
                            clinic_id: clinic_id,
                            doctor_id: doctor_id || '',
                            country_id: $scope.country_id,
                            state_id: $scope.state_id,
                            speciality_id: $scope.speciality_id,
                            search: searchKeyword,
                            status: 'active',
                            expand: 'user,doctorreviews'
                        }
                $scope.loadingDoctor = true;
                $timeout(function () {
                    Service.httpGet('/doctor', param, function (response) {
                        if ($select) {
                            $scope.disableSelectLoader($select);
                        }
                        if (response.success) {
                            if (response.data.items.length > 0) {
                                $scope.doctorListForm = $scope.doctorListForm.concat(response.data.items);
                                $scope.totalDoctorPage = response.data._meta.pageCount;
                            }

                            if (callback) {
                                callback();
                            }

                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                        $scope.loadingDoctor = false;
                    }, function (error) {
                        if ($select) {
                            $scope.disableSelectLoader($select);
                        }
                        UtilityService.showToast('error', error);
                    });
                }, 10);

            }
        };

        $scope.onCountrySelect = function (country_id) {
            
//            if ($scope.clinic_id == undefined || $scope.clinic_id == '') {
                $scope.getStates(country_id);
//            }
            $scope.resetDoctorDetails();
            $scope.state_id = '';
            $timeout(function () {
                $('.selectpicker, select[selectpicker]').selectpicker('refresh');
            }, 1);
        }

        $scope.onDoctorSelect = function (obj, model) {
            if (!obj.is_online) {
                $scope.isInstantBActive = false;
            } else {
                $scope.isInstantBActive = true;
            }
            $scope.appointmentForm.appointment.start_time = '';
            $scope.appointmentForm.appointment.end_time = '';

            $scope.appointmentForm.booking_type = '';
            $scope.booking_type = '';
            $scope.doctor_id = obj.id;
            $scope.getReasons($scope.doctor_id);
            $scope.getDoctorDetail($scope.doctor_id);
        }

        $scope.resetDoctorDetails = function () {
            $scope.fiveMinSlotes = [];
            $scope.fiveMinBookedAppntmnts = [];
            $scope.fifteenMinSlotes = [];
            $scope.fifteenMinBookedAppntmnts = [];
            $scope.thirtyMinSlotes = [];
            $scope.thirtyMinBookedAppntmnts = [];
            $scope.fortyfiveMinSlotes = [];
            $scope.fortyfiveMinBookedAppntmnts = [];
            $scope.sixtyMinSlotes = [];
            $scope.sixtyMinBookedAppntmnts = [];
            $scope.doctorListForm = [];
            $scope.selectDoctor.selected = undefined;
            $scope.doctor_id = '';
        }


        $scope.getReasons = function (doctorID, callback) {
            $scope.appointmentForm.appointment.doctor_id = doctorID;
            Service.httpGet('/doctor/' + doctorID + '/reason-of-visit', {}, function (response) {
                if (response.success) {
                    $scope.reasons = [];
                    if (response.data.length > 0) {
                        $scope.reasons = response.data;
                        $timeout(function () {
                            $('.selectpicker, select[selectpicker]').selectpicker('refresh');
                        }, 1);
                    }

                    if (callback) {
                        callback();
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.apLoader = false;
            }, function (error) {
                $scope.apLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };



        /*
         * Convert appointment timeschedule
         */
        $scope.fiveMinSlotes = [];
        $scope.fifteenMinSlotes = [];
        $scope.thirtyMinSlotes = [];
        $scope.fortfiveMinSlotes = [];
        $scope.sixtyMinSlotes = [];
        $scope.appointmentObjArr = [];
        $scope.timSlotArr = [];
        var starttime, endtime, currentScheduleId;

        /*
         * Get schedules by clinic id and day no
         */
        $scope.getSchedules = function (selectedDay, selecteDate) {

            var day = (selectedDay) ? selectedDay : moment().day().toString(); // Return day count 0 1 2 3 4 5 6
            var date = (selecteDate) ? selecteDate : moment().format('YYYY-MM-DD'); // Return day count 0 1 2 3 4 5 6
            var doctor_id = $scope.doctor_id;
            var clinic_id = $scope.clinic_id
            if (doctor_id && clinic_id) {
                $scope.scheduleLoader = true;
                $scope.noScheduleFound = false;

                var params = {
                    doctor_id: doctor_id,
                    clinic_id: clinic_id,
                    day: day,
                    date: date,
                    timezone: $scope.timezone
                }
                Service.httpGet('/patient/schedule-by-doctor', params, function (response) {
                    if (response.success) {
                        $scope.schedules = response.data;
                        $scope.noScheduleFound = (response.data.length) ? false : true;
                        if ($state.current.name !== 'patient.doctDetailBookAptment') {
                            $scope.appointmentSlote();
                        }
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.stepForm = true;
                    $scope.pageLoader = false;
                    $scope.scheduleLoader = false;
                }, function (error) {
                    $scope.stepForm = true;
                    $scope.pageLoader = false;
                    $scope.scheduleLoader = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };


        $scope.appointmentSlote = function () {
            $scope.fiveMinSlotes = [];
            $scope.fifteenMinSlotes = [];
            $scope.fiveMinBookedAppntmnts = [];
            $scope.fifteenMinBookedAppntmnts = [];
            $scope.thirtyMinBookedAppntmnts = [];
            $scope.fortyfiveMinBookedAppntmnts = [];
            $scope.sixtyMinBookedAppntmnts = [];
            $scope.thirtyMinSlotes = [];
            $scope.fortyfiveMinSlotes = [];
            $scope.sixtyMinSlotes = [];

            $scope.currentSelectedDate = ($scope.currentSelectedDate) ? $scope.currentSelectedDate : moment().format('MMMM Do YYYY');
            $scope.appointmentForm.appointment.date = ($scope.appointmentForm.appointment.date) ? $scope.appointmentForm.appointment.date : moment().toDate();
            var fiveMinData = UtilityService.filterData($scope.schedules, 'duration', 5),
                    fifteenMinData = UtilityService.filterData($scope.schedules, 'duration', 15),
                    thirtyMinData = UtilityService.filterData($scope.schedules, 'duration', 30),
                    fortyfiveMinData = UtilityService.filterData($scope.schedules, 'duration', 45),
                    sixtyMinData = UtilityService.filterData($scope.schedules, 'duration', 60);


            angular.forEach(fiveMinData, function (data) {
                angular.element.merge($scope.fiveMinBookedAppntmnts, data.appointment);
            });
            angular.forEach(fifteenMinData, function (data) {
                angular.element.merge($scope.fifteenMinBookedAppntmnts, data.appointment);
            });
            angular.forEach(thirtyMinData, function (data) {
                angular.element.merge($scope.thirtyMinBookedAppntmnts, data.appointment);
            });
            angular.forEach(fortyfiveMinData, function (data) {
                angular.element.merge($scope.fortyfiveMinBookedAppntmnts, data.appointment);
            });
            angular.forEach(sixtyMinData, function (data) {
                angular.element.merge($scope.sixtyMinBookedAppntmnts, data.appointment);
            });


            $scope.convertTimeSchedules(fiveMinData, 5);
            $scope.convertTimeSchedules(fifteenMinData, 15);
            $scope.convertTimeSchedules(thirtyMinData, 30);
            $scope.convertTimeSchedules(fortyfiveMinData, 45);
            $scope.convertTimeSchedules(sixtyMinData, 60);


            $scope.removeLastTimeSlote(5);
            $scope.removeLastTimeSlote(15);
            $scope.removeLastTimeSlote(30);
            $scope.removeLastTimeSlote(45);
            $scope.removeLastTimeSlote(60);


            if ($scope.fiveMinSlotes.length == 0 && $scope.fifteenMinSlotes.length == 0 && $scope.thirtyMinSlotes.length == 0 && $scope.fortyfiveMinSlotes.length == 0 && $scope.sixtyMinSlotes.length == 0) {
                $scope.noScheduleFound = true;
            }

        };

        $scope.convertTimeSchedules = function (filterData, interval) {

            filterData.forEach(function (result, key) {
                starttime = result.start_time;
                endtime = result.end_time;
                currentScheduleId = result.id;
                $scope.appointmentObjArr.push({
                    times: [],
                    doctor_schedule_id: result.id
                });
                $scope.removeLastTimeSlote(interval);
                var selectedDate = UtilityService.dbDateFormate($scope.appointmentForm.appointment.date);
                selectedDate = selectedDate + ' ' + starttime;

                var checkFiveMinSlotExist = UtilityService.filterData($scope.fiveMinSlotes, 'start_time', selectedDate),
                        checkFifteenMinSlotExist = UtilityService.filterData($scope.fifteenMinSlotes, 'start_time', selectedDate),
                        checkThirtyMinSlotExist = UtilityService.filterData($scope.thirtyMinSlotes, 'start_time', selectedDate),
                        checkFortyFiveMinSlotExist = UtilityService.filterData($scope.fortyfiveMinSlotes, 'start_time', selectedDate),
                        checkSixtyMinSlotExist = UtilityService.filterData($scope.sixtyMinSlotes, 'start_time', selectedDate);

                var newtime = moment(UtilityService.dbDateFormate($scope.appointmentForm.appointment.date) + ' ' + starttime).format();
                var currtime = moment().format();
                if (newtime > currtime) {
                    if (interval === 5 && !checkFiveMinSlotExist.length) {
                        $scope.fiveMinSlotes.push({
                            slot: starttime,
                            doctor_schedule_id: result.id
                        });

                    }
                    if (interval === 15 && !checkFifteenMinSlotExist.length) {
                        $scope.fifteenMinSlotes.push({
                            slot: starttime,
                            doctor_schedule_id: result.id
                        });

                    }
                    if (interval === 30 && !checkThirtyMinSlotExist.length) {
                        $scope.thirtyMinSlotes.push({
                            slot: starttime,
                            doctor_schedule_id: result.id
                        });
                    }
                    if (interval === 45 && !checkFortyFiveMinSlotExist.length) {
                        $scope.fortyfiveMinSlotes.push({
                            slot: starttime,
                            doctor_schedule_id: result.id
                        });
                    }
                    if (interval === 60 && !checkSixtyMinSlotExist.length) {
                        $scope.sixtyMinSlotes.push({
                            slot: starttime,
                            doctor_schedule_id: result.id
                        });
                    }
                }

                $scope.appointmentObjArr[key]['times'].push(starttime);


                var fullStartTime = moment(UtilityService.changeDateFormate(moment().format()) + ' ' + starttime).format();
                var fullEndTime = moment(UtilityService.changeDateFormate(moment().format()) + ' ' + endtime).format();

                while (starttime != endtime && starttime < endtime && fullStartTime < fullEndTime) {
                    var tempSchedId = result.id;
                    fullStartTime = moment(UtilityService.convertTimeSloteWithDate(fullStartTime, interval)).format();
                    starttime = UtilityService.convertTimeSlote(starttime, interval);

                    var newtime = moment(UtilityService.dbDateFormate($scope.appointmentForm.appointment.date) + ' ' + starttime).format();
                    var currtime = moment().format();
                    if (newtime > currtime) {
                        if (interval === 5) {
                            $scope.fiveMinSlotes.push({
                                slot: starttime,
                                doctor_schedule_id: result.id
                            });
                        }
                        if (interval === 15) {
                            $scope.fifteenMinSlotes.push({
                                slot: starttime,
                                doctor_schedule_id: result.id
                            });
                        }
                        if (interval === 30) {
                            $scope.thirtyMinSlotes.push({
                                slot: starttime,
                                doctor_schedule_id: result.id
                            });
                        }
                        if (interval === 45) {
                            $scope.fortyfiveMinSlotes.push({
                                slot: starttime,
                                doctor_schedule_id: result.id
                            });
                        }
                        if (interval === 60) {
                            $scope.sixtyMinSlotes.push({
                                slot: starttime,
                                doctor_schedule_id: result.id
                            });
                        }
                    }

                    if (currentScheduleId === tempSchedId) {
                        $scope.appointmentObjArr[key]['times'].push(starttime);
                    }
                }

            });
        };

        /*
         *Remove Last time slote
         */
        $scope.removeLastTimeSlote = function (interval) {
            if (interval === 5) {
                if ($scope.fiveMinSlotes.length > 0) {
                    var lastarray = $scope.fiveMinSlotes[$scope.fiveMinSlotes.length - 1];
                    var lasttime = '';
                    $.each(lastarray, function (key, val) {
                        if (key == 'slot') {
                            lasttime = val;
                        }
                    });
                    if (lasttime != '23:55:00') {
                        $scope.fiveMinSlotes.pop();
                    }
                }
            }
            if (interval === 15) {
                if ($scope.fifteenMinSlotes.length > 0) {
                    var lastarray = $scope.fifteenMinSlotes[$scope.fifteenMinSlotes.length - 1];
                    var lasttime = '';
                    $.each(lastarray, function (key, val) {
                        if (key == 'slot') {
                            lasttime = val;
                        }
                    });
                    if (lasttime != '23:45:00') {
                        $scope.fifteenMinSlotes.pop();
                    }
                }
            }
            if (interval === 30) {
                if ($scope.thirtyMinSlotes.length > 0) {
                    var lastarray = $scope.thirtyMinSlotes[$scope.thirtyMinSlotes.length - 1];
                    var lasttime = '';
                    $.each(lastarray, function (key, val) {
                        if (key == 'slot') {
                            lasttime = val;
                        }
                    });
                    if (lasttime != '23:30:00') {
                        $scope.thirtyMinSlotes.pop();
                    }
                }


            }
            if (interval === 45) {
                if ($scope.fortyfiveMinSlotes.length > 0) {
                    var lastarray = $scope.fortyfiveMinSlotes[$scope.fortyfiveMinSlotes.length - 1];
                    var lasttime = '';
                    $.each(lastarray, function (key, val) {
                        if (key == 'slot') {
                            lasttime = val;
                        }
                    });
                    if (lasttime != '23:15:00') {
                        $scope.fortyfiveMinSlotes.pop();
                    }
                }

            }
            if (interval === 60) {
                if ($scope.sixtyMinSlotes.length > 0) {
                    var lastarray = $scope.sixtyMinSlotes[$scope.sixtyMinSlotes.length - 1];
                    var lasttime = '';
                    $.each(lastarray, function (key, val) {
                        if (key == 'slot') {
                            lasttime = val;
                        }
                    });
                    if (lasttime != '23:00:00') {
                        $scope.sixtyMinSlotes.pop();
                    }
                }

            }
        };

        /*
         * Select Time
         */
        $scope.selectTime = function (slot, duration, scheduleIndex, doctor_schedule_id) {
            var bookingDateTime = UtilityService.dbDateFormate($scope.appointmentForm.appointment.date) + ' ' + slot;
            var currentDateObj = UtilityService.currentDateObject();
            var bookingDateTimeObj = UtilityService.convertDateToObject(bookingDateTime);

            if (currentDateObj >= bookingDateTimeObj) {
                UtilityService.showToast('error', Message.getErrorMessage('invalid_booking_time'));
                return false;
            }
            $scope.currentTime = [];
            $scope.appointmentForm.appointment.start_time = bookingDateTime;

            var last_time = UtilityService.addMinuteInTime(slot, duration);
            if (last_time == "00:00:00") {
                last_time = "23:59:00";
            }

            $scope.appointmentForm.appointment.end_time = UtilityService.dbDateFormate($scope.appointmentForm.appointment.date) + ' ' + last_time;
            $scope.currentTime[slot + '-' + scheduleIndex + '-' + duration] = "current";
            $scope.appointmentForm.appointment.doctor_schedule_id = doctor_schedule_id;

        };

        $scope.getDoctorDetail = function (doctorID, callback) {
            $scope.appointmentForm.appointment.doctor_id = doctorID;
            $scope.scheduleLoader = true;
            $scope.stepForm = false;
            Service.httpGet('/doctor/' + doctorID, {
                expand: 'user,clinic'
            }, function (response) {
                if (response.success) {
                    $scope.doctorDetail = response.data;
                    $scope.modeOfCommunication = response.data.mode_of_appointment.split(",");
                    $scope.telephoneMode = ($scope.modeOfCommunication.indexOf('phone') !== -1) ? true : false;
                    $scope.videoMode = ($scope.modeOfCommunication.indexOf('video') !== -1) ? true : false;
                    $scope.clinicMode = ($scope.modeOfCommunication.indexOf('clinic') !== -1) ? true : false;
                    $scope.doctorAcceptInsurance = response.data.is_insurance_accept;

                    if ($scope.modeOfCommunication.length == 1) {
                        if ($scope.clinicMode) {
                            $scope.appointmentForm.appointment.mode = 'clinic';
                        }
                        if ($scope.videoMode) {
                            $scope.appointmentForm.appointment.mode = 'video';
                        }
                        if ($scope.telephoneMode) {
                            $scope.appointmentForm.appointment.mode = 'phone';
                        }
                    }

                    if (callback) {
                        callback();
                    } else {
                        $scope.getSchedules();
                    }

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.scheduleLoader = false;
            }, function (error) {
                $scope.scheduleLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * Select Date
         */
        $scope.selectDate = function () {
            $scope.currentTime = [];
            $scope.fifteenMinSlotes = [];
            $scope.thirtyMinSlotes = [];
            $scope.fortyfiveMinSlotes = [];
            $scope.sixtyMinSlotes = [];
            $scope.clinicActive = '';
            $scope.telephoneActive = '';
            $scope.videoActive = '';
            $scope.clinicActive = '';
            $scope.appointmentForm.appointment.start_time = '';
            $scope.appointmentForm.appointment.mode = '';
            $scope.appointmentForm.appointment.link = '';
            var date = UtilityService.dbDateFormate($scope.appointment_date);
            var day = moment($scope.appointment_date).day().toString();
            $scope.appointmentForm.appointment.date = date;
            // $scope.appointmentForm.appointment.doctor_id = $scope.doctorDetail.id;
            // $scope.appointmentForm.appointment.patient_id = $scope.userDetail.patients[0]['id'];
            $scope.getSchedules(day, date);
            $scope.currentSelectedDate = moment(date).format('MMMM Do YYYY');
        };


        /*
         * Check Appointment booked 
         */
        $scope.checkAppointmentBooked = function (slot, duration) {
            var selectedDate = UtilityService.dbDateFormate($scope.appointmentForm.appointment.date),
                    dateTimeSlot = selectedDate + ' ' + slot;
            if (duration === 5) {
                var checkFiveMinBooked = UtilityService.filterData($scope.fiveMinBookedAppntmnts, 'start_time', dateTimeSlot);
                return ((checkFiveMinBooked.length) ? false : true);
            }
            if (duration === 15) {
                var checkFifteenMinBooked = UtilityService.filterData($scope.fifteenMinBookedAppntmnts, 'start_time', dateTimeSlot);
                return ((checkFifteenMinBooked.length) ? false : true);
            }
            if (duration === 30) {
                var checkFifteenMinBooked = UtilityService.filterData($scope.thirtyMinBookedAppntmnts, 'start_time', dateTimeSlot);
                return ((checkFifteenMinBooked.length) ? false : true);
            }
            if (duration === 45) {
                var checkFifteenMinBooked = UtilityService.filterData($scope.fortyfiveMinBookedAppntmnts, 'start_time', dateTimeSlot);
                return ((checkFifteenMinBooked.length) ? false : true);
            }
            if (duration === 60) {
                var checkFifteenMinBooked = UtilityService.filterData($scope.sixtyMinBookedAppntmnts, 'start_time', dateTimeSlot);
                return ((checkFifteenMinBooked.length) ? false : true);
            }
        };



        $scope.onClinicSelect = function (item, model) {
            console.log("item ",item);
            $scope.clinic_id = item.id;
            $scope.resetDoctorDetails();
            $scope.speciallityList(item.id);
            $scope.countryListLicence(item.id);
            $scope.getStatesLicence(item.id);
            $scope.isNormalBActive = true;
            $scope.isInstantBActive = true;
            $scope.clinicBookingType = item.booking_type;
            $timeout(function () {
                angular.element('.selectpicker').selectpicker();
                angular.element('.selectpicker').selectpicker('refresh');
            }, 2000);
        }

        $scope.onPatientSelect = function (item, model) {
            $scope.appointmentForm.appointment.patient_id = item.id;
        }


        /*
         * Store Questionare 
         */
        $scope.qestionnaireForm = [{
                doctor_questionnaire_id: '',
                answer: {
                    status: 'Married'
                }
            },
            {
                doctor_questionnaire_id: '',
                answer: {
                    referring: ''
                }
            },
            {
                doctor_questionnaire_id: '',
                answer: {
                    date_of_physical_exam: ''
                }
            },
            {
                doctor_questionnaire_id: '',
                answer: {
                    measles: false,
                    mumps: false,
                    rubella: false,
                    chickenpox: false,
                    rheumatic_fever: false,
                    polio: false
                }
            },
            {
                doctor_questionnaire_id: '',
                answer: [{
                        tetanus: false,
                        date: ''
                    }, {
                        pneumonia: false,
                        date: ''
                    }, {
                        hepatitis: false,
                        date: ''
                    }, {
                        influenza: false,
                        date: ''
                    }, {
                        chickenpox: false,
                        date: ''
                    }, {
                        mmr: false,
                        date: ''
                    }]
            },
            {
                doctor_questionnaire_id: '',
                answer: ''
            },
            // {doctor_questionnaire_id: '', answer: {other_problem_diagnose: ''}},
            //{doctor_questionnaire_id: '', answer: [{year: '2016', reason: '', hospital: ''}, {year: '2016', reason: '', hospital: ''}, {year: '2016', reason: '', hospital: ''}]},
            {
                doctor_questionnaire_id: '',
                answer: [{
                        year: '',
                        reason: '',
                        hospital: ''
                    }, {
                        year: '',
                        reason: '',
                        hospital: ''
                    }, {
                        year: '',
                        reason: '',
                        hospital: ''
                    }]
            },
            //{doctor_questionnaire_id: '', transfusion: 'no', answer: [{year: '2016', reason: '', hospital: ''}, {year: '2016', reason: '', hospital: ''}, {year: '2016', reason: '', hospital: ''}]},
            //{doctor_questionnaire_id: '', transfusion: 'no', answer: [{year: '', reason: '', hospital: ''}, {year: '', reason: '', hospital: ''}, {year: '', reason: '', hospital: ''}]},
            {
                doctor_questionnaire_id: '',
                answer: [{
                        year: '',
                        reason: '',
                        hospital: ''
                    }, {
                        year: '',
                        reason: '',
                        hospital: ''
                    }, {
                        year: '',
                        reason: '',
                        hospital: ''
                    }, {
                        transfusion: 'no'
                    }]
            },
            {
                doctor_questionnaire_id: '',
                answer: [{
                        drug: '',
                        strength: '',
                        frequency: ''
                    }, {
                        drug: '',
                        strength: '',
                        frequency: ''
                    }, {
                        drug: '',
                        strength: '',
                        frequency: ''
                    }]
            },
            {
                doctor_questionnaire_id: '',
                answer: [{
                        drug: '',
                        reaction: ''
                    }, {
                        drug: '',
                        reaction: ''
                    }]
            },
            {
                doctor_questionnaire_id: '',
                answer: {
                    exercise: 'no',
                    none: 'none',
                    coffee: 'coffee',
                    tea: 'tea',
                    cola: 'cola',
                    alcohol: 'no',
                    no_of_years: '',
                    year_quit: '',
                    drugs: 'no',
                    father_age: '',
                    father_health_problems: '',
                    mother_age: '',
                    mother_health_problems: '',
                    father_gender: 'male',
                    father_gender_text: '',
                    mother_gender: 'female',
                    mother_gender_text: ''
                }
            },
            {
                doctor_questionnaire_id: '',
                answer: [{
                        skin: false,
                        skin_text: ''
                    }, {
                        chest_heart: false,
                        chest_heart_text: ''
                    }, {
                        recent_changes_in: false,
                        recent_changes_in_text: ''
                    }, {
                        head_neck: false,
                        head_neck_text: ''
                    }, {
                        back: false,
                        back_text: ''
                    }, {
                        weight: false,
                        weight_text: ''
                    }, {
                        ears: false,
                        ears_text: ''
                    }, {
                        intestinal: false,
                        intestinal_text: ''
                    }, {
                        energy_level: false,
                        energy_level_text: ''
                    }, {
                        nose: false,
                        nose_text: ''
                    }, {
                        bladder: false,
                        bladder_text: ''
                    }, {
                        ability_to_sleep: false,
                        ability_to_sleep_text: ''
                    }, {
                        throat: false,
                        throat_text: ''
                    }, {
                        bowel: false,
                        bowel_text: ''
                    }, {
                        other_pain_discomfort: false,
                        other_pain_discomfort_text: ''
                    }, {
                        lungs: false,
                        lungs_text: ''
                    }, {
                        circulation: false,
                        circulation_text: ''
                    }]
            }
        ];

        $scope.paymentProcess = function () {

            if ($scope.appointmentFrmAll.$valid) {
                angular.element("#addAppoinment").modal('hide');
                $timeout(function () {
                    angular.element("#paymentProcessModal").modal('show');
                }, 1000);

//                    $scope['stepTwo'] = false;
//                    $scope['stepThree'] = false;
//                    $scope['stepFour'] = true;
//                    $scope['activeStepThree'] = "active";
//                    $scope['activeStepFour'] = "active";
                //show payment page 

                $scope.getClinicInfo();
                $scope.patientGroupDetail();
                $scope.getPatientInsurenceDetail();
                $scope.checkClinicPaymentMethod();
                if ($scope.doctorAcceptInsurance == 1) {
                    $scope.isDoctorAcceptInsurance = true;
                } else {
                    $scope.isDoctorAcceptInsurance = false;
                }

                // console.log('godenpay check ', $scope.paymentMethod);
                if ($scope.paymentMethod == 'goldenpay') {
                    $scope.goldenPayStatus = true;
                }
//                    setTimeout(function () {
//                        $('.select-picker').selectpicker();
//                    }, 2000);
            }
        }

        $scope.checkClinicPaymentMethod = function () {
            Service.httpGet('/clinic/clinic-payment-method', $scope.clinic_id, function (response) {
                if (response.success) {
                    // $scope.paymentMethod = 'authorize';                    
                    $scope.paymentMethod = response.data.payment_gateway;
                    if ($scope.paymentMethod == 'goldenpay') {
                        $scope.goldenPayStatus = true;
                    }
                    $scope.paymentKey = response.data.setting;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.getClinicInfo = function () {
            Service.httpGet('/clinic/clinic-fees', $scope.clinic_id, function (response) {
                if (response.success) {
                    $scope.clinicfees = response.data.fees;

                    // $scope.paymentMethod = 'authorize';
                    // $scope.paymentMethod = response.data.payment_gateway;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.patientGroupDetail = function () {
            Service.httpGet('/group/patient-group-detail', {'patient_id': $scope.appointmentForm.appointment.patient_id}, function (response) {
                if (response.success) {
                    $scope.groupInfo = response.data;
                }
            }, function (error) {

            });
        };
        $scope.getPatientInsurenceDetail = function () {
            $scope.insurenceDetail = [];
            Service.httpGet('/patient/' + $scope.appointmentForm.appointment.patient_id + '/insurence-detail', {}, function (response) {
                if (response.success) {
                    $scope.insurenceDetail = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };


        $scope.nextStep = function (step) {

            if ($scope.form[step].$valid) {

                if ($stateParams.appointment_id) {
                    $scope.rescheduledAppointment();
                } else {
                    if ($scope.groupInfo.copay != undefined && $scope.groupInfo.copay > 0) {
                        $scope.appointmentAmount = $scope.groupInfo.copay;
                    } else {
                        if (!$scope.insurenceVerifyStatus) {
                            $scope.appointmentAmount = (($scope.doctorDetail.user.fees) ? $scope.doctorDetail.user.fees : (($scope.clinicfees) ? $scope.clinicfees : 0));
                        }
                    }

                    if (($scope.doctorDetail.payment_mode === 'free' && $scope.groupInfo.copay == undefined) || !$scope.appointmentAmount) {
                        if (!$scope.term.accept_terms_condition) {
                            Service.bootboxAlert('accept_terms_condition');
                            return false;
                        }

                        $scope.appointmentForm.questionnaire = $scope.qestionnaireForm;
                        $scope.submitAppointment();
                    } else {

                        if ($scope.currentPaymentTab === 'insurence' && $scope.insurenceDetail) {

                            $scope.paymentTab = true;
                            $scope.card = true;
                            $scope.currentPaymentTab = 'card';
                            $scope.publicKey = '';
                            UtilityService.angularElementByID('insurenceDiv').removeClass('active');
                            UtilityService.angularElementByID('cardDiv').addClass('active');
                            $timeout(function () {
                                $scope.form['stepFour'].$setPristine();
                                $scope.form['stepFour'].$setUntouched();
                            }, 200);

                            return false;
                        }
                        if ($scope.currentPaymentTab === 'insurence' && !$scope.insurenceDetail) {

                            UtilityService.showToast('error', Message.getErrorMessage('complete_insurence_detail'));
                            return false;
                        }
                        /**
                         * Stripe Response Handler
                         */
//                            if($scope.paymentMethod == 'goldenpay'){
//                              $scope.term.accept_terms_condition = true;
//                            }

                        if (!$scope.term.accept_terms_condition) {

                            Service.bootboxAlert('accept_terms_condition');
                        } else {

                            /*
                             * check payment method that which payment method will use strip or authorize
                             */
                            if ($scope.paymentMethod == 'goldenpay') {
                                $scope.goldenPayRedirect();
                            } else if ($scope.paymentMethod == 'authorize') {
                                $scope.doAuthorizedPayment();
                            } else if ($scope.paymentMethod == 'singular_payment') {
                                $scope.doSingularPayment();
                            } else {

                                /**
                                 * Check condition for public and private key exist
                                 */
                                if ($scope.paymentKey['stripe_public_key'] != undefined) {
                                    $scope.publicKey = $scope.paymentKey['stripe_public_key'];
                                    if (!$scope.paymentKey['stripe_public_key'] || !$scope.paymentKey['stripe_private_key']) {
                                        UtilityService.showToast('error', Message.getErrorMessage('payment_detail_not_found'));
                                        return false;
                                    }
                                } else {
                                    UtilityService.showToast('error', Message.getErrorMessage('payment_detail_not_found'));
                                    return false;
                                }


                                $scope.paymentBtn = true;
                                try {
                                    Service.stripeCallback($scope.cardForm, $scope.publicKey,
                                            function (err, data) {

                                                $scope.paymentBtn = false;
                                                if (err) {
                                                    UtilityService.showToast('error', err.message);
                                                    return false;
                                                } else {
                                                    $scope.appointmentForm.questionnaire = $scope.qestionnaireForm;
                                                    $scope.appointmentForm.payment.token = data.id;
                                                    $scope.appointmentForm.payment.amount = $scope.appointmentAmount;
                                                    $scope.submitAppointment();
                                                }


                                                $timeout(function () {
                                                    $scope.$apply();
                                                }, 200);
                                            });
                                } catch (err) {
                                    $scope.paymentBtn = false;
                                    UtilityService.showToast('error', Message.getErrorMessage('invalid_stripe_detail'));
                                    return false;
                                }
                            }

                        }
                    }

                }


            } else {
                if (step === 'stepFour' && $scope.currentPaymentTab === 'insurence') {
                    UtilityService.showToast('error', Message.getErrorMessage('invalid_card_detail'));
                }
            }
        };

        $scope.goldenPayRedirect = function () {
            $scope.appointmentForm.questionnaire = $scope.qestionnaireForm;
            $scope.appointmentForm.payment.token = '';
            $scope.appointmentForm.payment.amount = $scope.appointmentAmount;
            $scope.appointmentForm.payment.card = $scope.cardForm;
            $scope.appointmentForm.payment.locale = $scope.goldenpayObj.locale;
            $scope.appointmentForm.payment.cardtype = $scope.goldenpayObj.cardType;
            $scope.submitAppointment();
        }

        $scope.doAuthorizedPayment = function () {
            $scope.appointmentForm.questionnaire = $scope.qestionnaireForm;
            $scope.appointmentForm.payment.token = '';
            $scope.appointmentForm.payment.amount = $scope.appointmentAmount;
            $scope.appointmentForm.payment.card = $scope.cardForm;
            $scope.submitAppointment();
        }

        $scope.doSingularPayment = function () {
            $scope.appointmentForm.questionnaire = $scope.qestionnaireForm;
            $scope.appointmentForm.payment.token = '';
            $scope.appointmentForm.payment.amount = $scope.appointmentAmount;
            $scope.appointmentForm.payment.card = $scope.cardForm;
            $scope.submitAppointment();
        }

        $scope.showInsuranceStripe = function (status) {
            $('.bothdetial').hide();
            $scope.appointmentForm.is_insurance = false;
            if (status == 'yes') {
                $('.verifyInsurancebtn').show();
                $('#insureanceDiv').show();
                if ($scope.insurenceDetail) {
                    $('.cardDiv').hide();
                }
            } else {

                $scope.copayAmountShow = false;
                $('.cardDiv').show();
            }
        };

        $scope.verifyInsuranceDetail = function () {

            $scope.verifyBtn = true;
            Service.httpPost('/appointment/verify-insurance', {doctor_id: $scope.appointmentForm.appointment.doctor_id, patient_id: $scope.appointmentForm.appointment.patient_id}, function (response) {
                if (response.success) {
                    $scope.insurenceVerifyStatus = true;
                    $scope.appointmentAmount = response.data.amount.amount;
                    $scope.appointmentForm.is_insurance = true;
                    $scope.assignInsuranceDetail(response.data);
                } else {
                    $('#confirmModal').modal("show");
                }
                $scope.verifyBtn = false;

            }, function (error) {
                $scope.verifyBtn = false;
                $('#confirmModal').modal("show");
            })

        };

        $scope.assignInsuranceDetail = function (data) {

            $scope.copay.patient_name = '';//$rootScope.user.first_name;
            $scope.copay.amount = (data.amount.amount) ? data.amount.amount : '';
            $scope.copay.coverage_level = (data.coverage_level) ? data.coverage_level : '';

            //eligibility data
            $scope.eligibility.name = data.data.subscriber.first_name + " " + data.data.subscriber.last_name;
            $scope.eligibility.dob = (data.data.subscriber.birth_date) ? data.data.subscriber.birth_date : '';
            $scope.eligibility.gender = (data.data.subscriber.gender) ? data.data.subscriber.gender : '';
            $scope.eligibility.subscriber_id = (data.data.subscriber.id) ? data.data.subscriber.id : '';
            $scope.eligibility.payer = (data.data.payer.name) ? data.data.payer.name : '';
            $scope.eligibility.plan = (data.data.coverage.group_description) ? data.data.coverage.group_description : '';
            $scope.eligibility.number = (data.data.subscriber.group_number) ? data.data.subscriber.group_number : '';
            $scope.eligibility.coverage_level = (data.data.coverage.level) ? data.data.coverage.level : '';
            $scope.eligibility.eligibility_date = (data.data.coverage.deductibles[0].eligibility_date) ? data.data.coverage.deductibles[0].eligibility_date : '';
            if (data.data.coverage.active) {
                $scope.eligibility.coverage_active = 'Active';
            } else {
                $scope.eligibility.coverage_active = 'Inactive';
            }
            $timeout(function () {
                $('#pokitModal').modal("show");
                $scope.copayAmountShow = true;
            }, 2000);
        }


        $scope.submitAppointment = function () {
            if ($scope.appointmentFrmAll.$valid) {

                console.log('$scope.appointmentForm.booking_type', $scope.appointmentForm.booking_type)
                var request = '/appointment';
                if ($scope.appointmentForm.booking_type == 'instant') {
                    $scope.appointmentForm.appointment.date_time = UtilityService.currentDateTime();
                    request = '/appointment/instant-booking';
                }

                $scope.paymentBtn = true;
                $scope.confirmPayBtn = true;
                if ($scope.appointmentForm.reason == 'Other') {
                    $scope.appointmentForm.reason = ($scope.otherReasonOfVisit) ? $scope.otherReasonOfVisit : 'other';
                }
                Service.httpPost(request, $scope.appointmentForm, function (response) {
                    if (response.success) {
                        if ($scope.paymentMethod == 'goldenpay' && $scope.doctorDetail.payment_mode == 'paid' && $scope.appointmentAmount > 0) {
                            if (response.data.url != undefined) {
                                $window.location.href = response.data.url;
                            } else {
                                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                            }
                        } else {
                            $scope.confirmPayBtn = false;
                            $scope.paymentBtn = false;
                            angular.element('#addAppoinment').modal('hide');
                            angular.element('#paymentProcessModal').modal('hide');
                            $scope.getAcceptAppointmentsDateByClinic(false);
                            UtilityService.showToast('success', Message.getSuccessMessage('appointment_booked'));

                            Service.httpPost('/appointment/appointment-related-users', {
                                appointment_id: response.data.id
                            }, function (response) {
                                if (response.success) {
                                    $scope.prortc.sendNotification($rootScope.user.id, response.data.clinic_user_id, '', 'book_appointment');
                                    $scope.prortc.sendNotification($rootScope.user.id, response.data.patient_user_id, '', 'book_appointment');
                                    $scope.prortc.sendNotification($rootScope.user.id, response.data.doctor_user_id, '', 'book_appointment');
                                }
                            });
                        }

                    } else {
                        if (response.errors.length) {
                            if (response.errors[0]['message']['name'] === 'Exception') {
                                UtilityService.showToast('error', ((response.errors.length) ? Message.getErrorMessage('invalid_stripe_detail') : Message.getErrorMessage('api_error')));
                            } else {
                                UtilityService.showToast('error', ((response.errors.length) ? response.errors[0]['message'] : Message.getErrorMessage('api_error')));
                            }
                        } else {
                            if (response.errors.message != '') {
                                UtilityService.showToast('error', response.errors.message);
                            } else {
                                UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                            }
                        }
                        //UtilityService.showToast('error', ((response.errors.length) ? response.errors[0]['message'] : Message.getErrorMessage('api_error')));
                    }
                    $scope.confirmPayBtn = false;
                    $scope.paymentBtn = false;
                }, function (error) {
                    $scope.paymentBtn = false;
                    $scope.confirmPayBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }

        };

        $scope.updateAppointment = function () {
            if ($scope.appointmentFrmAll.$valid) {
                if ($scope.appointmentForm.reason == 'Other') {
                    $scope.appointmentForm.reason = ($scope.otherReasonOfVisit) ? $scope.otherReasonOfVisit : 'other';
                }
                $scope.paymentBtn = true;
                $scope.confirmPayBtn = true;
                Service.httpPut('/appointment/update', $scope.appointment_id, $scope.appointmentForm, function (response) {
                    $scope.confirmPayBtn = false;
                    if (response.success) {

                        angular.element('#addAppoinment').modal('hide');
                        $scope.refreshPage();
                        UtilityService.showToast('success', 'Appointment updated successfully.');

                        Service.httpPost('/appointment/appointment-related-users', {
                                appointment_id: $scope.appointment_id
                            }, function (response) {
                                if (response.success) {
                                    $scope.prortc.sendNotification($rootScope.user.id, response.data.clinic_user_id, '', 'reschedule_appointment');
                                    $scope.prortc.sendNotification($rootScope.user.id, response.data.patient_user_id, '', 'reschedule_appointment');
                                    $scope.prortc.sendNotification($rootScope.user.id, response.data.doctor_user_id, '', 'reschedule_appointment');
                                }
                            });

                    } else {
                        if (response.errors.length) {
                            if (response.errors[0]['message']['name'] === 'Exception') {
                                UtilityService.showToast('error', ((response.errors.length) ? Message.getErrorMessage('invalid_stripe_detail') : Message.getErrorMessage('api_error')));
                            } else {
                                UtilityService.showToast('error', ((response.errors.length) ? response.errors[0]['message'] : Message.getErrorMessage('api_error')));
                            }
                        } else {
                            if (response.errors.message != '') {
                                UtilityService.showToast('error', response.errors.message);
                            } else {
                                UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                            }
                        }
                        //UtilityService.showToast('error', ((response.errors.length) ? response.errors[0]['message'] : Message.getErrorMessage('api_error')));
                    }
                    $scope.paymentBtn = false;
                    $scope.confirmPayBtn = false;
                }, function (error) {
                    $scope.paymentBtn = false;
                    $scope.confirmPayBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }

        };



        $scope.setPatientDropDown = function () {
            angular.forEach($scope.patient, function (obj) {
                if ($scope.patient_id == obj.id) {
                    $scope.selectPatient.selected = obj;
                }
            });
        }

        $scope.setDoctorDropDown = function () {
            angular.forEach($scope.doctorListForm, function (obj) {
                if ($scope.doctor_id == obj.id) {
                    $scope.selectDoctor.selected = obj;
                }
            });
        }

        $scope.setReasonDropDown = function () {
            $timeout(function () {
                angular.element('.selectpicker').selectpicker();
                angular.element('.selectpicker').selectpicker('refresh');
            }, 1000);
        }

        $scope.setScheduleSlot = function () {
            $scope.currentTime = [];
            $scope.fifteenMinSlotes = [];
            $scope.thirtyMinSlotes = [];
            $scope.fortyfiveMinSlotes = [];
            $scope.sixtyMinSlotes = [];
            $scope.clinicActive = '';
            $scope.telephoneActive = '';
            $scope.videoActive = '';
            $scope.clinicActive = '';
            // $scope.appointmentForm.appointment.start_time = '';
            var date = UtilityService.dbDateFormate($scope.appointment_date);
            var day = moment($scope.appointment_date).day().toString();
            $scope.appointmentForm.appointment.date = date;
            $scope.getSchedules(day, date);
            $scope.currentSelectedDate = moment(date).format('MMMM Do YYYY');
        }
        
        $scope.openEditAppPopup = function (appObject){
            var difference = Math.abs(UtilityService.convertDateToObject(appObject.utc_start_time) - UtilityService.convertDateToObject(UtilityService.currentUtcTime()));
            var minutes = Math.floor((difference / 1000) / 60);
            var hrs = Math.floor(minutes / 60);
            if (appObject.status !== 'pending') {
                if (hrs >= 24) {
                    $scope.editBooking(appObject.id); 
                    return true;
                } else {
                    UtilityService.showToast('error', 'You can not reschedule this appointment');
                    return false;
                }
            } else {
                $scope.editBooking(appObject.id);
                return true;
            }
            
        }

        $scope.editBooking = function (id) {
            $scope.submitType = 'edit';
            $scope.addEditTitle = "EDIT_APPOINTMENT";
            $scope.appointmentLoader = true;
            Service.httpGet('/appointment/' + id, {
                expand: 'schedule'
            }, function (response) {
                if (response.success) {

                    $scope.appointment_id = response.data.id;
                    $scope.clinic_id = response.data.clinic_id
                    $scope.doctor_id = response.data.doctor_id;
                    $scope.patient_id = response.data.patient_id

                    $scope.appointmentForm.appointment.patient_id = $scope.patient_id;
                    $scope.appointmentForm.reason = response.data.reason_of_visit;
                    $scope.appointmentForm.appointment.mode = response.data.mode
                    $scope.appointmentForm.appointment.mode = response.data.link;
                    $scope.appointmentForm.appointment.doctor_schedule_id = response.data.doctor_schedule_id;
                    $scope.appointmentForm.appointment.start_time = response.data.start_time;
                    $scope.appointmentForm.appointment.end_time = response.data.end_time;
                    $scope.appointment_date = new Date(response.data.date);

                    /*-----------------------------------------------*/
                    $scope.speciallityList($scope.clinic_id);
                    $scope.getschedulerClinicsForm(false, false, true, $scope.clinic_id, function () {
                        angular.forEach($scope.schedulerClinicsForm, function (obj) {
                            if ($scope.clinic_id == obj.id) {
                                $scope.selectClinic.selected = obj;
                                $scope.getDoctorName(false, false, true, $scope.doctor_id, $scope.setDoctorDropDown)

                            }
                        });
                    });

                    $scope.getpatientName(false, false, true, $scope.patient_id, $scope.setPatientDropDown);
                    $scope.getReasons($scope.doctor_id, $scope.setReasonDropDown);
                    $scope.getDoctorDetail($scope.doctor_id, $scope.setScheduleSlot);

                    $timeout(function () {
                        UtilityService.angularElementByID('addAppoinment').modal('show');
                    }, 1000);

                } else {

                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $timeout(function () {
                    $scope.appointmentLoader = false;
                }, 1000);
            }, function (error) {
                $scope.appointmentLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }
        
        $scope.openCancelAppPopup = function (appObject){
            var difference = Math.abs(UtilityService.convertDateToObject(appObject.utc_start_time) - UtilityService.convertDateToObject(UtilityService.currentUtcTime()));
            var minutes = Math.floor((difference / 1000) / 60);
            var hrs = Math.floor(minutes / 60);
            if (appObject.status !== 'pending') {
                if (hrs >= 24) {
                    $scope.deleteBooking(appObject.id); 
                    return true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('not_cancel_appointment'));
                    return false;
                }
            } else {
                $scope.deleteBooking(appObject.id);
                return true;
            }
            
        }
        $scope.deleteBooking = function (id) {
            Service.bootboxConfirm('appointment_delete', function (response) {
                if (response) {
                    Service.httpGet('/appointment/delete/' + id, {}, function (response) {
                        if (response.success) {

                            UtilityService.angularElementByID('upcominappoinment-show').modal('hide');
                            UtilityService.showToast('success', Message.getSuccessMessage('delete_appointment'));

                            if(response.data.clinic_user_id){
                                $scope.prortc.sendNotification($rootScope.user.id, response.data.clinic_user_id, '', 'cancel_appointment');
                            }
                            if(response.data.doctor_user_id){   
                                $scope.prortc.sendNotification($rootScope.user.id, response.data.doctor_user_id, '', 'cancel_appointment');
                            }
                            if(response.data.patient_user_id) {   
                                $scope.prortc.sendNotification($rootScope.user.id, response.data.patient_user_id, '', 'cancel_appointment');
                            }

                        } else {

                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                        $scope.refreshPage();
                    }, function (error) {
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    });
                }
            });
        }

        /*
         * Auther Harish Mahajan <harishm@neuronsolutions.com>
         * @des function will use for upload a clinic logo and image 
         * return boolean 
         */
        $scope.submitSetting = function () {
            if ($scope.form.$valid) {
                $scope.changeBtn = true;
                $scope.adminSettingForm.clinic_image = $scope.clinic_image;
                $scope.adminSettingForm.clinic_logo = $scope.clinic_logo;
                Service.httpMultiPart('/clinic/setting', $scope.adminSettingForm, function (response) {
                    if (response.success) {
                        angular.element('#clinicImage').val('');
                        $scope.adminSettingForm.clinic_image = '';
                        angular.element('#clinicLogo').val('');
                        $scope.adminSettingForm.clinic_logo = '';
                        $scope.adminSettingForm.name = '';
                        $scope.resetForm();
                        UtilityService.showToast('success', Message.getSuccessMessage('upload_pdf'));
                    }
                    $scope.changeBtn = false;
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };
        $scope.resetForm = function () {
            $scope.form.$setPristine();
            $scope.form.$setUntouched();
        };

        $scope.checkothervlaue = function () {
            if ($scope.appointmentForm.reason == 'Other') {
                $('.otherReason').show();
            } else {
                $scope.otherReasonOfVisit = '';
                $('.otherReason').hide();
            }
        }

        $scope.markClinicFavUnfav = function (isFavorite) {
            var params = {
                clinic_id: $scope.selectedClinic,
                is_favorite:(isFavorite) ? true: false
            }
            Service.httpGet('/clinic-admin/mark-clinic-fav-unfav', params, function (response) {
                if (response.success) {
                    
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }  
    }
    angular.module('careclixApp.Clinic').controller('SchedulerTodayScheduleController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', 'AdminService', 'UtilityFactory', 'UtilityService', 'Service', 'uiCalendarConfig', '$translatePartialLoader', '$window', '$translate', SchedulerTodayScheduleController]);
    /*selectCountryPlaceontop*/
}());