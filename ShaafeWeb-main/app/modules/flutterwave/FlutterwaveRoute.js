/**
 * Created by hp on 2/4/2016.
 */
(function() {
    'use strict';
    function FlutterwaveRoute($stateProvider, $urlRouterProvider) {
        $stateProvider.state('flutterwave.ok_page', {
            url: '/ok_page',
            views: {
                'contents@': {
                    templateUrl: 'modules/flutterwave/views/ok.html',
                    controller: 'FlutterwaveController'
                }
            }
        }).state('flutterwave.error_page', {
            url: '/error_page',
            views: {
                'contents@': {
                    templateUrl: 'modules/flutterwave/views/error.html',
                    controller: 'FlutterwaveController'
                }
            }
        });
    }

    angular.module('careclixApp.Flutterwave').config(['$stateProvider', '$urlRouterProvider', FlutterwaveRoute]);

})();
