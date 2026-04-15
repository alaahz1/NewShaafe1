/**
 * Created by hp on 2/4/2016.
 */
(function() {
    'use strict';
    function inviteEmailRoute($stateProvider, $urlRouterProvider) {
//        $stateProvider.state('doctor.inviteemail', {
//            url: '/doctor-invite-email',
//            views: {
//                'contents@': {
//                    templateUrl: 'modules/invite-email/views/invite-email-list.html',
//                    controller: 'InviteEmailController'
//                }
//            }
//        });
//           .state('admin.addinviteemail', {
//            url: '/add-invite-email',
//            views: {
//                'contents@': {
//                    templateUrl: 'modules/invite-email/views/invite-email-list.html',
//                    controller: 'InviteEmailController'
//                }
//            }
//         });
    }

    angular.module('careclixApp.InviteEmail').config(['$stateProvider', '$urlRouterProvider', inviteEmailRoute]);

})();
