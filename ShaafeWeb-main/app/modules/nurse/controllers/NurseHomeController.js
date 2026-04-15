!(function () {
    'use strict';

    function NurseHomeController($scope, $rootScope, $state, $stateParams, $timeout, $filter, AdminService, Service, UtilityService, UtilityFactory, $translatePartialLoader) {

        $translatePartialLoader.addPart('nurse');
        $scope.cartList = [];
        $scope.upcomingApppointmentList = [];
        $scope.page = 1;
        $scope.upcomingPage = 1;
        $scope.cartUpcomingPage = 1;
        $scope.cartUpcomingApppointmentList = [];
        $scope.timezone = UtilityService.currentTimezone();

        /**
         * @descH Get list of all cart  
         * @param {type} page
         * @returns cart list
         */
        $scope.allCarts = function (isSelect, sortby) {

            $scope.searchBtn = true;
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            if (isSelect) {
                $scope.page = 1;
                $scope.cartList = [];
            }
            $scope.searchObj = {
                page: $scope.currentPage,
                search: $scope.searchCartName,
                clinic_id: $rootScope.user.nurse.clinic_id,
                page_size: 9,
                expand: 'total_doctor',
            };
            if ($scope.sort_by != '') {
                $scope.searchObj.sort_by = $scope.sort_by;
            }
            if ($state.current.name == 'patient.home') {
                $scope.searchObj.favourite = true;
            }

            Service.httpGet('/cart', $scope.searchObj, function (response) {
                if (response.success) {
                    $scope.searchBtn = false;
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    angular.forEach(response.data.items, function (doctor) {
                        $scope.cartList.push(doctor);
                    });
                    //$scope.page++;
                    //                    $scope.showLoadMoreBtn = ($scope.pagination.totalItems === $scope.doctorList.length) ? false : true;
//                      $scope.checkRatingIsAvailable(response.data.items);
                    $scope.showLoadMoreBtn = ($scope.page === response.data._meta.pageCount) ? false : true;
                    $scope.noRecordFound = ($scope.cartList.length) ? false : true;
                    $scope.docLength = $scope.cartList.length;
                } else {
                    $scope.searchBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }

                $scope.listLoader = false;
                $scope.loadMoreBtn = false;
                $scope.searchBtn = false;
            }, function (error) {
                $scope.listLoader = false;
                $scope.loadMoreBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * LoadMore Doctors
         */
        $scope.loadMoreCart = function (page) {
            $scope.loadMoreBtn = true;
            $scope.page = page;
            $scope.allCarts();
        };

        if ($state.current.name === 'nurse.home') {
//            $scope.allCarts();
        }

        $scope.getUpcomingAppointments = function (isClick) {
            if (isClick) {
                $scope.upcomingPage = 1;
                $scope.upcomingApppointmentList = [];
                $scope.showUpcomingListPagination = false;
                $scope.upcomingListNoRecordFound = false;
            }
            var date = UtilityService.currentDateTime();
            $scope.upcomingListLoader = true;
            $scope.upcomingLoadMoreBtn = true;
            Service.httpGet('/patient/upcoming-appointments', {page: $scope.upcomingPage, date: date, expand: 'doctor,speciality,clinic,doctorreviews,patient,cart', timezone: $scope.timezone}, function (response) {
                if (response.success) {
                    $scope.upcTabClass = false;
                    $scope.upcomingPagination = (response.data.items.length > 3) ? true : false;

                    var i = 0;// we olny need to show the latest three upcoming appointment of the patient 
                    angular.forEach(response.data.items, function (data) {
                        if (data.doctor.length > 0) {
                            data.doctor.user.age = UtilityService.calculateAge(data.doctor.user.date_of_birth);
                        }

                        if (i < 3) {
                            $scope.upcomingApppointmentList.push(data);
                            i++;
                        }

                    });
//                    clearInterval($scope.checkInterval);
//                    $scope.checkAppointmentTimeBase($scope.upcomingApppointmentList);

                    $scope.showUpcomingListPagination = ($scope.upcomingPage === response.data._meta.pageCount) ? false : true;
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
        $scope.$on('acceptappointment', function (e) {
            console.log('acceptappointment');
            $scope.getUpcomingAppointments(true);
        });
        
         /*
         * Change Appointment Status
         */
        $scope.openCancelPopup = function (id, createdDate) {
            

            var difference = Math.abs(UtilityService.convertDateToObject(createdDate) - UtilityService.currentDateObject());
            var minutes = Math.floor((difference / 1000) / 60);
            var hrs = Math.floor(minutes / 60);
            if (hrs <= 24) {
                $scope.appointmentId = id;
                UtilityService.angularElementByID("confirmation").modal('show');
            }
            else {
                UtilityService.showToast('error', 'You can not cancel your appointment');
                return false;
            }
        };
        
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
                    $scope.prortc.sendNotification(response.data.patient_user_id, response.data.clinic_user_id, '', 'cancel_appointment');
                    $scope.prortc.sendNotification(response.data.patient_user_id, response.data.doctor_user_id, '', 'cancel_appointment');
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
        
        /*
         * Change Appointment Status 
         */
        $scope.openReshedulePopup = function (appointmentId, doctorId, createdDate) {
            var difference = Math.abs(UtilityService.convertDateToObject(createdDate) - UtilityService.currentDateObject());
            var minutes = Math.floor((difference / 1000) / 60);
            var hrs = Math.floor(minutes / 60);
            if (hrs <= 24) {
                $scope.appointmentId = appointmentId;
                $scope.doctorId = doctorId;
                UtilityService.angularElementByID("rescheduleAppoinmentModal").modal('show');
            }
            else {
                UtilityService.showToast('error', 'You can not reschedule your appointment');
                return false;
            }
        };
        
        $scope.resheduleAppointment = function () {
            clearInterval($scope.checkInterval);
            $state.go('nurse.bookAppointmentReshedule', {id: $scope.doctorId, appointment_id: $scope.appointmentId})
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

    }
    angular.module('careclixApp.Nurse').controller('NurseHomeController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory', '$translatePartialLoader', NurseHomeController])

}());