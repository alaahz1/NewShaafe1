!(function () {
    'use strict';

    function DoctorController($scope, $rootScope, $state, $stateParams, $timeout, $filter, AdminService, Service, UtilityService, UtilityFactory, $translatePartialLoader) {

        $translatePartialLoader.addPart('doctor');
        $scope.doctorForm = angular.copy(AdminService.doctorForm);
        $scope.licenseFields = [];
//        $scope.degries = angular.copy(UtilityFactory.degries());
        $scope.defaultCountryAndState = UtilityService.defaultCountryAndState();
        $scope.mode_of_appointment = {
            clinic: false,
            video: false,
            phone: false
        };
        $scope.userRole = UtilityService.getUserRole();
        $scope.states = [];
        $scope.country = [];
        $scope.countryStates = [];
        $scope.opend = [];
        $scope.specialities = [];
        $scope.doctorList = [];
        $scope.clinicList = [];
        $scope.languageArray = [];
        $scope.cityArray = [];
        $scope.medical_license_city = [];
        $scope.reason_for_visit = 1;
        $scope.update_questionnaire = 1;
        $scope.payment_mode = 'paid';
        $scope.scheduler_controlled = false;
        $scope.easy_script_status = false;
        $scope.isEmailExist = false;
        $scope.isUserNameExist = false;
        $scope.isPhoneExist = false;
        $scope.isnpiExist = false;
        $scope.medicalLicenseNumberExist = false;
        $scope.medical_license_number = '';
        $scope.medicalLicenseError = false;
        $scope.currentPage = 1;
        $scope.detail = {};
        $scope.state = $state.current.name;
        $scope.detailDiv = true;
        $scope.viewProfile = viewProfile;
        $scope.licenseArray = [];
        $scope.formObj = {
            new_password: '',
            confirm_password: ''
        };
        $scope.PasswordForm = angular.copy($scope.formObj);
        $scope.alphabets = UtilityFactory.alphabets();
        $scope.csvbtnshow = true;
        $scope.doctorForm.is_insurance_accept = false;
        $scope.selectedcountry = {};
        $scope.selectedaltcountry = {};
        $scope.slectedClinics = [];
        // $scope.pageLoader = true;

        $scope.countryLimit = 10;
        /**
         * @var clinicListpage , clinicTotalPage ,loadingClinic 
         * use for imprve clinic list at time of doctor listing in admin
         */
        $scope.clinicListpage = 1;
        $scope.clinicTotalPage = 0;
        $scope.loadingClinic = false;

        /*
         * Doctor Profile pic Upload and show
         */
        $scope.doctorForm.profile_picture = '';
        $scope.doctorForm.temp_logo = '';
        $scope.disabledSaveBtn = false;

        /**
         * @var to hold assign clinic object
         */
        $scope.assignedClinic = {};
        
        $scope.profilePicUpload = function (event) {
            $scope.doctorForm.temp_logo = '';
            $scope.profilePic = true;
            var files = event.target.files; //FileList object
            for (var i = 0; i < files.length; i++) {
                var file = files[i];
                var reader = new FileReader();
                reader.onload = $scope.imageIsLoaded;
                reader.readAsDataURL(file);
            }
        };
        $scope.imageIsLoaded = function (e) {

            $scope.$apply(function () {
                //  $scope.doctorForm.profile_picture = e.target.result;
                $scope.doctorForm.temp_logo = e.target.result;
            });
        };
        $scope.signaturePicUpload = function (event) {
            $scope.doctorForm.signature = '';
            $scope.signaturePic = true;
            var files = event.target.files; //FileList object
            for (var i = 0; i < files.length; i++) {
                var file = files[i];
                var reader = new FileReader();
                reader.onload = $scope.signatureIsLoaded;
                reader.readAsDataURL(file);
            }
        };
        $scope.signatureIsLoaded = function (e) {

            $scope.$apply(function () {
                //  $scope.doctorForm.profile_picture = e.target.result;
                $scope.doctorForm.signature = e.target.result;
            });
        };


        Service.httpGet('/doctor/degrees', {}, function (response) {
            if (response.success) {
                $scope.degries = response.data;
            }
        }, function (error) {
        });
        Service.httpGet('/doctor/titles', {}, function (response) {
            if (response.success) {
                $scope.docTitles = response.data;
            }
        }, function (error) {
        });


        /*
         * Create Clinic
         */
        $scope.createDoctor = function () {
            $scope.doctorForm.speciality_id = $scope.doctorForm.specialityIds.toString();
            $scope.doctorForm.profile_picture = $scope.user_pic;
            $scope.doctorForm.license_detail = $scope.licenseData($scope.licenseFields);
            $scope.doctorForm.mode_of_appointment = $scope.getCommunicationMode();
            $scope.doctorForm.reason_for_visit = $scope.reason_for_visit;
            $scope.doctorForm.update_questionnaire = $scope.update_questionnaire;
            $scope.doctorForm.payment_mode = $scope.payment_mode;
            $scope.doctorForm.scheduler_controlled = ($scope.scheduler_controlled) ? 1 : 0;
            $scope.doctorForm.easy_script_status = ($scope.easy_script_status) ? 1 : 0;
            $scope.doctorForm.date_of_birth = UtilityService.dbDateFormate($scope.doctorForm.user_dob);
            $scope.doctorForm.clinic_id = ($rootScope.user.user_role === 'clinic') ? $rootScope.user.clinics[0].id : $scope.doctorForm.clinicIds.toString();
            $scope.doctorForm.speciality_id = $scope.doctorForm.specialityIds.toString();
            $scope.doctorForm.language_id = $scope.doctorForm.languageIds.toString();
            if ($state.current.name == 'clinic.createDoctorProfile' || $state.current.name == 'clinic.updateDoctorProfile') {
                $scope.doctorForm.is_insurance_accept = ($scope.acceptInsurance) ? 1 : 0;
            }
            $scope.doctorSaveBtn = true;
            $scope.cancelBtn = true;

            if ($scope.user.user_role === 'scheduler') {
                $scope.doctorForm.clinic_id = $rootScope.user.clinics[0].id;
            }

            if ($scope.user.user_role === 'clinic' || $scope.user.user_role === 'scheduler' || $scope.user.user_role === 'clinic_admin') {
                $scope.doctorForm.mode_of_appointment = "phone,clinic,video";
            }
            if ($scope.doctorForm.license_detail.length == 0) {
                $scope.licenseCountryError = true;
                $scope.expirationDateError = true;
                $scope.doctorSaveBtn = false;
                $scope.cancelBtn = false;
                return false;
            }
            $scope.doctorForm.country_code = angular.element('#dialCode option:selected').data('country-code');

            if ($scope.doctorForm.alternate_number) {
                $scope.doctorForm.alt_country_code = angular.element('#alternateNumberDialCode option:selected').data('country-code');
            }

            $scope.licenseCountryError = false;
            $scope.expirationDateError = false;

            Service.createDoctor('/doctor', $scope.doctorForm, function (response) {
                if (response.success) {
                    if ($scope.user.user_role === 'scheduler' || $scope.user.user_role === 'clinic_admin') {
                        $state.go('clinic.doctorList');
                    } else {
                        $state.go($scope.userRole + '.doctorList');
                    }
                    UtilityService.showToast('success', Message.getSuccessMessage('create_doctor'));
                } else {

                    if (response.errors[0].message[0].message) {

                        UtilityService.showToast('error', ((response.errors.length) ? response.errors[0].message[0].message : Message.getErrorMessage('api_error')));
                    } else {
                        UtilityService.showToast('error', ((response.errors.length) ? response.errors[0].message : Message.getErrorMessage('api_error')));
                    }
                }
                $scope.doctorSaveBtn = false;
                $scope.cancelBtn = false;
            }, function (error) {
                $scope.doctorSaveBtn = false;
                $scope.cancelBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * Update Doctor
         */
        $scope.updateDoctor = function () {

            if ($state.current.name === 'doctor.editProfile') {
                $scope.doctor_id = $scope.doctorForm.id || $rootScope.user.doctors[0].id;
            } else {
                $scope.doctor_id = $stateParams.id;
            }
            $scope.doctorData = UtilityService.deleteObjectKey($scope.doctorForm, ["address", "clinic", "license", "user", "speciality", "id"]);
            $scope.doctorData.profile_picture = $scope.user_pic;
            $scope.doctorData.license_detail = $scope.licenseData($scope.licenseFields);
            $scope.doctorData.mode_of_appointment = $scope.getCommunicationMode();
            $scope.doctorData.reason_for_visit = $scope.reason_for_visit;
            $scope.doctorData.update_questionnaire = $scope.update_questionnaire;
            $scope.doctorData.payment_mode = $scope.payment_mode;
            $scope.doctorData.scheduler_controlled = ($scope.scheduler_controlled) ? 1 : 0;
            $scope.doctorData.easy_script_status = ($scope.easy_script_status) ? 1 : 0;
            $scope.doctorData.date_of_birth = UtilityService.dbDateFormate($scope.doctorForm.user_dob);
            $scope.doctorForm.clinic_id = ($rootScope.user.user_role === 'clinic') ? $rootScope.user.clinics[0].id.toString() : $scope.doctorForm.clinicIds.toString();
            $scope.doctorData.speciality_id = $scope.doctorForm.specialityIds.toString();
            $scope.doctorData.language_id = $scope.doctorForm.languageIds.toString();
            $scope.doctorSaveBtn = true;
            $scope.cancelBtn = true;
            if ($state.current.name == 'clinic.createDoctorProfile' || $state.current.name == 'clinic.updateDoctorProfile') {
                $scope.doctorForm.is_insurance_accept = ($scope.acceptInsurance) ? 1 : 0;
            }
            if ($scope.user.user_role === 'scheduler') {
                $scope.doctorForm.clinic_id = $rootScope.user.clinics[0].id.toString();
            }
            $scope.doctorData.fees = $scope.doctorForm.fees;
            if ($scope.user.user_role === 'clinic' || $scope.user.user_role === 'scheduler' || $scope.user.user_role === 'clinic_admin') {
                $scope.doctorForm.mode_of_appointment = "phone,clinic,video";
            }
            if ($scope.doctorData.license_detail.length == 0) {
                $scope.licenseCountryError = true;
                $scope.expirationDateError = true;
                $scope.doctorSaveBtn = false;
                $scope.cancelBtn = false;
                return false;
            }

            $scope.doctorData.country_code = angular.element('#dialCode option:selected').data('country-code');

            if ($scope.doctorForm.alternate_number) {
                $scope.doctorForm.alt_country_code = angular.element('#alternateNumberDialCode option:selected').data('country-code');
            }
            $scope.licenseCountryError = false;
            $scope.expirationDateError = false;
            delete $scope.doctorForm.signature;
            Service.createDoctor('/doctor/update/' + $scope.doctor_id, $scope.doctorForm, function (response) {
                if (response.success) {
                    if ($state.current.name === 'doctor.editProfile') {
                        $rootScope.user.first_name = $scope.doctorData.first_name;
                        $rootScope.user.last_name = $scope.doctorData.last_name;
                        $rootScope.user.profile_picture = response.data.user.profile_picture;
                    }
                    if ($state.current.name === 'doctor.editProfile') {

                        UtilityService.showToast('success', Message.getSuccessMessage('profile_update'));
                        //                        $state.go('doctor.todaySchedule');
                        $state.go('doctor.doctorProfile', {
                            id: $rootScope.user.doctors[0].id
                        })
                    } else {
                        if ($scope.user.user_role === 'scheduler' || $scope.user.user_role === 'clinic_admin') {
                            $state.go('clinic.doctorList');
                        } else {
                            $state.go($scope.userRole + '.doctorList');
                        }
                        UtilityService.showToast('success', Message.getSuccessMessage('update_doctor'));
                    }
                } else {

                    if (response.errors[0].message[0].message != undefined) {
                        UtilityService.showToast('error', ((response.errors.length) ? response.errors[0].message[0].message : Message.getErrorMessage('api_error')));
                    } else {
                        UtilityService.showToast('error', ((response.errors.length) ? response.errors[0].message : Message.getErrorMessage('api_error')));
                    }
                }
                $scope.doctorSaveBtn = false;
                $scope.cancelBtn = false;
            }, function (error) {
                $scope.doctorSaveBtn = false;
                $scope.cancelBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * Get Communication mode
         */
        $scope.getCommunicationMode = function () {
            $scope.comArr = [];
            Object.keys($scope.mode_of_appointment).forEach(function (val) {
                if ($scope.mode_of_appointment[val]) {
                    $scope.comArr.push(val);
                }
            });
            return $scope.comArr.toString();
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
        /*
         * Country list
         */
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


        /*
         * State list by country id
         */
        $scope.getStates = function (country_id) {
            $scope.stateLoader = true;
            //  $scope.pageLoader = true;
            //  $scope.detailDiv = false;
            $scope.disabledSaveBtn = true;
            country_id = (country_id) ? country_id : 223;
            Service.httpGet('/list/states', country_id, function (response) {

                if (response.success) {
                    $scope.pageLoader = false;
                    //       $scope.detailDiv = true;
                    // $scope.states = response.data;
                    $scope.countryStates = response.data;
                    if ($state.current.name === 'admin.updateDoctorProfile' || $state.current.name === 'clinic.updateDoctorProfile' || $state.current.name === 'doctor.editProfile') {
                        $scope.setStateValue();

                    }
                    $timeout(function () {
                        angular.element('.selectpicker').selectpicker();
                        angular.element('.selectpicker').selectpicker('refresh');
                    }, 1000);

                    if (response.data.length > 0) {
                        $scope.isStateAvailable = true;
                    } else {
                        $scope.isStateAvailable = false;
                    }

                } else {
                    $scope.isStateAvailable = false;
                    $scope.countryStates = [];
                    // UtilityService.showToast('error', response.errors.message);
                }
                $scope.stateLoader = false;
                $scope.disabledSaveBtn = false;
            }, function (error) {
                $scope.isStateAvailable = false;
                $scope.stateLoader = false;
                $scope.disabledSaveBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        // $scope.getStates();



        $scope.setStateValue = function () {

            if (Object.keys($scope.detail).length) {
                $scope.doctorForm.state_id = ($scope.detail.address.length) ? (($scope.detail['address'][0]['state_id'] != null) ? $scope.detail['address'][0]['state_id']['id'] : '') : '';

                console.log('state', $scope.doctorForm.state_id);
                $timeout(function () {
                    angular.element('.select-picker').selectpicker();
                    angular.element('.select-picker').selectpicker('refresh');
                }, 1000);
            }
        };

        $scope.selectCountry = function (country_id) {

            if (country_id) {
                // $scope.countryStates = angular.copy($scope.states);
                $scope.doctorForm.state_id = '';
                $scope.getStates(country_id);
            } else {
                $scope.doctorForm.state_id = '';
                $scope.countryStates = [];
            }
        };

        $scope.getLicenseStates = function (country_id) {
            $scope.stateNameError = false;
            $scope.stateLicenseLoader = true;
            //  $scope.pageLoader = true;
            //  $scope.detailDiv = false;
            Service.httpGet('/list/states', country_id, function (response) {
                if (response.success) {
                    $scope.pageLoader = false;
                    //       $scope.detailDiv = true;
                    $scope.states = response.data;
                    // $scope.countryStates = response.data;

                    $timeout(function () {
                        angular.element('.selectpicker').selectpicker();
                        angular.element('.selectpicker').selectpicker('refresh');
                    }, 1000);

                    if (response.data.length > 0) {
                        $scope.isLicenseStateAvailable = true;
                    } else {
                        $scope.isLicenseStateAvailable = false;
                    }

                } else { 
                    $scope.isLicenseStateAvailable = false;
                    $scope.states = response.data;
                    // UtilityService.showToast('error',  response.errors.message);
                }
                $scope.stateLicenseLoader = false;
            }, function (error) {
                $scope.isLicenseStateAvailable = false;
                $scope.stateLicenseLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };



        $scope.selectLicenseCountry = function (country_id) {
            
            if (country_id) {
                $scope.getLicenseStates(country_id);
            } else {
                $scope.states = [];
            }
            $scope.stateName = '';
        };

        $scope.openCalendar = function (index) {
            $scope.opend[index] = true;
        };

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
                userId: $scope.doctor_user_id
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
         * Check Email Exist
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

        /*
         * Check Npi number Exist
         */
        $scope.checkNpiNumberExist = function () {
            angular.element("#npiExist").hide();
            if ($state.current.name === 'doctor.editProfile') {
                $scope.doctor_id = $scope.doctorForm.id;
            } else {
                $scope.doctor_id = $stateParams.id;
            }

            if (!$scope.doctorForm.npi_number) {
                return false;
            }

            Service.httpPost('/doctor/check-npi-number', {
                npi_number: $scope.doctorForm.npi_number,
                doctor_id: $scope.doctor_id
            }, function (response) {
                if (response.success) {
                    $scope.isnpiExist = Boolean(response.data);
                    if ($scope.isnpiExist) {
                        angular.element("#npiExist").show();
                    } else {
                        angular.element("#npiExist").hide();
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * Search doctors by alphabets
         */
        $scope.alphabet = '';
        $scope.searchByAlphabet = function (alphabet, index) {
            $scope.alphabet = alphabet;
            angular.forEach($scope.alphabets, function (val) {
                angular.element('.alphabet_' + val).removeClass('active');
            });
            angular.element('.alphabet_' + alphabet).addClass('active');
            $scope.getDoctors();
        }
        $scope.resetAll = function () {
            angular.forEach($scope.alphabets, function (val) {
                angular.element('.alphabet_' + val).removeClass('active');
            });
            $scope.alphabetValue = null;
            $scope.alphabet = '';
            $scope.searchUserName = '';
            if ($state.current.name === 'admin.doctorList') {
                $scope.clinic_id = '';
                $scope.assignedClinic.selected = undefined;
            }
            $scope.getDoctors();
        }
        /*
         * Get all doctors list
         */
        $scope.getDoctors = function (page) {
            $scope.doctorList = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = ($scope.selectedPageSize) ? $scope.selectedPageSize : 10;
            var clinic_id = $scope.clinic_id;

            Service.httpGet('/doctor', {
                page: $scope.currentPage,
                page_size: $scope.selectedPageSize,
                search: $scope.searchUserName,
                expand: 'user,clinic',
                clinic_id: clinic_id,
                alphabet: $scope.alphabet
            }, function (response) {
                if (response.success) {
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    $scope.doctorList = response.data.items;
                    $scope.alphabetValue = null;
                    $scope.noRecordFound = ($scope.doctorList.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
            }, function (error) {
                $scope.listLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });

        };

        /*
         * Delete Patient
         */
        $scope.deleteDoctor = function (index, id) {
            Service.bootboxConfirm('doctor_delete', function (response) {
                if (response) {
                    Service.httpDelete('/doctor', id, function (response) {
                        if (response.success) {
                            $scope.getDoctors($scope.currentPage);
                            UtilityService.showToast('success', Message.getSuccessMessage('delete_doctor'));
                        } else {
                            UtilityService.showToast('error', (response.errors.message) ? response.errors.message : Message.getErrorMessage('api_error'));
                        }
                    }, function (error) {
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    });
                }

            });
        };

        /**
         * - set selected clinic
         */
        $scope.setClinics = function () {
            var page_size = $scope.doctorForm.clinicIds.length;
            if (page_size > 0) {
                $scope.clinicAssignTo(false, false, true, true, page_size, function () {
                    $scope.clinicAssigned.selected = [];
                    if ($scope.clinicAssignToList.length > 0) {
                        angular.forEach($scope.clinicAssignToList, function (obj) {
                            $scope.clinicAssigned.selected.push(obj);
                        })
                    }
                });
            }
        };

        /*
         * Redirect to Listing Page with error message
         */
        $scope.redirectToListing = function () {
            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
            if ($scope.userRole === 'doctor') {
                $state.go('doctor.todaySchedule');
            } else {
                $state.go($scope.userRole + '.doctorList');
            }
        };
        /*
         * Doctor detail (call at view doctor-profile)
         */
        $scope.doctorDetail = function () {
            $scope.pageLoader = true;
            $scope.detailDiv = false;
            $scope.doctorparamId = $stateParams.id;
            if ($state.current.name === 'doctor.doctorProfile' && $stateParams.id == ':id') {
                $scope.doctorparamId = $rootScope.user.doctors[0].id;
            }
            Service.httpGet('/doctor/' + $scope.doctorparamId, {
                expand: 'user,address,license,clinic,speciality'
            }, function (response) {
                if (response.success) {
                    $scope.doctorId = response.data.user.id;
                    if (!response.data || response['data']['items']) {
                        $scope.redirectToListing();
                        return false;
                    }
                    $scope.detail = response.data;
                    $scope.detail.mode_of_appointment = response.data.mode_of_appointment.replace(/,/g, ', '); // added sapce after coma
                    $scope.detail.fees = (response.data.user.fees != '') ? response.data.user.fees : '-';

                    if ($state.current.name === 'clinic.doctorProfile') {
                        if (response.data.user.fees == '') {
                            $scope.detail.fees = ($rootScope.user.fees != '') ? $rootScope.user.fees : '-';
                        }
                    }
                    if ($state.current.name === 'admin.updateDoctorProfile' || $state.current.name === 'clinic.updateDoctorProfile') {
                        $scope.profilePic = true;
                        $scope.setFormData(response.data);
                        // $scope.setStateValue();
                        // $scope.setLicense(response.data); //not using line 501
                        $scope.setLicenseArray(response.data);
                        $timeout(function () {
                            angular.element('.selectpicker').selectpicker();
                            angular.element('.selectpicker').selectpicker('refresh');
                        }, 1000);
                    }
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

        /*
         * Set License
         */
        //        $scope.setLicense = function (data) {
        //            if (data.license.length) {
        //                // $scope.licenseFields = [];
        //                $scope.licenseArray = [];
        //                angular.forEach(data.license, function (val) {
        //                    var stateId = (val.state_id) ? val.state_id.id.toString() : '';
        //                    var expirationDate = (val.expiration_date) ? UtilityService.convertDateToObject(val.expiration_date) : '';
        //                    // $scope.licenseFields.push({'license_state_id': stateId, 'expiration_date': expirationDate});
        //                    $scope.licenseArray.push({'license_state_id': stateId, 'expiration_date': expirationDate});
        //                    $timeout(function () {
        //                        angular.element('.selectpicker').selectpicker();
        //                        angular.element('.selectpicker').selectpicker('refresh');
        //                    }, 1000);
        //                });
        //            }
        //        };
        /*
         * Set doctor form value
         */
        $scope.setFormData = function (data) {
            $scope.doctorForm = data;
            $scope.doctorForm.temp_logo = data.user.profile_picture_file;
            /*var ifProfilePic = $scope.doctorForm.temp_logo.split('/');
             angular.forEach(ifProfilePic, function (val) {
             if (val == 'defaultUser.jpg') {
             $scope.doctorForm.temp_logo = '';
             }
             });*/
            $scope.doctorForm.profile_picture = data.user.profile_picture;
            $scope.doctorForm.street = (data.address.length) ? data['address'][0]['street'] : '';
            $scope.doctorForm.city = (data.address.length) ? data['address'][0]['city'] : '';
            $scope.doctorForm.zipcode = (data.address.length) ? data['address'][0]['zipcode'] : '';

            $scope.doctorForm.country_code = (data.user) ? data['user']['country_code'] : '';
            $scope.doctorForm.phone_number = (data.user) ? data['user']['phone_number'] : '';
            $scope.doctorForm.phone_number_iso = (data.user) ? data['user']['phone_number_iso'] : 'us';
            // if ($scope.doctorForm.country_code && $scope.doctorForm.phone_number) {
            //     $scope.phone_number = '+' + $scope.doctorForm.country_code + $scope.doctorForm.phone_number;
            // }

            $scope.doctorForm.alt_country_code = data.user.alt_country_code;
            $scope.doctorForm.alternate_number = data.user.alternate_number;
            $scope.doctorForm.alternate_number_iso = data.user.alternate_number_iso || 'us';
            // if ($scope.doctorForm.alt_country_code && $scope.doctorForm.alternate_number) {
            //     $scope.alternate_number = '+' + $scope.doctorForm.alt_country_code + $scope.doctorForm.alternate_number;
            // }


            // $scope.doctorForm.alternate_number = (data.user) ? data['user']['alternate_number'] : '';
            $scope.doctorForm.username = (data.user) ? data['user']['username'] : '';
            $scope.doctorForm.first_name = (data.user) ? data['user']['first_name'] : '';
            $scope.doctorForm.last_name = (data.user) ? data['user']['last_name'] : '';
            $scope.doctorForm.email = (data.user) ? data['user']['email'] : '';
            $scope.doctorForm.gender = (data.user) ? data['user']['gender'] : '';
            $scope.doctorForm.speciality_id = (data['speciality']) ? data['speciality']['id'] : '';
            $scope.user_gender = (data.user) ? data['user']['gender'] : '';
            $scope.doctorForm.user_dob = (data.user) ? UtilityService.convertDateToObject(data['user']['date_of_birth']) : '';
            $scope.doctorForm.date_of_birth = $scope.doctorForm.user_dob;
            $scope.doctorForm.country_id = (data.address.length && data['address'][0]['country_id']) ? data['address'][0]['country_id']['country_id'] : '';
            $scope.doctorForm.state_id = (data.address.length && data['address'][0]['state_id']) ? data['address'][0]['state_id']['id'] : '';
            $scope.doctorForm.fees = (data.user.fees) ? data.user.fees : '';
            $scope.reason_for_visit = data.reason_for_visit;
            $scope.update_questionnaire = data.update_questionnaire;
            $scope.payment_mode = data.payment_mode;
            $scope.scheduler_controlled = data.scheduler_controlled ? true : false;
            $scope.easy_script_status = data.easy_script_status ? true : false;
            $scope.doctorForm.clinicIds = [];
            $scope.doctor_user_id = data.user.id;
            $scope.doctorForm.degree = data.degree;
            $scope.doctorForm.title = data.title;
            
            //changed
            if ($state.current.name == 'clinic.createDoctorProfile' || $state.current.name == 'clinic.updateDoctorProfile') {
                $scope.doctorForm.is_insurance_accept = (data.is_insurance_accept) ? 1 : 0;
                $scope.acceptInsurance = (data.is_insurance_accept) ? true : false;
            } else {
                $scope.doctorForm.is_insurance_accept = data.is_insurance_accept;
            }


            // $scope.doctorForm.is_insurance_accept = (data.is_insurance_accept) ? $scope.acceptInsurance = true : $scope.acceptInsurance = false;

            //var commMode = data.mode_of_appointment.split(","); 
            var commMode = data.mode_of_appointment.split(", "); //added sapce after coma
            //console.log(data.mode_of_appointment);
            angular.forEach(commMode, function (val) {
                $scope.mode_of_appointment[val] = true;
                $scope.communication_mode = 'true';
            });
            var specialityArr = [];
            angular.forEach(data.speciality, function (specilality) {
                specilality = specilality.speciality_id.id.toString();
                specialityArr.push(specilality);
            });
            $scope.doctorForm.specialityIds = specialityArr;
            var languageArr = [];
            angular.forEach(data.preferred_language, function (language) {
                language = language.language_id.id.toString();
                languageArr.push(language);
            });
            
            $scope.doctorForm.languageIds = languageArr;


            if ($state.current.name === 'doctor.editProfile' || $state.current.name == 'clinic.updateDoctorProfile' || $state.current.name == 'admin.updateDoctorProfile') {
                $scope.getStates($scope.doctorForm.country_id);
            }

            var clinicsArr = [];
            angular.forEach($scope.detail.clinic, function (val) {
                clinicsArr.push(val.clinic_id.id.toString());
            });
            $scope.doctorForm.clinicIds = clinicsArr;

            if ($state.current.name === 'admin.updateDoctorProfile') {
                $scope.setClinics();
            }
        };




        /**
         * @descriptionH fun() will use to get clinic list when state is admin.doctorList
         * @param {type} $select
         * @param {type} $event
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
                            search: searchKeyword,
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






        /*
         *  Convert array to string
         */
        $scope.getLicenseStateName = function (data) {
            var licenseStateName = '';
            if (data) {
                data.forEach(function (val) {
                    var stateName = (val.state_id) ? val.state_id.state_name : '';
                    licenseStateName += stateName + ', ';
                });
                return licenseStateName.replace(/,\s*$/, "");
            }
        };
        /*
         *  Convert array to string
         */
        $scope.getLicenseExpDate = function (data) {
            var licenseExpDate = '';
            if (data) {
                data.forEach(function (val) {
                    licenseExpDate += val.expiration_date + ', ';
                });
                return licenseExpDate.replace(/,\s*$/, "");
            }
        };

        /*
         *  Convert array to string
         */
        $scope.getClinicName = function (data) {
            var clinicName = '';
            if (data) {
                data.forEach(function (val) {
                    var clinic_name = (val.clinic_id) ? val.clinic_id.clinic_name : '';
                    clinicName += clinic_name + ', ';
                });
                return clinicName.replace(/,\s*$/, "");
            }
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
         *  Convert array to string
         */
        $scope.getSpecialityName = function (data) { 
            var specialityName = '';
            if (data) {
                data.forEach(function (val) {
                    if (val.speciality_id) {
                        specialityName += val.speciality_id.name + ', ';
                    }
                });
                return specialityName.replace(/,\s*$/, "");
            }

        };
        /*
         *  Convert array to string
         */
        $scope.getLanguageName = function (data) {
            var languageName = '';
            if (data) {
                data.forEach(function (val) {                    
                    if (val.language_id) {
                        languageName += val.language_id.name + ', ';
                    }
                });
                return languageName.replace(/,\s*$/, "");
            }

        };

        $scope.uploadCsv = function uploadCsv() {
            if ($scope.validateFile()) {
                $scope.doctorSaveBtn = true;
                Service.httpMultiPart('/doctor/upload-csv', {
                    csv_file: $scope.file
                }, function (response) {
                    $scope.doctorSaveBtn = false;
                    if (response.success) {
                        var res = [];
                        $scope.getDoctors();
                        if (response.data.skipped == 0) {
                            UtilityService.showToast('success', Message.getSuccessMessage('upload_csv'));
                        } else if (response.data) {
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
        $scope.uploadResourceId = function uploadResourceId() {
            if ($scope.validateFile()) {
                $scope.doctorSaveBtn = true;
                Service.httpMultiPart('/doctor/upload-resource-id', {
                    csv_file: $scope.file
                }, function (response) {
                    $scope.doctorSaveBtn = false;
                    if (response.success) {
                        var res = [];
                        $scope.getDoctors();
                        if (response.data.skipped == 0) {
                            UtilityService.showToast('success', Message.getSuccessMessage('upload_csv'));
                        } else if (response.data) {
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



        function viewProfile() {
            $scope.pageLoader = true;
            $scope.detailDiv = false;
            Service.httpGet('/doctor/' + $rootScope.user.doctors[0].id, {
                expand: 'user,address,license,clinic,speciality'
            }, function (response) {
                if (response.success) {
                    $scope.detail = response.data;
                    $scope.detail.mode_of_appointment = response.data.mode_of_appointment.replace(/,/g, ', '); //data.mode_of_appointment
                    $scope.setFormData(response.data);
                    // $scope.setStateValue();
                    //  $scope.licenseArray = [];
                    //   $scope.setLicense(response.data);
                    $scope.setLicenseArray(response.data);
                    $scope.age = UtilityService.calculateAge(response.data.user.date_of_birth);
                    $scope.detailDiv = true;
                }
                $scope.pageLoader = false;
                $scope.detailDiv = true;
            }, function (error) {
                $scope.pageLoader = false;
                $scope.pageNotFound();
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }
        ;
        /**
         * Set license array for show values on doctor update profile view 
         * @param {type} data
         */
        $scope.setLicenseArray = function (data) {
            if (data.license.length) {
                $scope.licenseArray = [];
                angular.forEach(data.license, function (val) {
                    var countryId = (val.country_id) ? val.country_id.country_id : '';
                    var countryName = (val.country_id) ? val.country_id.country_name.toString() : '';

                    var stateId = (val.state_id) ? val.state_id.id : '';
                    var stateName = (val.state_id) ? val.state_id.state_name.toString() : '';
                    var medical_license_number = (val.medical_license_number) ? val.medical_license_number : '';
                    var cityIds = [];
                    angular.forEach(val.medical_license_city, function (mediCity) {
                        cityIds.push(mediCity.id);
                    });
                    
                    

                    val.expiration_date;
                    var expirationDate = (val.expiration_date) ? UtilityService.convertDateToObject(val.expiration_date + ' 13:00:00') : '';
                    $scope.licenseArray.push({
                        'countryName': countryName,
                        'stateName': stateName,
                        'expiration_date': expirationDate,
                        'medical_license_number': medical_license_number,
                        'medical_license_city': cityIds
                    });
                    $scope.licenseFields.push({
                        'license_country_id': countryId,
                        'license_state_id': stateId,
                        'expiration_date': expirationDate,
                        'medical_license_number': medical_license_number,
                        'medical_license_city': cityIds
                    });

                });
            }
        };
        /**
         * push value of license in licenseArray and and also in licenseFields array for update   
         */
        $scope.addMoreLicenseArray = function () {
            
            $scope.licenseAlreadyExistError = false;
            $scope.medicalLicenseNumberExist = false;
            $scope.licenseCountryError = $scope.licenseCountry ? false : true;
            $scope.expirationDateError = $scope.expiration_date ? false : true;
            $scope.medicalLicenseError = $scope.medical_license_number ? false : true;
            if($scope.licenseCountry==='223' && !$scope.stateName){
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
                        if($scope.medical_license_number == obj.medical_license_number){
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
                        if($scope.medical_license_number == obj.medical_license_number){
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
                        'medical_license_city': $scope.medical_license_city.toString()
                    });
                    $scope.licenseFields.push({
                        'license_country_id': Number($scope.licenseCountry),
                        'license_state_id': Number($scope.stateName) || '',
                        'expiration_date': $scope.expiration_date,
                        'medical_license_number': $scope.medical_license_number,
                        'medical_license_city': $scope.medical_license_city.toString()
                    });
                    $scope.expiration_date = '';
                    $scope.stateName = '';
                    $scope.licenseCountry = '';
                    $scope.medical_license_number= '';
                    $scope.medical_license_city= [];  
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

        /*
         * Delete Doctor profile pic
         */
        $scope.deleteProfilelPic = function () {
            $scope.profilePic = false;
            $scope.user_pic = 'deleted';
        };

        /*
         * Check phone number Exist
         */
        $scope.checkPhoneNumberExist = function () {
            angular.element("#phoneNumberExist").hide();
            if (!$scope.doctorForm.phone_number) {

                return false;
            }
            if ($state.current.name === 'admin.updateDoctorProfile' || $state.current.name === 'clinic.updateDoctorProfile') {
                var userId = $stateParams.id;
            } else if ($state.current.name === 'doctor.editProfile') {
                userId = $rootScope.user.doctors[0].id;
            } else {
                userId = '';
            }

            // var phone_number = UtilityService.getPhoneNumber($scope.phone_number, $scope.selectedcountry.dialCode);
            var phone_number = $scope.doctorForm.phone_number;
            Service.httpPost('/doctor/check-phone-number', {
                phone_number: phone_number,
                userId: userId
            }, function (response) {
                if (response.success) {
                    $scope.isPhoneExist = Boolean(response.data);
                    if ($scope.isPhoneExist) {
                        angular.element("#phoneNumberExist").show();
                    } else {
                        $scope.doctorSaveBtn = false;
                        angular.element("#phoneNumberExist").hide();
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        /*
         * User Unique Validate
         */
        $scope.validateDoctor = function (formType) {
            
            if ($scope.form.$valid) {
                $scope.doctorSaveBtn = true;
                if ($state.current.name === 'admin.createDoctorProfile' || $state.current.name === 'clinic.createDoctorProfile') {
                    var doctorId = '';
                    var clinicId = '';
                } else if ($state.current.name === 'doctor.editProfile') {
                    doctorId = $rootScope.user.doctors[0].user_id;
                    clinicId = '';
                } else {
                    doctorId = $scope.doctorId;
                    clinicId = '';
                }
                if ($scope.isnpiExist) {
                    $scope.doctorSaveBtn = false;
                    return false;
                }
                if ($scope.isEmailExist) {
                    $scope.doctorSaveBtn = false;
                    return false;
                }
//                if ($scope.medicalLicenseNumberExist) {
//                    $scope.doctorSaveBtn = false;
//                    return false;
//                }
                
                if ($scope.isUserNameExist) {
                    $scope.doctorSaveBtn = false;
                    return false;
                }
                if ($scope.isPhoneExist) {
                    $scope.doctorSaveBtn = false;
                    return false;
                }

                // var phone_number = UtilityService.getPhoneNumber  ($scope.phone_number, $scope.selectedcountry.dialCode);
                var phone_number = $scope.doctorForm.phone_number;
                if (!$scope.isEmailExist && !$scope.isUserNameExist && !$scope.isPhoneExist && !$scope.isnpiExist) {
                    Service.httpPost('/account/validate-unique-fields', {
                        'id': doctorId,
                        'clinic_ref_id': clinicId,
                        'email': $scope.doctorForm.email,
                        'username': $scope.doctorForm.username,
                        'phone_number': phone_number
                    }, function (response) {
                        if (response.success) {
                            if (validateForm(response.data, formType)) {
                                if (formType === 'create') {
                                    $scope.createDoctor();
                                } else {
                                    $scope.updateDoctor();
                                }
                            } else {
                                $scope.doctorSaveBtn = false;
                            }

                        } else {
                            $scope.doctorSaveBtn = false;
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }

                    }, function (error) {
                        $scope.doctorSaveBtn = false;
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    });
                }
            }
        };

        function validateForm(data, formType) {
            var validate = true;
            angular.element("#invalidClinic").hide();
            angular.element("#emailExist").hide();
            angular.element("#userNameExist").hide();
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
            $scope.doctorSaveBtn = false;
            return validate;
        }
        ;



        /**
         * This function will check limit when clinic add new doctor 
         * @param logged in clinic id  
         * @return false || data
         * if return data it will able to add new doctor else get message 
         */
        $scope.checkDoctorLimit = function () {

            Service.httpPost('/clinic/check-doctor-limit', {
                'clinicId': $rootScope.user.clinics[0].id,
            }, function (response) {
                if (response.data) {
                    $state.go('clinic.createDoctorProfile');
                } else {
                    UtilityService.showToast('error', 'You have reached the specified limit of adding doctors. To add more, please contact the Admin');
                }
            }, function (error) {
                $scope.doctorSaveBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.checkDoctorLimitCSV = function (status) {

            Service.httpPost('/clinic/check-doctor-limit', {
                'clinicId': $rootScope.user.clinics[0].id,
            }, function (response) {
                if (response.data) {
                    $scope.csvbtnshow = true;
                } else {
                    $scope.csvbtnshow = false;
                    if (status != 1) {
                        UtilityService.showToast('error', 'You have reached the specified limit of adding doctors. To add more, please contact the Admin');
                    }
                }
            }, function (error) {
                $scope.doctorSaveBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /**
         * Function will use by admin for update doctor password in the system 
         * @param type $stateParams.id that is doctor id
         * @param type $scope.PasswordForm that contain new password of the clinic
         * @return boolean true||false 
         */
        $scope.adminPasswordUpdate = function () {
            if ($scope.form.$valid) {
                $scope.changeBtn = true;
                Service.httpPost('/doctor/update-password/' + $stateParams.id, $scope.PasswordForm, function (response) {
                    if (response.success) {
                        $scope.PasswordForm = $scope.formObj;
                        $scope.form.$setPristine();
                        $scope.form.$setUntouched();
                        UtilityService.showToast('success', Message.getSuccessMessage('password_successfully_updated'));
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.changeBtn = false;
                }, function (error) {
                    $scope.changeBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };


        /**
         * @descH functoin will to call doctor list by selected clinic
         * @param {type} item
         * @param {type} model
         * @returns call doctor list by clinic
         */
        $scope.onSelectCallback = function (item, model) {
            $scope.clinic_id = item ? item.id : '';
            $scope.getDoctors();
        }


        /**
         * @var 
         */
        $scope.clinicAssigned = {};
        $scope.clinicAssignTopage = 1;
        $scope.clinicAssingToTotalPage = 0;
        $scope.clinicAssignToList = [];
        $scope.loadingClinicAssignTo = false;
        /**
         * - get list of assign to clinic
         * @param $select 
         * @param $event 
         * @param except_clinic_id
         */
        $scope.clinicAssignTo = function ($select, $event, open, getSelected, page_size, callback) {
            if (open) {
                if ($select) {
                    $scope.enableSelectLoader($select);
                }
                var searchKeyword = '';
                var apiUrl = '/list/get-clinics';
                if (!$event) {
                    $scope.clinicAssignTopage = 1;
                    $scope.clinicAssignToList = [];
                } else {
                    $event.stopPropagation();
                    $event.preventDefault();
                    $scope.clinicAssignTopage++;
                }

                if ($select) {
                    searchKeyword = $select.search;
                }

                if ($scope.doctorForm.clinicIds.length > 0) {
                    if (getSelected) {
                        var clinic_id_in = $scope.doctorForm.clinicIds.join(',');
                    } else {
                        var except_clinic_id = $scope.doctorForm.clinicIds.join(',');
                    }
                }
                var param =
                        {
                            page: $scope.clinicAssignTopage,
                            page_size: page_size || 30,
                            search: searchKeyword,
                            except_clinic_id: except_clinic_id || '',
                            clinic_id_in: clinic_id_in || ''
                        }
                if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') {
                    param.is_favorite = true;
                }
                $scope.loadingClinicAssignTo = true;
                $timeout(function () {
                    Service.httpGet(apiUrl, param, function (response) {
                        if ($select) {
                            $scope.disableSelectLoader($select);
                        }
                        if (response.success) {
                            if (response.data.items.length > 0) {
                                $scope.clinicAssignToList = $scope.clinicAssignToList.concat(response.data.items);
                                $scope.clinicAssingToTotalPage = response.data._meta.pageCount;
                            }

                            if (callback) {
                                callback();
                            }


                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }



                        $scope.loadingClinicAssignTo = false;
                    }, function (error) {
                        UtilityService.showToast('error', error);
                    });
                }, 10);
            }
        };

        $scope.onClinicAssigned = function (item, model, $select) {

            console.log($select);
            // $scope.clinicAssignToList = []; 
            $scope.doctorForm.clinicIds = [];
            angular.forEach($scope.clinicAssigned.selected, function (obj) {
                $scope.doctorForm.clinicIds.push(obj.id);
                // console.log($scope.doctorForm.clinicIds);
            })

        }
        $scope.onClinicRemoved = function (item, model) {
            $scope.clinicAssignToList = [];
            $scope.doctorForm.clinicIds = [];
            angular.forEach($scope.clinicAssigned.selected, function (obj) {
                $scope.doctorForm.clinicIds.push(obj.id)
            });
            // console.log($scope.doctorForm.clinicIds);
        }
 
        $scope.enableSelectLoader = function ($select) {
            $select.spinnerEnabled = true;
            $select.refreshing = true;
        };
        $scope.disableSelectLoader = function ($select) {
            $select.spinnerEnabled = false;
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

        if ($state.current.name !== 'admin.doctorList' && $state.current.name !== 'clinic.doctorList' && $state.current.name !== 'admin.doctorProfile' && $state.current.name !== 'doctor.doctorProfile') {
            $scope.countryList();
        }
        if ($state.current.name !== 'admin.doctorList' && $state.current.name !== 'clinic.doctorList') {
            $scope.speciallityList();
        }
        if ($state.current.name === 'admin.doctorList') {
            $scope.getDoctors();
        }
        if ($rootScope.userRole === 'clinic' && $state.current.name === 'clinic.doctorList') {
            $scope.getDoctors();
        }
        if ($state.current.name === 'admin.doctorProfile' || $state.current.name === 'admin.updateDoctorProfile' || $state.current.name === 'clinic.doctorProfile' || $state.current.name === 'clinic.updateDoctorProfile' || $state.current.name === 'doctor.doctorProfile') {
            $scope.languageList();
            $scope.doctorDetail();
            
        }
        if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') {
            if ($state.current.name === 'clinic.doctorList') {
                $scope.allClinicsList(false, false, true, function () {
                    if ($scope.slectedClinics.length > 0) {
                        $scope.assignedClinic.selected = $scope.slectedClinics[0];
                        $scope.clinic_id = $scope.slectedClinics[0].id;
                        $scope.getDoctors();b

                    }
                });
            }
        }
        
         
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
        
        if ($state.current.name === 'doctor.editProfile') {
            viewProfile();
            $scope.languageList();
        }
        if ($state.current.name === 'admin.createDoctorProfile' || $state.current.name === 'clinic.createDoctorProfile') {
            $scope.languageList();
        }
        if ($state.current.name === 'clinic.doctorList') {
            $scope.checkDoctorLimitCSV(1);
        }
        
        $scope.checkMedicalLicenseNumberExist = function () {            
            $scope.medicalLicenseNumberExist = false;
            if ($state.current.name === 'doctor.editProfile') {
                $scope.doctor_id = $scope.doctorForm.id;
            } else {
                $scope.doctor_id = $stateParams.id;
            }

            if (!$scope.medical_license_number) {
                return false;
            }

            Service.httpPost('/doctor/check-medical-licence-number', {
                medical_license_number: $scope.medical_license_number,
                doctor_id: $scope.doctor_id
            }, function (response) {
                if (response.success) {
                    $scope.medicalLicenseNumberExist = Boolean(response.data);
                    
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }; 
        
        $scope.uploadSignature = function (element) {
            $scope.signature = element.target.files;
            $scope.loader = true;
            $scope.signatureBtn = true;
            if ($scope.validateSignature()) {
                Service.httpMultiPart('/doctor/upload-signature', {filename: $scope.signature[0]}, function (response) {
                    if (response.success) {
                        $scope.doctorSignature = response.data; 
                        $rootScope.user.doctors[0].signature = response.data;                         
                        UtilityService.showToast('success', Message.getSuccessMessage('upload_pdf'));
                    } else {
                        UtilityService.showToast('error', ((response.errors.length) ? response.errors[0]['message'] : Message.getErrorMessage('api_error')));
                    }
                    $scope.loader = false;  
                    $scope.signatureBtn = true;
                }, function (error) {
                    $scope.loader = false;
                    $scope.signatureBtn = true;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            } else {
                $scope.loader = false;
                $scope.signatureBtn = true;
            }
        };

        $scope.validateSignature = function () {
            var sizeInMB = ($scope.signature[0].size / (1024 * 1024)).toFixed(2);
            var fileType = $scope.signature[0]['type'];
            var validImageTypes = ['image/jpeg', 'image/png'];

            if (!validImageTypes.includes(fileType)) {
                $scope.signature = [];
                UtilityService.showToast('error', Message.getErrorMessage('upload_only_pdf'));
                return false;
            }
            if (sizeInMB > 25) {
                $scope.signature = [];
                UtilityService.showToast('error', Message.getErrorMessage('patient_upload_files_size'));
                return false;
            }
            // document.getElementById('list').innerHTML = $scope.file[0]['name'];
            return true;
        };


    }

    angular.module('careclixApp.Admin').controller('DoctorController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory', '$translatePartialLoader', DoctorController]);

    /*selectCountryPlaceontop*/

}());