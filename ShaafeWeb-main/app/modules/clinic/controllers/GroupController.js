!(function() {
    'use strict';

    function GroupController($scope, $rootScope, $state, $sce, $stateParams, $timeout, AdminService, UtilityFactory, UtilityService, Service, $translatePartialLoader,$filter) {
        $translatePartialLoader.addPart('clinic');
        
        $scope.groupFormData = angular.copy({group_name: '',copay:''});
        $scope.selectPatient = {};
        $scope.selectedGroupId = false;
        $scope.searchGroupName = '';
        $scope.groupList = [];
        $scope.noGroupRecordFound = false;
        $scope.searchGroupPatientName = '';
        $scope.groupPatientList = [];
        $scope.noPatientRecordFound = false;
        $scope.groupAndNoGroupPatientList = [];
        $scope.checkedPatientIds = [];
        $scope.unCheckedPatientIds = [];


        var uniqueArray = function(arr){
            var filteredArray = arr.filter(function(item, pos){
              return arr.indexOf(item) == pos; 
            });

            return filteredArray;
        }

        $scope.showCreateGroupForm = function (){
            $scope.selectPatient = {};
            $scope.groupForm.$setPristine();
            $scope.groupForm.$setUntouched();
            UtilityService.angularElementByID('groupModal').modal('show');
        }

        $scope.getpatientName = function ($select, $event) {
            console.log($select);
          var clinic_id = '';
           if ($rootScope.userRole === 'clinic'){
             clinic_id=$rootScope.user.clinics[0].id;
           } 
           
            if ($select.open && clinic_id) {
                $scope.enableSelectLoader($select);
                var searchKeyword = '';
                if (!$event) {
                    $scope.page = 1;
                    $scope.patient = [];
                } else {
                    $event.stopPropagation();
                    $event.preventDefault();
                    $scope.page++;
                }
                if ($select) {
                    searchKeyword = $select.search;
                }
                var param = {
                    page: $scope.page,
                    page_size: 30,
                    clinic_id: clinic_id,
                    search: searchKeyword,
                    orderbylname: 1,
                    status: 'active',
                    expand: 'user'
                }

                $scope.loadingPatient = true;
                $timeout(function () {
                    Service.httpGet('/patient', param, function (response) {
                        $scope.disableSelectLoader($select);
                        if (response.success) {
                            if (response.data.items.length > 0) {
                                $scope.patient = $scope.patient.concat(response.data.items);
                                $scope.totalPage = response.data._meta.pageCount;
                            }
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                        $scope.loadingPatient = false;
                    }, function (error) {
                        $scope.disableSelectLoader($select);
                        UtilityService.showToast('error', error);
                    });
                }, 10);
            }
        };  

        $scope.onSelectCallback = function (item, model){ 
            console.log($scope.selectPatient);  
        }

        
        $scope.enableSelectLoader = function ($select) {
            $select.spinnerEnabled = true;
            $select.refreshing = true;
        };
        
        $scope.disableSelectLoader = function ($select) {
            $select.spinnerEnabled = false;
        };
        
        $scope.titleCase = function (str) {
            return str.replace(/\w\S*/g, function (txt) {
                return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
            });
        }
        
        $scope.changeBdayFormat = function (date) {
            var date = moment(date);
            return date.isValid() ? date.format('MM/DD/YYYY') : ' - - ';
        }
        
        $scope.saveGroup = function () {
           if ($scope.groupForm.$valid) {
                $scope.btnSaveGroup = true;
                Service.httpPost('/group/create', $scope.groupFormData , function (response) {
                    $scope.allSelectedDoctor = [];
                    if (response.success) {
                        
                        console.log(response.data);
                        UtilityService.showToast('success', $filter('translate')('GROUP_CREATED_SUCCESSFULLY'));
                        $state.go('clinic.editGroup', {id: response.data.id});
                    } else {
                        if(response.errors.length > 0){
                            var errors = response.errors;
                            var group_name_error = errors.find(function(obj){
                                return obj.field == 'group_name';
                            })

                            if(group_name_error.message){

                                UtilityService.showToast('error', group_name_error.message);
                            }else{

                                UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                            }
                        }else{

                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }
                    $scope.btnSaveGroup = false;
                }, function (error) {
                    $scope.btnSaveGroup = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
           }
        }

        $scope.editGroup = function(id) {
            if(id){
                Service.httpGet('/group/view', {id: id} , function (response) {
                    $scope.allSelectedDoctor = [];
                    if (response.success) {
                        $scope.groupFormData.group_name = response.data.group_name;
                        $scope.groupFormData.copay = response.data.copay;
                        $scope.getGroupAndNoGroupPatientList();

                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.btnSaveGroup = false;
                }, function (error) {
                    $scope.btnSaveGroup = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }

        $scope.updateGroup = function () {
            if ($scope.groupForm.$valid) {
                $scope.btnUpdateGroup = true;
                Service.httpPut('/group/update', $stateParams.id, $scope.groupFormData , function (response) {
                    $scope.allSelectedDoctor = [];
                    if (response.success) {
                        
                        // console.log(response.data);
                        UtilityService.showToast('success', $filter('translate')('GROUP_UPDATED_SUCCESSFULLY'));
                        
                    } else {
                       if(response.errors.length > 0){
                            var errors = response.errors;
                            var group_name_error = errors.find(function(obj){
                                return obj.field == 'group_name';
                            })

                            if(group_name_error.message){

                                UtilityService.showToast('error', group_name_error.message);
                            }else{

                                UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                            }
                        }else{

                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }
                    $scope.btnUpdateGroup = false;
                }, function (error) {
                    $scope.btnUpdateGroup = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }

        /**
         * - group listing
         */
        $scope.getGroupList = function (page) {
            $scope.groupList = [];
            $scope.listLoader = true;
            $scope.noGroupRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = ($scope.selectedPageSize) ? $scope.selectedPageSize : 10;
            Service.httpGet('/group/list-clinic-group', {
                page: $scope.currentPage,
                search: $scope.searchGroupName,
                page_size: $scope.selectedPageSize
            }, function (response) {
                if (response.success) {
                    if (response.data.items.length > 0) {
                        $scope.groupList = response.data.items;
                    }
                    $scope.noGroupRecordFound = (response.data.items.length) ? false : true;
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
            }, function (error) {
                $scope.listLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.viewGroupPatient = function(group_id,group_name){
            if(group_id){
                $scope.searchGroupPatientName = '';
                $scope.selectedGroupId = group_id;
                $scope.selectedGroupName = group_name;
                $scope.getGroupPatientList();

                UtilityService.angularElementByID('patientListmodal').modal('show');
            }
        }

        $scope.getGroupPatientList = function(page){
            $scope.groupPatientList = [];
            $scope.listPLoader = true;
            $scope.noPatientRecordFound = false;
            $scope.currentPPage = (!page) ? $scope.currentPPage : page;
            $scope.selectedPPageSize = ($scope.selectedPPageSize) ? $scope.selectedPPageSize : 10;
            Service.httpGet('/group/list-patient-by-group', {
                group_id : $scope.selectedGroupId,
                page: $scope.currentPPage,
                search: $scope.searchGroupPatientName,
                page_size: $scope.selectedPageSize
            }, function (response) {
                if (response.success) {
                    if (response.data.items.length > 0) {
                        $scope.groupPatientList = response.data.items;
                    }
                    $scope.noPatientRecordFound = (response.data.items.length) ? false : true;
                    $scope.pPagination = UtilityService.pagination(response.data._meta);
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listPLoader = false;
            }, function (error) {
                $scope.listPLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }

        $scope.getGroupAndNoGroupPatientList = function(page){
            console.log($scope.searchPatientName, $scope.selectedPageSize)
            angular.element("#chkSelectAll").prop('checked', false);
            $scope.groupAndNoGroupPatientList = [];
            $scope.listLoader = true;
            $scope.noPatientRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = ($scope.selectedPageSize) ? $scope.selectedPageSize : 10;
            $scope.pagination = false;
            Service.httpGet('/group/list-patient-by-group-and-no-group', {
                group_id : $stateParams.id,
                page: $scope.currentPage,
                search: $scope.searchPatientName,
                page_size: $scope.selectedPageSize
            }, function (response) {
                  var i = 0;
                if (response.success) {
                    $scope.checkedPatientIds = [];
                    $scope.unCheckedPatientIds = [];

                    if (response.data.items.length > 0) {
                        $scope.groupAndNoGroupPatientList = response.data.items;
                        
                        setTimeout(function () {
                            $.each($("input[name='chkPatient']:checked"), function () {
                                i++;
                            });
                            if ($scope.groupAndNoGroupPatientList.length === i) {
                                angular.element("#chkSelectAll").prop('checked', true);
                            }
                        }, 200)
                        angular.forEach($scope.groupAndNoGroupPatientList,function(obj){
                            if(obj.is_added_group){
                                $scope.checkedPatientIds.push(obj.id);
                            }else{
                                $scope.unCheckedPatientIds.push(obj.id)
                            }
                        })
                        $scope.checkedPatientIds = uniqueArray($scope.checkedPatientIds);
                        $scope.unCheckedPatientIds = uniqueArray($scope.unCheckedPatientIds);
                    }
                    $scope.noPatientRecordFound = (response.data.items.length) ? false : true;
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
            }, function (error) {
                $scope.listLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }

        $scope.toggleAllPatient = function () {
            
            if (angular.element("#chkSelectAll").prop('checked') == true) {
                $scope.checkedPatientIds = [];
                angular.element(".chkPatient").prop('checked', 'checked');
                angular.forEach(angular.element(".chkPatient"), function (obj) {
                    $scope.checkedPatientIds.push(obj.value);
                    $scope.checkedPatientIds = uniqueArray($scope.checkedPatientIds);
                });
                $scope.unCheckedPatientIds = [];
                UtilityService.showToast('success', Message.getSuccessMessage('patient_added'));
                
            } else {
                angular.element(".chkPatient").prop('checked', false);
                $scope.unCheckedPatientIds = [];
                angular.forEach(angular.element(".chkPatient"), function (obj) {
                    $scope.unCheckedPatientIds.push(obj.value);
                    $scope.unCheckedPatientIds = uniqueArray($scope.unCheckedPatientIds);
                });
                $scope.checkedPatientIds = [];
                UtilityService.showToast('success', Message.getSuccessMessage('patient_removed_from_group'));
            }
            
            $scope.updatePatientOfGroup();
        }

        $scope.togglePatient = function (chkBoxId){
            if(angular.element('#chkPatient_'+chkBoxId).prop('checked') == true){
                $scope.checkedPatientIds.push(chkBoxId);
                $scope.checkedPatientIds = uniqueArray($scope.checkedPatientIds);

                var index = $scope.unCheckedPatientIds.indexOf(chkBoxId);
                if (index > -1) {
                  $scope.unCheckedPatientIds.splice(index, 1);
                }
                $scope.unCheckedPatientIds = uniqueArray($scope.unCheckedPatientIds);                
                UtilityService.showToast('success', Message.getSuccessMessage('patient_added'));
            }else{
                 $scope.unCheckedPatientIds.push(chkBoxId);
                $scope.unCheckedPatientIds = uniqueArray($scope.unCheckedPatientIds);

                var index = $scope.checkedPatientIds.indexOf(chkBoxId);
                if (index > -1) {
                  $scope.checkedPatientIds.splice(index, 1);
                }
                $scope.checkedPatientIds = uniqueArray($scope.checkedPatientIds);
                UtilityService.showToast('success', Message.getSuccessMessage('patient_removed_from_group'));
            }
            $scope.updatePatientOfGroup();
        }

        $scope.updatePatientOfGroup = function (){
            
            Service.httpPost('/group/update-patient-of-group', {
                group_id : $stateParams.id,
                checked_patient_ids : $scope.checkedPatientIds.join(','),
                un_checked_patient_ids: $scope.unCheckedPatientIds.join(',')
            }, function (response) {
                if (response.success) {
                    console.log(response.data)
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                
            }, function (error) {
                
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }

        


        if($state.current.name === 'clinic.groupList'){
            $scope.getGroupList(); 
        }
        if($state.current.name === 'clinic.editGroup'){
            $scope.editGroup($stateParams.id);
        }


        
    }
    angular.module('careclixApp.Clinic').controller('GroupController', ['$scope', '$rootScope', '$state', '$sce', '$stateParams', '$timeout', 'AdminService', 'UtilityFactory', 'UtilityService', 'Service','$translatePartialLoader','$filter', GroupController]);
}());