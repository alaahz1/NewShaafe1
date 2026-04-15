!(function() {
    'use strict';

    function SurveyController($scope, $rootScope, $state, $stateParams, $timeout, $filter, AdminService, Service, UtilityService, UtilityFactory,$translatePartialLoader) {
        
        $translatePartialLoader.addPart('patient');
        
        $scope.surveyForm = angular.copy([{question_id: '', question_options_id: ''}]);
        $scope.QuestionList = [];
        $scope.surveyAnswers = [];
        $scope.surveyMessage = '';

        /*
         * Save Feedback
         */
        $scope.saveFeedBack = function() {

            $scope.surveyForm = $scope.surveyForm.filter(function(n) {
                return n.question_options_id !== '';
            });

            if (!$scope.surveyForm.length) {
                UtilityService.showToast('error', 'Please answer atleast one question.');
                return;
            }
            $scope.submitBtn = true;
            $scope.submitBtnLoader = true;
            Service.httpPost('/patient/feedback', $scope.surveyForm, function(response) {
                if (response.success) {
                    $scope.getQuestions();
                    UtilityService.showToast('success', Message.getSuccessMessage('feedback_save'));
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.submitBtn = false;
                $scope.submitBtnLoader = false;
            }, function(error) {
                $scope.submitBtn = false;
                $scope.submitBtnLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };


        /*
         * Get all question list
         */
        $scope.getQuestions = function() {
            $scope.questionList = [];
            $scope.surveyAnswers = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.hideSubmitBtn = true;
            Service.httpGet('/question', {expand: 'options,selected', is_pagination: 'false'}, function(response) {
                if (response.success) {
                    $scope.questionList = response.data.items;
                    angular.forEach(response.data.items, function(data) {
                        if (data.selected) {
                            $scope.surveyAnswers.push(data.selected);
                            $scope.submitBtn = (response.data.items.length === $scope.surveyAnswers.length) ? true : false;

                        }
                    });
                    $scope.noRecordFound = ($scope.questionList.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
                $scope.hideSubmitBtn = false;
            }, function(error) {
                $scope.listLoader = false;
                $scope.hideSubmitBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });

        };

        
        $scope.getSurveyDetail = function() {
            Service.httpGet('/question/survey-data', {}, function(response) {
                if (response.success) {
                  if(response.data.message){
                      $scope.surveyMessage = response.data.message;
                      $scope.noSurvay = false;
                      $scope.isSurvay = true;
                  }else{
                      $scope.noSurvay = true;
                      $scope.isSurvay = false;
                  }
                    
                    
//                    $scope.questionList = response.data.items;
//                    angular.forEach(response.data.items, function(data) {
//                        if (data.selected) {
//                            $scope.surveyAnswers.push(data.selected);
//                            $scope.submitBtn = (response.data.items.length === $scope.surveyAnswers.length) ? true : false;
//
//                        }
//                    });
//                    $scope.noRecordFound = ($scope.questionList.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                
            }, function(error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });

        };

        $scope.remove = function(item) {
            var index = $scope.surveyForm.indexOf(item);
            if (index !== -1)
                $scope.surveyForm.splice(index, 1);
        };

        if ($state.current.name === 'patient.patientSurvey') {
//            $scope.getQuestions();
            $scope.getSurveyDetail();
        }

    }

    angular.module('careclixApp.Patient').controller('SurveyController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory', '$translatePartialLoader',SurveyController]);
}());