!(function () {
    'use strict';
    function GoldenPayController($scope, $rootScope, $state, UtilityService, SocketService, Service,$location, $translatePartialLoader) {

          $translatePartialLoader.addPart('golden-pay');

          $scope.timezone = UtilityService.currentTimezone();
          $scope.schedules = [];
          $scope.start_time='';
          $scope.end_time='';
          $scope.doctor_schedule_id='';
          $scope.app_booking_id='';
          $scope.success=false;
          $scope.errorDetail=false;
          $scope.invalidPaymentKey=false;
          $scope.prortc = SocketService.prortc();
          $scope.okPageLoader = false;
          $scope.appointmentFormObj = angular.copy({
            'appointment': {
                doctor_schedule_id: '',
                start_time: '',
                end_time: '',
                timezone: UtilityService.currentTimezone()
            },
            'app_booking_id': ''
        });
        $scope.userDetail = $rootScope.user;
        $scope.appointmentForm = $scope.appointmentFormObj;

           console.log('Golden pay');
           // check payment status 
           console.log($location.search());
           if($location.search().payment_key != undefined){
             $scope.okPageLoader = true;
             Service.httpGet('/appointment/goldenpay-status', {payment_key: $location.search().payment_key}, function (response) {
               $scope.okPageLoader = false;  
               if (response.success) {                   
                   if(response.data.booking == 0){
                     $scope.app_booking_id = response.data.app_booking_id;
                     $scope.getSchedules(response.data.clinic_id,response.data.doctor_id);
                   }else{
                     // show success message ok_page
                     if(response.data.booking == 1){
                        $scope.appointmentTimeInstant = UtilityService.showAppointmentDateTime(response.data.start_time);
                        $scope.success = true;
                        var clinic_user_id = response.data.clinic_user_id;
                        Service.httpPost('/doctor/get-doctor-user-id', {
                            doctor_id: response.data.doctor_id
                        }, function (response) {
                            if (response.success) {

                                // $scope.$parent.webrtc.sendNotification(response.data, '', 'book_appointment');
                                $scope.prortc.sendNotification($rootScope.user.id, response.data, '', 'book_appointment');
                                $scope.prortc.sendNotification($rootScope.user.id, clinic_user_id, '', 'book_appointment');

                            }
                        });
                      }else{
                        $scope.errorDetail=true;
                      }
                   }
                                     
                 } else {
                     $scope.invalidPaymentKey=true;
                 }
             }, function (error) {
                 UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
             });
         }else{
           // go to home page
         }
      
        /*
         * Get schedules by clinic id and day no
         */
        $scope.getSchedules = function (clinic_id, Doctor_id) {

            var day = moment().day().toString(); // Return day count 0 1 2 3 4 5 6
            var date = moment().format('YYYY-MM-DD'); // Return day count 0 1 2 3 4 5 6
            $scope.scheduleLoader = true;
            $scope.noScheduleFound = false;
            Service.httpGet('/patient/schedule-by-doctor', {
                doctor_id: Doctor_id,
                clinic_id: clinic_id,
                day: day,
                date: date,
                timezone: $scope.timezone
            }, function (response) {
                if (response.success) {
                    console.log(response.data);
                    $scope.schedules = response.data;
                    $scope.noScheduleFound = (response.data.length) ? false : true;
                    if ($state.current.name !== 'patient.doctDetailBookAptment') {
                        $scope.appointmentSlote();
                    }
                } else {
                    $scope.errorDetail = true;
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
        $scope.fiveMinBookedAppntmnts = [];
        $scope.fifteenMinBookedAppntmnts = [];
        $scope.thirtyMinBookedAppntmnts = [];
        $scope.fortyfiveMinBookedAppntmnts = [];
        $scope.sixtyMinBookedAppntmnts = [];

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
            //$scope.appointmentForm.appointment.date = ($scope.appointmentForm.appointment.date) ? $scope.appointmentForm.appointment.date : moment().toDate();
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
                starttime = result.start_time;
                endtime = result.end_time;
                currentScheduleId = result.id;
                $scope.appointmentObjArr.push({
                    times: [],
                    doctor_schedule_id: result.id
                });
                $scope.removeLastTimeSlote(interval);
                var selectedDate = UtilityService.dbDateFormate(moment().toDate());
                selectedDate = selectedDate + ' ' + starttime;

                var checkFiveMinSlotExist = UtilityService.filterData($scope.fiveMinSlotes, 'start_time', selectedDate),
                        checkFifteenMinSlotExist = UtilityService.filterData($scope.fifteenMinSlotes, 'start_time', selectedDate),
                        checkThirtyMinSlotExist = UtilityService.filterData($scope.thirtyMinSlotes, 'start_time', selectedDate),
                        checkFortyFiveMinSlotExist = UtilityService.filterData($scope.fortyfiveMinSlotes, 'start_time', selectedDate),
                        checkSixtyMinSlotExist = UtilityService.filterData($scope.sixtyMinSlotes, 'start_time', selectedDate);

                var newtime = moment(UtilityService.dbDateFormate(moment().toDate()) + ' ' + starttime).format();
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

                    var newtime = moment(UtilityService.dbDateFormate(moment().toDate()) + ' ' + starttime).format();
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
            var bookingDateTime = UtilityService.dbDateFormate(moment().toDate()) + ' ' + slot;
            var currentDateObj = UtilityService.currentDateObject();
            var bookingDateTimeObj = UtilityService.convertDateToObject(bookingDateTime);

            if (currentDateObj >= bookingDateTimeObj) {
                UtilityService.showToast('error', Message.getErrorMessage('invalid_booking_time'));
                return false;
            }
            $scope.currentTime = [];
            $scope.start_time = bookingDateTime;

            var last_time = UtilityService.addMinuteInTime(slot, duration);
            if (last_time == "00:00:00") {
                last_time = "23:59:00";
            }

            $scope.end_time = UtilityService.dbDateFormate(moment().toDate()) + ' ' + last_time;
            $scope.currentTime[slot + '-' + scheduleIndex + '-' + duration] = "current";
            $scope.doctor_schedule_id = doctor_schedule_id;

        };

        /*
         * Check Appointment booked 
         */
        $scope.checkAppointmentBooked = function (slot, duration) {
            var selectedDate = UtilityService.dbDateFormate(moment().toDate()),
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




        $scope.submitAppointment = function () {
            $scope.paymentBtn = true;
            $scope.appointmentForm.appointment.doctor_schedule_id = $scope.doctor_schedule_id;
            $scope.appointmentForm.appointment.start_time = $scope.start_time;
            $scope.appointmentForm.appointment.end_time = $scope.end_time;
            $scope.appointmentForm.app_booking_id = $scope.app_booking_id;

            var request = '/appointment/re-booking';
            Service.httpPost(request, $scope.appointmentForm, function (response) {
                if (response.success) {

                    if (response.data.booking == 1) {
                        $scope.appointmentTimeInstant = UtilityService.showAppointmentDateTime($scope.start_time)
                        $scope.success = true;
                        var clinic_user_id = response.data.clinic_user_id;
                        Service.httpPost('/doctor/get-doctor-user-id', {
                            doctor_id: response.data.doctor_id
                        }, function (response) {
                            if (response.success) {

                                // $scope.$parent.webrtc.sendNotification(response.data, '', 'book_appointment');
                                $scope.prortc.sendNotification($rootScope.user.id, response.data, '', 'book_appointment');
                                $scope.prortc.sendNotification($rootScope.user.id, clinic_user_id, '', 'book_appointment');

                            }
                        });
                      }else{
                        $scope.errorDetail = true;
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
                $scope.paymentBtn = false;

            }, function (error) {
                $scope.paymentBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

    }
    angular.module('careclixApp.GoldenPay').controller('GoldenPayController', ['$scope', '$rootScope', '$state', 'UtilityService', 'SocketService', 'Service','$location','$translatePartialLoader', GoldenPayController]);
}());