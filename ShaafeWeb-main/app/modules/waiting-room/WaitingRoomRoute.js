/**
 * Created by hp on 2/4/2016.
 */
(function () {
    'use strict';
    function WaitingRoomRoute($stateProvider, $urlRouterProvider) {
//        $stateProvider.state('admin.reports', {
//            url: 'reports',
//            views: {
//                'contents@': {
//                    templateUrl: 'modules/report/views/reports.html'
//                   // controller: 'PatientController'
//                }
//            }
//        }).state('admin.encountersDoctor', {
//            url: 'encounters-doctor',
//            views: {
//                'contents@': {
//                    templateUrl: 'modules/report/views/encounters-doctor.html'
//                   // controller: 'PatientController'
//                }
//            }
//        }).state('admin.encountersPatient', {
//            url: 'encounters-patient',
//            views: {
//                'contents@': {
//                    templateUrl: 'modules/report/views/encounters-patient.html'
//                   // controller: 'PatientController'
//                }
//            }
//        }).state('admin.waitingRoom', {
//            url: 'waiting-room',
//            views: {
//                'contents@': {
//                    templateUrl: 'modules/report/views/wating-room.html'
//                   // controller: 'PatientController'
//                }
//            }
//        }).state('admin.examRoom', {
//            url: 'exam-room',
//            views: {
//                'contents@': {
//                    templateUrl: 'modules/report/views/exam-room.html'
//                   // controller: 'PatientController'
//                }
//            }
//        });
    }

    angular.module('careclixApp.WaitingRoom').config(['$stateProvider', '$urlRouterProvider', WaitingRoomRoute]);

})();
