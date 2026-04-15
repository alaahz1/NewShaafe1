!(function(){
 "use strict"
 
 angular.module('careclixApp').factory('accessControl', ['$q','$log','$rootScope','$injector',function($q,$log,$rootScope,$injector) {  
    var accessControl={
       // optional method
       'request': function(config) {
            var UtilityService = $injector.get('UtilityService');
            var lang = UtilityService.getCookie('language');
              config.headers["access-token"] = UtilityService.getUserAccessToken();
              config.headers["language"] = lang || 'en';
            return config;
       },

       // optional method
      'requestError': function(rejection) {
//         $log.debug('requestError');
          return $q.reject(rejection);
       },



       // optional method
       'response': function(response) {
               return response;
       },

       // optional method
      'responseError': function(rejection) {
            if (rejection.status === 401 || rejection.status === 403) {
                  $rootScope.$broadcast('unauthorized');
            }
           return $q.reject(rejection);
         
       }
     };

    return accessControl;
}]);
 
 
 
 angular.module('careclixApp').config(['$httpProvider', function($httpProvider) {  
    $httpProvider.interceptors.push('accessControl');
}]);
 
    
}());