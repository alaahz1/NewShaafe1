!(function () {
    'use strict';

    function FrontendController($scope, $state, $rootScope,$location, UtilityService, Service, $timeout, $translatePartialLoader) {
        $translatePartialLoader.addPart('frontend');
        $scope.langCode = UtilityService.getCookie('language');
        $scope.faqList = [];
        $scope.listLoader = false;
        $scope.doctorSignupLoader = true;
        $scope.pageLoader = false;
        $scope.detailDiv = true;
        $scope.noRecordFound = false;
        $scope.smsBtn = false;
        $scope.requestBtn = false;
        $scope.doctorSaveBtn = false;
        $scope.medicalLicenseNumberExist = false;
        $scope.opend = [];
        $scope.privacyData = {};
        $scope.aboutUsData = {};
        $scope.termsConditionData = {};
        $scope.licenseArray = [];
        $scope.licenseFields = [];
        $scope.isPhoneExist = false 
        $scope.isPhoneExist = false;
        $scope.doctorFormObj = {
            'username': '',
            'email': '',
            'first_name': '',
            'last_name': '',
            //'password': '',
            //'confirm_password': '',
            'date_of_birth': '',
            'gender': '',
            'clinic_id': '',
            'clinicIds': '',
            'profile_picture': '',
            'phone_number': '',
            'alternate_number': '',
            'street': '',
            'country_id': '',
            'state_id': '',
            'city': '',
            'zipcode': '',
            'title': '',
            'medical_school': '',
            'website': '',
            'residency': '',
            'fellowship': '',
            'speciality_id': '',
            'degree': '',
            'npi_number': '',
            'specialityIds': [],
            'resource_id': '',
            'languageIds': [],
            'language_id': '',
            'clinic_type': '',
            'visit_type': '',
            'country_code': '',
            'accept_terms_condition': false,
        };

        $scope.formObj = { 'country_code': '', 'phone_number': '' };
        $scope.smsForm = angular.copy($scope.formObj);
        $scope.doctorForm = angular.copy($scope.doctorFormObj);


        angular.element(window).resize(function () {
            var header_height = $(".header").height();
            angular.element(".main-content").css('margin-top', header_height);
        }).resize();

        $scope.openCalendar = function (index) {
            $scope.opend[index] = true;
        };

        $scope.contactBtn = false;
        $scope.contactFormObj = { 'email': '', 'subject': '', 'phone_number': '', 'message': '', 'name': '' };
        $scope.requestFormObj = { 'email': '', 'purchase_time': '', 'company_name': '', 'message': '', 'name': '', 'job_title': '', 'phone_number': '', 'tell_us': '' };
        $scope.contactForm = angular.copy($scope.contactFormObj);
        $scope.requestForm = angular.copy($scope.requestFormObj);

        $scope.contactUs = function () {

            if ($scope.form.$valid) {
                $scope.contactBtn = true;

                Service.httpPost('/account/contact-us', {
                    'name': $scope.contactForm.name,
                    'email': $scope.contactForm.email,
                    'phone_number': $scope.contactForm.phone_number,
                    'subject': $scope.contactForm.subject,
                    'message': $scope.contactForm.message
                }, function (response) {
                    if (response.success) {
                        $scope.contactBtn = false;
                        $scope.contactForm = angular.copy($scope.contactFormObj);
                        $scope.resetContactForm()
                        UtilityService.showToast('success', Message.getSuccessMessage('submitted_succesfully'));
                    } else {
                        $scope.contactBtn = false;
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                }, function (error) {
                    $scope.contactBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };

        $scope.resetContactForm = function () {
            $scope.form.$setPristine();
            $scope.form.$setUntouched();
            angular.element(document.querySelector("#contactUs")).removeClass('show');
            angular.element(document.querySelector("#contactUs")).modal('hide');
            console.log("contactUs");
        };
        /**
         * Get faq page content
         * @returns {undefined}
         */
        $scope.getFaqPage = function () {
            $scope.listLoader = true;
            Service.httpGet('/cms/get-faq-page', {
            }, function (response) {
                $scope.listLoader = false;
                if (response.success) {
                    $scope.faqList = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.noRecordFound = (response.data.length) ? false : true;
            }, function (error) {
                $scope.contactBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }
        /**
         * Get pravacy policy page content
         * @returns {undefined}
         */
        $scope.getAboutUs = function () {
            $scope.listLoader = true;
            Service.httpGet('/cms/get-about-us-page', {
            }, function (response) {
                $scope.listLoader = false;
                if (response.success) {
                    $scope.aboutUsData = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.noRecordFound = (response.data.length) ? false : true;
            }, function (error) {
                $scope.contactBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }
        /**
         * Get pravacy policy page content
         * @returns {undefined}
         */
        $scope.getPrivacyPolicy = function () {
            $scope.listLoader = true;
            $scope.requestParam = {};
            if($location.search().lang !=undefined && $location.search().lang !='') {
                $scope.requestParam = {lang : $location.search().lang};
            }
            Service.httpGet('/cms/get-pravacy-poilicy-page', $scope.requestParam, function (response) {
                $scope.listLoader = false;
                if (response.success) {
                    $scope.privacyData = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.noRecordFound = (response.data.length) ? false : true;
            }, function (error) {
                $scope.contactBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }


        /**
         * 
         * @returns {undefined}
         */
        $scope.getTermsCondition = function () {
            $scope.listLoader = true;
            $scope.requestParam = {};
            if($location.search().lang !=undefined && $location.search().lang !='') {
                $scope.requestParam = {lang : $location.search().lang};
            }
            Service.httpGet('/cms/get-terms-condition-page', $scope.requestParam, function (response) {
                $scope.listLoader = false;
                if (response.success) {
                    $scope.termsConditionData = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.noRecordFound = (response.data.length) ? false : true;
            }, function (error) {
                $scope.contactBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }

        if ($state.current.name === 'auth.faq') {
            $scope.getFaqPage();
        }
        if ($state.current.name === 'frontend.aboutUs') {
            $scope.getAboutUs();
        }
        if ($state.current.name === 'auth.privacy-policy' || $state.current.name === 'mobPrivacyPolicy') {
            $scope.getPrivacyPolicy();
        }
        if ($state.current.name === 'auth.terms-and-conditions' || $state.current.name === 'mobTermsAndConditions') {
            $scope.getTermsCondition();
        }

        $scope.sendSms = function () {
            if ($scope.form.$valid) {
                $scope.smsBtn = true;
                $scope.smsForm.country_code = angular.element('#dialCode option:selected').data('country-code');
                Service.httpPost('/account/send-sms', $scope.smsForm, function (response) {
                    if (response.success) {
                        $scope.smsForm = $scope.formObj;
                        $scope.resetForm();//Reset Form
                        UtilityService.showToast('success', Message.getSuccessMessage('sms_sent'));
                    } else {
                        UtilityService.showToast('error', ((response.errors.length) ? response.errors[0].message : Message.getErrorMessage('api_error')));
                    }
                    $scope.smsBtn = false;
                }, function (error) {
                    $scope.smsBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }
        $scope.resetForm = function () {
            $scope.form.$setPristine();
            $scope.form.$setUntouched();
        };

        $scope.requestUs = function () {

            if ($scope.form.$valid) {
                $scope.requestBtn = true;

                Service.httpPost('/account/request-us', {
                    'name': $scope.requestForm.name,
                    'email': $scope.requestForm.email,
                    'phone_number': $scope.requestForm.phone_number,
                    'job_title': $scope.requestForm.job_title,
                    'company_name': $scope.requestForm.company_name,
                    'purchase_item': $scope.requestForm.purchase_item,
                    'tell_us': $scope.requestForm.tell_us,
                }, function (response) {
                    $scope.requestBtn = false;
                    if (response.success) {
                        $scope.requestForm = $scope.contactFormObj;
                        $scope.resetForm()
                        angular.element(document.querySelector("#requestinfo")).removeClass('show');
                        angular.element(document.querySelector("#requestinfo")).modal('hide');
                        UtilityService.showToast('success', Message.getSuccessMessage('submitted_succesfully'));
                    } else {
                        $scope.contactBtn = false;
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                }, function (error) {
                    $scope.contactBtn = false;
                    $scope.requestBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };
        $scope.getDegries = function () {
            Service.httpGet('/list/doctor-degrees', {}, function (response) {
                if (response.success) {
                    $scope.degries = response.data;
                }
            }, function (error) {
            });
        }
        $scope.getTitles = function () {
            Service.httpGet('/list/titles', {}, function (response) {
                if (response.success) {
                    $scope.docTitles = response.data;
                }
            }, function (error) {
            });
        }

        /*
         * Speciality list
         */
        $scope.speciallityList = function () {
            Service.httpGet('/list/speciality', {}, function (response) {
                if (response.success) {
                    $scope.specialities = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', error);
            });
        };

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

        $scope.selectLicenseCountry = function (country_id) {
            $scope.medical_license_city = [];
            if (country_id) {
                $scope.getLicenseStates(country_id);
            } else {
                $scope.states = [];
            }
            $scope.stateName = '';
        };

        $scope.getLicenseStates = function (country_id) {
            angular.element('.selectpicker').selectpicker();
            angular.element('.selectpicker').selectpicker('refresh');
            $scope.stateNameError = false;
            $scope.stateLicenseLoader = true;
            $scope.stateLoader = true;
            //  $scope.pageLoader = true;
            //  $scope.detailDiv = false;
            Service.httpGet('/list/states', country_id, function (response) {
                if (response.success) {

                    $scope.pageLoader = false;
                    //       $scope.detailDiv = true;
                    $scope.states = response.data;
                    // $scope.countryStates = response.data; 
                    ;
                    if (response.data.length > 0) {
                        $scope.isLicenseStateAvailable = true;
                        $scope.isLicenseCityDisable = false;
                    } else {
                        $scope.isLicenseStateAvailable = false;
                        $scope.isLicenseCityDisable = true;
                    }

                } else {
                    $scope.isLicenseStateAvailable = false;
                    $scope.isLicenseCityDisable = true;
                    $scope.states = response.data;
                }
                if (country_id === 159) {
                    $scope.isLicenseCityDisable = true;
                }
                $scope.stateLoader = false;
                $scope.stateLicenseLoader = false;
            }, function (error) {
                $scope.isLicenseStateAvailable = false;
                $scope.isLicenseCityDisable = true;
                $scope.stateLicenseLoader = false;
                $scope.stateLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.countryList = function () {

            Service.httpGet('/list/country', {}, function (response) {
                if (response.success) {
                    $scope.country = response.data;
                    // $scope.doctorForm.country_id = $scope.defaultCountryAndState.country_id;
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
                $scope.doctorSignupLoader = false;
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        if ($state.current.name === 'auth.doctorSignup') {
            $scope.getDegries();
            $scope.getTitles();
            $scope.speciallityList();
            $scope.languageList();
            $scope.countryList();
            $scope.cityList();
        }
        /**
         * Save doctor Info
         */
        $scope.saveDoctor = function () {     
            if(!$scope.doctorForm.accept_terms_condition){
                Service.bootboxAlert('accept_terms_condition');
                return false;
            }
            if ($scope.form.$valid) {
                if (!$scope.isEmailExist && !$scope.isPhoneExist) {
                    $scope.doctorSaveBtn = true;
                    $scope.doctorForm.license_detail = $scope.licenseData($scope.licenseFields);
                    $scope.doctorForm.speciality_id = $scope.doctorForm.specialityIds.toString();
                    $scope.doctorForm.date_of_birth = UtilityService.dbDateFormate($scope.doctorForm.user_dob);
                    $scope.doctorForm.country_code = angular.element('#dialCode option:selected').data('country-code');
                    if ($scope.doctorForm.license_detail.length == 0) {
                        $scope.licenseCountryError = true;
                        $scope.expirationDateError = true;
                        $scope.doctorSaveBtn = false;
                        $scope.cancelBtn = false;
                        return false;
                    }
                    $scope.licenseCountryError = false;
                    $scope.expirationDateError = false; 
                    Service.httpPost('/account/doctor-info', $scope.doctorForm, function (response) {
                        $scope.doctorSaveBtn = false;
                        if (response.success) {
                            UtilityService.showToast('success', Message.getSuccessMessage('submitted_succesfully'));
                            $state.go('root');
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }, function (error) {
                        $scope.doctorSaveBtn = false;
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    });
                } 
            } 
        }

        /**
         * push value of license in licenseArray and and also in licenseFields array for update   
         */
        $scope.addMoreLicenseArray = function () {
            $scope.licenseAlreadyExistError = false;
            $scope.medicalLicenseNumberExist = false;
            $scope.licenseCountryError = $scope.licenseCountry ? false : true;
            $scope.expirationDateError = $scope.expiration_date ? false : true;
            $scope.medicalLicenseError = $scope.medical_license_number ? false : true;
            console.log($scope.licenseCountry)
            if ($scope.licenseCountry === '223' && !$scope.stateName) {
                return false;
            }

            if ($scope.expiration_date && $scope.licenseCountry && $scope.medical_license_number) {
                if ($scope.stateName) {

                    angular.forEach($scope.licenseFields, function (obj) {
                        var d1 = $scope.expiration_date;
                        d1.setHours(0, 0, 0, 0)
                        var d2 = obj.expiration_date;
                        d2.setHours(0, 0, 0, 0)

                        if ($scope.stateName == obj.license_state_id && d1.getTime() === d2.getTime()) {
                            /**
                             * descA already exits
                             */
                            $scope.licenseAlreadyExistError = true;
                        }
                        if ($scope.medical_license_number == obj.medical_license_number) {
                            /**
                             * descA already exits
                             */
                            $scope.licenseAlreadyExistError = true;
                        }
                    })
                } else {

                    angular.forEach($scope.licenseFields, function (obj) {
                        var d1 = $scope.expiration_date;
                        d1.setHours(0, 0, 0, 0)
                        var d2 = obj.expiration_date;
                        d2.setHours(0, 0, 0, 0)

                        if ($scope.licenseCountry == obj.license_country_id && d1.getTime() === d2.getTime()) {
                            /**
                             * descA already exits
                             */
                            $scope.licenseAlreadyExistError = true;

                        }
                        if ($scope.medical_license_number == obj.medical_license_number) {
                            /**
                             * descA already exits
                             */
                            $scope.licenseAlreadyExistError = true;
                        }
                    })
                }

                if (!$scope.licenseAlreadyExistError && !$scope.medicalLicenseNumberExist) {

                    $scope.expirationDateError = false;
                    $scope.stateNameError = false;
                    $scope.licenseCountryError = false;
                    $scope.medicalLicenseError = false;
                    $scope.licenseAlreadyExistError = false;
                    $scope.licenseArray.push({
                        'countryName': UtilityService.angularElementByID("licenseCountry option:selected").text(),
                        'stateName': $scope.stateName ? UtilityService.angularElementByID("stateName option:selected").text() : '',
                        'expiration_date': $scope.expiration_date,
                        'medical_license_number': $scope.medical_license_number,
                        'medical_license_city': $scope.medical_license_city ? $scope.medical_license_city.toString() : ''
                    });
                    $scope.licenseFields.push({
                        'license_country_id': Number($scope.licenseCountry),
                        'license_state_id': Number($scope.stateName) || '',
                        'expiration_date': $scope.expiration_date,
                        'medical_license_number': $scope.medical_license_number,
                        'medical_license_city': $scope.medical_license_city ? $scope.medical_license_city.toString() : ''
                    });
                    $scope.expiration_date = '';
                    $scope.stateName = '';
                    $scope.medical_license_number = '';
                    $scope.medical_license_city = [];
                    $timeout(function () {
                        angular.element('.selectpicker').selectpicker('');
                        angular.element('.selectpicker').selectpicker('refresh');
                    }, 1000);
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('license_already_exist'));
                }
            }

        };
        /**
         * remove value from array 
         */
        $scope.removeLicenseArray = function (index) {
            $scope.licenseArray.splice(index, 1);
            $scope.licenseFields.splice(index, 1);

        };

        $scope.licenseData = function (data) {
            $scope.licenseDataArr = [];
            angular.forEach(data, function (val) {
                console.log(val);
                var date = UtilityService.dbDateFormate(val.expiration_date);
                $scope.licenseDataArr.push({
                    license_country_id: val.license_country_id,
                    license_state_id: val.license_state_id,
                    expiration_date: date,
                    medical_license_number: val.medical_license_number,
                    medical_license_city: val.medical_license_city.toString()
                });
            });
            return $scope.licenseDataArr;
        };
        /**
         * Check uniq usernane
         */
        $scope.checkUserNameExist = function () {
            angular.element("#usernameExist").hide();
            if (!$scope.doctorForm.username) {
                return false;
            }
            Service.httpPost('/user/check-username', {
                username: $scope.doctorForm.username
            }, function (response) {
                if (response.success) {
                    $scope.isUserNameExist = Boolean(response.data);
                    if ($scope.isUserNameExist) {
                        angular.element("#usernameExist").show();
                    } else {
                        angular.element("#usernameExist").hide();
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        /**
         * Check licence is already exiest in array
         */
        $scope.checkMedicalLicenseNumberExist = function () {
            $scope.medicalLicenseNumberExist = false;
            if (!$scope.medical_license_number) {
                return false;
            }

            Service.httpPost('/doctor/check-medical-licence-number', {
                medical_license_number: $scope.medical_license_number
            }, function (response) {
                if (response.success) {
                    $scope.medicalLicenseNumberExist = Boolean(response.data);

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }
        /**
         * Redirect to landing page
         */
        $scope.redirectToHome = function () {
            $scope.redirectBtn = true;
            $timeout(function () {
                $state.go('root');
            }, 1000);

        }
        /**
         * Open request infor
         */
        $scope.openRequestModal = function () {
            angular.element(document.querySelector("#requestinfo")).modal('show');
            $timeout(function () {
                angular.element('.selectpicker').selectpicker('');
                angular.element('.selectpicker').selectpicker('refresh');
            }, 100);
        }
        /**
         * Close request info
         */
        $scope.closeRequestModal = function () {
            angular.element(document.querySelector("#requestinfo")).removeClass('show');
            angular.element(document.querySelector("#requestinfo")).modal('hide');
            $scope.requestForm = angular.copy($scope.requestFormObj);
            $scope.form.$setPristine();
            $scope.form.$setUntouched();

        };

        $scope.bookUrgentcareApp = function () {
            UtilityService.setLocalStorage('urgent_care_data', 1);
            $state.go('auth.login');
        }


        /*
         * Check Email Exist
         */
        $scope.checkEmailExist = function () {
            angular.element("#emailExist").hide();
            if (!$scope.doctorForm.email) {
                return false;
            }
            Service.httpPost('/user/check-email', {
                email: $scope.doctorForm.email,
                userId: ''
            }, function (response) {
                if (response.success) {
                    $scope.isEmailExist = Boolean(response.data);
                    if ($scope.isEmailExist) {
                        angular.element("#emailExist").show();
                    } else {
                        angular.element("#emailExist").hide();
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * Check phone number Exist
         */
        $scope.checkPhoneNumberExist = function () {
            angular.element("#phoneNumberExist").hide();
            if (!$scope.doctorForm.phone_number) {
                return false;
            } 
            Service.httpPost('/account/validate-unique-fields', {
                'clinic_ref_id': '',
                'email': '',
                'username': '',
                'phone_number': $scope.doctorForm.phone_number,
                'social_security_number': '',
                'subscriber_id': '',
                'group_name': ''
            }, function (response) {
                if (response.success) {
                    $scope.isPhoneExist = Boolean(response.data.phone_number);
                    if (response.data.phone_number) {
                        angular.element("#phoneNumberExist").show();
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };



    }
    angular.module('careclixApp.Frontend').controller('FrontendController', ['$scope', '$state', '$rootScope','$location', 'UtilityService', 'Service', '$timeout', '$translatePartialLoader', FrontendController]);
}());