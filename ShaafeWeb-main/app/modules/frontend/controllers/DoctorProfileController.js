!(function () {
    'use strict';

    function DoctorProfileController($scope, $state, $rootScope, UtilityService, Service, $timeout, $stateParams, $translatePartialLoader) {
       $translatePartialLoader.addPart('frontend');
        $scope.langCode = UtilityService.getCookie('language');
        $scope.timezone = UtilityService.currentTimezone();
        $scope.bookAppBtn = false;
        $scope.monthYearData = UtilityService.getMonthYear();
        var calCurrentMonthYear = $scope.monthYearData.monthYear;
        var dateObj;

        $scope.appointmentModeArray = [];
        $scope.appointmentObjArr = [];
        $scope.schedules = [];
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
        $scope.appointmentObj = {};
//        $scope.scheduleObj = {};



        /**
         * function will use for patient to get doctor profile details
         * @param {type} doctorId
         * @returns {doctor profile detail}
         */
        $scope.doctorProfile = function doctorProfile() {
            $scope.pageLoader = true;
            $scope.detailDiv = false;
            console.log("$stateParams ",$stateParams);
            Service.httpGet('/user/doctor-profile/' + $stateParams.id, {'clinic':$stateParams.clinic,expand: 'user,address,license,clinic,speciality'}, function (response) {  
                if (response.success) {
                    $scope.doctorProfile = response.data;
                    if (response.data.is_online == 1) {
                        $scope.instantPaymentBtn = true;
                    } else {
                        $scope.instantPaymentBtn = false;
                    }
                    $scope.modeOfCommunication = response.data.mode_of_appointment.split(",");
                    $scope.telephoneMode = ($scope.modeOfCommunication.indexOf('phone') !== -1) ? true : false;
                    $scope.videoMode = ($scope.modeOfCommunication.indexOf('video') !== -1) ? true : false;
                    $scope.clinicMode = ($scope.modeOfCommunication.indexOf('clinic') !== -1) ? true : false;

                    if ($scope.modeOfCommunication.length == 1) {
                        if ($scope.telephoneMode) {
                            $scope.selectModeOfCommunication('phone');
                        }
                        if ($scope.videoMode) {
                            $scope.selectModeOfCommunication('video');
                        }
                        if ($scope.clinicMode) {
                            $scope.selectModeOfCommunication('clinic');
                        }
                    }

                } else {
                    UtilityService.showToast('error', response.errors[0].message[0].message);
                    $state.go('frontend.shaafeClinic');
                }
                $scope.detailDiv = true;
                $scope.pageLoader = false;
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * Broadcast function to PatientAppointmentController
         */
        $scope.getAppointmentSlotes = function (date, isClick) {
            $scope.currentTimeSlote = [];
            if (isClick) {
                UtilityService.angularElementByClass('appointment-slot').removeClass('selected');
                UtilityService.angularElementByID('date_' + date).addClass('selected');
            }

            if (!date) {
                dateObj = UtilityService.currentDateObject();
            } else {
                dateObj = UtilityService.convertDateToObject(date + ' ' + $scope.monthYearData.monthYear);
            }
            var date = UtilityService.dbDateFormate(dateObj);
            var day = moment(dateObj).day().toString();
            $scope.scheduleObj = {
                'day': moment(dateObj).day().toString(),
                'date': UtilityService.dbDateFormate(dateObj),
                'doctor_id': $stateParams.id,
                'timezone': $scope.timezone,
            };
            $scope.getSchedules(day, date);
        };
        
        /*
         * Get schedules by clinic id and day no
         */
        $scope.getSchedules = function (selectedDay, selecteDate) {
            
            var day = (selectedDay) ? selectedDay : moment().day().toString(); // Return day count 0 1 2 3 4 5 6
            var date = (selecteDate) ? selecteDate : moment().format('YYYY-MM-DD'); // Return day coun t 0 1 2 3 4 5 6
            $scope.scheduleLoader = true;
            $scope.noScheduleFound = false;
            Service.httpGet('/user/schedule-by-doctor', {
                doctor_id: $stateParams.id,
                clinic: ($rootScope.previousState == 'frontend.americanClinic') ? 'american-clinic':'shaafe-clinic',
                day: day,
                date: date,
                timezone: $scope.timezone
            }, function (response) {
                var day = moment($scope.scheduleObj.date).format('D');
                console.log('day '+day);
                angular.element(document.querySelector(".appointment-slot.current")).removeClass('current');
                
                if (response.success) {
                    $scope.schedules = response.data;
                    $scope.noScheduleFound = (response.data.length) ? false : true;                    
                    $scope.appointmentSlote();                    
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                angular.element(document.querySelector("#date_"+day)).addClass('current')
                $scope.stepForm = true;
                $scope.pageLoader = false;
                $scope.scheduleLoader = false;
            }, function (error) {
                $scope.stepForm = true;
                $scope.pageLoader = false;
                $scope.scheduleLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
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

            
            $scope.dateIntoLocale = moment($scope.currentSelectedDate.replace(/(th|nd|st|rd)/g, '')).format('MMMM Do YYYY');
            moment.locale('en');

            $scope.scheduleObj.date = ($scope.scheduleObj.date) ? $scope.scheduleObj.date : moment().toDate();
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

        /**
         * Convert Time Schedules
         */
        $scope.convertTimeSchedules = function (filterData, interval) {

            filterData.forEach(function (result, key) {
                var starttime = result.start_time;
                var endtime = result.end_time;
                var currentScheduleId = result.id;
                $scope.appointmentObjArr.push({
                    times: [],
                    doctor_schedule_id: result.id
                });
                $scope.removeLastTimeSlote(interval);
                var selectedDate = UtilityService.dbDateFormate($scope.scheduleObj.date);
                selectedDate = selectedDate + ' ' + starttime;

                var checkFiveMinSlotExist = UtilityService.filterData($scope.fiveMinSlotes, 'start_time', selectedDate),
                    checkFifteenMinSlotExist = UtilityService.filterData($scope.fifteenMinSlotes, 'start_time', selectedDate),
                    checkThirtyMinSlotExist = UtilityService.filterData($scope.thirtyMinSlotes, 'start_time', selectedDate),
                    checkFortyFiveMinSlotExist = UtilityService.filterData($scope.fortyfiveMinSlotes, 'start_time', selectedDate),
                    checkSixtyMinSlotExist = UtilityService.filterData($scope.sixtyMinSlotes, 'start_time', selectedDate);

                var newtime = moment(UtilityService.dbDateFormate($scope.scheduleObj.date) + ' ' + starttime).format();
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

                    var newtime = moment(UtilityService.dbDateFormate($scope.scheduleObj.date) + ' ' + starttime).format();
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
        
        $scope.monthYearData = UtilityService.getMonthYear();
        var calCurrentMonthYear = $scope.monthYearData.monthYear;
        $scope.getCalendar = function (isMonth) {

            $scope.monthYearData = UtilityService.getMonthYear($scope.monthYearData.monthYear, isMonth);
            if (calCurrentMonthYear === $scope.monthYearData.monthYear) {
                $timeout(function () {
                    UtilityService.angularElementByClass('appointment-slot').removeClass('current');
                    UtilityService.angularElementByID('date_' + moment().format('D')).addClass('current');
                }, 500);
                $scope.getAppointmentSlotes(false, false);
            } else {
                $timeout(function () {
                    UtilityService.angularElementByClass('appointment-slot').removeClass('current');
                    UtilityService.angularElementByID('date_' + 1).addClass('current');
                }, 500);
                $scope.getAppointmentSlotes(1, false);
            }
        };
        
        /*
         * Select Time Slot
         */
        $scope.selectTimeSlot = function (slot, duration, scheduleIndex, doctor_schedule_id) {
            var appointmentMode = $scope.doctorProfile.mode_of_appointment;
            
            if(appointmentMode.indexOf('video')!== -1){
                $scope.videoMode = true;
            }
            
            if(appointmentMode.indexOf('clinic')!== -1){
                $scope.clinicMode = true;
            }
            if(appointmentMode.indexOf('phone')!== -1){
                $scope.telephoneMode = true;
            }
            
            var bookingDateTime = UtilityService.dbDateFormate($scope.scheduleObj.date) + ' ' + slot;
            var currentDateObj = UtilityService.currentDateObject();
            var bookingDateTimeObj = UtilityService.convertDateToObject(bookingDateTime);
            $scope.bookAppointmentBtn = false;
            $scope.telephoneActive = '';
            $scope.videoActive = '';
            $scope.clinicActive = '';
            if (currentDateObj >= bookingDateTimeObj) {
                UtilityService.showToast('error', Message.getErrorMessage('invalid_booking_time'));
                return false;
            }
            UtilityService.angularElementByID('communMode').modal('show');
            $scope.appointmentObj.instantBookingStatus = false;
            $scope.appointmentObj.date = UtilityService.dbDateFormate(bookingDateTimeObj);
            $scope.appointmentObj.start_time = bookingDateTime;
            $scope.appointmentObj.end_time = UtilityService.dbDateFormate(bookingDateTimeObj) + ' ' + UtilityService.addMinuteInTime(slot, duration);
            $scope.appointmentObj.doctor_schedule_id = doctor_schedule_id;
            $scope.appointmentObj.doctor_id = $stateParams.id;              
            $scope.currentTimeSlote[slot + '-' + scheduleIndex + '-' + duration] = "current";
        };
        
        
        /**
         * Select appointmet mode
         * @param {type} commMode
         * @returns {undefined}
         */
        $scope.selectModeOfCommunication = function (commMode) {
            $scope.appointmentObj.mode = commMode;
            $scope.telephoneActive = (commMode === 'phone') ? 'active' : '';
            $scope.videoActive = (commMode === 'video') ? 'active' : '';
            $scope.clinicActive = (commMode === 'clinic') ? 'active' : '';
            $scope.bookAppointmentBtn = true;
        };
        /**
         * book and appointmet
         * @returns redirect to login
         */
        $scope.bookAppointment = function () {
            $scope.bookAppBtn = true;
            $scope.appointmentObj.date = new Date($scope.appointmentObj.date);
            UtilityService.setLocalStorage('appointment_data',$scope.appointmentObj);  
             UtilityService.angularElementByID('communMode').modal('hide'); 
            if(!UtilityService.checkUserLogin()){  
               $timeout(function(){
                   $scope.bookAppBtn = false;
                   $state.go('auth.login');
               },1000)               
            }
        };
        

        if ($state.current.name === 'frontend.doctorProfile' && $stateParams.id) {
            $scope.doctorProfile();
        }

        if ($state.current.name === 'frontend.doctorProfile') {
            $timeout(function () {
                $scope.getAppointmentSlotes(false, false);
            }, 500);
        }


    }
    angular.module('careclixApp.Frontend').controller('DoctorProfileController', ['$scope', '$state', '$rootScope', 'UtilityService', 'Service', '$timeout', '$stateParams', '$translatePartialLoader', DoctorProfileController]);
}());