/**
 * Created by hp on 2/4/2016.
 */
(function() {
    'use strict';

    function authRoute($stateProvider, $urlRouterProvider) {
        $stateProvider
            .state('admin.dashboard', {
                url: '/dashboard',
                views: {
                    'contents@': {
                        templateUrl: 'modules/admin/views/dashboard.html'
                    }
                }
            }).state('admin.clinicList', {
                url: '/clinic-list',
                views: {
                    'contents@': {
                        templateUrl: 'modules/admin/views/clinic-list.html',
                        controller: 'ClinicController'
                    }
                }
            }).state('admin.createClinic', {
                url: '/create-clinic',
                views: {
                    'contents@': {
                        templateUrl: 'modules/admin/views/clinic-form.html',
                        controller: 'ClinicController'
                    }
                }
            }).state('admin.updateClinic', {
                url: '/update-clinic/:id',
                views: {
                    'contents@': {
                        templateUrl: 'modules/admin/views/clinic-form.html',
                        controller: 'ClinicController'
                    }
                }
            }).state('admin.clinicProfile', {
                url: '/clinic-profile/:id',
                views: {
                    'contents@': {
                        templateUrl: 'modules/admin/views/clinic-profile.html',
                        controller: 'ClinicController'
                    }
                }
            }).state('admin.createClinicAdmin', {
                url: '/create-clinic-admin',
                views: {
                    'contents@': {
                        templateUrl: 'modules/admin/views/add-clinic-admin.html',
                        controller: 'ClinicAdminController'
                    }
                }
            }).state('admin.clinicAdminList', {
                url: '/clinic-admin-list',
                views: {
                    'contents@': {
                        templateUrl: 'modules/admin/views/clinic-admin-list.html',
                        controller: 'ClinicAdminController'
                    }
                }
            }).state('admin.clinicAdminProfile', {
                url: '/clinic-admin-profile/:id',
                views: {
                    'contents@': {
                        templateUrl: 'modules/admin/views/clinic-admin-profile.html',
                        controller: 'ClinicAdminController'
                    }
                }
            }).state('admin.updateClinicAdmin', {
                url: '/update-clinic-admin/:id',
                views: {
                    'contents@': {
                        templateUrl: 'modules/admin/views/add-clinic-admin.html',
                        controller: 'ClinicAdminController'
                    }
                }
            }).state('admin.doctorList', {
                url: '/doctor-list',
                views: {
                    'contents@': {
                        templateUrl: 'modules/doctor/views/doctor-list.html',
                        controller: 'DoctorController'
                    }
                }
            }).state('admin.createDoctorProfile', {
                url: '/create-doctor-profile',
                views: {
                    'contents@': {
                        templateUrl: 'modules/doctor/views/doctor-form.html',
                        controller: 'DoctorController'
                    }
                }
            }).state('admin.updateDoctorProfile', {
                url: '/update-doctor-profile/:id',
                views: {
                    'contents@': {
                        templateUrl: 'modules/doctor/views/doctor-form.html',
                        controller: 'DoctorController'
                    }
                }
            }).state('admin.doctorProfile', {
                url: '/doctor-profile/:id',
                views: {
                    'contents@': {
                        templateUrl: 'modules/doctor/views/doctor-profile.html',
                        controller: 'DoctorController'
                    }
                }
            }).state('admin.patientList', {
                url: '/patient-list',
                views: {
                    'contents@': {
                        templateUrl: 'modules/patient/views/patient-list.html',
                        controller: 'PatientController'
                    }
                }
            }).state('admin.createPatientProfile', {
                url: '/create-patient-profile',
                views: {
                    'contents@': {
                        templateUrl: 'modules/patient/views/patient-form.html',
                        controller: 'PatientController'
                    }
                }
            }).state('admin.patientProfile', {
                url: '/patient-profile/:id',
                views: {
                    'contents@': {
                        templateUrl: 'modules/patient/views/patient-profile.html',
                        controller: 'PatientController'
                    }
                }
            }).state('admin.updatePatientProfile', {
                url: '/update-patient-profile/:id',
                views: {
                    'contents@': {
                        templateUrl: 'modules/patient/views/patient-form.html',
                        controller: 'PatientController'
                    }
                }
            }).state('admin.pageNotFound', {
                url: '/page-not-found',
                views: {
                    'contents@': {
                        templateUrl: 'modules/common/views/404.html'
                    }
                }
            }).state('admin.encountersDoctor', {
                url: '/report/doctors',
                views: {
                    'contents@': {
                        templateUrl: 'modules/report/views/encounters-doctor.html',
                        controller: 'ReportController'
                    }
                }
            }).state('admin.encountersPatient', {
                url: '/report/patients',
                views: {
                    'contents@': {
                        templateUrl: 'modules/report/views/encounters-patient.html',
                        controller: 'ReportController'
                    }
                }
            }).state('admin.allUsers', {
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
            }).state('admin.allDoctors', {
                url: '/report/all-doctors',
                views: {
                    'contents@': {
                        templateUrl: 'modules/report/views/all-users.html'
                    },
                    '@Dtab': {
                        templateUrl: 'modules/report/views/encounters-doctor.html',
                        controller: 'ReportController'
                    }
                }
            }).state('admin.allClinics', {
                url: '/report/all-clinics',
                views: {
                    'contents@': {
                        templateUrl: 'modules/report/views/all-users.html'
                    },
                    '@Dtab': {
                        templateUrl: 'modules/report/views/clinic-list.html',
                        controller: 'ClinicController'
                    }
                }
            }).state('admin.changePassword', {
                url: '/change-password',
                views: {
                    'contents@': {
                        templateUrl: 'modules/profile/views/change-password.html',
                        controller: 'ProfileController'
                    }
                }
            }).state('admin.auditReport', {
                url: '/audit-report',
                views: {
                    'contents@': {
                        templateUrl: 'modules/admin/views/auditreports.html',
                        controller: 'AuditReportController'
                    }
                }
            }).state('admin.surveyList', {
                url: '/survey-list',
                views: {
                    'contents@': {
                        templateUrl: 'modules/question/views/survey-list.html',
                        controller: 'QuestionController'
                    }
                }
            }).state('admin.addSurvey', {
                url: '/add-survey',
                views: {
                    'contents@': {
                        templateUrl: 'modules/question/views/survey-add.html',
                        controller: 'QuestionController'
                    }
                }
            }).state('admin.viewSurvey', {
                url: '/view-survey/:id',
                views: {
                    'contents@': {
                        templateUrl: 'modules/question/views/survey-view.html',
                        controller: 'QuestionController'
                    }
                }
            }).state('admin.updateSurvey', {
                url: '/update-survey/:id',
                views: {
                    'contents@': {
                        templateUrl: 'modules/question/views/survey-add.html',
                        controller: 'QuestionController'
                    }
                }
            }).state('admin.clinicUpdatePassword', {
                url: '/update-clinic-password/:id',
                views: {
                    'contents@': {
                        templateUrl: 'modules/profile/views/admin-change-password.html',
                        controller: 'ClinicController'
                    }
                }
            }).state('admin.doctorUpdatePassword', {
                url: '/update-doctor-password/:id',
                views: {
                    'contents@': {
                        templateUrl: 'modules/profile/views/admin-change-password.html',
                        controller: 'DoctorController'
                    }
                }
            }).state('admin.patientUpdatePassword', {
                url: '/update-patient-password/:id',
                views: {
                    'contents@': {
                        templateUrl: 'modules/profile/views/admin-change-password.html',
                        controller: 'PatientController'
                    }
                }
            }).state('admin.clinicAdminUpdatePassword', {
                url: '/update-clinic-admin-password/:id',
                views: {
                    'contents@': {
                        templateUrl: 'modules/profile/views/admin-change-password.html',
                        controller: 'ClinicAdminController'
                    }
                }
            }).state('admin.notification', {
                url: '/notification/:id',
                views: {
                    'contents@': {
                        templateUrl: 'modules/common/views/notification.html',
                        controller: 'BaseController'
                    }
                }
            }).state('admin.versionSetting', {
                url: '/version-setting',
                views: {
                    'contents@': {
                        templateUrl: 'modules/version-setting/views/version.html',
                        controller: 'VersionSettingController'
                    }
                }
            }).state('admin.settings', {
                url: '/settings',
                views: {
                    'contents@': {
                        templateUrl: 'modules/admin/views/settings.html',
                        controller: 'SettingController'
                    }
                }
            }).state('admin.uploadcsv', {
                url: '/upload-csv',
                views: {
                    'contents@': {
                        templateUrl: 'modules/upload-csv/views/upload-csv.html',
                        controller: 'UploadcsvController'
                    }
                }
            }).state('admin.proceedDoctorCsv', {
                url: '/proceed-doctor-csv/:id',
                views: {
                    'contents@': {
                        templateUrl: 'modules/upload-csv/views/proceed-doctor-csv.html',
                        controller: 'UploadcsvController'
                    }
                }
            }).state('admin.proceedPatientCsv', {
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
            }).state('admin.appointmentReport', {
                url: '/appointment-report',
                views: {
                    'contents@': {
                        templateUrl: 'modules/report/views/appointment-report.html',
                        controller: 'AppointmentReportController'
                    }
                }
            }).state('admin.cartList', {
                url: '/cart-list',
                views: {
                    'contents@': {
                        templateUrl: 'modules/cart/views/cart-list.html',
                        controller: 'CartController'
                    }
                }
            }).state('admin.createCart', {
            url: '/create-cart',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/create-cart.html',
                    controller :'CartController'
                   
                }
            }
        }).state('admin.viewCart', {
            url: '/view-cart/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/view-cart.html',
                    controller :'CartController'
                    
                }
            }
        }).state('admin.nurseList', {
            url: '/nurse-list',
            views: {
                'contents@': {
                    templateUrl: 'modules/nurse/views/nurse-list.html',
                    controller :'NurseController'                    
                }
            }
        })
        .state('admin.viewNurse', {
            url: '/view-nurse/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/nurse/views/view-nurse.html',
                    controller :'NurseController'
                    
                }
            }
        }).state('admin.createNurse', {
            url: '/create-nurse',
            views: {
                'contents@': {
                    templateUrl: 'modules/nurse/views/create-nurse.html',
                    controller :'NurseController'
                }
            }
        }).state('admin.updateNurse', {
            url: '/edit-nurse/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/nurse/views/create-nurse.html',
                    controller :'NurseController'
                }
            }
        }).state('admin.editCart', {
            url: '/edit-cart/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/create-cart.html',
                    controller :'CartController'
                   
                }
            }
        }).state('admin.nurseUpdatePassword', {
                url: '/update-nurse-admin-password/:id',
                views: {
                    'contents@': {
                        templateUrl: 'modules/profile/views/admin-change-password.html',
                        controller: 'NurseController'
                    }
                }
        }).state('admin.addDoctorInCart', {
            url: '/add-doctor-in-cart/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/cart/views/add-doctor-cart.html',
                    controller :'CartController'
                   
                }
            }
        }).state('admin.cms', {
            url: '/cms',
            views: {
                'contents@': {
                    templateUrl: 'modules/admin/views/cms.html',
                    controller :'CmsController'
                }
            }
        }).state('admin.editCms', {
            url: '/edit-cms/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/admin/views/edit-cms.html',
                    controller :'CmsController'
                }
            }
        }).state('admin.faq', {
            url: '/faq',
            views: {
                'contents@': {
                    templateUrl: 'modules/admin/views/faq.html',
                    controller :'CmsController'
                }
            }
        }).state('admin.createFaq', {
            url: '/create-faq',
            views: {
                'contents@': {
                    templateUrl: 'modules/admin/views/create-faq.html',
                    controller :'CmsController'
                }
            }
        }).state('admin.editFaq', {
            url: '/edit-faq/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/admin/views/create-faq.html',
                    controller :'CmsController'
                }
            }
        });
    }
    angular.module('careclixApp.Admin').config(['$stateProvider', '$urlRouterProvider', authRoute]);
})();