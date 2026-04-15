/**
 * Created by hp on 2/4/2016.
 */
(function() {
    'use strict';
    function PatientPortalRoute($stateProvider, $urlRouterProvider) {
        $stateProvider.state('admin.patientPortal', {
            url: '/patient-portal',
            views: {
                'contents@': {
                    templateUrl: 'modules/patient-portal/views/patient-portal.html',
                     controller: 'PatientPortalController'
                }
            }
        });
    }

    angular.module('careclixApp.PatientPortal').config(['$stateProvider', '$urlRouterProvider', PatientPortalRoute]);

})();
