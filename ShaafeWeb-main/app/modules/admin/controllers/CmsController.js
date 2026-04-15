!(function () {
    'use strict';

    function CmsController($scope, $rootScope, $state, $stateParams, $timeout, AdminService, UtilityFactory, UtilityService, Service, $translatePartialLoader) {

        $scope.cmsList = [];
        $scope.faqList = [];
        $scope.listLoader = false;
        $scope.cmsBtn = false;
        $scope.pageLoader = false;
        $scope.detailDiv = true;
        $scope.noRecordFound = false;
        $scope.cmsUpdateForm = {'en': {'title': '', content: ''}, 'ar': {'title': '', content: ''}};
        $scope.faqForm = {'en': {'question': '', answer: ''}, 'ar': {'question': '', answer: ''}};
        $scope.currentState = $state.current.name;
        $scope.isEnContentError = false;
        $scope.isArContentError = false;

        $scope.options = {
            language: 'en',
            allowedContent: true,
            entities: false
        };
        $scope.options1 = {
            language: 'ar',
            allowedContent: true,
            entities: false
        };

        $scope.getCmsPages = function () {
            $scope.listLoader = true;
            Service.httpGet('/cms', {}, function (response) {
                if (response.success) {
                    $scope.cmsList = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                 $scope.noRecordFound = (response.data.length) ? false : true;
                $scope.listLoader = false;
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }


        $scope.cmsDetail = function () {
            $scope.pageLoader = true;
            $scope.detailDiv = false;
            Service.httpGet('/cms/detail/' + $stateParams.id, {
            }, function (response) {
                if (response.success) {
                    if (!response.data) {
                        $scope.redirectToListing();
                    }
                    $.each(response.data, function (key, val) {
                        if (val.language.language_code === 'en') {
                            $scope.cmsUpdateForm.en.title = val.title;
                            $scope.cmsUpdateForm.en.content = val.content;
                        }
                        if (val.language.language_code === 'ar') {
                            $scope.cmsUpdateForm.ar.title = val.title;
                            $scope.cmsUpdateForm.ar.content = val.content;
                        }
                    });
                    $scope.pageLoader = false;
                    $scope.detailDiv = true;

                } else {
                    $scope.redirectToListing();
                }
                $scope.pageLoader = false;
                $scope.detailDiv = true;
            }, function (error) {
                $scope.pageLoader = false;
                $scope.pageNotFound();
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        /**
         * Update Cms
         * @returns {undefined}
         */
        $scope.updateCms = function () {
            
            if ($scope.form.$valid) {
                $scope.cmsBtn = true;
                 Service.httpPost('/cms/update-cms/'+$stateParams.id, {
                    'formData': $scope.cmsUpdateForm
                }, function (response) {
                    $scope.cmsBtn = false;
                    if (response.success) {
                        $scope.redirectToListing();
                    }  
                }, function (error) {
                   $scope.cmsBtn = false;
                   UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        } 
        
        $scope.onReady = function () {
             
        };
        /**
         * Get list of faq
         * @returns {undefined}
         */
        $scope.getFaq = function () {
            $scope.listLoader = true;
            Service.httpGet('/cms/faq', {}, function (response) {
                if (response.success) {
                    $scope.faqList = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
                
                $scope.noRecordFound = (response.data.length) ? false : true; 
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }
        /**
         * Create Faq
         * @returns {undefined}
         */
        $scope.createFaq = function () {
            
            if ($scope.form.$valid) {
                $scope.cmsBtn = true;
                 Service.httpPost('/cms/create-faq', {
                    'formData': $scope.faqForm
                }, function (response) {
                    $scope.cmsBtn = false;
                    if (response.success) {
                        $state.go('admin.faq');
                    }  
                }, function (error) {
                   $scope.cmsBtn = false;
                   UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }
        /**
         * Faq detail
         * @returns {undefined}
         */
        $scope.faqDetail = function () {
            $scope.pageLoader = true;
            $scope.detailDiv = false;
            Service.httpGet('/cms/faq-detail/' + $stateParams.id, {
            }, function (response) {
                if (response.success) {
                    if (!response.data) {
                        $state.go('admin.faq');
                    }
                    $.each(response.data, function (key, val) {
                        if (val.language.language_code === 'en') {
                            $scope.faqForm.en.question = val.question;
                            $scope.faqForm.en.answer = val.answer;
                        }
                        if (val.language.language_code === 'ar') {
                            $scope.faqForm.ar.question = val.question;
                            $scope.faqForm.ar.answer = val.answer;
                        }
                    });
                    $scope.pageLoader = false;
                    $scope.detailDiv = true;

                } else {
                    $scope.redirectToListing();
                }
                $scope.pageLoader = false;
                $scope.detailDiv = true;
            }, function (error) {
                $scope.pageLoader = false;
                $scope.pageNotFound();
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        /**
         * Update Faq
         * @returns {undefined}
         */
        $scope.updateFaq = function () {
            if ($scope.form.$valid) {
                $scope.cmsBtn = true;
                 Service.httpPost('/cms/update-faq/'+$stateParams.id, {
                    'formData': $scope.faqForm
                }, function (response) {
                    $scope.cmsBtn = false;
                    if (response.success) {
                        $state.go('admin.faq');
                    }  
                }, function (error) {
                   $scope.cmsBtn = false;
                   UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }

        if ($state.current.name === 'admin.faq') {
            $scope.getFaq();
        }
        if ($state.current.name === 'admin.cms') {
            $scope.getCmsPages();
        }

        if ($state.current.name === 'admin.editCms') {
            $scope.cmsDetail();
        }
        if ($state.current.name === 'admin.editFaq') {
            $scope.faqDetail();
        }

        $scope.redirectToListing = function () {
            $state.go('admin.cms');
        };

    }

    angular.module('careclixApp.Admin').controller('CmsController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', 'AdminService', 'UtilityFactory', 'UtilityService', 'Service', '$translatePartialLoader', CmsController]);
}());