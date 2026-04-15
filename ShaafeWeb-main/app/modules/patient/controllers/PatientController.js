!(function () {
    'use strict';

    function PatientController($scope, $rootScope, $state, $stateParams, $sce, $timeout, $filter, AdminService, Service, UtilityService, UtilityFactory, $translatePartialLoader) {

        $scope.questionnaireDoc = ($stateParams.appointment_id && $stateParams.appointment_id) ? true : false;
        $translatePartialLoader.addPart('patient');
        $scope.patientForm = angular.copy(AdminService.patientForm);
        $scope.alert_on = {email: true, sms: true};
        $scope.country = [];
        $scope.states = [];
        $scope.patiensList = [];
        $scope.surveyFeedBackList = [];
        $scope.currentTimeSlote = [];
        $scope.questionnaireAns = [];
        $scope.isEmailExist = false;
        $scope.isUserNameExist = false;
        $scope.currentPage = 1;
        $scope.detail = {};
        $scope.max = 5;
        $scope.isReadonly = false;
        $scope.mapData = {};
        $scope.appointmentTempData = {};
        $scope.state = $state.current.name;
        $scope.detailDiv = true;
        $scope.insuranceForm = false;
        $scope.userRole = UtilityService.getUserRole();
        $scope.defaultCountryState = UtilityService.defaultCountryAndState();
        $scope.alphabets = UtilityFactory.alphabets();
        $scope.formObj = {
            'new_password': '',
            'confirm_password': ''
        };
        $scope.PasswordForm = angular.copy($scope.formObj);
        $scope.telephoneActive = '';
        $scope.videoActive = '';
        $scope.clinicActive = '';
        $scope.pageLoader = true;
        $scope.isDrReviewShow = false;
        $scope.languages = UtilityFactory.languages(); //added
        $scope.selectedcountry = {};
        $scope.selectedaltcountry = {};
        $scope.selectedfaxcountry = {};
        $scope.subscriberRelationList = [];

        /**
         * @var clinicListpage , clinicTotalPage ,loadingClinic 
         * use for imprve clinic list at time of doctor listing in admin
         */
        $scope.clinicListpage = 1;
        $scope.clinicTotalPage = 0;
        $scope.loadingClinic = false;
        /**
         * @var groupListpage , groupTotalPage ,loadinggroup
         * use for imprve clinic list at time of patient listing in admin
         */
        $scope.groupListpage = 1;
        $scope.groupTotalPage = 0;
        $scope.loadingGroup = false;
        $scope.isSponsor = '';
        $scope.patientIdForGroup = '';
        $scope.addPatientGroupBtn = false;
        /**
         * @var to hold assign group object
         */
        $scope.assignedGroup = {};
        /**
         * @var to hold assign clinic object
         */
        $scope.assignedClinic = {};
        $scope.isExistEasyScript = false;
        
        
        $scope.questionNumFifteenDate = false;
        $scope.questionNumFifteenComment = false;
        $scope.questionNumFourteenComment = false;
        $scope.disabledSaveBtn = false;
        
        

        /*
         * Patient Profile pic Upload nad show
         */
        var fileTypes = ['jpg', 'jpeg', 'png'];
        var files, extension, isSuccess, file;
        var dateObj;
        $scope.patientForm.profile_picture = '';
        $scope.patientForm.temp_logo = '';

        $scope.profilePicUpload = function (event) {
            $scope.patientForm.temp_logo = '';
            $scope.profilePic = true;
            files = event.target.files; //FileList object
            for (var i = 0; i < files.length; i++) {
                file = files[i];
                var reader = new FileReader();
                reader.onload = $scope.imageIsLoaded;
                reader.readAsDataURL(file);

            }
        };
        $scope.imageIsLoaded = function (e) {
            $scope.$apply(function () {
                //  $scope.patientForm.profile_picture = e.target.result;
                $scope.patientForm.temp_logo = e.target.result;
            });
        };

        $scope.receiveAlertOn = function () {
            $scope.patientForm['recieve_alert[email]'] = $scope.alert_on.email;
            $scope.patientForm['recieve_alert[sms]'] = $scope.alert_on.sms;
        }

        $scope.receiveAlertOn();

        /*
         * Create Patient
         */
        $scope.createPatient = function () {

            if ($scope.form.$valid && !$scope.isEmailExist && !$scope.isUserNameExist) {

                $scope.patientForm.date_of_birth = $filter('date')($scope.patientForm.user_dob, "yyyy-MM-dd");
                $scope.patientForm.profile_picture = $scope.profile_picture;
                $scope.patientForm.is_insurence = ($scope.insuranceForm) ? 'yes' : 'no';
                $scope.patientForm.country_code = angular.element('#dialCode option:selected').data('country-code');

                if ($scope.patientForm.alternate_number) {
                    $scope.patientForm.alt_country_code = angular.element('#alternateNumberDialCode option:selected').data('country-code');
                }
                if ($scope.patientForm.fax_number) {

                    $scope.patientForm.fax_country_code = angular.element('#faxNumberDialCode option:selected').data('country-code');
                }

                $scope.patientSaveBtn = true;
                $scope.patientCancelBtn = true;


                Service.httpMultiPart('/patient', $scope.patientForm, function (response) {
                    if (response.success) {
                        $scope.redirectToListing();
                        UtilityService.showToast('success', Message.getSuccessMessage('create_patient'));
                    } else {
                        UtilityService.showToast('error', ((response.errors.length) ? ((response.errors[0]['message']['message'] != undefined) ? response.errors[0]['message']['message'] : response.errors[0]['message']) : Message.getErrorMessage('api_error')));
                    }
                    $scope.patientSaveBtn = false;
                    $scope.patientCancelBtn = false;
                }, function (error) {
                    $scope.patientSaveBtn = false;
                    $scope.patientCancelBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };
        /*
         * Create Patient
         */
        $scope.updatePatient = function () {
            if ($scope.form.$valid && !$scope.isPhoneExist) {
                $scope.patientForm.date_of_birth = $filter('date')($scope.patientForm.user_dob, "yyyy-MM-dd");
                $scope.patientForm.profile_picture = $scope.profile_picture;
                $scope.patientForm.is_insurence = ($scope.insuranceForm) ? 'yes' : 'no';

                /*if ($scope.patientForm.other && $scope.patientForm.language == 'Other') {
                 $scope.patientForm.language = $scope.patientForm.other;
                 } else {
                 $scope.patientForm.other = '';
                 }*/

                $scope.patientForm.country_code = angular.element('#dialCode option:selected').data('country-code');
                ;


                if ($scope.patientForm.alternate_number) {
                    $scope.patientForm.alt_country_code = angular.element('#alternateNumberDialCode option:selected').data('country-code');
                }


                if ($scope.patientForm.fax_number) {
                    $scope.patientForm.fax_country_code = angular.element('#faxNumberDialCode option:selected').data('country-code');
                }

                $scope.patientSaveBtn = true;
                $scope.patientCancelBtn = true;

                Service.httpMultiPart('/patient/update/' + $stateParams.id, $scope.patientForm, function (response) {
                    if (response.success) {
                        $rootScope.user.first_name = $scope.patientForm.first_name;
                        $rootScope.user.last_name = $scope.patientForm.last_name;
                        $scope.redirectToListing();
                        UtilityService.showToast('success', Message.getSuccessMessage('update_patient'));
                    } else {
                        UtilityService.showToast('error', ((response.errors[0].message) ? response.errors[0].message : Message.getErrorMessage('api_error')));
                    }
                    $scope.patientSaveBtn = false;
                    $scope.patientCancelBtn = false;
                }, function (error) {
                    $scope.patientSaveBtn = false;
                    $scope.patientCancelBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };

        /*
         * Country list
         */
        $scope.countryList = function () {
            Service.httpGet('/list/country', {}, function (response) {
                if (response.success) {
                    $scope.country = response.data;
                    if ($state.current.name != 'admin.updatePatientProfile' && $state.current.name != 'patient.updatePatientProfile' && $state.current.name != 'clinic.updatePatientProfile') {
                        $scope.patientForm.country_id = $scope.defaultCountryState.country_id;
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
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



        if ($state.current.name !== 'admin.patientProfile' && $state.current.name !== 'clinic.patientProfile' && $state.current.name !== 'patient.doctor') {
            $scope.countryList();
        }

        $scope.onCountyChange = function (countrySelectId,isSelectCountry){
            $scope.patientForm.state_id = '';
            $scope.getStates(countrySelectId,isSelectCountry);
        }

        /*
         * State list by country id
         */
        $scope.getStates = function (country_id, isSelectCountry) {4
            if (!country_id) {
                $scope.states = [];
                return false;
            }
            
            //  $scope.pageLoader = true;
            // $scope.detailDiv = false;
            $scope.disabledSaveBtn = true;
            $scope.stateLoader = true;
            Service.httpGet('/list/states', country_id, function (response) {
                
                if (response.success) {
                    $scope.pageLoader = false;
                    //   $scope.detailDiv = true
                    $scope.states = response.data;
                    if (($state.current.name === 'admin.updatePatientProfile' || $state.current.name === 'clinic.updatePatientProfile' || $state.current.name === 'patient.updatePatientProfile') && !isSelectCountry) {
                        //$scope.patientForm.state_id = $scope.detail.address[0]['state_id']['id'].toString();
                        $scope.refreshSelectPicker();
                    }
                    if (response.data.length > 0) {
                        $scope.isStateAvailable = true;
                    } else {
                        $scope.isStateAvailable = false;
                    }
                } else {
                    $scope.states = [];
                    $scope.isStateAvailable = false;
                    $scope.patientForm.state_id = '';
                    // UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.stateLoader = false;
                $scope.disabledSaveBtn = false;
            }, function (error) {
                $scope.stateLoader = false;
                $scope.isStateAvailable = false;
                $scope.disabledSaveBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        /*
         * Load state on page load
         */
        if ($state.current.name === 'admin.updatePatientProfile' || $state.current.name === 'clinic.updatePatientProfile' || $state.current.name === 'patient.updatePatientProfile' || $state.current.name === 'admin.createPatientProfile' || $state.current.name === 'clinic.createPatientProfile') {
            $scope.getStates($scope.defaultCountryState.country_id, false);
            $scope.fetchSubscriberRelationList();
        }




        /*
         * Check Email Exist
         */
        $scope.checkEmailExist = function () {
            angular.element("#emailExist").hide();
            if (!$scope.patientForm.email) {
                return false;
            }
            if ($state.current.name === 'patient.updatePatientProfile') {
                var userId = $scope.patientForm.id;
            } else {
                var userId = $scope.patientForm.id;
            }
            Service.httpPost('/user/check-email', {
                email: $scope.patientForm.email,
                userId: userId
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
         * Check Username Exist
         */
        $scope.checkUserNameExist = function () {
            angular.element("#usernameExist").hide();
            if (!$scope.patientForm.username) {
                return false;
            }

            Service.httpPost('/user/check-username', {
                username: $scope.patientForm.username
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

        /*
         * Check insurance policy (subscriber ID)  exists or not
         * using API controller patient , model patientInsurance 
         */
        $scope.checkInsurancePolicy = function () {
            angular.element("#insuranceExist").hide();
            if (!$scope.patientForm.subscriber_id) {
                return false;
            }
            if ($state.current.name === 'patient.updatePatientProfile' || $state.current.name === 'clinic.updatePatientProfile' || $state.current.name === 'admin.updatePatientProfile') {
                var userId = $scope.patientForm.id;
            } else {
                userId = '';
            }
            Service.httpPost('/patient/check-insurance', {
                subscriber_id: $scope.patientForm.subscriber_id,
                userId: userId
            }, function (response) {
                if (response.success) {
                    $scope.isInsuranceExist = Boolean(response.data);
                    if ($scope.isInsuranceExist) {
                        angular.element("#insuranceExist").show();
                    } else {
                        angular.element("#insuranceExist").hide();
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });

        };

        /*
         * Check social security number exists or not
         * using API controller patient , model patientInsurance 
         */
        $scope.checkSocialSecurity = function () {
            angular.element("#socialSecurityExist").hide();
            if (!$scope.patientForm.social_security_number) {
                return false;
            }
            if ($state.current.name === 'patient.updatePatientProfile' || $state.current.name === 'clinic.updatePatientProfile' || $state.current.name === 'admin.updatePatientProfile') {
                var userId = $scope.patientForm.id;
            } else {
                userId = '';
            }
            Service.httpPost('/patient/check-social-security', {
                social_security_number: $scope.patientForm.social_security_number,
                userId: userId
            }, function (response) {
                if (response.success) {
                    $scope.issocialSecurityExist = Boolean(response.data);
                    if ($scope.issocialSecurityExist) {
                        angular.element("#socialSecurityExist").show();
                    } else {
                        angular.element("#socialSecurityExist").hide();
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });

        };
        /*
         * Search patients by alphabets
         */
        $scope.alphabet = '';
        $scope.searchByAlphabet = function (alphabet, index) {
            $scope.alphabet = alphabet;
            angular.forEach($scope.alphabets, function (val) {
                angular.element('.alphabet_' + val).removeClass('active');
            });
            angular.element('.alphabet_' + alphabet).addClass('active');
            $scope.getPatients();
        };
        $scope.resetAll = function () {
            angular.forEach($scope.alphabets, function (val) {
                angular.element('.alphabet_' + val).removeClass('active');
            });
            $scope.alphabetValue = null;
            $scope.alphabet = '';
            $scope.searchUserName = '';
            $scope.isSponsor = '';
            if ($state.current.name === 'admin.patientList') {
                $scope.clinic_id = '';
                $scope.group_id = '';
                $scope.assignedClinic.selected = undefined;
                $scope.assignedGroup.selected = undefined;
            }
            $scope.getPatients();
        };
        /*
         * Get all patients list
         */
        // $scope.alphabetValue = 'A';
        $scope.getPatients = function (page) {
            $scope.patiensList = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = ($scope.selectedPageSize) ? $scope.selectedPageSize : 10;
            var clinic_id = $scope.clinic_id;
            if ($state.current.name === 'nurse.patientList') {
                clinic_id = $rootScope.user.nurse.clinic_id;
            }

            
            var expand = 'user,address,clinic';
            if ($rootScope.user.user_role === 'clinic') {
                var expand = 'user,group';
            }

            Service.httpGet('/patient', {
                page: $scope.currentPage,
                page_size: $scope.selectedPageSize,
                search: $scope.searchUserName,
                clinic_id: clinic_id,
                group_id: $scope.group_id,
                alphabet: $scope.alphabet,
                expand: expand,
                sponsor: ($scope.isSponsor) ? $scope.isSponsor : ''
            }, function (response) {
                if (response.success) {
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    $scope.patiensList = response.data.items;
                    $scope.alphabetValue = null;
                    $scope.noRecordFound = ($scope.patiensList.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
            }, function (error) {
                $scope.listLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });

        };

        if ($rootScope.userRole != 'scheduler' && $rootScope.userRole != 'clinic_admin') {
            if ($state.current.name === 'admin.patientList' || $state.current.name === 'clinic.patientList' || $state.current.name === 'nurse.patientList') {
                $scope.getPatients();
            }
        }

        /*
         * Delete Patient
         */
        $scope.deletePatient = function (index, id) {
            Service.bootboxConfirm('patient_delete', function (response) {
                if (response) {
                    Service.httpDelete('/patient', id, function (response) {
                        if (response.success) {
                            $scope.getPatients($scope.currentPage);
                            UtilityService.showToast('success', Message.getSuccessMessage('delete_patient'));
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }, function (error) {
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    });
                }

            });
        };



        /*
         * Redirect to Listing Page with error message
         */
        $scope.redirectToListing = function () {
            if ($scope.userRole === 'patient') {
                $state.go($scope.userRole + '.patientProfile');
            } else {
                if ($scope.userRole === 'scheduler' || $scope.userRole === 'clinic_admin') {
                    $state.go('clinic.patientList');
                } else
                    $state.go($scope.userRole + '.patientList');
            }
        };
        /*
         * Patient detail
         */
        $scope.patientDetail = function () {

            $scope.pageLoader = true;
            $scope.detailDiv = false;
            Service.httpGet('/patient/' + $stateParams.id, {
                expand: 'user,address,clinic,insurance,cc_emr_mr_no,group'
            }, function (response) {
                if (response.success) {
                    $scope.patientId = response.data.user.id;
                    $scope.profilePic = true;
                    //                    $scope.refreshSelectPicker();
                    if (!response.data) {
                        $scope.redirectToListing();
                    }

                    $scope.detail = response.data;
                    $scope.isExistEasyScript = $scope.detail.easy_script_id || false;
                    //  $scope.viewLanguage   = $scope.detail.user.language; // to view language in patient profile page
                    
                    $scope.setFormData(response.data);
                    
                    $scope.age = UtilityService.calculateAge(response.data.user.date_of_birth);
                    $scope.detailDiv = true;
                } else {
                    $scope.redirectToListing();
                }
                $scope.pageLoader = false;
                $scope.detailDiv = true;
            }, function (error) {
                $scope.pageLoader = false;
                $scope.pageNotFound();
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        if ($state.current.name === 'admin.patientProfile' || $state.current.name === 'admin.updatePatientProfile' || $state.current.name === 'patient.updatePatientProfile' || $state.current.name === 'clinic.patientProfile' || $state.current.name === 'clinic.updatePatientProfile' || $state.current.name === 'doctor.patientProfile') {
            $scope.patientDetail();
        }

        /*
         * Fill form data 
         */
        $scope.setFormData = function (data) {
            $scope.patientForm = data.user;
            $scope.patientForm.country_code = data.user.country_code;
            $scope.patientForm.phone_number = data.user.phone_number;
            $scope.patientForm.phone_number_iso = data.user.phone_number_iso || 'us';

            $scope.patientForm.alt_country_code = data.user.alt_country_code;
            $scope.patientForm.alternate_number = data.user.alternate_number;
            $scope.patientForm.alternate_number_iso = data.user.alternate_number_iso || 'us';

            $scope.patientForm.fax_country_code = data.user.fax_country_code;
            $scope.patientForm.fax_number = data.user.fax_number;
            $scope.patientForm.fax_number_iso = data.user.fax_number_iso || 'us';
            $scope.patientForm.group_name = (data.group) ? data.group.group_name : '';
            if (data.clinic) {
                $scope.patientForm.clinic_id = data.clinic.id
                $scope.getClinicListForm(false, false, true, $scope.patientForm.clinic_id, $scope.setClinicDropDown);
            }
            if (data.group && $rootScope.user.user_role !== 'patient' && $state.current.name !== 'doctor.patientProfile') {

                $scope.patientForm.group_name = data.group.group_name
                $scope.allGroupList(false, false, true, data.group.group_id, $scope.setGroupDropDown);
            }
            $scope.patientForm.temp_logo = data.user.profile_picture_file;
            $scope.profilePic = data.user.profile_picture;
            /*var ifProfilePic = $scope.profilePic.split('/');
             angular.forEach(ifProfilePic, function(val) {
             if (val == 'defaultUser.jpg') {
             $scope.profilePic = false;
             $scope.patientForm.temp_logo = '';
             }
             });*/
            $scope.refreshSelectPicker();
            $scope.patientForm.street = data.address[0]['street'];
            $scope.patientForm.city = data.address[0]['city'];
            $scope.patientForm.zipcode = data.address[0]['zipcode'];
            $scope.user_gender = data.user.gender;
            $scope.patientForm.country_id = (data.address[0]['country_id']) ? data.address[0]['country_id']['country_id'] : '';
            $scope.patientForm.state_id = (data.address[0]['state_id']) ? data.address[0]['state_id']['id'] : '';
            $scope.patientForm.user_dob = UtilityService.convertDateToObject(data.user.date_of_birth); //new Date(data.user.date_of_birth +" 00:00:00");
            
            $scope.settingsAlerts = JSON.parse($scope.patientForm.recieve_alert_on);
            $scope.alert_on.email = ($scope.settingsAlerts.email) ? true : false;
            $scope.alert_on.sms = ($scope.settingsAlerts.sms) ? true : false;

            $scope.patientForm['recieve_alert[email]'] = $scope.alert_on.email;
            $scope.patientForm['recieve_alert[sms]'] = $scope.alert_on.sms;

            $scope.patientForm.state_id = (data.address[0]['state_id']) ? data.address[0]['state_id']['id'] : '';
            if (data.insurance.length) {
                $scope.insuranceChk = true;
                $scope.insuranceForm = true;
                $scope.patientForm.company_name = (data.insurance.length) ? data.insurance[0]['company_name'] : '';
                $scope.patientForm.subscriber_id = (data.insurance.length) ? data.insurance[0]['subscriber_id'] : '';
                $scope.patientForm.subscriber_relationship = (data.insurance.length) ? data.insurance[0]['subscriber_relationship'] : '';
                $scope.patientForm.social_security_number = (data.insurance.length) ? data.insurance[0]['social_security_number'] : '';
            }
            // if ($scope.languages.indexOf($scope.patientForm.language) == -1) {
            //     var other = $scope.patientForm.language;
            //     $scope.patientForm.language = 'Other';
            //     $scope.patientForm.other = other;       
            // }

            if ($scope.defaultCountryState.country_id != $scope.patientForm.country_id) {
                $scope.getStates($scope.patientForm.country_id, true);
            }else{
                $scope.refreshSelectPicker();
            }


        };

        $scope.refreshSelectPicker = function () {
            $timeout(function () {
                angular.element('.select-picker').selectpicker();
                angular.element('.select-picker').selectpicker('refresh');
            }, 1000);
        };


        $scope.uploadCsv = function () {
            $scope.doctorSaveBtn = true;
            if ($scope.validateFile()) {
                Service.httpMultiPart('/patient/upload-csv', {
                    csv_file: $scope.file
                }, function (response) {
                    $scope.doctorSaveBtn = false;
                    if (response.success) {
                        var res = [];
                        $scope.getPatients();
                        if (response.data.skipped == 0) {
                            UtilityService.showToast('success', Message.getSuccessMessage('upload_csv'));
                        } else if (response.data.errors) {
                            var msg = 'total records :' + response.data.total + '<br> processed :' + response.data.processed + '<br> skipped :' + response.data.skipped;
                            UtilityService.showToast('error', msg);
                        }
                    } else {
                        if (response.errors[0].message[0].message) {
                            UtilityService.showToast('error', response.errors[0].message[0].message);
                        } else if (response.errors.errors[0]) {
                            UtilityService.showToast('error', response.errors.errors[0]);
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };

        $scope.uploadWellnetCsv = function () {
            $scope.doctorSaveBtn = true;
            if ($scope.validateFile()) {
                Service.httpMultiPart('/patient/upload-wellnet-csv', {
                    csv_file: $scope.file
                }, function (response) {
                    $scope.doctorSaveBtn = false;
                    if (response.success) {
                        var res = [];
                        $scope.getPatients();
                        if (response.data.skipped == 0) {
                            UtilityService.showToast('success', Message.getSuccessMessage('upload_csv'));
                        } else if (response.data.errors) {
                            var msg = 'total records :' + response.data.total + '<br> processed :' + response.data.processed + '<br> skipped :' + response.data.skipped;
                            UtilityService.showToast('error', msg);
                        }
                    } else {
                        if (response.errors[0].message[0].message) {
                            UtilityService.showToast('error', response.errors[0].message[0].message);
                        } else if (response.errors.errors[0]) {
                            UtilityService.showToast('error', response.errors.errors[0]);
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };


        $scope.validateFile = function () {
            var filename = $scope.file.name;
            var ext = '';
            filename = filename.split('.');
            ext = filename[1];
            if ($scope.file['type'] !== 'application/vnd.ms-excel' && ext !== 'csv') {
                $scope.file = [];
                UtilityService.showToast('error', Message.getErrorMessage('upload_only_csv'));
                $scope.doctorSaveBtn = false;
                return false;
            }
            return true;
        };
        /**
         * function will use for patient to get doctor profile details
         * @param {type} doctorId
         * @returns {doctor profile detail}
         */
        $scope.doctorProfile = function doctorProfile() {
            $scope.pageLoader = true;
            $scope.detailDiv = false;
            Service.httpGet('/doctor/' + $stateParams.id, {}, function (response) {
                if (response.success) {
                    $scope.doctorProfile = response.data;
                    if (response.data.is_online == 1) {
                        $scope.instantPaymentBtn = true;
                    } else {
                        $scope.instantPaymentBtn = false;
                    }
                    $scope.checkRatingIsAvailable(response.data);
                    $scope.mapData = {
                        lat: ((response.data.address.length) ? response.data.address[0].lat : ''),
                        long: ((response.data.address.length) ? response.data.address[0].long : '')
                    };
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
                    $state.go('patient.doctorListing');
                }
                $scope.detailDiv = true;
                $scope.pageLoader = false;
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        if ($state.current.name === 'patient.doctor' && $stateParams.id) {
            $scope.doctorProfile();
        }

        /*
         * Delete Patient profile pic
         */
        $scope.deleteProfilelPic = function () {
            $scope.profilePic = false;
            $scope.profile_picture = 'deleted';
        };

        $scope.checkValidation = function (type) {
            if (type === 'username') {
                angular.element("#userNameExist").hide();
            }
            if (type === 'email') {
                angular.element("#emailExist").hide();
            }
            if (type === 'clinic') {
                angular.element("#invalidClinic").hide();
            }
            if (type === 'phone') {
                angular.element("#phoneNumberExist").hide();
            }
            if (type === 'group') {
                angular.element("#invalidGroup").hide();
            }

        }

        /*
         * Check phone number Exist
         */
        $scope.checkPhoneNumberExist = function () {
            angular.element("#phoneNumberExist").hide();
            if (!$scope.patientForm.phone_number) {

                return false;
            }
            if ($state.current.name === 'patient.updatePatientProfile' || $state.current.name === 'admin.updatePatientProfile' || $state.current.name === 'clinic.updatePatientProfile') {
                var userId = $stateParams.id;
            } else {
                userId = '';
            }
            // var phone_number = UtilityService.getPhoneNumber($scope.phone_number,$scope.selectedcountry.dialCode);
            var phone_number = $scope.patientForm.phone_number
            Service.httpPost('/patient/check-phone-number', {
                phone_number: phone_number,
                userId: userId
            }, function (response) {
                if (response.success) {
                    $scope.isPhoneExist = Boolean(response.data);
                    if ($scope.isPhoneExist) {
                        angular.element("#phoneNumberExist").show();
                    } else {
                        angular.element("#phoneNumberExist").hide();
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });

        };

        $scope.getSpecialities = function (data) {
            var speciality = '';
            if (data) {
                data.forEach(function (val) {
                    var speciality_name = (val.speciality_id.id) ? val.speciality_id.name : '';
                    speciality += speciality_name + ', ';
                });
                return speciality.replace(/,\s*$/, "");
            }
        };

        /*
         * User Unique Validate
         */
        $scope.validatePatient = function (formType) {

            if ($scope.insuranceForm) {
                var subscriberId = $scope.patientForm.subscriber_id;
                var socialSecurityNnumber = $scope.patientForm.social_security_number;
            }

            if ($scope.form.$valid) {

                $scope.patientSaveBtn = true;
                if ($state.current.name === 'admin.updatePatientProfile' || $state.current.name === 'clinic.updatePatientProfile') {
                    var patientId = $scope.patientId;

                } else if ($state.current.name === 'patient.updatePatientProfile') {
                    patientId = $rootScope.user.id;
                }
                // var phone_number                            = UtilityService.getPhoneNumber($scope.phone_number,$scope.selectedcountry.dialCode);
                var phone_number = $scope.patientForm.phone_number;
                var group_name = $scope.patientForm.group_name;
                if ($rootScope.user.user_role === 'clinic') {
                    group_name = '';
                }
                Service.httpPost('/account/validate-unique-fields', {
                    'id': patientId,
                    'clinic_ref_id': $scope.patientForm.clinic_id,
                    'email': $scope.patientForm.email,
                    'username': $scope.patientForm.username,
                    'phone_number': phone_number,
                    'social_security_number': socialSecurityNnumber,
                    'subscriber_id': subscriberId,
                    'group_name': group_name
                }, function (response) {
                    if (response.success) {
                        if (validateForm(response.data, formType)) {
                            if (formType === 'create') {
                                $scope.createPatient();
                            } else {
                                $scope.updatePatient();
                            }
                        } else {
                            $scope.patientSaveBtn = false;
                        }
                    } else {
                        $scope.patientSaveBtn = false;
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                }, function (error) {
                    $scope.patientSaveBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };

        function validateForm(data, formType) {
            var validate = true;
            angular.element("#invalidClinic").hide();
            angular.element("#invalidGroup").hide();
            angular.element("#emailExist").hide();
            angular.element("#userNameExist").hide();
            angular.element("#insuranceExist").hide();
            angular.element("#socialSecurityExist").hide();
            if (data.email && formType === 'create') {
                validate = false;
                angular.element("#emailExist").show();
            }
            if (data.username && formType === 'create') {
                validate = false;
                angular.element("#userNameExist").show();
            }
            if (data.phone_number) {
                angular.element("#phoneNumberExist").show();
                validate = false;
            }
            if (data.subscriber_id) {
                angular.element("#insuranceExist").show();
                validate = false;
            }
            if (!data.group_name) {
                angular.element("#invalidGroup").show();
                validate = false;
            }
            if (data.social_security_number) {
                angular.element("#socialSecurityExist").show();
                validate = false;
            }
            $scope.patientSaveBtn = false;
            return validate;
        }
        /*
         * Patient Survey list
         */
        $scope.patientSurveyFeedBack = function () {
            $scope.surveyFeedBackList = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            Service.httpGet('/patient/' + $stateParams.id + '/question-answers', {
                expand: 'question_answer'
            }, function (response) {
                if (response.success) {
                    $scope.surveyFeedBackList = response.data.items;
                    $scope.noRecordFound = (response.data.items.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
            }, function (error) {
                $scope.listLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.getPatientFiles = function (page) {
            $scope.$broadcast('getFiles', 'clinic');
        };

        /*
         * change status of patients (active or inactive)
         */

        $scope.loadSwitch = function () {
            angular.element('.my-checkbox').bootstrapSwitch({
                onSwitchChange: function (event, state) {
                    event.preventDefault();
                    var id = angular.element(this).data("id");
                    if (id) {
                        $scope.changeStatus(state, id);
                    }
                }
            });
        };


        /**
         * Function will use by admin for update patient password in the system 
         * @param type $stateParams.id that is patient id
         * @param type $scope.PasswordForm that contain new password of the clinic
         * @return boolean true||false 
         */
        $scope.adminPasswordUpdate = function () {
            if ($scope.form.$valid) {
                $scope.changeBtn = true;
                Service.httpPost('/patient/update-password/' + $stateParams.id, $scope.PasswordForm, function (response) {
                    if (response.success) {
                        $scope.changeBtn = false;
                        $scope.PasswordForm = $scope.formObj;
                        $scope.form.$setPristine();
                        $scope.form.$setUntouched();
                        UtilityService.showToast('success', Message.getSuccessMessage('password_successfully_updated'));
                    } else {
                        $scope.changeBtn = false;
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                }, function (error) {
                    $scope.changeBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };


        $scope.changeStatus = function (status, id) {
            status = (status) ? 'active' : 'inactive';
            Service.httpPost('/patient/change-status', {
                status: status,
                id: id
            }, function (response) {
                if (response.success) {
                    UtilityService.showToast('success', Message.getSuccessMessage('status_changed'));

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*----------------------------------Doctor Detail Page Appointment Booking-----------------------------------------*/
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
            $rootScope.$broadcast("schedules", {
                dateObj: dateObj,
                doctor_id: $stateParams.id
            });
        };
        if ($state.current.name === 'patient.doctor') {
            $timeout(function () {
                $scope.getAppointmentSlotes(false, false);
            }, 500);
        }
        /*
         * Select Time Slot
         */
        $scope.selectTimeSlot = function (slot, duration, scheduleIndex, doctor_schedule_id) {

            var bookingDateTime = UtilityService.dbDateFormate(dateObj) + ' ' + slot;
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

            $scope.currentTimeSlote = [];
            $scope.appointmentTempData.instantBookingStatus = false;
            $scope.appointmentTempData.date = UtilityService.dbDateFormate(bookingDateTimeObj);
            $scope.appointmentTempData.start_time = bookingDateTime;
            $scope.appointmentTempData.end_time = UtilityService.dbDateFormate(bookingDateTimeObj) + ' ' + UtilityService.addMinuteInTime(slot, duration);
            $scope.appointmentTempData.doctor_schedule_id = doctor_schedule_id;
            $scope.currentTimeSlote[slot + '-' + scheduleIndex + '-' + duration] = "current";
            UtilityService.angularElementByID('communMode').modal('show');
        };

        $scope.selectModeOfCommunication = function (commMode) {
            $scope.appointmentTempData.mode = commMode;
            $scope.telephoneActive = (commMode === 'phone') ? 'active' : '';
            $scope.videoActive = (commMode === 'video') ? 'active' : '';
            $scope.clinicActive = (commMode === 'clinic') ? 'active' : '';
            $scope.bookAppointmentBtn = true;0
        };

        $scope.bookAnAppointment = function () {
            UtilityService.angularElementByID('communMode').modal('hide');
            UtilityService.setLocalStorage('appointmentTempData', $scope.appointmentTempData);
            $timeout(function () {
                $state.go('patient.doctDetailBookAptment', {
                    id: $stateParams.id
                });
            }, 500);
        };


        $scope.instantBooking = function (step) {
            $scope.appointmentTempData.date_time = UtilityService.currentDateTime();
            $scope.appointmentTempData.instantBookingStatus = true;

            UtilityService.angularElementByID('communMode').modal('show');
        };


        $scope.getQuestionnaireAnswers = function () {
            $scope.noQuestionnaireFound = false;
            $scope.questionnaireLoader = true;
            $scope.questionnaireAns = {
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
            var doctor_id = $scope.$parent.user.doctors[0].id,
                    patient_id = $stateParams.id;
            var appointment_id = $stateParams.appointment_id || false;
            Service.httpGet('/patient/patient-questionnaire-ans', {
                doctor_id: doctor_id,
                patient_id: patient_id,
                appointment_id: appointment_id, 
                expand: 'question'
            }, function (response) {
                if (response.success) {
                    response.data.forEach(function (data) {
                        if (data.question.id === 1 || data.question.id === 2 || data.question.id === 3) {
                            $scope.questionnaireAns.questionRowOne.push(data);
                        }
                        if (data.question.id == 4 || data.question.id == 5) {
                            $scope.questionnaireAns.questionRowTwo.push(data);
                        }
                        if (data.question.id == 6) {
                            $scope.questionnaireAns.questionRowThree.push(data);
                        }
                        if (data.question.id == 7) {
                            $scope.questionnaireAns.questionRowFour.push(data);
                        }
                        if (data.question.id == 8) {
                            $scope.questionnaireAns.questionRowFive.push(data);
                        }
                        if (data.question.id == 9) {
                            $scope.questionnaireAns.questionRowSix.push(data);
                        }
                        if (data.question.id == 10) {
                            $scope.questionnaireAns.questionRowSeven.push(data);
                        }
                        if (data.question.id == 11) {
                            $scope.questionnaireAns.questionRowEight.push(data);
                        }
                        if (data.question.id == 12) {
                            $scope.questionnaireAns.questionRowNine.push(data);
                        }
                        if (data.question.id == 13) {
                            $scope.questionnaireAns.questionRowTen.push(data);
                        }
                        if (data.question.id == 14) {
                            $scope.questionnaireAns.questionRowEleven.push(data);                            
                            $scope.questionNumFourteenComment = false;                            
                            angular.forEach($scope.questionnaireAns.questionRowEleven[0].answer,function(val,key){
                               if(val.option=='yes'){
                                   $scope.questionNumFourteenComment = true;                               
                               }
                                
                            });
                        }
                        if (data.question.id == 15) {
                            $scope.questionnaireAns.questionRowTwelve.push(data);
                            angular.forEach($scope.questionnaireAns.questionRowTwelve[0].answer,function(val,key){
                               if(val.option=='yes'){
                                   $scope.questionNumFifteenDate = true;
                                   $scope.questionNumFifteenComment = true;
                               }
                                
                            });
                        }
                        if (data.question.id == 16) {
                            $scope.questionnaireAns.questionRowThirteen.push(data);
                        }
                        if (data.question.id == 17) {
                            
                            $scope.questionnaireAns.questionRowFourteen.push(data);
                        }
                    });
                    $scope.noQuestionnaireFound = (response.data.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.questionnaireLoader = false;
            }, function (error) {
                $scope.questionnaireLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.getPatientRadiology = function () {
            $scope.listLoader = true;
            Service.httpGet('/patient/' + $stateParams.id + '/encrypted-code', {}, function (response) {
                if (response.success) {
                    //                    $scope.surveyFeedBackList = response.data.items;
                    var url = 'https://careclix.dicomgrid.com/api/v3/link/external?u=c0403ee4-e63b-466d-b97c-7cc93dfdf1e6&v=' + response.data;
                    $scope.radiologyUrl = $sce.trustAsResourceUrl(url);
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
            }, function (error) {
                $scope.listLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
            //            var url = 'https://careclix.dicomgrid.com/api/v3/link/redirect?uuid=ff9db4b8-8bf2-45a2-a1bf-ca303236bd20&email_address=ccintegration@ambrahealth.com&suppress_notification=1&integration_key=Case'+ $scope.user.id;


        };

        $scope.checkRatingIsAvailable = function (data) {
            var array = [];
            angular.forEach(data.clinic, function (element) {
                array.push(element);
            });
            angular.forEach(array, function (clinicData) {
                if (clinicData.clinic_id.id === $rootScope.user.patients[0].clinic_id.id) {
                    if (clinicData.clinic_id.is_reviewed === 0 && data.doctorreviews.total_reviews >= 1) {
                        $scope.isDrReviewShow = true;
                        $timeout(function () {
                            UtilityService.angularElementByID('isDrReviewId').removeClass('ng-hide');
                            UtilityService.angularElementByID('isDrReviewId1').removeClass('ng-hide');
                        }, 200);

                    } else {
                        $scope.isDrReviewShow = false;
                    }
                } else {
                    $scope.isDrReviewShow = false;
                }

            });

        };


        /**
         * @descriptionH fun() will use to get clinic list when state is admin.patientList
         * @param {type} $select
         * @param {type} $event
         * @param {type} open
         * @param {type} callback
         * @returns {clinic list}
         */
        $scope.allClinicsList = function ($select, $event, open, callback) {
            if (open) {

                if ($select) {
                    $scope.enableSelectLoader($select);
                }
                var searchKeyword = '';
                var apiUrl = '/clinic';
                
                if (!$event) {
                    $scope.clinicListpage = 1;
                    $scope.slectedClinics = [];

                } else {
                    $event.stopPropagation();
                    $event.preventDefault();
                    $scope.clinicListpage++;
                }

                if ($select) {
                    searchKeyword = $select.search;
                }
                var param =
                        {
                            page: $scope.clinicListpage,
                            page_size: 30,
                            search: searchKeyword
                        }
                if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') {
                    apiUrl = '/clinic-admin/get-sch-clinic-list';
                    param.is_favorite = true;
                }
                $scope.loadingClinic = true;
                $timeout(function () {
                    Service.httpGet(apiUrl, param, function (response) {
                        if ($select) {
                            $scope.disableSelectLoader($select)
                        }
                        if (response.success) {
                            if (response.data.items.length > 0) {
                                $scope.slectedClinics = $scope.slectedClinics.concat(response.data.items);
                                $scope.clinicTotalPage = response.data._meta.pageCount;
                            }

                            if (callback) {
                                callback();
                            }
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                        $scope.loadingClinic = false;
                    }, function (error) {
                        UtilityService.showToast('error', error);
                    });
                }, 10);
            }
        };

        if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') {
            if ($state.current.name === 'clinic.patientList') {
                $scope.allClinicsList(false, false, true, function () {
                    if ($scope.slectedClinics.length > 0) {
                        $scope.assignedClinic.selected = $scope.slectedClinics[0];
                        $scope.clinic_id = $scope.slectedClinics[0].id;
                        $scope.getPatients();

                    }
                });
            }
        }

        /**
         * @descH functoin will to call patients list by selected clinic
         * @param {type} item
         * @param {type} model
         * @returns call patients list by clinic
         */
        $scope.onSelectCallback = function (item, model) {
            $scope.clinic_id = item ? item.id : '';
            $scope.getPatients();
        }



        /**
         * @var 
         */
        $scope.patientFormClinic = {};
        $scope.clinicListFormpage = 1;
        $scope.clinicFormTotalPage = 0;
        $scope.loadingClinicForm = false;
        $scope.clinicListForm = [];

        /**
         * @descA used to fetch clinic list for add patient form
         */
        $scope.getClinicListForm = function ($select, $event, open, clinic_id, callback) {
            if (open) {
                var searchKeyword = '';
                var apiUrl = '/clinic';

                if (!$event) {
                    $scope.clinicListFormpage = 1;
                    $scope.clinicListForm = [];

                } else {
                    $event.stopPropagation();
                    $event.preventDefault();
                    $scope.clinicListFormpage++;
                }

                if ($select) {
                    searchKeyword = $select.search;
                }
                var param =
                        {
                            page: $scope.clinicListFormpage,
                            page_size: 30,
                            clinic_id: clinic_id || '',
                            search: searchKeyword,
                        }
                if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') {
                    apiUrl = '/clinic-admin/get-sch-clinic-list';
                    param.is_favorite = true;
                }

                $timeout(function () {
                    $scope.loadingClinicForm = true;
                    Service.httpGet(apiUrl, param, function (response) {
                        if (response.success) {
                            if (response.data.items.length > 0) {
                                $scope.clinicListForm = $scope.clinicListForm.concat(response.data.items);
                                $scope.clinicFormTotalPage = response.data._meta.pageCount;
                            }

                            if (callback) {
                                callback();
                            }
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                        $scope.loadingClinicForm = false;
                    }, function (error) {
                        UtilityService.showToast('error', error);
                    });
                }, 10);
            }
        };

        $scope.setClinicDropDown = function () {
            angular.forEach($scope.clinicListForm, function (obj) {
                if ($scope.patientForm.clinic_id == obj.id) {
                    $scope.patientFormClinic.selected = obj;
                }
            });
        }
        $scope.setGroupDropDown = function () {
            angular.forEach($scope.slectedGroup, function (obj) {
                if ($scope.patientForm.group_name == obj.group_name) {
                    $scope.assignedGroup.selected = obj;
                }
            });
        }

        $scope.onClinicSelectForm = function (item, model) {
            $scope.patientForm.clinic_id = item.id;
            $scope.assignedGroup.selected = undefined;
            /**
             * When clinic unselect at the time of update or add new patient by admin clinic admin or a clinic
             */
            if ($scope.patientForm) {
                $scope.patientForm.group_name = '';
            }

        }

        $scope.download = function (data) {
            var link = document.createElement('a');
            link.href = data.file_path;
            link.download = data.original_name;
            link.dispatchEvent(new MouseEvent('click'));
        }

        $scope.enableSelectLoader = function ($select) {
            $select.spinnerEnabled = true;
            $select.refreshing = true;
        };
        $scope.disableSelectLoader = function ($select) {
            $select.spinnerEnabled = false;
        };



        /**
         * @descriptionH fun() will use to get group list when state is admin.patientList
         * This fuction also use when create a patient by admin state admin.createPatientProfile 
         * This fuction also use when create a patient by clinic admin state admin.createPatientProfile 
         * This fuction also use when create a patient by clinic state admin.createPatientProfile 
         * @param {type} $select
         * @param {type} $event
         * @param {type} open
         * @param {type} callback
         * @returns {group list}
         */
        $scope.allGroupList = function ($select, $event, open, group_id, callback) {

            angular.element('.ui-select-no-choice').hide();
            var clinic_id = ($scope.clinic_id) ? $scope.clinic_id : '';
            if ($rootScope.user.user_role === 'clinic') {
                clinic_id = $rootScope.user.clinics[0].id;
            }
            
            if ($state.current.name === 'admin.createPatientProfile' || $state.current.name === 'admin.updatePatientProfile' || $scope.user.user_role == 'scheduler' || $scope.user.user_role == 'clinic_admin') {
                clinic_id = $scope.patientForm.clinic_id;
                if (!clinic_id) {
                    return false;
                }

            }
            if (open) {
                if ($select) {
                    $scope.enableSelectLoader($select);
                }
                var searchKeyword = '';
                var apiUrl = '/group';
                if (!$event) {
                    $scope.groupListpage = 1;
                    $scope.slectedGroup = [];
                } else {
                    $event.stopPropagation();
                    $event.preventDefault();
                    $scope.groupListpage++;
                }

                if ($select) {
                    searchKeyword = $select.search;
                }
                var param =
                        {
                            page: $scope.groupListpage,
                            page_size: 30,
                            search: searchKeyword,
                            clinic_id: clinic_id,
                            group_id: group_id || '',
                        }
                if (clinic_id) {

                    $timeout(function () {

                        $scope.loadinggroup = true;
                        Service.httpGet(apiUrl, param, function (response) {
                            if ($select) {
                                $scope.disableSelectLoader($select)
                            }
                            if (response.success) {
                                if (response.data.items.length > 0) {
                                    $scope.slectedGroup = $scope.slectedGroup.concat(response.data.items);
                                    $scope.groupTotalPage = response.data._meta.pageCount;
                                } else {
                                    angular.element('.ui-select-no-choice').show();
                                }
                                if (callback) {
                                    callback();
                                }
                            } else {
                                UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                            }
                            $scope.loadingGroup = false;
                        }, function (error) {
                            UtilityService.showToast('error', error);
                        });
                    }, 10);
                }

            }
        };

        /**
         * @descH functoin will to call when select a group from list
         * @param {type} item
         * @param {type} model
         * @returns call patients list by group
         */
        $scope.onSelectGroup = function (item, model) {
            $scope.group_id = item ? item.id : '';
            if ($rootScope.user.user_role === 'admin') {
                $scope.getPatients();
            }

        }
        /**
         * @descH functoin will to call create a group
         * @param {type} item
         * @param {type} model
         * @returns call patients list by group
         */
        $scope.onSelectGroupName = function (item, model) {
            if (item) {
                $scope.patientForm.group_name = (item.group_name) ? item.group_name : '';
            } else {
                $scope.patientForm.group_name = '';
            }


        }

        $scope.openGroupListPopup = function (patient_id) {
            $scope.assignedGroup.selected = undefined;
            $scope.group_id = '';
            if (patient_id) {
                $scope.patientIdForGroup = patient_id;
                UtilityService.angularElementByID('groupModal').modal('show');
            }

        }

        $scope.savePatientInGroup = function () {
            if ($scope.patientIdForGroup && $scope.group_id) {
                $scope.addPatientGroupBtn = true;
                var params = {
                    checked_patient_ids: $scope.patientIdForGroup,
                    un_checked_patient_ids: '',
                    group_id: $scope.group_id,
                }
                Service.httpGet('/group/update-patient-of-group', params, function (response) {
                    if (response.success) {
                        $scope.group_id = '';
                        $scope.getPatients($scope.currentPage);
                        UtilityService.showToast('success', Message.getSuccessMessage('patient_added'));
                        UtilityService.angularElementByID('groupModal').modal('hide');
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.addPatientGroupBtn = false;
                }, function (error) {
                    UtilityService.showToast('error', error);
                });
            } else {
                UtilityService.showToast('error', Message.getErrorMessage('select_group_and_patient'));
            }
        }

    }


    angular.module('careclixApp.Patient').controller('PatientController', ['$scope', '$rootScope', '$state', '$stateParams', '$sce', '$timeout', '$filter', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory', '$translatePartialLoader', PatientController]);
    /*selectCountryPlaceontop*/
}());