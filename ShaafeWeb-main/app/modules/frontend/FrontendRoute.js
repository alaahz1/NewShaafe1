/**
 * Created by hp on 2/4/2016.
 */
(function () {
    'use strict';
    function FrontendRoute($stateProvider, $urlRouterProvider) {
       $stateProvider.state('frontend.business', {
            url: 'business',
            views: {
                'contents@': {
                    templateUrl: 'modules/frontend/views/business.html',
                    controller: 'FrontendController'
                }
            }
        })
       .state('frontend.patients', {
            url: 'patients',
            views: {
                'contents@': {
                    templateUrl: 'modules/frontend/views/patient.html',
                    controller: 'FrontendController'
                }
            }
        })
       .state('frontend.providers', {
            url: 'providers',
            views: {
                'contents@': {
                    templateUrl: 'modules/frontend/views/providers.html',
                    controller: 'FrontendController'
                }
            }
        })
       .state('frontend.aboutUs', {
            url: 'about-us',
            views: {
                'contents@': {
                    templateUrl: 'modules/frontend/views/about-us.html',
                    controller: 'FrontendController'
                }
            }
        })
       .state('frontend.shaafeClinic', {
            url: 'shaafe-clinic',
            views: {
                'contents@': {
                    templateUrl: 'modules/frontend/views/shaafe-clinic-doctors.html',
                    controller: 'HomeClinicController'
                }
            }
        })
       .state('frontend.urgentCare', {
            url: 'urgent-care',
            views: {
                'contents@': {
                    templateUrl: 'modules/frontend/views/urgent-care.html',
                    controller: 'HomeClinicController'
                }
            }
        })
       .state('frontend.americanClinic', {
            url: 'american-clinic',  
            views: {
                'contents@': {
                    templateUrl: 'modules/frontend/views/american-clinic-doctors.html',
                    controller: 'HomeClinicController'
                }
            }
        })
       .state('frontend.doctorProfile', {
            url: 'doctor-profile/{id:int}/{clinic:string}',
            views: {
                'contents@': {
                    templateUrl: 'modules/frontend/views/doctor-profile.html',
                    controller: 'DoctorProfileController'
                }
            }
        });
    }

    angular.module('careclixApp.Frontend').config(['$stateProvider', '$urlRouterProvider', FrontendRoute]);

})();
