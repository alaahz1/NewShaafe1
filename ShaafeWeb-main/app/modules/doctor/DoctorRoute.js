/**
 * Created by hp on 2/4/2016.
 */
(function () {
    'use strict';
    function PatientRoute($stateProvider, $urlRouterProvider) {
        $stateProvider.state('doctor.changePassword', {
            url: '/change-password',
            views: {
                'contents@': {
                    templateUrl: 'modules/profile/views/change-password.html',
                    controller: 'ProfileController'
                }
            }
        }).state('doctor.todaySchedule', {
            url: '/today-schedule',
            views: {
                'contents@': {
                    templateUrl: 'modules/doctor/views/today-schedule.html',
                    controller: 'DoctorAppointmentController'
                }
            }
        }).state('doctor.message', {
            url: '/doctor-message',
            views: {
                'contents@': {
                    templateUrl: 'modules/message/views/main-message.html',
                    controller: 'MessageController'
                }
            }
        }).state('doctor.customSchedule', {
            url: '/custom-schedule',
            views: {
                'contents@': {
                    templateUrl: 'modules/doctor/views/custom-schedule.html',
                    controller: 'DoctorScheduleController'
                }
            }
        }).state('doctor.waitingRoom', {
            url: '/waiting-room',
            views: {
                'contents@': {
                    templateUrl: 'modules/waiting-room/views/waiting-room.html',
                    controller: 'WaitingRoomController'
                }
            }
        }).state('doctor.reasonOfVisit', {
            url: '/reason-of-visit',
            views: {
                'contents@': {
                    templateUrl: 'modules/doctor/views/reason-of-visit.html',
                    controller: 'ReasonOfVisitController'
                }
            }
        }).state('doctor.addReasonVisit', {
            url: '/add-reason-visit',
            views: {
                'contents@': {
                    templateUrl: 'modules/doctor/views/add-reason-visit.html',
                    controller: 'ReasonOfVisitController'
                }
            }
        }).state('doctor.viewUserReviewRating', {
            url: '/user-review-rating',
            views: {
                'contents@': {
                    templateUrl: 'modules/review-rating/views/user-review-rating.html',
                    controller: 'ReviewRatingController'
                }
            }
        }).state('doctor.inviteemail', {
            url: '/email-invite',
            views: {
                'contents@': {
                   templateUrl: 'modules/invite-email/views/invite-email-list.html',
                    controller: 'InviteEmailController'
                }
            }
        }).state('doctor.editProfile', {
            url: '/my-profile',
            views: {
                'contents@': {
                    templateUrl: 'modules/doctor/views/edit-profile.html',
                    controller: 'DoctorController'
                }
            }
        }).state('doctor.questionnaireList', {
            url: '/questionnaire-list',
            views: {
                'contents@': {
                    templateUrl: 'modules/questionnaire/views/questionnaire-list.html',
                    controller: 'QuestionnaireController'
                }
            }
        }).state('doctor.doctorProfile', {
            url: '/doctor-profile/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/doctor/views/doctor-profile.html',
                    controller: 'DoctorController'
                }
            }
        }).state('doctor.whiteBoard', {
            url: '/white-board',
            views: {
                'contents@': {
                    templateUrl: 'modules/whiteboard/views/whiteboard.html',
                    controller: 'WhiteBoardController'
                }
            }
        }).state('doctor.patientProfile', {
            url: '/patient-profile/:id/:appointment_id',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/patient-profile.html',
                    controller: 'PatientController'
                }
            },
            params: {
                    appointment_id: null
            }
        }).state('doctor.emr', {
            url: '/emr/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/clinic/views/emr.html',
                    controller: 'IndexController'
                }
            }
        }).state('doctor.notification', {
            url: '/notification/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/common/views/notification.html',
                    controller: 'BaseController'
                }
            }
        }).state('doctor.cartAppointment', {
            url: '/cart-appointments',
            views: {
                'contents@': {
                    templateUrl: 'modules/doctor/views/doctor-cart-appointmets.html',
                    controller: 'CartAppointmentController'
                }
            }
        }).state('doctor.doctorTools', {
            url: '/doctor-tools',
            views: {
                'contents@': {
                    templateUrl: 'modules/doctor-tools/views/doctor-tools-list.html',
                    controller: 'DoctorToolsController'
                }
            }
        }).state('doctor.prescription', {
            url: '/prescription/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/doctor/views/prescription.html',
                    controller: 'DoctorPrescription'
                }
            }
        }).state('doctor.viewPrescription', {
            url: '/view-prescription/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/doctor/views/view-prescription.html',
                    controller: 'DoctorPrescription'
                }
            }
        });
    }

    angular.module('careclixApp.Doctor').config(['$stateProvider', '$urlRouterProvider', PatientRoute]);

})();
