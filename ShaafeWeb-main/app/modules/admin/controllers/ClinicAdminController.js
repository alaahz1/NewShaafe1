!(function() {
    'use strict';

    function ClinicAdminController($scope, $rootScope, $state, $stateParams, $timeout, AdminService, UtilityFactory, UtilityService, Service,$translatePartialLoader) {
        $translatePartialLoader.addPart('admin');
        $scope.clinicAdminForm = angular.copy(AdminService.clinicAdminForm);
        $scope.clinicAdminFormObject = angular.copy(AdminService.clinicAdminForm);
        $scope.clinic_admin_role = 'clinic_admin';
        $scope.country = [];
        $scope.states = [];
        $scope.clinicAdminList = [];
        $scope.clinicList = [];
        $scope.currentPage = 1;
        $scope.isEmailExist = false;
        $scope.isUserNameExist = false;
        $scope.noRecordFound = false;
        $scope.state = $state.current.name;
        // $scope.detailDiv = true;
        $scope.defaultCountryAndState = UtilityService.defaultCountryAndState();
        $scope.formObj = {
            'new_password': '',
            'confirm_password': ''
        };
        $scope.PasswordForm = angular.copy($scope.formObj);
        $scope.alphabets = UtilityFactory.alphabets();
        $scope.pageLoader = true;
        $scope.selectedcountry = {};
        $scope.clinicForm = [];
        /*
         * Added for sorting 
         */
        // $scope.orderByField = 'firstName';
        $scope.reverseSort = false;
        
        /**
         * @var clinicListpage , clinicTotalPage ,loadingClinic 
         * use for imprve clinic list at time of doctor listing in admin
         */
        $scope.clinicListpage = 1;
        $scope.clinicTotalPage = 0;
        $scope.loadingClinic = false;

        /**
         * @var to hold assign clinic object
         */
         $scope.assignedClinic = {};

        /*
         * Create Clinic admin
         */
        $scope.createClinicAdmin = function() {
            $scope.clinicBtn = true;
            $scope.cancelBtn = true;
            $scope.clinicAdminForm.clinic_role = $scope.clinic_admin_role;
            // $scope.clinicAdminForm.phone_number = UtilityService.getPhoneNumber($scope.phone_number, $scope.selectedcountry.dialCode);
            // $scope.clinicAdminForm.phone_number_iso = $scope.selectedcountry.iso2;
            // $scope.clinicAdminForm.country_code = $scope.selectedcountry.dialCode;
            $scope.clinicAdminForm.country_code = angular.element('#dialCode option:selected').data('country-code').toString();
            Service.httpPost('/clinic-admin', $scope.clinicAdminForm, function(response) {
                if (response.success) {
                    $scope.clinicAdminForm = $scope.clinicAdminFormObject;
                    $scope.resetForm();
                    $state.go('admin.clinicAdminList');
                    UtilityService.showToast('success', Message.getSuccessMessage('create_admin_clinic'));
                } else {
                    UtilityService.showToast('error', response.errors[0].message);
                }
                $scope.clinicBtn = false;
                $scope.cancelBtn = false;
            }, function(error) {
                $scope.clinicBtn = false;
                $scope.cancelBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * Reset Review Form
         */
        $scope.resetForm = function() {
            $scope.form.$setPristine();
            $scope.form.$setUntouched();
        };
        /*
         * Update Clinic admin form
         */
        $scope.updateClinicAdmin = function() {

            if ($scope.form.$valid) {
                $scope.clinicBtn = true;
                $scope.cancelBtn = true;
                $scope.clinicAdminForm.clinic_role = $scope.clinic_admin_role;

                // $scope.clinicAdminForm.phone_number = UtilityService.getPhoneNumber($scope.phone_number, $scope.selectedcountry.dialCode, $scope.clinicAdminForm.country_code);
                // $scope.clinicAdminForm.phone_number_iso = $scope.selectedcountry.iso2;
                // $scope.clinicAdminForm.country_code = $scope.selectedcountry.dialCode;
                $scope.clinicAdminForm.country_code = angular.element('#dialCode option:selected').data('country-code').toString();

                Service.httpPost('/clinic-admin/update/' + $stateParams.id, $scope.clinicAdminForm, function(response) {
                    if (response.success) {
                        $state.go('admin.clinicAdminList');
                        UtilityService.showToast('success', Message.getSuccessMessage('update_clinic_admin'));
                    } else {
                        UtilityService.showToast('error', response.errors[0].message[0].message);
                    }
                    $scope.clinicBtn = false;
                    $scope.cancelBtn = false;
                }, function(error) {
                    $scope.clinicBtn = false;
                    $scope.cancelBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };

        $scope.refreshSelectPicker = function() {
            $timeout(function() {
                angular.element('.select-picker').selectpicker();
                angular.element('.select-picker').selectpicker('refresh');
            }, 1000);
        };
        
        /*
         * Country list
         */
        $scope.countryList = function() {
            Service.httpGet('/list/country', {}, function(response) {
                if (response.success) {
                    $scope.country = response.data;
                    if ($state.current.name != "admin.updateClinicAdmin") {
                        $scope.clinicForm.country_id = $scope.defaultCountryAndState.country_id;
                    }
                    if ($state.current.name === 'admin.createClinicAdmin') {
                        $scope.clinicAdminForm.country_id = $scope.defaultCountryAndState.country_id;
                        $scope.getStates($scope.defaultCountryAndState.country_id, false);
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function(error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * State list by country id
         */
        $scope.getStates = function(country_id, isSelectCountry) {
            if (!country_id) {
                $scope.states = [];
                return false;
            }
            //  $scope.pageLoader = true;
            //  $scope.detailDiv = false;
            $scope.stateLoader = true;
            Service.httpGet('/list/states', country_id, function(response) {
                if (response.success) {
                    $scope.pageLoader = false;
                    //    $scope.detailDiv = true
                    $scope.states = response.data;
                    if ($state.current.name === 'admin.updateClinicAdmin' && !isSelectCountry) {
                        if ($scope.detail.address[0]['state_id']) {
                            $scope.clinicAdminForm.state_id = ($scope.detail.address[0]['state_id']) ? $scope.detail.address[0]['state_id']['id'].toString() : '';
                        }
                        $scope.refreshSelectPicker();
                    }

                    if (response.data.length > 0) {
                        $scope.isStateAvailable = true;
                    } else {
                        $scope.isStateAvailable = false;
                    }
                } else {
                    $scope.isStateAvailable = false;
                    $scope.clinicAdminForm.state_id = '';
                    $scope.states = [];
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
         * User Unique Validate
         */
        $scope.validateClinic = function(formType) {
            if ($scope.form.$valid) {
                var phone_number = $scope.clinicAdminForm.phone_number;
                $scope.clinicBtn = true;
                Service.httpPost('/account/validate-unique-fields', {
                    'id': $scope.clinicAdminId,
                    'username': $scope.clinicAdminForm.username,
                    'phone_number': phone_number,
                    'email': $scope.clinicAdminForm.email,
                }, function(response) {
                    if (response.success) {
                        if (validateForm(response.data, formType)) {
                            if (formType === 'create') {
                                $scope.createClinicAdmin();
                            } else {
                                $scope.updateClinicAdmin();
                            }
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
            angular.element("#emailExist").hide();
            angular.element("#phoneNumberExist").hide();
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

        /*
         * Search clinic admin by alphabets
         */
        $scope.alphabet = '';
        $scope.searchByAlphabet = function(alphabet, index) {
            $scope.alphabet = alphabet;
            angular.forEach($scope.alphabets, function(val) {
                angular.element('.alphabet_' + val).removeClass('active');
            });
            angular.element('.alphabet_' + alphabet).addClass('active');
            $scope.getClinicAdminList();
        }
        $scope.resetAll = function() {
            angular.forEach($scope.alphabets, function(val) {
                angular.element('.alphabet_' + val).removeClass('active');
            });
            $scope.alphabetValue = null;
            $scope.alphabet = '';
            $scope.searchUserName = '';
            $scope.clinic_id = '';
            $scope.assignedClinic.selected = undefined;
            $scope.getClinicAdminList();
        }
        /*
         * Get clinic admin list
         */
        $scope.getClinicAdminList = function(page) {
            $scope.clinicAdminList = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = ($scope.selectedPageSize) ? $scope.selectedPageSize : 10;
            Service.httpGet('/clinic-admin', {
                page: $scope.currentPage,
                page_size: $scope.selectedPageSize,
                search: $scope.searchUserName,
                expand: 'cliniclist',
                alphabet: $scope.alphabet,
                clinic_id: $scope.clinic_id,
            }, function(response) {
                if (response.success) {
                    $scope.clinicAdminList = response.data.items;
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    $scope.noRecordFound = (response.data.items.length) ? false : true;
                    $scope.alphabetValue = null;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
            }, function(error) {
                $scope.listLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });

        };
        

        $scope.clinicListAdmin = function(cliniclist) {
            var listArr = [];
            angular.forEach(cliniclist, function(obj) {
                listArr.push(obj.clinic_id.clinic_name);
            });
            return listArr.join(', ');
        }

        /*
         * Delete clinic admin
         */
        $scope.deleteClinicAdmin = function(index, id) {
            Service.bootboxConfirm('clinic_delete', function(response) {
                if (response) {
                    Service.httpDelete('/clinic-admin', id, function(response) {
                        if (response.success) {
                            $scope.getClinicAdminList($scope.currentPage);
                            UtilityService.showToast('success', Message.getSuccessMessage('delete_clinic_admin'));
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }, function(error) {
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    });
                }

            });
        };
        /*
         * Redirect to Listing Page with error message
         */
        //        $scope.redirectToListing = function () {
        //            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
        //            $state.go('admin.clinicList');
        //        };

        /*
         * Clinic Detail
         */
        $scope.clinicAdminDetail = function() {
            $scope.pageLoader = true;
            $scope.detailDiv = false;
            Service.httpGet('/clinic-admin/' + $stateParams.id, {
                expand: 'cliniclist,address'
            }, function(response) {
                if (response.success) {
                    //                    if (!response.data) {
                    //                        $scope.redirectToListing();
                    //                    }
                    $scope.detail = response.data;
                    $scope.clinicAdminId = response.data.id;
                    $scope.setClinicAdminDetail($scope.detail);

                }
                $scope.pageLoader = false;
                $scope.detailDiv = true;
            }, function(error) {
                $scope.pageLoader = false;
                // $scope.pageNotFound();
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*if ($state.current.name === 'admin.clinicAdminProfile' || $state.current.name === 'admin.updateClinicAdmin') {
            $scope.clinicAdminDetail();
        }*/

        /*
         * Fill form data 
         */
        $scope.setClinicAdminDetail = function(data) {
            $scope.clinicAdminUserId = data.id;
            $scope.clinicAdminForm.username = data.username;
            $scope.clinicAdminForm.first_name = data.first_name;
            $scope.clinicAdminForm.last_name = data.last_name;
            $scope.clinicAdminForm.email = data.email;

            $scope.clinicAdminForm.phone_number_iso = data.phone_number_iso;
            $scope.clinicAdminForm.country_code = data.country_code;
            $scope.clinicAdminForm.phone_number = data.phone_number;
            // $scope.phone_number = '+' + $scope.clinicAdminForm.country_code + $scope.clinicAdminForm.phone_number;

            $scope.clinicAdminForm.street = (data.address.length) ? data.address[0]['street'] : '';
            $scope.clinicAdminForm.city = (data.address.length) ? data.address[0]['city'] : '';
            $scope.clinicAdminForm.zipcode = (data.address.length) ? data.address[0]['zipcode'] : '';
            $scope.clinicAdminForm.country_id = (data.address.length) ? data.address[0]['country_id'].country_id : '';

            $scope.clinic_admin_role = (data.user_role == 'scheduler') ? 'scheduler' : 'clinic_admin';
            if($state.current.name === 'admin.updateClinicAdmin'){
                if(data.cliniclist.length){
                  $scope.setClinics();
                }
                $scope.getStates($scope.clinicAdminForm.country_id, false);
            }
        };

        $scope.setClinics = function() {
            var clinicsArr = [];
            angular.forEach($scope.detail.cliniclist, function(val) {
                clinicsArr.push(val.clinic_id.id.toString());
            });
            $scope.clinicAdminForm.clinic_id = clinicsArr;
            var page_size = $scope.clinicAdminForm.clinic_id.length;

            $scope.clinicAssignTo(false, false , true, true, page_size,  function () {
                $scope.clinicAssigned.selected = [];
                if ($scope.clinicAssignToList.length > 0) {
                    angular.forEach($scope.clinicAssignToList, function (obj){
                        $scope.clinicAssigned.selected.push(obj);
                    })
                }
            });

            $scope.refreshSelectPicker();
        };

        /*
         * Check Username Exist
         */
        $scope.checkUserNameExist = function() {
            angular.element("#userNameExist").hide();
            if (!$scope.clinicAdminForm.username) {
                return false;
            }
            Service.httpPost('/user/check-username', {
                username: $scope.clinicAdminForm.username
            }, function(response) {
                if (response.success) {
                    $scope.isUserNameExist = Boolean(response.data);
                    if ($scope.isUserNameExist) {
                        angular.element("#userNameExist").show();
                    } else {
                        angular.element("#userNameExist").hide();
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function(error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        /*
         * Check phone number Exist
         */
        $scope.checkPhoneNumberExist = function() {
            angular.element("#phoneNumberExist").hide();
            if (!$scope.clinicAdminForm.phone_number) {
                return false;
            }
            if ($state.current.name === 'admin.updateClinicAdmin') {
                var userId = $scope.clinicAdminUserId;
            } else {
                userId = '';
            }
            // var phone_number = UtilityService.getPhoneNumber($scope.phone_number, $scope.selectedcountry.dialCode);
            var phone_number = $scope.clinicAdminForm.phone_number;

            Service.httpPost('/clinic-admin/check-phone-number', {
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
            if (!$scope.clinicAdminForm.email) {
                return false;
            }
            //  if ($state.current.name === 'admin.updateClinicAdmin') {
            //     var userId = $scope.clinicAdminUserId;
            // } else {
            var userId = '';
            //   }
            Service.httpPost('/user/check-email', {
                email: $scope.clinicAdminForm.email,
                userId: userId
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
         * Function will use by admin for update clinic password in the system 
         * @param type $stateParams.id that is clinic id
         * @param type $scope.PasswordForm that contain new password of the clinic
         * @return boolean true||false 
         */
        $scope.adminPasswordUpdate = function() {
            if ($scope.form.$valid) {
                $scope.changeBtn = true;
                Service.httpPost('/clinic-admin/update-password/' + $stateParams.id, $scope.PasswordForm, function(response) {
                    if (response.success) {
                        $scope.PasswordForm = $scope.formObj;
                        $scope.form.$setPristine();
                        $scope.form.$setUntouched();
                        UtilityService.showToast('success', Message.getSuccessMessage('password_successfully_updated'));
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.changeBtn = false;
                }, function(error) {
                    $scope.changeBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };
        /**
         * @descriptionH fun() will use to get clinic list when state is admin.doctorList
         * @param {type} $select
         * @param {type} $event
         * @returns {clinic list}
         */
        $scope.allClinicsList = function ($select, $event) {
            if($select && $select.open){

                $scope.enableSelectLoader($select);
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
                            orderbylname: 1,
                            status: 'active',
                        }

                $scope.loadingClinic = true;
                $timeout(function() {
                    Service.httpGet(apiUrl, param, function (response) {
                        $scope.disableSelectLoader($select);
                        if (response.success) {
                            if (response.data.items.length > 0) {
                                $scope.slectedClinics = $scope.slectedClinics.concat(response.data.items);
                                $scope.clinicTotalPage = response.data._meta.pageCount;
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
        
        /**
         * @descH functoin will to call doctor list by selected clinic
         * @param {type} item
         * @param {type} model
         * @returns call doctor list by clinic
         */
        $scope.onSelectCallback = function (item, model) { 
            
            $scope.clinic_id = item?item.id:'';    
            $scope.getClinicAdminList();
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
        $scope.clinicAssignTo = function ($select, $event, open, getSelected, page_size , callback) {
            if(open){
                if($select){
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

                if($scope.clinicAdminForm.clinic_id.length > 0){
                    if(getSelected){
                        var clinic_id_in = $scope.clinicAdminForm.clinic_id.join(',');
                    }else{
                        var except_clinic_id = $scope.clinicAdminForm.clinic_id.join(',');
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

                $scope.loadingClinicAssignTo = true;
                $timeout(function() {
                    Service.httpGet(apiUrl, param, function (response) {
                        if($select){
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

        $scope.onClinicAssigned = function (item, model) {
            // $scope.clinicAssignToList = []; 
            $scope.clinicAdminForm.clinic_id = [];
            angular.forEach($scope.clinicAssigned.selected, function (obj){
                $scope.clinicAdminForm.clinic_id.push(obj.id);
            }); 

        }
        $scope.onClinicRemoved = function (item, model) { 
            $scope.clinicAssignToList = []; 
            $scope.clinicAdminForm.clinic_id = [];
            angular.forEach($scope.clinicAssigned.selected, function (obj){
                $scope.clinicAdminForm.clinic_id.push(obj.id)
            });
        }




        $scope.enableSelectLoader = function ($select) {
            $select.spinnerEnabled = true;
            $select.refreshing = true;
        };
        $scope.disableSelectLoader = function ($select) {
            $select.spinnerEnabled = false;
        };

        if ($state.current.name === 'admin.createClinicAdmin' || $state.current.name === 'admin.updateClinicAdmin' ) {
            $scope.countryList();
        }

        if ($state.current.name === 'admin.clinicAdminList') {
            $scope.getClinicAdminList();
        }

        if ($state.current.name === 'admin.clinicAdminProfile' || $state.current.name ==='admin.updateClinicAdmin') {
            
            if ($scope.detail) {
                $scope.clinicAdminForm.clinic_id = ($scope.detail.clinic) ? $scope.detail.clinic.id : '';
            }
            $scope.refreshSelectPicker();
            if ($state.current.name === 'admin.clinicAdminProfile' || $state.current.name === 'admin.updateClinicAdmin') {
                $scope.clinicAdminDetail();
            }
        }





    }
    angular.module('careclixApp.Admin').controller('ClinicAdminController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', 'AdminService', 'UtilityFactory', 'UtilityService', 'Service','$translatePartialLoader', ClinicAdminController]);
    /*selectCountryPlaceontop3*/
}());