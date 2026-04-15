/**
 * Created by hp on 2/4/2016.
 */
(function() {
    'use strict';
    function GoldenPayRoute($stateProvider, $urlRouterProvider) {
        $stateProvider.state('goldenpay.ok_page', {
            url: '/ok_page',
            views: {
                'contents@': {
                    templateUrl: 'modules/golden-pay/views/ok.html',
                    controller: 'GoldenPayController'
                }
            }
        }).state('goldenpay.error_page', {
            url: '/error_page',
            views: {
                'contents@': {
                    templateUrl: 'modules/golden-pay/views/error.html',
                    controller: 'GoldenPayController'
                }
            }
        });
    }

    angular.module('careclixApp.GoldenPay').config(['$stateProvider', '$urlRouterProvider', GoldenPayRoute]);

})();
