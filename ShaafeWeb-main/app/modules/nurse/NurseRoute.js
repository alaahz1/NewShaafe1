/**
 * Created by hp on 2/4/2016.
 */
(function () {
    'use strict';
    function nurseRoute($stateProvider, $urlRouterProvider) {
        $stateProvider.state('nurse.home', {
            url: '/home',
            views: {
                'contents@': {
                    templateUrl: 'modules/nurse/views/home.html',
                    controller: 'NurseHomeController'
                }
            }
        }).state('nurse.viewCart', {
            url: '/view-cart/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/view-cart.html',
                    controller: 'CartController'
                }
            }
        }).state('nurse.patientList', {
            url: '/patient-list',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/patient-list.html',
                    controller: 'PatientController'
                }
            }
        }).state('nurse.cartList', {
            url: '/cart-list/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/booking-cart-list.html',
                    controller: 'CartController'
                }
            }
        }).state('nurse.bookCartAppointment', {
            url: '/book-cart-appointment/:id/:patient',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/book-appointment.html',
                    controller:'CartBookAppointmentController'
                }
            }
        }).state('nurse.doctorListing', {
            url: '/doctor-list/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/nurse/views/doctor-list.html',
                    controller: 'PatientAppointmentController'
                }
            }
        }).state('nurse.bookAppointment',{
            url: '/book-appointment/{id:int}/:patient',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/book-appointment.html',
                    controller: 'PatientAppointmentController'
                }
            }
        }).state('nurse.appointment', {
            url: '/appointment',
            views: {
                'contents@': {
                    templateUrl: 'modules/nurse/views/appointment.html',
                    controller: 'PatientHomeController'
                }
            }
        }).state('nurse.bookAppointmentReshedule',{
            url: '/book-appointment/{id:int}/reshedule/{appointment_id:int}',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/book-appointment.html',
                    controller: 'PatientAppointmentController'
                }
            }
        })
        ;
    }
    angular.module('careclixApp.Nurse').config(['$stateProvider', '$urlRouterProvider', nurseRoute]);
})();