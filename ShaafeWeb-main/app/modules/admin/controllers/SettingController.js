!(function() {
    'use strict';

    function SettingController($scope, $rootScope, $state, $stateParams, $timeout, AdminService, UtilityFactory, UtilityService, Service,$translatePartialLoader) {
        
        $translatePartialLoader.addPart('admin');
        $scope.SFTPFdata = {
            username : '',
            password : '',
            clinic_id : ''  
        } 
        $scope.clinicListpage = 1;
        $scope.clinicTotalPage = 0;
        $scope.loadingClinic = false;
        $scope.clinicList = []
        $scope.selectedClinic = {};

        $scope.enableSelectLoader = function ($select) {
            $select.spinnerEnabled = true;
            $select.refreshing = true;
        };
        $scope.disableSelectLoader = function ($select) {
            $select.spinnerEnabled = false;
        };

        $scope.allClinicsList = function ($select, $event) {
            if($select && $select.open){
                $scope.enableSelectLoader($select);
                var searchKeyword = '';
                var apiUrl = '/clinic';
                if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin' ) {
                    apiUrl = '/clinic-admin/get-sch-clinic-list';
                }
                 if (!$event) {
                    $scope.clinicListpage = 1;
                    $scope.clinicList = [];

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

                $scope.loadingClinic = true;
                $timeout(function() {
                    Service.httpGet(apiUrl, param, function (response) {
                        $scope.disableSelectLoader($select);
                        if (response.success) {
                            if (response.data.items.length > 0) {
                                $scope.clinicList = $scope.clinicList.concat(response.data.items);
                                $scope.clinicTotalPage = response.data._meta.pageCount;
                            }
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                        $scope.loadingClinic = false;
                    }, function (error) {
                        $scope.disableSelectLoader($select);
                        UtilityService.showToast('error', error);
                    });
                }, 10);
            }          
        };

        $scope.onClinicSelectSFTP = function (item, model) { 
            $scope.SFTPFdata.clinic_id = item.id;
        }

        $scope.createSFTPAccount = function(){
            
            if ($scope.SFTPForm.$valid ) {
                $scope.sftpSaveBtn = true;
                Service.httpPost('/sftp-users', $scope.SFTPFdata, function(response) {
                    if (response.success) {
                        $scope.SFTPFdata.username = '';
                        $scope.SFTPFdata.password = ''; 
                        $scope.selectedClinic.selected=undefined;
                        $scope.SFTPForm.$setPristine();
                        $scope.SFTPForm.$setUntouched();
                        $scope.getClinicSFTPAccount();
                        UtilityService.showToast('success', Message.getSuccessMessage('sftp_account_created'));
                    } else { 
                        if(response.errors['message']!=undefined){
                          UtilityService.showToast('error', response.errors['message']);
                        }else{
                          console.log("error",response.errors[0]['message']);
                          if(response.errors[0]['message']!=undefined){
                            UtilityService.showToast('error', response.errors[0]['message']);
                          }else{
                            UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                          }
                        }
                        
                    }
                    $scope.sftpSaveBtn = false;
                    
                }, function(error) {
                    $scope.sftpSaveBtn = false;                    
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }


        /*
         * PatientDependent List
         */
        $scope.clinicSFTPAccountList = []; 
        $scope.getClinicSFTPAccount = function (page) {
            $scope.clinicSFTPAccountList = [];

            $scope.listLoaderSFTP = true;
            $scope.noRecordFoundSFTP = false;
            $scope.currentPageSFTP = (!page) ? 1 : page;
            $scope.selectedPageSizePD = 10;

            Service.httpGet('/sftp-users', { page: $scope.currentPageSFTP, page_size: $scope.selectedPageSizePD}, function (response) {
                if (response.success) {
                    $scope.clinicSFTPAccountList = response.data.items;
                    $scope.paginationSFTP = UtilityService.pagination(response.data._meta);
                    $scope.noRecordFoundSFTP = (response.data.items.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoaderSFTP = false;
            }, function (error) {
                $scope.listLoaderSFTP = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        if ($state.current.name === 'admin.settings') {
            $scope.getClinicSFTPAccount();
        }
        
        $scope.deleteSftUser = function (id) {
            Service.bootboxConfirm('sftuser_delete', function (response) {
                if (response) {
                    Service.httpGet('/sftp-users/delete/' + id, {}, function (response) {
                        if (response.success) {
                            $scope.getClinicSFTPAccount();
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }, function (error) {
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    });
                }
            });
        }



    }
    angular.module('careclixApp.Admin').controller('SettingController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', 'AdminService', 'UtilityFactory', 'UtilityService', 'Service','$translatePartialLoader', SettingController]);
}());