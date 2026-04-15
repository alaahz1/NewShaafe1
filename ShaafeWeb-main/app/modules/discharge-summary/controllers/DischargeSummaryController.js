!(function () {
    'use strict';

    function DischargeSummaryController($scope, $rootScope, $state, UtilityService, Service, $translatePartialLoader) {
        $translatePartialLoader.addPart('discharge-summary');
        $scope.file = [];
        $scope.dischargeSummaryList = [];
        $scope.currentPage = 1;
        $scope.searchValue = "";
        $scope.loader = false;
        $scope.showLoadMoreBtn = false;
        function handleFileSelect(evt) {
            evt.stopPropagation();
            evt.preventDefault();
            $scope.file = evt.dataTransfer.files; // FileList object.

            if ($scope.validateFile() && !$scope.loader) {
                $scope.uploadPdf($scope.file, 'drag');
            }

        }

        function handleDragOver(evt) {
            evt.stopPropagation();
            evt.preventDefault();
            evt.dataTransfer.dropEffect = 'copy'; // Explicitly show this is a copy.
        }

        // Setup the dnd listeners.
        var dropZone = document.getElementById('drop_zone');
        dropZone.addEventListener('dragover', handleDragOver, false);
        dropZone.addEventListener('drop', handleFileSelect, false);

        /*
         * Upload Pdf
         */
        $scope.uploadPdf = function (element, isType) {
            $scope.file = (isType === 'drag') ? element : element.files;
            var add_url = $rootScope.userRole == 'admin' ? '/discharge-summary' : '/discharge-summary/add-clinic-discharge-summery';
            if ($scope.validateFile()) {
                $scope.loader = true;
                Service.httpMultiPart(add_url, {filename: $scope.file[0], clinic_id: $scope.selectedClinic}, function (response) {
                    if (response.success) {

//                        document.getElementById('list').innerHTML = '';
                        $scope.getDischargeSummary();
                        UtilityService.showToast('success', Message.getSuccessMessage('upload_pdf'));
                    } else {
                        if (response.errors.message) {
                            UtilityService.showToast('error', ((response.errors.message) ? response.errors.message : Message.getErrorMessage('api_error')));
                        } else {
                            UtilityService.showToast('error', ((response.errors.length) ? response.errors[0]['message'] : Message.getErrorMessage('api_error')));
                        }
                    }
                    $scope.loader = false;
                }, function (error) {
                    $scope.loader = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };

        $scope.validateFile = function () {
            var sizeInMB = ($scope.file[0].size / (1024 * 1024)).toFixed(2);
            if ($scope.file[0]['type'] !== 'application/pdf') {
                $scope.file = [];
                UtilityService.showToast('error', Message.getErrorMessage('upload_only_pdf'));
                return false;
            }
            if (sizeInMB > 25) {
                $scope.file = [];
                UtilityService.showToast('error', Message.getErrorMessage('patient_upload_files_size'));
                return false;
            }
//            document.getElementById('list').innerHTML = $scope.file[0]['name'];
            return true;
        };

        /*
         *Get discharge
         */
        $scope.getDischargeSummary = function (page) {
            $scope.listLoader = true;
            $scope.loadMoreBtn = true;
            $scope.noRecordFound = false;
            if (!page) {
                page = 1;
                $scope.dischargeSummaryList = [];
            }
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            Service.httpGet('/discharge-summary/get-clinic-discharge-summary-list', {page: $scope.currentPage, search: $scope.searchValue, clinic_id: $scope.selectedClinic}, function (response) {
                if (response.success) {
                    $scope.loadMoreBtn = false;
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    angular.forEach(response.data.items, function (val) {
                        $scope.dischargeSummaryList.push(val);
                    });
                    $scope.showLoadMoreBtn = ($scope.currentPage === response.data._meta.pageCount) ? false : true;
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

        /*
         * Delete File
         * updated at 09-01-2018 
         * By Harish mahajan 
         * Now clinic and clinc admin can also delete those discharge summary uploaded by admin
         */
        $scope.deleteFile = function (id, created_by) {

            // var clinicAdminUser = $scope.schedulerClinics.find(function (obj){
            //         return obj.user_id == created_by
            //     })
            if ($rootScope.userRole === 'clinic_admin' || $rootScope.userRole === 'clinic' || $rootScope.userRole === 'admin') {
                Service.bootboxConfirm('pdf_file_delete', function (response) {
                    if (response) {
                        Service.httpDelete('/discharge-summary', id, function (response) {
                            if (response.success) {
                                $scope.getDischargeSummary(false);
                                UtilityService.showToast('success', Message.getSuccessMessage('delete_pdf_file'));
                            } else {
                                UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                            }
                        }, function (error) {
                            UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                        });
                    }
                });
            } else {

                UtilityService.showToast('error', Message.getErrorMessage('permission_not_allowed'));
                return false;

            }

        };




        $scope.getSchedulerClinics = function () {
            Service.httpGet('/clinic-admin/get-scheduler-clinics', {is_favorite:true}, function (response) {
                if (response.success) {
                    $scope.schedulerClinics = response.data;

                    if ($scope.schedulerClinics.length > 0) {
                        $scope.selectedClinic = $scope.schedulerClinics[0].id;
                        // $scope.getPatients();
                        $scope.getDischargeSummary();
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }

            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        if ($rootScope.userRole === 'clinic_admin') {
            $scope.getSchedulerClinics();
        }

        if ($rootScope.userRole === 'admin') {
            $scope.getDischargeSummary();
        }

        if ($rootScope.userRole === 'clinic') {
            $scope.selectedClinic = $rootScope.user.clinics[0].id;
            $scope.getDischargeSummary();
        }

        $scope.download = function (data) {
            if (data) {
                var link = document.createElement('a');
                link.href = data.file_path;
                link.download = data.original_name;
                link.dispatchEvent(new MouseEvent('click'));
            }
        }


    }
    angular.module('careclixApp.DischargeSummary').controller('DischargeSummaryController', ['$scope', '$rootScope', '$state', 'UtilityService', 'Service', '$translatePartialLoader', DischargeSummaryController]);
}());