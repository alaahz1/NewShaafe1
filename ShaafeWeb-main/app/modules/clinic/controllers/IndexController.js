!(function() {
    'use strict';

    function IndexController($scope, $rootScope, $state, $sce, $stateParams, $timeout, AdminService, UtilityFactory, UtilityService, Service, $translatePartialLoader,$translate) {
       
        $translatePartialLoader.addPart('clinic');
        $scope.clinicForm = angular.copy(AdminService.clinicForm);
        $scope.country = [];
        $scope.states = [];
        $scope.privileges = [];
        $scope.clinicList = [];
        $scope.currentPage = 1;
        $scope.isEmailExist = false;
        $scope.isUserNameExist = false;
        $scope.noRecordFound = false;
        $scope.state = $state.current.name;
        $scope.detailDiv = true;
        $scope.defaultCountryAndState = UtilityService.defaultCountryAndState();
        $scope.defaultPrivileges = UtilityService.defaultPrevileges();
        $scope.pageLoader = true;
        $scope.selectedcountry = {};
        $scope.payment_gatway = 'stripe';

        if ($rootScope.is_stripe == 1) {
            angular.element("#stripe-modal").modal('show');
            $rootScope.is_stripe = 0;
        }

        $scope.myProfile = function() {
            angular.element("#stripe-modal").modal('hide');
            angular.element("body").removeClass('modal-open');
            angular.element(".modal-backdrop").hide();
        }

        /*
         * Clinic Profile pic Upload nad show
         */
        $scope.clinicForm.logo = '';
        $scope.clinicForm.temp_logo = '';
        $scope.profilePicUpload = function(event) {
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
        $scope.imageIsLoaded = function(e) {
            $scope.$apply(function() {
                // $scope.clinicForm.logo = e.target.result;
                $scope.clinicForm.temp_logo = e.target.result;
            });
        };
  

        /*
         * Get Privilage Value
         */
        $scope.objectToString = function(obj) {
            var arr = [];
            for (var key in obj) {
                if (obj[key]) {
                    arr.push(key);
                }
            }
            return arr.toString();
        };

        $scope.getStates = function(country_id, isSelectCountry) {
            if (!country_id) {
                $scope.states = [];
                return false;
            }
            // $scope.pageLoader = true;
            //  $scope.detailDiv = false;
            $scope.stateLoader = true;
            Service.httpGet('/list/states', country_id, function(response) {
                if (response.success) {
                    $scope.pageLoader = false;
                    // $scope.detailDiv = true;
                    $scope.states = response.data;
                    if ($state.current.name === 'clinic.updateClinic' && !isSelectCountry) {
                        $scope.clinicForm.state_id = ($scope.detail.address[0]['state_id']) ? $scope.detail.address[0]['state_id']['id'].toString() : '';
                        //$scope.refreshSelectPicker(); 
                    }

                    if (response.data.length > 0) {
                        $scope.isStateAvailable = true;
                    } else {
                        $scope.isStateAvailable = false;
                    }

                } else {
                    $scope.isStateAvailable = false; 
                    $scope.states = [];
                    $scope.clinicForm.state_id = '';
                    // UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.stateLoader = false;
            }, function(error) {
                $scope.isStateAvailable = false;
                $scope.stateLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * Country list
         */
        $scope.countryList = function() {
            Service.httpGet('/list/country', {}, function(response) {
                if (response.success) {
                    $scope.country = response.data;
                    if ($state.current.name != "clinic.updateClinic") {
                        $scope.clinicForm.country_id = $scope.defaultCountryAndState.country_id;
                    }
                    if ($state.current.name === 'admin.createClinic') {
                        $scope.getStates($scope.defaultCountryAndState.country_id, false);
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function(error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        if ($state.current.name === 'clinic.updateClinic') {
            $scope.countryList();
        }

        /*
         * Country list
         */
        $scope.getPrivileges = function() {
            $scope.privilegeLoader = true;
            Service.httpGet('/list/privileges', {
                type: 'both'
            }, function(response) {
                if (response.success) {
                    $scope.privileges = response.data;
                    if ($state.current.name === 'admin.updateClinic') {
                        $scope.setPrivileges();
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.privilegeLoader = false;

            }, function(error) {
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


        $scope.clinicDetail = function() {
            $scope.pageLoader = true;
            $scope.detailDiv = false;
            Service.httpGet('/clinic/' + $rootScope.user.clinics[0].id, {
                expand: 'user,address,privileges,payment_settings'
            }, function(response) {
                if (response.success) {
                    $scope.profilePic = true;
                    $scope.detail = response.data;

                    $scope.age = UtilityService.calculateAge(response.data.date_of_birth);
                    $scope.setClinicDetail($scope.detail);
                } else {

                }
                $scope.pageLoader = false;
                $scope.detailDiv = true;
            }, function(error) {
                $scope.pageLoader = false;
                $scope.pageNotFound();
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        //console.log($state.current.name);
        if ($state.current.name === 'clinic.myProfile' || $state.current.name === 'clinic.updateClinic') {
            $scope.clinicDetail();
        }

        /*
         *  Convert array to string
         */
        $scope.getPrivilegesName = function(data, type) {
            var privilege = '';
            if (data) {
                data.forEach(function(val) {
                    if (val.privilege_id) {
                        if (type === val.privilege_id.type) {
                            privilege += val.privilege_id.name + ', ';
                        }
                    }
                });
                return privilege.replace(/,\s*$/, "");
            }

        };
        /*
         * Fill form data 
         */
        $scope.setClinicDetail = function(data) {
            $scope.clinicForm = data.user;

            $scope.clinicForm.country_code = data.user.country_code;
            $scope.clinicForm.phone_number = data.user.phone_number;
            $scope.clinicForm.phone_number_iso = data.user.phone_number_iso;
            // $scope.phone_number                         = '+' + $scope.clinicForm.country_code + $scope.clinicForm.phone_number;    

            $scope.clinicForm.logo = data.logo;
            $scope.clinicForm.temp_logo = data.logo_file;
            $scope.profilePic = data.logo;
            /*var ifProfilePic = $scope.profilePic.split('/');
            angular.forEach(ifProfilePic, function(val) {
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
            $scope.clinic_key = data.clinic_key;
            $scope.clinicForm.street = (data.address.length) ? data.address[0]['street'] : '';
            $scope.clinicForm.city = (data.address.length) ? data.address[0]['city'] : '';
            $scope.clinicForm.zipcode = (data.address.length) ? data.address[0]['zipcode'] : '';
            $scope.clinicForm.email_sent_from = (data.email_sent_from) ? data.email_sent_from : '';
            $scope.clinicForm.email_sent_from_name = (data.email_sent_from_name) ? data.email_sent_from_name : ''; 
            if (data.payment_settings.length) {
                for (var i in data.payment_settings){
                    console.log(i);
                    if(data.payment_settings[i].payment_gateway == 'stripe'){
                        var paymentData = data.payment_settings[i].setting;
                        $scope.clinicForm.stripe_public_key = paymentData['stripe_public_key'];
                        $scope.clinicForm.stripe_private_key = paymentData['stripe_private_key'];
                        if(data.payment_settings[i].is_used){
                            $scope.payment_gatway = 'stripe';
                        }
                    }
                    if(data.payment_settings[i].payment_gateway == 'authorize'){
                        var paymentData = data.payment_settings[i].setting;
                        $scope.clinicForm.authorize_public_key = paymentData['authorize_public_key'];
                        $scope.clinicForm.authorize_private_key = paymentData['authorize_private_key'];
                        if(data.payment_settings[i].is_used){
                            $scope.payment_gatway = 'authorize';
                        }
                    }
                    if(data.payment_settings[i].payment_gateway == 'goldenpay'){
                        var paymentData = data.payment_settings[i].setting;
                        $scope.clinicForm.goldenpay_merchant_name = paymentData['goldenpay_merchant_name'];
                        $scope.clinicForm.goldenpay_authkey = paymentData['goldenpay_authkey'];
                        if(data.payment_settings[i].is_used){
                            $scope.payment_gatway = 'goldenpay';
                        }
                    }
                    if(data.payment_settings[i].payment_gateway == 'singular_payment'){
                        var paymentData = data.payment_settings[i].setting;
                        $scope.clinicForm.singular_partner_key = paymentData['singular_partner_key'];
                        $scope.clinicForm.singular_partner_id = paymentData['singular_partner_id'];
                        if(data.payment_settings[i].is_used){
                            $scope.payment_gatway = 'singular_payment';
                        }
                    }
                    if(data.payment_settings[i].payment_gateway == 'flutterwave'){
                        var paymentData = data.payment_settings[i].setting;
                        $scope.clinicForm.flutterwave_public_key = paymentData['flutterwave_public_key'];
                        $scope.clinicForm.flutterwave_secret_key = paymentData['flutterwave_secret_key'];
                        if(data.payment_settings[i].is_used){
                            $scope.payment_gatway = 'flutterwave';
                        }
                    }

                }
            }
            //$scope.clinicForm.stripe_public_key = stripPublic;
            $scope.clinicForm.country_id = (data.address[0]['country_id']) ? data.address[0]['country_id']['country_id'] : '';
            $scope.getStates($scope.clinicForm.country_id, false);
            $scope.clinicForm['doctorPrivileges'] = {};
            $scope.clinicForm['patientPrivileges'] = {};
            $scope.setPrivileges();

            console.log($scope.clinicForm)
        };

        $scope.setPrivileges = function() {
            $timeout(function() {
                if ($scope.detail.privileges.length) {
                    angular.forEach($scope.detail.privileges, function(val) {
                        if (val.privilege_id) {
                            if (val.privilege_id.type === 'doctor') {
                                $scope.clinicForm['doctorPrivileges'][val.privilege_id.id] = true;
                            }
                            if (val.privilege_id.type === 'patient') {
                                $scope.clinicForm['patientPrivileges'][val.privilege_id.id] = true;
                            }

                        }
                    });
                    $scope.defaultPrivileges.forEach(function(defPrev) {
                        $scope.clinicForm['doctorPrivileges'][defPrev] = true;
                    });
                }
            }, 2000);
        };

        /*
         * Update Clinic form
         */
        $scope.updateProfile = function() {
            UtilityService.deleteObjectKey($scope.clinicForm, ["id", "password_hash", "password_reset_token", "auth_key", "clinic_key", "updated_at"]);
            if ($scope.form.$valid) {
                $scope.clinicBtn = true;
                $scope.clinicForm.logo = $scope.clinic_logo;
                // $scope.clinicForm.phone_number          = UtilityService.getPhoneNumber($scope.phone_number,$scope.selectedcountry.dialCode);            
                // $scope.clinicForm.phone_number_iso      = $scope.selectedcountry.iso2;
                // $scope.clinicForm.country_code          = $scope.selectedcountry.dialCode;
                $scope.clinicForm.payment_gatway          = $scope.payment_gatway;
                $scope.clinicForm.country_code = angular.element('#dialCode option:selected').data('country-code');

                Service.httpMultiPart('/clinic/update/' + $rootScope.user.clinics[0].id, $scope.clinicForm, function(response) {
                    if (response.success) {
                        $rootScope.user.phone_number = response.data.clinic_number;
                        $rootScope.user.clinics[0].logo = response.data.logo;
                        $rootScope.user.clinics[0].clinic_name = response.data.clinic_name;
                        $state.go('clinic.myProfile');
                        UtilityService.showToast('success', Message.getSuccessMessage('update_profile'));
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.clinicBtn = false;
                }, function(error) {
                    $scope.clinicBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };

        /*
         * User Unique Validate
         */
        $scope.validateClinic = function(formType) {

            if ($scope.form.$valid) {
                $scope.clinicBtn = true;
                //Service.httpPost('/account/validate-unique-fields', {'id': $rootScope.user.id, 'clinic_ref_id': $scope.clinicForm.clinic_id, 'email': $scope.clinicForm.email, 'username': $scope.clinicForm.username,'phone_number':$scope.clinicForm.phone_number}, function (response) {
                // var phone_number = UtilityService.getPhoneNumber($scope.phone_number,$scope.selectedcountry.dialCode);
                var phone_number = $scope.clinicForm.phone_number;
                Service.httpPost('/account/validate-unique-fields', {
                    'id': $rootScope.user.clinics[0].user_id,
                    'clinic_ref_id': $scope.clinicForm.clinic_id,
                    'email': $scope.clinicForm.email,
                    'username': $scope.clinicForm.username,
                    'phone_number': phone_number
                }, function(response) {
                    if (response.success) {
                        if (validateForm(response.data, formType)) {
                            $scope.updateProfile();
                        } else {
                            $scope.clinicBtn = false;
                        }
                    } else {
                        $scope.clinicBtn = false;
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                }, function(error) {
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
            return validate;
        }

        if ($state.current.name === 'clinic.clinic.updateClinic') {
            $scope.updateProfile();
        }

        /*
         * Delete Clinic profile pic
         */
        $scope.deleteProfilelPic = function() {
            $scope.profilePic = false;
            $scope.clinic_logo = 'deleted';
        };

        /*
         * Check phone number Exist
         */
        $scope.checkPhoneNumberExist = function() {
            angular.element("#phoneNumberExist").hide();
            if (!$scope.clinicForm.phone_number) {
                return false;
            }
            if ($state.current.name === 'clinic.updateClinic') {
                var userId = $rootScope.user.clinics[0].id;
            } else {
                userId = '';
            }
            // var phone_number = UtilityService.getPhoneNumber($scope.phone_number,$scope.selectedcountry.dialCode);
            var phone_number = $scope.clinicForm.phone_number;
            Service.httpPost('/clinic/check-phone-number', {
                phone_number: phone_number,
                userId: userId
            }, function(response) {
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
            }, function(error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });

        };

        /*
         * Check Email Exist
         */
        $scope.checkEmailExist = function() {
            angular.element("#emailExist").hide();
            if (!$scope.clinicForm.email) {
                return false;
            }
            Service.httpPost('/user/check-email', {
                email: $scope.clinicForm.email,
                userId: $scope.clinicForm.id
            }, function(response) {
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
            }, function(error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };



        /**
         * This function will check limit when clinic add new doctor 
         * @param logged in clinic id  
         * @return false || data
         * if return data it will able to add new doctor else get message 
         */
        $scope.checkClinicDoctorLimit = function() {
            Service.httpPost('/clinic/check-doctor-limit', {
                'clinicId': $rootScope.user.clinics[0].id,
            }, function(response) {
                if (response.data) {
                    $state.go('clinic.createDoctorProfile');
                } else {
                    UtilityService.showToast('error', 'You have reached the specified limit of adding doctors. To add more, please contact the Admin');
                }
            }, function(error) {
                $scope.doctorSaveBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        //         $scope.getEmrLink = function () {
        //            
        //               
        //            Service.httpPost('/clinic/get-emr-link', {'clinicId': $stateParams.id}, function (response) {
        //                if (response.success==true) {
        //                    var url = response.data;
        //                    $scope.EMRUrl =  $sce.trustAsResourceUrl(url);                    
        //                    $scope.listLoader = false;  
        //                } else {  
        //                    $scope.errorEmr=true;
        //                }
        //            }, function (error) {
        //                $scope.errorEmr=true;
        //            });
        //        };
        //       if($state.current.name == 'doctor.emr'){
        //        $scope.getEmrLink();
        //        }


        


    }
    angular.module('careclixApp.Clinic').controller('IndexController', ['$scope', '$rootScope', '$state', '$sce', '$stateParams', '$timeout', 'AdminService', 'UtilityFactory', 'UtilityService', 'Service','$translatePartialLoader', '$translate', IndexController]);
}());