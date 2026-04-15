!(function () {
    'use strict';

    function DoctorToolsController($scope, $rootScope, $state,$sce, $stateParams, $timeout, AdminService, UtilityFactory, UtilityService, Service, $translatePartialLoader) {

       $translatePartialLoader.addPart('doctor-tools');
       $scope.doctorToolForm = angular.copy(AdminService.doctorToolForm);
       $scope.formTitle = 'ADD_LINK';
       $scope.clinicList = [];
       

       $scope.showDoctorToolModal = function (){
            $scope.formTitle = 'ADD_LINK';
            $scope.doctorToolNew = true;
            $scope.form.$setPristine();
            $scope.form.$setUntouched();
            $scope.doctorToolForm = angular.copy(AdminService.doctorToolForm);
            UtilityService.angularElementByID('addtoolModal').modal('show');
        }

        $scope.validateDoctorTool = function(formType){
            if ($scope.form.$valid) {
                if (formType === 'create') {
                    $scope.createDoctorTool();
                } else {
                    $scope.updateDoctorTool();
                }
            }
        }

        $scope.createDoctorTool = function (){

            console.log($scope.doctorToolForm);

            if ($scope.form.$valid) {
            
                $scope.doctorToolBtn = true;
                $scope.doctorToolForm.clinic_id = ($rootScope.userRole === 'clinic')?$rootScope.user.clinics[0].id : $scope.selectedClinic;

                Service.httpPost('/doctor-tools', $scope.doctorToolForm, function (response) {
                    if (response.success) {
                        UtilityService.showToast('success', Message.getSuccessMessage('create_tool'));
                        $scope.getDoctorToolList();
                        UtilityService.angularElementByID('addtoolModal').modal('hide');

                    } else {
                        UtilityService.showToast('error', ((response.errors.length) ? ((response.errors[0]['message']['message'] != undefined)? response.errors[0]['message']['message']: response.errors[0]['message']) : Message.getErrorMessage('api_error')));
                    }
                    $scope.doctorToolBtn = false;
                }, function (error) {
                    $scope.doctorToolBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }

        $scope.updateDoctorTool = function (){

            console.log($scope.doctorToolForm);

            if ($scope.form.$valid) {
            
                $scope.doctorToolBtn = true;

                Service.httpPut('/doctor-tools',$scope.doctorToolForm.id, $scope.doctorToolForm, function (response) {
                    if (response.success) {
                        UtilityService.showToast('success', Message.getSuccessMessage('update_tool'));
                        $scope.getDoctorToolList();
                        UtilityService.angularElementByID('addtoolModal').modal('hide');

                    } else {
                        UtilityService.showToast('error', ((response.errors.length) ? ((response.errors[0]['message']['message'] != undefined)? response.errors[0]['message']['message']: response.errors[0]['message']) : Message.getErrorMessage('api_error')));
                    }
                    $scope.doctorToolBtn = false;
                }, function (error) {
                    $scope.doctorToolBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }

        $scope.editDoctorTool = function(id){
            $scope.formTitle = 'EDIT_LINK';
            $scope.doctorToolNew = false;
            $scope.pageLoader = true;
            Service.httpGet('/doctor-tools/' + id,{}, function (response) {
                if (response.success) {
                        $scope.doctorToolForm = angular.copy(AdminService.doctorToolForm);
                        $scope.doctorToolForm.name =  response.data.name;
                        $scope.doctorToolForm.link =  response.data.link;
                        $scope.doctorToolForm.clinic_id =  response.data.clinic_id;
                        $scope.doctorToolForm.id = id;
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
         * Delete doctor tool
         */
        $scope.deleteDoctorTool = function (id) {
            Service.bootboxConfirm('tool_delete', function (response) {
                if (response) {
                    Service.httpDelete('/doctor-tools', id, function (response) {
                        if (response.success) {
                            $scope.getDoctorToolList($scope.currentPage);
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
         * doctor tool  List
         */
        $scope.getDoctorToolList = function (page) {
            $scope.clinicDoctorList = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = 10;

            Service.httpGet('/doctor-tools', {clinic_id:($rootScope.userRole === 'clinic')?$rootScope.user.clinics[0].id : $scope.selectedClinic,page: $scope.currentPage,
                page_size: $scope.selectedPageSize}, function (response) {
                if (response.success) {
                    $scope.clinicDoctorList = response.data.items;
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
        if ($state.current.name === 'clinic.doctorTools' && $rootScope.userRole === 'clinic') {
            $scope.getDoctorToolList();
        }


        $scope.getSchedulerClinics = function() {
            Service.httpGet('/clinic-admin/get-scheduler-clinics', {is_favorite:true}, function(response) { 
                if (response.success) {
                    $scope.schedulerClinics = response.data;

                    if ($scope.schedulerClinics.length > 0) {
                        $scope.selectedClinic = $scope.schedulerClinics[0].id;
                        // $scope.getPatients();
                        $scope.getDoctorToolList();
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
         * get doctor's  tools  
         */
        $scope.getDoctorTools = function (page) {
            $scope.clinicDoctorList = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = 10;

            Service.httpGet('/doctor-tools', {clinic_id:$scope.selectedClinic,page: $scope.currentPage,
                page_size: $scope.selectedPageSize}, function (response) {
                if (response.success) {
                    $scope.clinicDoctorList = response.data.items;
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
        

          if($rootScope.user.user_role === "doctor"){
                $scope.clinicList = $rootScope.user.doctor_clinics;
                $scope.selectedClinic = $scope.clinicList[0].id;
                $scope.getDoctorTools()
          }



    }
    angular.module('careclixApp.DoctorTools').controller('DoctorToolsController', ['$scope', '$rootScope', '$state','$sce', '$stateParams', '$timeout', 'AdminService', 'UtilityFactory', 'UtilityService', 'Service','$translatePartialLoader', DoctorToolsController]);
}());