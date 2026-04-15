!(function () {
    'use strict';

    function PatientPortalController($scope, $rootScope, $state, UtilityService, Service, $translatePartialLoader,$translate) {
        $translatePartialLoader.addPart('patient-portal');
        $scope.file = [];
        $scope.patientPortalList = [];
        $scope.currentPage = 1;
        $scope.searchValue = "";
        $scope.loader = false;
        $scope.showLoadMoreBtn = false;
        function handleFileSelect(evt) {
            evt.stopPropagation();
            evt.preventDefault();
            $scope.file = evt.dataTransfer.files; // FileList object.

            if ($scope.validateFile() && !$scope.loader) {
                $scope.uploadFile($scope.file, 'drag');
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
        $scope.uploadFile = function (element, isType) {
            $scope.file = (isType === 'drag') ? element : element.files;
            if ($scope.validateFile()) {
                $scope.loader = true;
                Service.httpMultiPart('/patient-portal/add-clinic-patient-portal', {filename: $scope.file[0], clinic_id: $scope.selectedClinic}, function (response) {
                    if (response.success) {
                        document.getElementById('list').innerHTML = '';
                        $scope.getPatientPortal();
                        UtilityService.showToast('success', Message.getSuccessMessage('upload_pdf'));
                    } else {
                        UtilityService.showToast('error', ((response.errors.length) ? response.errors[0]['message'] : Message.getErrorMessage('api_error')));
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

            if ($scope.file[0]['type'] !== 'application/pdf' && $scope.file[0]['type'] !== 'text/plain' && $scope.file[0]['type'] !== 'application/msword' && $scope.file[0]['type'] !== 'application/vnd.openxmlformats-officedocument.wordprocessingml.document') {
                $scope.file = [];
                UtilityService.showToast('error', Message.getErrorMessage('file_type_not_allowed'));
                return false;
            }
            if (sizeInMB > 25) {
                $scope.file = [];
                UtilityService.showToast('error', Message.getErrorMessage('patient_upload_files_size'));
                return false;
            }
            document.getElementById('list').innerHTML = $scope.file[0]['name'];
            return true;
        };

        /*
         *Get discharge
         */
        $scope.getPatientPortal = function (page) {
            $scope.listLoader = true;
            $scope.loadMoreBtn = true;
            $scope.noRecordFound = false;
            if (!page) {
                page = 1;
                $scope.patientPortalList = [];
            }
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            Service.httpGet('/patient-portal/get-clinic-patient-portal-list', {page: $scope.currentPage, search: $scope.searchValue, clinic_id: $scope.selectedClinic}, function (response) {
                if (response.success) {
                    $scope.loadMoreBtn = false;
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    angular.forEach(response.data.items, function (val) {
                        var fileExtIndex = val.filename.lastIndexOf('.');
                        ;
                        var fileExt = val.filename.substr(fileExtIndex + 1);
                        val.fileExtention = fileExt;
                        $scope.patientPortalList.push(val);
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
         */
        $scope.deleteFile = function (id, created_by) {

            if ($rootScope.userRole === 'clinic_admin') {
                var clinicAdminUser = $scope.schedulerClinics.find(function (obj) {
                    return obj.user_id == created_by
                })
            }

            if ($rootScope.user.id == created_by || clinicAdminUser) {
                Service.bootboxConfirm('pdf_file_delete', function (response) {
                    if (response) {
                        Service.httpDelete('/patient-portal', id, function (response) {
                            if (response.success) {
                                $scope.getPatientPortal(false);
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
                        $scope.getPatientPortal();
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
            $scope.getPatientPortal();
        }

        if ($rootScope.userRole === 'clinic') {
            $scope.selectedClinic = $rootScope.user.clinics[0].id;
            $scope.getPatientPortal();
        }

        $scope.downloadFile = function (object) {
            if (object) {
                var link = document.createElement('a');
                link.href = object.file_path;
                link.download = object.original_name;
                link.dispatchEvent(new MouseEvent('click'));
            }
        }
    }
    angular.module('careclixApp.PatientPortal').controller('PatientPortalController', ['$scope', '$rootScope', '$state', 'UtilityService', 'Service','$translatePartialLoader', '$translate', PatientPortalController]);
}());