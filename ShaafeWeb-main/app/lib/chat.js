!(function() {
    'use strict';

    var chat;
    if ('undefined' === typeof module) {
        chat = this.chat = {};
    } else {
        chat = module.exports = {};
    }
    chat.socket = null;
    chat._events = {};
    
    /**
     * @descA this function is used to call form angular controller 
     */
    chat.on = function(eventName, callback) {
        chat._events[eventName] = chat._events[eventName] || [];
        chat._events[eventName].push(callback);
    };

    /**
     * @this function is used to emit angular controller functions 
     */
    chat.emit = function(eventName) {
        var events = chat._events[eventName];
        var args = Array.prototype.slice.call(arguments, 1);
        if (!events) {
            return;
        }
        for (var i = 0, len = events.length; i < len; i++) {
            events[i].apply(null, args);
        }
    };
    

    
    /**
     * @descA this function is used to connect socket for chat module 
     */
    chat.connect = function(server) {

        chat.socket = io.connect(server);
        
        /**
         * @desc common event 
         */
        chat.socket.on('receive:request', function(data) {
            console.log('receive:request')
            chat.emit('receive:request:on:base',data);
        });
        
        chat.socket.on('new_member',function(data) {
            console.log('new_member',data);
        });

    };
    /**ss
     * @descA thsi function is used to emit joinChatRoom
     */
    chat.joinChatRoom = function(room,user_id,role,leftStatus) {
        console.log('join',leftStatus)
        chat.socket.emit('join_chat_room', {"chat_room": 'room_'+room,"user_id":user_id,"role":role,"room_left":leftStatus});     
    }
    
    /**
     * @descA thsi function is used to emit joinChatRoom
     */
    chat.joinRoomLogin = function(user_id,user_role,access_token) {
        chat.socket.emit('join_room_login', {"user_id":user_id,"role":user_role,"access_token":access_token});     
    }
    
    /**
     * @descS this function is used to left ChatRoom
     */
    chat.leftChatRoom = function(room) {
        chat.socket.emit('left_chat_room', {"chat_room": 'room_'+room});     
    }
    
        
    /**
     * @descA common function for call node event
     */
    
    chat.request = function(data){
        console.log('send:request');
        chat.socket.emit('send:request',data)
    }

}).call(this);

