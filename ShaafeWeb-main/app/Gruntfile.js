(function () {
    'use strict';
    module.exports = function (grunt) {
        const sass = require('node-sass');
        var vendorFiles,
                cssFiles,
                appFiles;
        vendorFiles = [
            'vendor/jquery/dist/jquery.min.js',
            'vendor/jquery-ui/jquery-ui.js',
            'vendor/angular/angular.min.js',
            'vendor/moment/min/moment-with-locales.js',
            'vendor/humanize-duration/humanize-duration.js',
            'vendor/angular-timer/dist/angular-timer.min.js',
            'vendor/angular-ui-router/release/angular-ui-router.min.js',
            'vendor/bootstrap/dist/js/bootstrap.min.js',
            'vendor/angular-bootstrap/ui-bootstrap.js',
            'vendor/angular-bootstrap/ui-bootstrap-tpls.js',
            'vendor/owl.carousel/dist/owl.carousel.js',
            'vendor/bootstrap-select/bootstrap-select.min.js',
            'vendor/bootstrap-switch/dist/js/bootstrap-switch.js',
            'vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.concat.min.js',
            'vendor/angular-ui-calendar/src/calendar.js',
            'vendor/fullcalendar/dist/fullcalendar.js',
            'vendor/fullcalendar/dist/locale-all.js',
            'vendor/fullcalendar-scheduler/dist/scheduler.js',
            'vendor/fullcalendar/dist/gcal.js',
            'vendor/video.js/dist/video-js/video.js',
            'vendor/vjs-video/dist/vjs.directive.js',
            'vendor/angular-ui-mask/dist/mask.min.js',
            'vendor/angular-soundmanager2/dist/angular-soundmanager2.js',
            'vendor/angular-sticky/dist/angular-sticky.min.js',
            'vendor/angular-sanitize/angular-sanitize.min.js',
            'vendor/bootbox/bootbox.js',
            'vendor/ngBootbox/dist/ngBootbox.min.js',
            'vendor/toastr/toastr.min.js',
            'vendor/ngstorage/ngStorage.min.js',
            'vendor/ng-idle/angular-idle.min.js',
            'vendor/angular-payments/lib/angular-payments.js',
            'vendor/slick-carousel/slick/slick.js',
            'vendor/angular-slick-carousel/dist/angular-slick.min.js',
            'vendor/angular-payments/lib/angular-payments.js',
            'vendor/angular-ui-carousel/dist/ui-carousel.min.js',

            'vendor/angular-translate/angular-translate.min.js',
            'vendor/angular-translate-loader-partial/angular-translate-loader-partial.min.js',
            'vendor/ng-password-generator/ng-password-generator.js',
            'vendor/angular-ckeditor/ckeditor.js',
            'vendor/angular-ckeditor/angular-ckeditor.js',

            'assets/js/angular-tablesort.js',
            'assets/js/fabric.min.js',
            'assets/js/moment-timezone-with-data.js',
//            'lib/socket/adapter.js',
            'lib/socket/socket.min.js',
        ];
        appFiles = [
            'lib/webrtc.js',           
            'lib/chat.js',
            'lib/message.js',
            'assets/js/select.js',
            'app.js',
            'config.js',
            'modules/common/factory/interceptor.js',            
            'modules/common/controllers/BaseController.js',
            'modules/common/services/UtilityService.js',
            'modules/common/directives/CommonDirective.js',
            'modules/common/filters/CommonFilter.js',
            'modules/common/factory/UtilityFactory.js',
            'modules/common/services/Service.js',
            'modules/common/services/FabricService.js',
            'modules/common/services/SocketService.js',
            'modules/auth/AuthModule.js',
            'modules/auth/AuthRoute.js',
            'modules/auth/controllers/AuthController.js',
            'modules/admin/AdminModule.js',
            'modules/admin/AdminRoute.js',
            'modules/admin/services/AdminService.js',
            'modules/admin/controllers/ClinicController.js',
            'modules/admin/controllers/ClinicAdminController.js',
            'modules/admin/controllers/CsvErrorsController.js',
            'modules/admin/controllers/SettingController.js',
            'modules/admin/controllers/AuditReportController.js',
            'modules/admin/controllers/CmsController.js',
            'modules/clinic/ClinicModule.js',
            'modules/clinic/ClinicRoute.js',
            'modules/clinic/controllers/IndexController.js',
            'modules/clinic/controllers/ClinicAppointmentController.js',
            'modules/clinic/controllers/SchedulerTodayScheduleController.js',
            'modules/clinic/controllers/ClinicReasonOfVisitController.js',
            'modules/clinic/controllers/GroupController.js',
            'modules/clinic/controllers/ClinicSsoController.js',
            
            
            
            'modules/doctor/DoctorModule.js',
            'modules/doctor/DoctorRoute.js',
            'modules/doctor/controllers/DoctorController.js',
            'modules/doctor/controllers/DoctorScheduleController.js',
            'modules/doctor/controllers/DoctorAppointmentController.js',
            'modules/doctor/controllers/ReasonOfVisitController.js',
            'modules/doctor/controllers/CartAppointmentHeaderController.js',
            'modules/doctor/controllers/CartAppointmentController.js',
            'modules/doctor/controllers/DoctorPrescription.js',
            'modules/patient/PatientModule.js',
            'modules/patient/PatientRoute.js',
            'modules/patient/controllers/PatientController.js',
            'modules/patient/controllers/PatientAppointmentController.js',
            'modules/patient/controllers/SurveyController.js',
            'modules/patient/controllers/PatientProfileController.js',
            'modules/patient/controllers/PatientHomeController.js',
            'modules/patient/controllers/PatientWaitingRoomController.js',
            'modules/patient/controllers/PreferredPharmacyController.js',
            'modules/frontend/FrontendModule.js',
            'modules/frontend/FrontendRoute.js',
            'modules/frontend/controllers/FrontendController.js',
            'modules/frontend/controllers/HomeClinicController.js',
            'modules/frontend/controllers/DoctorProfileController.js',

            'modules/ptauth/PtauthModule.js',
            'modules/ptauth/PtauthRoute.js',
            'modules/ptauth/controllers/patientLoginController.js',
            'modules/discharge-summary/DischargeSummaryModule.js',
            'modules/discharge-summary/DischargeSummaryRoute.js',
            'modules/discharge-summary/controllers/DischargeSummaryController.js',
            'modules/profile/ProfileModule.js',
            'modules/profile/ProfileRoute.js',
            'modules/profile/controllers/ProfileController.js',
            'modules/report/ReportModule.js',
            'modules/report/ReportRoute.js',
            'modules/report/controllers/ReportController.js',
            'modules/report/controllers/AppointmentReportController.js',
            'modules/question/QuestionModule.js',
            'modules/question/QuestionRoute.js',
            'modules/question/controllers/QuestionController.js',
            'modules/waiting-room/WaitingRoomModule.js',
            'modules/waiting-room/WaitingRoomRoute.js',
            'modules/waiting-room/controllers/WaitingRoomController.js',
            'modules/questionnaire/QuestionnaireModule.js',
            'modules/questionnaire/QuestionnaireRoute.js',
            'modules/questionnaire/controllers/QuestionnaireController.js',
            'modules/questionnaire/controllers/ClinicQuestionnaireController.js',
            'modules/invite-email/InviteEmailModule.js',
            'modules/invite-email/InviteEmailRoute.js',
            'modules/invite-email/controllers/InviteEmailController.js',
            'modules/whiteboard/WhiteBoardModule.js',
            'modules/whiteboard/WhiteBoardRoute.js',
            'modules/whiteboard/controllers/WhiteBoardController.js',
            'modules/invite/InviteModule.js',
            'modules/invite/InviteRoute.js',
            'modules/invite/controllers/InviteController.js',
            'modules/review-rating/ReviewRatingModule.js',
            'modules/review-rating/ReviewRatingRoute.js',
            'modules/review-rating/controllers/ReviewRatingController.js',
            'modules/patient-portal/PatientPortalModule.js',
            'modules/patient-portal/PatientPortalRoute.js',
            'modules/patient-portal/controllers/PatientPortalController.js',
            'modules/clinic-tools/ClinicToolsModule.js',
            'modules/clinic-tools/ClinicToolsRoute.js',
            'modules/clinic-tools/controllers/ClinicToolsController.js',
            'modules/doctor-tools/DoctorToolsModule.js',
            'modules/doctor-tools/DoctorToolsRoute.js',
            'modules/doctor-tools/controllers/DoctorToolsController.js',
            'modules/version-setting/VersionSettingModule.js',
            'modules/version-setting/VersionSettingRoute.js',
            'modules/version-setting/controllers/VersionSettingController.js',
            'modules/message/MessageModule.js',
            'modules/message/MessageRoute.js',
            'modules/message/controllers/MessageController.js',
            'modules/message/directives/MessageDirective.js',
            'modules/message/services/ChatService.js',
            'modules/daily-appointment/DailyAppointmentModule.js',
            'modules/daily-appointment/DailyAppointmentRoute.js',
            'modules/daily-appointment/controllers/DailyAppointmentController.js',
            'modules/golden-pay/GoldenPayModule.js',
            'modules/golden-pay/GoldenPayRoute.js',
            'modules/golden-pay/controllers/GoldenPayController.js',
            'modules/chat-invite/ChatInviteModule.js',
            'modules/chat-invite/ChatInviteRoute.js',
            'modules/chat-invite/controllers/ChatInviteController.js',
            'modules/upload-csv/CSVModule.js',
            'modules/upload-csv/CSVRoute.js',
            'modules/upload-csv/controllers/UploadcsvController.js',
            'modules/cart/CartModule.js',
            'modules/cart/CartRoute.js',
            'modules/nurse/NurseModule.js',
            'modules/nurse/NurseRoute.js',
            'modules/nurse/controllers/NurseController.js',
            'modules/nurse/controllers/NurseHomeController.js',
            'modules/nurse/controllers/NursePatientAppointmentController.js',
            'modules/cart/controllers/CartController.js',
            'modules/cart/controllers/NurseListController.js',
            'modules/cart/controllers/CartPatientListController.js',
            'modules/cart/controllers/CartWaitingRoomController.js',
            'modules/cart/services/CartService.js',
            'modules/cart/controllers/CartHomeController.js',
            'modules/cart/controllers/CartBookAppointmentController.js',
            'modules/external-links/ExternalLinksModule.js',
            'modules/external-links/ExternalLinksRoute.js',
            'modules/external-links/controllers/ExternalLinksController.js',
            'modules/app-link/controllers/AppLinkController.js',
        ];
        cssFiles = [
            'vendor/bootstrap/dist/css/bootstrap.min.css',
            'vendor/font-awesome/css/font-awesome.css',
            'vendor/themify-icons/css/themify-icons.css',
            'vendor/bootstrap-select/bootstrap-select.min.css',
            'vendor/owl.carousel/dist/assets/owl.carousel.css',
            'vendor/owl.carousel/dist/assets/owl.theme.default.css',
            'vendor/bootstrap-switch/dist/css/bootstrap3/bootstrap-switch.css',
            'vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.min.css',
            'vendor/simple-line-icons/css/simple-line-icons.css',
            'vendor/fullcalendar/dist/fullcalendar.css',
            'vendor/fullcalendar-scheduler/dist/scheduler.css',
            'vendor/toastr/toastr.min.css',
            'vendor/video.js/dist/video-js/video-js.css',
            'vendor/slick-carousel/slick/slick.css',
            'vendor/slick-carousel/slick/slick-theme.css',
            'vendor/video.js/dist/video-js/video-js.css',
            'assets/css/select.css',
            'assets/css/select2.css',
            'assets/css/selectize.default.css',
            'assets/css/icomoon.css',
            'vendor/angular-ui-carousel/dist/ui-carousel.min.css',
        ];
        grunt.initConfig({
            pkg: grunt.file.readJSON('package.json'),

           sass: { 

                options: {
                    implementation: sass,
                    sourceMap: true,
                    outputStyle: 'compressed',
                },
                dist: {
                    files: {
                        'dist/css/app.css': 'assets/scss/main.scss',                       
                        'dist/css/custom.min.css': 'assets/scss/landing/main.scss',                       
                    }
                }, 
                          
            },
            concat: {

                     vendor: {
                         src: vendorFiles,
                         dest: 'dist/js/vendor.js'
                     },

                app: {
                    src: appFiles,
                    dest: 'dist/js/all.script.js'
                },
            },
            cssmin: {
                target: {
                    options: {
                        keepSpecialComments: 0
                    },
                    files: {
                        'dist/css/vendor.css': cssFiles
                    }
                }
            },
            watch: {
                scripts: {
                files: appFiles.concat('assets/scss/**/*.scss', 'assets/scss/*/*.scss', ['Gruntfile.js']),
                    files: appFiles, 
                    // tasks: ['concat','uglify']
                     tasks: ['concat', 'uglify', 'sass']

//                   tasks: ['sass']

                }
            },
            uglify: {
                app: {
                    files: {  
                           'dist/js/vendor.min.js': 'dist/js/vendor.js',
                        'dist/js/all.script.min.js': 'dist/js/all.script.js'
                    }
                }
            }

        });
        grunt.loadNpmTasks('grunt-sass'); 
        grunt.loadNpmTasks('grunt-contrib-uglify');
        grunt.loadNpmTasks('grunt-contrib-concat');
        grunt.loadNpmTasks('grunt-contrib-cssmin');
//        grunt.loadNpmTasks('grunt-contrib-sass');
        grunt.loadNpmTasks('grunt-contrib-watch');
        grunt.registerTask('default', ['sass', 'cssmin', 'concat', 'uglify', 'watch']);
    };
})();

