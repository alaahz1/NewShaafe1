/**
 * Created by hp on 2/4/2016.
 */
(function () {
    'use strict';
    function PatientRoute($stateProvider, $urlRouterProvider) {
        $stateProvider.state('patient.appointment', {
            url: '/appointment',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/appointment.html',
                    controller: 'PatientHomeController'
                }
            }
        }).state('patient.message', {
            url: '/patient-message',
            views: {
                'contents@': {
                    templateUrl: 'modules/message/views/main-message.html',
                    controller: 'MessageController'
                } 
            },
            params: {roomId:null}
            
        }).state('patient.changePassword', {
            url: '/change-password',
            views: {
                'contents@': {
                    templateUrl: 'modules/profile/views/change-password.html',
                    controller: 'ProfileController'
                }
            }
        }).state('patient.home', {
            url: '/home',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/home.html',
                    controller: 'PatientAppointmentController'
                }
            }
        }).state('patient.doctorListing', {
            url: '/doctor-list',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/doctor-list.html',
                    controller: 'PatientAppointmentController'
                }
            }
        }).state('patient.doctor',{
            url: '/doctor/profile/{id:int}',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/doctor-profile.html',
                    controller: 'PatientController'
                }
            }
        }).state('patient.bookAppointment',{
            url: '/book-appointment/{id:int}',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/book-appointment.html',
                    controller: 'PatientAppointmentController'
                }
            }
        }).state('patient.bookAppointmentReshedule',{
            url: '/book-appointment/{id:int}/reshedule/{appointment_id:int}',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/book-appointment.html',
                    controller: 'PatientAppointmentController'
                }
            }
        }).state('patient.doctDetailBookAptment',{
            url: '/doctor/{id:int}/book-appointment',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/book-appointment.html',
                    controller: 'PatientAppointmentController'
                }
            }
            

        }).state('patient.patientSurvey',{
            url: '/survey',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/survey.html',
                    controller: 'SurveyController'
                }
            }
            

        }).state('patient.patientProfile',{
            url: '/profile',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/profile.html',
                    controller: 'PatientProfileController'
                }
            }           
        }).state('patient.updatePatientProfile', {
            url: '/update-patient-profile/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/patient-form.html',
                    controller: 'PatientController'
                }
            }
        }).state('patient.doctorReviewRatings', {
            url: '/doctor-review-ratings/{id:int}',
            views: {
                'contents@': {
                    templateUrl: 'modules/review-rating/views/doctor-review-rating.html',
                    controller: 'ReviewRatingController'
                }
            }
        }).state('patient.waitingRoom', {
            url: '/waiting-room/:id/:code',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/patient-waiting-room.html',
                    controller: 'PatientWaitingRoomController'
                }
            }
        }).state('patient.notification', {
            url: '/notification/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/common/views/notification.html',
                    controller: 'BaseController'
                }
            }
        }).state('patient.cartList', {
            url: '/cart-list',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/booking-cart-list.html',
                    controller: 'CartController'
                }
            }
        }).state('patient.cartDetail', {
            url: '/cart-detail/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/viewall-cart.html',
                    controller: 'CartController'
                }
            }
        }).state('patient.bookCartAppointment', {
            url: '/book-cart-appointment/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/book-appointment.html',
                    controller:'CartBookAppointmentController'
                }
            }
        }).state('patient.cartWaitingRoom', {
            url: '/cart-waiting-room/:id/:code',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/patient-waiting-room.html',
                    controller: 'CartWaitingRoomController'
                }
            }
        }).state('patient.prescription-view', {
            url: '/prescription-view',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/prescription-view.html',
                    controller: 'PatientPrescription'
                }
            }
        });
    }
    angular.module('careclixApp.Patient').config(['$stateProvider', '$urlRouterProvider', PatientRoute]);

})();
