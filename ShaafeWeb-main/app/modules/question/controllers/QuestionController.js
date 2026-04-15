!(function () {
    'use strict';

    function QuestionController($scope, $rootScope, $state, $stateParams, $timeout, $filter, AdminService, Service, UtilityService, UtilityFactory,$translatePartialLoader, $translate) {
        $translatePartialLoader.addPart('question');
        $scope.state = $state.current.name;
        $scope.questionForm = angular.copy(AdminService.questionForm);
        $scope.currentPage = 1;
        $scope.detailDiv = true;
        $scope.questionsList = [];
        $scope.surveyForm = angular.copy({link: '', text: '', send_in_mail:'no'});
        $scope.sendInMail = false;

        /*
         * Dynamic text field
         */
        $scope.questionForm.options = [{name: ''}, {name: ''}];

        $scope.addNewChoice = function () {
            $scope.questionForm.options.push({name: ''});
        };

        $scope.removeChoice = function (index) {
            $scope.questionForm.options.splice(index, 1);
        };

        /*
         * Create Question
         */
        $scope.createQuestion = function (data) {

            if ($scope.form.$valid) {
                $scope.questionBtn = true;
                $scope.questionCancelBtn = true;
                Service.httpPost('/question', $scope.questionForm, function (response) {
                    if (response.success) {
                        $state.go('admin.surveyList');
                        UtilityService.showToast('success', Message.getSuccessMessage('create_question'));
                    } else {
                        if (response.errors[0].message) {
                            UtilityService.showToast('error', Message.getErrorMessage('question_length_long'));
                            //  UtilityService.showToast('error',(response.errors[0].message)?response.errors[0].message:Message.getErrorMessage('api_error')); 
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }
                    $scope.questionBtn = false;
                    $scope.questionCancelBtn = false;
                }, function (error) {
                    $scope.questionBtn = false;
                    $scope.questionCancelBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };

        /*
         * Get Question list
         */
        $scope.getQuestionList = function (page) {
            $scope.questionsList = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = ($scope.selectedPageSize) ? $scope.selectedPageSize : 10;
            Service.httpGet('/question', {page: $scope.currentPage, page_size: $scope.selectedPageSize}, function (response) {
                if (response.success) {
                    $scope.questionsList = response.data.items;
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    $scope.noRecordFound = (response.data.items.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
            }, function (error) {
                $scope.listLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * Default load question list
         */
        if ($state.current.name === 'admin.surveyList') {
            $scope.getQuestionList();
        }

        /*
         * Update Question form
         */
        $scope.updateQuestion = function () {
            if ($scope.form.$valid) {
                $scope.questionBtn = true;
                $scope.questionCancelBtn = true;
                Service.httpPost('/question/update/' + $stateParams.id, $scope.questionForm, function (response) {
                    if (response.success) {
                        $state.go('admin.surveyList');
                        UtilityService.showToast('success', Message.getSuccessMessage('update_question'));
                    } else {
                        if (response.errors[0].message) {
                            UtilityService.showToast('error', Message.getErrorMessage('question_length_long'));
                            //  UtilityService.showToast('error',(response.errors[0].message)?response.errors[0].message:Message.getErrorMessage('api_error')); 
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }
                    $scope.questionBtn = false;
                    $scope.questionCancelBtn = false;
                }, function (error) {
                    $scope.questionBtn = false;
                    $scope.questionCancelBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };
        $scope.updateSurveryLink = function () {            
            if($scope.form.$valid){
                $scope.questionBtn = true;
                Service.httpPost('/question/update-survey-link', $scope.surveyForm, function (response) {
                    $scope.questionBtn = false;
                    if (response.success) {
//                        $state.go('admin.surveyList');
                        UtilityService.showToast('success', Message.getSuccessMessage('update_survey'));
                    } else {
                        console.log(response.errors[0].message);
                        if (response.errors[0].message) {
                            UtilityService.showToast('error', Message.getErrorMessage('question_length_long'));
                            //  UtilityService.showToast('error',(response.errors[0].message)?response.errors[0].message:Message.getErrorMessage('api_error')); 
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }   
                    
                }, function (error) {

                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }   
        };

        /*
         * Questions View
         */
        $scope.questionDetail = function () {
            $scope.pageLoader = true;
            $scope.detailDiv = false;
            Service.httpGet('/question/' + $stateParams.id, {expand: 'options'}, function (response) {
                if (response.success) {
                    $scope.detail = response.data;
                    $scope.setQuestionDetail($scope.detail);
                    if (response.data.options.length > 0) {
                        $scope.option = response.data.options;
                        $scope.isOptions = true;
                    } else {
                        $scope.isOptions = false;
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.pageLoader = false;
                $scope.detailDiv = true;
            }, function (error) {
                $scope.pageLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };


        $scope.getSurveyText = function() {
            Service.httpGet('/question/survey-data', {}, function(response) {
                if (response.success) {
                    $scope.surveyForm.link = response.data.link;
                    var link = response.data.link.substr(0,2);
                    if(link=='//'){
                        link = response.data.link.substr(2,response.data.link.length-1);
                        $scope.surveyForm.link  = link;
                    }
                  $scope.surveyForm.text = response.data.text;
                  $scope.surveyForm.send_in_mail = response.data.send_in_mail;
                  $scope.sendInMail = ($scope.surveyForm.send_in_mail == 'yes')?true:false;

                  console.log($scope.surveyForm);
//                    $scope.surveyMessage = response.data.message;
                    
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
        
        /*
         * Default load question detail
         */
        if ($state.current.name === 'admin.viewSurvey' || $state.current.name === 'admin.updateSurvey') {
            $scope.questionDetail();
        }

        if ($state.current.name === 'clinic.updateSurveyText') {
            $scope.getSurveyText();
        }
        

        $scope.setQuestionDetail = function (data) {
            $scope.questionForm = data;
            $scope.questionForm.options = data.options;
        };

        $scope.setSendInMail = function () {

            console.log($scope.surveyForm);
            $scope.surveyForm.send_in_mail = ($scope.sendInMail)?'yes':'no' ;
        };





        /*
         * Delete Question
         */
        $scope.deleteQuestion = function (index, id) {
            Service.bootboxConfirm('question_delete', function (response) {
                if (response) {
                    Service.httpDelete('/question', id, function (response) {
                        if (response.success) {
                            $scope.getQuestionList($scope.currentPage);
                            UtilityService.showToast('success', Message.getSuccessMessage('delete_question'));
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }, function (error) {
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    });
                }
            });
        };
    }

    angular.module('careclixApp.Question').controller('QuestionController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory','$translatePartialLoader', '$translate', QuestionController]);
}());