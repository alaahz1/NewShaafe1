
!(function () {
    'use strict';

    function ExternalLinksController($scope, $rootScope, $state, $stateParams, $timeout, $window, $ngBootbox, appConstant, Service, UtilityService, SocketService, FabricService, $location) {

    	$scope.message = "Please Wait...";
        var queryParams = $location.search();
        console.log(queryParams);

        $scope.getCsvDownloadLink = function (id){

        	if(id){
	        	Service.httpGet('/external-links/get-error-csv', {id: id}, function (response) {
	                if (response.success) {
	                    $timeout(function () {
	                    	console.log(response.data);
	                        $scope.message = "External download page!";
	                        $scope.download(response.data);
	                    }, 500);

	                } else {
	                	$scope.message="Expired Link!"
	                    
	                }
	            }, function (error) {
	                $scope.message="Somethig went wrong."
	            });
        	}
        }

        $scope.download = function (data) {
            var link = document.createElement('a');
            link.href = data.link;
            // link.download = data.original_name;
            link.dispatchEvent(new MouseEvent('click'));
        }

        $scope.getCsvDownloadLink(queryParams.id);

    }
    angular.module('careclixApp.ExternalLinks').controller('ExternalLinksController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$window', '$ngBootbox', 'appConstant', 'Service', 'UtilityService', 'SocketService', 'FabricService', '$location', ExternalLinksController]);
}());