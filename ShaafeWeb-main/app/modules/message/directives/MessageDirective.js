!(function () {
    'use strict';
    angular.module('careclixApp')
    .directive("instantMessage", function () {
        return {
            restrict: "E",
            templateUrl: "modules/message/views/instant-message.html",
            controller: "MessageController"
        };
    })
    .directive('messagechatList', ['$window', function ($window) {
        return{
            restrict: 'A',
            scope: {
                scrollCallback: "&",
            },
            replace: true,
            link: function (scope, elem, attrs) {
                angular.element("#chatListing").mCustomScrollbar({
                    theme: "minimal-dark",
                    callbacks: {
                        onScroll : function(){
                        	// console.log('onScroll',this.mcs)
                        	if(this.mcs.topPct < 10){
                        		scope.scrollCallback();
                        		// angular.element("#chatListing").mCustomScrollbar("scroll",scroll,{});
                        		// angular.element("#chatListing").scrollTop(firstMsg.offset().top);
                        			
                        	}	
                        }
                    }
                });                            
            }
        };
    }])
    .directive('sidemessageList', ['$window', function ($window) {
        return{
            restrict: 'A',
            scope: {
                scrollCallback: "&",
            },
            replace: true,
            link: function (scope, elem, attrs) {
                angular.element("#sideMessageList").mCustomScrollbar({
                    theme: "minimal-dark",
                    callbacks: {
                        onScroll : function(){
                            // console.log('onScroll',this.mcs)
                            if(this.mcs.topPct < 10){
                                scope.scrollCallback();
                                // angular.element("#chatListing").mCustomScrollbar("scroll",scroll,{});
                                // angular.element("#chatListing").scrollTop(firstMsg.offset().top);
                                    
                            }   
                        }
                    }
                });                            
            }
        };
    }])

})();


          