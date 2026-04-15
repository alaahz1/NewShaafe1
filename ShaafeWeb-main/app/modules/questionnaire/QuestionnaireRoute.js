/**
 * Created by hp on 2/4/2016.
 */
(function() {
    'use strict';
    function questionnaireRoute($stateProvider, $urlRouterProvider) {
//        $stateProvider.state('doctor.questionnaireList', {
//            url: '/questionnaire-list',
//            views: {
//                'contents@': {
//                    templateUrl: 'modules/questionnaire/views/questionnaire-list.html',
//                    controller: 'QuestionnaireController'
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

    angular.module('careclixApp.Questionnaire').config(['$stateProvider', '$urlRouterProvider', questionnaireRoute]);

})();
