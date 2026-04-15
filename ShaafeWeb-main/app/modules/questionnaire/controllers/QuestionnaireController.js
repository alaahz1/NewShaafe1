!(function () {
    'use strict';

    function QuestionnaireController($scope, $rootScope, $state, $stateParams, $timeout, $filter, AdminService, Service, UtilityService, UtilityFactory,$translatePartialLoader) {
        
        $translatePartialLoader.addPart('doctor');
        $scope.state = $state.current.name;
        $scope.currentPage = 1;
        $scope.detailDiv = true;
        $scope.selectQuestionnaire = false;
        $scope.disableQuestionnaire = false;

        $scope.selection = [];
        $scope.toggleSelection = function toggleSelection(questionnaire,indexVal) {
            var idx = $scope.selection.indexOf(questionnaire);
            if (idx > -1) {
                $scope.selection.splice(idx, 1);
                angular.element("#selectQuestionBtn_"+indexVal).html('Select');
            }
            else {
                $scope.selection.push(questionnaire);
                angular.element("#selectQuestionBtn_"+indexVal).html('Unselect');
            }
        };

        /*
         * Create Questionnaire
         */
        $scope.createQuestionnaire = function () {

            if ($scope.selection.length > 0) {
                $scope.confirmBtn = true;
                $scope.selectQuestionnaire = false;
                Service.httpPost('/doctor-questionnaire', $scope.selection, function (response) {
                    if (response.success) {
                        UtilityService.showToast('success', Message.getSuccessMessage('create_questionnnaire'));
                        if ($scope.user.doctors.length) {
                            if (!$scope.user.doctors[0].update_questionnaire) {
                                $scope.disableQuestionnaire = true;
                            }
                        }
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.confirmBtn = false;
                }, function (error) {
                    $scope.confirmBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
            else {
                $scope.selectQuestionnaire = true;
                $scope.confirmBtn = false;
                return false;
            }
        };

        /*
         * Master Reason list
         */
        $scope.getQuestionnaireList = function () {
            $scope.listLoader = true;
            $scope.questionnaireBtn = false;
            Service.httpGet('/list/questionnaire', {}, function (response) {
                if (response.success) {
                    $scope.questionnaireList = response.data;
                    if (!$rootScope.user.doctors[0].update_questionnaire) {
                        $scope.disableQuestionnaire = true;
                    }
                     $scope.questionnaireBtn = true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
            }, function (error) {
                $scope.listLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        if ($state.current.name === 'doctor.questionnaireList') {
            $scope.getQuestionnaireList();
        }


        /*
         * View selected questionnnaire 
         */
        $scope.selectedQuestionnnaire = function () {
            Service.httpGet('/doctor-questionnaire', {}, function (response) {
                if (response.success) {
                    if (response.data.length && $rootScope.user.doctors.length) {
                        if (!$rootScope.user.doctors[0].update_questionnaire) {
                            $scope.disableQuestionnaire = true;
                        }
                    }
                    $scope.isQuestionnnaireExist = Boolean(response.data);
                    if ($scope.isQuestionnnaireExist) {
                        angular.forEach(response.data, function (value, key) {
                            this.push(value.questionnaire_id);
                        }, $scope.selection);
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        $scope.selectedQuestionnnaire();
    }

    angular.module('careclixApp.Questionnaire').controller('QuestionnaireController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory','$translatePartialLoader' ,QuestionnaireController]);
}());