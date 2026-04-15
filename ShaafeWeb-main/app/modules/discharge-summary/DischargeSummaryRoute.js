/**
 * Created by hp on 2/4/2016.
 */
(function() {
    'use strict';
    function DischargeSummaryRoute($stateProvider, $urlRouterProvider) {
        $stateProvider.state('admin.dischargeSummary', {
            url: '/discharge-summary',
            views: {
                'contents@': {
                    templateUrl: 'modules/discharge-summary/views/discharge-summary.html',
                     controller: 'DischargeSummaryController'
                }
            }
        });
    }

    angular.module('careclixApp.DischargeSummary').config(['$stateProvider', '$urlRouterProvider', DischargeSummaryRoute]);

})();
