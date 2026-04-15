!(function () {
    'use strict';

    function AuthController($scope, $rootScope, $state, $timeout, $stateParams, $window, UtilityService, Service, Idle, $location, $translatePartialLoader, $translate) {

        $translatePartialLoader.addPart('auth');
        var userData;
        $scope.loginFormObj = angular.copy({
            username: '',
            password: '',
            rememberMeChk: false,
            user_type: 'user',
            timezone: UtilityService.currentTimezone()
        });
        $scope.signupFormObj = angular.copy({
            first_name: '',
            last_name: '',
            username: '',
            date_of_birth: '',
            gender: '',
            password: '',
            confirm_password: '',
            phone_number: '',
            street: '',
            clinic_ref_id: '',
            country_id: '',
            state_id: '',
            city: '',
            zipcode: '',
            company_name: '',
            subscriber_id: '',
            subscriber_relationship: '',
            social_security_number: '',
            group_name: ''
        });
        $scope.$state = $state.current.name;
        $scope.loginForm = $scope.loginFormObj;
        $scope.signupForm = $scope.signupFormObj;
        $scope.forgotPassForm = angular.copy({
            username: '',
            email: '',
            phone: '',
            country_code: ''
        });
        $scope.resetPassForm = angular.copy({
            password: '',
            confirm_password: '',
            password_reset_token: $stateParams.token
        });
        $scope.country = [];
        $scope.states = [];
        $scope.patientSaveBtn = false;
        $scope.stripe_detial = false;
        $scope.stateList = [];
        $scope.selectedcountry = {};
        $scope.subscriberRelationList = [];
        $scope.emailOrPhonePass = 'email';

        if ($location.search().clinic_ref_id) {
            $scope.signupForm.clinic_ref_id = $location.search().clinic_ref_id;
        }

        if ($rootScope.hostDomain == 'anywhere.doctortouch.com') {
            $scope.signupForm.clinic_ref_id = 'IDA';
            $scope.signupForm.group_name = 'OnlinePrivate';
        } 

        /*
         * Users Login
         */
        $scope.userLogin = function () {
            // @var clinicUrl use to set clinic url 
            var currentUrl = $window.location.href;
            $scope.rememberMe(); //set remember me
            if ($scope.form.$valid) {
                $scope.loginBtn = true;
                if ($state.current.name === 'auth.adminLogin') {
                    $scope.loginForm.user_type = 'admin';
                } else {
                    $scope.loginForm.user_type = 'user';
                }
                Service.httpPost('/login', $scope.loginForm, function (response) {
                    $scope.loginBtn = false;
                    if (response.success) {
                        userData = response.data;
                        $rootScope.user = response.data;
                        $scope.resetValidation();
                        if (userData.user_role === 'admin' && $state.current.name !== 'auth.adminLogin') {
                            UtilityService.showToast('error', Message.getErrorMessage('login_failed'));
                            return false;
                        }
                        if (userData.user_role !== 'admin' && $state.current.name === 'auth.adminLogin') {
                            UtilityService.showToast('error', Message.getErrorMessage('login_failed'));
                            return false;
                        }

                        if (userData.user_role === 'clinic') {
                            if (userData.is_stripe_key == 0) {
                                $rootScope.is_stripe = 1;
                            }
                        }

                        $scope.rememberMe(); //save and remove remember me
                        UtilityService.setLocalStorage('userInfo', response.data);

                        UtilityService.setLocalStorage('clinicUrl', currentUrl);
                        UtilityService.removeLocalStorage('appointmentTempData');

                        if (userData.user_role !== 'admin') {
                            $rootScope.createSocketRoom();
                            $rootScope.getUnreadCount();
                        }

                        if (userData.user_role === 'admin') {
                            $state.go('admin.dashboard');
                        } else if (userData.user_role === 'doctor') {
                            $state.go('doctor.todaySchedule');
                            $timeout(function () {
                                if (angular.element(window).width() < 1399) {
                                    angular.element("#DoctorTodaySchedule").removeClass('open-patientlist-sidebar');
                                }
                            }, 500);
                        } else if (userData.user_role === 'clinic') {
                            $state.go('clinic.dashboard');
                        } else if (userData.user_role === 'clinic_admin') {
                            $state.go('clinic.todaySchedule');
                        } else if (userData.user_role === 'patient') {
                            var locaStorage = UtilityService.getLocalStorage('appointment_data');
                            if (locaStorage) {
                                $scope.checkDoctorExiestInClinic(userData.patients[0].clinic_id.id, locaStorage.doctor_id);
                            } else {
                                $state.go('patient.home');
                            }
                            angular.element("body").addClass('patient-side');
                        }
                        else if (userData.user_role === 'scheduler') {
                            $state.go('clinic.todaySchedule');
                        }
                        else if (userData.user_role === 'nurse') {
                            $state.go('nurse.appointment');
                            // console.log($rootScope.user);
                        }
                        else {
                            UtilityService.removeLocalStorage('userInfo');
                            UtilityService.showToast('error', Message.getErrorMessage('login_failed'));
                        }

                        $timeout(function () {
                            $scope.getDashboardNotification();
                            Idle.watch();
                            if (angular.element(window).width() > 1199) {
                                angular.element("body").addClass('open-left-menu');
                            }
                        }, 1000);
                    } else {
                        //$scope.loginForm = angular.copy({username: '', password: ''});
                        if (response.errors.message != undefined) {
                            UtilityService.showToast('error', response.errors.message);
                        } else if (response.errors[0] && response.errors[0].message != undefined) {
                            UtilityService.showToast('error', response.errors[0].message);
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('login_failed'));
                        }
                    }

                }, function (error) {
                    $scope.loginBtn = false;
                    UtilityService.showToast('error', error.message);
                });
            }
        };

        /*
         * Reset Validation
         */
        $scope.resetValidation = function () {
            $scope.form.$setPristine();
            $scope.form.$setUntouched();
        };
        /*
         * Save and remove remember me
         */
        $scope.rememberMe = function () {
            if ($scope.loginForm.rememberMeChk) {
                UtilityService.setLocalStorage('rememberMe', $scope.loginForm);
            } else {
                UtilityService.removeLocalStorage('rememberMe');
            }
        };



        /*
         * Check remember me
         */
        $scope.checkRememberMe = function () {
            var remMeData = UtilityService.getLocalStorage('rememberMe');
            if (remMeData.rememberMeChk) {
                $scope.loginForm = remMeData;
            }
        };

        $scope.checkRememberMe(); // Condition for check user remember me

        /**
         * @desc this function is used to check forgot form validation according to selected option
         * @created on Dec 23, 2017
         */
        $scope.checkEmailOrPhonePass = function (type) {
            $scope.forgotForm.$setPristine();
            $scope.forgotForm.$setUntouched();
            $scope.forgotPassForm.username = '';
            $scope.forgotPassForm.phone = '';
            $scope.forgotPassForm.email = '';
            $scope.emailOrPhonePass = type;
        }
        /*
         * Forgot password
         */
        $scope.forgotPassword = function () {

            if ($scope.forgotForm.$valid) {
                var emailRegEx = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
                var checkPhoneNumber = ($scope.forgotPassForm.phone) ? $scope.forgotPassForm.phone.match(/^\d+$/) : '';
                var checkEmail = emailRegEx.test($scope.forgotPassForm.email);
                if (!checkPhoneNumber && !checkEmail) {
                    UtilityService.showToast('error', Message.getErrorMessage('invalid_email_or_phone'));
                    return false;
                }
                if ($rootScope.source) {
                    $scope.forgotPassForm.source = $rootScope.source;
                }
                $scope.forgotPassForm.country_code = angular.element('#dialCode option:selected').data('country-code');
                $scope.forgotBtn = true;
                Service.httpPost('/login/forgot', $scope.forgotPassForm, function (response) {
                    $scope.forgotBtn = false;
                    if (response.success) {
                        $scope.forgotPassForm = angular.copy({
                            email: ''
                        });
                        //$state.go('admin.dashboard');
                        $scope.forgotForm.$setPristine();
                        $scope.forgotForm.$setUntouched();
                        UtilityService.showToast('success', response.data.message);
                        $state.go("root");
                    } else {
                        UtilityService.showToast('error', response.errors.message);
                    }
                    $scope.forgotBtn = false;
                }, function (error) {
                    $scope.forgotBtn = false;
                    UtilityService.showToast('error', error.message);
                });

            }
        };

        /*
         * Reset Password
         */
        $scope.resetPassword = function () {
            if ($scope.resetForm.$valid) {
                $scope.resetBtn = true;
                Service.httpPost('/login/reset-password', $scope.resetPassForm, function (response) {
                    if (response.success) {
                        $scope.forgotForm = angular.copy({
                            email: ''
                        });
                        $state.go('root');
                        UtilityService.showToast('success', Message.getSuccessMessage('reset_password'));
                    } else {
                        if (response.errors[0].message != '') {
                            UtilityService.showToast('error', Message.getErrorMessage('reset_token_expired'));
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }
                    $scope.resetBtn = false;
                }, function (error) {
                    $scope.resetBtn = false;
                    UtilityService.showToast('error', error.message);
                });
            }
        };
        /*
         * User Unique Validate
         */
        $scope.validateClinic = function () {

            if ($scope.insuranceForm) {
                var subscriberId = $scope.signupForm.subscriber_id;
                var socialSecurityNnumber = $scope.signupForm.social_security_number;
            }
            if ($scope.form.$valid) {

                // var phone_number                    = UtilityService.getPhoneNumber($scope.phone_number,$scope.selectedcountry.dialCode);
                var phone_number = $scope.signupForm.phone_number;
                $scope.patientSaveBtn = true;
                $scope.signupForm.is_insurence = ($scope.insuranceForm) ? 'yes' : 'no';
                Service.httpPost('/account/validate-unique-fields', {
                    'clinic_ref_id': $scope.signupForm.clinic_ref_id,
                    'email': $scope.signupForm.email,
                    'username': $scope.signupForm.username,
                    'phone_number': phone_number,
                    'social_security_number': socialSecurityNnumber,
                    'subscriber_id': subscriberId,
                    'group_name': $scope.signupForm.group_name
                }, function (response) {
                    if (response.success) {
                        if (validateForm(response.data)) {
                            $scope.patientSignup();
                        } else {
                            $scope.patientSaveBtn = false;
                        }
                    } else {
                        $scope.patientSaveBtn = false;
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                }, function (error) {
                    $scope.patientSaveBtn = false;
                    UtilityService.showToast('error', error.message);
                });
            }
        };

        function validateForm(data) {
            var validate = true;
            angular.element("#invalidClinic").hide();
            angular.element("#invalidGroup").hide();
            angular.element("#emailExist").hide();
            angular.element("#userNameExist").hide();
            angular.element("#insuranceExist").hide();
            angular.element("#socialSecurityExist").hide();
            if (data.email && !$scope.signupForm.email) {
                validate = false;
                angular.element("#emailExist").show();
            }
            if (data.username) {
                validate = false;
                angular.element("#userNameExist").show();
            }
            if (!data.clinic_ref_id && $scope.signupForm.clinic_ref_id != '') {
                angular.element("#invalidClinic").show();
                validate = false;
            }
            if (!data.group_name) {
                angular.element("#invalidGroup").show();
                validate = false;
            }
            if (data.phone_number) {
                angular.element("#phoneNumberExist").show();
                validate = false;

            }
            if (data.subscriber_id) {
                angular.element("#insuranceExist").show();
                validate = false;
            }
            if (data.social_security_number) {
                angular.element("#socialSecurityExist").show();
                validate = false;
            }
            return validate;
        }


        /*
         * Patient Signup
         */
        $scope.patientSignup = function () {


            $scope.patientSaveBtn = true;
            $scope.signupForm.date_of_birth = UtilityService.dbDateFormate($scope.date_of_birth);
            // $scope.signupForm.phone_number              = UtilityService.getPhoneNumber($scope.phone_number,$scope.selectedcountry.dialCode);            
            // $scope.signupForm.phone_number_iso          = $scope.selectedcountry.iso2            
            // $scope.signupForm.country_code              = $scope.selectedcountry.dialCode;
            $scope.signupForm.country_code = angular.element('#dialCode option:selected').data('country-code');

            Service.httpMultiPart('/patient/patient-sign-up', $scope.signupForm, function (response) {
                if (response.success) {
                    $scope.signupForm = $scope.signupFormObj;
                    UtilityService.showToast('success', Message.getSuccessMessage('registration_success'));
                    $state.go("root");
                } else {
                    UtilityService.showToast('error', ((response.errors.length) ? ((response.errors[0]['message']['message'] != undefined) ? response.errors[0]['message']['message'] : response.errors[0]['message']) : Message.getErrorMessage('api_error')));
                }
                $scope.patientSaveBtn = false;
            }, function (error) {
                $scope.patientSaveBtn = false;
                UtilityService.showToast('error', error.message);
            });
        };

        /*
         * Country list
         */
        $scope.countryList = function () {
            $scope.defaultCountryState = UtilityService.defaultCountryAndState();
            Service.httpGet('/list/country', {}, function (response) {
                if (response.success) {
                    $scope.country = response.data;
                    $scope.signupForm.country_id = $scope.defaultCountryState.country_id;
                    $scope.getStates($scope.signupForm.country_id);
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', error);
            });
        };

        $scope.fetchSubscriberRelationList = function () {
            Service.httpGet('/list/subscriber-relation', {}, function (response) {
                if (response.success) {
                    $scope.subscriberRelationList = response.data.items;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', error);
            });
        };

        $scope.facebookRemarketingCode = function () {
            !function (f, b, e, v, n, t, s) {
                if (f.fbq)
                    return;
                n = f.fbq = function () {
                    n.callMethod ?
                        n.callMethod.apply(n, arguments) : n.queue.push(arguments)
                };
                if (!f._fbq)
                    f._fbq = n;
                n.push = n;
                n.loaded = !0;
                n.version = '2.0';
                n.queue = [];
                t = b.createElement(e);
                t.async = !0;
                t.src = v;
                s = b.getElementsByTagName(e)[0];
                s.parentNode.insertBefore(t, s)
            }(window,
                document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '341638689366170'); // Insert your pixel ID here.
            fbq('track', 'PageView');
        }

        if ($state.current.name === 'auth.patientSignup') {
            $scope.countryList();
            $scope.fetchSubscriberRelationList();
            if ($location.search().source == 'healthline') {
                $scope.facebookRemarketingCode();
            }
        }

        $scope.selectCountry = function (country_id) {
            if (country_id) {
                $scope.getStates(country_id);
                //$scope.states = $scope.stateList;
                $scope.signupForm.state_id = '';
            } else {
                $scope.signupForm.state_id = '';
                $scope.states = {};
            }
        }

        /*
         * State list by country id
         */
        $scope.getStates = function (country_id) {
            // $scope.pageLoader = true;
            //$scope.detailDiv = false;
            $scope.stateLoader = true;
            Service.httpGet('/list/states', country_id, function (response) {
                if (response.success) {
                    //  $scope.pageLoader = false;
                    // $scope.detailDiv = true
                    $scope.states = response.data;
                    $scope.stateList = angular.copy(response.data);
                    if (response.data.length > 0) {
                        $scope.isStateAvailable = true;
                    } else {
                        $scope.isStateAvailable = false;
                    }
                } else {
                    $scope.states = '';
                    $scope.isStateAvailable = false;
                    // UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.stateLoader = false;
            }, function (error) {
                $scope.isStateAvailable = false;
                $scope.stateLoader = false;
                UtilityService.showToast('error', error);
            });
        };
        $scope.checkSecurityQuestions = function () {
            if ($scope.form.$valid) {
                $scope.loginBtn = true;
                Service.httpPost('/login/check-security-question', $scope.loginForm, function (response) {
                    $scope.loginBtn = false;
                    if (response.success) {

                    } else {
                        //$scope.loginForm = angular.copy({username: '', password: ''});
                        if (response.errors[0].message != undefined) {
                            UtilityService.showToast('error', response.errors[0].message);
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('login_failed'));
                        }
                    }

                }, function (error) {
                    $scope.loginBtn = false;
                    UtilityService.showToast('error', error.message);
                });
            }

        };

        $scope.checkDoctorExiestInClinic = function (clinicId, doctorId) {
            Service.httpGet('/clinic/check-doctor-exist', { clinic_id: clinicId, doctor_id: doctorId }, function (response) {
                if (response.success) {
                    if (response.data) {
                        $state.go('patient.bookAppointment', { id: doctorId });
                    } else {
                        UtilityService.removeLocalStorage('appointment_data');
                        UtilityService.showToast('error', 'The selected doctor does not belong to your clinic. Please choose another doctor for booking an appointment.');
                        $state.go('patient.home');
                    }
                }



            }, function (error) {
                UtilityService.showToast('error', error.message);
            });

        }

        /*
         * Check insurance policy (subscriber ID)  exists or not
         * using API controller patient , model patientInsurance 
         */
        //        $scope.checkInsurancePolicy = function () {
        //            angular.element("#insuranceExist").hide();
        //            if (!$scope.signupForm.subscriber_id) {
        //                return false;
        //            }
        //           // var userId = '';
        //            Service.httpPost('/patient/check-insurance', {subscriber_id: $scope.signupForm.subscriber_id}, function (response) {
        //                if (response.success) {
        //                    $scope.isInsuranceExist = Boolean(response.data);
        //                    if ($scope.isInsuranceExist) {
        //                        angular.element("#insuranceExist").show();
        //                    } else {
        //                        angular.element("#insuranceExist").hide();
        //                    }
        //                } else {
        //                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
        //                }
        //            }, function (error) {
        //                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
        //            });
        //
        //        };

        /*
         * Check social security number exists or not
         * using API controller patient , model patientInsurance 
         */
        //        $scope.checkSocialSecurity = function () {
        //            angular.element("#socialSecurityExist").hide();
        //            if (!$scope.signupForm.social_security_number) {
        //                return false;
        //            }
        //           // var  userId = '';
        //            Service.httpPost('/patient/check-social-security', {social_security_number: $scope.signupForm.social_security_number}, function (response) {
        //                if (response.success) {
        //                    $scope.issocialSecurityExist = Boolean(response.data);
        //                    if ($scope.issocialSecurityExist) {
        //                        angular.element("#socialSecurityExist").show();
        //                    } else {
        //                        angular.element("#socialSecurityExist").hide();
        //                    }
        //                } else {
        //                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
        //                }
        //            }, function (error) {
        //                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
        //            });
        //       };




    }
    angular.module('careclixApp.Auth').controller('AuthController', ['$scope', '$rootScope', '$state', '$timeout', '$stateParams', '$window', 'UtilityService', 'Service', 'Idle', '$location', '$translatePartialLoader', '$translate', AuthController]);
}());