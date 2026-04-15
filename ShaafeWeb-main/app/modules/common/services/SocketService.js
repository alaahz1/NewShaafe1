(function () {
    'use strict';

    function SocketService() {

        var prortc = window.prortc;
        
        
        return {
            connect: function (socketUrl, room,user_role,guestId,info) {
                if (!room) {
                    prortc.connect(socketUrl, room);
                } else {
                    console.log("socket service",room);
                    prortc.joinRoom(socketUrl,room,user_role,guestId,info);
                }
            },
            call: function (callback) {
                prortc.createStream({
                    'video': true,
                    'audio': true
                }, function (stream) {
                    callback(stream);
                });
            },
            prortc: function () {
                return prortc;
            }
        };
    }

    angular.module('careclixApp').factory('SocketService', [SocketService]);
})();

