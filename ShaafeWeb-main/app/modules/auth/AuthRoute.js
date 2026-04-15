/**
 * Created by hp on 2/4/2016.
 */
(function() {
    'use strict';
    function authRoute($stateProvider, $urlRouterProvider) {
        $stateProvider.state('auth.login', {
            url: 'login',
            views: {
                'contents@': {
                    templateUrl: 'modules/auth/views/login.html',
                    controller: 'AuthController',
                }
            },
            data: {
                isAuthenticate: false
            }
        }).state('auth.adminLogin', {
            url: 'admin',
            views: {
                'contents@': {
                    templateUrl: 'modules/auth/views/login.html',
                    controller: 'AuthController'
                }
            },
            data: {
                isAuthenticate: false
            }
        }).state('auth.privacy-policy', {
            url: 'privacy-policy',
            views: {
                'contents@': {
                    templateUrl: 'modules/common/views/privacy-policy.html',
                    controller: 'FrontendController'  
                }
            },
            data: {
                isAuthenticate: false
            }
        }).state('auth.faq', {
            url: 'faq',
            views: {
                'contents@': {
                    templateUrl: 'modules/common/views/faq.html',
                    controller: 'FrontendController'
                }
            },
            data: {
                isAuthenticate: false
            }
        }).state('auth.terms-and-conditions', {
            url: 'terms-and-conditions',
            views: {
                'contents@': {
                    templateUrl: 'modules/common/views/terms-and-condition.html',
                    controller: 'FrontendController'
                }
            },
            data: {
                isAuthenticate: false
            }
        }).state('auth.forgotPassword', {
            url: 'forgot-password',
            views: {
                'contents@': {
                    controller: 'AuthController',
                    templateUrl: 'modules/auth/views/forgot-password.html'
                }
            },
            data: {
                isAuthenticate: false
            }
        }).state('auth.resetPassword', {
            url: 'reset-password/:token',
            views: {
                'contents@': {
                    templateUrl: 'modules/auth/views/reset-password.html',
                    controller: 'AuthController',
                }
            },
            data: {
                isAuthenticate: false
            }
        }).state('auth.patientSignup', {
            url: 'signup',
            views: {
                'contents@': {
                    templateUrl: 'modules/auth/views/patient-signup.html',
                    controller: 'AuthController',
                }
            },
            data: {
                isAuthenticate: false
            }
        }).state('auth.doctorSignup', {
            url: 'doctor-signup',
            views: {
                'contents@': {
                    templateUrl: 'modules/auth/views/doctor-signup.html',
                    controller: 'FrontendController',
                }
            },
            data: {
                isAuthenticate: false
            }
        }).state('admin.pageNotFound1', {
            url: 'page-not-found',
            views: {
                'contents@': {
                    templateUrl: 'modules/common/views/404.html'
                }
            }
        });
    }

    angular.module('careclixApp.Auth').config(['$stateProvider', '$urlRouterProvider', authRoute]);

})();
