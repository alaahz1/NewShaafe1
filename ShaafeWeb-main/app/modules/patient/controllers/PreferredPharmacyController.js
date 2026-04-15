!(function() {
    'use strict';

    function PreferredPharmacyController($scope, $rootScope, $state, $stateParams, $timeout, $filter, AdminService, Service, UtilityService, UtilityFactory,$translatePartialLoader) {
        
        /**
         *  @var 
         */
        $scope.patientPharmacyList = [];
        $scope.listPLoader = false;
        $scope.noPRecordFound = false;
        $scope.currentPPage = 1;
        $scope.selectedPPageSize =10;
        $scope.searchPKey = '';

        /**
         *  @var 
         */
        $scope.pharmacyList = [];
        $scope.listPpLoader = false;
        $scope.noPpRecordFound = false;
        $scope.currentPpPage = 1;
        $scope.selectedPpPageSize =10;
        $scope.searchPpKey = '';

        /**
         * @var 
         */
        $scope.isNewPharmacyAdded = false;

        
        $scope.$on("CallGetPreferredPharmacy", function(){
            $scope.searchPKey = '';
            $scope.getPreferredPharmacy(1);
        });

        /**
         * - get patient prferred pharmacies of easy script
         */
        $scope.getPreferredPharmacy = function (page){
            $scope.patientPharmacyList = [];
            $scope.listPLoader = true;
            $scope.noPRecordFound = false;
            $scope.currentPPage = (!page) ? $scope.currentPPage : page;
            $scope.selectedPPageSize = 10;

            Service.httpGet('/eprescribe/get-patient-eazyscript-pharmacies', {page: $scope.currentPPage, page_size: $scope.selectedPPageSize, search: $scope.searchPKey,patient_id:$stateParams.id
            }, function (response) {
                if (response.success) {
                    $scope.patientPharmacyList = response.data.items;
                    $scope.pPagination = UtilityService.pagination(response.data._meta);
                    $scope.noPRecordFound = (response.data.items.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listPLoader = false;
            }, function (error) {
                $scope.listPLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });

        }

        /**
         * get all pharmacies
         */
         $scope.getPharmacy = function (page){

            $scope.pharmacyList = [];
            $scope.listPpLoader = true;
            $scope.noPpRecordFound = false;
            $scope.currentPpPage = (!page) ? $scope.currentPpPage : page;
            $scope.selectedPpPageSize = 10;

            Service.httpGet('/eprescribe/getall-eazyscript-pharmacies', {page: $scope.currentPpPage, page_size: $scope.selectedPpPageSize, search: $scope.searchPpKey,patient_id:$stateParams.id
            }, function (response) {
                if (response.success) {
                    $scope.pharmacyList = response.data.items;
                    $scope.pPpagination = UtilityService.pagination(response.data._meta);
                    $scope.noPpRecordFound = (response.data.items.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listPpLoader = false;
            }, function (error) {
                $scope.listPpLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });

        }

        /**
         * - open add pharmacy
         */
        $scope.openAddPharmacyForm = function (){

            $scope.isNewPharmacyAdded = false;
            UtilityService.angularElementByID('addPharmacyModal').modal('show');
            $timeout(function() {
                if(!($scope.pharmacyList.length>0)){
                    $scope.getPharmacy(1);
                }
            }, 1000);
        }

        /**
         * -add pharmacy 
         */
        $scope.addPharmacy = function(pharmacy_id){
            if(pharmacy_id){
                $scope.addPpLoader = true;
                Service.httpGet('/eprescribe/add-patient-eazyscript-pharmacies', {pharmacy_id: pharmacy_id,patient_id:$stateParams.id
                }, function (response) {
                    if (response.success) {
                        
                        UtilityService.showToast('success', $filter('translate')('PHARMACY_ADDED_SUCCESSFULLY'));
                        $scope.isNewPharmacyAdded = true;

                        $scope.toggleIsAdded(pharmacy_id);
                        
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.addPpLoader = false;
                }, function (error) {
                    $scope.addPpLoader = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }

        /**
         * - close add pharmacy modal
         */
        $scope.closeAddPmodal = function (){
            UtilityService.angularElementByID('addPharmacyModal').modal('hide');
            if($scope.isNewPharmacyAdded){
                $scope.getPreferredPharmacy(1);
            }
        }

        /**
         * remove pharmacy 
         */
        $scope.removePharmacy = function(pharmacy_id){
            if(pharmacy_id){
                Service.bootboxConfirmCustomMsg($filter('translate')('ARE_YOU_SURE_YOU_WOULD_LIKE_TO_REMOVE_THIS_PHARMACY'), function (response) {
                    if (response) {

                        var removeIndex = $scope.patientPharmacyList.findIndex( function(obj) {
                            return obj.id == pharmacy_id;
                        });

                        $scope.removePpLoader = true;
                        $scope.listPLoader = true;
                        Service.httpGet('/eprescribe/remove-patient-eazyscript-pharmacies', {pharmacy_id: pharmacy_id,patient_id:$stateParams.id
                        }, function (response) {
                            if (response.success) {
                                
                                UtilityService.showToast('success', $filter('translate')('PHARMACY_REMOVED_SUCCESSFULLY'));
                                $scope.getPreferredPharmacy()
                                $scope.toggleIsAdded(pharmacy_id);
                                
                            } else {
                                UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                            }
                            $scope.removePpLoader = false;
                            $scope.listPLoader = false;
                        }, function (error) {
                            $scope.removePpLoader = false;
                            $scope.listPLoader = false;
                            UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                        });
                    }

                });
                
            }
        }

        /*
         *
         */
        $scope.toggleIsAdded = function(pharmacy_id){
            if(pharmacy_id){
                $scope.pharmacyList = $scope.pharmacyList.map(function(obj){
                    if(obj.id == pharmacy_id){
                        obj.is_added = !obj.is_added;
                    }
                    return obj;
                })
            }
        }


    }

    angular.module('careclixApp.Patient').controller('PreferredPharmacyController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory', '$translatePartialLoader',PreferredPharmacyController]);
}());