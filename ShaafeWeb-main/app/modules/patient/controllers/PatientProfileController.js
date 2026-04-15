!(function () {
    'use strict';

    function PatientProfileController($scope, $rootScope, $state, $stateParams, $sce, $timeout, $filter, Service, UtilityService, AdminService, UtilityFactory, $translatePartialLoader) {

        $translatePartialLoader.addPart('patient');

        $scope.patientDependentForm = angular.copy(AdminService.patientDependentForm);
        $scope.userDetail = $rootScope.user;
        $scope.patientPortalList = [];
        $scope.fileType = '';
        $scope.detail = {};
        $scope.file = [];
        $scope.patientFiles = [];
        $scope.currentPage = 1;
        $scope.currentPagePD = 1;
        $scope.searchValue = "";
        $scope.isExistEasyScript = false;
        $scope.relations = UtilityFactory.relations();
        $scope.labTestpage = 1;
        $scope.labTestDetail = [];
        $scope.labTestList = [];
        $scope.year = moment().year();

        function handleFileSelect(evt) {
            evt.stopPropagation();
            evt.preventDefault();
            $scope.file = evt.dataTransfer.files; // FileList object.
            $scope.uploadFile($scope.file, 'drag');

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
         * Patient detail
         */
        $scope.patientDetail = function () {
            $scope.pageLoader = true;
            $scope.detailDiv = false;
            if ($state.current.name === 'admin.patientProfile' || $state.current.name === 'clinic.patientProfile') {
                var userId = $state.params.id;
            } else {
                userId = $scope.userDetail.patients[0]['id'];
            }
            Service.httpGet('/patient/' + userId, {expand: 'user,address,clinic,insurance,group'}, function (response) {
                if (response.success) {
                    $scope.detail = response.data;
                    $scope.isExistEasyScript = $scope.detail.easy_script_id || false;

                    $rootScope.user.profile_picture = response.data.user.profile_picture;
                    $scope.age = UtilityService.calculateAge(response.data.user.date_of_birth);
                    $scope.detailDiv = true;
                } else {
                    $scope.redirectToListing();
                }
                $scope.pageLoader = false;
                $scope.detailDiv = true;
            }, function (error) {
                $scope.pageLoader = false;
                $scope.pageNotFound();
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        if ($state.current.name !== 'clinic.patientProfile' && $state.current.name !== 'doctor.patientProfile') {
            $scope.patientDetail();
        }
        /*
         * Upload File
         */
        $scope.uploadFile = function (element, isType) {
            $scope.file = (isType === 'drag') ? element : element.files;
            if ($scope.validateFile()) {
                $scope.uploadFileLoader = true;
                Service.httpMultiPart('/patient/add-file', {filename: $scope.file[0], filetype: $scope.filetype}, function (response) {
                    if (response.success) {
//                        document.getElementById('list').innerHTML = '';
                        $scope.getFiles();
                        UtilityService.showToast('success', Message.getSuccessMessage('upload_paient_file'));
                    } else {
//                        document.getElementById('list').innerHTML = '';
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.uploadFileLoader = false;
                }, function (error) {
//                    document.getElementById('list').innerHTML = '';
                    $scope.uploadFileLoader = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };


        /*
         * Upload Patient File
         */
        $scope.uploadPatientFile = function (element, isType) {
            $scope.file = (isType === 'drag') ? element : element.files;
            if ($scope.validateFile()) {
                $scope.uploadFileLoader = true;
                Service.httpMultiPart('/patient/add-patient-file', {filename: $scope.file[0], filetype: $scope.filetype, patient_id: $stateParams.id}, function (response) {
                    if (response.success) {
//                        document.getElementById('list').innerHTML = '';
                        $scope.getFiles();
                        UtilityService.showToast('success', Message.getSuccessMessage('upload_paient_file'));
                    } else {
//                        document.getElementById('list').innerHTML = '';
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.uploadFileLoader = false;
                }, function (error) {
//                    document.getElementById('list').innerHTML = '';
                    $scope.uploadFileLoader = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };

        /*
         * Get Patient Uploaded File
         */
        $scope.getFiles = function (page) {
            $scope.patientFiles = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.patientId = ($state.current.name === 'clinic.patientProfile' || $state.current.name === 'doctor.patientProfile') ? $stateParams.id : $scope.user.patients[0].id;
            page = (page) ? page : $scope.currentPage;
            Service.httpGet('/patient/' + $scope.patientId + '/uploaded-files', {page: page, timezone: UtilityService.currentTimezone()}, function (response) {
                if (response.success) {
                    $scope.patientFiles = response.data.items;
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

        /*
         * Get Patient portal File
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
            Service.httpGet('/patient-portal', {page: $scope.currentPage, clinic_id: $scope.user.patients[0].clinic_id.user_id}, function (response) {
                if (response.success) {
                    $scope.loadMoreBtn = false;
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    angular.forEach(response.data.items, function (val) {
                        var fileExtIndex = val.filename.lastIndexOf('.');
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
         * Validate file
         */
        $scope.validateFile = function () {
            var sizeInMB = ($scope.file[0].size / (1024 * 1024)).toFixed(2);
            var fileType = {'application/msworerrord': 'DOC', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document': 'DOC',
                'image/jpeg': 'IMAGE', 'image/png': 'IMAGE', 'image/gif': 'IMAGE', 'text/plain': 'TEXT', 'application/pdf': 'PDF', 'audio/wav': 'WAV'};
            if (!fileType[$scope.file[0]['type']]) {
                $scope.file = [];
                UtilityService.showToast('error', Message.getErrorMessage('patient_upload_files'));
                return false;
            }

            if (sizeInMB > 25) {

                $scope.file = [];
                UtilityService.showToast('error', Message.getErrorMessage('patient_upload_files_size'));
                return false;
            }

            $scope.filetype = fileType[$scope.file[0]['type']];
//            document.getElementById('list').innerHTML = $scope.file[0]['name'];
            return $scope.file[0]['type'].toUpperCase();
        };

        /*
         * Delete File
         */
        $scope.deleteFile = function (id) {
            Service.bootboxConfirm('patient_file_delete', function (response) {
                if (response) {
                    Service.httpDelete('/patient/delete-file', id, function (response) {
                        if (response.success) {
                            $scope.getFiles();
                            UtilityService.showToast('success', Message.getSuccessMessage('delete_patient_file'));
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }, function (error) {
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    });
                }
            });
        };

        $scope.getRadiology = function () {
            $scope.listLoader = true;
            var url = 'https://careclix.dicomgrid.com/api/v3/link/redirect?uuid=ff9db4b8-8bf2-45a2-a1bf-ca303236bd20&email_address=ccintegration@ambrahealth.com&suppress_notification=1&integration_key=Case' + $scope.user.id;
            $scope.frameUrl = $sce.trustAsResourceUrl(url);
            $timeout(function () {
                $scope.listLoader = false;
            }, 2000)
        };

        $scope.$on('getFiles', function (mass) {
            $scope.getFiles();
        });

        $scope.showDependentsModal = function () {
            $scope.patientDependentNew = true;
            $scope.form.$setPristine();
            $scope.form.$setUntouched();
            $scope.user_gender = '';
            $scope.dependent_dob = '';
            $scope.patientDependentForm = angular.copy(AdminService.patientDependentForm);
            UtilityService.angularElementByID('addDependentsModal').modal('show');
        }

        $scope.validatePatientDependent = function (formType) {
            if ($scope.form.$valid) {
                if (formType === 'create') {
                    $scope.createPatientDependent();
                } else {
                    $scope.updatePatientDependent();
                }
            }
        }
        $scope.createPatientDependent = function () {
            if ($scope.form.$valid) {
                $scope.patientDependentSaveBtn = true;
                $scope.patientDependentForm.patient_id = $rootScope.user.patients[0].id;

                $scope.patientDependentForm.dob = $filter('date')($scope.dependent_dob, "yyyy-MM-dd");
                Service.httpPost('/patient-dependent', $scope.patientDependentForm, function (response) {
                    if (response.success) {
                        UtilityService.showToast('success', Message.getSuccessMessage('create_patient_dependent'));
                        $scope.getPatientDependentList();
                        UtilityService.angularElementByID('addDependentsModal').modal('hide');

                    } else {
                        UtilityService.showToast('error', ((response.errors.length) ? ((response.errors[0]['message']['message'] != undefined) ? response.errors[0]['message']['message'] : response.errors[0]['message']) : Message.getErrorMessage('api_error')));
                    }
                    $scope.patientDependentSaveBtn = false;
                }, function (error) {
                    $scope.patientDependentSaveBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }

        $scope.updatePatientDependent = function () {

            console.log($scope.patientDependentForm);

            if ($scope.form.$valid) {

                $scope.patientDependentSaveBtn = true;

                $scope.patientDependentForm.dob = $filter('date')($scope.dependent_dob, "yyyy-MM-dd");
                Service.httpPut('/patient-dependent', $scope.patientDependentForm.id, $scope.patientDependentForm, function (response) {
                    if (response.success) {
                        UtilityService.showToast('success', Message.getSuccessMessage('update_patient_dependent'));
                        $scope.getPatientDependentList();
                        UtilityService.angularElementByID('addDependentsModal').modal('hide');

                    } else {
                        UtilityService.showToast('error', ((response.errors.length) ? ((response.errors[0]['message']['message'] != undefined) ? response.errors[0]['message']['message'] : response.errors[0]['message']) : Message.getErrorMessage('api_error')));
                    }
                    $scope.patientDependentSaveBtn = false;
                }, function (error) {
                    $scope.patientDependentSaveBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }

        $scope.editPatientDependent = function (id) {
            $scope.patientDependentNew = false;
            $scope.pageLoader = true;
            Service.httpGet('/patient-dependent/' + id, {}, function (response) {
                if (response.success) {
                    $scope.patientDependentForm = angular.copy(AdminService.patientDependentForm);
                    $scope.patientDependentForm.dependent_name = response.data.dependent_name;
                    $scope.patientDependentForm.other = response.data.other;
                    $scope.patientDependentForm.gender = $scope.user_gender = response.data.gender;
                    $scope.patientDependentForm.relation = response.data.relation;
                    $scope.patientDependentForm.dob = $scope.dependent_dob = UtilityService.convertDateToObject(response.data.dob);
                    $scope.patientDependentForm.id = id;
                    UtilityService.angularElementByID('addDependentsModal').modal('show');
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
         * Delete Patient Dependent
         */
        $scope.deletePatientDependent = function (id) {
            Service.bootboxConfirm('patient_dependent_delete', function (response) {
                if (response) {
                    Service.httpDelete('/patient-dependent', id, function (response) {
                        if (response.success) {
                            $scope.getPatientDependentList($scope.currentPagePD);
                            UtilityService.showToast('success', Message.getSuccessMessage('delete_patient_dependent'));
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
         * PatientDependent List
         */
        $scope.getPatientDependentList = function (page) {
            $scope.patientDependentList = [];
            $scope.listLoaderPD = true;
            $scope.noRecordFoundPD = false;
            $scope.currentPagePD = (!page) ? $scope.currentPagePD : page;
            $scope.selectedPageSizePD = 5;

            Service.httpGet('/patient-dependent', {patient_id: $rootScope.user.patients[0].id, page: $scope.currentPagePD,
                page_size: $scope.selectedPageSizePD}, function (response) {
                if (response.success) {
                    $scope.patientDependentList = response.data.items;
                    $scope.paginationPD = UtilityService.pagination(response.data._meta);
                    $scope.noRecordFoundPD = (response.data.items.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoaderPD = false;
            }, function (error) {
                $scope.listLoaderPD = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        if ($state.current.name === 'patient.patientProfile') {
            $scope.getPatientDependentList();
        }

        $scope.downloadFile = function (object) {
            if (object) {
                var link = document.createElement('a');
                link.href = object.file_path;
                link.download = object.original_name;
                link.dispatchEvent(new MouseEvent('click'));           
            }
        }


        /*
         * Get Patient portal File
         */
        $scope.getPatientRadiology = function (isSelect) {

            $scope.radiologyListLoader = true;
            $scope.noRadiologyRecordFound = false;
            if (isSelect) {
                $scope.radiologyPage = 1;
                $scope.radiologyList = [];
            }
            $scope.searchObj = {
                page: $scope.radiologyPage,
                page_size: 10,
            };
            Service.httpGet('/prescription/patient-radiologies', $scope.searchObj, function (response) {
                if (response.success) {
                    $scope.radiologyPagination = UtilityService.pagination(response.data._meta);
                    angular.forEach(response.data.items, function (labTest) {
                        $scope.radiologyList.push(labTest);
                    });
                    $scope.showLoadMoreRadioBtn = ($scope.radiologyPage === response.data._meta.pageCount) ? false : true;
                    $scope.noRadioRecordFound = ($scope.radiologyList.length) ? false : true;
                    $scope.docLength = $scope.radiologyList.length;
                } else {

                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }

                $scope.radiologyListLoader = false;
                $scope.radiologyLoadMoreBtn = false;
            }, function (error) {
                $scope.labTestListLoader = false;
                $scope.radiologyLoadMoreBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });

        };

        /*
         * LoadMore radiology
         */
        $scope.loadRadiologyLabTest = function (page) {
            $scope.radiologyLoadMoreBtn = true;
            $scope.radiologyPage = page;
            $scope.getPatientRadiology();
        };
        /**
         * Get Patient lab Test
         * @param {type} isSelect
         * @param {type} sortby
         * @returns {undefined}
         */
        $scope.getPatientLabTest = function (isSelect) {
            $scope.labTestListLoader = true;
            $scope.noLabRecordFound = false; 
            if (isSelect) {
                $scope.labTestpage = 1;
                $scope.labTestList = [];
            }
            $scope.searchObj = {
                page: $scope.labTestpage,
                page_size: 10,
            };
            Service.httpGet('/prescription/get-patient-lab-test', $scope.searchObj, function (response) {
                if (response.success) {
                    $scope.labTestpagination = UtilityService.pagination(response.data._meta);
                    angular.forEach(response.data.items, function (labTest) {
                        $scope.labTestList.push(labTest);
                    });
                    $scope.showLoadMoreLabBtn = ($scope.labTestpage === response.data._meta.pageCount) ? false : true;
                    console.log($scope.showLoadMoreLabBtn)
                    $scope.noLabRecordFound = ($scope.labTestList.length) ? false : true;
                    $scope.docLength = $scope.labTestList.length;
                } else {

                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }

                $scope.labTestListLoader = false;
                $scope.labTestLoadMoreBtn = false;
            }, function (error) {
                $scope.labTestListLoader = false;
                $scope.labTestLoadMoreBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * LoadMore labtest
         */
        $scope.loadMoreLabTest = function (page) {
            $scope.labTestLoadMoreBtn = true;
            $scope.labTestpage = page;
            $scope.getPatientLabTest();
        };


        /*
         * Get Patient portal File
         */
        $scope.getPatientPrescription = function (page) {
            $scope.presListLoader = true;
            $scope.loadMoreBtn = true;
            $scope.noRecordFound = false;
            if (!page) {
                page = 1;
                $scope.patientPrescriptionList = [];
            }
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            Service.httpGet('/prescription/get-patient-prescription', {page: $scope.currentPage}, function (response) {
                $scope.presListLoader = false;
                if (response.success) {
                    $scope.loadPrescriptionMoreBtn = false;
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    $scope.patientPrescriptionList = response.data.items;
                    $scope.showPresLoadMoreBtn = ($scope.currentPage === response.data._meta.pageCount) ? false : true;
                    $scope.noPrescriptionFound = (response.data.items.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }

            }, function (error) {
                $scope.presListLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        /*
         * Get Patient portal File
         */
        $scope.getPrescriptionDetail = function (appointmentId) {

            Service.httpGet('/prescription/patient-prescription-detail', {id: appointmentId}, function (response) {
                if (response.success) {
                    $scope.prescriptionDetail = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }

            }, function (error) {
                $scope.presListLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * Get Patient portal File
         */
        $scope.getLabTestDetail = function (appointmentId) {

            Service.httpGet('/prescription/patient-lab-test-detail', {id: appointmentId}, function (response) {
                if (response.success) {
                    $scope.labTestDetail = response.data;
                    UtilityService.angularElementByID('labTestDetail').modal('show');
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }

            }, function (error) {
                $scope.presListLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        /*
         * Get Patient portal File
         */
        $scope.getRadioLogyDetail = function (appointmentId) {

            Service.httpGet('/prescription/patient-radiology-detail', {id: appointmentId}, function (response) {
                if (response.success) {
                    $scope.radiologyDetail = response.data;
                    UtilityService.angularElementByID('radiologyDetail').modal('show');
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }

            }, function (error) {
                $scope.presListLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.timeFormate = function (date) {
            if (date) {
                //$scope.date = moment(date).format('DD-MM-YYYY');
                $scope.date = moment(date).format('hh:mm A');
            } else {
                $scope.date = '-';
            }
            return $scope.date;
        };
        
        $scope.getSpecialityName = function (data) { 
            var specialityName = '';
            if (data) {
                data.forEach(function (val) {
                    if (val.speciality_id) {
                        specialityName += val.speciality_id.name + ', ';
                    }
                });
                return specialityName.replace(/,\s*$/, "");
            }

        };
        
    }

    angular.module('careclixApp.Patient').controller('PatientProfileController', ['$scope', '$rootScope', '$state', '$stateParams', '$sce', '$timeout', '$filter', 'Service', 'UtilityService', 'AdminService', 'UtilityFactory', '$translatePartialLoader', PatientProfileController]);
}());