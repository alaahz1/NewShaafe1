/**
 * Created by hp on 2/4/2016.
 */
(function () {
    'use strict';
    function PatientRoute($stateProvider, $urlRouterProvider) {
//        $stateProvider.state('admin.changePassword', {
//            url: 'change-password',
//            views: {
//                'contents@': {
//                    templateUrl: 'modules/profile/views/change-password.html',
//                    controller: 'ProfileController'
//                }
//            }
//        });
    }

    angular.module('careclixApp.Profile').config(['$stateProvider', '$urlRouterProvider', PatientRoute]);

})();
