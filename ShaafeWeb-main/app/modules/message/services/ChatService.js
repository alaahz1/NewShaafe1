!function () {
    'use strict';

    function ChatService() {

        var chat = window.chat;
        
        
        return {
            connect: function (socketUrl) {
                chat.connect(socketUrl);
                return chat;
            }
        };
    }

    angular.module('careclixApp.Message').factory('ChatService', [ChatService]);
}();

