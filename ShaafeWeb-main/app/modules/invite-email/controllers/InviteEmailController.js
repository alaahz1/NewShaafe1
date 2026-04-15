!(function () {
    'use strict';

    function InviteEmailController($scope, $rootScope, $state, $stateParams, $timeout, $filter, AdminService, Service, UtilityService, UtilityFactory,$translatePartialLoader) {
       
        $translatePartialLoader.addPart('doctor');
        $scope.state = $state.current.name;
        $scope.emailInviteForm = angular.copy(AdminService.emailInviteForm);
        $scope.emailInviteFormCopy = angular.copy(AdminService.emailInviteForm);
        $scope.currentPage = 1;
        $scope.detailDiv = true;

        /*
         * Create Question
         */
        $scope.createEmailInvite = function () {
            $scope.submitted = true;
            if ($scope.form.$valid) {
                $scope.inviteBtn = true;
                Service.httpPost('/doctor-invite-email', $scope.emailInviteForm, function (response) {
                    if (response.success) {
                        $scope.getInviteEmailList();
                        $timeout(function () {
                            $scope.emailInviteForm = $scope.emailInviteFormCopy;
                            $scope.resetForm();//Reset Form
                        }, 500);
                        UtilityService.showToast('success', Message.getSuccessMessage('create_emailinvite'));
                    } else {
                        console.log(response);
                        UtilityService.showToast('error', response.errors.message);
                    }
                    $scope.inviteBtn = false;
                }, function (error) {
                    $scope.inviteBtn = false;
                     UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };
        /*
         * Reset Form
         */
        $scope.resetForm = function() {
            $scope.form.$setPristine();
            $scope.form.$setUntouched();
        };

        /*
         * Get invite email list
         */
        $scope.getInviteEmailList = function (page) {
            $scope.inviteEmailList = [];
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = ($scope.selectedPageSize) ? $scope.selectedPageSize : 10;
            Service.httpGet('/doctor-invite-email', {page: $scope.currentPage, page_size: $scope.selectedPageSize}, function (response) {
                if (response.success) {
                    $scope.inviteEmailList = response.data.items;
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
        if ($state.current.name === 'doctor.inviteemail') {
            $scope.getInviteEmailList();
        }
        /*
         * Delete Question
         */
        $scope.deleteEmailInvite = function (index, id) {
            Service.bootboxConfirm('emailInvite_delete', function (response) {
                if (response) {
                    Service.httpDelete('/doctor-invite-email', id, function (response) {
                        if (response.success) {
                            $scope.getInviteEmailList($scope.currentPage);
                            UtilityService.showToast('success', Message.getSuccessMessage('delete_emailinvite'));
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

    angular.module('careclixApp.InviteEmail').controller('InviteEmailController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory','$translatePartialLoader' ,InviteEmailController]);
}());