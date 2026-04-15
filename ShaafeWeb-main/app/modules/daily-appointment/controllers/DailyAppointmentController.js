!function () {
    'use strict';
    /**
     * @decsR this is side Message controller 
     *
     */
    function DailyAppointmentController($scope, $rootScope, $state, $stateParams, $timeout, $compile, $filter, $window, appConstant, AdminService, Service, UtilityService, UtilityFactory, $translatePartialLoader, $translate) {

        $translatePartialLoader.addPart('daily-appointment');


        function initializeWeekSlider() {
            var weekslider = angular.element("#WeekSlider");
            weekslider.owlCarousel({
                dots: false,
                loop: false,
                nav: false,
                mouseDrag: false,
                responsive: {
                    0: {
                        items: 2,
                        slideBy: 2
                    },
                    359: {
                        items: 3,
                        slideBy: 3
                    },
                    767: {
                        items: 5,
                        slideBy: 5
                    },
                    992: {
                        items: 5,
                        slideBy: 5
                    },
                    1200: {
                        items: 7,
                        slideBy: 7
                    }
                }

            });
            angular.element(".weeknext").click(function () {
                weekslider.trigger('next.owl.carousel');
            });
            angular.element(".weekprev").click(function () {
                weekslider.trigger('prev.owl.carousel');
            });
        }

        function initializeDoctorSlider() {
            var doctorslider = angular.element("#DoctorSlider");
            doctorslider.owlCarousel({
                dots: false,
                loop: false,
                nav: false,
                mouseDrag: false,
                responsive: {
                    0: {
                        items: 2,
                        slideBy: 2
                    },
                    359: {
                        items: 3,
                        slideBy: 3
                    },
                    767: {
                        items: 5,
                        slideBy: 5
                    },
                    992: {
                        items: 5,
                        slideBy: 5
                    },
                    1200: {
                        items: 7,
                        slideBy: 7
                    }
                }

            });
            angular.element(".doctornext").click(function () {
                doctorslider.trigger('next.owl.carousel');
            });
            angular.element(".doctorprev").click(function () {
                doctorslider.trigger('prev.owl.carousel');
            });
        }
        /**
         * initialize week slider 
         */
        $timeout(function () {
            initializeWeekSlider();
        }, 100);


        /**
         * @var 
         * - not used yet 
         */
        $scope.days = [
            { full: 'Sunday', short: 'Sun' },
            { full: 'Monday', short: 'Mon' },
            { full: 'Tuesday', short: 'Tue' },
            { full: 'Wednesday', short: 'Wed' },
            { full: 'Thursday', short: 'Thu' },
            { full: 'Friday', short: 'Fri' },
            { full: 'Saturday', short: 'Sat' }
        ];
        /**
         * @var doctor slider size 
         */
        $scope.doctorSlideSize = 7;

        /**
         * @var 
         */
        moment.locale('en');
        $scope.monthYear = moment();
        $scope.todayDate = moment().format('YYYY/MM/DD');
        $scope.timezone = UtilityService.currentTimezone();
        $scope.weekDays = [];


        /**
         * @var 
         */
        $scope.fiveMinSlotes = [];
        $scope.fifteenMinSlotes = [];
        $scope.thirtyMinSlotes = [];
        $scope.fortyfiveMinSlotes = [];
        $scope.sixtyMinSlotes = [];

        /**
         * @var 
         */
        $scope.schClinic = {};
        $scope.schClinicPage = 1;
        $scope.totalSchClinicPage = 0;
        $scope.loadingSchClinic = false;

        /**
         * @var 
         */

        $scope.docListPage = 1;
        $scope.totalDocListPage = 0;
        $scope.doctorListHasSchedule = [];
        $scope.fakeDoctors = [];

        /**
         * @var selected
         */
        $scope.selectedClinic = '';
        $scope.selectedDoctor = '';
        /**
         * @var 
         */
        $scope.doctorSchedules = [];
        $scope.appointmentObjArr = [];
        $scope.doctorNotFound = false;

        /**
         * @var loaders
         */
        $scope.docListLoader = false;
        $scope.docAppotLoader = false;
        $scope.appotDetailLoader = true
        $scope.carouselLoader = true;
        $scope.carouselIf = false;

        /**
         * @var Counter 
         */
        $scope.bookedSlotCount = 0;
        $scope.pendingRequestCount = 0;
        $scope.videoCallCount = 0;
        $scope.availableSlotCount = 0;
        $scope.completeCount = 0;

        $scope.localeList = angular.copy(UtilityFactory.goldenPayLocale()); //-- 26122017
        $scope.cardTypelist = angular.copy(UtilityFactory.goldenPayCardType()); //-- 26122017
        $scope.goldenpayObj = angular.copy({
            locale: 'en',
            cardType: 'v'
        }); //-- 26122017
        /**
         * check whether a doctor is online 
         */
        $scope.isDocOnline = false;
        $scope.isInstantBooking = false;



        /**
         * @var appointment
         */
        var appointmentFormObj = {
            patient_id: '',
            doctor_id: '',
            start_time: '',
            end_time: '',
            mode: '',
            link: '',
            timezone: UtilityService.currentTimezone()
        };
        $scope.appointmentForm = angular.copy(appointmentFormObj);
        var appointmentDataObj = {
            appointment: '',
            reason: '',
            questionnaire: '',
            payment: {
                token: $scope.client_key,
                amount: $scope.amount,
                card: ''
            },
            'is_insurance': false
        };
        $scope.SelectedDoctorPaymentMode = '';
        $scope.SelectedDoctorFees = '';
        $scope.appointmentData = angular.copy(appointmentDataObj);
        $scope.reasonsOfVisitList = [];
        $scope.doctorSchSlots = []

        /**
         * @var patient dropdown load more
         */
        $scope.page = 1;
        $scope.totalPage = 0;
        $scope.loadingPatient = false;
        $scope.selectPatient = {};
        $scope.patient = [];
        $scope.groupInfo = [];
        /**
         * @var appointment details
         */
        $scope.appointments = [];
        $scope.appointmentsCount = 0;
        $scope.currentDateTime = UtilityService.currentDateTime();
        $scope.addNewSlotPermission = false;
        $scope.addNewDatePermission = false;

        /**
         * @var isIntanceAppointment 
         */
        $scope.isIntanceAppointment = false;

        $scope.clinicBookingType = 'both';

        /**
         * @var
         */
        var fakeDoctorDetails = {
            title: 'No',
            user: {
                last_name: 'Doctor',
                profile_picture: 'api/web/images/defaultUser.jpg'
            }
        }
        var fakeDoctorsLimit = [1, 2, 3, 4, 5, 6, 7];

        /**
         *
         */
        $scope.fillFakeDoctor = function () {
            angular.forEach(fakeDoctorsLimit, function (_, i) {
                var tmp = angular.copy(fakeDoctorDetails)
                $scope.doctorListHasSchedule.push(tmp);
            })
        }
        $scope.fillFakeDoctor();


        /**
         * @desc resize doctor slider 
         */
        $scope.doctorSlideResize = function () {

            var tmpDoctorSlideSize = angular.element('#re-render-btn').attr('slide-size');
            $scope.doctorSlideSize = tmpDoctorSlideSize;
            $scope.carouselLoader = true;
            $scope.carouselIf = true;

            $timeout(function () {
                $scope.carouselIf = false;
                $timeout(function () {
                    $scope.changeActiveDoctor($scope.selectedDoctor)
                }, 100)
            }, 100);

        }

        /**
         *
         */
        $scope.nextDoctor = function () {
            if ($scope.docListPage < $scope.totalDocListPage) {
                $scope.getDoctorListHasSchedule(true, $scope.currentDate, false)
            }
        }

        /**
         * @descA click to next month 
         */
        $scope.clickNextMonth = function () {
            $scope.getNextMonth(function () {
                var weekslider = angular.element("#WeekSlider");
                weekslider.trigger('destroy.owl.carousel');
                $timeout(function () {
                    initializeWeekSlider();
                }, 100);
            })
        }
        /**
         * @descA click to prev month 
         */
        $scope.clickPrevMonth = function () {
            $scope.getPrevMonth(function () {
                var weekslider = angular.element("#WeekSlider");
                weekslider.trigger('destroy.owl.carousel');
                $timeout(function () {
                    initializeWeekSlider();
                }, 100);
            })
        }

        /**
         * @descA click to next month 
         */
        $scope.clickNextWeek = function () {
            $scope.getNextDates(false, function () {
                var weekslider = angular.element("#WeekSlider");
                weekslider.trigger('destroy.owl.carousel');
                $timeout(function () {
                    initializeWeekSlider();
                }, 100);
            })
        }
        /**
         * @descA click to prev month 
         */
        $scope.clickPrevWeek = function () {
            $scope.getPrevDates(false, function () {
                var weekslider = angular.element("#WeekSlider");
                weekslider.trigger('destroy.owl.carousel');
                $timeout(function () {
                    initializeWeekSlider();
                }, 100);
            })
        }
        /**
         * format time 
         */
        $scope.formatTime = function (dateTime) {
            return UtilityService.formateTime(dateTime);
        };
        /**
         * @desc convert string to title case 
         */
        $scope.titleCase = function (str) {
            return str.replace(/\w\S*/g, function (txt) {
                return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
            });
        }
        /**
         *
         */
        $scope.changeBdayFormat = function (date) {
            var date = moment(date);
            return date.isValid() ? date.format('MM/DD/YYYY') : ' - - ';
        }

        /**
         * set schedule id
         */
        $scope.onTimeSelect = function () {
            var sch_id = angular.element('#allappointmentstarttime :selected').attr('data-sch-id');
            var duration = angular.element('#allappointmentstarttime :selected').attr('data-sch-duration');
            $scope.appointmentForm.doctor_schedule_id = sch_id;
            $scope.duration = duration;
        }

        /**
         * @desc 
         */
        $scope.onSelectCallback = function (obj, model) {
            $scope.appointmentForm.patient_id = obj.id;
            // $scope.getPatientInsurenceDetail();  
        }

        /**
         * @desc reset All Doctor schedules 
         */
        $scope.resetAllSlots = function () {
            $scope.fiveMinSlotes = [];
            $scope.fifteenMinSlotes = [];
            $scope.thirtyMinSlotes = [];
            $scope.fortyfiveMinSlotes = [];
            $scope.sixtyMinSlotes = [];

        }

        /**
         * @desc used to show add new appointment button 
         */
        $scope.checkAddNewSlotPermission = function () {

            /**
             * - serch avail slot of doctor 
             */
            var doctorSchedules = getDocAvailSlots();

            $scope.addNewSlotPermission = (doctorSchedules.length > 0) ? true : false;

        }

        /**
         * @check current date 
         */
        $scope.checkCurrentDatePermission = function () {
            /**
             * -date should be present and future 
             */
            var current = moment(UtilityService.changeDateToDBFormat($scope.currentDate) + ' 00:00:00').format();
            var today = moment(UtilityService.changeDateToDBFormat($scope.todayDate) + ' 00:00:00').format();
            $scope.addNewDatePermission = (current >= today) ? true : false;
        }


        /**
         * @descA get scheduler clinics
         * first clinic will be selected 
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

                var param = {
                    page: $scope.schClinicPage,
                    page_size: page_size || 30,
                    search: searchKeyword,
                    is_favorite: true
                }
                $scope.loadingSchClinic = true;
                $timeout(function () {
                    Service.httpGet('/clinic-admin/get-sch-clinic-list', param, function (response) {
                        if ($select) {
                            $scope.disableSelectLoader($select);
                        }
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
         * @desc on Day select
         */
        $scope.onDaySelect = function (date, day) {
            if (!$scope.docListLoader) {
                $scope.carouselLoader = true;
                $scope.carouselIf = true;

                $scope.getDoctorListHasSchedule(false, date, day, function () {
                    if ($scope.doctorListHasSchedule.length > 0) {
                        $scope.selectedDoctor = $scope.doctorListHasSchedule[0].id
                        $timeout(function () {
                            $scope.changeActiveDoctor($scope.selectedDoctor)
                        }, 100)
                        $scope.callDoctorAppointmentSchedule();
                    }
                });
                $timeout(function () {
                    $scope.carouselIf = false;
                }, 100)

            }
        }

        /**
         * @desc on doctor select 
         */
        $scope.onDoctorSelect = function (doctor_id, is_doc_online) {
            $scope.selectedDoctor = doctor_id;
            if (is_doc_online !== undefined) {
                $scope.isDocOnline = (is_doc_online === 1) ? true : false;
            } else {
                $scope.isDocOnline = false;
            }
            $scope.callDoctorAppointmentSchedule();
        }

        /**
         * 
         */
        $scope.changeActiveDoctor = function (doctor_id) {
            angular.element('.doctor-active').removeClass('active');
            angular.element('#doc-item-' + doctor_id).addClass('active');
        }

        /**
         * On carousel init 
         */
        $scope.onInit = function () {
            $timeout(function () {
                $scope.carouselLoader = false;
            }, 1000)
        }

        /**
         * @desc on clinic select
         */
        $scope.onSchClinicSelect = function (obj, model) {
            $scope.carouselLoader = true;
            $scope.carouselIf = true;
            $scope.selectedClinic = obj.id;
            $scope.clinicBookingType = obj.booking_type;
            $scope.getDoctorListHasSchedule(false, $scope.currentDate, false, function () {
                if ($scope.doctorListHasSchedule.length > 0) {
                    $scope.selectedDoctor = $scope.doctorListHasSchedule[0].id;
                    $timeout(function () {
                        $scope.changeActiveDoctor($scope.selectedDoctor)
                    }, 100)
                    $scope.callDoctorAppointmentSchedule();
                }
            });
            $timeout(function () {
                $scope.carouselIf = false;
            }, 100)
        }


        /**
         * @descA get scheduler clinics
         * first clinic will be selected 
         */
        $scope.getDoctorListHasSchedule = function ($event, date, day, callback) {

            if (!$event) {
                date = date || moment().format('YYYY/MM/DD');
                $scope.currentDate = date;
                $scope.selectedDate = (date) ? UtilityService.changeDateToFormate(date) : UtilityService.changeDateToFormate();

                if (day) {
                    angular.forEach($scope.weekDays, function (item) {
                        angular.element('#selectedDate_' + item.name).removeClass('active');
                    });
                    angular.element('#selectedDate_' + day).addClass('active');
                }


                $scope.docListPage = 1;
                $scope.doctorListHasSchedule = [];
                $scope.fillFakeDoctor();
            } else {
                $scope.docListPage++;
            }

            var clinic_id = ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') ? $scope.selectedClinic : '';
            var param = {
                page: $scope.docListPage,
                page_size: 8,
                date: date,
                clinic_id: clinic_id,
                timezone: $scope.timezone
            }
            $scope.docListLoader = true;
            Service.httpGet('/clinic/doctor-list-has-schedule', param, function (response) {
                if (response.success) {
                    if (response.data.items.length > 0) {

                        if (!$event) {
                            angular.forEach(fakeDoctorsLimit, function () {
                                $scope.doctorListHasSchedule.pop()
                            })
                        }

                        angular.forEach(response.data.items, function (obj) {
                            obj.callback = function () {
                                $scope.onDoctorSelect(this.id, this.is_online);
                                $scope.changeActiveDoctor(this.id)
                            };
                            $scope.doctorListHasSchedule.push(obj)
                        })
                        $scope.totalDocListPage = response.data._meta.pageCount;

                        /**
                         * fill rest fake doctor
                         */
                        if (!$event) {
                            var total = response.data.items.length;
                            if (total < 7) {
                                var restFakeDoc = 7 - total;
                                restFakeDoc = Array.apply(null, Array(restFakeDoc)).map(function (_, i) {
                                    return i + 1;
                                });
                                angular.forEach(restFakeDoc, function (obj) {
                                    var tmp = angular.copy(fakeDoctorDetails)
                                    $scope.doctorListHasSchedule.push(tmp);
                                })
                            }
                        }

                    }

                    if (callback) {
                        callback();
                    }

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.docListLoader = false;
            }, function (error) {
                UtilityService.showToast('error', error);
            });


        }


        /**
         * @desc fetch doctor list who has schedule 
         */
        /*$scope.getDoctorListHasSchedule2 = function (date, day, callback) {
         $scope.selectedDoctor = ''
         $scope.setCounterZero()
         $scope.resetAllSlots();
         
         date = date || moment().format('YYYY/MM/DD');
         $scope.currentDate = date; 
         $scope.selectedDate = (date) ? UtilityService.changeDateToFormate(date) : UtilityService.changeDateToFormate();
         
         if (day) {
         angular.forEach($scope.weekDays, function (item) {
         angular.element('#selectedDate_' + item.name).removeClass('active');
         });
         angular.element('#selectedDate_' + day).addClass('active');
         }
         
         $scope.docListLoader = true;
         var clinic_id = ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') ? $scope.selectedClinic : '';
         
         var params = {
         date: date,
         clinic_id: clinic_id,
         timezone: $scope.timezone
         }
         Service.httpGet('/clinic/doctor-list-has-schedule', params , function (response) {
         if (response.success) {
         
         //                    $scope.doctorNotFound = response.data.items.length>0 ?false:true;
         if(response.data.items.length > 7){
         $scope.doctorNotFound = false;
         }else{
         $scope.doctorNotFound = true;
         }
         
         $scope.doctorListHasSchedule = response.data.items;
         
         var total = response.data.items.length;
         if (total < 7) {
         $scope.fakeDoctors = 7 - total;
         $scope.fakeDoctors = Array.apply(null, Array($scope.fakeDoctors)).map(function (_, i) {
         return i + 1;
         });
         }
         
         var doctorSlider = angular.element("#DoctorSlider");
         doctorSlider.trigger('destroy.owl.carousel');
         $timeout(function () {
         initializeDoctorSlider(); 
         }, 100);
         if(callback){
         callback();
         }
         
         } else {
         UtilityService.showToast('error', Message.getErrorMessage('api_error'));
         }
         $scope.docListLoader = false;
         }, function (error) {
         $scope.docListLoader = false;
         UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
         });
         };*/



        /**
         *
         */
        $scope.callDoctorAppointmentSchedule = function () {

            $scope.checkCurrentDatePermission();
            $scope.checkAddNewSlotPermission();
            $scope.setCounterZero();
            $scope.resetAllSlots();
            var params = {
                date: $scope.currentDate,
                clinic_id: $scope.selectedClinic,
                timezone: $scope.timezone,
                doctor_id: $scope.selectedDoctor
            }

            $scope.doctorAppointmentSchedule(params, function () {
                $scope.checkAddNewSlotPermission();
                $scope.appointmentSlote();

            });
        }
        /**
         * @desc fetch doctor schedule 
         */
        $scope.doctorAppointmentSchedule = function (params, callback) {

            $scope.docAppotLoader = true;
            Service.httpPost('/clinic/doctor-appointment-schedule', params, function (response) {
                if (response.success) {
                    $scope.doctorSchedules = response.data.schedule;
                    if (callback) {
                        callback();
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.docAppotLoader = false;
            }, function (error) {
                $scope.docAppotLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }

        /**
         * @desc get week's days
         */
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
        /**
         * @called to initialize weekDays
         */
        $scope.getWeekDays();

        // Go to the next items
        $scope.getNextDates = function (date, callback) {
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

            if (callback) {
                callback()
            }
        };
        // Go to the prev items
        $scope.getPrevDates = function (date, callback) {
            if (date) {
                var firstDate = moment(date).add(1, 'days').format('YYYY/MM/DD');
            } else {
                var firstDate = $scope.weekDays[0].date;
            }
            $scope.weekDays = [];
            var ndx = 7;
            var names = ['SUNDAY', 'MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY'];
            angular.forEach(names, function (val, key) {
                var daysNumber = moment(firstDate).subtract(ndx, 'days').day();
                var date = moment(firstDate).subtract(ndx, 'days').format('YYYY/MM/DD');
                var changedDateFormat = moment(firstDate).subtract(ndx, 'days').format('MM/DD/YYYY');
                this.push({
                    name: names[daysNumber],
                    date: date,
                    changedDateFormat: changedDateFormat
                });
                ndx--;
            }, $scope.weekDays);
            $scope.monthYear = moment($scope.weekDays[6].date);

            if (callback) {
                callback();
            }
        };

        // Go to the next month
        $scope.getNextMonth = function (callback) {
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
                    $scope.getDoctorListHasSchedule(false, false, false, function () {
                        if ($scope.doctorListHasSchedule.length > 0) {
                            $scope.selectedDoctor = $scope.doctorListHasSchedule[0].id
                            $timeout(function () {
                                $scope.changeActiveDoctor($scope.selectedDoctor)
                            }, 100)
                            $scope.callDoctorAppointmentSchedule();
                        }
                    });
                }, 2000);
            }

            if (callback) {
                callback()
            }

        };

        // Go to the prev month
        $scope.getPrevMonth = function (callback) {
            var mYear = $scope.monthYear;
            mYear = moment(mYear, 'YYYY/MM/DD').subtract(1, 'months');
            //if(mYear.format('MMMM') !== moment().format('MMMM')){
            mYear = mYear.startOf('month');
            //}else{
            //mYear = moment();
            //}
            mYear = mYear.endOf('isoWeek');
            $scope.getPrevDates(mYear);
            var selectedMonth = moment($scope.monthYear).format('YYYY/MM');
            var currentMonth = moment($scope.todayDate).format('YYYY/MM');
            if (selectedMonth == currentMonth) {
                $timeout(function () {
                    $scope.getDoctorListHasSchedule(false, false, false, function () {
                        if ($scope.doctorListHasSchedule.length > 0) {
                            $scope.selectedDoctor = $scope.doctorListHasSchedule[0].id
                            $timeout(function () {
                                $scope.changeActiveDoctor($scope.selectedDoctor)
                            }, 100)
                            $scope.callDoctorAppointmentSchedule();
                        }
                    });
                }, 2000);
            }

            if (callback) {
                callback()
            }
        };


        $scope.appointmentSlote = function () {
            $scope.fiveMinSlotes = [];
            $scope.fifteenMinSlotes = [];
            $scope.thirtyMinSlotes = [];
            $scope.fortyfiveMinSlotes = [];
            $scope.sixtyMinSlotes = [];

            $scope.fiveMinBookedAppntmnts = [];
            $scope.fifteenMinBookedAppntmnts = [];
            $scope.thirtyMinBookedAppntmnts = [];
            $scope.fortyfiveMinBookedAppntmnts = [];
            $scope.sixtyMinBookedAppntmnts = [];


            var fiveMinData = UtilityService.filterData($scope.doctorSchedules, 'duration', 5);
            var fifteenMinData = UtilityService.filterData($scope.doctorSchedules, 'duration', 15);
            var thirtyMinData = UtilityService.filterData($scope.doctorSchedules, 'duration', 30);
            var fortyfiveMinData = UtilityService.filterData($scope.doctorSchedules, 'duration', 45);
            var sixtyMinData = UtilityService.filterData($scope.doctorSchedules, 'duration', 60);


            angular.forEach(fiveMinData, function (data) {
                angular.element.merge($scope.fiveMinBookedAppntmnts, data.appointment.detail);
            });
            angular.forEach(fifteenMinData, function (data) {
                angular.element.merge($scope.fifteenMinBookedAppntmnts, data.appointment.detail);
            });
            angular.forEach(thirtyMinData, function (data) {
                angular.element.merge($scope.thirtyMinBookedAppntmnts, data.appointment.detail);
            });
            angular.forEach(fortyfiveMinData, function (data) {
                angular.element.merge($scope.fortyfiveMinBookedAppntmnts, data.appointment.detail);
            });
            angular.forEach(sixtyMinData, function (data) {
                angular.element.merge($scope.sixtyMinBookedAppntmnts, data.appointment.detail);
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
            } else {
                /**
                 * - setCounter 
                 */
                $scope.setCounter();
                /**
                 * - check permission for add new appointment
                 */
                $scope.checkAddNewSlotPermission();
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
                var appointment = result.appointment;
                $scope.appointmentObjArr.push({
                    times: [],
                    doctor_schedule_id: result.id
                });
                $scope.removeLastTimeSlote(interval);
                var selectedDate = UtilityService.changeDateToDBFormat($scope.currentDate);
                selectedDate = selectedDate + ' ' + starttime;

                var checkFiveMinSlotExist = UtilityService.filterData($scope.fiveMinSlotes, 'start_time', selectedDate),
                    checkFifteenMinSlotExist = UtilityService.filterData($scope.fifteenMinSlotes, 'start_time', selectedDate),
                    checkThirtyMinSlotExist = UtilityService.filterData($scope.thirtyMinSlotes, 'start_time', selectedDate),
                    checkFortyFiveMinSlotExist = UtilityService.filterData($scope.fortyfiveMinSlotes, 'start_time', selectedDate),
                    checkSixtyMinSlotExist = UtilityService.filterData($scope.sixtyMinSlotes, 'start_time', selectedDate);

                var newtime = moment(UtilityService.changeDateToDBFormat($scope.currentDate) + ' ' + starttime).format();
                var currtime = moment().format();
                if (newtime > currtime) {
                    if (interval === 5 && !checkFiveMinSlotExist.length) {
                        $scope.fiveMinSlotes.push({
                            slot: starttime,
                            doctor_schedule_id: result.id,
                            is_time_passed: false,
                            appointment: $scope.checkAppointmentStatus(starttime, 5),
                            duration: result.duration
                        });

                    }
                    if (interval === 15 && !checkFifteenMinSlotExist.length) {
                        $scope.fifteenMinSlotes.push({
                            slot: starttime,
                            doctor_schedule_id: result.id,
                            is_time_passed: false,
                            appointment: $scope.checkAppointmentStatus(starttime, 15),
                            duration: result.duration
                        });

                    }
                    if (interval === 30 && !checkThirtyMinSlotExist.length) {
                        $scope.thirtyMinSlotes.push({
                            slot: starttime,
                            doctor_schedule_id: result.id,
                            is_time_passed: false,
                            appointment: $scope.checkAppointmentStatus(starttime, 30),
                            duration: result.duration
                        });
                    }
                    if (interval === 45 && !checkFortyFiveMinSlotExist.length) {
                        $scope.fortyfiveMinSlotes.push({
                            slot: starttime,
                            doctor_schedule_id: result.id,
                            is_time_passed: false,
                            appointment: $scope.checkAppointmentStatus(starttime, 45),
                            duration: result.duration
                        });
                    }
                    if (interval === 60 && !checkSixtyMinSlotExist.length) {
                        $scope.sixtyMinSlotes.push({
                            slot: starttime,
                            doctor_schedule_id: result.id,
                            is_time_passed: false,
                            appointment: $scope.checkAppointmentStatus(starttime, 60),
                            duration: result.duration
                        });
                    }
                } else {
                    if (interval === 5 && !checkFiveMinSlotExist.length) {
                        $scope.fiveMinSlotes.push({
                            slot: starttime,
                            doctor_schedule_id: result.id,
                            is_time_passed: true,
                            appointment: $scope.checkAppointmentStatus(starttime, 5),
                            duration: result.duration
                        });

                    }
                    if (interval === 15 && !checkFifteenMinSlotExist.length) {
                        $scope.fifteenMinSlotes.push({
                            slot: starttime,
                            doctor_schedule_id: result.id,
                            is_time_passed: true,
                            appointment: $scope.checkAppointmentStatus(starttime, 15),
                            duration: result.duration
                        });

                    }
                    if (interval === 30 && !checkThirtyMinSlotExist.length) {
                        $scope.thirtyMinSlotes.push({
                            slot: starttime,
                            doctor_schedule_id: result.id,
                            is_time_passed: true,
                            appointment: $scope.checkAppointmentStatus(starttime, 30),
                            duration: result.duration
                        });
                    }
                    if (interval === 45 && !checkFortyFiveMinSlotExist.length) {
                        $scope.fortyfiveMinSlotes.push({
                            slot: starttime,
                            doctor_schedule_id: result.id,
                            is_time_passed: true,
                            appointment: $scope.checkAppointmentStatus(starttime, 45),
                            duration: result.duration
                        });
                    }
                    if (interval === 60 && !checkSixtyMinSlotExist.length) {
                        $scope.sixtyMinSlotes.push({
                            slot: starttime,
                            doctor_schedule_id: result.id,
                            is_time_passed: true,
                            appointment: $scope.checkAppointmentStatus(starttime, 60),
                            duration: result.duration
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

                    var newtime = moment(UtilityService.changeDateToDBFormat($scope.currentDate) + ' ' + starttime).format();
                    var currtime = moment().format();
                    if (newtime > currtime) {
                        if (interval === 5) {
                            $scope.fiveMinSlotes.push({
                                slot: starttime,
                                doctor_schedule_id: result.id,
                                is_time_passed: false,
                                appointment: $scope.checkAppointmentStatus(starttime, 5),
                                duration: result.duration
                            });
                        }
                        if (interval === 15) {
                            $scope.fifteenMinSlotes.push({
                                slot: starttime,
                                doctor_schedule_id: result.id,
                                is_time_passed: false,
                                appointment: $scope.checkAppointmentStatus(starttime, 15),
                                duration: result.duration
                            });
                        }
                        if (interval === 30) {
                            $scope.thirtyMinSlotes.push({
                                slot: starttime,
                                doctor_schedule_id: result.id,
                                is_time_passed: false,
                                appointment: $scope.checkAppointmentStatus(starttime, 30),
                                duration: result.duration
                            });
                        }
                        if (interval === 45) {
                            $scope.fortyfiveMinSlotes.push({
                                slot: starttime,
                                doctor_schedule_id: result.id,
                                is_time_passed: false,
                                appointment: $scope.checkAppointmentStatus(starttime, 45),
                                duration: result.duration
                            });
                        }
                        if (interval === 60) {
                            $scope.sixtyMinSlotes.push({
                                slot: starttime,
                                doctor_schedule_id: result.id,
                                is_time_passed: false,
                                appointment: $scope.checkAppointmentStatus(starttime, 60),
                                duration: result.duration
                            });
                        }
                    } else {
                        if (interval === 5) {
                            $scope.fiveMinSlotes.push({
                                slot: starttime,
                                doctor_schedule_id: result.id,
                                is_time_passed: true,
                                appointment: $scope.checkAppointmentStatus(starttime, 5),
                                duration: result.duration
                            });
                        }
                        if (interval === 15) {
                            $scope.fifteenMinSlotes.push({
                                slot: starttime,
                                doctor_schedule_id: result.id,
                                is_time_passed: true,
                                appointment: $scope.checkAppointmentStatus(starttime, 15),
                                duration: result.duration
                            });
                        }
                        if (interval === 30) {
                            $scope.thirtyMinSlotes.push({
                                slot: starttime,
                                doctor_schedule_id: result.id,
                                is_time_passed: true,
                                appointment: $scope.checkAppointmentStatus(starttime, 30),
                                duration: result.duration
                            });
                        }
                        if (interval === 45) {
                            $scope.fortyfiveMinSlotes.push({
                                slot: starttime,
                                doctor_schedule_id: result.id,
                                is_time_passed: true,
                                appointment: $scope.checkAppointmentStatus(starttime, 45),
                                duration: result.duration
                            });
                        }
                        if (interval === 60) {
                            $scope.sixtyMinSlotes.push({
                                slot: starttime,
                                doctor_schedule_id: result.id,
                                is_time_passed: true,
                                appointment: $scope.checkAppointmentStatus(starttime, 60),
                                duration: result.duration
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
         * Check Appointment booked 
         */
        $scope.checkAppointmentStatus = function (slot, duration) {
            var selectedDate = UtilityService.changeDateToDBFormat($scope.currentDate),
                dateTimeSlot = selectedDate + ' ' + slot;

            var slotClass = { class: '', appointment_id: '' };
            if (duration === 5) {
                var check = UtilityService.filterData($scope.fiveMinBookedAppntmnts, 'start_time', dateTimeSlot);
                slotClass = selectSlotClass(check);
            } else if (duration === 15) {
                var check = UtilityService.filterData($scope.fifteenMinBookedAppntmnts, 'start_time', dateTimeSlot);
                slotClass = selectSlotClass(check);
            } else if (duration === 30) {
                var check = UtilityService.filterData($scope.thirtyMinBookedAppntmnts, 'start_time', dateTimeSlot);
                slotClass = selectSlotClass(check);
            } else if (duration === 45) {
                var check = UtilityService.filterData($scope.fortyfiveMinBookedAppntmnts, 'start_time', dateTimeSlot);
                slotClass = selectSlotClass(check);
            } else if (duration === 60) {
                var check = UtilityService.filterData($scope.sixtyMinBookedAppntmnts, 'start_time', dateTimeSlot);
                slotClass = selectSlotClass(check);
            }
            return slotClass;
        };

        /**
         * @desc choose class for slots
         */
        var selectSlotClass = function (data) {
            var slotClass = { class: '', appointment_id: '' };
            if (data.length > 0) {
                slotClass.appointment_id = data[0].id;
                switch (data[0].status) {
                    case 'pending':
                        slotClass.class = 'newrequest';
                        break;
                    case 'accept':
                        slotClass.class = 'booked';
                        break;
                    case 'entered':
                        slotClass.class = 'videocall';
                        break;
                    case 'completed':
                        slotClass.class = 'completed';
                        break;
                }
            }
            return slotClass;
        }
        /**
         * @desc set counter 0
         */
        $scope.setCounterZero = function () {
            $scope.bookedSlotCount = 0;
            $scope.pendingRequestCount = 0;
            $scope.videoCallCount = 0;
            $scope.availableSlotCount = 0;
            $scope.completeCount = 0;
        }

        /**
         * @desc 
         */
        $scope.setCounter = function () {
            angular.forEach($scope.fiveMinSlotes, function (obj) {
                if (obj.appointment.class == 'newrequest') {
                    $scope.pendingRequestCount++;
                } else if (obj.appointment.class == 'booked') {
                    $scope.bookedSlotCount++;
                } else if (obj.appointment.class == 'videocall') {
                    $scope.videoCallCount++;
                } else if (obj.appointment.class == 'completed') {
                    $scope.completeCount++
                } else {
                    $scope.availableSlotCount++;
                }
            });

            angular.forEach($scope.fifteenMinSlotes, function (obj) {
                if (obj.appointment.class == 'newrequest') {
                    $scope.pendingRequestCount++;
                } else if (obj.appointment.class == 'booked') {
                    $scope.bookedSlotCount++;
                } else if (obj.appointment.class == 'videocall') {
                    $scope.videoCallCount++;
                } else if (obj.appointment.class == 'completed') {
                    $scope.completeCount++
                } else {
                    $scope.availableSlotCount++;
                }
            });

            angular.forEach($scope.thirtyMinSlotes, function (obj) {
                if (obj.appointment.class == 'newrequest') {
                    $scope.pendingRequestCount++;
                } else if (obj.appointment.class == 'booked') {
                    $scope.bookedSlotCount++;
                } else if (obj.appointment.class == 'videocall') {
                    $scope.videoCallCount++;
                } else if (obj.appointment.class == 'completed') {
                    $scope.completeCount++
                } else {
                    $scope.availableSlotCount++;
                }
            });

            angular.forEach($scope.fortyfiveMinSlotes, function (obj) {
                if (obj.appointment.class == 'newrequest') {
                    $scope.pendingRequestCount++;
                } else if (obj.appointment.class == 'booked') {
                    $scope.bookedSlotCount++;
                } else if (obj.appointment.class == 'videocall') {
                    $scope.videoCallCount++;
                } else if (obj.appointment.class == 'completed') {
                    $scope.completeCount++
                } else {
                    $scope.availableSlotCount++;
                }
            });

            angular.forEach($scope.sixtyMinSlotes, function (obj) {
                if (obj.appointment.class == 'newrequest') {
                    $scope.pendingRequestCount++;
                } else if (obj.appointment.class == 'booked') {
                    $scope.bookedSlotCount++;
                } else if (obj.appointment.class == 'videocall') {
                    $scope.videoCallCount++;
                } else if (obj.appointment.class == 'completed') {
                    $scope.completeCount++
                } else {
                    $scope.availableSlotCount++;
                }
            });
        }

        /**
         * @desc 
         */
        $scope.setDoctorSchSlots = function (callback) {
            $scope.doctorSchSlots = getDocAvailSlots();
            if (callback) {
                callback()
            }
        }

        /**
         * @desc get available slots of doctor
         */
        var getDocAvailSlots = function () {
            var doctorSchSlots = [];

            /**
             * - checking class for available slot 
             */
            angular.forEach($scope.fiveMinSlotes, function (obj) {
                if (!obj.is_time_passed && obj.appointment.appointment_id == '') {
                    doctorSchSlots.push(obj);
                }
            });

            angular.forEach($scope.fifteenMinSlotes, function (obj) {
                if (!obj.is_time_passed && obj.appointment.appointment_id == '') {
                    doctorSchSlots.push(obj);
                }
            });

            angular.forEach($scope.thirtyMinSlotes, function (obj) {
                if (!obj.is_time_passed && obj.appointment.appointment_id == '') {
                    doctorSchSlots.push(obj);
                }
            });

            angular.forEach($scope.fortyfiveMinSlotes, function (obj) {
                if (!obj.is_time_passed && obj.appointment.appointment_id == '') {
                    doctorSchSlots.push(obj);
                }
            });

            angular.forEach($scope.sixtyMinSlotes, function (obj) {
                if (!obj.is_time_passed && obj.appointment.appointment_id == '') {
                    doctorSchSlots.push(obj);
                }
            });

            return doctorSchSlots;
        }

        /**
         * @desc find doctor details from existing doctorListHasSchedule  
         */
        var getDoctorDetails = function (doctor_id) {
            var detail = $scope.doctorListHasSchedule.find(function (obj) {
                return obj.id == doctor_id;
            });
            return detail;
        }

        /**
         * @desc add new appointment | display appointment form     
         */
        $scope.addNewAppointment = function (isInstantBooking) {
            $scope.cardForm = angular.copy($scope.cardObj);
            $scope.apptForm.$setPristine();
            $scope.apptForm.$setUntouched();
            $scope.isInstantBooking = (isInstantBooking) ? true : false;

            var doctorDetails = getDoctorDetails($scope.selectedDoctor);
            if (doctorDetails) {
                $scope.appointmentForm = angular.copy(appointmentFormObj);
                $scope.appointmentForm.doctor_id = $scope.selectedDoctor;
                $scope.doctorAcceptInsurance = doctorDetails.is_insurance_accept;
                $scope.paymentMode = doctorDetails.mode;
                $scope.appoitmentModeString = doctorDetails.mode_of_appointment.split(',');
                $scope.appoitmentModeClinic = ($scope.appoitmentModeString.indexOf('clinic') !== -1) ? 'clinic' : '';
                $scope.appoitmentModeVideo = ($scope.appoitmentModeString.indexOf('video') !== -1) ? 'video' : '';
                $scope.appoitmentModePhone = ($scope.appoitmentModeString.indexOf('phone') !== -1) ? 'phone' : '';
                $scope.reason = '';
                $scope.fees = '';
                $scope.fees = doctorDetails.fees;
                $scope.SelectedDoctorPaymentMode = doctorDetails.payment_mode;
                $scope.SelectedDoctorFees = doctorDetails.user.fees;
                if (!$scope.fees) {
                    $scope.fees = $rootScope.user.fees;
                }
                $scope.setDoctorSchSlots(function () {
                    $timeout(function () {
                        $('.selectpicker, select[selectpicker]').selectpicker('refresh');
                        $scope.getReasonsOfVisitList($scope.appointmentForm.doctor_id);
                    }, 1000);
                });
                $scope.selectPatient.selected = undefined;
                $scope.patient = [];
                angular.element('#addNewAppoinment').modal('show');
            }
        }


        /**
         * @desc patient dropdown load more 
         */
        $scope.getpatientName = function ($select, $event) {
            var clinic_id = $scope.selectedClinic;
            if ($select.open && clinic_id) {
                $scope.enableSelectLoader($select);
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
                var param = {
                    page: $scope.page,
                    page_size: 30,
                    clinic_id: clinic_id,
                    search: searchKeyword,
                    orderbylname: 1,
                    status: 'active',
                    expand: 'user'
                }

                $scope.loadingPatient = true;
                $timeout(function () {
                    Service.httpGet('/patient', param, function (response) {
                        $scope.disableSelectLoader($select);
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
                        $scope.disableSelectLoader($select);
                        UtilityService.showToast('error', error);
                    });
                }, 10);
            }
        };

        /**
         * @desc fetch resaon of visit 
         */
        $scope.getReasonsOfVisitList = function (doctorID) {
            Service.httpGet('/doctor/' + doctorID + '/reason-of-visit', {}, function (response) {
                if (response.success) {
                    $scope.reasonsOfVisitList = [];
                    if (response.data.length > 0) {
                        $scope.reasonsOfVisitList = response.data;
                        $timeout(function () {
                            $('.selectpicker, select[selectpicker]').selectpicker('refresh');
                        }, 100);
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

        $scope.insurenceDetail = {};
        $scope.doctorAcceptInsurance = '';
        $scope.paymentMethod = 'stripe';
        $scope.clinicfees = '';
        $scope.cardYears = UtilityFactory.cardYears();
        $scope.paymentKey = '';
        $scope.term = { accept_terms_condition: false };
        $scope.cardObj = angular.copy({
            card_number: '',
            month: '',
            year: '',
            card_name: '',
            cvv_number: ''
        });
        $scope.cardForm = angular.copy($scope.cardObj);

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
            if ($scope.apptForm.$valid) {
                angular.element("#addNewAppoinment").modal('hide');
                $timeout(function () {
                    angular.element("#paymentProcessModal").modal('show');
                }, 1000);
               
                $scope.getClinicInfo();
                $scope.patientGroupDetail();
                $scope.getPatientInsurenceDetail();
                $scope.checkClinicPaymentMethod();
                if ($scope.doctorAcceptInsurance == 1) {
                    $scope.isDoctorAcceptInsurance = true;
                } else {
                    $scope.isDoctorAcceptInsurance = false;
                }

                if ($scope.paymentMethod == 'goldenpay') {
                    $scope.goldenPayStatus = true;
                }
                if ($scope.paymentMethod == 'flutterwave') {
                    $scope.flutterwavePayStatus = true;
                }
                // setTimeout(function () {
                //     $('.select-picker').selectpicker();
                // }, 2000);
            }
        }

        $scope.patientGroupDetail = function () {
            Service.httpGet('/group/patient-group-detail', { 'patient_id': $scope.appointmentForm.patient_id }, function (response) {
                if (response.success) {
                    $scope.groupInfo = response.data;
                }
            }, function (error) {

            });
        };

        $scope.getClinicInfo = function () {
            Service.httpGet('/clinic/clinic-fees', $scope.selectedClinic, function (response) {
                if (response.success) {
                    $scope.clinicfees = response.data.fees;

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.getPatientInsurenceDetail = function () {
            $scope.insurenceDetail = [];
            Service.httpGet('/patient/' + $scope.appointmentForm.patient_id + '/insurence-detail', {}, function (response) {
                if (response.success) {
                    $scope.insurenceDetail = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.checkClinicPaymentMethod = function () {
            Service.httpGet('/clinic/clinic-payment-method', $scope.selectedClinic, function (response) {
                if (response.success) {                    
                    $scope.paymentMethod = response.data.payment_gateway;
                    if ($scope.paymentMethod == 'goldenpay') {
                        $scope.goldenPayStatus = true;
                    }
                    if ($scope.paymentMethod == 'flutterwave') {
                        $scope.flutterwavePayStatus = true;
                    }
                    $scope.paymentKey = response.data.setting;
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
                            $scope.appointmentAmount = (($scope.SelectedDoctorFees) ? $scope.SelectedDoctorFees : (($scope.clinicfees) ? $scope.clinicfees : 0));
                        }
                    }

                    if (($scope.SelectedDoctorPaymentMode === 'free' && ($scope.groupInfo.copay == undefined || $scope.groupInfo.copay == 0)) || !$scope.appointmentAmount) {
                        if (!$scope.term.accept_terms_condition) {
                            Service.bootboxAlert('accept_terms_condition');
                            return false;
                        }

                        $scope.appointmentData.questionnaire = $scope.qestionnaireForm;
                        $scope.submitAppointments();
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
                            } else if ($scope.paymentMethod == 'flutterwave') {
                                $scope.doFlutterwavePayment();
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
                                                $scope.appointmentData.questionnaire = $scope.qestionnaireForm;
                                                $scope.appointmentData.payment.token = data.id;
                                                $scope.appointmentData.payment.amount = $scope.appointmentAmount;
                                                $scope.submitAppointments();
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
            $scope.appointmentData.questionnaire = $scope.qestionnaireForm;
            $scope.appointmentData.payment.token = '';
            $scope.appointmentData.payment.amount = $scope.appointmentAmount;
            $scope.appointmentData.payment.card = $scope.cardForm;
            $scope.appointmentData.payment.locale = $scope.goldenpayObj.locale;
            $scope.appointmentData.payment.cardtype = $scope.goldenpayObj.cardType;
            $scope.submitAppointments();
        }

        $scope.doAuthorizedPayment = function () {
            $scope.appointmentData.questionnaire = $scope.qestionnaireForm;
            $scope.appointmentData.payment.token = '';
            $scope.appointmentData.payment.amount = $scope.appointmentAmount;
            $scope.appointmentData.payment.card = $scope.cardForm;
            $scope.submitAppointments();
        }

        $scope.doSingularPayment = function () {
            $scope.appointmentData.questionnaire = $scope.qestionnaireForm;
            $scope.appointmentData.payment.token = '';
            $scope.appointmentData.payment.amount = $scope.appointmentAmount;
            $scope.appointmentData.payment.card = $scope.cardForm;
            $scope.submitAppointments();
        }
        $scope.doFlutterwavePayment = function () {
            $scope.appointmentData.questionnaire = $scope.qestionnaireForm;
            $scope.appointmentData.payment.token = '';
            $scope.appointmentData.payment.amount = $scope.appointmentAmount;
            $scope.appointmentData.payment.card = $scope.cardForm;
            $scope.submitAppointments();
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
            Service.httpPost('/appointment/verify-insurance', { doctor_id: $scope.appointmentForm.doctor_id, patient_id: $scope.appointmentForm.patient_id }, function (response) {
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





        /*
         * Submit Appointments Detauil
         */
        $scope.submitAppointments = function () {

            if ($scope.apptForm.$valid) {
                $scope.appointmentForm.date = UtilityService.changeDateToDBFormat($scope.currentDate);
                $scope.appointmentForm.start_time_old = $scope.appointmentForm.start;
                if ($scope.isInstantBooking) {
                    $scope.appointmentForm.start_time = UtilityService.currentDateTime();
                    $scope.appointmentForm.date_time = UtilityService.currentDateTime();
                } else {
                    $scope.appointmentForm.start_time = $scope.appointmentForm.date + ' ' + $scope.appointmentForm.start;
                }

                var intervel = '15';
                if ($scope.duration) {
                    intervel = $scope.duration;
                }
                var startTime = moment('2015-02-17 ' + $scope.appointmentForm.start_time_old);
                var currentTime = moment('2015-02-17 ' + moment().format("HH:mm:ss"));

                var CompairStartTime = moment($scope.appointmentForm.start_time).format("YYYY-MM-DD HH:mm:ss");
                var CompairCurrentTime = moment().format("YYYY-MM-DD HH:mm:ss");

                if (CompairStartTime < CompairCurrentTime) {
                    UtilityService.showToast('error', Message.getErrorMessage('invalid_booking_time'));
                    return false;
                }

                startTime.add(intervel, 'minutes');

                var lastTime = startTime.format('HH:mm:ss');
                if (lastTime == "00:00:00") {
                    lastTime = '23:59:00';
                }
                $scope.appointmentForm.end_time = $scope.appointmentForm.date + ' ' + lastTime;

                // if ($scope.paymentMode == 'free' || $scope.fees == 0 || $scope.fees == undefined || $scope.fees == '' || $scope.fees == null || $rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin' || $rootScope.userRole === 'clinic') {

                $scope.confirmPayBtn = true;
                $scope.appointmentData.appointment = $scope.appointmentForm;
                if ($scope.reason == 'Other') {
                    $scope.reason = ($scope.otherReasonOfVisit) ? $scope.otherReasonOfVisit : 'other';
                }
                $scope.appointmentData.reason = $scope.reason;
                $scope.payNow();
                // } 
                /*else {
                 if ($scope.doctorAcceptInsurance == 1) {
                 $scope.isDoctorAcceptInsurance = true;
                 } else {
                 $scope.isDoctorAcceptInsurance = false;
                 }
                 angular.element('#addappoinment').modal('hide');
                 angular.element('#addAllScheduleAppoinment').modal('hide');
                 angular.element('#showpaynemt').click();
                 }*/
            }
        };

        /*
         * Submit Appointment
         */
        $scope.payNow = function () {
            var url = '/appointment';
            if ($scope.isInstantBooking) {
                url = '/appointment/instant-booking';
            }
            $scope.paymentBtn = true;
            Service.httpPost(url, $scope.appointmentData, function (response) {
                if (response.success) {
                    if ($scope.paymentMethod == 'goldenpay'  && $scope.appointmentAmount > 0) {
                        if (response.data.url != undefined) {
                            $window.location.href = response.data.url;
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                        }
                    } else if ($scope.paymentMethod == 'flutterwave' && $scope.appointmentAmount > 0) {

                        if (response.data != undefined) {
                            $window.location.href = response.data;
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                        }
                    } else {

                        $scope.paymentBtn = false;
                        $scope.confirmPayBtn = false;
                        UtilityService.showToast('success', Message.getSuccessMessage('appointment_booked'));

                        $scope.callDoctorAppointmentSchedule();
                        angular.element('#addNewAppoinment').modal('hide');
                        angular.element('#paymentProcessModal').modal('hide');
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
                        if (response.errors.message == 'This time slot has already been booked.') {
                            UtilityService.showToast('error', response.errors.message);
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }
                }
                $scope.paymentBtn = false;
                $scope.confirmPayBtn = false;

            }, function (error) {
                $scope.paymentBtn = false;
                UtilityService.showToast('error', error);
            });
        };

        /**
         * @desc Show appointment details
         */
        $scope.showAppointment = function (scheduleId, appointmentId) {
            if (scheduleId && appointmentId) {
                $scope.appointments = [];
                $scope.appointmentsCount = 0;
                angular.element('#appoinmentDetail').modal('show');
                $scope.getAppointmentsDetail(scheduleId, appointmentId)
            }
        };

        /**
         * @desc fetch appointment details
         */
        $scope.getAppointmentsDetail = function (scheduleId, appointmentId) {
            $scope.appotDetailLoader = true;

            Service.httpGet('/clinic/doctor-schedule-appointment', {
                schedule_id: scheduleId,
                expand: 'patient',
                appointment_id: appointmentId,
                date: $scope.currentDate,
                timezone: $scope.timezone
            }, function (response) {
                if (response.success) {
                    if (response.data.items.length > 0) {
                        $scope.appointmentsCount = response.data.items.length;
                        $scope.appointments = response.data.items;
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.appotDetailLoader = false;
            }, function (error) {
                $scope.appotDetailLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };


        $scope.changeStatus = function (status, id) {
            $scope.appotDetailLoader = true;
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

                    $scope.appotDetailLoader = false;


                    if (status == 'cancelled') {
                        $scope.appointmentsCount = $scope.appointmentsCount - 1;
                        $('#list_' + id).remove();
                    }



                    $scope.callDoctorAppointmentSchedule();
                    if (status == 'cancelled') {
                        UtilityService.showToast('success', Message.getSuccessMessage('status_change_reject'));
                    } else {
                        UtilityService.showToast('success', Message.getSuccessMessage('status_change_accept'));
                    }
                    if ($scope.appointmentsCount <= 0) {
                        UtilityService.angularElementByID('appoinmentDetail').modal('hide');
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
                $scope.appotDetailLoader = false;
            }, function (error) {
                $scope.appotDetailLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.initSlick = function () {
            $timeout(function () {
                angular.element('.carousel-next').triggerHandler('click');
            }, 0);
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
         * @decs run function on controller load 
         */
        if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') {
            $scope.getSchedulerClinics(false, false, true, false, function () {
                if ($scope.schedulerClinics.length > 0) {
                    $scope.schClinic.selected = $scope.schedulerClinics[0];
                    $scope.selectedClinic = $scope.schedulerClinics[0].id;
                    $scope.getDoctorListHasSchedule(false, false, false, function () {
                        if ($scope.doctorListHasSchedule.length > 0) {
                            $scope.selectedDoctor = $scope.doctorListHasSchedule[0].id
                            $scope.isDocOnline = ($scope.doctorListHasSchedule[0].is_online) ? true : false;

                            $timeout(function () {
                                $scope.changeActiveDoctor($scope.selectedDoctor)
                            }, 100)

                            $scope.callDoctorAppointmentSchedule();
                        }
                    });
                }
            });
        } else {
            $scope.selectedClinic = $rootScope.user.clinics[0].id;
            $scope.getDoctorListHasSchedule(false, false, false, function () {
                if ($scope.doctorListHasSchedule.length > 0) {
                    $scope.selectedDoctor = $scope.doctorListHasSchedule[0].id
                    $scope.isDocOnline = ($scope.doctorListHasSchedule[0].is_online) ? true : false;
                    $timeout(function () {
                        $scope.changeActiveDoctor($scope.selectedDoctor)
                    }, 100)
                    $scope.callDoctorAppointmentSchedule()
                }
            });
        }


        /**
         * @desc perform action on window resize 
         *
         */
        angular.element(window).resize(function () {
            var weekslider = angular.element("#WeekSlider");

            weekslider.trigger('destroy.owl.carousel');
            $timeout(function () {
                initializeWeekSlider();

            }, 200);
        }).resize();


    }
    angular.module('careclixApp.DailyAppointment').controller('DailyAppointmentController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$compile', '$filter', '$window', 'appConstant', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory', '$translatePartialLoader', '$translate', DailyAppointmentController])
        .directive('resize', ['$window', '$timeout', function ($window, $timeout) {
            return {
                restrict: 'A',
                replace: true,
                link: function (scope, element, attrs) {
                    var w = angular.element($window);
                    scope.getWindowDimensions = function () {
                        return {
                            'h': w.height(),
                            'w': w.width()
                        };

                    };
                    scope.$watch(scope.getWindowDimensions, function (newValue, oldValue) {
                        var currentSize = angular.element('#re-render-btn').attr('slide-size');
                        var tmpSize = 7;
                        if (newValue.w > 1200) {
                            tmpSize = 7;
                        } else if (newValue.w > 767) {
                            tmpSize = 5;
                        } else {
                            tmpSize = 2;
                        }

                        scope.doctorSlideSize = tmpSize
                        scope.windowHeight = newValue.h;
                        scope.windowWidth = newValue.w;

                        angular.element('#re-render-btn').attr('slide-size', tmpSize);
                        if (currentSize != tmpSize) {
                            $timeout(function () {
                                angular.element('#re-render-btn').triggerHandler('click');
                            }, 100);
                        }

                    }, true);
                    w.bind('resize', function () {
                        scope.$apply();
                    });
                }
            };
        }]);

}();