!(function () {
    'use strict';

    function DoctorPrescription($scope, $rootScope, $state, $stateParams, $timeout, $filter, $window, appConstant, Service, UtilityService, UtilityFactory, SocketService, $translatePartialLoader, uiCalendarConfig) {

        $translatePartialLoader.addPart('doctor');
        $rootScope.userRole = UtilityService.getUserRole();
        $scope.appointmentId = $stateParams.id;
        $scope.medicineArray = [];
        $scope.medicineFrmObj = {'medicine': '', 'dose': '', 'form': '', 'route': '', 'frequency': '', 'dispense': '', 'refill': '', 'validity': ''};
        $scope.medicineObj = angular.copy($scope.medicineFrmObj);
        $scope.icdCodeArray = [];
        $scope.labTestText = '';
        $scope.labTestArray = [];
        $scope.labTestFieldArray = [];
        $scope.radiologyArray = [];
        $scope.radiologyFieldArray = [];
        $scope.radiologyText = '';
        $scope.drugsDoses = UtilityFactory.drugsDoses();
        $scope.drugsForm = UtilityFactory.drugsForm();
        $scope.drugsRoute = UtilityFactory.drugsRoute();
        $scope.radiologyListArry = [];
        $scope.labTestListArry = [];
        $scope.prescriptionBtn = false;
        $scope.prescriptionData = [];
        $scope.loderBtn = false;
        $scope.signature = '';
        $scope.doctorSignature = $rootScope.user.doctors[0].signature;
        $scope.isSignatureUploaded = false;
        $scope.doctorAkw = false;
        $scope.isPrescriptionFrmFiled = false;

        $scope.options = {
            language: 'en',
            allowedContent: true,
            entities: false
        };


        $scope.prescriptionObj = {
            disposition: '',
            medicine: [],
            labTest: [],
            other_lab_test: '',
            icd_code: '',
            other_icd_code: '',
            radiology: [],
            other_radiology: '',
        }
        $scope.prescriptionFrm = angular.copy($scope.prescriptionObj);
        $scope.radiologyList = function dischargeSummary() {
            Service.httpGet('/list/radioloies', {}, function (response) {
                if (response.success) {
                    $scope.radiologyListArry = response.data;
                }
            }, function (error) {
                $scope.loderBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }
        $scope.labTestList = function dischargeSummary() {
            Service.httpGet('/list/lab-test', {}, function (response) {
                if (response.success) {
                    $scope.labTestListArry = response.data;
                }
            }, function (error) {
                $scope.loderBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }


        $scope.addMoreIcdCode = function () {        
            
            
            if ($scope.icdCodeArray.length > 4) {
                UtilityService.showToast('error', ' Maximum 5 ICD codes can be selected.');
                return false;
            }
            if ($scope.prescriptionFrm.icd_code != '') {
                $scope.icdCodeArray.push(angular.element(document.querySelector('#icd10')).val());
            }
            $scope.prescriptionFrm.icd_code = '';

        }
        $scope.removeIcdArray = function (index) {
            $scope.icdCodeArray.splice(index, 1);
        }
        $scope.addMoreMedicine = function () {
            if ($scope.medicineObj.medicine != '') {
                if ($scope.medicineObj.dose != '' && $scope.medicineObj.route != '' && $scope.medicineObj.form != '' && $scope.medicineObj.frequency != '' && $scope.medicineObj.dispense != '' && $scope.medicineObj.validity != '' && $scope.medicineObj.refill != '') {

                    $scope.medicineObj.dose = ($scope.otherDose) ? $scope.otherDose : $scope.medicineObj.dose;
                    $scope.medicineObj.route = ($scope.otherRoute) ? $scope.otherRoute : $scope.medicineObj.route;
                    $scope.medicineObj.form = ($scope.otherForm) ? $scope.otherForm : $scope.medicineObj.form;


                    $scope.medicineArray.push($scope.medicineObj);
                    $scope.medicineObj = angular.copy($scope.medicineFrmObj);
                    $scope.otherDose = '';
                    $scope.otherRoute = '';
                    $scope.otherForm = '';
                } else {
                    UtilityService.showToast('error', 'Please fill the all neccessary information for the medicine');
                }

            }

        }

        $scope.removeMedicineArray = function (index) {
            $scope.medicineArray.splice(index, 1);
            $scope.medicineObj = angular.copy($scope.medicineFrmObj);
        }

        $scope.dischargeSummary = function dischargeSummary() {
            $scope.noRecordFound = false;
            $scope.loderBtn = true;

            Service.httpGet('/appointment/clinic-discharge-summary?id=' + $scope.appointmentId, {}, function (response) {
                if (response.success)
                {
                    if (response.data != undefined) {
                        $scope.dischargeSummaryDetail = response.data;
                    }
                    $scope.noRecordFound = (response.data.length) ? false : true;
                    $scope.loderBtn = false;
                }
            }, function (error) {
                $scope.loderBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }

        if ($state.current.name === 'doctor.prescription') {
            $scope.radiologyList();
            $scope.labTestList();
            $scope.dischargeSummary();
        }

        /*
         * Upload Pdf
         */

        $scope.uploadPdf = function (element, isType) {
            $scope.file = (isType === 'drag') ? element : element.files;
            $scope.loader = true;
            $scope.loderBtn = true;
            if ($scope.validateFile()) {
                Service.httpMultiPart('/discharge-summary', {filename: $scope.file[0]}, function (response) {
                    if (response.success) {
                        // document.getElementById('list').innerHTML = '';
                        $scope.dischargeSummary();
                        UtilityService.showToast('success', Message.getSuccessMessage('upload_pdf'));
                    } else {
                        UtilityService.showToast('error', ((response.errors.length) ? response.errors[0]['message'] : Message.getErrorMessage('api_error')));
                    }
                    $scope.loader = false;
                    $scope.loderBtn = true;
                }, function (error) {
                    $scope.loader = false;
                    $scope.loderBtn = true;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            } else {
                $scope.loader = false;
                $scope.loderBtn = true;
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
            // document.getElementById('list').innerHTML = $scope.file[0]['name'];
            return true;
        };

        $scope.sendDischargeSummery = function (summary_id) {

            Service.httpPost('/appointment/send-discharge-summary', {appointment_id: $scope.appointmentId, discharge_id: summary_id}, function (response) {
                if (response.success) {
                    $('#send_' + summary_id).removeClass('btn-info');
                    $('#send_' + summary_id).addClass('btn-success disabled');
                    $('#send_' + summary_id).text($filter('translate')('SENT'));
                    UtilityService.showToast('success', Message.getSuccessMessage('send_discharge_summary'));
                } else {
                    if (response.errors.message != undefined) {
                        UtilityService.showToast('error', ((response.errors.message) ? response.errors.message : Message.getErrorMessage('api_error')));
                    } else
                        UtilityService.showToast('error', ((response.errors[0].message) ? response.errors[0].message : Message.getErrorMessage('api_error')));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });

        }
        /**
         * Send discharge summary for an appointment
         * @returns {undefined}
         */
        $scope.searchDischargeSummery = function () {
            $scope.noRecordFound = false;
            Service.httpGet('/appointment/search-discharge-summary', {appointment_id: $scope.appointmentId, search_name: $scope.searchByFileName}, function (response) {
                if (response.success)
                {
                    if (response.data != undefined) {
                        $scope.dischargeSummaryDetail = response.data;
                    }
                    $scope.noRecordFound = (response.data.length) ? false : true;
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }

        $timeout(function () {
            angular.element('.selectpicker').selectpicker();
            angular.element('.selectpicker').selectpicker('refresh');
        }, 1000);
        $scope.dischargeSummary();
        /**
         * Download discharge summary
         * @param {type} data
         * @returns {undefined}
         */
        $scope.downloadDischargeSummary = function (data) {
            if (data) {
                var link = document.createElement('a');
                link.href = data.file_path;
                link.download = data.original_name;
                link.dispatchEvent(new MouseEvent('click'));
            }
        }
        /**
         * SUbmit doctor prescription
         * @returns {Boolean}
         */
        $scope.submitPrescription = function () {
            $scope.prescriptionFrm.medicine = $scope.medicineArray;
            if ($scope.isSignatureUploaded && !$scope.doctorAkw) {
                Service.bootboxAlert('accept_acknowledgement');
                return false;
            }
            if (!$scope.isSignatureUploaded && $rootScope.user.doctors[0].signature == '') {
                Service.bootboxAlert('upload_signature');
                return false;
            }
            if (
                    $scope.prescriptionFrm.medicine !== '' || $scope.prescriptionFrm.labTest !== '' ||
                    $scope.prescriptionFrm.radiology !== '' || $scope.prescriptionFrm.icdCodeArray !== '' ||
                    $scope.prescriptionFrm.other_radiology !== '' || $scope.prescriptionFrm.other_icd_code !== '' ||
                    $scope.prescriptionFrm.other_lab_test !== '' || $scope.prescriptionFrm.disposition !== ''

                    ) {
                $scope.prescriptionBtn = true;
                Service.httpPost('/prescription/add-prescription', {
                    appointment_id: $scope.appointmentId,
                    disposition: $scope.prescriptionFrm.disposition,
                    medicine: $scope.prescriptionFrm.medicine,
                    labTest: $scope.prescriptionFrm.labTest,
                    other_lab_test: $scope.prescriptionFrm.other_lab_test,
                    icd_code: $scope.icdCodeArray,
                    other_icd_code: $scope.prescriptionFrm.other_icd_code,
                    radiology: $scope.prescriptionFrm.radiology,
                    other_radiology: $scope.prescriptionFrm.other_radiology,
                }, function (response) {
                    $scope.prescriptionBtn = false;
                    if (response.success)
                    {
                        $rootScope.user.doctors[0].signature = $scope.doctorSignature;
                        $scope.prescriptionFrm = angular.copy($scope.prescriptionObj);
                        UtilityService.showToast('success', 'Prescription submitted successfully');
                        $window.location = appConstant.client_url + '/doctor/today-schedule';
                    }
                }, function (error0) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                })
            } else {
                console.log("test");
                return false;
            }
        }



        /*
         * Upload Pdf
         */
        $scope.uploadSignature = function (element) {
            $scope.signature = element.target.files;
            $scope.loader = true;
            $scope.signatureBtn = true;
            if ($scope.validateSignature()) {
                Service.httpMultiPart('/doctor/upload-signature', {filename: $scope.signature[0]}, function (response) {
                    if (response.success) {
                        $scope.doctorSignature = response.data;
                        $scope.isSignatureUploaded = true;
                        UtilityService.showToast('success', Message.getSuccessMessage('upload_pdf'));
                    } else {
                        UtilityService.showToast('error', ((response.errors.length) ? response.errors[0]['message'] : Message.getErrorMessage('api_error')));
                    }
                    $scope.loader = false;
                    $scope.signatureBtn = true;
                }, function (error) {
                    $scope.loader = false;
                    $scope.signatureBtn = true;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            } else {
                $scope.loader = false;
                $scope.signatureBtn = true;
            }
        };

        $scope.validateSignature = function () {
            var sizeInMB = ($scope.signature[0].size / (1024 * 1024)).toFixed(2);
            var fileType = $scope.signature[0]['type'];
            var validImageTypes = ['image/jpeg', 'image/png'];

            if (!validImageTypes.includes(fileType)) {
                $scope.signature = [];
                UtilityService.showToast('error', Message.getErrorMessage('upload_only_pdf'));
                return false;
            }
            if (sizeInMB > 25) {
                $scope.signature = [];
                UtilityService.showToast('error', Message.getErrorMessage('patient_upload_files_size'));
                return false;
            }
            // document.getElementById('list').innerHTML = $scope.file[0]['name'];
            return true;
        };
        $scope.getPrescription = function () {
            Service.httpGet('/prescription/get-prescription', {appointment_id: $scope.appointmentId}, function (response) {
                if (response.success)
                {
                    if (response.data != undefined) {
                        $scope.prescriptionData = response.data;
                        $scope.noMedicineFound = (response.data.medicine.length > 0) ? false : true;
                        $scope.noLabTestFound = (response.data.labTest.length > 0) ? false : true;
                        $scope.noRadiologyFound = (response.data.radiology.length > 0) ? false : true;
                    }

                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }
        if ($state.current.name === 'doctor.viewPrescription') {
            $scope.getPrescription();
        }
    }
    angular.module('careclixApp.Doctor').controller('DoctorPrescription', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', '$window', 'appConstant', 'Service', 'UtilityService', 'UtilityFactory', 'SocketService', '$translatePartialLoader', 'uiCalendarConfig', DoctorPrescription]);
}());