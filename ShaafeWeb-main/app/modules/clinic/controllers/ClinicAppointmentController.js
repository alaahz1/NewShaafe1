!(function () {
    'use strict';

    function ClinicAppointmentController($scope, $rootScope, $state, $stateParams, $timeout, UtilityService, Service, UtilityFactory, SocketService) {
        $scope.drResource = [];
        $scope.minDuration = [];
        $scope.schedule = [];
        $scope.minDoctors = 7;
        $scope.fakeDoctors = [];
        $scope.durationSlot = [];
        $scope.marginCount = 1;
        $scope.marginPx = 154;
        $scope.marginFinal = 154;

        $scope.timeMarginCount = 1;
        $scope.timeMarginPx = 600;
        $scope.timeMarginFinal = 600;
        $scope.weekDays = [];
        $scope.currentDay = '';
        $scope.selectedDay = '';
        $scope.currentDate = '';
        $scope.duration = '';
        $scope.schId = '';
        $scope.paymentMode = '';
        $scope.appointmentsCount = '';
        $scope.appointments = '';
        $scope.reasons = [];
        $scope.patient = [];
        $scope.schSlots = [];
        $scope.schedulerClinics = [];
        $scope.cardObj = {
            card_number: '',
            month: '',
            year: '',
            card_name: '',
            cvv_number: ''
        };
        $scope.cardForm = angular.copy($scope.cardObj);
        $scope.appointmentFormObj = {
            patient_id: '',
            doctor_id: '',
            start_time: '',
            end_time: '',
            mode: '',
            timezone: UtilityService.currentTimezone()
        };
        $scope.appointmentForm = angular.copy($scope.appointmentFormObj);
        $scope.appointmentDataObj = {
            payment: '',
            appointment: '',
            reason: ''
        };
        $scope.appointmentData = angular.copy($scope.appointmentDataObj);
        $scope.cardYears = UtilityFactory.cardYears();
        $scope.fees = '';
        $scope.todayDate = moment().format('YYYY/MM/DD');
        $scope.monthYear = moment();
        $scope.doctorAcceptInsurance;
        $scope.doctorMoc = [];
        $scope.timezone = UtilityService.currentTimezone();
        $scope.currentDateTime = UtilityService.currentDateTime();
        $scope.prortc = SocketService.prortc();
//        $scope.doctorAppointmentCount= [];

        $scope.selectPatient = {};
        // console.log($scope.prortc); 

        $scope.getDoctorSchedule = function (date, index, day) {
            //   if (index){  // added
            //     $('.alldates').removeClass('active');
            //     $('#selectedDate_' + index).addClass('active');
            //  }
            if (!date) {
                date = moment().format('YYYY/MM/DD');
            }
            if (day) {
                $scope.selectedDay;
            }
            $scope.currentDate = date;
            $scope.index = index;

            $scope.selectedDate = (date) ? UtilityService.changeDateToFormate(date) : UtilityService.changeDateToFormate();
            if (day) {
                //console.log(day);
                angular.forEach($scope.weekDays, function (item) {
                    angular.element('#selectedDate_' + item.name).removeClass('active');
                    //$('#selectedDate_' + index).addClass('active');
                });
                angular.element('#selectedDate_' + day).addClass('active');
            }
            $scope.apLoader = true;
            if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') {
                var clinic_id = $scope.selectedClinic;
            } else {
                var clinic_id = '';
            }
            $scope.setParams = {
                date: date,
                clinic_id: clinic_id,
                timezone: $scope.timezone
            }
            //console.log("clinic_id",clinic_id);
            Service.httpGet('/clinic/doctor-schedule', $scope.setParams, function (response) {
                if (response.success) {
                    $('#appointmentTable').css({
                        'margin-left': '0'
                    });
                    $('#appointmentTable tbody tr').remove();
                    $('.time-table tbody tr').remove();
                    $scope.timeMarginCount = 1;
                    angular.element('#appointmentTable tbody').css({
                        'top': '0px',
                        'position': 'relative'
                    });
                    angular.element('.time-table tbody').css({
                        'top': '0px',
                        'position': 'relative'
                    });
                    $scope.drResource = [];
                    $scope.schedule = [];
                    $scope.fakeDoctors = [];
                    $scope.durationSlot = [];
                    if (response.data.items.length > 0) {
                        $scope.total = response.data.items.length;
                        if ($scope.total < $scope.minDoctors) {
                            $scope.fakeDoctors = $scope.minDoctors - $scope.total;
                            $scope.fakeDoctors = Array.apply(null, Array($scope.fakeDoctors)).map(function (_, i) {
                                return i + 1;
                            });
                        }
                        angular.forEach(response.data.items, function (val ,index) {

                            $scope.drResource.push({
                                id: val.id,
                                title: $scope.titleCase(val.user.last_name),
                                dp: val.user.profile_picture,
                                fees: val.user.fees,
                                mode: val.payment_mode,
                                is_online: val.is_online,
                                appointment_count: val.appointment_count,
                                is_insurance_accept: val.is_insurance_accept
                            });
                            $scope.schedule.push(val.schedule);
                           // if (val.id) {
                           //     var params = {
                           //          date: $scope.setParams.date,
                           //          clinic_id: $scope.setParams.clinic_id,
                           //          timezone: $scope.setParams.timezone,
                           //          doctor_id: val.id
                           //     }

                           //     $scope.appointmentSchedule(params,response.data.items,index);
                           // }
                           
                            angular.forEach(val.schedule, function (sch) {
                                $scope.durationSlot.push(sch.duration);
                            });

                        });
                        $scope.doctorMoc = response.data.items;
                        $scope.minDuration = Math.min.apply(Math, $scope.durationSlot);
                        $scope.durationSlot = createSlots();
                    }
                    $timeout(function () {
                        $scope.disableArea();
                        $('#toparrow').hide();
                        $scope.totalTimeClicks = $('#appointmentTable tbody tr').length / 6;
                        $scope.totalTimeClicks = Math.ceil($scope.totalTimeClicks);
                        $scope.showHideArrow($scope.timeMarginCount, $scope.totalTimeClicks);
                    }, 1000);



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
            UtilityService.angularElementByID('appoinment').modal('hide');
            $timeout(function () {
                window.open('clinic/patient-profile/' + patient_id, '_blank');
            }, 500);

        }

        $scope.getWeekDays = function () {

            var names = ['SUNDAY', 'MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY'];
            angular.forEach(names, function (val, key) {
                var daysNumber = moment().startOf('isoWeek').add(key, 'days').day();
                var date = moment().startOf('isoWeek').add(key, 'days').format('YYYY/MM/DD');
                var changedDateFormat = moment().startOf('isoWeek').add(key, 'days').format('MM/DD/YYYY');
                this.push({
                    name: names[daysNumber],
                    date: date,
                    changedDateFormat: changedDateFormat
                });
            }, $scope.weekDays);
            $scope.currentDay = names[moment().isoWeekday()];

        };

        $scope.getWeekDays();

        $scope.slideTableLeft = function () {

            $scope.totalDoctors = $('#appointmentTable th').length;
            $scope.totalClicks = $('#appointmentTable th').length - 7;

            if ($scope.marginCount > 1) {
                $scope.marginFinal = ($scope.marginPx * $scope.marginCount);
            } else {
                $scope.marginFinal = 154;
            }
            if ($scope.marginCount <= $scope.totalClicks) {
                angular.element('#appointmentTable').css('margin-left', '-' + $scope.marginFinal + 'px');
                $scope.marginCount++;
            }
        };
        $scope.slideTableRight = function () {
            //            console.log('left');
            $scope.totalClicks = $('#appointmentTable th').length - 7;
            $scope.marginCount--;
            if ($scope.marginCount > 1) {
                $scope.marginFinal = $scope.marginFinal - $scope.marginPx;
            } else {
                $scope.marginFinal = 0;
            }
            if ($scope.marginFinal > 0 || $scope.marginCount > 0) {
                angular.element('#appointmentTable').css('margin-left', '-' + $scope.marginFinal + 'px');
            } else {
                $scope.marginCount++;
            }
        };

        $scope.timeSlideTop = function () {
            $scope.totalTimeClicks = $('#appointmentTable tbody tr').length / 6;
            $scope.extratr = (Math.ceil($scope.totalTimeClicks) * 6) - $('#appointmentTable tbody tr').length;
            $scope.totalTimeClicks = Math.ceil($scope.totalTimeClicks);
            if ($scope.timeMarginCount > 1) {
                $scope.timeMarginFinal = ($scope.timeMarginPx * $scope.timeMarginCount);
            } else {
                $scope.timeMarginFinal = 600;
            }

            if ($scope.timeMarginCount < $scope.totalTimeClicks) {
                angular.element('#appointmentTable tbody').css({
                    'top': '-' + $scope.timeMarginFinal + 'px',
                    'position': 'relative'
                });
                angular.element('.time-table tbody').css({
                    'top': '-' + $scope.timeMarginFinal + 'px',
                    'position': 'relative'
                });
                $scope.timeMarginCount++;
            }
            if ($scope.timeMarginCount == $scope.totalTimeClicks) {
                if ($scope.extratr > 0) {
                    for (var i = 0; i < $scope.extratr; i++) {
                        var col = '';
                        angular.forEach($scope.drResource, function (val, key) {
                            col += '<td><div class="appoinnment-box"></div></td>';
                        })
                        angular.forEach($scope.fakeDoctors, function (val, key) {
                            col += '<td><div class="appoinnment-box"></div></td>';
                        })

                        angular.element('#appointmentTable tbody').append('<tr>' + col + '</tr>');
                        angular.element('.time-table tbody').append('<tr><td></td></tr>');

                    }
                }
            }

            $scope.showHideArrow($scope.timeMarginCount, $scope.totalTimeClicks)
        };

        $scope.showHideArrow = function (start, end) {
            if (start == end) {
                $('#downarrow').hide();
            } else {
                $('#downarrow').show();
            }

            if (start == 1) {
                $('#toparrow').hide();
            } else {
                $('#toparrow').show();
            }
        }
        $scope.timeSlideDown = function () {
            $scope.totalTimeClicks = $('#appointmentTable tbody tr').length / 6;
            $scope.totalTimeClicks = Math.ceil($scope.totalTimeClicks);
            $scope.timeMarginCount--;
            if ($scope.timeMarginCount > 1) {
                $scope.timeMarginFinal = $scope.timeMarginFinal - $scope.timeMarginPx;
            } else {
                $scope.timeMarginFinal = 0;
            }
            if ($scope.timeMarginFinal > 0 || $scope.timeMarginCount > 0) {
                angular.element('#appointmentTable tbody').css({
                    'top': '-' + $scope.timeMarginFinal + 'px',
                    'position': 'relative'
                });
                angular.element('.time-table tbody').css({
                    'top': '-' + $scope.timeMarginFinal + 'px',
                    'position': 'relative'
                });
            } else {
                $scope.timeMarginCount++;
            }

            $scope.showHideArrow($scope.timeMarginCount, $scope.totalTimeClicks);
        };

        function createSlots(interval, startTime, endTime, schedule_id, is_add_appointment) {
            if (!interval)
                interval = 5;
            var timeStops = [];

            if (startTime) {
                startTime = moment('2015-02-17 ' + startTime);
            } else {
                startTime = moment('2015-02-17 00:00:00');
            }


            if (endTime) {
                endTime = moment('2015-02-17 ' + endTime);
            } else {
                endTime = moment('2015-02-17 23:55:00');
            }

            while (startTime < endTime) {

                if (is_add_appointment == 1) {
                    var newtime = moment(moment($scope.currentDate).format('YYYY-MM-DD') + ' ' + moment(startTime).format("HH:mm:ss")).format();
                    var currtime = moment().format();
                    if (newtime > currtime) {
                        timeStops.push(new moment(startTime));
                    }
                } else {
                    timeStops.push(new moment(startTime));
                }
                startTime.add(interval, 'minutes');
            }

            return timeStops;
        }

        function createSlotsSchedule(interval, startTime, endTime, schedule_id, is_add_appointment) {
            if (!interval)
                interval = 5;
            var timeStops = [];

            if (startTime) {
                startTime = moment('2015-02-17 ' + startTime);
            } else {
                startTime = moment('2015-02-17 00:00:00');
            }


            if (endTime) {
                endTime = moment('2015-02-17 ' + endTime);
            } else {
                endTime = moment('2015-02-17 23:55:00');
            }

            while (startTime < endTime) {

                if (is_add_appointment == 1) {
                    var newtime = moment(moment($scope.currentDate).format('YYYY-MM-DD') + ' ' + moment(startTime).format("HH:mm:ss")).format();
                    var currtime = moment().format();
                    if (newtime > currtime) {
                        timeStops.push({
                            sch_id: schedule_id,
                            time: new moment(startTime)
                        });
                    }
                } else {
                    timeStops.push({
                        sch_id: schedule_id,
                        time: new moment(startTime)
                    });
                }
                startTime.add(interval, 'minutes');
            }

            return timeStops;
        }


        $scope.checkSchedule = function (slt, doc) {
            var slot = $scope.durationSlot[slt];

            var dr = $scope.drResource[doc];
            var sch = $scope.schedule[doc];

            var i = 0;
            var j = 0;
            var status = '';
            var app_id = '';
            var detail = [];
            var appointmentData = [];
            angular.forEach(sch, function (val) {

                var schStart = moment('2015-02-17 ' + val.start_time);
                var schEnd = moment('2015-02-17 ' + val.end_time);
                if (slot >= schStart && slot < schEnd) {
                    appointmentData = val.appointment;
                    i = 1;

                    // check appointment status 
                    if (val.appointment.detail.length > 0) {
                        angular.forEach(val.appointment.detail, function (time) {
                            var startTime = moment('2015-02-17 ' + time.start);
                            var endTime = moment('2015-02-17 ' + time.end);
                            if (slot >= startTime && slot < endTime) {
                                console.log(time.status);
                                status = time.status;
                                app_id = time.id;
                            }
                        });
                    }
                }
                //console.log(schStart.format('LT')+" == "+slot.format('LT'));
                if (schStart.format('LT') == slot.format('LT')) {
                    j = 1;
                    //console.log(schStart.format('LT') +"=="+slot.format('LT'));
                }
            });

            detail.push({
                'i': i,
                'j': j,
                'status': status,
                'app_id': app_id,
                'appointment': appointmentData
            });

//            if($scope.doctorAppointmentCount[doc] ==''){
//              $scope.doctorAppointmentCount[doc] =0;
//            }else
//            $scope.doctorAppointmentCount[doc] = parseInt($scope.doctorAppointmentCount[doc]) + parseInt(appointmentData.length);


            return detail;
        };

        $scope.getAppointments = function (scheduleId, app_id) {
            $scope.apLoader = true;

            Service.httpGet('/clinic/doctor-schedule-appointment', {
                schedule_id: scheduleId,
                expand: 'patient',
                appointment_id: app_id,
                date: $scope.currentDate,
                timezone: $scope.timezone
            }, function (response) {
                if (response.success) {
                    $scope.appointments = [];
                    $scope.appointmentsCount = 0;
                    if (response.data.items.length > 0) {
                        $scope.appointmentsCount = response.data.items.length;
                        $scope.appointments = response.data.items;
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

        $scope.getReasons = function (doctorID) {
            Service.httpGet('/doctor/' + doctorID + '/reason-of-visit', {}, function (response) {
                if (response.success) {
                    $scope.reasons = [];
                    if (response.data.length > 0) {
                        $scope.reasons = response.data;
                        $timeout(function () {
                            $('.selectpicker, select[selectpicker]').selectpicker('refresh');
                        }, 1);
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

        $scope.page = 1;
        $scope.totalPage = 0;
        $scope.loadingPatient = false;
        $scope.getpatientName = function ($select, $event) {
            /*$('#appPatient option[value!=""]').remove();
             $('#appPatientAllSchedule option[value!=""]').remove();*/
            if($select.open){

                var clinic_id = $scope.selectedClinic || $rootScope.user.clinics[0].id;
                var searchKeyword = '';
                if (!$event) {
                    $scope.page = 1;
                    $scope.patient = [];

                } else {
                    $event.stopPropagation();
                    $event.preventDefault();
                    $scope.page++;
                }

                if ($select) {
                    searchKeyword = $select.search;
                }

                var param =
                        {
                            page: $scope.page,
                            page_size: 30,
                            clinic_id: clinic_id,
                            search: searchKeyword,
                            orderbylname: 1,
                            status: 'active',
                            expand: 'user'
                        }
                $scope.loadingPatient = true;
                Service.httpGet('/patient', param, function (response) {
                    if (response.success) {
                        if (response.data.items.length > 0) {
                            $scope.patient = $scope.patient.concat(response.data.items);
                            $scope.totalPage = response.data._meta.pageCount;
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

        $scope.showAppointment = function (slt, doc, app_id) {
            // console.log("appiddetail-if", slt, doc, app_id);
            if (app_id == '') {
                if ($scope.currentDate >= $scope.todayDate) {
                    $scope.createAppointmentAllSchedule(doc);
                }
            } else {
                $scope.schId = $scope.getScheduleId(slt, doc);
                if ($scope.schId) {
                    $scope.getAppointments($scope.schId, app_id);
                }
                angular.element('#showAppointment').click();
                angular.element(window).resize(function () {
                    var modalheader = angular.element('.upcominappoinment-popup .modal-header').outerHeight(true) + 150;
                    var window_height = angular.element(window).height();
                    angular.element(".upcominappoinment-popup .modal-body").css('max-height', window_height - modalheader);
                }).resize();
            }
        };

        $scope.createAppointment = function (slt, doc) {
            $scope.appointmentForm = angular.copy($scope.appointmentFormObj);
            $scope.appointmentFrm.$setPristine();
            $scope.appointmentFrm.$setUntouched();
            $scope.appointmentFrmAll.$setPristine();
            $scope.appointmentFrmAll.$setUntouched();
            $scope.modeOfAppoitment = $scope.doctorMoc[doc].mode_of_appointment;
            $scope.appoitmentModeString = $scope.modeOfAppoitment.split(',');
            $scope.appoitmentModeClinic = ($scope.appoitmentModeString.indexOf('clinic') !== -1) ? 'clinic' : '';
            $scope.appoitmentModeVideo = ($scope.appoitmentModeString.indexOf('video') !== -1) ? 'video' : '';
            $scope.appoitmentModePhone = ($scope.appoitmentModeString.indexOf('phone') !== -1) ? 'phone' : '';

            //$scope.appointmentForm.patient_id = '';
            //angular.element('#appPatient').selectpicker('refresh');
            $scope.reason = '';
            $scope.schSlots = [];
            $scope.appointmentForm.doctor_id = $scope.drResource[doc].id;
            $scope.doctorAcceptInsurance = $scope.drResource[doc].is_insurance_accept;
            $scope.schId = $scope.getScheduleId(slt, doc);
            $scope.appointmentForm.doctor_schedule_id = $scope.schId;

            if ($scope.schId) {
                var sch = $scope.schedule[doc];
                angular.forEach(sch, function (val) {
                    $scope.duration = val.duration;
                    if (val.id == $scope.schId) {

                        $scope.schSlots = createSlots(val.duration, val.start_time, val.end_time, val.id, 1);
                    }
                });
            }
            $scope.paymentMode = $scope.drResource[doc].mode;

            $scope.fees = '';
            $scope.fees = $scope.drResource[doc].fees;

            if (!$scope.fees) {
                $scope.fees = $rootScope.user.fees;
            }
            $scope.getReasons($scope.appointmentForm.doctor_id);
            $scope.selectPatient.selected = undefined;
            $scope.patient = [];
            angular.element('#showaddappoinment').click();
        };

        $scope.createAppointmentAllSchedule = function (doc) {
            $scope.appointmentForm = angular.copy($scope.appointmentFormObj);
            $scope.appointmentFrm.$setPristine();
            $scope.appointmentFrm.$setUntouched();
            $scope.appointmentFrmAll.$setPristine();
            $scope.appointmentFrmAll.$setUntouched();
            $scope.modeOfAppoitment = $scope.doctorMoc[doc].mode_of_appointment;
            $scope.appoitmentModeString = $scope.modeOfAppoitment.split(',');
            $scope.appoitmentModeClinic = ($scope.appoitmentModeString.indexOf('clinic') !== -1) ? 'clinic' : '';
            $scope.appoitmentModeVideo = ($scope.appoitmentModeString.indexOf('video') !== -1) ? 'video' : '';
            $scope.appoitmentModePhone = ($scope.appoitmentModeString.indexOf('phone') !== -1) ? 'phone' : '';

            if ($scope.appoitmentModeString.length == 1) {
                if ($scope.appoitmentModeClinic == 'clinic') {
                    $scope.appointmentForm.mode = 'clinic';
                }
                if ($scope.appoitmentModeVideo == 'video') {
                    $scope.appointmentForm.mode = 'video';
                }
                if ($scope.appoitmentModePhone == 'phone') {
                    $scope.appointmentForm.mode = 'phone';
                }
            }

            //$scope.appointmentForm.patient_id = '';
            //angular.element('#appPatient').selectpicker('refresh');
            $scope.reason = '';
            $scope.schAllSlots = [];
            $scope.appointmentForm.doctor_id = $scope.drResource[doc].id;
            $scope.doctorAcceptInsurance = $scope.drResource[doc].is_insurance_accept;
            // $scope.schId = $scope.getScheduleId(slt, doc);
            // $scope.appointmentForm.doctor_schedule_id = $scope.schId;

            var sch = $scope.schedule[doc];
//            console.log(sch);
            var clinic_id = $scope.selectedClinic || $rootScope.user.clinics[0].id;
            angular.forEach(sch, function (val) {
                if (val.clinic_id == clinic_id) {

                    var tmpSlot = [];
                    $scope.duration = val.duration;
                    tmpSlot = createSlotsSchedule(val.duration, val.start_time, val.end_time, val.id, 1);
                    $scope.schAllSlots = $scope.schAllSlots.concat(tmpSlot);
                }

            });
//            console.log($scope.schAllSlots);
            $scope.paymentMode = $scope.drResource[doc].mode;

            $scope.fees = '';
            $scope.fees = $scope.drResource[doc].fees;

            if (!$scope.fees) {
                $scope.fees = $rootScope.user.fees;
            }
            $scope.getReasons($scope.appointmentForm.doctor_id);
            $scope.selectPatient.selected = undefined;
            $scope.patient = [];
            angular.element('#addAllScheduleAppoinment').modal('show');
        };

        $scope.setScheduleId = function () {
            var sch_id = angular.element('#allappointmentstarttime :selected').attr('data-sch-id');
            $scope.appointmentForm.doctor_schedule_id = sch_id;
//            console.log($scope.appointmentForm.doctor_schedule_id);

        }


        $scope.getScheduleId = function (slt, doc) {
            $scope.schId = '';
            var slot = $scope.durationSlot[slt];
            var sch = $scope.schedule[doc];
            var i = 0;
            var schId = '';
            angular.forEach(sch, function (val) {
                var schStart = moment('2015-02-17 ' + val.start_time);
                var schEnd = moment('2015-02-17 ' + val.end_time);
                if (slot >= schStart && slot < schEnd) {
                    schId = val.id;
                }
            });
            return schId;
        };

        $scope.formatTime = function (dateTime) {
            return UtilityService.formateTime(dateTime);
        };

        $scope.loadSwitch = function () {
            angular.element('.my-checkbox').bootstrapSwitch({
                onSwitchChange: function (event, state) {
                    event.preventDefault();
                    var id = angular.element(this).data("id");
                    return false;
                    if (id) {
                        $scope.changeStatus(state, id);
                    }
                }
            });
        };

        //        $scope.changeStatus = function (state, id) {
        //            $scope.apLoader = true;
        //            Service.httpGet('/appointment/status-update', {appointment_id: id, status: status}, function (response) {
        //                if (response.success) {
        //                    $scope.apLoader = false;
        //                    UtilityService.showToast('success', Message.getErrorMessage('status_change'));
        //                } else {
        //                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
        //                }
        //                $scope.apLoader = false;
        //            }, function (error) {
        //                $scope.apLoader = false;
        //                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
        //            });
        //            $scope.getDoctorSchedule($scope.currentDate);
        //            //UtilityService.angularElementByID('appoinment').modal('hide');
        //            $timeout(function () {
        //                $scope.$apply();
        //            }, 1000);
        //        };

        /*
         * Change Appointment Status  upcominappoinment
         */
        $scope.changeStatus = function (status, id) {
            $scope.apLoader = true;
            Service.httpGet('/appointment/status-update', {
                appointment_id: id,
                status: status
            }, function (response) {
                if (response.success) {

                    if (status == 'accept' || status == 'entered') {
                        $('.reject_' + id).hide();
                        $('#acceptbtn_' + id).addClass('accepted');
                        $('#accept_' + id).next().text('Accepted');
                    }

                    if (status === 'cancelled') {
                        $scope.prortc.sendNotification($rootScope.user.id, response.data.doctor_user_id, '', 'cancel_appointment');
                        $scope.prortc.sendNotification($rootScope.user.id, response.data.patient_user_id, '', 'cancel_appointment');
                    } else {
                        $scope.prortc.sendNotification($rootScope.user.id, response.data.doctor_user_id, '', 'accept_appointment');
                        $scope.prortc.sendNotification($rootScope.user.id, response.data.patient_user_id, '', 'accept_appointment');
                    }

                    $scope.apLoader = false;


                    if (status == 'cancelled') {
                        $scope.appointmentsCount = $scope.appointmentsCount - 1;
                        $('#list_' + id).remove();
                    }



                    $scope.getDoctorSchedule();
                    if (status == 'cancelled') {
                        UtilityService.showToast('success', Message.getSuccessMessage('status_change_reject'));
                    } else {
                        UtilityService.showToast('success', Message.getSuccessMessage('status_change_accept'));
                    }
                    if ($scope.appointmentsCount <= 0) {
                        UtilityService.angularElementByID('appoinment').modal('hide');
                        $timeout(function () {
                            $state.go($state.current, {}, {
                                reload: true,
                                inherit: false,
                                notify: true
                            });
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
         * Submit Appointments Detauil
         */
        $scope.submitAppointments = function () {

            if ($scope.appointmentFrm.$valid || $scope.appointmentFrmAll.$valid) {
                $scope.cardForm = angular.copy($scope.cardObj);
                $scope.formCard.$setPristine();
                $scope.formCard.$setUntouched();
                $scope.appointmentForm.date = UtilityService.dbDateFormate($scope.currentDate);
                $scope.appointmentForm.start_time_old = $scope.appointmentForm.start;
                $scope.appointmentForm.start_time = $scope.appointmentForm.date + ' ' + $scope.appointmentForm.start;

                var intervel = '15';
                if ($scope.duration) {
                    intervel = $scope.duration;
                }
                var startTime = moment('2015-02-17 ' + $scope.appointmentForm.start_time_old);
                var currentTime = moment('2015-02-17 ' + moment().format("HH:mm:ss"));



                // check appointment time is pasttime
                var CompairStartTime = moment($scope.appointmentForm.start_time).format("YYYY-MM-DD HH:mm:ss");
                var CompairCurrentTime = moment().format("YYYY-MM-DD HH:mm:ss");
                // console.log(CompairStartTime);
                // console.log("----");
                // console.log(CompairCurrentTime);

                if (CompairStartTime < CompairCurrentTime) {
                    UtilityService.showToast('error', Message.getErrorMessage('invalid_booking_time'));
                    return false;
                }




                //                if(startTime < currentTime){
                //                    UtilityService.showToast('error', Message.getErrorMessage('invalid_booking_time'));
                //                    return false;
                //                }

                startTime.add(intervel, 'minutes');
                //                $scope.appointmentForm.end_time = startTime.format('HH:mm:ss');   
                var lastTime = startTime.format('HH:mm:ss');
                if (lastTime == "00:00:00") {
                    lastTime = '23:59:00';
                }
                $scope.appointmentForm.end_time = $scope.appointmentForm.date + ' ' + lastTime;

                //                console.log($scope.paymentMode);
                //                // console.log($scope.appointmentForm);
                //                console.log($scope.fees);

                if ($scope.paymentMode == 'free' || $scope.fees == 0 || $scope.fees == undefined || $scope.fees == '' || $scope.fees == null || $rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin' || $rootScope.userRole === 'clinic') {
                    // console.log("eesss");

                    $scope.confirmPayBtn = true;
                    $scope.appointmentData.appointment = $scope.appointmentForm;
                    if ($scope.reason == 'Other') {
                        $scope.reason = ($scope.otherReasonOfVisit) ? $scope.otherReasonOfVisit : 'other';
                    }
                    $scope.appointmentData.reason = $scope.reason;
                    $scope.payNow();
                } else {
                    if ($scope.doctorAcceptInsurance == 1) {
                        $scope.isDoctorAcceptInsurance = true;
                    } else {
                        $scope.isDoctorAcceptInsurance = false;
                    }
                    angular.element('#addappoinment').modal('hide');
                    angular.element('#addAllScheduleAppoinment').modal('hide');
                    angular.element('#showpaynemt').click();
                }
            }
        };



        /*
         * Submit Appointment
         */
        $scope.payNow = function () {

            $scope.paymentBtn = true;
            Service.httpPost('/appointment', $scope.appointmentData, function (response) {
                if (response.success) {
                    $scope.paymentBtn = false;
                    $scope.confirmPayBtn = false;
                    UtilityService.showToast('success', Message.getSuccessMessage('appointment_booked'));
                    $scope.appointmentForm = angular.copy($scope.appointmentFormObj);
                    $scope.cardForm = angular.copy($scope.cardObj);
                    $scope.getDoctorSchedule($scope.currentDate, $scope.index);
                    $('#paynemt').modal('hide');
                    angular.element('#addappoinment').modal('hide');
                    angular.element('#addAllScheduleAppoinment').modal('hide');
                    Service.httpPost('/patient/get-patient-user-id', {
                        patient_id: $scope.appointmentData.appointment.patient_id
                    }, function (response) {
                        if (response.success) {
                            $scope.prortc.sendNotification($rootScope.user.id, response.data, '', 'book_appointment');
                            Service.httpPost('/doctor/get-doctor-user-id', {
                                doctor_id: $scope.appointmentData.appointment.doctor_id
                            }, function (response) {
                                $scope.prortc.sendNotification($rootScope.user.id, response.data, '', 'book_appointment');
                            })
                        }
                    })

                } else {
                    if (response.errors.length) {
                        if (response.errors[0]['message']['name'] === 'Exception') {
                            UtilityService.showToast('error', ((response.errors.length) ? Message.getErrorMessage('invalid_stripe_detail') : Message.getErrorMessage('api_error')));
                        } else {
                            UtilityService.showToast('error', ((response.errors.length) ? response.errors[0]['message'] : Message.getErrorMessage('api_error')));
                        }
                    } else {
                        if (response.errors.message == 'This time slot has already been booked.') {
                            UtilityService.showToast('error', response.errors.message);
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }
                }
                $scope.paymentBtn = false;
                $('#paynemt').modal('hide');
                $scope.confirmPayBtn = false;

            }, function (error) {
                $scope.paymentBtn = false;
                UtilityService.showToast('error', error);
            });
        };

        /*
         * Submit Appointments Detauil
         */
        $scope.submitFinalAppointments = function () {
            if ($scope.formCard.$valid) {
                if ($scope.myProfileDetail.clinics[0].payment != undefined) {
                    if ($scope.myProfileDetail.clinics[0].payment.length) {
                        $scope.paymentKey = $scope.myProfileDetail.clinics[0].payment[0];
                        $scope.publicKey = $scope.paymentKey.setting['stripe_public_key'];
                        if (!$scope.paymentKey.setting['stripe_public_key'] || !$scope.paymentKey.setting['stripe_private_key']) {
                            UtilityService.showToast('error', Message.getErrorMessage('payment_detail_not_found'));
                            return false;
                        }
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('payment_detail_not_found'));
                        return false;
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('payment_detail_not_found'));
                    return false;
                }
                $scope.paymentBtn = true;
                Service.stripeCallback($scope.cardForm, $scope.publicKey,
                        function (err, data) {

                            $scope.paymentBtn = false;
                            if (err) {
                                UtilityService.showToast('error', err.message);
                                return false;
                            } else {
                                $scope.appointmentData.appointment = $scope.appointmentForm;
                                $scope.appointmentData.payment = {
                                    token: data.id,
                                    amount: $scope.fees
                                };
                                $scope.appointmentData.reason = $scope.reason;
                                $scope.payNow();
                            }

                            $timeout(function () {
                                $scope.$apply();
                            }, 200);
                        });
            }

        };
        /*
         * Store Questionare 
         */
        $scope.getPatientInsurenceDetail = function () {
            var idx = $scope.appointmentForm.patient_id;
            //console.log($scope.patient[idx]);
            var patient = $scope.patient[idx];
            if (patient) {
                $scope.appointmentForm.patient_id = patient.id;
                $scope.insurenceDetail = '';
                Service.httpGet('/patient/' + patient.id + '/insurence-detail', {}, function (response) {
                    if (response.success) {
                        if (response.data) {
                            $scope.insurenceDetail = response.data;
                            //console.log($scope.insurenceDetail);
                            //                        $scope.insurenceDetail.patient = {first_name: patient.user.first_name,
                            //                            last_name: patient.user.last_name,
                            //                            date_of_birth: patient.user.date_of_birth,
                            //                            gender: patient.user.gender
                            //                        };
                            // console.log($scope.insurenceDetail);
                        }
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }

                }, function (error) {
                    UtilityService.showToast('error', error);
                });
            }
        };

        $scope.disableArea = function () {
            $('.disableArea').each(function (index, value) {
                if (!angular.element(this).parent().children('.book').length) {
                    angular.element(this).parent().remove();
                    var dataId = angular.element(this).data("index");
                    var id = '.disableArea_' + dataId;
                    angular.element(id).remove();
                }
            });
        }

        // Go to the next items
        $scope.getNextDates = function (date) {
            if (date) {
                var lastDate = moment(date).subtract(1, 'days').format('YYYY/MM/DD');
            } else {
                var lastDate = $scope.weekDays[6].date;
            }
            $scope.weekDays = [];
            var names = ['SUNDAY', 'MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY'];
            angular.forEach(names, function (val, key) {
                var daysNumber = moment(lastDate).add(key + 1, 'days').day();
                var date = moment(lastDate).add(key + 1, 'days').format('YYYY/MM/DD');
                var changedDateFormat = moment(lastDate).add(key + 1, 'days').format('MM/DD/YYYY');
                this.push({
                    name: names[daysNumber],
                    date: date,
                    changedDateFormat: changedDateFormat
                });
            }, $scope.weekDays);

            $scope.monthYear = moment($scope.weekDays[6].date, 'YYYY/MM/DD');
            $timeout(function () {
                $scope.$apply();
            }, 1000);
        };
        // Go to the prev items
        $scope.getPrevDates = function (date) {
            if (date) {
                var firstDate = moment(date).add(1, 'days').format('YYYY/MM/DD');
            } else {
                var firstDate = $scope.weekDays[0].date;
            }
            // console.log(firstDate);
            $scope.weekDays = [];
            var ndx = 7;
            var names = ['SUNDAY', 'MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY'];
            angular.forEach(names, function (val, key) {
                var daysNumber = moment(firstDate).subtract(ndx, 'days').day();
                var date = moment(firstDate).subtract(ndx, 'days').format('YYYY/MM/DD');
                var changedDateFormat = moment(firstDate).subtract(ndx, 'days').format('MM/DD/YYYY');
                //console.log('key:'+ndx,'date:'+date);
                this.push({
                    name: names[daysNumber],
                    date: date,
                    changedDateFormat: changedDateFormat
                });
                ndx--;
            }, $scope.weekDays);
            $scope.monthYear = moment($scope.weekDays[6].date);
        };

        // Go to the next month
        $scope.getNextMonth = function () {
            var mYear = $scope.monthYear;
            mYear = moment(mYear, 'YYYY/MM/DD').add(1, 'months');
            //if(mYear.format('MMMM') !== moment().format('MMMM')){
            mYear = mYear.startOf('month');
            //}
            mYear = mYear.startOf('isoWeek');
            $scope.getNextDates(mYear);

            var selectedMonth = moment($scope.monthYear).format('YYYY/MM');
            var currentMonth = moment($scope.todayDate).format('YYYY/MM');
            if (selectedMonth == currentMonth) {
                $timeout(function () {
                    $scope.getDoctorSchedule();
                }, 2000);
            }

        };

        // Go to the prev month
        $scope.getPrevMonth = function () {
            var mYear = $scope.monthYear;
            mYear = moment(mYear, 'YYYY/MM/DD').subtract(1, 'months');
            //if(mYear.format('MMMM') !== moment().format('MMMM')){
            mYear = mYear.startOf('month');
            //}else{
            //mYear = moment();
            //}
            //console.log('year',mYear);
            mYear = mYear.endOf('isoWeek');
            $scope.getPrevDates(mYear);
            var selectedMonth = moment($scope.monthYear).format('YYYY/MM');
            var currentMonth = moment($scope.todayDate).format('YYYY/MM');
            if (selectedMonth == currentMonth) {
                $timeout(function () {
                    $scope.getDoctorSchedule();
                }, 2000);
            }
        };

        $scope.showInsuranceStripe = function (status) {
            $('.bothdetial').hide();
            if (status == 'yes') {
                $('#insureanceDiv').show();
                if ($scope.insurenceDetail) {
                    $('.cardDiv').show();
                }
            } else {
                $('.cardDiv').show();
            }
        }

        $scope.changeBdayFormat = function (date) {
            var date = moment(date);
            return date.isValid() ? date.format('MM/DD/YYYY') : ' - ';
        }

        $scope.onSelectCallback = function (item, model) {

            angular.forEach($scope.patient, function (obj, index) {
                if (item.id == obj.id) {
                    $scope.appointmentForm.patient_id = index;
                }
            })
            $scope.getPatientInsurenceDetail();

        }
        $scope.titleCase = function (str) {
            return str.replace(/\w\S*/g, function (txt) {
                return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
            });
        }

        //display
        $scope.displayModal = function () {
            $scope.getDoctorList();
            angular.element("#displayModal").modal('show');
            $timeout(function () {
                angular.element(window).resize(function () {
                    if (screen.width > 768) {
                        var modalheader = angular.element('.doctorselect-popup #modal-header').outerHeight(true) + angular.element('.doctorselect-popup #savbtn').outerHeight(true) + angular.element('.doctorselect-popup #topHead').outerHeight(true) + 123;
                    } else {
                        var modalheader = angular.element('.doctorselect-popup #modal-header').outerHeight(true) + angular.element('.doctorselect-popup #savbtn').outerHeight(true) + angular.element('.doctorselect-popup #topHead').outerHeight(true) + 63;
                    }
                    var window_height = angular.element(window).height();
                    angular.element(".doctorselect-popup #CntHeight").css('height', window_height - modalheader);
                }).resize();
                angular.element("#CntHeight").mCustomScrollbar({
                    theme: "minimal-dark",
                    axis: "y",
                    autohide: "false"
                });
            }, 1000);
        }


        $scope.getDoctorList = function () {
            Service.httpGet('/clinic/doctor-list', {
                clinic_id: $rootScope.user.clinics[0].id,
            }, function (response) {
                if (response.success) {
                    console.log(response);
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }


        /**
         * @var 
         */
        $scope.schClinic = {};
        $scope.schClinicPage = 1;
        $scope.totalSchClinicPage = 0;
        $scope.loadingSchClinic = false;

        /**
         * @descA get scheduler clinics
         * first clinic will be selected 
         */
        $scope.getSchedulerClinics = function ($select, $event, open, page_size ,callback) {
            if(open){
                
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
                            search: searchKeyword
                        }
                $scope.loadingSchClinic = true;
                Service.httpGet('/clinic-admin/get-sch-clinic-list', param, function (response) {
                    if (response.success) {
                        if (response.data.items.length > 0) {
                            $scope.schedulerClinics = $scope.schedulerClinics.concat(response.data.items);
                            $scope.totalSchClinicPage = response.data._meta.pageCount;
                        }

                        if(callback){
                            callback();
                        }

                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.loadingSchClinic = false;
                }, function (error) {
                    UtilityService.showToast('error', error);
                });
                
            }
        }

        $scope.onSchClinicSelect = function (obj,model){
            $scope.selectedClinic = obj.id;
            $scope.getDoctorSchedule($scope.currentDate);
        }


        if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') {
            $scope.getSchedulerClinics(false,false,true,false,function (){
                if ($scope.schedulerClinics.length > 0) {
                        $scope.schClinic.selected = $scope.schedulerClinics[0];
                        $scope.selectedClinic = $scope.schedulerClinics[0].id;
                        $scope.getDoctorSchedule();
                    }
            }); 
        } else {
            $scope.getDoctorSchedule();
        }

        $scope.checkothervlaue = function () {
            if ($scope.reason == 'Other') {
                $('.otherReason').show();
            } else {
                $scope.otherReasonOfVisit = '';
                $('.otherReason').hide();
            }
        }

        $scope.appointmentSchedule = function (params,mainResponse,index) {
            Service.httpPost('/clinic/appointment-schedule', params, function (response) {
                if (response.success) {
                    $scope.drResource[index].appointment_count = response.data.appointment_count
                    $scope.schedule[index] = response.data.schedule;
                    angular.forEach(response.data.schedule, function (sch) {
                        $scope.durationSlot[index] = sch.duration;
                    });
                    
                    $scope.minDuration = Math.min.apply(Math, $scope.durationSlot);
                    $scope.durationSlot = createSlots();

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }

            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }



    }
    angular.module('careclixApp.Clinic').controller('ClinicAppointmentController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', 'UtilityService', 'Service', 'UtilityFactory', 'SocketService', ClinicAppointmentController])

}());