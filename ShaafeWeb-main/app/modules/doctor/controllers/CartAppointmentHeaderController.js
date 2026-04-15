!(function () {
    'use strict';

    /**
     * - this controller is used to list out doctor's cart appointment
     * - at header only 
     * - do not use for state change operation 
     */
    function CartAppointmentHeaderController($scope, $rootScope, $state, $timeout, Service, UtilityService, UtilityFactory) {
        /**
         * @var 
         */
        $scope.timezone = UtilityService.currentTimezone();
        $scope.currentDateTime = UtilityService.currentDateTime();
        /**
         * @var 
         */
        $scope.cartApmtPage = 1;
        $scope.loadingCartApmt = false;
        $scope.totalCartApmtPage = 0;
        $rootScope.totalCartAppointmentCount = 0;
        $scope.cartAppointment = [];
        $scope.noRecordFound = false;
        $scope.showLoadMoreBtn = false;

        /**
         * @descA get doctor's cart appointment list
         */
        $scope.getDoctorCartApmt = function ($event, callback) {
            if (!$event || $event == undefined) {
                $scope.cartApmtPage = 1;
                $scope.cartAppointment = [];
                $scope.totalCartApmtPage = 0;
                $rootScope.totalCartAppointmentCount = 0;
            } else {
                $scope.cartApmtPage++;
            }

            var param = {
                page: $scope.cartApmtPage,
                page_size: 10,
                date : UtilityService.currentDateTime()
            }
            $scope.loadingCartApmt = true;
            Service.httpGet('/cart-appointment/get-doctor-cart-apmt', param, function (response) {
                if (response.success) {
                    if (response.data.items.length > 0) {
                        if (!$event || $event == undefined) {
                            $scope.cartApmtPage = 1;
                            $scope.cartAppointment = [];
                            $scope.totalCartApmtPage = 0;
                            $rootScope.totalCartAppointmentCount = 0;
                        }
                        $scope.cartAppointment = $scope.cartAppointment.concat(response.data.items);
                        $scope.totalCartApmtPage = response.data._meta.pageCount;
                        $scope.cartAppointment.forEach(function (val) {
                            if ($rootScope.user.user_role === "doctor") {
                                if ($rootScope.user.doctors[0].is_online === 1) {
                                    if (val.status === 'pending') {
                                        if (parseInt($rootScope.totalCartAppointmentCount) < 10) {
                                            $rootScope.totalCartAppointmentCount++;
                                        }

                                    }
                                }
                            } else if ($rootScope.user.user_role === "clinic_admin" || $rootScope.user.user_role === "clinic" || $rootScope.user.user_role === "scheduler") {
                                if (val.status === 'pending') {
                                    if (parseInt($rootScope.totalCartAppointmentCount) < 10) {
                                        $rootScope.totalCartAppointmentCount++;
                                    }
                                }
                            }
                        });
//                        $rootScope.totalCartAppointmentCount = response.data._meta.totalCount;
                        $scope.showLoadMoreBtn = ($scope.cartApmtPage === response.data._meta.pageCount) ? false : true;
                    } else {
                        $rootScope.totalCartAppointmentCount = 0;
                    }
                    $scope.noRecordFound = (response.data.items.length > 0) ? false : true;


                    if (callback) {
                        callback();
                    }

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.loadingCartApmt = false;

            }, function (error) {
                UtilityService.showToast('error', error);
            });
        }

        $scope.acceptCartRequest = function (appointment_id, appCode) {
            var params = {
                appointment_id: appointment_id,
                timezone: $scope.timezone,
                date: UtilityService.currentDateTime()
            }
            Service.httpPost('/cart-appointment/accept-cart-request', params, function (response) {
                var cartAppointment = response.data;
                if (response.success) {
                    Service.httpGet('/appointment/status-update', {appointment_id: appointment_id, status: 'admit'}, function (response) {
                        if (response.success) {
                            $scope.prortc.sendNotification($rootScope.user.id, response.data.clinic_user_id, '', 'accept_appointment');
                            $scope.prortc.sendNotification($rootScope.user.id, response.data.patient_user_id, '', 'accept_appointment');


                            var tmpParams = {appointment_id: cartAppointment.id, cart_id: cartAppointment.cart_id, clinic_id: cartAppointment.clinic_id};
                            console.log(tmpParams);
                            $scope.prortc.sendNotification($rootScope.user.id, '', tmpParams, 'cart_accepted_by_another_doctor');

                            $state.go('calling', {id: appCode});
                        }
                        $scope.getDoctorCartApmt();
                    }, function (error) {
                    });
                    $timeout(function () {
                        $scope.prortc.admit($rootScope.user.id, appointment_id, appCode);
                    }, 200);


                } else {
                    if (response.errors[0].message[0].message) {
                        UtilityService.showToast('error', response.errors[0].message[0].message);
                    } else {
                        UtilityService.showToast('error', getErrorMessage('api_error'));
                    }
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.$on('reset-cart-header', function (event) {
            $scope.getDoctorCartApmt();
        });
        $scope.getDoctorCartApmt();


    }
    angular.module('careclixApp.Doctor').controller('CartAppointmentHeaderController', ['$scope', '$rootScope', '$state', '$timeout', 'Service', 'UtilityService', 'UtilityFactory', CartAppointmentHeaderController]);
}());