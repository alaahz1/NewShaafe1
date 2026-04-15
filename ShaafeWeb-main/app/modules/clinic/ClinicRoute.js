/**
 * Created by hp on 2/4/2016.
 */
(function () {
    'use strict';

    function clinicRoute($stateProvider, $urlRouterProvider) {
        $stateProvider.state('clinic.dashboard', {
            url: '/dashboard',
            views: {
                'contents@': {
                    templateUrl: 'modules/clinic/views/dashboard.html',
                    controller: 'IndexController'
                }
            }
        }).state('clinic.dailyAppointment', {
            url: '/daily-appointment',
            views: {
                'contents@': {
                    templateUrl: 'modules/daily-appointment/views/dailyappointment.html',
                    controller: 'DailyAppointmentController'
                }
            }
        }).state('clinic.message', {
            url: '/clinic-message',
            views: {
                'contents@': {
                    templateUrl: 'modules/message/views/main-message.html',
                    controller: 'MessageController'
                }
            }
        }).state('clinic.doctorList', {
            url: '/doctor-list',
            views: {
                'contents@': {
                    templateUrl: 'modules/doctor/views/doctor-list.html',
                    controller: 'DoctorController'
                }
            }
        }).state('clinic.createDoctorProfile', {
            url: '/create-doctor-profile',
            views: {
                'contents@': {
                    templateUrl: 'modules/doctor/views/doctor-form.html',
                    controller: 'DoctorController'
                }
            }
        }).state('clinic.updateDoctorProfile', {
            url: '/update-doctor-profile/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/doctor/views/doctor-form.html',
                    controller: 'DoctorController'
                }
            }
        }).state('clinic.doctorProfile', {
            url: '/doctor-profile/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/doctor/views/doctor-profile.html',
                    controller: 'DoctorController'
                }
            }
        }).state('clinic.patientList', {
            url: '/patient-list',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/patient-list.html',
                    controller: 'PatientController'
                }
            }
        }).state('clinic.groupList', {
            url: '/group-list',
            views: {
                'contents@': {
                    templateUrl: 'modules/clinic/views/group-list.html',
                    controller: 'GroupController'
                }
            }
        }).state('clinic.createGroup', {
            url: '/create-group',
            views: {
                'contents@': {
                    templateUrl: 'modules/clinic/views/group-form.html',
                    controller: 'GroupController'
                }
            }
        }).state('clinic.editGroup', {
            url: '/edit-group/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/clinic/views/group-form.html',
                    controller: 'GroupController'
                }
            }
        }).state('clinic.createPatientProfile', {
            url: '/create-patient-profile',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/patient-form.html',
                    controller: 'PatientController'
                }
            }
        }).state('clinic.patientProfile', {
            url: '/patient-profile/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/patient-profile.html',
                    controller: 'PatientController'
                }
            }
        }).state('clinic.updatePatientProfile', {
            url: '/update-patient-profile/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient/views/patient-form.html',
                    controller: 'PatientController'
                }
            }
        }).state('clinic.dischargeSummary', {
            url: '/discharge-summary',
            views: {
                'contents@': {
                    templateUrl: 'modules/discharge-summary/views/discharge-summary.html',
                    controller: 'DischargeSummaryController'
                }
            }
        }).state('clinic.patientPortal', {
            url: '/patient-portal',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient-portal/views/patient-portal.html',
                    controller: 'PatientPortalController'
                }
            }
        }).state('clinic.changePassword', {
            url: '/change-password',
            views: {
                'contents@': {
                    templateUrl: 'modules/profile/views/change-password.html',
                    controller: 'ProfileController'
                }
            }
        }).state('clinic.updateClinic', {
            url: '/update-profile',
            views: {
                'contents@': {
                    templateUrl: 'modules/clinic/views/clinic-form.html',
                    controller: 'IndexController'
                }
            }
        }).state('clinic.myProfile', {
            url: '/my-profile',
            views: {
                'contents@': {
                    templateUrl: 'modules/clinic/views/profile.html',
                    controller: 'IndexController'
                }
            }
        }).state('clinic.encountersDoctor', {
            url: '/report/doctors',
            views: {
                'contents@': {
                    templateUrl: 'modules/report/views/encounters-doctor.html',
                    controller: 'ReportController'
                }
            }
        }).state('clinic.encountersPatient', {
            url: '/report/patients',
            views: {
                'contents@': {
                    templateUrl: 'modules/report/views/encounters-patient.html',
                    controller: 'ReportController'
                }
            }
        }).state('clinic.allUsers', {
            url: '/report/all-users',
            views: {
                'contents@': {
                    templateUrl: 'modules/report/views/all-users.html',
                    //controller: 'ReportController'
                },
                '@Dtab': {
                    templateUrl: 'modules/report/views/encounters-patient.html',
                    controller: 'ReportController'
                }
            }
        }).state('clinic.allDoctors', {
            url: '/report/all-users',
            views: {
                'contents@': {
                    templateUrl: 'modules/report/views/all-users.html'
                },
                '@Dtab': {
                    templateUrl: 'modules/report/views/encounters-doctor.html',
                    controller: 'ReportController'
                }
            }
        }).state('clinic.notification', {
            url: '/notification/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/common/views/notification.html',
                    controller: 'BaseController'
                }
            }
        }).state('clinic.doctorUpdatePassword', {
            url: '/update-doctor-password/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/profile/views/admin-change-password.html',
                    controller: 'DoctorController'
                }
            }
        }).state('clinic.patientUpdatePassword', {
            url: '/update-patient-password/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/profile/views/admin-change-password.html',
                    controller: 'PatientController'
                }
            }
        }).state('clinic.todaySchedule', {
            url: '/today-schedule',
            views: {
                'contents@': {
                    templateUrl: 'modules/clinic/views/today-schedule-new.html',
                    controller: 'SchedulerTodayScheduleController'
                }
            }
        }).state('clinic.updateSurveyText', {
            url: '/update-survey-text',
            views: {
                'contents@': {
                    templateUrl: 'modules/question/views/survey-text.html',
                    controller: 'QuestionController'
                }
            }
        }).state('clinic.tools', {
            url: '/tools',
            views: {
                'contents@': {
                    templateUrl: 'modules/clinic-tools/views/tools.html',
                    controller: 'ClinicToolsController'
                }
            }
        }).state('clinic.doctorTools', {
            url: '/doctor-tools',
            views: {
                'contents@': {
                    templateUrl: 'modules/doctor-tools/views/tools.html',
                    controller: 'DoctorToolsController'
                }
            }
        }).state('clinic.customSchedule', {
            url: '/custom-schedule',
            views: {
                'contents@': {
                    templateUrl: 'modules/doctor/views/custom-schedule.html',
                    controller: 'DoctorScheduleController'
                }
            }
        }).state('clinic.appointmentReport', {
            url: '/appointment-report',
            views: {
                'contents@': {
                    templateUrl: 'modules/report/views/appointment-report.html',
                    controller: 'AppointmentReportController'
                }
            }
        }).state('clinic.cartList', {
            url: '/cart-list',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/cart-list.html',
                    controller: 'CartController'
                }
            }
        }).state('clinic.createCart', {
            url: '/create-cart',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/create-cart.html',
                    controller: 'CartController'

                }
            }
        }).state('clinic.viewCart', {
            url: '/view-cart/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/view-cart.html',
                    controller: 'CartController'
                }
            }
        }).state('clinic.cartPatientList', {
            url: '/cart-patient-list',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/cart-patient-list.html',
                    controller: 'CartPatientListController'

                }
            }
        }).state('clinic.createCartPatient', {
            url: '/create-cart-patient',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/create-patient-cart.html',
                }
            }
        }).state('clinic.viewCartPatient', {
            url: '/view-cart-patient',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/cart-patient-view.html',
                }
            }
        }).state('clinic.addDoctorInCart', {
            url: '/add-doctor-in-cart/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/add-doctor-cart.html',
                    controller: 'CartController'

                }
            }
        }).state('clinic.editCart', {
            url: '/edit-cart/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/create-cart.html',
                    controller: 'CartController'

                }
            }
        }).state('clinic.reasonOfVisit', {
            url: '/reson-for-visit',
            views: {
                'contents@': {
                    templateUrl: 'modules/clinic/views/reason-of-visit.html',
                    controller: 'ClinicReasonOfVisitController'

                }
            }
        }).state('clinic.addReasonVisit', {
            url: '/add-reason-visit',
            views: {
                'contents@': {
                    templateUrl: 'modules/clinic/views/add-reason-visit.html',
                    controller: 'ClinicReasonOfVisitController'
                }
            }
        }).state('clinic.questionnaireList', {
            url: '/questionnaire-list',
            views: {
                'contents@': {
                    templateUrl: 'modules/questionnaire/views/clinic-questionnaire-list.html',
                    controller: 'ClinicQuestionnaireController'
                }
            }
        }).state('clinic.waitingRoom', {
            url: '/waiting-room',
            views: {
                'contents@': {
                    templateUrl: 'modules/waiting-room/views/waiting-room.html',
                    controller: 'WaitingRoomController'
                }
            }
        }).state('clinic.uploadcsv', {
            url: '/upload-csv',
            views: {
                'contents@': {
                    templateUrl: 'modules/upload-csv/views/upload-csv.html',
                    controller: 'UploadcsvController'
                }
            }
        }).state('clinic.proceedPatientCsv', {
            url: '/proceed-patient-csv/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/upload-csv/views/proceed-patient-csv.html',
                    controller: 'UploadcsvController'
                }
            },
            params: {
                filename: null
            }
        }).state('clinic.cartAppointment', {
            url: '/cart-appointments',
            views: {
                'contents@': {
                    templateUrl: 'modules/clinic/views/cart-appointmets.html',
                    controller: 'CartAppointmentController'
                }
            }
        }).state('clinic.assignedClinics', {
            url: '/assigned-clinics',
            views: {
                'contents@': {
                    templateUrl: 'modules/clinic/views/clinics-list.html',
                    controller: 'ClinicController'
                }
            }
        }).state('clinic.ssoSetting', {
            url: '/sso-setting',
            views: {
                'contents@': {
                    templateUrl: 'modules/clinic/views/clinic-sso.html',
                    controller: 'ClinicSsoController'
                }
            }
        });
    }

    angular.module('careclixApp.Clinic').config(['$stateProvider', '$urlRouterProvider', clinicRoute]);

})();