!(function () {
    'use strict';

    function UploadcsvController($scope, $rootScope, $state, $stateParams, $timeout, $ngBootbox, AdminService, UtilityFactory, UtilityService, Service, $translatePartialLoader) {

        $translatePartialLoader.addPart('upload-csv');
        $scope.csvForm = angular.copy(AdminService.csvForm);
        $scope.csvPatientHeaderForm = angular.copy(AdminService.csvPatientHeaderForm);
        $scope.csvDoctorHeaderForm = angular.copy(AdminService.csvDoctorHeaderForm);
        $scope.isUserTypeError = false;
        $scope.currentPage = 1;
        $scope.noRecordFound = false;
        $scope.csvBtn = false;
        $scope.csvList = [];
        $scope.csvFileHeaders = [];
        $scope.clinicList = [];
        $scope.searchStatus ='';
        $scope.clinicId = ($rootScope.userRole === 'clinic') ? $rootScope.user.clinics[0].id : false;
        $scope.dateType = 'all';
        $scope.from_date = '';
        $scope.to_date = '';
        $scope.csvDownload = false;
        $scope.uploadCsv = function () {
            if ($scope.csvForm.user_type != '') {


            } else {

            }

        };

        $scope.fromDateoptions = {
            maxDate: new Date(),
        };
        $scope.toDateoptions = {
        };

        /**
         * @var 
         */
        $scope.csvFormClinic = {};
        $scope.clinicListFormpage = 1;
        $scope.clinicFormTotalPage = 0;
        $scope.loadingClinicForm = false;
        $scope.clinicListForm = [];

        /*
         * Clinic list
         */
        $scope.getClinicListForm = function ($select, $event, open, clinic_id, callback) {
            if (open) {
                var searchKeyword = '';
                var apiUrl = '/clinic';
                if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') {
                    apiUrl = '/clinic-admin/get-sch-clinic-list';
                }
                if (!$event) {
                    $scope.clinicListFormpage = 1;
                    $scope.clinicListForm = [];

                } else {
                    $event.stopPropagation();
                    $event.preventDefault();
                    $scope.clinicListFormpage++;
                }

                if ($select) {
                    $scope.enableSelectLoader($select);
                    searchKeyword = $select.search;
                }
                var param =
                        {
                            page: $scope.clinicListFormpage,
                            page_size: 30,
                            clinic_id: clinic_id || '',
                            search: searchKeyword,
                        }

                $scope.loadingClinicForm = true;
                Service.httpGet(apiUrl, param, function (response) {
                    if (response.success) {
                        if ($select) {
                            $scope.disableSelectLoader($select)
                        }
                        if (response.data.items.length > 0) {
                            $scope.clinicListForm = $scope.clinicListForm.concat(response.data.items);
                            $scope.clinicFormTotalPage = response.data._meta.pageCount;
                        }

                        if (callback) {
                            callback();
                        }
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.loadingClinicForm = false;
                }, function (error) {
                    UtilityService.showToast('error', error);
                });
            }
        };

        $scope.onClinicSelectForm = function (item, model) {
            console.log('item',item)
            if(item){
                $scope.clinicId = item.id;
            }else{
                $scope.clinicId = false;
            }
        }




        $scope.refreshSelectPicker = function () {
            $timeout(function () {
                angular.element('.select-picker').selectpicker();
                angular.element('.select-picker').selectpicker('refresh');
            }, 1000);
        };

        $scope.csvFileUpload = function (element, isType) {
            $scope.file = (isType === 'drag') ? element : element.files;
            if ($scope.csvForm.user_type != '') {
                $scope.isUserTypeError = false;
                if ($scope.validateFile()) {
                    $scope.loader = true;

                    Service.httpMultiPart('/csv-users/upload-csv', {file_name: $scope.file[0], user_type: $scope.csvForm.user_type}, function (response) {
                        if (response.success) {
                            $scope.getCsvs();
                            UtilityService.showToast('success', Message.getSuccessMessage('upload_pdf'));
                        } else {

                        }
                        $scope.loader = false;
                    }, function (error) {
                        $scope.loader = false;
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    });
                }
            } else {
                $scope.isUserTypeError = true;
            }

        };

        $scope.validateFile = function () {
            if ($scope.file[0]['type'] == 'application/vnd.ms-excel') {
                $scope.csvForm.csv_file = $scope.file;
                return true;
            }
            $scope.file = [];
            UtilityService.showToast('error', Message.getErrorMessage('upload_only_csv'));
            return false;
        };

        $scope.getCsvs = function (page) {
            $scope.csvList = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = ($scope.selectedPageSize) ? $scope.selectedPageSize : 10;
            Service.httpGet('/csv-users', {
                page: $scope.currentPage,
                page_size: $scope.selectedPageSize,
                file_name:$scope.searchFileName,
                status:$scope.searchStatus,
                from_date:$scope.fromDate,                
                to_date:$scope.toDate,                
            }, function (response) {
                if (response.success) {
                    $scope.csvList = response.data.items;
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

        $scope.proceedCsv = function (csvId) {
            $scope.listLoader = true;
            Service.httpGet('/csv-users/get-csv-header-colums', {
                id: csvId,
            }, function (response) {
                if (response.success) {
                    if (response.data) {
                        $scope.csvFileHeaders = response.data.headers;
                        $scope.filename = response.data.filename;
                        $timeout(function () {
                            angular.element('.selectpicker').selectpicker('refresh');
                        }, 500);
                    } else {

                        if($state.current.name ='admin.proceedPatientCsv'){
                            $state.go('admin.uploadcsv');
                        }
                        if($state.current.name ='clinic.proceedPatientCsv'){
                            $state.go('clinic.uploadcsv');
                        }
                    }

                } else {

                    if($state.current.name ='admin.proceedPatientCsv'){
                        $state.go('admin.uploadcsv');
                    }
                    if($state.current.name ='clinic.proceedPatientCsv'){
                        $state.go('clinic.uploadcsv');
                    }

                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
            }, function (error) {
                $scope.listLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }
        
        if ($state.current.name == 'admin.uploadcsv' || $state.current.name == 'clinic.uploadcsv') {
            $scope.getCsvs();
        }

        if ($state.current.name == 'admin.proceedPatientCsv' || $state.current.name == 'admin.proceedDoctorCsv') {
            if ($stateParams.id) {
                $scope.filename = $stateParams.filename;
                $scope.proceedCsv($stateParams.id);
            } else {
                $state.go('admin.uploadcsv');
            }
        }
        
        if ($state.current.name == 'clinic.proceedPatientCsv' ) {
            if ($stateParams.id) {
                $scope.filename = $stateParams.filename;
                $scope.proceedCsv($stateParams.id);
            } else {
                $state.go('clinic.uploadcsv');
            }
        }

        $scope.submitForm = function (formType) {
            var columns = (formType == 'patient') ? $scope.csvPatientHeaderForm : $scope.csvDoctorHeaderForm;
            if ($scope.form.$valid) {
                $scope.csvBtn = true;
                Service.httpPost('/csv-users/proceed-csv', {
                    id: $stateParams.id,
                    columns: columns,
                    clinicId: $scope.clinicId
                }, function (response) {
                    if (response.success) {
                        $scope.csvBtn = false;
                        $scope.resetForm(formType);
                        $ngBootbox.alert(Message.getAlertMessage('csv_proceeded'));
//                        UtilityService.showToast('success', Message.getSuccessMessage('csv_proceeded'));
                        if($state.current.name ='admin.proceedPatientCsv'){
                            $state.go('admin.uploadcsv');
                        }
                        if($state.current.name ='clinic.proceedPatientCsv'){
                            $state.go('clinic.uploadcsv');
                        }
                            
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.listLoader = false;
                }, function (error) {
                    $scope.listLoader = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }

        }
        $scope.resetForm = function (formType) {
            if (formType == 'patient') {
                $scope.csvPatientHeaderForm = angular.copy(AdminService.csvPatientHeaderForm);
            } else {
                $scope.csvDoctorHeaderForm = angular.copy(AdminService.csvDoctorHeaderForm);
            }
        }

        $scope.enableSelectLoader = function ($select) {
            $select.spinnerEnabled = true;
            $select.refreshing = true;
        };
        $scope.disableSelectLoader = function ($select) {
            $select.spinnerEnabled = false;
        };

        /**
         * @description fun() will use to change date object to databse date
         * @param {type} type
         */
        $scope.changeDate = function (type) {
            if (type == 'from_date') {
                $scope.fromDate = UtilityService.dbDateFormate($scope.from_date);
                $scope.toDateoptions.minDate = $scope.from_date;
            } else {
                $scope.toDate = UtilityService.dbDateFormate($scope.to_date);
            }

        };
        /**
         * @description fun() will use to date type
         * @param {type} type
         */
        $scope.changeDateType = function (type) {
            $scope.from_date = '';
            $scope.to_date = '';

            $scope.fromDate = '';
            $scope.toDate = '';

        };        
        /**
         * @description fun() will call to reset a report form
         */
        $scope.resetForm = function () {
            $scope.from_date = '';
            $scope.to_date = '';
            $scope.fromDate = '';
            $scope.toDate = '';
            $scope.searchFileName = '';
            $scope.searchStatus = '';
            angular.element('.selectpicker').selectpicker('refresh');            
            $scope.getCsvs();
        }

        $scope.getCsvDownloadLink = function (id,type){
            $scope.csvDownload = true;

            Service.httpGet('/external-links/get-csv-download-permision-link', {id: id, type: type}, function (response) {
                if (response.success) {
                    $timeout(function () {
                        // console.log(response.data);
                        download(response.data);
                    }, 500);

                } else {
                    $scope.csvDownload = false;
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    
                }
            }, function (error) {
                $scope.csvDownload = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
            
        }

        var  download = function (data) {
            var link = document.createElement('a');
            link.href = data.link;
            // link.download = data.original_name;
            link.dispatchEvent(new MouseEvent('click'));

            $timeout(function () {
                $scope.csvDownload = false;
            }, 500);
        }


    }
    angular.module('careclixApp.CSV').controller('UploadcsvController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$ngBootbox', 'AdminService', 'UtilityFactory', 'UtilityService', 'Service', '$translatePartialLoader', UploadcsvController]);
    /*selectCountryPlaceontop*/
}());