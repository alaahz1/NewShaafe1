!(function () {
    'use strict';

    function ClinicController($scope, $rootScope, $state, $stateParams, $timeout, AdminService, UtilityFactory, UtilityService, Service, $translatePartialLoader) {

        $translatePartialLoader.addPart('admin');

        $rootScope.userRole = UtilityService.getUserRole();
        $scope.clinicForm = angular.copy(AdminService.clinicForm);
        $scope.adminSettingForm = angular.copy(AdminService.adminSettingForm); //Form use for clinic logo and image upload by admin
        $scope.currentDateTime = UtilityService.currentDateTime();
        $scope.country = [];
        $scope.states = [];
        $scope.privileges = [];
        /**
         * @var used to hold pagination and clinicList 
         */
        $scope.currentPage = 1;
        $scope.clinicList = [];

        /**
         * @var to fetch scheduler clinics
         */
        $scope.schClinic = {};
        $scope.schClinicPage = 1;
        $scope.totalSchClinicPage = 0;
        $scope.loadingSchClinic = false;
        $scope.schedulerClinics = [];
        /**
         * @var to fetch scheduler clinic for add appointment form
         */
        $scope.selectClinic = {};
        $scope.schFormClinicPage = 1;
        $scope.totalSchFormClinicPage = 0;
        $scope.loadingSchFormClinic = false;
        $scope.schedulerClinicsForm = [];
        /**
         * @var to fetch doctor's list for add appointment form
         */
        $scope.selectDoctor = {}
        $scope.doctorPage = 1;
        $scope.totalDoctorPage = 0;
        $scope.loadingDoctor = false;
        $scope.doctorListForm = [];
        $scope.isEmailExist = false;
        $scope.isUserNameExist = false;
        $scope.noRecordFound = false;
        $scope.state = $state.current.name;
        $scope.detailDiv = true;
        $scope.defaultCountryAndState = UtilityService.defaultCountryAndState();
        $scope.defaultPrivileges = UtilityService.defaultPrevileges();
        $scope.timezone = UtilityService.currentTimezone();
        $scope.formObj = {
            'new_password': '',
            'confirm_password': ''
        };
        $scope.PasswordForm = angular.copy($scope.formObj);
        $scope.alphabets = UtilityFactory.alphabets();
        $scope.pageLoader = true;
        $scope.todayApppointmentList = [];
        $scope.submitType = "addNew";
        $scope.addEditTitle = "ADD A NEW APPOINTMENTS";
        $scope.rightBarCurruentDate = UtilityService.viewAppointmentCurrentDate();

        // added for sorting 
        // $scope.orderByField = 'firstName';
        $scope.reverseSort = false;
        $scope.selectedcountry = {};
        $rootScope.scheduler_admin_clinics = [];

        $scope.emrsList = [];


        /*
         * Clinic Profile pic Upload nad show
         */
        $scope.clinicForm.logo = '';
        $scope.clinicForm.temp_logo = '';
        $scope.profilePicUpload = function (event) {
            $scope.clinicForm.temp_logo = '';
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
                // $scope.clinicForm.logo = e.target.result;
                $scope.clinicForm.temp_logo = e.target.result;
            });
        };

        $scope.adminSettingForm.clinic_image = '';
        $scope.uploadClinicImage = function (event) {
            $scope.adminSettingForm.clinic_image = '';
            var files = event.target.files; //FileList object
            for (var i = 0; i < files.length; i++) {
                var file = files[i];
                if (files[i]['type'] == "image/png") {
                    var reader = new FileReader();
                    reader.onload = $scope.clinicImageIsLoaded;
                    reader.readAsDataURL(file);
                } else {
                    $scope.$apply(function () {
                        angular.element('#clinicImage').val('');
                        $scope.adminSettingForm.clinic_image = '';
                    });
                    UtilityService.showToast('error', 'Please upload png image');
                    return false;
                }

            }
        };
        $scope.clinicImageIsLoaded = function (e) {
            $scope.$apply(function () {
                $scope.adminSettingForm.clinic_image = e.target.result;
            });
        };

        $scope.adminSettingForm.clinic_logo = '';
        $scope.uploadClinicLogo = function (event) {
            $scope.adminSettingForm.clinic_logo = '';
            var files = event.target.files; //FileList object
            for (var i = 0; i < files.length; i++) {
                var file = files[i];
                if (files[i]['type'] == "image/png") {
                    var reader = new FileReader();
                    reader.onload = $scope.clinicLogoIsLoaded;
                    reader.readAsDataURL(file);
                } else {
                    $scope.$apply(function () {
                        angular.element('#clinicLogo').val('');
                        $scope.adminSettingForm.clinic_logo = '';
                    });
                    UtilityService.showToast('error', 'Please upload png image');
                    return false;
                }


            }
        };

        $scope.clinicLogoIsLoaded = function (e) {
            $scope.$apply(function () {
                $scope.adminSettingForm.clinic_logo = e.target.result;
            });
        };


        /*
         * Create Clinic
         */
        $scope.createClinic = function () {
            $scope.patientPrivileges = $scope.objectToString($scope.clinicForm.patientPrivileges);
            $scope.doctorPrevileges = $scope.objectToString($scope.clinicForm.doctorPrivileges);
            $scope.clinicForm.doctor_privileges = $scope.doctorPrevileges;
            $scope.clinicForm.patient_privileges = $scope.patientPrivileges;
            $scope.clinicForm.logo = $scope.clinic_logo;
            $scope.clinicForm.allow_messaging = parseInt($scope.clinicForm.allow_messaging);

            // $scope.clinicForm.phone_number = UtilityService.getPhoneNumber($scope.phone_number, $scope.selectedcountry.dialCode);
            // $scope.clinicForm.phone_number_iso = $scope.selectedcountry.iso2;
            // $scope.clinicForm.country_code = $scope.selectedcountry.dialCode;
            $scope.clinicForm.country_code = angular.element('#dialCode option:selected').data('country-code');
            $scope.clinicBtn = true;
            $scope.cancelBtn = true;

            Service.httpMultiPart('/clinic', $scope.clinicForm, function (response) {
                if (response.success) {
                    $state.go('admin.clinicList');
                    UtilityService.showToast('success', Message.getSuccessMessage('create_clinic'));
                } else {
                    UtilityService.showToast('error', response.errors[0].message);
                }
                $scope.clinicBtn = false;
                $scope.cancelBtn = false;
            }, function (error) {
                $scope.clinicBtn = false;
                $scope.cancelBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * Update Clinic form
         */
        $scope.updateClinic = function () {
            UtilityService.deleteObjectKey($scope.clinicForm, ["id", "password_hash", "password_reset_token", "auth_key", "clinic_key", "updated_at"]);

            if ($scope.form.$valid) {
                $scope.clinicBtn = true;
                $scope.cancelBtn = true;
                $scope.patientPrivileges = $scope.objectToString($scope.clinicForm.patientPrivileges);
                $scope.doctorPrevileges = $scope.objectToString($scope.clinicForm.doctorPrivileges);
                $scope.clinicForm.doctor_privileges = $scope.doctorPrevileges;
                $scope.clinicForm.patient_privileges = $scope.patientPrivileges;
                $scope.clinicForm.logo = $scope.clinic_logo;
                $scope.clinicForm.allow_messaging = parseInt($scope.clinicForm.allow_messaging);
                // $scope.clinicForm.phone_number = UtilityService.getPhoneNumber($scope.phone_number, $scope.selectedcountry.dialCode, $scope.clinicForm.country_code);
                // $scope.clinicForm.phone_number_iso = $scope.selectedcountry.iso2;
                // $scope.clinicForm.country_code = $scope.selectedcountry.dialCode;
                $scope.clinicForm.country_code = angular.element('#dialCode option:selected').data('country-code');

                Service.httpMultiPart('/clinic/update/' + $stateParams.id, $scope.clinicForm, function (response) {
                    if (response.success) {
                        $state.go('admin.clinicList');
                        UtilityService.showToast('success', Message.getSuccessMessage('update_clinic'));
                    } else {
                        if (response.errors[0].field == 'logo') {
                            UtilityService.showToast('error', response.errors[0].message);
                        } else {

                            UtilityService.showToast('error', response.errors[0].message[0].message);
                        }
                    }
                    $scope.clinicBtn = false;
                    $scope.cancelBtn = false;
                }, function (error) {
                    $scope.clinicBtn = false;
                    $scope.cancelBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };

        /*
         * Get Privilage Value
         */
        $scope.objectToString = function (obj) {
            var arr = [];
            for (var key in obj) {
                if (obj[key]) {
                    arr.push(key);
                }
            }
            return arr.toString();
        };

        /*
         * Country list
         */
        $scope.getPrivileges = function () {
            $scope.privilegeLoader = true;
            Service.httpGet('/list/privileges', {
                type: 'both'
            }, function (response) {
                if (response.success) {
                    $scope.privileges = response.data;
                    if ($state.current.name === 'admin.updateClinic') {
                        $scope.setPrivileges();
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.privilegeLoader = false;

            }, function (error) {
                $scope.privilegeLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        /*
         * Load previleges on page load
         */
        if ($state.current.name !== 'admin.clinicList') {
            $scope.getPrivileges();
        }



        /*
         * Country list
         */
        $scope.countryList = function () {
            Service.httpGet('/list/country', {}, function (response) {
                if (response.success) {
                    $scope.country = response.data;
                    if ($state.current.name != "admin.updateClinic") {
                        $scope.clinicForm.country_id = $scope.defaultCountryAndState.country_id
                    }
                    $scope.country_id = $scope.defaultCountryAndState.country_id;

                    if ($state.current.name === 'admin.createClinic') {
                        $scope.getStates($scope.defaultCountryAndState.country_id, false);
                    }
                    if ($state.current.name === 'clinic.todaySchedule') {
                        $scope.getStates($scope.country_id, false);
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        if ($state.current.name !== 'admin.clinicList' && $state.current.name !== 'admin.updateClinic') {
            $timeout(function () {
                $scope.countryList();
            }, 1500)
        }

        /*
         * State list by country id
         */
        $scope.getStates = function (country_id, isSelectCountry) {
            console.log(isSelectCountry);
            if (!country_id) {
                $scope.states = [];
                return false;
            }
            //  $scope.pageLoader = true;
            //  $scope.detailDiv = false;
            $scope.stateLoader = true;
            Service.httpGet('/list/states', country_id, function (response) {
                if (response.success) {
                    $scope.pageLoader = false;
                    //    $scope.detailDiv = true
                    $scope.states = response.data;
                    if ($state.current.name === 'admin.updateClinic' && !isSelectCountry) {
                        $scope.clinicForm.state_id = $scope.detail.address[0]['state_id']['id'].toString();
                        // $scope.refreshSelectPicker(); 
                    }
                    if (response.data.length > 0) {
                        $scope.isStateAvailable = true;
                    } else {
                        $scope.isStateAvailable = false;
                    }

                } else {
                    $scope.isStateAvailable = false;
                    $scope.states = []
                    $scope.clinicForm.state_id = '';
                    // UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.stateLoader = false;
            }, function (error) {
                $scope.isStateAvailable = false;
                $scope.stateLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };


        /*
         * User Unique Validate
         */
        $scope.validateClinic = function (formType) {
            if ($scope.form.$valid) {
                $scope.clinicBtn = true;
                Service.httpPost('/account/validate-unique-fields', {
                    'id': $scope.clinicId,
                    'clinic_ref_id': $scope.clinicForm.clinic_id,
                    'email': $scope.clinicForm.email,
                    'username': $scope.clinicForm.username
                }, function (response) {
                    if (response.success) {
                        if (validateForm(response.data, formType)) {
                            if (formType === 'create') {
                                $scope.createClinic();
                            } else {
                                $scope.updateClinic();
                            }
                        } else {
                            $scope.clinicBtn = false;
                        }
                    } else {
                        $scope.clinicBtn = false;
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                }, function (error) {
                    $scope.clinicBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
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

            if (data.clinic_ref_id && formType === 'create') {
                angular.element("#invalidClinic").show();
                validate = false;
            }
            return validate;
        }

        /*
         * Search clinics by alphabets
         */
        $scope.alphabet = '';
        $scope.searchByAlphabet = function (alphabet, index) {
            $scope.alphabet = alphabet;
            angular.forEach($scope.alphabets, function (val) {
                angular.element('.alphabet_' + val).removeClass('active');
            });
            angular.element('.alphabet_' + alphabet).addClass('active');
            if ($state.current.name === 'clinic.assignedClinics') {
                $scope.schedulerAssginedClinics();
            }else{
                $scope.getClinics();
            }
            
        }
        $scope.resetAll = function () {
            angular.forEach($scope.alphabets, function (val) {
                angular.element('.alphabet_' + val).removeClass('active');
            });
            $scope.alphabetValue = null;
            $scope.alphabet = '';
            $scope.searchUserName = '';
            $scope.clinic_id = '';
            if ($state.current.name === 'clinic.assignedClinics') {
                $scope.schedulerAssginedClinics();
            }else{
                $scope.getClinics();
            }
            
        }
        /*
         * Get clinic list
         */
        $scope.getClinics = function (page) {
            $scope.clinicList = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = ($scope.selectedPageSize) ? $scope.selectedPageSize : 10;
            Service.httpGet('/clinic', {
                page: $scope.currentPage,
                page_size: $scope.selectedPageSize,
                search: $scope.searchUserName,
                expand: 'user',
                alphabet: $scope.alphabet
            }, function (response) {
                if (response.success) {
                    $scope.clinicList = response.data.items;
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    $scope.noRecordFound = (response.data.items.length) ? false : true;
                    $scope.alphabetValue = null;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
            }, function (error) {
                $scope.listLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });

        };
        if ($state.current.name === 'admin.clinicList' || $state.current.name === 'admin.allClinics') {
            $scope.getClinics();
        }

        /*
         * Delete Doctor
         */
        $scope.deleteClinic = function (index, id) {
            Service.bootboxConfirm('clinic_delete', function (response) {
                if (response) {
                    Service.httpDelete('/clinic', id, function (response) {
                        if (response.success) {
                            $scope.getClinics($scope.currentPage);
                            UtilityService.showToast('success', Message.getSuccessMessage('delete_clinic'));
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
            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
            $state.go('admin.clinicList');
        };

        /*
         * Clinic list
         */
        $scope.clinicDetail = function () {
            $scope.pageLoader = true;
            $scope.detailDiv = false;
            Service.httpGet('/clinic/' + $stateParams.id, {
                expand: 'user,address,privileges'
            }, function (response) {
                if (response.success) {
                    if (!response.data) {
                        $scope.redirectToListing();
                    }

                    $scope.clinicId = response.data.user.id;
                    $scope.detail = response.data;
                    $scope.age = UtilityService.calculateAge(response.data.date_of_birth);
                    $scope.profilePic = true;
                    $scope.setClinicDetail($scope.detail);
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

        if ($state.current.name === 'admin.clinicProfile' || $state.current.name === 'admin.updateClinic') {
            if($state.current.name === 'admin.updateClinic'){
                $scope.countryList();
            }
            $scope.clinicDetail();
        }

        /*
         *  Convert array to string
         */
        $scope.getPrivilegesName = function (data, type) {
            var privilege = '';
            if (data) {
                data.forEach(function (val) {
                    if (val.privilege_id) {
                        if (type === val.privilege_id.type) {
                            console.log(val.privilege_id.name);
                            if (val.privilege_id.name == 'E-Prescribe') {
                                var name = 'e-Prescribe';
                            } else {
                                var name = val.privilege_id.name;
                            }
                            console.log(name);

                            privilege += name + ', ';
                        }
                    }
                });
                return privilege.replace(/,\s*$/, "");
            }

        };
        /*
         * Fill form data 
         */
        $scope.setClinicDetail = function (data) {
            $scope.clinicForm = data.user;
            $scope.clinicForm.country_code = data.user.country_code;
            $scope.clinicForm.phone_number = data.user.phone_number;
            $scope.clinicForm.phone_number_iso = data.user.phone_number_iso;
            // $scope.phone_number = '+' + $scope.clinicForm.country_code + $scope.clinicForm.phone_number;

            $scope.clinicForm.logo = data.logo;
            $scope.clinicForm.temp_logo = data.logo_file;
            $scope.profilePic = data.logo;
            /*var ifProfilePic = $scope.profilePic.split('/');
             angular.forEach(ifProfilePic, function (val) {
             if (val == 'logo.png') {
             $scope.profilePic = false;
             $scope.clinicForm.temp_logo = '';
             }
             });*/

            $scope.clinicForm.clinic_name = data.clinic_name;
            $scope.clinicForm.contact_name = data.contact_name;
            $scope.clinicForm.number_of_doctors = data.number_of_doctors;
            $scope.clinicForm.clinic_id = data.clinic_id;
            $scope.clinicForm.emr_link = (data.emr_link) ? data.emr_link : '';
            $scope.clinicForm.add_cart = data.add_cart;
            $scope.clinicForm.number_of_cart = (data.number_of_cart) ? data.number_of_cart : '';
            $scope.clinicForm.e_prescribe = (data.e_prescribe) ? data.e_prescribe : '';
            $scope.clinicForm.booking_type = (data.booking_type) ? data.booking_type : '';
            $scope.clinicForm.email_sent_from = (data.email_sent_from) ? data.email_sent_from : ''; 
            $scope.clinicForm.email_sent_from_name = (data.email_sent_from_name) ? data.email_sent_from_name : ''; 
            $scope.clinicForm.eazyscripts = data.eazyscripts;
            $scope.clinic_key = data.clinic_key;
            $scope.clinicForm.street = (data.address.length) ? data.address[0]['street'] : '';
            $scope.clinicForm.city = (data.address.length) ? data.address[0]['city'] : '';
            $scope.clinicForm.zipcode = (data.address.length) ? data.address[0]['zipcode'] : '';
            $scope.clinicForm.country_id = (data.address[0]['country_id']) ? data.address[0]['country_id']['country_id'] : '';
            $scope.getStates($scope.clinicForm.country_id, false);
            $scope.clinicForm['doctorPrivileges'] = {};
            $scope.clinicForm['patientPrivileges'] = {};
            $scope.clinicForm.allow_messaging = data.allow_messaging;
            if ($scope.clinicForm.number_of_cart != '') {
                angular.element("#noOfCartDiv").show();
            }

            $timeout(function () {
                $scope.clinicForm.emr_list_id = data.emr_list_id.id;
                angular.element('#emr_list_id').selectpicker('refresh');
            }, 500)
            $scope.setPrivileges();
        };

        $scope.setPrivileges = function () {
            $timeout(function () {
                if ($scope.detail.privileges.length) {
                    angular.forEach($scope.detail.privileges, function (val) {
                        if (val.privilege_id) {
                            if (val.privilege_id.type === 'doctor') {
                                $scope.clinicForm['doctorPrivileges'][val.privilege_id.id] = true;
                            }
                            if (val.privilege_id.type === 'patient') {
                                $scope.clinicForm['patientPrivileges'][val.privilege_id.id] = true;
                            }

                        }
                    });
                    $scope.defaultPrivileges.forEach(function (defPrev) {
                        $scope.clinicForm['doctorPrivileges'][defPrev] = true;
                    });
                }
            }, 2000);
        };

        /*
         * Delete Clinic profile pic
         */
        $scope.deleteProfilelPic = function () {
            $scope.profilePic = false;
            $scope.clinic_logo = 'deleted';
        };


        /*
         * Check phone number Exist
         */
        $scope.checkPhoneNumberExist = function () {
            angular.element("#phoneNumberExist").hide();
            if (!$scope.clinicForm.phone_number) {
                return false;
            }
            if ($state.current.name === 'admin.updateClinic') {
                var userId = $stateParams.id;
            } else {
                userId = '';
            }
            // var phone_number = UtilityService.getPhoneNumber($scope.phone_number, $scope.selectedcountry.dialCode);
            var phone_number = $scope.clinicForm.phone_number;
            Service.httpPost('/clinic/check-phone-number', {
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
        /*
         * Check clinic id exiest
         */
        $scope.checkClinicIdExist = function () {
            angular.element("#invalidClinic").hide();
            if (!$scope.clinicForm.clinic_id) {
                return false;
            }
            if ($state.current.name === 'admin.createClinic') {
                Service.httpPost('/clinic/check-clinic-id', {
                    clinicId: $scope.clinicForm.clinic_id
                }, function (response) {
                    if (response.success) {
                        $scope.isPhoneExist = Boolean(response.data);
                        if ($scope.isPhoneExist) {
                            angular.element("#invalidClinic").show();
                        } else {
                            angular.element("#invalidClinic").hide();
                        }
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };
        /**
         * Function will use by admin for update clinic password in the system 
         * @param type $stateParams.id that is clinic id
         * @param type $scope.PasswordForm that contain new password of the clinic
         * @return boolean true||false 
         */
        $scope.adminPasswordUpdate = function () {
            if ($scope.form.$valid) {
                $scope.changeBtn = true;
                Service.httpPost('/clinic/update-password/' + $stateParams.id, $scope.PasswordForm, function (response) {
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

        /*
         * Check Email Exist
         */
        $scope.checkEmailExist = function () {
            angular.element("#emailExist").hide();
            if (!$scope.clinicForm.email) {
                return false;
            }
            Service.httpPost('/user/check-email', {
                email: $scope.clinicForm.email,
                userId: $scope.clinicForm.id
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


        /**
         * @descA get scheduler clinics
         * used to clinic dropdown at today-schedule
         * first clinic will be selected and fetch month's appointments 
         */
        $scope.getSchedulerClinics = function ($select, $event, open, page_size, callback) {
            if (open) {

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

                        if (callback) {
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

        $scope.onSchClinicSelect = function (obj, model) {
            $scope.selectedClinic = obj.id;
            $scope.getAppointmentsByMonthByClinic();
        }

        if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') {
            $scope.getSchedulerClinics(false, false, true, false, function () {
                if ($scope.schedulerClinics.length > 0) {
                    $scope.schClinic.selected = $scope.schedulerClinics[0];
                    $scope.selectedClinic = $scope.schedulerClinics[0].id;
                    // $scope.getAppointmentsByMonthByClinic();
                }
            });
        }

        $scope.getAppointmentsByMonthByClinic = function (dateObj) {
            $scope.todayApppointmentList = [];
            $scope.calendarLoder = true;
            $scope.todayListNoRecordFound = false;
            dateObj = ($scope.calendarDate) ? $scope.calendarDate : UtilityService.startAndEndDateOfMonth();
            Service.httpGet('/clinic-admin/appointments-by-month-by-clinic', {
                clinic_id: $scope.selectedClinic,
                from_date: dateObj.start,
                to_date: dateObj.end,
                timezone: $scope.timezone,
                expand: 'patient'
            }, function (response) {
                if (response.success) {
                    $scope.eventSources[2] = [];
                    angular.element('.fc-today[data-date="' + $scope.currentDate + '"]').addClass('currentdate');
                    angular.element('.cell-bg').removeClass('cell-bg');
                    angular.forEach(response.data, function (appointmentData) {
                        if (appointmentData.appointments.length) {
                            angular.element('.fc-day[data-date="' + appointmentData.date + '"]').addClass('cell-bg');
                            angular.element('.fc-day[data-date="' + appointmentData.date + '"]').addClass('cell-bg');
                            if (appointmentData.appointments.length > 1) {
                                var appointmentText = 'APPOINTMENTS';
                            } else {
                                var appointmentText = 'APPOINTMENT';
                            }

                            var title_data = appointmentData.appointments.length; //'<span id="app_'+appointmentData.date+'">'++'</span>'
                            $scope.eventSources[2].push({
                                title: title_data + ' ' + appointmentText,
                                start: appointmentData.date,
                                appointments: appointmentData.appointments
                            });
                        }

                        if (appointmentData.date === $scope.currentDate) {
                            angular.element('.fc-today[data-date="' + $scope.currentDate + '"]').removeClass('currentdate');
                        }

                        angular.forEach(appointmentData.appointments, function (appointment) {
                            var currentDate = UtilityService.currentDate();
                            var appointmentDate = moment(appointment.end_time).format('YYYY-MM-DD');
                            if (currentDate == appointmentDate) {
                                $scope.todayApppointmentList.push(appointment);
                                $(".patientlist-sidebar .panel-body").mCustomScrollbar("update"); // to refresh scroller in sidebar
                            }

                        });


                    });

                    $scope.todayListNoRecordFound = ($scope.todayApppointmentList.length) ? false : true;

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.calendarLoder = false;
            }, function (error) {
                $scope.calendarLoder = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * Change Appointment Status
         */
        /*$scope.changeStatus = function (status, id) {
            $scope.apLoader = true;
            $('#acceptbtn_' + id).attr("disabled", true);
            $('#accept_' + id).attr("disabled", true); // to disable multiple click
            Service.httpGet('/appointment/status-update', {
                appointment_id: id,
                status: status
            }, function (response) {
                if (response.success) {
                    $scope.apLoader = false;
                    if (status == 'reject') {
                        UtilityService.showToast('success', Message.getSuccessMessage('status_change_reject'));
                    } else {
                        UtilityService.showToast('success', Message.getSuccessMessage('status_change_accept'));
                    }
                    $scope.getAppointmentsByMonthByClinic();
                    // $scope.getAppointmentsByDate(false, "rightbar");
                    if (status == 'reject') {
                        $scope.appointCount = $scope.appointCount - 1;
                        $('#list_' + id).remove();
                    }

                    if (status == 'accept' || status == 'entered') {
                        $('.reject_' + id).hide();
                        $('#acceptbtn_' + id).addClass('accepted');
                        $('#accept_' + id).next().text('Accepted');
                    }

                    // if(status == 'reject'){
                    //  $scope.prortc.sendNotification($rootScope.user.id,response.data.clinic_user_id,'', 'cancel_appointment');
                    //  $scope.prortc.sendNotification($rootScope.user.id,response.data.patient_user_id,'', 'cancel_appointment');
                    //  }else{
                    //  $scope.prortc.sendNotification($rootScope.user.id,response.data.clinic_user_id,'', 'accept_appointment');
                    //  $scope.prortc.sendNotification($rootScope.user.id,response.data.patient_user_id,'', 'accept_appointment');
                    //  }

                    if ($scope.appointCount <= 0) {
                        UtilityService.angularElementByID('upcominappoinment').modal('hide');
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
        };*/


        $scope.showprofilepage = function (patient_id) {
            UtilityService.angularElementByID('upcominappoinment-show').modal('hide');
            $timeout(function () {
                $state.go('clinic.patientProfile', {
                    id: patient_id
                }, {
                    reload: true,
                    inherit: false,
                    notify: true,
                    newtab: true
                });
            }, 500);

        }

        $scope.showprofilepageNewTab = function (patient_id) {
            UtilityService.angularElementByID('upcominappoinment-show').modal('hide');
            $timeout(function () {
                window.open('clinic/patient-profile/' + patient_id, '_blank');
            }, 500);

        }

        $scope.formateTime = function (dateTime) {
            if (dateTime) {
                return UtilityService.formateTime(dateTime);
            }
        };

        $scope.showAppointments = function (selectedDate) {
            $scope.upcomingApppointmentList = selectedDate.appointments;
            UtilityService.angularElementByID('upcominappoinment-show').modal('show');
            angular.element(window).resize(function () {
                var modalheader = angular.element('.upcominappoinment-popup .modal-header').outerHeight(true) + 150;
                var window_height = angular.element(window).height();
                angular.element(".upcominappoinment-popup .modal-body").css('max-height', window_height - modalheader);
            }).resize();
            angular.element(".upcominappoinment-popup .modal-body").mCustomScrollbar({
                theme: "minimal-dark",
                axis: "y",
                autohide: "false"
            });

        }


        /* calendar config object */
        $scope.uiConfig = {
            calendar: {
                height: 'auto',
                editable: false,
                schedulerLicenseKey: 'GPL-My-Project-Is-Open-Source',
                header: {
                    left: 'title',
                    center: '',
                    right: 'prev,next'
                },
                eventClick: $scope.showAppointments,
                eventDrop: $scope.alertOnDrop,
                eventResize: $scope.alertOnResize
            }
        };
        $scope.calEventsExt = {
            color: '#f00',
            textColor: 'yellow'
                    //events: []
        };
        $scope.eventsF = function (start, end, timezone, callback) {
            var s = new Date(start).getTime() / 1000;
            var e = new Date(end).getTime() / 1000;
            var m = new Date(start).getMonth();
            //var events = [];
            if ($scope.eventClick) {
                var currentMonthYear = $(".fc-left h2").text();
                $scope.getCurrentMonth(currentMonthYear);
            }
            callback($scope.events);
            $scope.eventClick = true;
        };

        $scope.eventSources = [$scope.calEventsExt, $scope.eventsF, []];

        $scope.getCurrentMonth = function (currentMonthYear) {
            var monthYearArr = currentMonthYear.split(' '),
                    date = '01' + '-' + monthYearArr[0] + ' ' + monthYearArr[1],
                    dateObj = UtilityService.startAndEndDateOfMonth(date);
            $scope.calendarDate = dateObj;
            $scope.getAppointmentsByMonthByClinic();
        };

        /*----------------add appointment--------------------------------*/
        $scope.reasons = [];
        $scope.specialities = [];
        $scope.selectPatient = {};
        $scope.appointmentFormObj = angular.copy({
            'appointment': {
                doctor_schedule_id: '',
                doctor_id: '',
                patient_id: '',
                date: '',
                start_time: '',
                end_time: '',
                timezone: UtilityService.currentTimezone()
            },
            reason: '',
            questionnaire: '',
            payment: {
                token: $scope.client_key,
                amount: $scope.amount
            }
        });
        $scope.appointmentForm = $scope.appointmentFormObj;

        $scope.bookingOptions = {
            changeYear: true,
            changeMonth: true,
            yearRange: '1900:-0',
            dateFormat: "mm/dd/yy",
            minDate: new Date(),
            // maxDate: 'today',
            showWeeks: false
        };
        $scope.appointment_date = new Date();

        $scope.modeOfCommunication = [];

        $scope.titleCase = function (str) {
            return str.replace(/\w\S*/g, function (txt) {
                return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
            });
        }

        $scope.changeBdayFormat = function (date) {
            var date = moment(date);
            return date.isValid() ? date.format('MM/DD/YYYY') : ' - - ';
        }

        $scope.speciallityList = function (clinic_id) {
            Service.httpGet('/list/doctors-specialities', clinic_id, function (response) {
                if (response.success) {
                    $scope.specialities = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', error);
            });
        };

        $scope.createAppointment = function (doc) {
            $scope.submitType = "addNew";
            $scope.addEditTitle = "ADD A NEW APPOINTMENTS";
            $scope.selectClinic.selected = undefined;
            $scope.selectPatient.selected = undefined;
            $scope.selectDoctor.selected = undefined;
            $scope.doctor_id = '';
            $scope.clinic_id = '';
            $scope.doctor_id = '';
            $scope.appointment_date = new Date();
            $scope.fiveMinSlotes = [];
            $scope.fifteenMinSlotes = [];
            $scope.thirtyMinSlotes = [];
            $scope.fortyfiveMinSlotes = [];
            $scope.sixtyMinSlotes = [];
            $scope.patient = [];
            $scope.specialities = [];
            $scope.reasons = [];

            $scope.telephoneMode = false;
            $scope.videoMode = false;
            $scope.clinicMode = false;
            $scope.appointmentForm.reason = '';

            $scope.appointmentForm = angular.copy($scope.appointmentFormObj);
            $scope.appointmentFrmAll.$setPristine();
            $scope.appointmentFrmAll.$setUntouched();

            angular.element('#addAppoinment').modal('show');

        };

        $scope.PatientPage = 1;
        $scope.totalPatientPage = 0;
        $scope.loadingPatient = false;
        $scope.getpatientName = function ($select, $event, open, patient_id, callback) {
            var clinic_id = $scope.clinic_id;

            if (clinic_id && open) {

                var searchKeyword = '';
                if (!$event) {
                    $scope.PatientPage = 1;
                    $scope.patient = [];

                } else {
                    $event.stopPropagation();
                    $event.preventDefault();
                    $scope.PatientPage++;
                }

                if ($select) {
                    searchKeyword = $select.search;
                }

                var param =
                        {
                            page: $scope.PatientPage,
                            page_size: 30,
                            clinic_id: clinic_id,
                            patient_id: patient_id || '',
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
                            $scope.totalPatientPage = response.data._meta.pageCount;
                        }

                        if (callback) {
                            callback();
                        }

                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.loadingPatient = false;
                }, function (error) {
                    UtilityService.showToast('error', error);
                });

            }
        }

        /**
         * @descA get scheduler clinics 
         * used to clinic dropdown at today-schedule at
         * in add appointment form   
         */
        $scope.getschedulerClinicsForm = function ($select, $event, open, clinic_id, callback) {
            if (open) {

                var searchKeyword = '';
                if (!$event) {
                    $scope.schFormClinicPage = 1;
                    $scope.schedulerClinicsForm = [];

                } else {
                    $event.stopPropagation();
                    $event.preventDefault();
                    $scope.schFormClinicPage++;
                }

                if ($select) {
                    searchKeyword = $select.search;
                }

                var param =
                        {
                            page: $scope.schFormClinicPage,
                            page_size: 30,
                            clinic_id: clinic_id || '',
                            search: searchKeyword
                        }
                $scope.loadingSchFormClinic = true;
                Service.httpGet('/clinic-admin/get-sch-clinic-list', param, function (response) {
                    if (response.success) {
                        if (response.data.items.length > 0) {
                            $scope.schedulerClinicsForm = $scope.schedulerClinicsForm.concat(response.data.items);
                            $scope.totalSchFormClinicPage = response.data._meta.pageCount;
                        }

                        if (callback) {
                            callback();
                        }

                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.loadingSchFormClinic = false;
                }, function (error) {
                    UtilityService.showToast('error', error);
                });

            }
        }


        /**
         * @desc get doctor's list 
         * for add appointment form
         */
        $scope.getDoctorName = function ($select, $event, open, doctor_id, callback) {
            var clinic_id = $scope.clinic_id;

            if (clinic_id && open) {

                var searchKeyword = '';
                if (!$event) {
                    $scope.doctorPage = 1;
                    $scope.doctorListForm = [];

                } else {
                    $event.stopPropagation();
                    $event.preventDefault();
                    $scope.doctorPage++;
                }

                if ($select) {
                    searchKeyword = $select.search;
                }

                var param =
                        {
                            page: $scope.doctorPage,
                            page_size: 30,
                            clinic_id: clinic_id,
                            doctor_id: doctor_id || '',
                            country_id: $scope.country_id,
                            state_id: $scope.state_id,
                            speciality_id: $scope.speciality_id,
                            search: searchKeyword,
                            status: 'active',
                            expand: 'user,doctorreviews'
                        }
                $scope.loadingDoctor = true;
                Service.httpGet('/doctor', param, function (response) {
                    if (response.success) {
                        if (response.data.items.length > 0) {
                            $scope.doctorListForm = $scope.doctorListForm.concat(response.data.items);
                            $scope.totalDoctorPage = response.data._meta.pageCount;
                        }

                        if (callback) {
                            callback();
                        }

                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.loadingDoctor = false;
                }, function (error) {
                    UtilityService.showToast('error', error);
                });

            }
        };

        $scope.onDoctorSelect = function (obj, model) {
            $scope.doctor_id = obj.id;
            $scope.getReasons($scope.doctor_id);
            $scope.getDoctorDetail($scope.doctor_id);
        }

        $scope.resetDoctorDetails = function () {
            $scope.fiveMinSlotes = [];
            $scope.fiveMinBookedAppntmnts = [];
            $scope.fifteenMinSlotes = [];
            $scope.fifteenMinBookedAppntmnts = [];
            $scope.thirtyMinSlotes = [];
            $scope.thirtyMinBookedAppntmnts = [];
            $scope.fortyfiveMinSlotes = [];
            $scope.fortyfiveMinBookedAppntmnts = [];
            $scope.sixtyMinSlotes = [];
            $scope.sixtyMinBookedAppntmnts = [];
            $scope.doctorListForm = [];
            $scope.selectDoctor.selected = undefined;
            $scope.doctor_id = '';
        }


        $scope.getReasons = function (doctorID, callback) {
            $scope.appointmentForm.appointment.doctor_id = doctorID;
            Service.httpGet('/doctor/' + doctorID + '/reason-of-visit', {}, function (response) {
                if (response.success) {
                    $scope.reasons = [];
                    if (response.data.length > 0) {
                        $scope.reasons = response.data;
                        $timeout(function () {
                            $('.selectpicker, select[selectpicker]').selectpicker('refresh');
                        }, 1);
                    }

                    if (callback) {
                        callback();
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

        /*
         * Get schedules by clinic id and day no
         */
        $scope.getSchedules = function (selectedDay, selecteDate) {

            var day = (selectedDay) ? selectedDay : moment().day().toString(); // Return day count 0 1 2 3 4 5 6
            var date = (selecteDate) ? selecteDate : moment().format('YYYY-MM-DD'); // Return day count 0 1 2 3 4 5 6
            var doctor_id = $scope.doctor_id;
            var clinic_id = $scope.clinic_id
            $scope.scheduleLoader = true;
            $scope.noScheduleFound = false;
            Service.httpGet('/patient/schedule-by-doctor', {
                doctor_id: doctor_id,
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

        $scope.getDoctorDetail = function (doctorID, callback) {
            $scope.appointmentForm.appointment.doctor_id = doctorID;
            $scope.pageLoader = true;
            $scope.stepForm = false;
            Service.httpGet('/doctor/' + doctorID, {
                expand: 'user,clinic'
            }, function (response) {
                if (response.success) {
                    $scope.doctorDetail = response.data;
                    $scope.modeOfCommunication = response.data.mode_of_appointment.split(",");
                    $scope.telephoneMode = ($scope.modeOfCommunication.indexOf('phone') !== -1) ? true : false;
                    $scope.videoMode = ($scope.modeOfCommunication.indexOf('video') !== -1) ? true : false;
                    $scope.clinicMode = ($scope.modeOfCommunication.indexOf('clinic') !== -1) ? true : false;

                    if ($scope.modeOfCommunication.length == 1) {
                        if ($scope.clinicMode) {
                            $scope.appointmentForm.appointment.mode = 'clinic';
                        }
                        if ($scope.videoMode) {
                            $scope.appointmentForm.appointment.mode = 'video';
                        }
                        if ($scope.telephoneMode) {
                            $scope.appointmentForm.appointment.mode = 'phone';
                        }
                    }

                    if (callback) {
                        callback();
                    } else {
                        $scope.getSchedules();
                    }

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * Select Date
         */
        $scope.selectDate = function () {
            console.log($scope.appointment_date);
            $scope.currentTime = [];
            $scope.fifteenMinSlotes = [];
            $scope.thirtyMinSlotes = [];
            $scope.fortyfiveMinSlotes = [];
            $scope.sixtyMinSlotes = [];
            $scope.clinicActive = '';
            $scope.telephoneActive = '';
            $scope.videoActive = '';
            $scope.clinicActive = '';
            $scope.appointmentForm.appointment.start_time = '';
            $scope.appointmentForm.appointment.mode = '';
            var date = UtilityService.dbDateFormate($scope.appointment_date);
            var day = moment($scope.appointment_date).day().toString();
            $scope.appointmentForm.appointment.date = date;

            // $scope.appointmentForm.appointment.doctor_id = $scope.doctorDetail.id;
            // $scope.appointmentForm.appointment.patient_id = $scope.userDetail.patients[0]['id'];
            $scope.getSchedules(day, date);
            $scope.currentSelectedDate = moment(date).format('MMMM Do YYYY');
        };


        /*
         * Check Appointment booked 
         */
        $scope.checkAppointmentBooked = function (slot, duration) {
            var selectedDate = UtilityService.dbDateFormate($scope.appointmentForm.appointment.date),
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



        $scope.onClinicSelect = function (item, model) {
            $scope.clinic_id = item.id;
            $scope.speciallityList(item.id);
            $timeout(function () {
                angular.element('.selectpicker').selectpicker();
                angular.element('.selectpicker').selectpicker('refresh');
            }, 2000);
        }

        $scope.onPatientSelect = function (item, model) {
            $scope.appointmentForm.appointment.patient_id = item.id;
        }


        $scope.submitAppointment = function () {
            if ($scope.appointmentFrmAll.$valid) {
                $scope.paymentBtn = true;
                $scope.confirmPayBtn = true;
                if ($scope.appointmentForm.reason == 'Other') {
                    $scope.appointmentForm.reason = ($scope.otherReasonOfVisit) ? $scope.otherReasonOfVisit : 'other';
                }
                Service.httpPost('/appointment', $scope.appointmentForm, function (response) {
                    if (response.success) {
                        $scope.confirmPayBtn = false;
                        angular.element('#addAppoinment').modal('hide');
                        $scope.getAppointmentsByMonthByClinic();
                        UtilityService.showToast('success', Message.getSuccessMessage('appointment_booked'));

                        Service.httpPost('/doctor/get-doctor-user-id', {
                            doctor_id: $scope.appointmentForm.appointment.doctor_id
                        }, function (response) {
                            if (response.success) {
                                // $scope.$parent.webrtc.sendNotification(response.data, '', 'book_appointment');
                                // $scope.prortc.sendNotification($rootScope.user.id, response.data, '', 'book_appointment');
                                // console.log($state.current.name);
                                // $scope.prortc.sendNotification($rootScope.user.id, $scope.userDetail.patients[0]['clinic_id']['user_id'], '', 'book_appointment');

                            }
                        });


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
                    $scope.confirmPayBtn = false;
                    $scope.paymentBtn = false;
                }, function (error) {
                    $scope.paymentBtn = false;
                    $scope.confirmPayBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }

        };

        $scope.updateAppointment = function () {
            if ($scope.appointmentFrmAll.$valid) {
                if ($scope.appointmentForm.reason == 'Other') {
                    $scope.appointmentForm.reason = ($scope.otherReasonOfVisit) ? $scope.otherReasonOfVisit : 'other';
                }
                $scope.paymentBtn = true;
                $scope.confirmPayBtn = true;
                Service.httpPut('/appointment/update', $scope.appointment_id, $scope.appointmentForm, function (response) {
                    $scope.confirmPayBtn = false;
                    if (response.success) {

                        angular.element('#addAppoinment').modal('hide');
                        $scope.getAppointmentsByMonthByClinic();
                        UtilityService.showToast('success', 'Appointment updated successfully.');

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
                    $scope.confirmPayBtn = false;
                }, function (error) {
                    $scope.paymentBtn = false;
                    $scope.confirmPayBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }

        };



        $scope.setPatientDropDown = function () {
            angular.forEach($scope.patient, function (obj) {
                if ($scope.patient_id == obj.id) {
                    $scope.selectPatient.selected = obj;
                }
            });
        }

        $scope.setDoctorDropDown = function () {
            angular.forEach($scope.doctorListForm, function (obj) {
                if ($scope.doctor_id == obj.id) {
                    $scope.selectDoctor.selected = obj;
                }
            });
        }

        $scope.setReasonDropDown = function () {
            $timeout(function () {
                angular.element('.selectpicker').selectpicker();
                angular.element('.selectpicker').selectpicker('refresh');
            }, 1000);
        }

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

        $scope.editBooking = function (id) {
            $scope.submitType = 'edit';
            $scope.addEditTitle = "EDIT APPOINTMENTS";
            Service.httpGet('/appointment/' + id, {
                expand: 'schedule'
            }, function (response) {
                if (response.success) {

                    $scope.appointment_id = response.data.id;
                    $scope.clinic_id = response.data.schedule.clinic_id
                    $scope.doctor_id = response.data.doctor_id;
                    $scope.patient_id = response.data.patient_id

                    $scope.appointmentForm.appointment.patient_id = $scope.patient_id;
                    $scope.appointmentForm.reason = response.data.reason_of_visit;
                    $scope.appointmentForm.appointment.mode = response.data.mode
                    $scope.appointmentForm.appointment.doctor_schedule_id = response.data.doctor_schedule_id;
                    $scope.appointmentForm.appointment.start_time = response.data.start_time;
                    $scope.appointmentForm.appointment.end_time = response.data.end_time;
                    $scope.appointment_date = new Date(response.data.date);

                    /*-----------------------------------------------*/
                    $scope.speciallityList($scope.clinic_id);
                    $scope.getschedulerClinicsForm(false, false, true, $scope.clinic_id, function () {
                        angular.forEach($scope.schedulerClinicsForm, function (obj) {
                            if ($scope.clinic_id == obj.id) {
                                $scope.selectClinic.selected = obj;
                                $scope.getDoctorName(false, false, true, $scope.doctor_id, $scope.setDoctorDropDown)

                            }
                        });
                    });

                    $scope.getpatientName(false, false, true, $scope.patient_id, $scope.setPatientDropDown);

                    $scope.getReasons($scope.doctor_id, $scope.setReasonDropDown);

                    $scope.getDoctorDetail($scope.doctor_id, $scope.setScheduleSlot);


                    UtilityService.angularElementByID('upcominappoinment-show').modal('hide');
                    $timeout(function () {
                        UtilityService.angularElementByID('addAppoinment').modal('show');
                    }, 1000);


                } else {

                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.paymentBtn = false;
            }, function (error) {
                $scope.paymentBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }

        $scope.deleteBooking = function (id) {
            Service.bootboxConfirm('appointment_delete', function (response) {
                if (response) {
                    Service.httpGet('/appointment/delete/' + id, {}, function (response) {
                        if (response.success) {

                            UtilityService.angularElementByID('upcominappoinment-show').modal('hide');
                            UtilityService.showToast('success', Message.getSuccessMessage('delete_appointment'));

                        } else {

                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                        $scope.getAppointmentsByMonthByClinic();
                    }, function (error) {
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    });
                }
            });
        }

        /*
         * Auther Harish Mahajan <harishm@neuronsolutions.com>
         * @des function will use for upload a clinic logo and image 
         * return boolean 
         */
        $scope.submitSetting = function () {
            if ($scope.form.$valid) {
                $scope.changeBtn = true;
                $scope.adminSettingForm.clinic_image = $scope.clinic_image;
                $scope.adminSettingForm.clinic_logo = $scope.clinic_logo;
                Service.httpMultiPart('/clinic/setting', $scope.adminSettingForm, function (response) {
                    if (response.success) {
                        angular.element('#clinicImage').val('');
                        $scope.adminSettingForm.clinic_image = '';
                        angular.element('#clinicLogo').val('');
                        $scope.adminSettingForm.clinic_logo = '';
                        $scope.adminSettingForm.name = '';
                        $scope.resetForm();
                        UtilityService.showToast('success', Message.getSuccessMessage('upload_pdf'));
                    }
                    $scope.changeBtn = false;
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };
        $scope.resetForm = function () {
            $scope.form.$setPristine();
            $scope.form.$setUntouched();
        };

        $scope.checkothervlaue = function () {
            if ($scope.appointmentForm.reason == 'Other') {
                $('.otherReason').show();
            } else {
                $scope.otherReasonOfVisit = '';
                $('.otherReason').hide();
            }
        }


        /*
         * @descH function will get emrs list
         * Emr list
         */
        $scope.emrList = function () {
            Service.httpGet('/list/emr-list', {}, function (response) {
                if (response.success) {
                    $scope.emrsList = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.privilegeLoader = false;

            }, function (error) {
                $scope.privilegeLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        if ($state.current.name == 'admin.createClinic' || $state.current.name == 'admin.updateClinic') {
            $scope.emrList();
        }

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

        $scope.makeFavUnfav = function () {
            angular.element('.my-checkbox').bootstrapSwitch({
                onSwitchChange: function (event, state) {
                    event.preventDefault();
                    var id = angular.element(this).data("id");
                    if (id) {
                        var is_favorite = (state) ? true : false;
                        Service.httpPost('/clinic-admin/mark-clinic-fav-unfav', {
                            is_favorite: is_favorite,
                            clinic_id: id
                        }, function (response) {
                            if (response.success) {
                                $scope.schedulerAssginedClinics();
                                if(is_favorite){
                                    UtilityService.showToast('success', Message.getSuccessMessage('clinic_mark_favorite'));
                                }else{
                                    UtilityService.showToast('success', Message.getSuccessMessage('clinic_mark_unfavorite'));
                                }
                                

                            } else {
                                UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                            }
                        }, function (error) {
                            UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                        });
                    }
                }
            });
        };

        $scope.changeStatus = function (status, id) {
            status = (status) ? 'active' : 'inactive';
            Service.httpPost('/clinic/change-status', {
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
        /**
         * @descA get scheduler clinics
         * used to clinic dropdown at today-schedule
         * first clinic will be selected and fetch month's appointments 
         */

        $scope.schedulerAssginedClinics = function (page) {

            $scope.assignedClinics = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = ($scope.selectedPageSize) ? $scope.selectedPageSize : 10;
            Service.httpGet('/clinic-admin/get-sch-clinic-list', {
                page: $scope.currentPage,
                page_size: $scope.selectedPageSize,
                search: $scope.searchUserName,
                alphabet: $scope.alphabet,
                is_favorite: true,
            }, function (response) {
                if (response.success) {
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    $scope.assignedClinics = response.data.items;
                    $scope.alphabetValue = null;
                    $scope.noRecordFound = ($scope.assignedClinics.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
            }, function (error) {
                $scope.listLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });

        };

        if ($state.current.name === 'clinic.assignedClinics') {
            $scope.schedulerAssginedClinics();
        }


    }
    angular.module('careclixApp.Admin').controller('ClinicController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', 'AdminService', 'UtilityFactory', 'UtilityService', 'Service', '$translatePartialLoader', ClinicController]);
    /*selectCountryPlaceontop*/
}());