!(function () {
    'use strict';

    function DoctorAppointmentController($scope, $rootScope, $state, $stateParams, $timeout, $filter, Service, UtilityService, UtilityFactory, SocketService, $translatePartialLoader, uiCalendarConfig) {

        $translatePartialLoader.addPart('doctor');
        $rootScope.userRole = UtilityService.getUserRole();

        var date = new Date();
        var d = date.getDate();
        var m = date.getMonth();
        var y = date.getFullYear();
        var calendarLocale = UtilityFactory.calendarLocale();
        $scope.currentDate = UtilityService.currentDate();
        $scope.currentDateTime = UtilityService.currentDateTime();
        $scope.pastApppointmentList = [];
        $scope.upcomingApppointmentList = [];
        $scope.todayApppointmentList = [];
        $scope.pastPage = 1;
        $scope.events = [];
        $scope.eventClick = false;
        $scope.rightBarCurruentDate = UtilityService.viewAppointmentCurrentDate($rootScope.selectedLanguage);
        $scope.waitingUsers = [];
        $scope.timezone = UtilityService.currentTimezone();
        $scope.changesAppointment = '';
        $scope.admit = admit;
        $scope.patAppointmentId = '';// This app id will use for search discharage summary by doctor
        $scope.checkRoomAvailable = checkRoomAvailable;
        $scope.prortc = SocketService.prortc();
        
        /**
         * @var $scope.appointmentNote, $scope.appointmentReason show urgent care appointment notes and reason in popup
         */
        $scope.appointmentNote = '';
        $scope.appointmentReason = '';

        /*
         * 
         * @param appointment id
         * @returns {undefined}
         */
        function admit(appointmentId, appCode, appMode)
        {
            var status = 'admit';
            if (appMode !== 'video') {
                status = 'completed'
            }
            angular.element("#emrBtn_" + appointmentId).attr('disabled', true);
            /** send only push notification **/
            Service.httpGet('/appointment/status-update', {appointment_id: appointmentId, status: status}, function (response) {
                if (response.success) {
                    if (appMode == 'phone' || appMode == 'clinic') {
                        $scope.checkEmr(appointmentId);
                    }
                }
                angular.element("#emrBtn_" + appointmentId).attr("disabled", false);
            }, function (error) {
            });

            if (appMode !== 'phone') {
                $timeout(function () {
                    $scope.prortc.admit($rootScope.user.id, appointmentId, appCode);
                    
                }, 5000);
            }

        }

        $scope.doEmr = function (appointmentId, appMode) {
            angular.element("#emrBtn_" + appointmentId).attr('disabled', true);
            /** send only push notification **/
            Service.httpGet('/appointment/status-update', {appointment_id: appointmentId, status: 'completed'}, function (response) {
                if (response.success) {
                    $scope.checkEmr(appointmentId);
                }
                angular.element("#emrBtn_" + appointmentId).attr("disabled", false);
            }, function (error) {
            });
        }

        /*
         * check meeting room exist or not
         * @param {type} data
         * @returns {undefined}
         */

        function checkRoomAvailable(meetings)
        {
            console.log(meetings);
            // $scope.$parent.webrtc.checkRoomAvailable(meetings,$rootScope.user.doctors[0].id);
        }

        /*
         *Check Upcoming Appointment
         */
        $scope.checkUpcomingppointment = function (data) {
            setInterval(function () {
                var upcomingSlotes = UtilityService.checkAppointmentTime(data);
                angular.forEach(upcomingSlotes, function (data) {
                    if (data.mode === 'video') {
                        UtilityService.angularElementByID("admit_btn_" + data.id).removeClass('link-disable');
                    }
                });
            }, 1000);
        };
        /*
         * Get Appointments By Date
         */
        $scope.getAppointmentsByDate = function (selectedDate, isList) {
            if (isList == 'popup') {
                $scope.upcomingApppointmentList = [];
                $scope.upcomingListLoader = true;
                $scope.upcomingNoRecordFound = false;
            } else {
                $scope.todayApppointmentList = [];
                $scope.todayListLoader = true;
                $scope.todayListNoRecordFound = false;
            }
            $scope.meetingArray = [];

            selectedDate = (selectedDate) ? selectedDate : $scope.currentDate;
            Service.httpGet('/doctor/appointments-by-date', {date: selectedDate, expand: 'patient', timezone: $scope.timezone, isList: isList}, function (response) {
                $scope.upcomingListLoader = false;
                $scope.todayListLoader = false;
                if (response.success) {
                    if (isList === 'popup') {
                        $scope.upcomingApppointmentList = [];
                        $scope.appointCount = response.data.items.length;
                        angular.forEach(response.data.items, function (appointmentData) {
                            $scope.upcomingApppointmentList.push(appointmentData);
                        });
                        UtilityService.angularElementByID('upcominappoinment').modal('show');

                        angular.element(window).resize(function () {
                            var modalheader = angular.element('.upcominappoinment-popup .modal-header').outerHeight(true) + 150;
                            var window_height = angular.element(window).height();
                            angular.element(".upcominappoinment-popup .modal-body").css('max-height', window_height - modalheader);
                        }).resize();

                        $scope.upcomingNoRecordFound = ($scope.upcomingApppointmentList.length) ? false : true;
                    } else {
                        //   $scope.checkUpcomingppointment(response.data.items);

                        angular.forEach(response.data.items, function (appointmentData) {
                            if (appointmentData.status == 'accept' || appointmentData.status == 'entered') {
                                var end_time = UtilityService.convertDateToObject(appointmentData.end_time);
                                // get current time - 2 hours time ( open comment of current_time to enable admin button after 2 hour)
                                var current_time = UtilityService.currentDateObjectMinusHours(2);
//                                var current_time = UtilityService.currentDateObject();
                                if (end_time >= current_time) {
                                    $scope.todayApppointmentList.push(appointmentData);

                                    $scope.meetingArray.push({id: appointmentData.id, meetingCode: appointmentData.code});
                                    $(".patientlist-sidebar .panel-body").mCustomScrollbar("update"); // to refresh scroller in sidebar
                                }
                            }
                        });
                        $scope.checkRoomAvailable($scope.meetingArray);
                        console.log('todayApppointmentList', $scope.todayApppointmentList);
                        $scope.todayListNoRecordFound = ($scope.todayApppointmentList.length) ? false : true;
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }

            }, function (error) {
                $scope.upcomingListLoader = false;
                $scope.todayListLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.getAppointmentsByDate(false, "rightbar");

        $scope.alertEventOnClick = function (date, jsEvent, view) {
            //var selectedDate = UtilityService.dbDateFormate(date.start.toDate());
            var selectedDate = date.start.toDate().toISOString().slice(0, 10);
            $scope.getAppointmentsByDate(selectedDate, 'popup');
        };


        /* config object */
        $scope.uiConfig = {
            calendar: {
                height: 'auto',
                lang: 'ar',
                editable: false,
                schedulerLicenseKey: 'GPL-My-Project-Is-Open-Source',
                header: {
                    left: 'title',
                    center: '',
                    right: 'prev,next'
                },
                eventClick: $scope.alertEventOnClick,
                eventDrop: $scope.alertOnDrop,
                eventResize: $scope.alertOnResize
            }
        };

        $scope.changeCalendarLocale = function (lang) {

            var langCalendar = calendarLocale.find(function (obj) {
                return obj.abbreviation == lang
            });
            if (langCalendar) {
                $scope.uiConfig.calendar.dayNames = langCalendar.weekdays;
                $scope.uiConfig.calendar.dayNamesShort = langCalendar.weekdaysShort;
                $scope.uiConfig.calendar.monthNames = langCalendar.months;
                $scope.uiConfig.calendar.monthNamesShort = langCalendar.monthsShort;
            }
        }
        $scope.changeCalendarLocale($rootScope.selectedLanguage);
        $scope.$on("callChangeCalendarLocale", function (event, data) {
            console.log(data)
            $scope.changeCalendarLocale(data.lang)
        });



        /* event source that calls a function on every view switch */
        $scope.eventsF = function (start, end, timezone, callback) {
            var s = new Date(start).getTime() / 1000;
            var e = new Date(end).getTime() / 1000;
            var m = new Date(start).getMonth();
            //var events = [];
            if ($scope.eventClick) {
                var moment = uiCalendarConfig.calendars.myCalendar.fullCalendar('getDate')
                var calDate = moment._d.getUTCFullYear()+"-"+(moment._d.getUTCMonth()+1)+"-"+moment._d.getUTCDate();
                $scope.getCurrentMonth(calDate);
            }
            callback($scope.events);
            $scope.eventClick = true;
        };
        $scope.calEventsExt = {
            color: '#f00',
            textColor: 'yellow'
                    //events: []
        };

        /*
         * Event for prev and next butoon click
         */
        $scope.getCurrentMonth = function (date) {
            var dateObj = UtilityService.startAndEndDateOfMonth(date);
            $scope.getAppointmentsByMonth(dateObj);
        };

        /*
         * Past Appointments List
         */
        $scope.getPastAppointments = function (isClick) {
            if (isClick) {
                $scope.pastPage = 1;
                $scope.pastApppointmentList = [];
            }
            $scope.pastListLoader = true;
            $scope.pastLoadMoreBtn = true;
            var search_from_date = UtilityService.dbDateFormate($scope.startDate);
            var search_to_date = UtilityService.dbDateFormate($scope.endDate);
            Service.httpGet('/doctor/past-appointments', {page: $scope.pastPage,page_size:12, date: $scope.currentDateTime, search_name: $scope.searchByName, search_from_date: search_from_date, search_to_date: search_to_date, expand: 'patient,cart', timezone: $scope.timezone}, function (response) {
                if (response.success) {
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    angular.forEach(response.data.items, function (data) {
                        data.patient.user.age = UtilityService.calculateAge(data.patient.user.date_of_birth);
                        $scope.pastApppointmentList.push(data);
                    });
                    $scope.pastPage++;
                    $scope.showPastListPagination = ($scope.pagination.totalItems === $scope.pastApppointmentList.length) ? false : true;
                    $scope.pastListNoRecordFound = (response.data.items.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.pastLoadMoreBtn = false;
                $scope.pastListLoader = false;
            }, function (error) {
                $scope.pastListLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.getPastAppointments();


        /*
         * LoadMore Past list
         */
        $scope.loadMorePastList = function () {
            $scope.pastLoadMoreBtn = true;
            $scope.getPastAppointments(false);
        };
        /*
         *Convert date to appointment date formate
         */
        $scope.appointmentDate = function (date) {
            if (date) {
                /**
                 *below code for chage aapointment date according to selected language 
                 */
                return UtilityService.changeDateInLocale(date, $rootScope.selectedLanguage);

                /**
                 * please reopen below line code if need to date like previous 
                 * return UtilityService.showAppointmentDateTime(date);
                 */

            }
        };
        $scope.eventSources = [$scope.calEventsExt, $scope.eventsF, []];

        /*
         * Get Appointments By Month
         */
        $scope.getAppointmentsByMonth = function (dateObj) {
            $scope.calendarLoder = true;
            dateObj = (dateObj) ? dateObj : UtilityService.startAndEndDateOfMonth();
            Service.httpGet('/doctor/appointments-by-month-count', {from_date: dateObj.start, to_date: dateObj.end, timezone: $scope.timezone}, function (response) {
                if (response.success) {
                    $scope.eventSources[2] = [];
                    angular.element('.fc-today[data-date="' + $scope.currentDate + '"]').addClass('currentdate');
                    angular.element('.cell-bg').removeClass('cell-bg');
                    angular.forEach(response.data, function (appointmentData, dates) {
                        console.log("dates", dates);
                        console.log("data", appointmentData);
                        if (appointmentData.length) {
                            angular.element('.fc-day[data-date="' + dates + '"]').addClass('cell-bg');
                            angular.element('.fc-day[data-date="' + dates + '"]').addClass('cell-bg');
                            if (appointmentData.length > 1) {
                                var appointmentText = 'APPOINTMENTS';
                            } else {
                                var appointmentText = 'APPOINTMENT';
                            }

                            var title_data = appointmentData.length; //'<span id="app_'+appointmentData.date+'">'++'</span>'
                            $scope.eventSources[2].push({title: title_data + ' ' + $filter('translate')(appointmentText), start: dates});
                        }
                        /*
                         * Remove currentdate class 
                         */
                        if (dates === $scope.currentDate) {
                            angular.element('.fc-today[data-date="' + $scope.currentDate + '"]').removeClass('currentdate');
                        }
                    });
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.calendarLoder = false;
            }, function (error) {
                $scope.calendarLoder = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.getAppointmentsByMonth();

        $scope.$on('bookappointment', function (e) {
//            var calendarMonth = $(".fc-left h2").text();
//            var month_year = calendarMonth.split(' ');

            var moment = uiCalendarConfig.calendars.myCalendar.fullCalendar('getDate');
            var dateObj = UtilityService.startAndEndDateOfMonth(date);
            var formatedDate = new Date(dateObj.start);
            var calendarMonth = UtilityFactory.month();
            calendarMonth = calendarMonth[formatedDate.getMonth()];
            var current_date = UtilityService.getMonthYear();

            if (current_date.monthYear === (calendarMonth + ' ' + formatedDate.getFullYear())) {
                $scope.getAppointmentsByMonth();
            }

            $scope.getAppointmentsByDate(false, "rightbar");
        });

        $scope.$on('acceptappointment', function (e) {
            $scope.getAppointmentsByMonth();
            $scope.getAppointmentsByDate(false, "rightbar");
        });
        /*
         * Get Appointment Time
         */
        $scope.formateTime = function (dateTime) {
            if (dateTime) {
                return UtilityService.formateTime(dateTime);
            }
        };

        /*
         * Change Appointment Status
         */
        $scope.changeStatus = function (status, id) {
            $scope.apLoader = true;
            $('#acceptbtn_' + id).attr("disabled", true);
            $('#accept_' + id).attr("disabled", true);      // to disable multiple click
            Service.httpGet('/appointment/status-update', {appointment_id: id, status: status}, function (response) {
                if (response.success) {
                    $scope.apLoader = false;
                    if (status == 'reject') {
                        UtilityService.showToast('success', Message.getSuccessMessage('status_change_reject'));
                    } else {
                        UtilityService.showToast('success', Message.getSuccessMessage('status_change_accept'));
                    }
                    $scope.getAppointmentsByMonth();
                    $scope.getAppointmentsByDate(false, "rightbar");
                    if (status == 'reject') {
                        $scope.appointCount = $scope.appointCount - 1;
                        $('#list_' + id).remove();
                    }

                    if (status == 'accept' || status == 'entered') {
                        $('.reject_' + id).hide();
                        $('#acceptbtn_' + id).addClass('accepted');
                        $('#accept_' + id).next().text($filter('translate')('ACCEPTED') );
                    }

                    if (status == 'reject') {
                        $scope.prortc.sendNotification($rootScope.user.id, response.data.clinic_user_id, '', 'cancel_appointment');
                        $scope.prortc.sendNotification($rootScope.user.id, response.data.patient_user_id, '', 'cancel_appointment');
                    } else {
                        $scope.prortc.sendNotification($rootScope.user.id, response.data.clinic_user_id, '', 'accept_appointment');
                        $scope.prortc.sendNotification($rootScope.user.id, response.data.patient_user_id, '', 'accept_appointment');
                    }

                    if ($scope.appointCount <= 0) {
                        UtilityService.angularElementByID('upcominappoinment').modal('hide');
                        $timeout(function () {
                            $state.go($state.current, {}, {reload: true, inherit: false, notify: true});
                        }, 500);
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
         * Calculate Age
         */
        $scope.calculateAge = function (dob) {
            if (dob) {
                return UtilityService.calculateAge(dob);
            }
        };


        /*
         * function for date validation for date filter
         */
        $scope.searchUpcomingApntment = function () {
            if ($scope.startDate || $scope.endDate) {
                if (!$scope.startDate || !$scope.endDate) {
                    Service.bootboxAlert(((!$scope.startDate) ? 'from_date_required' : 'to_date_required'));
                    return false;
                }
            }
            $scope.getPastAppointments(true);
        };

        $scope.fromDateOptions = {
            changeYear: true,
            changeMonth: true,
            yearRange: '1900:-0',
            maxDate: new Date(),
            showWeeks: false
        };
        $scope.toDateOptions = {
            changeYear: true,
            changeMonth: true,
            yearRange: '1900:-0',
            maxDate: new Date(),
            showWeeks: false
        };
        /*
         * Datepicker dependency validation
         */
        $scope.selectDate = function (idSelect) {
            if (idSelect === 'from') {
                $scope.toDateOptions.minDate = $scope.startDate;
            }
            if (idSelect === 'to') {
                $scope.fromDateOptions.maxDate = $scope.endDate;
            }
        };

        /*
         *Clear Filter
         */
        $scope.crearFilter = function () {
            $scope.startDate = '';
            $scope.endDate = '';
            $scope.searchByName = '';
            $scope.fromDateOptions.minDate = new Date('1960-01-01');
            $scope.toDateOptions.minDate = new Date('1960-01-01');
            $scope.fromDateOptions.maxDate = new Date();
            $scope.toDateOptions.maxDate = new Date();
            $scope.getPastAppointments(true);
        };


        $scope.showprofilepage = function (appointment_id, patient_id) {
            UtilityService.angularElementByID('upcominappoinment').modal('hide');
            $timeout(function () {
                $state.go('doctor.patientProfile', {id: patient_id,appointment_id:appointment_id}, {reload: true, inherit: false, notify: true});
            }, 500);

        }



        /*
         *@descH Function will use when doctor send discharge summary to patient if he not sended at 
         *this function will get all the discharge summary of the clinic of patient
         *return list of DS 
         *Created 04-01-2018 
         */
        $scope.dischargeSummary = function (appointment_id) {
            $scope.patAppointmentId = appointment_id;
            $scope.noRecordFound = false;
            Service.httpGet('/appointment/clinic-discharge-summary?id=' + appointment_id, {}, function (response) {
                if (response.success)
                {
                    if (response.data != undefined) {
                        $scope.dischargeSummaryDetail = response.data;
                    }
                    angular.element("#discharge-modal").modal('show');
                    $scope.noRecordFound = (response.data.length) ? false : true;
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        /*
         *@descH Function will use for search a discharge summry 
         *Created 04-01-2018 
         */
        $scope.searchDischargeSummery = function () {
            $scope.noRecordFound = false;
            Service.httpGet('/appointment/search-discharge-summary', {appointment_id: $scope.patAppointmentId, search_name: $scope.searchByFileName}, function (response) {
                if (response.success)
                {
                    if (response.data != undefined) {
                        $scope.dischargeSummaryDetail = response.data;
                    }
                    $scope.noRecordFound = (response.data.length) ? false : true;
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         *return boolean 
         *Created 04-01-2018 
         */
        $scope.sendDischargeSummery = function (summary_id) {
            Service.httpPost('/appointment/send-discharge-summary', {appointment_id: $scope.patAppointmentId, discharge_id: summary_id}, function (response) {
                $('#sendBtnLoader_' + summary_id).hide();
                if (response.success) {
                    $('#send_' + summary_id).removeClass('btn-info');
                    $('#send_' + summary_id).addClass('btn-success disabled');
                    $('#send_' + summary_id).text($filter('translate')('SENT'));
                    UtilityService.showToast('success', Message.getSuccessMessage('send_discharge_summary'));
                } else {
                    if (response.errors.message != undefined) {
                        UtilityService.showToast('error', ((response.errors.message) ? response.errors.message : Message.getErrorMessage('api_error')));
                    } else
                        UtilityService.showToast('error', ((response.errors[0].message) ? response.errors[0].message : Message.getErrorMessage('api_error')));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });

        };
        /*
         *@descH Function will use to upload a new discharge summry
         *Created 04-01-2018 
         */
        $scope.uploadDischargeSummary = function (element, isType) {
            $scope.file = (isType === 'drag') ? element : element.files;
            if ($scope.validateFile()) {
                $scope.loderBtn = true;
                Service.httpMultiPart('/discharge-summary', {filename: $scope.file[0]}, function (response) {
                    if (response.success) {
                        // document.getElementById('list').innerHTML = '';
                        $scope.dischargeSummary($scope.patAppointmentId);
                        UtilityService.showToast('success', Message.getSuccessMessage('upload_pdf'));
                    } else {
                        UtilityService.showToast('error', ((response.errors.length) ? response.errors[0]['message'] : Message.getErrorMessage('api_error')));
                    }
                    $scope.loderBtn = false;
                }, function (error) {
                    $scope.loderBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };

        /*
         *@descH Function will use to check whether the file is pdf or not
         *@return boolean  
         *Created 04-01-2018 
         */
        $scope.validateFile = function () {
            var sizeInMB = ($scope.file[0].size / (1024 * 1024)).toFixed(2);
            if ($scope.file[0]['type'] !== 'application/pdf') {
                $scope.file = [];
                UtilityService.showToast('error', Message.getErrorMessage('upload_only_pdf'));
                return false;
            }
            if (sizeInMB > 25) {
                $scope.file = [];
                UtilityService.showToast('error', Message.getErrorMessage('patient_upload_files_size'));
                return false;
            }
            // document.getElementById('list').innerHTML = $scope.file[0]['name'];
            return true;
        };

        /**
         * @descH function will use for submit patient emr by doctor to related appointment
         * this will enable when appointment mode will be phone type
         * @param {appointmentId} appointment id description
         * @returns open shop url
         */

        $scope.checkEmr = function (appointmentId) {
            var width = window.innerWidth * 0.66;
            var height = width * window.innerHeight / window.innerWidth;
            Service.httpGet('/appointment/get-patient-appoint-enc-details', {appointment_id: appointmentId}, function (response) {
                if (response.success) {
                    var url = response.data;
                    window.open(url, 'newwindow', 'width=' + width + ', height=' + height + ', top=' + ((window.innerHeight - height) / 2) + ', left=' + ((window.innerWidth - width) / 2));

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('encounter_not_found'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }

        /**
         * - show disposition 
         */
        $scope.dispositionContent
        $scope.showDisposition = function (disposition) {
            $scope.dispositionContent = disposition;

            UtilityService.angularElementByID('dispositionModal').modal('show');
        }
        
         /*
         * Change Appointment Status
         */
        $scope.openNotePopup = function (appData) {
            $scope.appointmentNote = (appData.cart_note) ? appData.cart_note : '';
            $scope.appointmentReason = (appData.reason_of_visit) ? appData.reason_of_visit : '';
            UtilityService.angularElementByID("noteModal").modal('show');
        };


        $rootScope.me();

        $rootScope.$emit("CallGetDoctorCLinicEPriscribe", {});
        $rootScope.$emit("CallGetDoctorCLinicCcHome", {});
        $rootScope.$emit("CallGetDoctorToolsClinic", {});

    }
    angular.module('careclixApp.Doctor').controller('DoctorAppointmentController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', 'Service', 'UtilityService', 'UtilityFactory', 'SocketService', '$translatePartialLoader', 'uiCalendarConfig', DoctorAppointmentController]);
}());