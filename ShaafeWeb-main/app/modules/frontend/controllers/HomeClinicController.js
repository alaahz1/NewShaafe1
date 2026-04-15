!(function () {
    'use strict';

    function HomeClinicController($scope, $state, $rootScope, UtilityService, Service, $timeout, $stateParams, $translatePartialLoader) {
       $translatePartialLoader.addPart('frontend');
        $scope.langCode = UtilityService.getCookie('language');
        $scope.timezone = UtilityService.currentTimezone();
        $scope.shaafeListLoader = false;
        $scope.bookAppBtn = false;
        $scope.monthYearData = UtilityService.getMonthYear();
        var calCurrentMonthYear = $scope.monthYearData.monthYear;
        var dateObj;

        $scope.cityArray = [];
        $scope.languages = [];
        $scope.shaafeClinicDoctors = [];
        $scope.appointmentModeArray = [];
        $scope.appointmentObjArr = [];
        $scope.searchFrmObj = {'city': [], 'specialty': [], 'gender': '', 'language': [], 'appointment_mode': ''};
        $scope.searchObj = angular.copy($scope.searchFrmObj);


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
        


        /**
         * Get cities
         * @returns {undefined}
         */
        $scope.cityList = function () {
            Service.httpGet('/list/city-list', {}, function (response) {
                if (response.success) {
                    $scope.cityArray = response.data;
                  
                     
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        /**
         * Get cities
         * @returns {undefined}
         */
        $scope.languageList = function () {
            Service.httpGet('/list/language-list', {}, function (response) {
                if (response.success) {
                    $scope.languages = response.data;                    
                 
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        /**
         * Get cities
         * @returns {undefined}
         */
        $scope.specialityList = function () {
            Service.httpGet('/list/speciality', {}, function (response) {
                if (response.success) {
                    $scope.specialities = response.data;                    
                   
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /**
         * Get shaafe doctors
         * @param {type} isSelect
         * @returns {undefined}
         */
        $scope.getShaafeDoctors = function (isSelect) {


            $scope.shaafeListLoader = true;
            $scope.noShaafeRecordFound = false;

            if (isSelect) {
                $scope.shaafePage = 1;
                $scope.shaafeClinicDoctors = [];
            }
            $scope.searchObj.page = $scope.shaafePage;
            $scope.searchObj.page_size = 10;

            Service.httpGet('/doctor/shaafe-doctors', $scope.searchObj, function (response) {
                $scope.shaafeListLoader = false;
                $scope.loadMoreBtn = false;
                if (response.success) {
                    $scope.shaafePagination = UtilityService.pagination(response.data._meta);
                    angular.forEach(response.data.items, function (labTest) {
                        $scope.shaafeClinicDoctors.push(labTest);
                    });
                    $scope.showLoadMoreShaafeBtn = ($scope.shaafePage === response.data._meta.pageCount) ? false : true;
                    $scope.noShaafeRecordFound = ($scope.shaafeClinicDoctors.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }

        /*
         * LoadMore radiology
         */
        $scope.loadMoreShaafeDoctors = function (page) {
            $scope.shaafeDoctorsLoadMoreBtn = true;
            $scope.shaafePage = page;
            $scope.loadMoreBtn = true;
            $scope.getShaafeDoctors();
        };
        /**
         * Get shaafe doctors
         * @param {type} isSelect
         * @returns {undefined}
         */
        $scope.getShaafeAmericanDoctors = function (isSelect) {
            $scope.americanListLoader = true;
            $scope.noShaafeRecordFound = false;
            
            if (isSelect) {
                $scope.shaafePage = 1;
                $scope.shaafeAmericanClinicDoctors = [];
            }
            $scope.searchObj.page = $scope.shaafePage;
            $scope.searchObj.page_size = 10;

            Service.httpGet('/doctor/shaafe-american-doctors', $scope.searchObj, function (response) {
                $scope.americanListLoader = false;
                $scope.loadMoreBtn = false;
                if (response.success) {
                    $scope.shaafePagination = UtilityService.pagination(response.data._meta);
                    angular.forEach(response.data.items, function (labTest) {
                        $scope.shaafeAmericanClinicDoctors.push(labTest);
                    });
                    $scope.showLoadMoreShaafeBtn = ($scope.shaafePage === response.data._meta.pageCount) ? false : true;
                    $scope.noShaafeRecordFound = ($scope.shaafeAmericanClinicDoctors.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }

        /*
         * LoadMore radiology
         */
        $scope.loadMoreShaafeAmericanDoctors = function (page) {
            $scope.shaafeDoctorsLoadMoreBtn = true;
            $scope.shaafePage = page;
            $scope.loadMoreBtn = true;
            $scope.getShaafeAmericanDoctors();
        };

        if ($state.current.name === 'frontend.shaafeClinic' || $state.current.name === 'frontend.americanClinic') {            
            
            var isSearched = UtilityService.getLocalStorage('home_doctor');
            if(isSearched){
                $scope.searchObj = UtilityService.getLocalStorage('home_doctor');    
            }
            UtilityService.removeLocalStorage('home_doctor'); 

            if($state.current.name === 'frontend.shaafeClinic'){ 
                $scope.getShaafeDoctors(1);                                                         
            }
            if($state.current.name === 'frontend.americanClinic'){               
                $scope.getShaafeAmericanDoctors(1); 
            }
            $scope.languageList();
            $scope.cityList();
            $scope.specialityList();

            $timeout(function(){
                angular.element(document.querySelector("#selLanguage")).selectpicker('refresh');
                angular.element(document.querySelector("#selSpecialty")).selectpicker('refresh');
                angular.element(document.querySelector("#selCity")).selectpicker('refresh');
                angular.element(document.querySelector("#selGender")).selectpicker('refresh');
                angular.element(document.querySelector("#selAppType")).selectpicker('refresh');
            },1000); 
            
        }

        $scope.getCalendar = function (isMonth, doctorId) {
            $scope.monthYearData = UtilityService.getMonthYear($scope.monthYearData.monthYear, isMonth);
            if (calCurrentMonthYear === $scope.monthYearData.monthYear) {
                $timeout(function () {
                    UtilityService.angularElementByClass('appointment-slot').removeClass('current');
                    UtilityService.angularElementByID('date_' + moment().format('D')).addClass('current');
                }, 500);
                $scope.getAppointmentSlotes(false, false, doctorId);
            } else {
                $timeout(function () {
                    UtilityService.angularElementByClass('appointment-slot').removeClass('current');
                    UtilityService.angularElementByID('date_' + 1).addClass('current');
                }, 500);
                $scope.getAppointmentSlotes(1, false, doctorId);
            }
        };

        /*
         * Broadcast function to PatientAppointmentController
         */
        $scope.getAppointmentSlotes = function (date, isClick, doctorId) {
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
                'doctor_id': doctorId,
                'timezone': $scope.timezone,
            };
            angular.element(document.querySelector(".active-schedule")).css('display', 'none');
            angular.element(document.querySelector(".active-schedule")).removeClass('active-schedule');
            angular.element(document.querySelector("#day-slider_" + $scope.scheduleObj.doctor_id)).owlCarousel('destroy');
            angular.element(document.querySelector(".owl-carousel")).owlCarousel('destroy');
            $scope.getSechdule($scope.scheduleObj);

        };
        /**
         * Get schedule
         * @param {type} scheduleObj
         * @returns {undefined}
         */
        $scope.getSechdule = function (scheduleObj) {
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
            var url = ($state.current.name==='frontend.americanClinic') ? 'user/shaafe-american-doctor-schedule': 'user/shaafe-doctor-schedule';
            Service.httpGet('/'+url, scheduleObj, function (response) {
                angular.element(document.querySelector(".appointment-slot.current")).removeClass('current');
                var startDay = parseInt(moment(scheduleObj.date).day(1).format('DD')) - 1;
                var day = moment(scheduleObj.date).format('D');
               
                
                if (response.success) {
                    $scope.schedules = response.data;
                    $scope.noScheduleFound = (response.data.length) ? false : true;
                    $scope.appointmentSlote(scheduleObj);
                } else {
                    angular.element(document.querySelector("#scheduleBtn_" + scheduleObj.doctor_id)).attr('disabled', false);
                    angular.element(document.querySelector("#scheduleBtn_" + scheduleObj.doctor_id)).html('Book Appointment');
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                } 
                $timeout(function () {                                          
                    angular.element(document.querySelector("#docScheduleBox_" + scheduleObj.doctor_id)).addClass('active-schedule')
                    angular.element(document.querySelector("#docScheduleBox_" + scheduleObj.doctor_id)).show();                                        
                    angular.element(document.querySelector("#day-slider_" + scheduleObj.doctor_id)).owlCarousel({nav: true, dots: false, items: 7,startPosition: startDay});
                    console.log("test");
                }, 2000);
                $scope.stepForm = true;
                $scope.pageLoader = false;
                $scope.scheduleLoader = false;
                angular.element(document.querySelector("#date_"+day)).addClass('current');
            }, function (error) {
                angular.element(document.querySelector("#scheduleBtn_" + scheduleObj.doctor_id)).attr('disabled', false);
                angular.element(document.querySelector("#scheduleBtn_" + scheduleObj.doctor_id)).html('Book Appointment');
                $scope.stepForm = true;
                $scope.pageLoader = false;
                $scope.scheduleLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }

        /**
         * Appointment Slote
         */
        $scope.appointmentSlote = function (obj) {
            $scope.currentSelectedDate = ($scope.currentSelectedDate) ? $scope.currentSelectedDate : moment().format('MMMM Do YYYY');

            // moment.locale($rootScope.selectedLanguage);
            moment.locale('en');

            $scope.dateIntoLocale = moment($scope.currentSelectedDate.replace(/(th|nd|st|rd)/g, '')).format('MMMM Do YYYY');
            moment.locale('en');

            var selectedDate = (obj.date) ? obj.date : moment().toDate();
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



            $scope.convertTimeSchedules(fiveMinData, 5, selectedDate);
            $scope.convertTimeSchedules(fifteenMinData, 15, selectedDate);
            $scope.convertTimeSchedules(thirtyMinData, 30, selectedDate);
            $scope.convertTimeSchedules(fortyfiveMinData, 45, selectedDate);
            $scope.convertTimeSchedules(sixtyMinData, 60, selectedDate);


            $scope.removeLastTimeSlote(5, obj.doctor_id);
            $scope.removeLastTimeSlote(15, obj.doctor_id);
            $scope.removeLastTimeSlote(30, obj.doctor_id);
            $scope.removeLastTimeSlote(45, obj.doctor_id);
            $scope.removeLastTimeSlote(60, obj.doctor_id);

            if ($scope.fiveMinSlotes.length == 0 && $scope.fifteenMinSlotes.length == 0 && $scope.thirtyMinSlotes.length == 0 && $scope.fortyfiveMinSlotes.length == 0 && $scope.sixtyMinSlotes.length == 0) {
                $scope.noScheduleFound = true;
            }
            angular.element(document.querySelector("#scheduleBtn_" + obj.doctor_id)).attr('disabled', false);
            angular.element(document.querySelector("#scheduleBtn_" + obj.doctor_id)).html('Book Appointment');

        };

        /**
         * Convert Time Schedules
         */
        $scope.convertTimeSchedules = function (filterData, interval, selectedDate) {

            filterData.forEach(function (result, key) {
                var starttime = result.start_time;
                var endtime = result.end_time;
                var currentScheduleId = result.id;
                $scope.appointmentObjArr.push({
                    times: [],
                    doctor_schedule_id: result.id
                });
                $scope.removeLastTimeSlote(interval);
                var selectedDate = UtilityService.dbDateFormate(selectedDate);
                selectedDate = selectedDate + ' ' + starttime;

                var checkFiveMinSlotExist = UtilityService.filterData($scope.fiveMinSlotes, 'start_time', selectedDate),
                        checkFifteenMinSlotExist = UtilityService.filterData($scope.fifteenMinSlotes, 'start_time', selectedDate),
                        checkThirtyMinSlotExist = UtilityService.filterData($scope.thirtyMinSlotes, 'start_time', selectedDate),
                        checkFortyFiveMinSlotExist = UtilityService.filterData($scope.fortyfiveMinSlotes, 'start_time', selectedDate),
                        checkSixtyMinSlotExist = UtilityService.filterData($scope.sixtyMinSlotes, 'start_time', selectedDate);

                var newtime = moment(UtilityService.dbDateFormate(selectedDate) + ' ' + starttime).format();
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

                    var newtime = moment(UtilityService.dbDateFormate(selectedDate) + ' ' + starttime).format();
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
        $scope.removeLastTimeSlote = function (interval, doctor_id) {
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

        $scope.getDoctorSchedule = function (doctorId) {

            angular.element(document.querySelector("#scheduleBtn_" + doctorId)).attr('disabled', true);
            angular.element(document.querySelector("#scheduleBtn_" + doctorId)).html('Book Appointment <i class="fa fa-spin fa-1x fa-spinner"></i>');

            $scope.getAppointmentSlotes(false, false, doctorId);
        };
        
         /*
         * Select Time Slot
         */
        $scope.selectTimeSlot = function (slot, duration, scheduleIndex, doctor_schedule_id) {
            $scope.appointmentObj= {};
            
            var doctorId = angular.element(document.querySelector(".active-schedule")).attr('doctor-id');
            var appointmentMode = angular.element(document.querySelector(".active-schedule")).attr('doctor-appointment-mode');
            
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
            $scope.appointmentObj.doctor_id = doctorId;              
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
        
        $scope.bookAppointment = function () {
            $scope.bookAppBtn = true;
            $scope.appointmentObj.date = new Date($scope.appointmentObj.date);
            UtilityService.setLocalStorage('appointment_data',$scope.appointmentObj);  
             UtilityService.angularElementByID('communMode').modal('hide');
            if(!UtilityService.checkUserLogin()){  
               $timeout(function(){
                   $scope.bookAppBtn = false;
                   $state.go('auth.login');
               },2000)               
            }
        };

        $scope.resetFilter = function(){
            $scope.searchDocFrm.$setPristine();
            $scope.searchDocFrm.$setUntouched();
            $scope.searchObj = {'city': [], 'specialty': [], 'gender': '', 'language': [], 'appointment_mode': ''};           
            $timeout(function(){                
                angular.element(document.querySelector("#selSpecialty")).selectpicker('refresh');
                angular.element(document.querySelector("#selCity")).selectpicker('refresh');
                angular.element(document.querySelector("#selLanguage")).selectpicker('refresh');
                angular.element(document.querySelector("#selGender")).selectpicker('refresh');
                angular.element(document.querySelector("#selAppType")).selectpicker('refresh');
            },2000);

            if($state.current.name === 'frontend.shaafeClinic'){ 
                $scope.getShaafeDoctors(1);                                                         
            }
            if($state.current.name === 'frontend.americanClinic'){               
                $scope.getShaafeAmericanDoctors(1);   
            } 
        }

        $scope.redirectToProfile = function(doctorId,clinic){            
            UtilityService.setLocalStorage('home_doctor',$scope.searchObj);

            $state.go('frontend.doctorProfile', {id: doctorId,'clinic':clinic});    
        }


    }
    angular.module('careclixApp.Frontend').controller('HomeClinicController', ['$scope', '$state', '$rootScope', 'UtilityService', 'Service', '$timeout', '$stateParams', '$translatePartialLoader', HomeClinicController]);
}());