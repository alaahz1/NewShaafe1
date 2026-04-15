!(function () {
    'use strict';

    function VersionSettingController($scope, $rootScope, $state,$sce, $stateParams, $timeout, AdminService, UtilityFactory, UtilityService, Service) {
        
       $scope.versionSettingForm = angular.copy(AdminService.versionSettingForm);
       $scope.formTitle = 'Add Version Detail';

       $scope.showVersionSettingModal = function (){
            $scope.formTitle = 'Add Version Detail';
            $scope.versionSettingNew = true;
            $scope.form.$setPristine();
            $scope.form.$setUntouched();
            $scope.versionSettingForm = angular.copy(AdminService.versionSettingForm);
            UtilityService.angularElementByID('addVersionSettingModal').modal('show');
        }

        $scope.validateVersionSetting = function(formType){
            if ($scope.form.$valid) {
                if (formType === 'create') {
                    $scope.createVersionSetting();
                } else {
                    $scope.updateVersionSetting();
                }
            }
        }

        $scope.createVersionSetting = function (){


            if ($scope.form.$valid) {
            
                $scope.versionSettingBtn = true;

                Service.httpPost('/version-setting', $scope.versionSettingForm, function (response) {
                    if (response.success) {
                        UtilityService.showToast('success', Message.getSuccessMessage('create_version_detail'));
                        $scope.getVersionSettingList();
                        UtilityService.angularElementByID('addVersionSettingModal').modal('hide');

                    } else {
                        UtilityService.showToast('error', ((response.errors.length) ? ((response.errors[0]['message']['message'] != undefined)? response.errors[0]['message']['message']: response.errors[0]['message']) : Message.getErrorMessage('api_error')));
                    }
                    $scope.versionSettingBtn = false;
                }, function (error) {
                    $scope.versionSettingBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }

        $scope.updateVersionSetting = function (){

            if ($scope.form.$valid) {
            
                $scope.versionSettingBtn = true;

                Service.httpPut('/version-setting',$scope.versionSettingForm.id, $scope.versionSettingForm, function (response) {
                    if (response.success) {
                        UtilityService.showToast('success', Message.getSuccessMessage('update_version_detail'));
                        $scope.getVersionSettingList();
                        UtilityService.angularElementByID('addVersionSettingModal').modal('hide');

                    } else {
                        UtilityService.showToast('error', ((response.errors.length) ? ((response.errors[0]['message']['message'] != undefined)? response.errors[0]['message']['message']: response.errors[0]['message']) : Message.getErrorMessage('api_error')));
                    }
                    $scope.versionSettingBtn = false;
                }, function (error) {
                    $scope.versionSettingBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }

        $scope.editVersionSetting = function(id){
            $scope.formTitle = "Edit Version Detail";
            $scope.versionSettingNew = false;
            $scope.pageLoader = true;
            Service.httpGet('/version-setting/' + id,{}, function (response) {
                if (response.success) {
                        $scope.versionSettingForm = angular.copy(AdminService.versionSettingForm);
                        $scope.versionSettingForm.version_type =  response.data.version_type;
                        $scope.versionSettingForm.version_code =  response.data.version_code;
                        $scope.versionSettingForm.version_name =  response.data.version_name;
                        $scope.versionSettingForm.id = id;
                        UtilityService.angularElementByID('addVersionSettingModal').modal('show');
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
        $scope.deleteVersionSetting = function (id) {
            Service.bootboxConfirm('tool_delete', function (response) {
                if (response) {
                    Service.httpDelete('/version-setting', id, function (response) {
                        if (response.success) {
                            $scope.getVersionSettingList($scope.currentPage);
                            UtilityService.showToast('success', Message.getSuccessMessage('delete_version_detail'));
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
        $scope.getVersionSettingList = function (page) {
            $scope.versionSettingList = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = 10;

            Service.httpGet('/version-setting', {page: $scope.currentPage,
                page_size: $scope.selectedPageSize}, function (response) {
                if (response.success) {
                    $scope.versionSettingList = response.data.items;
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
        if ($state.current.name === 'admin.versionSetting') {
            $scope.getVersionSettingList();
        }



    }
    angular.module('careclixApp.VersionSetting').controller('VersionSettingController', ['$scope', '$rootScope', '$state','$sce', '$stateParams', '$timeout', 'AdminService', 'UtilityFactory', 'UtilityService', 'Service', VersionSettingController]);
}());