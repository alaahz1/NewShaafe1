!(function () {
    'use strict';

    function CartController($scope, $rootScope, $state, $stateParams, $timeout, $filter, AdminService, Service, UtilityService, UtilityFactory, CartService, $translatePartialLoader) {

        $translatePartialLoader.addPart('cart');

        $scope.assignedClinic = {};
        $scope.cartForm = angular.copy(CartService.cartForm);
        $scope.cartList = [];
        $scope.cartViewDetail = [];
        $scope.cartBtn = false;

        $scope.clinicListpage = 1;
        $scope.clinicTotalPage = '';
        $scope.loadingClinic = false;
        $scope.slectedClinics = [];
        $scope.clinic_id = [];
        $scope.selectedClinicId = '';
        $scope.page = 1;
        $scope.doctors = [];


        /**
         * @var doctorListpage , doctorTotalPage ,loadingDoctor,slectedDoctors 
         * use to get doctor listing
         */
        $scope.slectedDoctors = [];
        $scope.doctor_id = [];
        $scope.allSelectedDoctor = [];

        /**
         * @var $scope.isAddDocChkCheck i scheck whether the admin or clinic want add doctor in cart add the time of create a cart 
         */

        $scope.isAddDocChkCheck = false;
        $scope.lastCreatedCartId = '';

        /*
         * Search doctors by alphabets
         */
        $scope.alphabets = UtilityFactory.alphabets();
        
        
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
            $scope.allCarts();
        };
        $scope.resetAll = function () {
            angular.forEach($scope.alphabets, function (val) {
                angular.element('.alphabet_' + val).removeClass('active');
            });
            $scope.alphabetValue = null;
            $scope.alphabet = '';
            $scope.searchUserName = '';
            $scope.isSponsor = '';
            $scope.searchCartName = '';
            $scope.clinic_id = '';
            $scope.assignedClinic.selected = [];
            $scope.allCarts();
        };

        /**
         * @descriptionH fun() will use to get clinic list when state is admin.doctorList
         * @param {type} $select
         * @param {type} $event
         * @returns {clinic list}
         */
        $scope.allClinicsList = function ($select, $event) {

            if ($select && $select.open) {
                var searchKeyword = '';
                var apiUrl = '/clinic';
                if ($rootScope.userRole === 'clinic_admin') {
                    apiUrl = '/clinic-admin/get-sch-clinic-list';
                }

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
                            only_card_clinics: 'only_card_clinics',
                        }

                $scope.enableSelectLoader($select);
                $scope.loadingClinic = true;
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
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };

        /*
         * Get all doctors list
         */
        $scope.getDoctors = function (page) {
            var apiUrl = '/doctor/doctors-for-cart';
            if ($state.current.name === 'clinic.viewCart' || $state.current.name === 'admin.viewCart' || $state.current.name === 'nurse.viewCart') {
                apiUrl = '/cart/cart-doctors'
            }
            var clinicId = $scope.selectedClinicId;
            $scope.slectedDoctors = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            if ($rootScope.userRole === 'clinic') {
                clinicId = $rootScope.user.clinics[0].id
            }
            $scope.loadingDoctor = true;
            angular.element("#chkSelectAll").prop('checked', false);
            Service.httpGet(apiUrl, {
                clinic_id: clinicId,
                cart_id: $scope.lastCreatedCartId,
                page: $scope.currentPage
            }, function (response) {
                if (response.success) {
                    var i = 0;
                    if (response.data.items.length > 0) {
                        $scope.slectedDoctors = response.data.items;
                        /**
                         * Here below condition for do check the select all checkbox if the all doctor is selected 
                         * time is set for list to must render 
                         * @returns {undefined}
                         */
                        setTimeout(function () {
                            $.each($("input[name='clinicDoctor']:checked"), function () {
                                i++;
                            });
                            if ($scope.slectedDoctors.length === i) {
                                angular.element("#chkSelectAll").prop('checked', true);
                            }
                        }, 200);
                    }
                    $scope.docPagination = UtilityService.pagination(response.data._meta);
                    $scope.docNoRecordFound = (response.data.items.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
            }, function (error) {
                UtilityService.showToast('error', error);
            });
        };

        $scope.onSelectCallback = function (item, model) {
            if (item.id) {
                $scope.checkClinicLimit(item);
            }
//            $scope.getDoctors();
        };

        $scope.onClinicRemoved = function (item, model) {
            $scope.doctor_id = [];
            var index = $scope.clinic_id.indexOf(item.id);
            if (index > -1) {
                $scope.clinic_id.splice(index, 1);
            }
//            $scope.getDoctors();
        };
        /**
         * @description  fun() will call at the time of select a doctor from a list
         * @param {type} item
         * @param {type} model
         */
        $scope.onDoctorSelect = function (item, model) {
            $scope.doctor_id.push(item.id);

        };

        /**
         * @descH fun() use to create new cart 
         * multiple can be added in a cart if user role is super admin or clinic admin 
         * @returns redirect to add doctor listing  
         */
        $scope.addCart = function () {
            var userRole = $rootScope.user.user_role;
            if ($scope.form.$valid) {
                if (userRole === 'clinic') {
                    $scope.clinic_id = [$rootScope.user.clinics[0].id];
                    $scope.cartForm.clinics = $scope.clinic_id;
                } else if (userRole === 'admin' || userRole === 'clinic_admin') {
                    $scope.cartForm.clinics = $scope.clinic_id;
                }
                $scope.cartBtn = true;
                Service.httpPost('/cart/create', $scope.cartForm, function (response) {
                    $scope.cartBtn = false;
                    if (response.success) {
                        UtilityService.showToast('success', $filter('translate')('CART_IS_SUCCESSFULLY_CREATED') );
                        if (userRole === 'clinic' || userRole == 'clinic_admin') {
                            //$state.go('clinic.addDoctorInCart', {id: response.data.id});
                        } else if (userRole === 'admin') {
                            //$state.go('admin.addDoctorInCart', {id: response.data.id});
                        }
                        angular.element("#addDocDiv").show();
                        $scope.getSelectedClinicsOfCart(response.data.id);
                        $scope.lastCreatedCartId = response.data.id;
                        $scope.cartBtnDisabled = true;
                        $scope.createdCartName = $scope.cartForm.name;
                        
                        
//                        $scope.isAddDocChkCheck = true;
//                        $scope.cartForm = angular.copy(CartService.cartForm);
//                        $scope.form.$setPristine();
//                        $scope.form.$setUntouched();

                    }else{
                        if(response.errors){
                            UtilityService.showToast('error', response.errors.message);
                        }
                        
                    }
                    $scope.loadingClinic = false;
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };
        /**
         * @descH Get list of all cart  
         * @param {type} page
         * @returns cart list
         */
        $scope.allCarts = function (page) {
            $scope.cartList = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.pagination = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = ($scope.selectedPageSize) ? $scope.selectedPageSize : 10;
            Service.httpGet('/cart', {
                page: $scope.currentPage,
                search: $scope.searchCartName,
                page_size: $scope.selectedPageSize,
                alphabet: $scope.alphabet,
                expand: 'total_doctor',
            }, function (response) {
                if (response.success) {
                    $scope.listLoader = false;
                    if (response.data.items.length > 0) {
                        $scope.cartList = response.data.items;
                    }
                    $scope.noRecordFound = (response.data.items.length) ? false : true;
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.loadingClinic = false;
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.enableSelectLoader = function ($select) {
            $select.spinnerEnabled = true;
            $select.refreshing = true;
        };
        $scope.disableSelectLoader = function ($select) {
            $select.spinnerEnabled = false;
        };

        /**
         * @descH get Cart deatil
         * @params $stateParam.id (cart id)
         * @returns detail
         */
        $scope.cartDetail = function () {
            var cartId = $stateParams.id;
            $scope.lastCreatedCartId = $stateParams.id;
            $scope.isAddDocChkCheck = true;
            Service.httpGet('/cart/detail', {id: cartId}, function (response) {
                if (response.success) {
                    if (response.data) {
                        $scope.cartForm.reason_of_visit = response.data.reason_of_visit;
                        $scope.cartForm.questionnaire = response.data.questionnaire;
                        $scope.cartForm.add_note = response.data.add_note;
                        $scope.cartForm.payment_at_booking = response.data.payment_at_booking;
                        $scope.cartForm.name = response.data.name;
                        angular.element("#addDocDiv").show();
                        $scope.isAddDocChkCheck = true;
                        if (response.data.clinics) {
                            angular.forEach(response.data.clinics, function (val) {
                                $scope.clinic_id.push(val.clinic_id);
                            });
                            $scope.getSelectedClinicsOfCart(cartId);
                        }
                        if (response.data.doctors) {
                            angular.forEach(response.data.doctors, function (val) {
                                $scope.doctor_id.push(val.doctor_id);
                            });
                        }
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }

            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /**
         *@descH fun() will use to get the list of selected clinic in cart this funtion will use by clinic, clinic admin and super admin 
         * @param cartId
         * @returns 
         */
        $scope.getSelectedClinicsOfCart = function (cartId) {
            Service.httpGet('/cart/selected-clinics', {'cart_id': cartId}, function (response) {
                if (response.success) {
                    if (response.data) {
                        $scope.assignedClinic.selected = [];
                        angular.forEach(response.data, function (val) {
                            $scope.assignedClinic.selected.push(val.clinic_id);
                        });
                        /**
                         * below condition for admin and clinic admin to get the doctors of clinic
                         */
                        $scope.selectedClinicId = $scope.assignedClinic.selected[0].id;
                        $scope.getDoctors();
//                        if ($state.current.name == 'admin.addDoctorInCart' || $state.current.name == 'admin.viewCart' || $rootScope.userRole === 'clinic_admin') {
//                            $scope.selectedClinicId = $scope.assignedClinic.selected[0].id;
//                            $scope.getDoctors();
//                        }
//                        /**
//                         * below condition for clinic if user is clinic to get the doctors of clinic
//                         */
//                        if (($state.current.name == 'clinic.addDoctorInCart' || $state.current.name === 'clinic.viewCart') && $rootScope.userRole !== 'clinic_admin') {
//                            $scope.selectedClinicId = $rootScope.user.clinics[0].id;
//                            $scope.getDoctors();
//                        }
                        /**
                         * below condition for nurse if user is nurse to get the doctors of clinic
                         */
                        if ($state.current.name == 'nurse.viewCart') {
                            $scope.selectedClinicId = $rootScope.user.nurse.clinic_id;
                            $scope.getDoctors();
                        }

                    }

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }

            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }
        /**
         * @descH add or remove doctor in cart
         * @param {type} doctorId
         * @param {type} alldoctor
         * @returns {undefined}
         */
        $scope.addDoctorInCart = function (doctorId, alldoctor) {
            var isChecked = false;
            if (doctorId) {
                angular.element("#chkDoctor_" + doctorId).prop('disabled',true);
                if (document.getElementById("chkDoctor_" + doctorId).checked) {
                    isChecked = true;
                } else {
                    isChecked = false;
                }
                /**
                 * below condition for check if all check boxes is checked then select all(btn) will auto checked 
                 * if select all(btn) is alredy select and if any checkebox is delelect by user do uncheck the select all(btn)
                 */
                var i = 0;
                $.each($("input[name='clinicDoctor']:checked"), function () {
                    i++;
                });
                if ($scope.slectedDoctors.length === i) {
                    angular.element("#chkSelectAll").prop('checked', true);
                } else {
                    angular.element("#chkSelectAll").prop('checked', false);
                }
            } else {
                angular.element("#chkSelectAll").prop('disabled',true);
                if (alldoctor != '' && document.getElementById("chkSelectAll").checked) {
                    isChecked = true;
                } else if (alldoctor != '' && !document.getElementById("chkSelectAll").checked) {
                    isChecked = false;
                }
            }
            Service.httpPost('/cart/add-doctor-in-cart', {
                'cart_id': $scope.lastCreatedCartId,
                'clinic_id': $scope.selectedClinicId,
                'doctor_id': doctorId,
                'alldoctor': alldoctor,
                'is_checked': isChecked,
                'all_selected_doctor': $scope.allSelectedDoctor,
                'is_all_doctor_select': document.getElementById("chkSelectAll").checked
            }, function (response) {
                $scope.allSelectedDoctor = [];
                if (response.success) {
                    if (!isChecked) {
                        UtilityService.showToast('success', $filter('translate')('DOCTOR_REMOVED_FROM_CART_SUCCESSFULLY'));
                    } else {
                        UtilityService.showToast('success', $filter('translate')('DOCTOR_ADDED_SUCCESSFULLY') );
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                angular.element("#chkDoctor_" + doctorId).prop('disabled',false);
                angular.element("#chkSelectAll").prop('disabled',false);
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                angular.element("#chkDoctor_" + doctorId).prop('disabled',false);
                angular.element("#chkSelectAll").prop('disabled',false);

            });
        }

        /**
         * @descH fun() will use to find if all doctor is select or deselect 
         * @returns call add doctor in cart function to add or remove doctors from or in cart
         */
        $scope.selectAllDoctors = function () {
            if (document.getElementById("chkSelectAll").checked == true) {
                angular.element(".chkDoctor").prop('checked', 'checked');
                $.each($("input[name='clinicDoctor']:checked"), function () {
                    $scope.allSelectedDoctor.push($(this).val());
                });
            } else {
                /**
                 * if the all select checkbox is deselect then puch all doctor id in array 
                 */
                $(".chkDoctor").each(function () {
                    if ($(this).find(".chkDoctor").not(":checked")) {
                        $scope.allSelectedDoctor.push($(this).val());
                    }
                });
                angular.element(".chkDoctor").prop('checked', false);
            }
            $scope.addDoctorInCart('', 'alldoctor');
        }

        /**
         * @descH fun() will use by user to go back to the listing
         * @returns redirect to list
         */
        $scope.goBack = function () {
            if ($rootScope.userRole == 'admin') {
                $state.go('admin.editCart', {id: $stateParams.id})
            } else if ($rootScope.userRole == 'clinic' || $rootScope.userRole == 'clinic_admin') {
                $state.go('clinic.editCart', {id: $stateParams.id})
            }

        }
        /**
         * @descH this will use by clinic , clinic admin and admin that why we have manage code by user role
         * fun() will use to update the cart detail
         * @returns redirect to add doctor in cart state
         */
        $scope.updateCart = function () {
            var userRole = $rootScope.user.user_role;
            if ($scope.form.$valid) {
                if (userRole === 'clinic') {
                    /**
                     * @var $scope.cartForm.clinics is an array  
                     */
                    $scope.cartForm.clinics = [$rootScope.user.clinics[0].id];
                } else if (userRole === 'admin' || userRole === 'clinic_admin') {
                    /**
                     * in this condition we need to make @var $scope.clinic_id is array if $scope.clinic_id is not array
                     */
                    if (Array.isArray($scope.clinic_id)) {
                        $scope.cartForm.clinics = $scope.clinic_id;
                    } else {
                        $scope.cartForm.clinics = [$scope.clinic_id];
                    }
                }
                $scope.cartBtn = true;
                Service.httpPost('/cart/update-cart/' + $stateParams.id, $scope.cartForm, function (response) {
                    $scope.cartBtn = false;
                    if (response.success) {
                        UtilityService.showToast('success', Message.getSuccessMessage('cart_updated'));
//                        if (userRole === 'clinic' || userRole === 'clinic_admin') {
//                            $state.go('clinic.addDoctorInCart', {id: response.data.id});
//                        } else if (userRole === 'admin') {
//                            $state.go('admin.addDoctorInCart', {id: response.data.id});
//                        }

                    }
                    $scope.loadingClinic = false;
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };
        /**
         * @descH delete cart
         * @param {type} cartId
         * @returns boolean
         */
        $scope.deleteCart = function (cartId) {
            Service.bootboxConfirm('delete_cart', function (response) {
                if (response) {
                    Service.httpDelete('/cart/delete-cart', cartId, function (response) {
                        if (response.success) {
                            $scope.allCarts($scope.currentPage);
                            UtilityService.showToast('success', Message.getSuccessMessage('delete_cart'));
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
         * @descH check whether the clinic is cross the limit to will be add in cart 
         * @param {type} clinicId
         * @returns set unset clinic
         */
        $scope.checkClinicLimit = function (clinicObj) {
            Service.httpGet('/cart/check-clinic-cart-limit/' + clinicObj.id, {}, function (response) {
                if (response.success) {
                    if (response.data) {
                        if (typeof $scope.clinic_id == "undefined" || !($scope.clinic_id instanceof Array)) {
                            $scope.clinic_id = [$scope.clinic_id];
                        }
                        /**
                         * below process check wheher the selected clinic is already added in the cart 
                         */
                        if ($scope.clinic_id.indexOf(clinicObj.id) > -1) {
                            var index = $scope.assignedClinic.selected.indexOf(clinicObj);
                            if (index > -1) {
                                $scope.assignedClinic.selected.splice(index, 1);
                            }
                            UtilityService.showToast('error', Message.getErrorMessage('clinic_already_added_in_cart'));
                        } else {
                            $scope.clinic_id.push(clinicObj.id);
                        }
                    } else {
                        var index = $scope.assignedClinic.selected.indexOf(clinicObj);
                        if (index > -1) {
                            $scope.assignedClinic.selected.splice(index, 1);
                        }
                        UtilityService.showToast('error', Message.getErrorMessage('cart_limit_or_permission'));
                    }
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /**
         * @descH view cart 
         * @param {type} cartId
         * @returns cart detail
         */
        $scope.viewCart = function (cartId) {
            $scope.lastCreatedCartId = $stateParams.id;
            Service.httpGet('/cart/cart-detail/' + cartId, {}, function (response) {
                if (response.success) {
                    if (response.data) {
                        $scope.cartViewDetail = response.data;
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        if ($state.current.name === 'admin.viewCart' || $state.current.name === 'clinic.viewCart' || $state.current.name === 'nurse.viewCart') {
            $scope.viewCart($stateParams.id);
            $scope.getSelectedClinicsOfCart($stateParams.id);
        }
        ;


        /**
         * @descH Get list of all cart  
         * @param {type} page
         * @returns cart list
         */
        $scope.cartForPatient = function (isSelect) {
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            if (isSelect) {
                $scope.page = 1;
                $scope.cartList = [];
            }
            var clinic_id = '';
            if ($rootScope.userRole === 'nurse') {
                clinic_id = $rootScope.user.nurse.clinic_id;
            }

            Service.httpGet('/cart', {
                page: $scope.page,
                search: $scope.searchCartName,
                page_size: 10,
                clinic_id: clinic_id,
            }, function (response) {
                if (response.success) {
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    angular.forEach(response.data.items, function (val) {
                        $scope.cartList.push(val);
                    });
                    $scope.showLoadMoreBtn = ($scope.page === response.data._meta.pageCount) ? false : true;
                    $scope.noRecordFound = ($scope.cartList.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
                $scope.loadMoreBtn = false;
            }, function (error) {
                $scope.listLoader = false;
                $scope.loadMoreBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * LoadMore cart
         */
        $scope.loadMoreCart = function (page) {
            $scope.loadMoreBtn = true;
            $scope.page = page;
            $scope.cartForPatient();
        };

        /*
         * Get all doctors list
         */
        $scope.cartDoctors = function (isSelect) {
            var apiUrl = '/cart/cart-doctors';
            if (isSelect) {
                $scope.doctors = [];
                $scope.page = 1;
            }
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            Service.httpGet(apiUrl, {
                cart_id: $stateParams.id,
                page: $scope.pahe
            }, function (response) {
                if (response.success) {
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    angular.forEach(response.data.items, function (val) {
                        $scope.doctors.push(val);
                    });
                    $scope.showLoadMoreBtn = ($scope.page === response.data._meta.pageCount) ? false : true;
                    $scope.noRecordFound = ($scope.doctors.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
                $scope.loadMoreBtn = false;
            }, function (error) {
                $scope.listLoader = false;
                $scope.loadMoreBtn = false;
                UtilityService.showToast('error', error);
            });
        };

        /*
         * Get Speciality Name
         */
        $scope.getSpecialityName = function (data) {
            var specialityName = '';
            if (data) {
                angular.forEach(data, function (data, key) {
                    if (data.name) {
                        specialityName += data.name + ', ';
                    }
                });
                return specialityName.replace(/,\s*$/, "");
            }
        };
        /**
         * @descH check whether any clinic has ability to add cart or not
         * @returns boolean
         */
        $scope.isAnyClinicAvailable = function () {

            Service.httpGet('/clinic/is-any-clinic-has-auth-for-cart', {}, function (response) {
                if (response.success) {
                    if (response.data) {
                        if ($rootScope.userRole === 'clinic') {
                            $state.go('clinic.createCart');
                        } else if ($rootScope.userRole === 'admin') {
                            $state.go('admin.createCart');
                        }
                    } else {
                        var msg = ($rootScope.userRole === 'clinic') ? "You don't have permission to add cart please contact to admin. " : "No clinic has cart ability.";
                        UtilityService.showToast('error', msg);
                    }
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('api_error'));
            });
        }

        /***********************************************End Code*********************************************/
        // functions call according to state

        if ($state.current.name === 'admin.cartList' || $state.current.name === 'clinic.cartList') {
            $scope.allCarts();
        }
        if ($state.current.name === 'admin.editCart' || $state.current.name === 'clinic.editCart') {
            if ($state.current.name === 'clinic.editCart') {
                $scope.allClinicsList();
            }
            $scope.cartDetail();

        }


        if ($state.current.name === 'admin.addDoctorInCart' || $state.current.name === 'clinic.addDoctorInCart') {
            $scope.getSelectedClinicsOfCart($stateParams.id);
        }

        if ($state.current.name === 'patient.cartList' || $state.current.name === 'nurse.cartList') {
            $scope.cartForPatient();
        }
        if ($state.current.name === 'patient.cartDetail') {
            $scope.cartDoctors();
        }


    }
    angular.module('careclixApp.Cart').controller('CartController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory', 'CartService', '$translatePartialLoader', CartController])

}());