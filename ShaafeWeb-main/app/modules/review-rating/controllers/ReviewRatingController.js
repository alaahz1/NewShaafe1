
!(function() {
    'use strict';

    function ReviewRatingController($scope, $rootScope, $state, $stateParams, $timeout, $ngBootbox, Service, UtilityService,$translatePartialLoader) {
        
        $translatePartialLoader.addPart('review-rating');
        
        $scope.doctorReviewRatings = [];
        $scope.doctorProfile = {};
        $scope.currentPage = 1;
        $scope.max = 5;
        $scope.mapData = {};
        $scope.isReadonly = false;
        $scope.reviewRatingBtn = false;
         $scope.reviewFormObj = {review: '', rating: 0, doctor_id: ''};
        if ($rootScope.userRole === 'doctor') {
            $scope.doctorId = $scope.user.doctors[0].id;
        } else {
            $scope.doctorId = $stateParams.id;
        }
        /*
         * Doctor Review list 
         */
        $scope.doctorReviews = function(isLoad) {
            if (isLoad) {
                $scope.currentPage = 1;
                $scope.doctorReviewRatings = [];
            }

            $scope.listLoader = true;
            $scope.loadMoreBtn = true;
            Service.httpGet('/doctor/' + $scope.doctorId + '/review-ratinges', {page: $scope.currentPage, expand: 'patient'}, function(response) {
                if (response.success) {
                    angular.forEach(response.data.items, function(data) {
                        data.patient.user.age = UtilityService.calculateAge(data.patient.user.date_of_birth);
                        $scope.doctorReviewRatings.push(data);
                    });
                    console.log($scope.doctorReviewRatings);
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    $scope.currentPage++;
                    $scope.showListPagination = ($scope.pagination.totalItems === $scope.doctorReviewRatings.length) ? false : true;
                    $scope.noRecordFound = (response.data.items.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.loadMoreBtn = false;
                $scope.listLoader = false;
            }, function(error) {
                $scope.loadMoreBtn = false;
                $scope.listLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        
        $scope.isReviewRating = function(id) {
            console.log("docId ",id);
            Service.httpGet('/patient/is-rating-review/' + id, {}, function (response) {
                console.log("response ",response);
                if (response.data) {
                    $scope.reviewRatingBtn = false;
                } else {
                    $scope.reviewRatingBtn = true;
                }
                
            }, function (error) {  
                
            });
        };
        
        if ($state.current.name === 'doctor.viewUserReviewRating' || $state.current.name === 'patient.doctorReviewRatings') {
            
            $scope.doctorReviews(true);
        }
        /*
         * LoadMore Review list
         */
        $scope.loadMorePastList = function() {
            $scope.loadMoreBtn = true;
            $scope.doctorReviews(false);
        };
        
        /**
         * function will use for patient to get doctor profile details
         * @param {type} doctorId
         * @returns {doctor profile detail}
         */
        $scope.doctorProfile = function() {
            $scope.pageLoader = true;
            $scope.detailDiv = false;
            Service.httpGet('/doctor/' + $stateParams.id, {}, function (response) {
                if (response.success) {
                    $scope.doctorProfile = response.data;
                    $scope.mapData = {lat: ((response.data.address.length) ? response.data.address[0].lat : ''),
                        long: ((response.data.address.length) ? response.data.address[0].long : '')}
                } else {
                    UtilityService.showToast('error', response.errors[0].message[0].message);
                    $state.go('patient.doctorListing');
                }
                $scope.detailDiv = true;
                $scope.pageLoader = false;
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        if ($state.current.name === 'patient.doctorReviewRatings' && $stateParams.id) {
            $scope.isReviewRating($stateParams.id);
            $scope.doctorProfile();
        }
        
         $scope.getSpecialities = function (data) {
            var speciality = '';
            if (data) {
                data.forEach(function (val) {
                    var speciality_name = (val.speciality_id.id) ? val.speciality_id.name : '';
                    speciality += speciality_name + ', ';
                });
                return speciality.replace(/,\s*$/, "");
            }
        };
        
         /*
         * Submit Review
         */
        $scope.submitReview = function() {
            if ($scope.ratingForm.$valid) {
                $scope.reviewBtn = true;
                $scope.reviewForm.doctor_id = $scope.doctorId;
                Service.httpPost('/patient/review', $scope.reviewForm, function(response) {
                    if (response.success) {
                        $scope.isReviewRating($scope.doctorId);
                        $scope.doctorReviews(true);
                        UtilityService.showToast('success', Message.getSuccessMessage('submit_review'));
                    } else {
                        UtilityService.showToast('error', ((response.errors) ? response.errors.message : Message.getErrorMessage('api_error')));
                    }
                    $scope.resetReviewForm();
                    $scope.reviewBtn = false;
                }, function(error) {
                    $scope.reviewBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };
        
         /*
         * Reset Review Form
         */
        $scope.resetReviewForm = function() {
            $scope.reviewForm = angular.copy($scope.reviewFormObj);
            $scope.ratingField ='';
            UtilityService.angularElementByID("review-modal").modal('hide');
            $scope.ratingForm.$setPristine();
            $scope.ratingForm.$setUntouched();
        };
         /*
         * Close and Reset Review Form
         */
        $scope.closeForm = function(){
           $scope.reviewForm = angular.copy($scope.reviewFormObj);
           $scope.ratingField ='';
           $scope.ratingForm.$setPristine();
           $scope.ratingForm.$setUntouched();
       }
       
    }
    angular.module('careclixApp.ReviewRating').controller('ReviewRatingController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$ngBootbox', 'Service', 'UtilityService','$translatePartialLoader', ReviewRatingController]);
}());