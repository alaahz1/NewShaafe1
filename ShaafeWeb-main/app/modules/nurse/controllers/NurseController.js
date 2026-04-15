!(function () {
    'use strict';

    function NurseController($scope, $rootScope, $state, $stateParams, $timeout, $filter, AdminService, Service, UtilityService, UtilityFactory, $translatePartialLoader) {


        $translatePartialLoader.addPart('nurse');
        $scope.nurseForm = angular.copy(AdminService.nurseForm);
        $scope.nurseFormObject = angular.copy(AdminService.nurseForm);
        $scope.currentPage = 1;
        /**
         * @var clinicListpage , clinicTotalPage ,loadingClinic 
         * use for imprve clinic list at time of doctor listing in admin
         */
        $scope.clinicListpage = 1;
        $scope.clinicTotalPage = 0;
        $scope.loadingClinic = false;

        $scope.defaultCountryAndState = UtilityService.defaultCountryAndState();
        $scope.pageLoader = true;
        $scope.selectedcountry = {};
        $scope.nurseCreateForm = [];
        $scope.assignedClinic = {};
        $scope.nurseDtail = [];
        $scope.alphabets = UtilityFactory.alphabets();

        /**
         * @descriptionH fun() will use to get clinic list when state is admin.doctorList
         * @param {type} $select
         * @param {type} $event
         * @returns {clinic list}
         */
        $scope.allClinicsList = function ($select, $event) {
            if ($select.open) {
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
                Service.httpGet(apiUrl, param, function (response) {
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
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };

        /**
         * @descH functoin will to call doctor list by selected clinic
         * @param {type} item
         * @param {type} model
         * @returns call nurse list by clinic
         */
        $scope.onSelectCallback = function (item, model) {
            $scope.clinic_id = item.id;
            $scope.getNurses();
        }

        /*
         * Get all nurse list
         */
        $scope.getNurses = function (page) {
            $scope.nurseList = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = ($scope.selectedPageSize) ? $scope.selectedPageSize : 10 
            var clinic_id = $scope.clinic_id; 
            Service.httpGet('/nurse', {
                page: $scope.currentPage,
                page_size: $scope.selectedPageSize,
                search: $scope.searchUserName,
                expand: 'user,clinic',
                clinic_id: clinic_id,
                alphabet: $scope.alphabet
            }, function (response) {
                if (response.success) {
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    $scope.nurseList = response.data.items;
                    $scope.alphabetValue = null;
                    $scope.noRecordFound = ($scope.nurseList.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
            }, function (error) {
                $scope.listLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });

        };

        $scope.createNurse = function () {
            $scope.nurseBtn = true;
            $scope.cancelBtn = true;
            $scope.nurseForm.clinic_role = $scope.clinic_admin_role;
            $scope.nurseForm.country_code = angular.element('#dialCode option:selected').data('country-code').toString();
            Service.httpPost('/nurse', $scope.nurseForm, function (response) {
                if (response.success) {
                    $scope.nurseForm = $scope.nurseFormObject;
                    $scope.resetForm();
                    $state.go('admin.nurseList');
                    UtilityService.showToast('success', Message.getSuccessMessage('create_nurse'));
                } else {
                    UtilityService.showToast('error', response.errors[0].message);
                }
                $scope.nurseBtn = false;
                $scope.cancelBtn = false;
            }, function (error) {
                $scope.nurseBtn = false;
                $scope.cancelBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * Reset Review Form
         */
        $scope.resetForm = function () {
            $scope.form.$setPristine();
            $scope.form.$setUntouched();
        };

        $scope.validateNurse = function (formType) {
            if ($scope.form.$valid) {
                var phone_number = $scope.nurseForm.phone_number;
                $scope.nurseBtn = true;
                Service.httpPost('/account/validate-unique-fields', {
                    'id': $stateParams.id,
                    'username': $scope.nurseForm.username,
                    'phone_number': phone_number,
                    'email': $scope.nurseForm.email,
                }, function (response) {
                    if (response.success) {
                        if (validateForm(response.data, formType)) {
                            if (formType === 'create') {
                                $scope.createNurse();
                            } else {
                                $scope.updateNurse();
                            }
                        } else {
                            $scope.nurseBtn = false;
                        }
                    } else {
                        $scope.nurseBtn = false;
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                }, function (error) {
                    $scope.nurseBtn = false;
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
         * Clinic list
         */
        $scope.clinicList = function () {
            Service.httpGet('/list/clinic', {}, function (response) {
                if (response.success) {
                    $scope.clinicList = response.data;
                    if ($state.current.name === 'admin.viewNurse' || $state.current.name === 'admin.updateNurse') {
                        $scope.nurseDetail();
                        if ($scope.nurseDtail) {
                            $scope.nurseForm.clinic_id = ($scope.nurseDtail.clinic_id) ? $scope.nurseDtail.clinic_id.id : '';
                        }
                        $scope.refreshSelectPicker()
                    }

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.refreshSelectPicker = function () {
            $timeout(function () {
                angular.element('.select-picker').selectpicker();
                angular.element('.select-picker').selectpicker('refresh');
            }, 1000);
        };

        /*
         * Country list
         */
        $scope.countryList = function () {
            Service.httpGet('/list/country', {}, function (response) {
                if (response.success) {
                    $scope.country = response.data;
                    if ($state.current.name != "admin.updateNurse") {
                        $scope.nurseCreateForm.country_id = $scope.defaultCountryAndState.country_id;
                    }
                    if ($state.current.name === 'admin.createNurse') {
                        $scope.nurseForm.country_id = $scope.defaultCountryAndState.country_id;
                        $scope.getStates($scope.defaultCountryAndState.country_id, false);
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.getStates = function (country_id, isSelectCountry) {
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
                    if ($state.current.name === 'admin.updateNurse' && !isSelectCountry) {
                        if ($scope.nurseDtail.address[0]['state_id']) {
                            $scope.nurseForm.state_id = ($scope.nurseDtail.address[0]['state_id']) ? $scope.nurseDtail.address[0]['state_id']['id'].toString() : '';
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
                    $scope.nurseForm.state_id = '';
                    $scope.states = [];
                    // UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.stateLoader = false;
            }, function (error) {
                $scope.isStateAvailable = false;
                $scope.stateLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.nurseDetail = function () {
            $scope.pageLoader = true;
            $scope.detailDiv = false;
            Service.httpGet('/nurse/' + $stateParams.id, {
                expand: 'address'
            }, function (response) {
                if (response.success) {
                    $scope.nurseDtail = response.data;
                    $scope.setNurseDetail($scope.nurseDtail);
                }
                $scope.pageLoader = false;
                $scope.detailDiv = true;
            }, function (error) {
                $scope.pageLoader = false;
                // $scope.pageNotFound();
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        $scope.setNurseDetail = function (data) {
            $scope.nurseForm.username = data.nurse_id.username;
            $scope.nurseForm.first_name = data.nurse_id.first_name;
            $scope.nurseForm.last_name = data.nurse_id.last_name;
            $scope.nurseForm.email = data.nurse_id.email;
            $scope.nurseForm.country_code = data.nurse_id.country_code;
            $scope.nurseForm.phone_number = data.nurse_id.phone_number;

            $scope.nurseForm.street = (data.address.length) ? data.address[0]['street'] : '';
            $scope.nurseForm.city = (data.address.length) ? data.address[0]['city'] : '';
            $scope.nurseForm.zipcode = (data.address.length) ? data.address[0]['zipcode'] : '';
            $scope.nurseForm.country_id = (data.address.length) ? data.address[0]['country_id'].country_id : '';

            $timeout(function () {
                $scope.nurseForm.clinic_id = data.clinic_id.id;
            }, 1000);
            $scope.getStates($scope.nurseForm.country_id, false);
        };
        
         /*
         * Update Clinic admin form
         */
        $scope.updateNurse = function() {

            if ($scope.form.$valid) {
                $scope.nurseBtn = true;
                $scope.cancelBtn = true;
                $scope.nurseForm.country_code = angular.element('#dialCode option:selected').data('country-code').toString();
                
                Service.httpPost('/nurse/update/' + $stateParams.id, $scope.nurseForm, function(response) {
                    if (response.success) {
                        $state.go('admin.nurseList');
                        UtilityService.showToast('success', Message.getSuccessMessage('update_nurse'));
                    } else {
                        UtilityService.showToast('error', response.errors[0].message[0].message);
                    }
                    $scope.nurseBtn = false;
                    $scope.cancelBtn = false;
                }, function(error) {
                    $scope.nurseBtn = false;
                    $scope.cancelBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };
        
        /*
         * Delete clinic admin
         */
        $scope.deleteNurse = function(id) {
            Service.bootboxConfirm('nurse_delete', function(response) {
                if (response) {
                    Service.httpDelete('/nurse', id, function(response) {
                        if (response.success) {
                            $scope.getNurses($scope.currentPage);
                            UtilityService.showToast('success', Message.getSuccessMessage('delete_nurse'));
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }, function(error) {
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    });
                }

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
                Service.httpPost('/nurse/update-password/' + $stateParams.id, $scope.PasswordForm, function(response) {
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
            $scope.getNurses();
        };
        $scope.resetAll = function () {
            angular.forEach($scope.alphabets, function (val) {
                angular.element('.alphabet_' + val).removeClass('active');
            });
            $scope.alphabetValue = null;
            $scope.alphabet = '';
            $scope.searchUserName = '';
            $scope.isSponsor = '';
            $scope.clinic_id = '';
            $scope.assignedClinic.selected = undefined;
            $scope.getNurses();
        };
        

        if ($state.current.name !== 'admin.nurseList') {
            $scope.countryList();
        }
        if ($state.current.name === 'admin.nurseProfile' || $state.current.name === 'admin.updateNurse' || $state.current.name === 'admin.createNurse' || $state.current.name === 'admin.viewNurse') {
            $scope.clinicList();
        }
        if ($state.current.name === 'admin.nurseList') {
            $scope.getNurses($scope.currentPage);
        }

    }
    angular.module('careclixApp.Nurse').controller('NurseController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory', '$translatePartialLoader', NurseController])

}());