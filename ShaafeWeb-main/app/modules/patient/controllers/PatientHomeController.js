!(function () {
    'use strict';

    function PatientHomeController($scope, $rootScope, $state, $stateParams, $timeout, $interval, Service, UtilityService, SocketService, $translatePartialLoader) {

        $translatePartialLoader.addPart('patient');

        $scope.pastApppointmentList = [];
        $scope.upcomingApppointmentList = [];
        $scope.pastPage = 1;
        $scope.upcomingPage = 1;
        $scope.reviewFormObj = {review: '', rating: 0, doctor_id: ''};
        $scope.reviewForm = angular.copy($scope.reviewFormObj);
        $scope.max = 5;
        $scope.currentDateTime = UtilityService.currentDateTime();
        $scope.isReadonly = false;
        $scope.appointmentId = '';
        $scope.doctorId = '';
        $scope.enterAppntmntBtnArr = [];
        $scope.checkAppointmentArray = [];
        $scope.timezone = UtilityService.currentTimezone();
        $scope.upcTabClass = false;
        $scope.paTabClass = false;
        $scope.enterAppEnabled = false;
        $scope.hoveringOver = function (value) {
            $scope.overStar = value;
            $scope.percent = 100 * (value / $scope.max);
        };

        $scope.isReviewShow = false;
        $scope.requestEnableAppnt = [];
        $scope.prortc = SocketService.prortc();

        /**
         * @var $scope.appointmentNote, $scope.appointmentReason show urgent care appointment notes and reason in popup
         */
        $scope.appointmentNote = '';
        $scope.appointmentReason = '';

        /*
         * Past Appointments List
         */
        $scope.getPastAppointments = function (isClick) {

            if (isClick) {
                $scope.paTabClass = true;
                $scope.pastPage = 1;
                $scope.pastApppointmentList = [];
                $scope.showPastListPagination = false;
            }

            var date = UtilityService.currentDateTime();
            $scope.pastListLoader = true;
            $scope.pastLoadMoreBtn = true;
            Service.httpGet('/patient/past-appointments', {page: $scope.pastPage, date: date, expand: 'doctor,speciality,clinic,doctorreviews,patient,cart', timezone: $scope.timezone}, function (response) {
                if (response.success) {
                    $scope.pastListLoader = false;
                    $scope.paTabClass = false;
                    $scope.pastPagination = UtilityService.pagination(response.data._meta);
                    angular.forEach(response.data.items, function (data) {
                        if (data.doctor.user != undefined) {
                            data.doctor.user.age = UtilityService.calculateAge(data.doctor.user.date_of_birth);
                        }
                        $scope.pastApppointmentList.push(data);
                    });
                    $scope.checkRatingIsAvailable(response.data.items);
                    // $scope.pastPage++;
                    //$scope.showPastListPagination = ($scope.pagination.totalItems === $scope.pastApppointmentList.length) ? false : true;
                    $scope.showPastListPagination = ($scope.pastPage === response.data._meta.pageCount) ? false : true;
                    $scope.pastPage++;
                    $scope.pastListNoRecordFound = (response.data.items.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.pastLoadMoreBtn = false;
                $scope.pastListLoader = false;
            }, function (error, status) {
                $scope.pastListLoader = false;
                console.log("login error", error);
                console.log("new login status", status);
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };


        /*
         * LoadMore Past list
         */
        $scope.loadMorePastList = function () {
            $scope.pastLoadMoreBtn = true;
            $scope.getPastAppointments(false);
        };

        /*
         * Upcoming Appointments List
         */
        $scope.getUpcomingAppointments = function (isClick) {
            console.log("clinic", isClick);
            if (isClick) {
                $scope.upcTabClass = true;
                $scope.upcomingPage = 1;
                $scope.upcomingApppointmentList = [];
                $scope.showUpcomingListPagination = false;
                $scope.upcomingListNoRecordFound = false;
            }
            var date = UtilityService.currentDateTime();
            $scope.upcomingListLoader = true;
            $scope.upcomingLoadMoreBtn = true;
            Service.httpGet('/patient/upcoming-appointments', {page: $scope.upcomingPage, date: date, expand: 'doctor,speciality,clinic,doctorreviews,cart,patient', timezone: $scope.timezone}, function (response) {
                if (response.success) {
                    $scope.upcTabClass = false;
                    $scope.upcomingPagination = UtilityService.pagination(response.data._meta);
                    if (isClick) {
                        $scope.upcomingApppointmentList = [];
                    }
                    angular.forEach(response.data.items, function (data) {
                        if (data.doctor.length > 0) {
                            data.doctor.user.age = UtilityService.calculateAge(data.doctor.user.date_of_birth);
                        }
                        $scope.upcomingApppointmentList.push(data);
                    });

                    clearInterval($scope.checkInterval);
                    $scope.checkAppointmentTimeBase($scope.upcomingApppointmentList);
                    // $scope.checkAppointmentArray = response.data.items;
                    //$scope.showUpcomingListPagination = ($scope.pagination.totalItems === $scope.upcomingApppointmentList.length) ? false : true;
                    $scope.showUpcomingListPagination = ($scope.upcomingPage === response.data._meta.pageCount) ? false : true;
                    //$scope.showUpcomingListPagination = ($scope.upcomingPage === response.data._meta.pageCount) ? true : false;
                    $scope.upcomingPage++;
                    $scope.upcomingListNoRecordFound = (response.data.items.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.upcomingLoadMoreBtn = false;
                $scope.upcomingListLoader = false;
            }, function (error) {
                $scope.upcomingListLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        $scope.getUpcomingAppointments();

        $scope.checkRatingIsAvailable = function (data) {
            var clinicId = '';
            if ($rootScope.userRole === 'patient') {
                clinicId = $rootScope.user.patients[0].clinic_id.id;
            } else if ($rootScope.userRole === 'nurse') {
                clinicId = $rootScope.user.nurse.clinic_id;
            }
            var dataArray = data.filter(function (data) {
                var array = [];
                angular.forEach(data.clinic, function (element) {
                    array.push(element);
                });
                angular.forEach(array, function (clinicData) {
                    if (clinicData.clinic_id.id === clinicId) {
                        if (clinicData.clinic_id.is_reviewed === 0) {
                            $timeout(function () {
                                UtilityService.angularElementByID('isDrReviewId_' + data.id).removeClass('ng-hide');
                            }, 3000);
                        }
                        if (clinicData.clinic_id.is_reviewed === 0) {
                            $scope.isReviewShow = true;
                            $timeout(function () {
                                UtilityService.angularElementByID('isDrReviewShowId_' + data.id).removeClass('ng-hide');
                                UtilityService.angularElementByID('isDrReviewId_' + data.id).removeClass('ng-hide');
                            }, 3000);

                        } else {
                            $scope.isReviewShow = false;
                        }
                    } else {
                        $scope.isReviewShow = false;
                    }
                });
            });
        };
        /*
         * setinterval function call every 1 minute to check if start time is after 15 minute or not 
         * if yes then enter appointment button will appear for patient otherwise it will disabled 
         */
        $scope.checkAppointmentTime = function (data) {

            var dataArr = data.filter(function (data) {
                //open commented code if appointment button want to enable 2 hours extra from end time
//                  if(UtilityService.convertDateToObject(data.start_time) < UtilityService.currentDateObject()){
//                    var diff = Math.abs(UtilityService.convertDateToObject(data.end_time) - UtilityService.currentDateObject());
//                    var minutes = Math.floor((diff / 1000) / 60);
//                    return minutes >= 0 && minutes <= 120;
//                  }else{
                var diff = Math.abs(UtilityService.convertDateToObject(data.start_time) - UtilityService.currentDateObject());
                var minutes = Math.floor((diff / 1000) / 60);
                return minutes >= 0 && minutes <= 15;
//                  }
            });
            angular.forEach(dataArr, function (data) {
                if ((data.status === 'accept' || data.status === 'entered') && data.mode != 'clinic') {
                    /**
                     * $scope.requestEnableAppnt is array to store appntmnt id
                     * condition will check if appointment id is exiest in array 
                     * if not then send request for notification 
                     */
                    if ($scope.requestEnableAppnt.indexOf(data.id) == -1) {
//                            Service.httpPost('/notification/enable-enter-appointment', data, function (response) {
//                                if (response.success) {
//                                    //$scope.prortc.sendNotification($rootScope.user.id,data.patient_id, '', 'enter_appointment');
//                                    $scope.requestEnableAppnt.push(data.id);
//                                }
//
//                            }, function (error) {
//                                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
//                            });
                        if (data.mode !== 'phone') {
                            UtilityService.angularElementByID('enter_button_' + data.id).removeClass('link-disable');
                            UtilityService.angularElementByID('enter_button_' + data.id).text('Enter Appointment');
                        }
                    }
                }
                ;

            });
            // This filter will check is current date time is between start date and end date 
            var enabledArr = data.filter(function (data) {
                if ((data.status === 'accept' || data.status === 'entered') && data.mode != 'clinic') {
                    if (UtilityService.currentDateObject() >= UtilityService.convertDateToObject(data.start_time) && UtilityService.currentDateObject() <= UtilityService.convertDateToObject(data.end_time)) {
                        return true;
                    } else {
                        UtilityService.angularElementByID('enter_button_' + data.id).addClass('link-disable');
//                            UtilityService.angularElementByID('enter_button_' + data.id).text('Enter Appointment');
                        return false;
                    }
                }
            });
            angular.forEach(enabledArr, function (mydata) {
                if (mydata.mode !== 'phone') {
                    UtilityService.angularElementByID('enter_button_' + mydata.id).removeClass('link-disable');
                    UtilityService.angularElementByID('enter_button_' + mydata.id).text('Enter Appointment');
                }
            });

        };


        /*
         * LoadMore Past list
         */
        $scope.loadMoreUpcomingList = function () {
            $scope.upcomingLoadMoreBtn = true;
            $scope.getUpcomingAppointments(false);
        };

        /*
         *  Convert array to string
         */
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

        /*
         *  Convert array to string
         */
        $scope.getClinicName = function (data) {
            var clinicName = '';
            if (data) {
                data.forEach(function (val) {
                    var clinic_name = (val.clinic_id) ? val.clinic_id.clinic_name : '';
                    clinicName += clinic_name + ', ';
                });
                return clinicName.replace(/,\s*$/, "");
            }
        };

        /*
         *Convert date to appointment date formate
         */
        $scope.appointmentDate = function (date) {
            if (date) {
                return UtilityService.showAppointmentDateTime(date);
            }
        };

        /*
         *  Review Form
         */
        $scope.showReviewForm = function (doctor_id) {
            // $scope.ratingForm.$setPristine();
            //$scope.ratingForm.$setUntouched();  
            $scope.doctorId = doctor_id;
            UtilityService.angularElementByID("review-modal").modal('show');
        };

        /*
         * Submit Review
         */
        $scope.submitReview = function () {
            if ($scope.ratingForm.$valid) {
                $scope.reviewBtn = true;
                $scope.reviewForm.doctor_id = $scope.doctorId;
                Service.httpPost('/patient/review', $scope.reviewForm, function (response) {
                    if (response.success) {
                        UtilityService.showToast('success', Message.getSuccessMessage('submit_review'));
                    } else {
                        UtilityService.showToast('error', ((response.errors) ? response.errors.message : Message.getErrorMessage('api_error')));
                    }
                    $scope.resetReviewForm();
                    $scope.reviewBtn = false;
                }, function (error) {
                    $scope.reviewBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };

        /*
         * Reset Review Form
         */
        $scope.resetReviewForm = function () {
            $scope.reviewForm = angular.copy($scope.reviewFormObj);
            $scope.ratingField = '';
            UtilityService.angularElementByID("review-modal").modal('hide');
            $scope.ratingForm.$setPristine();
            $scope.ratingForm.$setUntouched();

        };
        $scope.closeForm = function () {
            $scope.reviewForm = angular.copy($scope.reviewFormObj);
            $scope.ratingField = '';
            $scope.ratingForm.$setPristine();
            $scope.ratingForm.$setUntouched();
        }

        /*
         * Change Appointment Status
         */
        $scope.openCancelPopup = function (appObject) {
            var difference = Math.abs(UtilityService.convertDateToObject(appObject.utc_start_time) - UtilityService.convertDateToObject(UtilityService.currentUtcTime()));
            var minutes = Math.floor((difference / 1000) / 60);
            var hrs = Math.floor(minutes / 60);
            if (appObject.booking_type == 'cart' && appObject.entered_by) {
                if ($rootScope.user.user_role !== appObject.entered_by) {
                    UtilityService.showToast('error', Message.getErrorMessage('not_cancel_appointment'));
                    return false;
                }
            }
            if (appObject.status !== 'pending') {
                if (hrs >= 24) {
                    $scope.appointmentId = appObject.id;
                    UtilityService.angularElementByID("confirmation").modal('show');
                    return true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('not_cancel_appointment'));
                    return false;
                }
            } else {
                $scope.appointmentId = appObject.id;
                UtilityService.angularElementByID("confirmation").modal('show');
                return true;
            }
        };
//        /*
//         * Change Appointment Status 
//         */
        $scope.openReshedulePopup = function (appObject) {
            var difference = Math.abs(UtilityService.convertDateToObject(appObject.utc_start_time) - UtilityService.convertDateToObject(UtilityService.currentUtcTime()));
            var minutes = Math.floor((difference / 1000) / 60);
            var hrs = Math.floor(minutes / 60);

            if (appObject.status !== 'pending') {
                if (hrs >= 24) {
                    $scope.appointmentId = appObject.id;
                    $scope.doctorId = appObject.doctor_id;
                    UtilityService.angularElementByID("rescheduleAppoinmentModal").modal('show');
                    return true;
                } else {
                    UtilityService.showToast('error', 'You can not reschedule your appointment');
                    return false;
                }
            } else {
                $scope.appointmentId = appObject.id;
                $scope.doctorId = appObject.doctor_id;
                UtilityService.angularElementByID("rescheduleAppoinmentModal").modal('show');
                return true;
            }
        };
 /*
         * Change Appointment Status
         */
//        $scope.openCancelPopup = function (id, createdDate) {
//            var difference = Math.abs(UtilityService.convertDateToObject(createdDate) - UtilityService.currentDateObject());
//            var minutes = Math.floor((difference / 1000) / 60);
//            var hrs = Math.floor(minutes / 60);
//            if (hrs <= 24) {
//                $scope.appointmentId = id;
//                UtilityService.angularElementByID("confirmation").modal('show');
//            }
//            else {
//                UtilityService.showToast('error',  Message.getErrorMessage('not_cancel_appointment'));
//                return false;
//            }
//        };
//        /*
//         * Change Appointment Status 
//         */
//        $scope.openReshedulePopup = function (appointmentId, doctorId, createdDate) {            
//            var difference = Math.abs(UtilityService.convertDateToObject(createdDate) - UtilityService.currentDateObject());
//            var minutes = Math.floor((difference / 1000) / 60);
//            var hrs = Math.floor(minutes / 60);
//            if (hrs <= 24) {
//                $scope.appointmentId = appointmentId;
//                $scope.doctorId = doctorId;
//                UtilityService.angularElementByID("rescheduleAppoinmentModal").modal('show');
//            }
//            else {
//                UtilityService.showToast('error', 'You can not reschedule your appointment');
//                return false;
//            }
//        };

        /*
         * Change Appointment Status
         */
        $scope.changeStatus = function (status) {
            $scope.cancelBtn = true;
            $scope.upcomingListLoader = true;
            $scope.upcomingLoadMoreBtn = false;
            $scope.showUpcomingListPagination = false;
            Service.httpGet('/appointment/status-update', {appointment_id: $scope.appointmentId, status: status}, function (response) {
                if (response.success) {


                    UtilityService.angularElementByID("confirmation").modal('hide');
                    UtilityService.showToast('success', Message.getSuccessMessage('appointment_canceled'));
                    if(response.data.clinic_user_id){
                        $scope.prortc.sendNotification($rootScope.user.id, response.data.clinic_user_id, {appointment_id: $scope.appointmentId}, 'cancel_appointment');
                    }
                    if(response.data.doctor_user_id){   
                        $scope.prortc.sendNotification($rootScope.user.id, response.data.doctor_user_id, {appointment_id: $scope.appointmentId}, 'cancel_appointment');
                    }
                    if(response.data.patient_user_id && $rootScope.userRole == 'nurse') {
                        console.log(response.data)   
                        $scope.prortc.sendNotification($rootScope.user.id, response.data.patient_user_id, {appointment_id: $scope.appointmentId}, 'cancel_appointment');
                    }
                    $scope.getUpcomingAppointments(true);


                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.cancelBtn = false;
            }, function (error) {
                $scope.cancelBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.resheduleAppointment = function () {
            clearInterval($scope.checkInterval);
            if ($rootScope.userRole === 'patient') {
                $state.go('patient.bookAppointmentReshedule', {id: $scope.doctorId, appointment_id: $scope.appointmentId})
            } else if ($rootScope.userRole === 'nurse') {
                $state.go('nurse.bookAppointmentReshedule', {id: $scope.doctorId, appointment_id: $scope.appointmentId})
            }

            /*Service.httpGet('/appointment/status-update', {appointment_id: $scope.appointmentId, status: 'cancelled'}, function (response) {
             if (response.success) {
             $scope.prortc.sendNotification($rootScope.user.id, response.data.clinic_user_id, '', 'cancel_appointment');
             $scope.prortc.sendNotification($rootScope.user.id, response.data.doctor_user_id, '', 'cancel_appointment');
             $state.go('patient.bookAppointment', {id: $scope.doctorId});
             } else {
             UtilityService.showToast('error', Message.getErrorMessage('api_error'));
             }
             $scope.cancelBtn = false;
             }, function (error) {
             $scope.cancelBtn = false;
             UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
             });*/
        };

        $scope.showDischargeInfo = function (appointment_id) {
            $scope.noRecordFound = false;
            Service.httpGet('/appointment/discharge-file-info', {appointment_id: appointment_id}, function (response) {
                if (response.success) {
                    $scope.dischargeSummaryDetail = response.data.items;
                    $scope.noRecordFound = (response.data.items.length) ? false : true;
                    $('#discharge-modal').modal('show');
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }


        $scope.$on('acceptappointment', function (event , data) {
            if($rootScope.user.user_role === 'nurse'){
                if(data.to == $rootScope.user.nurse.clinic_user_id){
                    $scope.getUpcomingAppointments(true);
                }
            }else{
                $scope.getUpcomingAppointments(true);
            }
        });

        $scope.$on('bookappointment', function (event , data) {
            if($rootScope.user.user_role === 'nurse'){
                if(data.to == $rootScope.user.nurse.clinic_user_id){
                    $scope.getUpcomingAppointments(true);
                }
            }else{
                $scope.getUpcomingAppointments(true);
            }
        });

        $scope.$on('cancel_appointment', function (event , data) {
            if($rootScope.user.user_role === 'nurse'){
                if(data.to == $rootScope.user.nurse.clinic_user_id){
                    $scope.getUpcomingAppointments(true);
                }
            }
        });

        $scope.$on('cart_book_appointment', function (event , data) {
            if($rootScope.user.user_role === 'nurse'){
                if(data.data.clinic_id == $rootScope.user.nurse.clinic_id){
                    $scope.getUpcomingAppointments(true);
                }
            }
        });




//        $scope.pateintPriviliges = function () {
//            Service.httpGet('/patient/get-patient-priviliges', {}, function (response) {
//                if (response.success) {
//                    $scope.priviliges = response.data;
//                } else {
//                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
//                }
//            }, function (error) {
//                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
//            });
//        };
        //$scope.pateintPriviliges();

        $scope.download = function (data) {
            var link = document.createElement('a');
            link.href = data.file_path;
            link.download = data.original_name;
            link.dispatchEvent(new MouseEvent('click')); 
        }

        /*
         * Change Appointment Status
         */
        $scope.openNotePopup = function (appData) {
            $scope.appointmentNote = (appData.cart_note) ? appData.cart_note : '';
            $scope.appointmentReason = (appData.reason_of_visit) ? appData.reason_of_visit : '';
            UtilityService.angularElementByID("noteModal").modal('show');
        };

    }

    angular.module('careclixApp.Patient').controller('PatientHomeController', ['$scope', '$rootScope', '$state', '$stateParams', '$interval', '$timeout', 'Service', 'UtilityService', 'SocketService', '$translatePartialLoader', PatientHomeController]);
}());