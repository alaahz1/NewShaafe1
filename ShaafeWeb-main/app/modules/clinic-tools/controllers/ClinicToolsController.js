!(function () {
    'use strict';

    function ClinicToolsController($scope, $rootScope, $state,$sce, $stateParams, $timeout, AdminService, UtilityFactory, UtilityService, Service,$translatePartialLoader, $translate) {

       $translatePartialLoader.addPart('clinic-tools');        
       $scope.clinicToolForm                            = angular.copy(AdminService.clinicToolForm);
       $scope.formTitle 							    = 'ADD_TOOL';

       $scope.showClinicToolModal = function (){
            $scope.formTitle = 'ADD_TOOL';
            $scope.clinicToolNew = true;
            $scope.form.$setPristine();
            $scope.form.$setUntouched();
            $scope.clinicToolForm = angular.copy(AdminService.clinicToolForm);
            UtilityService.angularElementByID('addtoolModal').modal('show');
        }

        $scope.validateClinicTool = function(formType){
            if ($scope.form.$valid) {
                if (formType === 'create') {
                    $scope.createClinicTool();
                } else {
                    $scope.updateClinicTool();
                }
            }
        }

        $scope.createClinicTool = function (){

            console.log($scope.clinicToolForm);

            if ($scope.form.$valid) {
            
                $scope.clinicToolBtn = true;
                $scope.clinicToolForm.clinic_id = ($rootScope.userRole === 'clinic') ? $rootScope.user.clinics[0].id : $scope.selectedClinic;

                Service.httpPost('/clinic-tools', $scope.clinicToolForm, function (response) {
                    if (response.success) {
                        UtilityService.showToast('success', Message.getSuccessMessage('create_tool'));
                        $scope.getClinicToolList();
                        UtilityService.angularElementByID('addtoolModal').modal('hide');

                    } else {
                        UtilityService.showToast('error', ((response.errors.length) ? ((response.errors[0]['message']['message'] != undefined)? response.errors[0]['message']['message']: response.errors[0]['message']) : Message.getErrorMessage('api_error')));
                    }
                    $scope.clinicToolBtn = false;
                }, function (error) {
                    $scope.clinicToolBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }

        $scope.updateClinicTool = function (){

            console.log($scope.clinicToolForm);

            if ($scope.form.$valid) {
            
                $scope.clinicToolBtn = true;

                Service.httpPut('/clinic-tools',$scope.clinicToolForm.id, $scope.clinicToolForm, function (response) {
                    if (response.success) {
                        UtilityService.showToast('success', Message.getSuccessMessage('update_tool'));
                        $scope.getClinicToolList();
                        UtilityService.angularElementByID('addtoolModal').modal('hide');

                    } else {
                        UtilityService.showToast('error', ((response.errors.length) ? ((response.errors[0]['message']['message'] != undefined)? response.errors[0]['message']['message']: response.errors[0]['message']) : Message.getErrorMessage('api_error')));
                    }
                    $scope.clinicToolBtn = false;
                }, function (error) {
                    $scope.clinicToolBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }

        $scope.editClinicTool = function(id){
            $scope.formTitle = "EDIT_TOOL";
            $scope.clinicToolNew = false;
            $scope.pageLoader = true;
            Service.httpGet('/clinic-tools/' + id,{}, function (response) {
                if (response.success) {
                        $scope.clinicToolForm = angular.copy(AdminService.clinicToolForm);
                        $scope.clinicToolForm.name =  response.data.name;
                        $scope.clinicToolForm.link =  response.data.link;
                        $scope.clinicToolForm.clinic_id =  response.data.clinic_id;
                        $scope.clinicToolForm.id = id;
                        UtilityService.angularElementByID('addtoolModal').modal('show');
                } else {
                    $scope.redirectToListing();
                }
                $scope.pageLoader = false;
            }, function (error) {
                $scope.pageLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }

        /*
         * Delete clinic tool
         */
        $scope.deleteClinicTool = function (id) {
            Service.bootboxConfirm('tool_delete', function (response) {
                if (response) {
                    Service.httpDelete('/clinic-tools', id, function (response) {
                        if (response.success) {
                            $scope.getClinicToolList($scope.currentPage);
                            UtilityService.showToast('success', Message.getSuccessMessage('delete_tool'));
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
         * clinic tool  List
         */
        $scope.getClinicToolList = function (page) {
            $scope.clinicToolList = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = 10;

            Service.httpGet('/clinic-tools', {clinic_id:($rootScope.userRole === 'clinic')?$rootScope.user.clinics[0].id : $scope.selectedClinic,page: $scope.currentPage,
                page_size: $scope.selectedPageSize}, function (response) {
                if (response.success) {
                    $scope.clinicToolList = response.data.items;
                    $scope.pagination = UtilityService.pagination(response.data._meta);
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
        if ($state.current.name === 'clinic.tools' && $rootScope.userRole === 'clinic') {
            $scope.getClinicToolList();
        }


        $scope.getSchedulerClinics = function() {
            Service.httpGet('/clinic-admin/get-scheduler-clinics', {is_favorite:true}, function(response) { 
                if (response.success) {
                    $scope.schedulerClinics = response.data;

                    if ($scope.schedulerClinics.length > 0) {
                        $scope.selectedClinic = $scope.schedulerClinics[0].id;
                        // $scope.getPatients();
                        $scope.getClinicToolList();
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }

            }, function(error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        if ($rootScope.userRole === 'clinic_admin' ) {
            $scope.getSchedulerClinics();
        }



        /**
         * get patient's clinic tools  
         */
          $scope.getPatientClinicTools = function (clinic_id) {
              Service.httpPost('/clinic/get-clinic-tools', {'clinicId': clinic_id}, function (response) {
                    if (response.success == true) {
                        $scope.clinicToolList = response.data;

                    } else {
                        $scope.clinicToolList = [];
                    }
                }, function (error) {
                    
                });
          }

          if($rootScope.user.user_role === "patient"){
                $scope.getPatientClinicTools($rootScope.user.patients[0].clinic_id.id)
          }



    }
    angular.module('careclixApp.ClinicTools').controller('ClinicToolsController', ['$scope', '$rootScope', '$state','$sce', '$stateParams', '$timeout', 'AdminService', 'UtilityFactory', 'UtilityService', 'Service','$translatePartialLoader', '$translate', ClinicToolsController]);
}());