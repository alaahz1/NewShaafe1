/**
 * Created by hp on 2/4/2016.
 */
(function () {
    'use strict';
    function cartRoute($stateProvider, $urlRouterProvider) {
        $stateProvider.state('cart.home', {
            url: '/home',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/home.html',
                    controller: 'CartHomeController'
                }
            }
        }).state('cart.viewallCart', {
            url: '/cartlist',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/viewall-cart.html',
                    
                }
            }
        }).state('cart.myAppointment', {
            url: '/my-appointment',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/my-appointment.html',
                    
                }
            }
        }).state('cart.allCartList', {
            url: '/cart-list',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/booking-cart-list.html',
                    
                }
            }
        }).state('cart.bookAppointment', {
            url: '/book-appointment',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/book-appointment.html',
                    controller:'CartBookAppointmentController'
                }
            }
        }).state('cart.bookAppointment2', {
            url: '/book-appointment-second-step',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/book-appointment-second-step.html',
                    controller:'CartBookAppointmentController'
                }
            }
        }).state('cart.bookAppointment3', {
            url: '/book-appointment-third-step',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/book-appointment-third-step.html',
                    controller:'CartBookAppointmentController'
                }
            }
        }).state('cart.bookAppointment4', {
            url: '/book-appointment-forth-step',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/book-appointment-four-step.html',
                    controller:'CartBookAppointmentController'
                }
            }
        });
    }
    angular.module('careclixApp.Cart').config(['$stateProvider', '$urlRouterProvider', cartRoute]);
})();