!(function () {
    'use strict';

    function PatientAppointmentController($scope, $rootScope, $state, $stateParams, $timeout, UtilityFactory, SocketService, Service, UtilityService, $window, $translatePartialLoader, $filter) {

        $translatePartialLoader.addPart('patient');

        $rootScope.findPatientClinicId();
        $scope.userDetail = $rootScope.user;
        $scope.doctorList = [];
        $scope.languageArray = [];
        $scope.cityArray = [];
        $scope.countries = [];
        $scope.states = [];
        $scope.specialities = [];
        $scope.schedules = [];
        $scope.currentTime = [];
        $scope.page = 1;
        $scope.is_questionnaire = 0;
        $scope.stepOne = true;
        $scope.doctorDetail = {};
        $scope.modeOfCommunication = [];
        $scope.reasonOfVisitList = [];
        $scope.myQuestionnareAnswers = [];
        $scope.qestionnaire = [];
        $scope.opend = [];
        $scope.insurenceDetail = {};
        $scope.insurenceVerifyStatus = false;
        $scope.term = { accept_terms_condition: false };
        $scope.amount = '';
        $scope.defaultCountryState = UtilityService.defaultCountryAndState();
        $scope.cardObj = angular.copy({
            card_number: '',
            month: '',
            year: '',
            card_name: '',
            cvv_number: ''
        });
        /**
         * var $scope.dateIntoLocale use to display date in selected language 
         */
        $scope.dateIntoLocale = '';
        /**
         * @descriptionH @var $scope.selectedPatient will store patient id
         * @var $scope.selectedPatient value will be change according to state and state are defined below
         */
        $scope.selectedPatient = '';
        if ($state.current.name == 'nurse.doctorListing') {
            $scope.selectedPatient = $stateParams.id;
        }
        if ($state.current.name == 'nurse.bookAppointment') {
            $scope.selectedPatient = $stateParams.patient;
        }
        $scope.appointmentFormObj = angular.copy({
            'appointment': {
                doctor_schedule_id: '',
                doctor_id: $stateParams.id,
                patient_id: ($rootScope.userRole === 'patient') ? $scope.userDetail.patients[0]['id'] : $scope.selectedPatient,
                date: '',
                start_time: '',
                end_time: '',
                timezone: UtilityService.currentTimezone()
            },
            'reason': '',
            'questionnaire': '',
            'payment': {
                token: $scope.client_key,
                amount: $scope.amount,
                card: ''
            },
            'is_insurance': false
        });
        $scope.appointmentForm = $scope.appointmentFormObj;
        $scope.cardYears = UtilityFactory.cardYears();
        $scope.cardForm = angular.copy($scope.cardObj);
        $scope.currentPaymentTab = 'card';
        $scope.fifteenMinBookedAppntmnts = [];
        $scope.thirtyMinBookedAppntmnts = [];
        $scope.fortyfiveMinBookedAppntmnts = [];
        $scope.sixtyMinBookedAppntmnts = [];
        $scope.stateList = [];
        $scope.doctorAcceptInsurance;
        $scope.timezone = UtilityService.currentTimezone();
        $scope.instantBookingStatus = false;
        $scope.appointmentDateOptions = {
            // dateDisabled: disabled,
            //formatYear: 'yy',
            customClass: getDayClass,
            maxDate: new Date(2050, 5, 22),
            minDate: new Date(),
            showWeeks: false,
        };
        $scope.prortc = SocketService.prortc();
        $scope.state_disable = false;
        $scope.clinicAppointmentFees = 0;
        $scope.questionnaireDateOptions = {
            // dateDisabled: disabled,
            //            formatYear: 'yy',
            maxDate: new Date(),
            minDate: new Date(1950, 1, 1),
            showWeeks: false,
        };
        $scope.listisReviewShow = false;
        $scope.rescheduleBooking = ($state.current.name == 'patient.bookAppointmentReshedule' || $state.current.name == 'nurse.bookAppointmentReshedule') ? true : false;


        $scope.copay = [];
        $scope.eligibility = [];
        $scope.copayAmountShow = false;
        $scope.paymentMethod = 'stripe';
        $scope.goldenPayStatus = false;
        $scope.flutterwavePayStatus = false;


        $scope.localeList = angular.copy(UtilityFactory.goldenPayLocale()); //-- 26122017
        $scope.cardTypelist = angular.copy(UtilityFactory.goldenPayCardType()); //-- 26122017
        $scope.goldenpayObj = angular.copy({
            locale: 'en',
            cardType: 'v'
        }); //-- 26122017
        $scope.upcomingApppointmentList = [];
        $scope.upcomingPage = 1;

        /**
         * @var for cart type booking 
         */
        $scope.cartUpcomingApppointmentList = [];
        $scope.cartUpcomingPage = 1;
        $scope.clinicInfo = [];
        $scope.groupInfo = [];
        /**
         * @var patientUserId  this var will use for the send notification after book a normal appointment by nurse behalf to patient
         */
        $scope.patientUserId = '';
        /**
         * @var $scope.appointmentNote, $scope.appointmentReason show urgent care appointment notes and reason in popup
         */
        $scope.appointmentNote = '';
        $scope.appointmentReason = '';
        $scope.appointmentModeError = false;
        /**
         * @author Amir Ansari <amira@neuronsolutions.com>
         * @since Dec 28, 2017
         * @param doctorId
         * @desc this function is used to call startChat function of SideChatController 
         */
        $scope.startChatWithDoctor = function (doctorId) {
            $scope.$broadcast("callStartChat", doctorId);
        }
        /*
         *Convert date to appointment date formate
         */
        $scope.appointmentDate = function (date) {
            if (date) {
                // moment.locale($rootScope.selectedLanguage);
                moment.locale('en');
                var formatedDate = moment(date).format('LLLL');
                moment.locale('en');
                return formatedDate;
                //                return UtilityService.showAppointmentDateTime(date);
            }
        };

        var currentYear = moment().format('YYYY');
        var pastYear = moment("1960", "YYYY").year();
        // var month_year = moment().set({'year':1960}).format('YYYY');
        $scope.yearOptions = [];
        for (currentYear; currentYear >= pastYear; currentYear--) {
            $scope.yearOptions.push(currentYear);
        }

        $scope.patientGroupDetail = function () {
            var patient_id = '';
            if ($rootScope.user.user_role === 'patient') {
                patient_id = $rootScope.user.patients[0].id;
            } else if ($rootScope.user.user_role === 'nurse') {
                if ($state.current.name == 'nurse.bookAppointment') {
                    patient_id = $stateParams.patient;
                } else {
                    patient_id = $stateParams.id;
                }

            }
            Service.httpGet('/group/patient-group-detail', { 'patient_id': patient_id }, function (response) {
                if (response.success) {
                    $scope.groupInfo = response.data;
                }
            }, function (error) {

            });
        };


        /*
         * Get all doctores
         */
        $scope.getDoctores = function (isSelect, sortby) {
            $scope.searchBtn = true;
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            var clinicId = '';
            if ($rootScope.userRole === 'patient') {
                clinicId = $scope.userDetail.patients[0]['clinic_id']['id'];
            } else if ($rootScope.userRole === 'nurse') {
                clinicId = $rootScope.user.nurse.clinic_id;
            }
            if (isSelect) {
                $scope.page = 1;
                $scope.doctorList = [];
            }
            $scope.searchObj = {
                page: $scope.page,
                page_size: 12,
                clinic_id: clinicId,
                country_id: $scope.country_id,
                state_id: $scope.state_id,
                speciality_id: $scope.speciality_id,
                last_name: $scope.searchDoctorLastName,
                gender: $scope.gender,
                language_id: $scope.language_id,
                city_id: $scope.city_id,
                expand: "user,doctorreviews"
            };
            if ($scope.sort_by != '') {
                $scope.searchObj.sort_by = $scope.sort_by;
            }
            if ($state.current.name == 'patient.home') {
                var localStorage = UtilityService.getLocalStorage('urgent_care_data');
                if(localStorage){
                    $timeout(function(){
                        angular.element(document.querySelector("#navBookAppointment")).triggerHandler('click');
                        UtilityService.removeLocalStorage('urgent_care_data');
                    },1000);                    
                }                
                $scope.searchObj.favourite = true;
            }

            Service.httpGet('/doctor', $scope.searchObj, function (response) {
                if (response.success) {
                    $scope.searchBtn = false;
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    angular.forEach(response.data.items, function (doctor) {
                        $scope.doctorList.push(doctor);
                    });
                    //$scope.page++;
                    //                    $scope.showLoadMoreBtn = ($scope.pagination.totalItems === $scope.doctorList.length) ? false : true;
                    //                      $scope.checkRatingIsAvailable(response.data.items);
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
        if ($state.current.name !== 'patient.bookAppointment' && $state.current.name !== 'patient.doctor' && $state.current.name !== 'patient.doctDetailBookAptment') {
            Service.httpGet('/patient/appointment-permission', {}, function (response) {
                if (response.success) {
                    $rootScope.clinicBookingPermissionObj.normal = response.data.normal;
                    $rootScope.clinicBookingPermissionObj.urgentcare = response.data.urgentcare;
                }
                $scope.getDoctores();
            }, function (error) {
            });
        }
        
         $scope.languageList = function () {
            Service.httpGet('/list/language-list', {}, function (response) {
                if (response.success) { 
                     $scope.languageArray = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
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
         $scope.cityList();
         $scope.languageList();

        $scope.patientGroupDetail();

        $scope.selectOption = function (country_id) {
            if (country_id) {
                $scope.states = $scope.stateList;
            } else {
                $scope.state_id = '';
                $scope.states = {};
            }
        };
        /*
         * LoadMore Doctors
         */
        $scope.loadMore = function (page) {
            $scope.loadMoreBtn = true;
            $scope.page = page;
            $scope.getDoctores();
        };

        /*
         * Get Speciality Name
         */
        $scope.getSpecialityName = function (data) {
            var specialityName = '';
            if (data) {
                angular.forEach(data, function (data, key) {
                    if (data.speciality_id) {
                        specialityName += data.speciality_id.name + ', ';
                    }
                });
                return specialityName.replace(/,\s*$/, "");
            }
        };
        /*
         * Get Clinic Name
         */
        $scope.getClinicName = function (data) {
            var clinicName = '';
            if (data) {
                angular.forEach(data, function (data, key) {
                    if (data.clinic_id) {
                        clinicName += data.clinic_id.clinic_name + ', ';
                    }
                });
                return clinicName.replace(/,\s*$/, "");
            }
        };

        /*
         * Country list
         */
        //        $scope.countryList = function() {
        //            Service.httpGet('/list/country', {}, function(response) {
        //                if (response.success) {
        //                    $scope.countries = response.data;
        //                    //                    $scope.getStates($scope.defaultCountryState.country_id);
        //                    $scope.country_id = $scope.defaultCountryState.country_id;
        //                } else {
        //                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
        //                }
        //            }, function(error) {
        //                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
        //            });
        //        };

        /**
         * get state list
         */
        $scope.countryList = function () {

            var clinicId = '';
            if ($rootScope.userRole === 'patient') {
                clinicId = $scope.userDetail.patients[0]['clinic_id']['id'];
            } else if ($rootScope.userRole === 'nurse') {
                clinicId = $rootScope.user.nurse.clinic_id;
            }
            //            $scope.stateLoader = true;
            Service.httpGet('/list/licence-countries', clinicId, function (response) {
                if (response.success) {
                    $scope.countries = response.data;
                    //                    $scope.stateList = angular.copy(response.data);
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                //                $scope.stateLoader = false;
            }, function (error) {
                //                $scope.stateLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.stateDisable = function () {
            if ($scope.country_id == 223 || $scope.country_id == 135) {
                $scope.state_disable = true;
                $scope.getCountryStatess($scope.country_id);
            } else {
                //$scope.state_disable = true;
                $('.disable-state').prop('disabled', true);
            }
            $scope.state_id = '';
            $('.disable-state').selectpicker('refresh');

        }

        /*
         * State list by country id
         */
        $scope.getCountryStatess = function (country_id) {
            if (!country_id) {
                $scope.states = [];
                return false;
            }
            //$scope.state_disable = true;
            Service.httpGet('/list/states', country_id, function (response) {
                if (response.success) {
                    $scope.states = response.data;
                    $scope.stateList = angular.copy(response.data);
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $('.disable-state').prop('disabled', false);
                $('.disable-state').selectpicker('refresh');
                $scope.state_disable = false;
            }, function (error) {
                $scope.state_disable = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /**
         * get state list
         */
        $scope.getStates = function () {

            var clinicId = '';
            if ($rootScope.userRole === 'patient') {
                clinicId = $scope.userDetail.patients[0]['clinic_id']['id'];
            } else if ($rootScope.userRole === 'nurse') {
                clinicId = $rootScope.user.nurse.clinic_id;
            }
            $scope.stateLoader = true;
            Service.httpGet('/list/licence-states', clinicId, function (response) {
                if (response.success) {
                    $scope.states = response.data;
                    $scope.stateList = angular.copy(response.data);
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.stateLoader = false;
            }, function (error) {
                $scope.stateLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        /**
         * called getState()
         */
        $scope.getStates();

        /**
         *  called countryList if true
         */
        if ($state.current.name !== 'patient.bookAppointment' && $state.current.name !== 'patient.doctor' && $state.current.name !== 'patient.doctDetailBookAptment') {
            $scope.countryList();
            $scope.state_disable = true;
        }

        /*
         * Get list of doctors specialities that associated with patient's clinic
         * Speciality list
         */
        $scope.speciallityList = function () {
            var clinicId = '';
            if ($rootScope.userRole === 'patient') {
                clinicId = $scope.userDetail.patients[0]['clinic_id']['id'];
            } else if ($rootScope.userRole === 'nurse') {
                clinicId = $rootScope.user.nurse.clinic_id;
            }
            console.log("speciallityList");
            Service.httpGet('/list/doctors-specialities', clinicId, function (response) {
                if (response.success) {
                    $scope.specialities = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', error);
            });
        };

        /**
         * called speciallityList if true
         */
        if ($state.current.name !== 'patient.bookAppointment' && $state.current.name !== 'patient.doctor' && $state.current.name !== 'patient.doctDetailBookAptment') {
            $scope.speciallityList();
        }

        /*
         * Doctor detail
         */
        $scope.doctorDetail = function () {
            $scope.pageLoader = true;
            $scope.stepForm = false;
            Service.httpGet('/doctor/' + $stateParams.id, {
                expand: 'user,clinic'
            }, function (response) {
                if (response.success) {
                    $scope.doctorAcceptInsurance = response.data.is_insurance_accept;
                    $scope.doctorDetail = response.data;
                    if (response.data.is_online == 1) {
                        $scope.instantPaymentBtn = true;
                    } else {
                        $scope.instantPaymentBtn = false;
                    }
                    if (!$stateParams.appointment_id) {
                        $scope.getSchedules();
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
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * Get schedules by clinic id and day no
         */
        $scope.getSchedules = function (selectedDay, selecteDate) {
            var clinicId = '';
            if ($rootScope.userRole === 'patient') {
                clinicId = $scope.userDetail.patients[0]['clinic_id']['id'];
            } else if ($rootScope.userRole === 'nurse') {
                clinicId = $rootScope.user.nurse.clinic_id;
            }
            var day = (selectedDay) ? selectedDay : moment().day().toString(); // Return day count 0 1 2 3 4 5 6
           var date = (selecteDate) ? selecteDate : moment().format('YYYY-MM-DD'); // Return day coun t 0 1 2 3 4 5 6
            $scope.scheduleLoader = true;
            $scope.noScheduleFound = false;
            Service.httpGet('/patient/schedule-by-doctor', {
                doctor_id: $stateParams.id,
                clinic_id: clinicId,
                day: day,
                date: date,
                timezone: $scope.timezone
            }, function (response) {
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
        };
        if ($state.current.name === "patient.bookAppointment" || $state.current.name === "nurse.bookAppointment" || $state.current.name === 'patient.doctDetailBookAptment' || $state.current.name === 'patient.bookAppointmentReshedule' || $state.current.name === 'nurse.bookAppointmentReshedule') {
            var locaStorage = UtilityService.getLocalStorage('appointment_data');
            if(locaStorage){                
                $scope.appointmentFormObj.appointment.date = locaStorage.date;
                $scope.appointmentFormObj.appointment.start_time = locaStorage.start_time;
                $scope.appointmentFormObj.appointment.end_time = locaStorage.end_time;
                $scope.appointmentFormObj.appointment.doctor_schedule_id = locaStorage.doctor_schedule_id;
                $scope.appointmentFormObj.appointment.mode = locaStorage.mode;
                 $timeout(function() {
                    angular.element('#appNextBtn').triggerHandler('click');
                    UtilityService.removeLocalStorage('appointment_data');  
                },1000);
            }
            $scope.doctorDetail();
        }

        /*
         * Change step 
         */
        $scope.nextStep = function (step) {
            if ($scope.form[step].$valid) {
                if (step === 'stepOne') {
                    $scope.instantBookingStatus = false;
                    $scope['stepOne'] = false;
                    $scope['stepTwo'] = true;
                    $scope['activeStepTwo'] = "active";
                    
                    if($state.current.name==='patient.bookAppointment'){
                        $scope.getDoctorQestionnaire($stateParams.id);
                        $scope.doctorReasonOfVisit($stateParams.id);
                    }else{
                        $scope.getDoctorQestionnaire();
                        $scope.doctorReasonOfVisit();
                    }
                   
                    $scope.checkClinicPrevilage();
                    //check payment method 
                    $scope.checkClinicPaymentMethod();

                }
                if (step === 'stepTwo') {
                    if ($scope.appointmentForm.reason == '') {
                        return false;
                    }
                    if ($scope.appointmentForm.reason == 'Other') {
                        //$scope.appointmentForm.reason = $scope.otherReasonOfVisit;
                        $scope.appointmentForm.reason = ($scope.otherReasonOfVisit) ? $scope.otherReasonOfVisit : 'other';
                    }

                    $scope['stepTwo'] = false;
                    $scope['stepThree'] = true;
                    $scope['activeStepThree'] = "active";
                }
                if (step === 'stepThree') {


                    if ($scope.appointmentForm.reason == '') {
                        return false;
                    }
                    if ($scope.qestionnaireForm) {
                        $scope.updateQuestionnairDate();
                    }
                    $scope['stepTwo'] = false;
                    $scope['stepThree'] = false;
                    $scope['stepFour'] = true;
                    $scope['activeStepThree'] = "active";
                    $scope['activeStepFour'] = "active";
                    $scope.getPatientInsurenceDetail();
                    if ($rootScope.user.user_role === 'nurse') {
                        $scope.checkClinicInfo();
                        $scope.getPatientUserId();
                        $scope.clinicAppointmentFees = $rootScope.user.nurse.clinic_fees;
                    }
                    if ($rootScope.user.user_role === 'patient') {
                        $scope.clinicAppointmentFees = $rootScope.myProfileDetail.patients[0].clinic_id.user_id.fees;
                    }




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


                    setTimeout(function () {
                        $('.select-picker').selectpicker();
                    }, 2000);

                }
                if (step === 'stepFour') {
                    if ($stateParams.appointment_id) {s
                        /**
                         * Reschedule Appointment
                         */

                        $scope.rescheduledAppointment();
                    } else {
                        /**
                         * Book an Appointment
                         */
                        if (!$scope.insurenceVerifyStatus) {
                            var clinicFees = '';
                            if ($rootScope.user.user_role === 'patient') {
                                clinicFees = $scope.myProfileDetail.patients[0].clinic_id.user_id.fees;
                            } else if ($rootScope.user.user_role === 'nurse') {
                                clinicFees = $scope.user.nurse.clinic_fees;
                            }
                            if ($scope.groupInfo.copay != undefined && $scope.groupInfo.copay > 0) {
                                $scope.appointmentAmount = $scope.groupInfo.copay;
                            } else {

                                $scope.appointmentAmount = (($scope.doctorDetail.user.fees) ? $scope.doctorDetail.user.fees : ((clinicFees) ? clinicFees : 0));
                            }
                        }
                        if (($scope.doctorDetail.payment_mode === 'free' && ($scope.groupInfo.copay == undefined || $scope.groupInfo.copay == 0)) || !$scope.appointmentAmount) {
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
                                } else if ($scope.paymentMethod == 'flutterwave') {
                                    $scope.doFlutterwavePayment();
                                } else {
                                    /**
                                     * Check condition for public and private key exist
                                     */

                                    if ($rootScope.user.user_role === 'patient') {
                                        if ($scope.myProfileDetail.patients.length) {
                                            if ($scope.myProfileDetail.patients[0].clinic_id.payment.length) {
                                                $scope.paymentKey = $scope.myProfileDetail.patients[0].clinic_id.payment[0];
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
                                    } else if ($rootScope.user.user_role === 'nurse') {
                                        if ($scope.clinicInfo.payment_settings.length) {

                                            $scope.paymentKey = $scope.clinicInfo.payment_settings[0];
                                            $scope.publicKey = $scope.paymentKey.setting['stripe_public_key'];
                                            if (!$scope.paymentKey.setting['stripe_public_key'] || !$scope.paymentKey.setting['stripe_private_key']) {
                                                UtilityService.showToast('error', Message.getErrorMessage('payment_detail_not_found'));
                                                return false;
                                            }
                                        } else {
                                            UtilityService.showToast('error', Message.getErrorMessage('payment_detail_not_found'));
                                            return false;
                                        }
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
                                    }
                                    catch (err) {
                                        $scope.paymentBtn = false;
                                        UtilityService.showToast('error', Message.getErrorMessage('invalid_stripe_detail'));
                                        return false;
                                    }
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


        /**
         * Mode of Communication 
         */
        $scope.selectModeOfCommunication = function (commMode) {
            $scope.appointmentForm.appointment.mode = commMode;
            $scope.telephoneActive = (commMode === 'phone') ? 'active' : '';
            $scope.videoActive = (commMode === 'video') ? 'active' : '';
            $scope.clinicActive = (commMode === 'clinic') ? 'active' : '';
            $scope.bookAppointmentBtn = true;
        };

        /**
         * 
         */
        $scope.bookAnAppointment = function () {
            if ($scope.appointmentForm.appointment.mode == '' || $scope.appointmentForm.appointment.mode == undefined) {
                $scope.appointmentModeError = true;
                return false;
            }
            UtilityService.angularElementByID('communMode').modal('hide');
            $scope.instantBookingStatus = true;
            $scope['stepOne'] = false;
            $scope['stepTwo'] = true;
            $scope['activeStepTwo'] = "active";
            $scope.doctorReasonOfVisit();
            $scope.getDoctorQestionnaire();
            $scope.checkClinicPrevilage();
            $scope.appointmentModeError = false;
            //            $timeout(function () {
            //                $state.go('patient.doctDetailBookAptment', {id: $stateParams.id});
            //            }, 500);
        };

        /**
         * instance Booking
         */
        $scope.instantBooking = function (step) {
            $scope.selectModeOfCommunication($scope.appointmentForm.appointment.mode);
            //$scope.appointmentForm.appointment.mode = '';
            //            $scope.telephoneActive = '';
            //            $scope.videoActive = '';
            //            $scope.clinicActive = '';
            $scope.checkClinicPaymentMethod();
            $scope.appointmentForm.appointment.date_time = UtilityService.currentDateTime();
            UtilityService.angularElementByID('communMode').modal('show');

        };

        /*
         * Submit Appointment
         */
        $scope.submitAppointment = function () {
            $scope.paymentBtn = true;
            var request = '/appointment';
            if ($scope.instantBookingStatus) {
                request = '/appointment/instant-booking';
            }

            Service.httpPost(request, $scope.appointmentForm, function (response) {
                if (response.success) {

                    if ($scope.paymentMethod == 'goldenpay' && $scope.appointmentAmount > 0) {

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
                        if ($scope.instantBookingStatus) {

                            $scope.appointmentTimeInstant = $scope.appointmentDate(response.data.start_time);
                        } else {
                            $scope.appointmentTimeInstant = $scope.appointmentDate($scope.appointmentForm.appointment.start_time);
                        }
                        $scope.instantBookingStatus = false;
                        $scope['stepFour'] = false;
                        $scope['stepFive'] = true;
                        $scope['activeStepFive'] = "active";
                        UtilityService.showToast('success', Message.getSuccessMessage('appointment_booked'));
                        //$timeout(function () {
                        Service.httpPost('/doctor/get-doctor-user-id', {
                            doctor_id: $scope.appointmentForm.appointment.doctor_id
                        }, function (response) {
                            if (response.success) {
                                if ($rootScope.user.user_role === 'patient') {
                                    // $scope.$parent.webrtc.sendNotification(response.data, '', 'book_appointment');
                                    $scope.prortc.sendNotification($rootScope.user.id, response.data, '', 'book_appointment');

                                    $scope.prortc.sendNotification($rootScope.user.id, $scope.userDetail.patients[0]['clinic_id']['user_id'], '', 'book_appointment');

                                } else if ($rootScope.user.user_role === 'nurse') {

                                    $scope.prortc.sendNotification($scope.patientUserId, response.data, '', 'book_appointment');

                                    $scope.prortc.sendNotification($scope.patientUserId, $rootScope.user.nurse.clinic_id, '', 'book_appointment');
                                }

                            }
                        });
                        // },200);
                        UtilityService.removeLocalStorage('appointmentTempData');
                        if ($state.current.name === 'patient.doctDetailBookAptment') {
                            $timeout(function () {
                                $state.go('patient.appointment', {
                                    id: $stateParams.id
                                });
                            }, 1000);
                        }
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

        /**
         * Reschedule Apoointment
         */
        $scope.rescheduledAppointment = function () {
            $scope.paymentBtn = true;
            $scope.confirmPayBtn = true;
            Service.httpPut('/appointment/update', $stateParams.appointment_id, $scope.appointmentForm, function (response) {
                $scope.confirmPayBtn = false;
                if (response.success) {
                    UtilityService.showToast('success', $filter('translate')('APPOINTMENT_RESCHEDULED_SUCCESSFULLY'));
                    if ($rootScope.userRole === 'patient') {
                        $state.go('patient.appointment');
                    } else if ($rootScope.userRole === 'nurse') {
                        $state.go('nurse.appointment');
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
                }
                $scope.paymentBtn = false;
                $scope.confirmPayBtn = false;
            }, function (error) {
                $scope.paymentBtn = false;
                $scope.confirmPayBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }


        /*
         * Get Doctor Reasons
         */
        $scope.doctorReasonOfVisit = function (doctorId) {
            var doctor_id = (doctorId) ? doctorId : $scope.doctorDetail.id;
            $scope.reasonListLoader = true;
            Service.httpGet('/doctor/' + doctor_id + '/reason-of-visit', {}, function (response) {
                if (response.success) {
                    $scope.reasonOfVisitList = response.data;
                    $timeout(function () {
                        UtilityService.angularElementByClass('select-picker').selectpicker('refresh');
                    }, 200);
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.reasonListLoader = false;
            }, function (error) {
                $scope.reasonListLoader = false;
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

        /**
         * Appointment Slote
         */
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

            // moment.locale($rootScope.selectedLanguage);
            moment.locale('en');
            $scope.dateIntoLocale = moment($scope.currentSelectedDate.replace(/(th|nd|st|rd)/g, '')).format('MMMM Do YYYY');
            moment.locale('en');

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

        /**
         * Select Time Instance 
         */
        $scope.selectTimeInstant = function () {

            var bookingDateTime = UtilityService.dbDateFormate($scope.appointmentForm.appointment.date) + ' ' + slot;
            var currentDateObj = UtilityService.currentDateObject();
            var bookingDateTimeObj = UtilityService.convertDateToObject(bookingDateTime);

            if (currentDateObj >= bookingDateTimeObj) {
                UtilityService.shoswToast('error', Message.getErrorMessage('invalid_booking_time'));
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
            var patientId = '';
            if ($rootScope.userRole === 'patient') {
                patientId = $scope.userDetail.patients[0]['id'];
            } else if ($rootScope.userRole === 'nurse') {
                patientId = $stateParams.patient;
            }
            $scope.appointmentForm.appointment.start_time = '';
            $scope.appointmentForm.appointment.mode = '';
            $scope.form['stepOne'].$setPristine();
            $scope.form['stepOne'].$setUntouched();
            var date = UtilityService.dbDateFormate($scope.appointment_date);
            var day = moment($scope.appointment_date).day().toString();
            $scope.appointmentForm.appointment.date = date;

            $scope.appointmentForm.appointment.doctor_id = $scope.doctorDetail.id;
            $scope.appointmentForm.appointment.patient_id = patientId;
            $scope.getSchedules(day, date);
            $scope.currentSelectedDate = moment(date).format('MMMM Do YYYY');
        };
        /*
         * Set payment validation 
         */
        $scope.setValidation = function (isType) {
            if (isType === 'insurence') {
                $scope.card = false;
                $scope.insurence = true;
                $scope.currentPaymentTab = 'insurence';
            } else {
                $scope.card = true;
                $scope.insurence = false;
                $scope.currentPaymentTab = 'card';

            }

            //$scope.cardForm = angular.copy($scope.cardObj);
            //            $timeout(function () {
            //              $('.select-picker').selectpicker('refresh');
            //            }, 1000);
            $scope.form['stepFour'].$setPristine();
            $scope.form['stepFour'].$setUntouched();

        };

        /*
         * Get Doctor Qesstionnaire
         */
        $scope.getDoctorQestionnaire = function (doctorId) {
            var doctor_id = (doctorId) ? doctorId : $scope.doctorDetail.id;
            Service.httpGet('/doctor/' + doctor_id + '/questionnaire-list', {}, function (response) {
                if (response.success) {
                    $scope.qestionnaire = {
                        questionRowOne: [],
                        questionRowTwo: [],
                        questionRowThree: [],
                        questionRowFour: [],
                        questionRowFive: [],
                        questionRowSix: [],
                        questionRowSeven: [],
                        questionRowEight: [],
                        questionRowNine: [],
                        questionRowTen: [],
                        questionRowEleven: [],
                        questionRowTwelve: [],
                        questionRowThirteen: [],
                        questionRowFourteen: []
                    };
                    response.data.forEach(function (data) {
                        if (data.questionnaire_id === 1 || data.questionnaire_id === 2 || data.questionnaire_id === 3) {
                            $scope.qestionnaire.questionRowOne.push(data);
                        }
                        if (data.questionnaire_id === 4 || data.questionnaire_id === 5) {
                            $scope.qestionnaire.questionRowTwo.push(data);
                        }
                        if (data.questionnaire_id === 6) {
                            $scope.qestionnaire.questionRowThree.push(data);
                        }
                        if (data.questionnaire_id === 7) {
                            $scope.qestionnaire.questionRowFour.push(data);
                        }
                        if (data.questionnaire_id === 8) {
                            $scope.qestionnaire.questionRowFive.push(data);
                        }
                        if (data.questionnaire_id === 9) {
                            $scope.qestionnaire.questionRowSix.push(data);
                        }
                        if (data.questionnaire_id === 10) {
                            $scope.qestionnaire.questionRowSeven.push(data);
                        }
                        if (data.questionnaire_id === 11) {
                            $scope.qestionnaire.questionRowEight.push(data);
                        }
                        if (data.questionnaire_id === 12) {
                            $scope.qestionnaire.questionRowNine.push(data);
                        }
                        if (data.questionnaire_id === 13) {
                            $scope.qestionnaire.questionRowTen.push(data);
                        }
                        if (data.questionnaire_id === 14) {
                            $scope.qestionnaire.questionRowEleven.push(data);
                        }
                        if (data.questionnaire_id === 15) {
                            $scope.qestionnaire.questionRowTwelve.push(data);
                        }
                        if (data.questionnaire_id === 16) {
                            $scope.qestionnaire.questionRowThirteen.push(data);
                        }
                        if (data.questionnaire_id === 17) {
                            $scope.qestionnaire.questionRowFourteen.push(data);
                        }
                    });
                    $scope.noQuestionnaireFound = (response.data.length) ? false : true;
                    $scope.getQuestionnareAnswers();
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /**
         * Check Clinic Previlage
         */
        $scope.checkClinicPrevilage = function () {
            var clinicId = '';
            if ($rootScope.userRole === 'patient') {
                clinicId = $scope.userDetail.patients[0]['clinic_id']['id'];
            } else if ($rootScope.userRole === 'nurse') {
                clinicId = $rootScope.user.nurse.clinic_id;
            }
            Service.httpGet('/patient/clnic-questionnair-status', clinicId, function (response) {
                if (response.success) {
                    if (response.data.questionnaire == 1) {
                        $scope.is_questionnaire = 1;
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };


        $scope.checkClinicPaymentMethod = function () {
            var clinicId = '';
            if ($rootScope.userRole === 'patient') {
                clinicId = $scope.userDetail.patients[0]['clinic_id']['id'];
            } else if ($rootScope.userRole === 'nurse') {
                clinicId = $rootScope.user.nurse.clinic_id;
            }
            Service.httpGet('/clinic/clinic-payment-method', clinicId, function (response) {
                if (response.success) {
                    // $scope.paymentMethod = 'authorize';
                    $scope.paymentMethod = response.data.payment_gateway;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };


        $scope.doAuthorizedPayment = function () {
            $scope.appointmentForm.questionnaire = $scope.qestionnaireForm;
            $scope.appointmentForm.payment.token = '';
            $scope.appointmentForm.payment.amount = $scope.appointmentAmount;
            $scope.appointmentForm.payment.card = $scope.cardForm;
            $scope.submitAppointment();
        }

        $scope.goldenPayRedirect = function () {
            $scope.appointmentForm.questionnaire = $scope.qestionnaireForm;
            $scope.appointmentForm.payment.token = '';
            $scope.appointmentForm.payment.amount = $scope.appointmentAmount;
            $scope.appointmentForm.payment.card = $scope.cardForm;
            $scope.appointmentForm.payment.locale = $scope.goldenpayObj.locale;
            $scope.appointmentForm.payment.cardtype = $scope.goldenpayObj.cardType;
            $scope.submitAppointment();
        }

        $scope.doSingularPayment = function () {
            $scope.appointmentForm.questionnaire = $scope.qestionnaireForm;
            $scope.appointmentForm.payment.token = '';
            $scope.appointmentForm.payment.amount = $scope.appointmentAmount;
            $scope.appointmentForm.payment.card = $scope.cardForm;
            $scope.submitAppointment();
        }
        $scope.doFlutterwavePayment = function () {
            $scope.appointmentForm.questionnaire = $scope.qestionnaireForm;
            $scope.appointmentForm.payment.token = '';
            $scope.appointmentForm.payment.amount = $scope.appointmentAmount;
            $scope.appointmentForm.payment.card = $scope.cardForm;
            $scope.submitAppointment();
        }


        /*
         * Store Questionare 
         */
        $scope.getQestionnaire = function () {
            $scope.QuestionnareArr = [];
            angular.forEach($scope.qestionnaireForm, function (data) {
                if (data.doctor_questionnaire_id === 3 && data.answer) {
                    data.answer.date_of_physical_exam = (data.answer.date_of_physical_exam) ? UtilityService.dbDateFormate(data.answer.date_of_physical_exam) : '';
                }
                $scope.QuestionnareArr.push(data);

            });
        };
        /*
         * Store Questionare 
         */
        $scope.getPatientInsurenceDetail = function () {

            $scope.insurenceDetail = [];
            var patientId = '';
            if ($rootScope.user.user_role === 'patient') {
                patientId = $scope.userDetail.patients[0]['id'];
            } else if ($rootScope.user.user_role === 'nurse') {
                patientId = $stateParams.patient;
            }
            Service.httpGet('/patient/' + patientId + '/insurence-detail', {}, function (response) {
                if (response.success) {
                    $scope.insurenceDetail = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        /**
         * 
         */
        $scope.openCalendar = function (index) {
            $scope.opend[index] = true;
        };
        /**
         * Select communication mode 
         */
        $scope.selectCommunicationMode = function (commMode) {
            $scope.appointmentForm.appointment.mode = commMode;
            $scope.telephoneActive = (commMode === 'phone') ? 'active' : '';
            $scope.videoActive = (commMode === 'video') ? 'active' : '';
            $scope.clinicActive = (commMode === 'clinic') ? 'active' : '';
        };

        /*
         * Store Questionare 
         */
        $scope.qestionnaireForm = [{
            doctor_questionnaire_id: '',
            answer: {
                status: ''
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
        },
        {
            doctor_questionnaire_id: '',
            answer: [{
                label: 'Do you have in decrease in libido(sex drive)?',
                index: 0,
                option: 'no'
            }, {
                label: 'Do you have a lack of anergy?(All you want to do is sit on the sofa,watch TV)',
                index: 1,
                option: 'no'
            }, {
                label: 'Do you have lost muscle mass: lost strength and endurance?',
                index: 2,
                option: 'no'
            }, {
                label: 'Have you lost hight?',
                index: 3,
                option: 'no'
            }, {
                label: 'Have you noticed a decrease in enjoyment of life?',
                index: 4,
                option: 'no'
            }, {
                label: 'Have you sad and grumpy?',
                index: 5,
                option: 'no'
            }, {
                label: 'Are your erections less strong?',
                index: 6,
                option: 'no'
            }, {
                label: 'Have you noticed a recent deterioration in your ability to play sports?',
                index: 7,
                option: 'no'
            }, {
                label: 'Do you always feel like you need to take a nap?',
                index: 8,
                option: 'no'
            }, {
                label: 'It is hard to concentrate at work? Do think your thinking is "cloudy"',
                index: 9,
                option: 'no'
            }
            ]
        },
        {
            doctor_questionnaire_id: '',
            answer: [{
                label: 'Aching/pain',
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Heaviness',
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Tiredness/fatigue',
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Itching/Burning',
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Swollen Ankles',
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Leg Cramps',
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Restless legs',
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Throbbing',
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Others',
                option: 'no',
                left: '',
                right: '',
                comment: ''
            },
            ]
        },
        {
            doctor_questionnaire_id: '',
            answer: [{
                label: 'Vein Stripping',
                option: 'no',
                left: '',
                right: '',
                date: '',
                comment: ''
            }, {
                label: 'Vein Injections',
                option: 'no',
                left: '',
                right: '',
                date: '',
                comment: ''
            }, {
                label: 'Leg Ulcerations',
                option: 'no',
                left: '',
                right: '',
                date: '',
                comment: ''
            }, {
                label: 'Blood clots',
                option: 'no',
                left: '',
                right: '',
                date: '',
                comment: ''
            }, {
                label: 'Phlebitis',
                option: 'no',
                left: '',
                right: '',
                date: '',
                comment: ''
            }
            ]
        },
        {
            doctor_questionnaire_id: '',
            answer: [{
                label: 'Do you have a family history of varicose vein?',
                index: 0,
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Have your symptoms worsened in recent months?',
                index: 1,
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Do you take any medication for pain in your legs?',
                index: 2,
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Do you elevate your legs for discomfort?',
                index: 3,
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Do you exercise?',
                index: 4,
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Do you wear/have you worm compression stockings?',
                index: 5,
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Do you have difficulty walking?',
                index: 6,
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Does your occupation require prolonged standing?',
                index: 7,
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Does your occupation require prolonged sitting?',
                index: 8,
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }

            ]
        },
        {
            doctor_questionnaire_id: '',
            answer: {
                pain_level: 0,
            },
        }
        ];

        /**
         * Get Questionnare Answers
         */
        $scope.getQuestionnareAnswers = function () {
            var patientId = ($state.current.name === 'nurse.bookAppointment') ? $stateParams.patient : '';
            if ($state.current.name === 'nurse.bookAppointmentReshedule') {
                patientId = $scope.patient_id
            }
            $scope.myQuestionnareAnswers = [];
            Service.httpGet('/patient/questionnaire-answer/' + $stateParams.id, { patient_id: patientId }, function (response) {
                if (response.success) {
                    response.data.forEach(function (data) {
                        if (response.data.length) {
                            if (data.question_id == 1) {
                                $scope.qestionnaireForm[0]['answer']['status'] = data.answer.status;
                            }
                            if (data.question_id == 2) {
                                $scope.qestionnaireForm[1]['answer']['referring'] = data.answer.referring;
                            }
                            if (data.question_id == 3) {
                                $scope.qestionnaireForm[2]['answer']['date_of_physical_exam'] = ((data.answer.date_of_physical_exam) ? new Date(data.answer.date_of_physical_exam) : '');
                            }
                            if (data.question_id == 4) {
                                angular.forEach(Object.keys(data.answer), function (illness, key) {
                                    $scope.qestionnaireForm[3]['answer'][illness] = (data.answer[illness]) ? data.answer[illness] : false;
                                });
                            }
                            if (data.question_id == 5) {
                                angular.forEach(data.answer, function (ImmuniDates, key) {
                                    var immuniDatesObjArr = Object.keys(ImmuniDates);

                                    if (immuniDatesObjArr[0]) {
                                        $scope.qestionnaireForm[4]['answer'][key][immuniDatesObjArr[0]] = (data['answer'][key][immuniDatesObjArr[0]]) ? true : false;
                                    }
                                    if (immuniDatesObjArr[1]) {
                                        // $scope.qestionnaireForm[4]['answer'][key][immuniDatesObjArr[1]] = (data['answer'][key][immuniDatesObjArr[1]]) ? true : false;
                                        $scope.qestionnaireForm[4]['answer'][key][immuniDatesObjArr[1]] = (data['answer'][key][immuniDatesObjArr[1]]) ? new Date(data['answer'][key][immuniDatesObjArr[1]]) : '';
                                    }
                                });
                            }
                            if (data.question_id == 6) {
                                $scope.qestionnaireForm[5]['answer'] = (data.answer) ? data.answer : '';
                                //$scope.qestionnaireForm[5]['answer']['other_problem_diagnose'] = (data.answer) ? data.answer.other_problem_diagnose : '';
                            }
                            if (data.question_id == 7) {

                                angular.forEach(data.answer, function (surgeriesHads, key) {
                                    var surgeriesHadsArr = Object.keys(surgeriesHads);
                                    if (surgeriesHadsArr[0]) {
                                        $scope.qestionnaireForm[6]['answer'][key][surgeriesHadsArr[0]] = (data['answer'][key][surgeriesHadsArr[0]]) ? data['answer'][key][surgeriesHadsArr[0]] : '';
                                    }
                                    if (surgeriesHadsArr[1]) {
                                        $scope.qestionnaireForm[6]['answer'][key][surgeriesHadsArr[1]] = (data['answer'][key][surgeriesHadsArr[1]]) ? data['answer'][key][surgeriesHadsArr[1]] : '';
                                    }
                                    if (surgeriesHadsArr[2]) {
                                        $scope.qestionnaireForm[6]['answer'][key][surgeriesHadsArr[2]] = (data['answer'][key][surgeriesHadsArr[2]]) ? data['answer'][key][surgeriesHadsArr[2]] : '';
                                    }
                                });

                            }
                            if (data.question_id == 8) {

                                angular.forEach(data.answer, function (hospitalization, key) {

                                    var hospitalizationArr = Object.keys(hospitalization);

                                    if (hospitalizationArr[0]) {
                                        $scope.qestionnaireForm[7]['answer'][key][hospitalizationArr[0]] = (data['answer'][key][hospitalizationArr[0]]) ? data['answer'][key][hospitalizationArr[0]] : '';
                                    }
                                    if (hospitalizationArr[1]) {
                                        $scope.qestionnaireForm[7]['answer'][key][hospitalizationArr[1]] = (data['answer'][key][hospitalizationArr[1]]) ? data['answer'][key][hospitalizationArr[1]] : '';
                                    }
                                    if (hospitalizationArr[2]) {
                                        $scope.qestionnaireForm[7]['answer'][key][hospitalizationArr[2]] = (data['answer'][key][hospitalizationArr[2]]) ? data['answer'][key][hospitalizationArr[2]] : '';
                                    }
                                    // added
                                    if (hospitalization.transfusion) {
                                        $scope.qestionnaireForm[7]['answer'][3]['transfusion'] = (hospitalization.transfusion == 'yes') ? 'yes' : 'no';
                                    }
                                });

                                //  $scope.qestionnaireForm[7]['transfusion'] = (data['transfusion']) ? 'yes' : 'no';
                            }
                            if (data.question_id == 9) {
                                angular.forEach(data.answer, function (prescribedDrugs, key) {
                                    var prescribedDrugsArr = Object.keys(prescribedDrugs);
                                    if (prescribedDrugsArr[0]) {
                                        $scope.qestionnaireForm[8]['answer'][key][prescribedDrugsArr[0]] = (data['answer'][key][prescribedDrugsArr[0]]) ? data['answer'][key][prescribedDrugsArr[0]] : '';
                                    }
                                    if (prescribedDrugsArr[1]) {
                                        $scope.qestionnaireForm[8]['answer'][key][prescribedDrugsArr[1]] = (data['answer'][key][prescribedDrugsArr[1]]) ? data['answer'][key][prescribedDrugsArr[1]] : '';
                                    }
                                    if (prescribedDrugsArr[2]) {
                                        $scope.qestionnaireForm[8]['answer'][key][prescribedDrugsArr[2]] = (data['answer'][key][prescribedDrugsArr[2]]) ? data['answer'][key][prescribedDrugsArr[2]] : '';
                                    }
                                });
                            }
                            if (data.question_id == 10) {
                                angular.forEach(data.answer, function (allergicMedication, key) {
                                    var allergicMedicationArr = Object.keys(allergicMedication);
                                    if (allergicMedicationArr[0]) {
                                        $scope.qestionnaireForm[9]['answer'][key][allergicMedicationArr[0]] = (data['answer'][key][allergicMedicationArr[0]]) ? data['answer'][key][allergicMedicationArr[0]] : '';
                                    }
                                    if (allergicMedicationArr[1]) {
                                        $scope.qestionnaireForm[9]['answer'][key][allergicMedicationArr[1]] = (data['answer'][key][allergicMedicationArr[1]]) ? data['answer'][key][allergicMedicationArr[1]] : '';
                                    }
                                });
                            }
                            if (data.question_id == 11) {
                                var healthHabitsArr = Object.keys(data.answer);
                                angular.forEach(Object.keys(data.answer), function (healthHabits, key) {
                                    $scope.qestionnaireForm[10]['answer'][healthHabitsArr[key]] = (data.answer[healthHabitsArr[key]]) ? data['answer'][healthHabitsArr[key]] : ((key === 0) ? 'no' : '');
                                });
                            }
                            if (data.question_id == 12) {
                                angular.forEach(data.answer, function (otherData, key) {
                                    var arr = Object.keys(otherData);
                                    if (arr[0]) {
                                        $scope.qestionnaireForm[11]['answer'][key][arr[0]] = (data.answer[key][arr[0]]) ? data.answer[key][arr[0]] : false;
                                    }
                                    if (arr[1]) {
                                        $scope.qestionnaireForm[11]['answer'][key][arr[1]] = (data.answer[key][arr[1]]) ? data.answer[key][arr[1]] : '';
                                    }
                                });

                            }
                            if (data.question_id == 13) {
                                angular.forEach(data.answer, function (otherData, key) {
                                    $scope.qestionnaireForm[12]['answer'][key] = otherData;
                                });
                            }
                            if (data.question_id == 14) {
                                angular.forEach(data.answer, function (otherData, key) {
                                    $scope.qestionnaireForm[13]['answer'][key] = otherData;
                                });
                            }
                            if (data.question_id == 15) {
                                angular.forEach(data.answer, function (otherData, key) {
                                    $scope.qestionnaireForm[14]['answer'][key] = otherData;
                                    if ($scope.qestionnaireForm[14]['answer'][key].date) {
                                        $scope.qestionnaireForm[14]['answer'][key].date = ($scope.qestionnaireForm[14]['answer'][key].date) ? new Date($scope.qestionnaireForm[14]['answer'][key].date) : '';
                                    }
                                });
                            }
                            if (data.question_id == 16) {
                                angular.forEach(data.answer, function (otherData, key) {
                                    $scope.qestionnaireForm[15]['answer'][key] = otherData;
                                });
                            }
                            if (data.question_id == 17) {
                                angular.forEach(data.answer, function (otherData, key) {
                                    $scope.qestionnaireForm[16]['answer'][key] = otherData;
                                });
                            }

                        }
                        angular.element('.select-picker').selectpicker('refresh');
                    });

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * Check Appointment booked 
         */
        $scope.checkAppointmentBooked = function (slot, duration) {
            var selectedDate = UtilityService.dbDateFormate($scope.appointmentForm.appointment.date),
                dateTimeSlot = selectedDate + ' ' + slot;
            if (duration === 5) {
                var checkFiveMinBooked = UtilityService.filterDataStartAndEndtime($scope.fiveMinBookedAppntmnts, 'start_time', dateTimeSlot);
                return ((checkFiveMinBooked.length) ? false : true);
            }
            if (duration === 15) {
                var checkFifteenMinBooked = UtilityService.filterDataStartAndEndtime($scope.fifteenMinBookedAppntmnts, 'start_time', dateTimeSlot);
                return ((checkFifteenMinBooked.length) ? false : true);
            }
            if (duration === 30) {
                var checkFifteenMinBooked = UtilityService.filterDataStartAndEndtime($scope.thirtyMinBookedAppntmnts, 'start_time', dateTimeSlot);
                return ((checkFifteenMinBooked.length) ? false : true);
            }
            if (duration === 45) {
                var checkFifteenMinBooked = UtilityService.filterDataStartAndEndtime($scope.fortyfiveMinBookedAppntmnts, 'start_time', dateTimeSlot);
                return ((checkFifteenMinBooked.length) ? false : true);
            }
            if (duration === 60) {
                var checkFifteenMinBooked = UtilityService.filterDataStartAndEndtime($scope.sixtyMinBookedAppntmnts, 'start_time', dateTimeSlot);
                return ((checkFifteenMinBooked.length) ? false : true);
            }
        };

        /*----------------------------------Doctor Detail Page Appointment Booking-----------------------------------------*/
        $rootScope.$on("schedules", function (data, args) {
            $scope.currentTime = [];
            $scope.fiveMinSlotes = [];
            $scope.fifteenMinSlotes = [];
            $scope.thirtyMinSlotes = [];
            $scope.fortyfiveMinSlotes = [];
            $scope.sixtyMinSlotes = [];
            $scope.clinicActive = '';
            $scope.appointmentForm.appointment.start_time = '';
            $scope.appointmentForm.appointment.mode = '';
            var date = UtilityService.dbDateFormate(args.dateObj);
            var day = moment(args.dateObj).day().toString();
            $scope.appointmentForm.appointment.date = date;
            $scope.appointmentForm.appointment.doctor_id = args.doctor_id;
            $scope.appointmentForm.appointment.patient_id = $scope.userDetail.patients[0]['id'];
            if ($stateParams.id) {
                $scope.getSchedules(day, date);
            }
        });

        if ($state.current.name === 'patient.bookAppointment' || $state.current.name === 'nurse.bookAppointment') {
            UtilityService.removeLocalStorage('appointmentTempData');
        }

        if ($state.current.name === 'patient.doctDetailBookAptment') {
            if (!UtilityService.getLocalStorage('appointmentTempData')) {
                $state.go('patient.doctorListing');
            }
            $scope.stepForm = true;
            $scope['stepOne'] = false;
            $scope['stepTwo'] = true;
            $scope['activeStepTwo'] = "active";
            $scope.doctorReasonOfVisit($stateParams.id);
            $scope.getDoctorQestionnaire($stateParams.id);
            $scope.checkClinicPaymentMethod();
            var appntmntTmpData = UtilityService.getLocalStorage('appointmentTempData');

            if (appntmntTmpData.instantBookingStatus) {
                $scope.instantBookingStatus = true;
            } else {
                $scope.instantBookingStatus = false;
            }


            $scope.appointmentForm.appointment.date = appntmntTmpData.date;
            $scope.appointmentForm.appointment.mode = appntmntTmpData.mode;
            $scope.appointmentForm.appointment.date_time = appntmntTmpData.date_time;
            $scope.appointmentForm.appointment.start_time = appntmntTmpData.start_time;
            $scope.appointmentForm.appointment.end_time = appntmntTmpData.end_time;
            $scope.appointmentForm.appointment.doctor_schedule_id = appntmntTmpData.doctor_schedule_id;

        }


        /**
         * show insurance stripe
         */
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
            Service.httpPost('/appointment/verify-insurance', { doctor_id: $scope.appointmentForm.appointment.doctor_id, patient_id: $scope.appointmentForm.appointment.patient_id }, function (response) {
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

            $scope.copay.patient_name = $rootScope.user.first_name;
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


        $scope.showPaymentOptionDetail = function () {
            $('.verifyInsurancebtn').hide();
            $('.cardDiv').show();
            $('#pokitModal').modal("hide");
        }

        $scope.goBackDoctorList = function () {
            $('#confirmModal').modal("hide");
            $timeout(function () {
                if ($rootScope.user.user_role === 'nurse') {
                    $state.go('nurse.appointment');
                } else {
                    $state.go('patient.doctorListing');
                }

            }, 2000);
        }

        /**
         * get Day Class
         */
        function getDayClass(data) {
            var dayToCheck = new Date(data.date).setHours(0, 0, 0, 0);
            var currentDay = new Date().setHours(0, 0, 0, 0);
            if (dayToCheck === currentDay) {
                return 'current-day';
            }
            return '';
        }
        /**
         * Check Ratinf is available
         */
        $scope.checkRatingIsAvailable = function (data) {
            var dataArray = data.filter(function (data) {
                var array = [];
                angular.forEach(data.clinic, function (element) {
                    array.push(element);
                });
                angular.forEach(array, function (clinicData) {
                    if (clinicData.clinic_id.id === $rootScope.user.patients[0].clinic_id.id) {
                        if (clinicData.clinic_id.is_reviewed === 0) {
                            $scope.listisReviewShow = true;
                            $timeout(function () {
                                UtilityService.angularElementByID('isReviewId_' + data.id).removeClass('ng-hide');
                                UtilityService.angularElementByID('isReviewIdList_' + data.id).removeClass('ng-hide');
                            }, 200);

                        } else {
                            $scope.listisReviewShow = false;
                        }
                    } else {
                        $scope.listisReviewShow = false;
                    }

                });
            });
        };

        /**
         *
         */
        $scope.checkothervlaue = function () {
            if ($scope.appointmentForm.reason == 'Other') {
                $('.otherReason').show();
            } else {
                $scope.otherReasonOfVisit = '';
                $('.otherReason').hide();
            }
        }

        /**
         * Set Schedule Slot
         */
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

        /**
         * Edit Booking 
         */
        $scope.editBooking = function (id) {
            Service.httpGet('/appointment/' + id, {
                expand: 'schedule'
            }, function (response) {
                if (response.success) {

                    $scope.appointment_id = response.data.id;
                    /*-----------------------------------------------*/
                    $scope.clinic_id = response.data.clinic_id
                    /*-----------------------------------------------*/
                    $scope.patient_id = response.data.patient_id
                    $scope.appointmentForm.appointment.patient_id = $scope.patient_id;
                    /*-----------------------------------------------*/
                    $scope.doctor_id = response.data.doctor_id
                    $scope.appointmentForm.appointment.doctor_id = $scope.doctor_id
                    /*-----------------------------------------------*/
                    $scope.appointmentForm.reason = response.data.reason_of_visit;
                    /*-----------------------------------------------*/
                    $scope.appointment_date = new Date(response.data.date);
                    $scope.setScheduleSlot();
                    /*-----------------------------------------------*/
                    $scope.selectCommunicationMode(response.data.mode);
                    /*-----------------------------------------------*/
                    //                    $scope.appointmentForm.appointment.doctor_schedule_id = response.data.doctor_schedule_id;
                    $scope.appointmentForm.appointment.start_time = response.data.start_time;
                    $scope.appointmentForm.appointment.end_time = response.data.end_time;



                } else {

                    UtilityService.showToast('error', Message.getErrorMessage('appointment_not_found'));
                    if ($rootScope.user.user_role === 'nurse') {
                        $state.go('nurse.appointment');
                    } else {
                        $state.go('patient.appointment');
                    }

                }
                $scope.paymentBtn = false;
            }, function (error) {
                $scope.paymentBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }

        if ($state.current.name === 'patient.bookAppointmentReshedule' || $state.current.name === 'nurse.bookAppointmentReshedule') {
            $scope.editBooking($stateParams.appointment_id);
        }
        /*
         * Function will use for get upcomming appointment
         * @param {type} isClick
         * @returns {upcomming appointment}         
         */

        $scope.getUpcomingAppointments = function (isClick) {
            if (isClick) {
                $scope.upcomingPage = 1;
                $scope.upcomingApppointmentList = [];
                $scope.showUpcomingListPagination = false;
                $scope.upcomingListNoRecordFound = false;
            }
            var date = UtilityService.currentDateTime();
            $scope.upcomingListLoader = true;
            $scope.upcomingLoadMoreBtn = true;
            Service.httpGet('/patient/upcoming-appointments', { page: $scope.upcomingPage, date: date, expand: 'doctor,speciality,clinic,doctorreviews,cart', timezone: $scope.timezone }, function (response) {
                if (response.success) {
                    $scope.upcTabClass = false;
                    $scope.upcomingPagination = (response.data.items.length > 3) ? true : false;

                    var i = 0;// we olny need to show the latest three upcoming appointment of the patient 
                    angular.forEach(response.data.items, function (data) {
                        if (data.doctor.length > 0) {
                            data.doctor.user.age = UtilityService.calculateAge(data.doctor.user.date_of_birth);
                        }
                        if (i < 3) {
                            $scope.upcomingApppointmentList.push(data);
                            i++;
                        }

                    });
                    clearInterval($scope.checkInterval);
                    $scope.checkAppointmentTimeBase($scope.upcomingApppointmentList);

                    $scope.showUpcomingListPagination = ($scope.upcomingPage === response.data._meta.pageCount) ? false : true;
                    $scope.upcomingPage++;
                    $scope.upcomingListNoRecordFound = (response.data.items.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.upcomingLoadMoreBtn = false;
                $scope.upcomingListLoader = false;
            }, function (error) {
                $scope.upcomingListLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        $scope.getUpcomingAppointments();


        /*
         * setinterval function call every 1 minute to check if start time is after 15 minute or not 
         * if yes then enter appointment button will appear for patient otherwise it will disabled 
         */
        $scope.checkAppointmentTime = function (data) {
            var dataArr = data.filter(function (data) {
                //open commented code if appointment button want to enable 2 hours extra from end time
                //                  if(UtilityService.convertDateToObject(data.start_time) < UtilityService.currentDateObject()){
                //                    var diff = Math.abs(UtilityService.convertDateToObject(data.end_time) - UtilityService.currentDateObject());
                //                    var minutes = Math.floor((diff / 1000) / 60);
                //                    return minutes >= 0 && minutes <= 120;
                //                  }else{
                var diff = Math.abs(UtilityService.convertDateToObject(data.start_time) - UtilityService.currentDateObject());
                var minutes = Math.floor((diff / 1000) / 60);
                return minutes >= 0 && minutes <= 15;
                //                  }
            });

            angular.forEach(dataArr, function (data) {
                if ((data.status === 'accept' || data.status === 'entered') && data.mode != 'clinic') {
                    /**
                     * $scope.requestEnableAppnt is array to store appntmnt id
                     * condition will check if appointment id is exiest in array 
                     * if not then send request for notification 
                     */

                    if ($scope.requestEnableAppnt.indexOf(data.id) == -1) {
                        //                            Service.httpPost('/notification/enable-enter-appointment', data, function (response) {
                        //                                if (response.success) {
                        //                                    //$scope.prortc.sendNotification($rootScope.user.id,data.patient_id, '', 'enter_appointment');
                        //                                    $scope.requestEnableAppnt.push(data.id);
                        //                                }
                        //
                        //                            }, function (error) {
                        //                                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                        //                            });
                        if (data.mode !== 'phone') {
                            UtilityService.angularElementByID('enter_button_' + data.id).removeClass('link-disable');
                            UtilityService.angularElementByID('enter_button_' + data.id).text($filter('translate')('ENTER_APPOINTMENT'));
                        }
                    }
                }
                ;

            });
            // This filter will check is current date time is between start date and end date 
            var enabledArr = data.filter(function (data) {
                if ((data.status === 'accept' || data.status === 'entered') && data.mode != 'clinic') {
                    if (UtilityService.currentDateObject() >= UtilityService.convertDateToObject(data.start_time) && UtilityService.currentDateObject() <= UtilityService.convertDateToObject(data.end_time)) {
                        return true;
                    } else {
                        UtilityService.angularElementByID('enter_button_' + data.id).addClass('link-disable');
                        //                            UtilityService.angularElementByID('enter_button_' + data.id).text('Enter Appointment');
                        return false;
                    }
                }
            });
            angular.forEach(enabledArr, function (mydata) {
                if (mydata.mode !== 'phone') {
                    UtilityService.angularElementByID('enter_button_' + mydata.id).removeClass('link-disable');
                    UtilityService.angularElementByID('enter_button_' + mydata.id).text($filter('translate')('ENTER_APPOINTMENT'));
                }
            });

        };

        /*
         * Change Appointment Status
         */
        $scope.openCancelPopup = function (appObject) {
            var difference = Math.abs(UtilityService.convertDateToObject(appObject.utc_start_time) - UtilityService.convertDateToObject(UtilityService.currentUtcTime()));
            var minutes = Math.floor((difference / 1000) / 60);
            var hrs = Math.floor(minutes / 60);
            if (appObject.booking_type == 'cart' && appObject.entered_by) {
                if ($rootScope.user.user_role !== appObject.entered_by) {
                    UtilityService.showToast('error', Message.getErrorMessage('not_cancel_appointment'));
                    return false;
                }
            }
            if (appObject.status !== 'pending') {
                if (hrs >= 24) {
                    $scope.appointmentId = appObject.id;
                    UtilityService.angularElementByID("confirmation").modal('show');
                    return true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('not_cancel_appointment'));
                    return false;
                }
            } else {
                $scope.appointmentId = appObject.id;
                UtilityService.angularElementByID("confirmation").modal('show');
                return true;
            }
        };

        /*
         * Change Appointment Status 
         */
        $scope.openReshedulePopup = function (appObject) {
            var difference = Math.abs(UtilityService.convertDateToObject(appObject.utc_start_time) - UtilityService.convertDateToObject(UtilityService.currentUtcTime()));
            var minutes = Math.floor((difference / 1000) / 60);
            var hrs = Math.floor(minutes / 60);

            if (appObject.status !== 'pending') {
                if (hrs >= 24) {
                    $scope.appointmentId = appObject.id;
                    $scope.doctorId = appObject.doctor_id;
                    UtilityService.angularElementByID("rescheduleAppoinmentModal").modal('show');
                    return true;
                } else {
                    UtilityService.showToast('error', 'You can not reschedule your appointment');
                    return false;
                }
            } else {
                $scope.appointmentId = appObject.id;
                $scope.doctorId = appObject.doctor_id;
                UtilityService.angularElementByID("rescheduleAppoinmentModal").modal('show');
                return true;
            }
        };

        /*
         * Change Appointment Status
         */
        $scope.changeStatus = function (status) {
            $scope.cancelBtn = true;
            $scope.upcomingListLoader = true;
            $scope.upcomingLoadMoreBtn = false;
            $scope.showUpcomingListPagination = false;
            Service.httpGet('/appointment/status-update', { appointment_id: $scope.appointmentId, status: status }, function (response) {
                if (response.success) {


                    UtilityService.angularElementByID("confirmation").modal('hide');
                    UtilityService.showToast('success', Message.getSuccessMessage('appointment_canceled'));

                    if (response.data.clinic_user_id) {
                        $scope.prortc.sendNotification($rootScope.user.id, response.data.clinic_user_id, { appointment_id: $scope.appointmentId }, 'cancel_appointment');
                    }
                    if (response.data.doctor_user_id) {
                        $scope.prortc.sendNotification($rootScope.user.id, response.data.doctor_user_id, { appointment_id: $scope.appointmentId }, 'cancel_appointment');
                    }
                    if (response.data.patient_user_id && $rootScope.userRole == 'nurse') {
                        $scope.prortc.sendNotification($rootScope.user.id, response.data.patient_user_id, { appointment_id: $scope.appointmentId }, 'cancel_appointment');
                    }

                    $scope.getUpcomingAppointments(true);


                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.cancelBtn = false;
            }, function (error) {
                $scope.cancelBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.resheduleAppointment = function () {
            clearInterval($scope.checkInterval);
            $state.go('patient.bookAppointmentReshedule', { id: $scope.doctorId, appointment_id: $scope.appointmentId })
            /*Service.httpGet('/appointment/status-update', {appointment_id: $scope.appointmentId, status: 'cancelled'}, function (response) {
             if (response.success) {
             $scope.prortc.sendNotification($rootScope.user.id, response.data.clinic_user_id, '', 'cancel_appointment');
             $scope.prortc.sendNotification($rootScope.user.id, response.data.doctor_user_id, '', 'cancel_appointment');
             $state.go('patient.bookAppointment', {id: $scope.doctorId});
             } else {
             UtilityService.showToast('error', Message.getErrorMessage('api_error'));
             }
             $scope.cancelBtn = false;
             }, function (error) {
             $scope.cancelBtn = false;
             UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
             });*/
        };

        /**
         * DescH fun()  will use for make favorite or unfavorite a doctor
         * @param {type} doctor_id
         * @returns boolean
         */
        $scope.ConfirmMakeUnfavourite = function (doctor_id) {
            if (angular.element('#is_favorite_' + doctor_id).attr('class') == 'fav') {
                Service.bootboxConfirm('make_unfavourite', function (res) {
                    if (res) {
                        $scope.makeFavorite(doctor_id);
                        angular.element('#yourCareList_' + doctor_id).remove();
                    }
                });
            } else {
                $scope.makeFavorite(doctor_id);
            }
        };

        $scope.$on('acceptappointment', function (e) {
            $scope.getUpcomingAppointments(true);
        });

        $scope.$on('bookappointment', function (e) {
            $scope.getUpcomingAppointments(true);
        });

        // $scope.$on('reschedule_appointment', function (e) {
        //     console.log('<------>',e)
        // });

        $scope.makeFavorite = function (doctor_id) {
            Service.httpPost('/doctor/make-favorite', { doctor_id: doctor_id, patient_id: $rootScope.user.patients[0].id }, function (response) {
                if (response.success) {
                    if (response.data.is_favorite === 1) {
                        UtilityService.showToast('success', Message.getSuccessMessage('doctor_added_favorite'));
                        angular.element('#is_favorite_' + doctor_id).addClass('fav');
                    } else {
                        UtilityService.showToast('success', Message.getSuccessMessage('doctor_removed'));
                        angular.element('#is_favorite_' + doctor_id).removeClass('fav');
                    }
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /**
         * @descH check clinic fees
         * @returns {undefined}
         */
        $scope.checkClinicInfo = function () {
            var clinicId;
            if ($rootScope.user.user_role === 'nurse') {
                clinicId = $rootScope.user.nurse.clinic_id
            }
            Service.httpGet('/clinic/clinic-info-for-cart', { 'expand': 'payment_settings,user', clinic_id: clinicId }, function (response) {
                if (response.success) {
                    $scope.clinicInfo = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.getPatientUserId = function () {
            Service.httpGet('/patient/get-patient-user-id', { 'patient_id': $stateParams.patient }, function (response) {
                if (response.success) {
                    $scope.patientUserId = response.data;
                }
            }, function (error) {

            });
        };

        /*
         * Change Appointment Status
         */
        $scope.openNotePopup = function (appData) {
            $scope.appointmentNote = (appData.cart_note) ? appData.cart_note : '';
            $scope.appointmentReason = (appData.reason_of_visit) ? appData.reason_of_visit : '';
            UtilityService.angularElementByID("noteModal").modal('show');
        };


        $scope.updateQuestionnairDate = function () {
            angular.forEach($scope.qestionnaireForm, function (value, key) {
                if (key == 2) {
                    value.answer.date_of_physical_exam = UtilityService.dbDateFormate(value.answer.date_of_physical_exam);
                }
                if (key == 4) {
                    angular.forEach(value.answer, function (data, keys) {
                        data.date = UtilityService.dbDateFormate(data.date);
                    });
                }
                if (key == 14) {
                    angular.forEach(value.answer, function (data, keys) {
                        data.date = UtilityService.dbDateFormate(data.date);
                    });
                }
            });
        }

        /*
         * Function will use for get upcomming appointment
         * @param {type} isClick
         * @returns {upcomming appointment}         
         */

        //        $scope.getCartUpcomingAppointments = function (isClick) {
        //            if (isClick) {
        //                $scope.cartUpcomingPage = 1;
        //                $scope.cartUpcomingApppointmentList = [];
        //                $scope.showcartUpcomingListPagination = false;
        //                $scope.cartUpcomingListNoRecordFound = false;
        //            }
        //            var date = UtilityService.currentDateTime();
        //            $scope.cartUpcomingListLoader = true;
        //            $scope.cartUpcomingLoadMoreBtn = true;
        //            Service.httpGet('/patient/cart-upcoming-appointments', {page: $scope.cartUpcomingPage, date: date, expand: 'doctor,speciality,clinic,doctorreviews', timezone: $scope.timezone}, function (response) {
        //                if (response.success) {
        //                    $scope.upcTabClass = false;
        //                    $scope.cartUpcomingPagination = (response.data.items.length > 3) ? true : false;
        //
        //                    var i = 0;// we olny need to show the latest three upcoming appointment of the patient 
        //                    angular.forEach(response.data.items, function (data) {
        //                        // data.doctor.user.age = UtilityService.calculateAge(data.doctor.user.date_of_birth);
        //                        if (i < 3) {
        //                            $scope.cartUpcomingApppointmentList.push(data);
        //                            i++;
        //                        }
        //
        //                    });
        //
        //                    //clearInterval($scope.checkInterval);
        //                    //$scope.checkAppointmentTimeBase($scope.cartUpcomingApppointmentList);
        //
        //                    $scope.showcartUpcomingListPagination = ($scope.cartUpcomingPage === response.data._meta.pageCount) ? false : true;
        //                    $scope.cartUpcomingPage++;
        //                    $scope.cartUpcomingListNoRecordFound = (response.data.items.length) ? false : true;
        //                } else {
        //                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
        //                }
        //                $scope.cartUpcomingLoadMoreBtn = false;
        //                $scope.cartUpcomingListLoader = false;
        //            }, function (error) {
        //                $scope.cartUpcomingListLoader = false;
        //                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
        //            });
        //        };
        //        $scope.getCartUpcomingAppointments();

        $scope.changeAlcohalValue = function (value) {
            if (value === 'no') {
                $scope.qestionnaireForm[10]['answer']['no_of_years'] = '';
                $scope.qestionnaireForm[10]['answer']['year_quit'] = '';
            }
        }
        $scope.changeQuestionnaireChkValue = function (qNo, index) {
            $scope.qestionnaireForm[qNo]['answer'][index]['left'] = '';
            $scope.qestionnaireForm[qNo]['answer'][index]['right'] = '';
            $scope.qestionnaireForm[qNo]['answer'][index]['comment'] = '';
            if ($scope.qestionnaireForm[qNo]['answer'][index]['date']) {
                $scope.qestionnaireForm[qNo]['answer'][index]['date'] = '';
            }
        }

        $scope.doQuestionnaireDateBlank = function (qNo, index, field) {
            if ($scope.qestionnaireForm[qNo]['answer'][index][field]) {
                $scope.qestionnaireForm[qNo]['answer'][index]['date'] = '';
            }
        }


    }
    angular.module('careclixApp.Patient').controller('PatientAppointmentController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', 'UtilityFactory', 'SocketService', 'Service', 'UtilityService', '$window', '$translatePartialLoader', '$filter', PatientAppointmentController]);
}());