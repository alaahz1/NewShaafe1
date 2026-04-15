(function () {
    'use strict';
    var https = require('https');
    var fs = require('fs');
    var express = require('express');
    var app = express();
    var request = require('request');

    var url = "http://localhost:80/careclixnew/api/web/index.php/v1/";
//    var url = "http://careclix.codiant.com/api/web/index.php/v1/";
    app.use(express.static(__dirname + '/public'));

        var server = app.listen(3100);
//    var server = https.createServer({
//        key: fs.readFileSync('/etc/ssl/certs/prortc.key'),
//        cert: fs.readFileSync('/etc/ssl/certs/prortc.com.chained.crt'),
//        requestCert: true,
//        rejectUnauthorized: false
//    }, app).listen(3500);
    
    var io = require('socket.io')(server);

    var rooms = {};
    var user_list={};
    var secondary=false;
    var screenSharingUser = {socketId: '', isSharing: false};
    var all_chat_rooms = {};
    
    io.sockets.on('connection', function (socket) {
        console.log('New socket connection.');
        socket.on('check_room', function(data){
            if(rooms[data.meetingCode])
            {
                data.isEnteredWebrtc=true;
            }
            else
            {
                data.isEnteredWebrtc=false;
            }
            socket.emit('check_room', data);
        });
        
        socket.on('public_message', function (message) {
            if (message.type === 'chat') {  
                
                var options = {
                    url: url + 'message',
                    method: 'POST',
                    body: JSON.stringify(message.data),
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        // 'Content-Length': message.data.length,
                        'access-token': message.data.access_token
                    }
                };
                request(options, function (error, response, body) {
                    console.log('chat error', error);
                });
            }
            socket.broadcast.emit('public_message', message);
        });
        socket.on('join_room', function (data) {
            console.log('join room.');
            var room = data.room;
            var connections = rooms[room] = rooms[room] || [];
            var user_exist = 0;
            for (var i = 0, len = connections.length; i < len; i++) {
                if(connections[i].user_id != undefined){
                    if(connections[i].user_id == data.guest_id){
                        user_exist=1;
                    }
                }
            }
           
            if(user_exist == 1){
                socket.emit('guest_exist', {socketId: socket.id});
            }else{
            
                socket.join(room);
                socket.broadcast.to(room).emit('new_peer', {socketId: socket.id,'user_role':data.user_role,'user_id':data.guest_id,'info':data.info});
                socket.user_role=data.user_role;
                socket.user_id=data.guest_id;
                connections.push(socket);

                
                var connectionsId = [];
                for (var i = 0, len = connections.length; i < len; i++) {
                    var id = connections[i].id;
                    var user_role=connections[i].user_role;
                    var user_id=connections[i].user_id;
                    if (id !== socket.id) {
                        connectionsId.push({'id':id,'user_role':user_role,'user_id':user_id});
                    }
                }

                socket.emit('get_peers', {connections: connectionsId, socketId: socket.id,"secondary":secondary});

            }
            
            socket.on('disconnect', function () {
                console.log('disconnected');
                var connections = rooms[room];
                for (var i = 0; i < connections.length; i++) {
                    var id = connections[i].id;

                    if (id === socket.id) {
                        connections.splice(i, 1);
                        i--;
                        socket.leave(room);
                        console.log('remove_peer', {
                            socketId: socket.id
                        });
                        socket.broadcast.to(room).emit('remove_peer', {
                            socketId: socket.id
                        });
                    }
                }
            });

            socket.on('enable_secondary_camera', function () {
                secondary=true;
                socket.broadcast.to(room).emit('enable_secondary_camera', {
                    socketId: socket.id,'user_role':'secondary_camera'
                });
            });
            
            socket.on('invitee_disconnect', function () {
                 var connections = rooms[room];
                for (var i = 0; i < connections.length; i++) {
                    var id = connections[i].id;

                    if (id === socket.id) {
                        connections.splice(i, 1);
                        i--;
                        socket.leave(room);
                        console.log('remove_peer', {
                            socketId: socket.id
                        });
                        socket.broadcast.to(room).emit('remove_peer', {
                            socketId: socket.id
                        });
                    }
                }
            });


            
            socket.on('ice_candidate', function (data) {
                var client = getSocket(room, data.socketId);
                //   console.log('ice candidate.', data);
                if (client) {
                    client.emit('ice_candidate', {
                        label: data.label,
                        candidate: data.candidate,
                        socketId: socket.id,
                        isSecondary: data.isSecondary
                    });
                }
            });

            socket.on('chat', function (data) {

                var client = getSocket(room, data.socketId);

                if (client) {
                    if (data.type === 'chat') {
                        var options = {
                            url: url + 'message',
                            method: 'POST',
                            body: JSON.stringify(data.data),
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                                // 'Content-Length': message.data.length,
                                'access-token': data.data.access_token
                            }
                        };
                        request(options, function (error, response, body) {
                            console.log('chat error', error);
                        });
                    }
                    socket.broadcast.to(room).emit('chat', data);
                }
            });
            
             socket.on('private_chat', function (data) {
                var client = getSocket(room, data.socketId);               
                if (client) {
                    client.emit('private_chat', {
                        data: data,
                        socketId: socket.id
                    });
                }
            });

            socket.on('send_offer', function (data) {
                var client = getSocket(room, data.socketId);
//                console.log('send offer.', data);
                if (client) {
                    client.emit('receive_offer', {
                        sdp: data.sdp,
                        socketId: socket.id,
                        isSecondary: data.isSecondary
                    });
                }
            });
            
            socket.on('send_offer_share', function (data) {
                var client = getSocket(room, data.socketId);
//                console.log('send offer.', data);
                if (client) {
                    client.emit('receive_offer_share', {
                        sdp: data.sdp,
                        socketId: socket.id,
                        isSharing: data.isSharing
                    });
                }
            });
            
            socket.on('send_offer_stethoscope', function (data) {
                var client = getSocket(room, data.socketId);
//                console.log('send offer.', data);
                if (client) {
                    client.emit('receive_offer_stethoscope', {
                        sdp: data.sdp,
                        socketId: socket.id,
                        isStethoscope: data.isStethoscope
                    });
                }
            });
            
            socket.on('send_offer_invitee', function (data) {
                var client = getSocket(room, data.socketId);
//                console.log('send offer.', data);
                if (client) {
                    client.emit('receive_offer_invitee', {
                        sdp: data.sdp,
                        socketId: socket.id,
                        isSecondary: data.isSecondary
                    });
                }
            });

            socket.on('send_answer', function (data) {
                var client = getSocket(room, data.socketId);
               // console.log('send answer.', data);
                if (client) {
                    client.emit('receive_answer', {
                        sdp: data.sdp,
                        socketId: socket.id,
                        isSecondary: data.isSecondary
                    });
                }
            });
            socket.on('send_answer_share', function (data) {
                var client = getSocket(room, data.socketId);
               // console.log('send answer.', data);
                if (client) {
                    client.emit('receive_answer_share', {
                        sdp: data.sdp,
                        socketId: socket.id,
                        isSharing: data.isSharing
                    });
                }
            });
            
            socket.on('send_answer_invitee', function (data) {
                var client = getSocket(room, data.socketId);
               // console.log('send answer.', data);
                if (client) {
                    client.emit('receive_answer_invitee', {
                        sdp: data.sdp,
                        socketId: socket.id,
                        isSecondary: data.isSecondary
                    });
                }
            });

            socket.on('endCall', function (data) {
                socket.broadcast.to(room).emit('endCall', data);
            });

            socket.on('showWhiteBoard', function (data) {
                console.log(data);
                socket.broadcast.to(room).emit('showWhiteBoard', data);
            });

            socket.on('draw', function (data) {
                console.log(data);
                console.log(room);
                socket.broadcast.to(room).emit('draw', data.command)
            });

            socket.on('undo', function (data) {
                socket.broadcast.to(room).emit('undo', data.command)
            });
            socket.on('redo', function (data) {
                socket.broadcast.to(room).emit('redo', data.command)
            });
            
            
            socket.on('share_screen', function () {
                socket.broadcast.to(room).emit('share_screen', {
                    socketId: socket.id
                });
                screenSharingUser.socketId = socket.id;
                screenSharingUser.isSharing = true;
            });

            socket.on('stop_sharing', function () {
                socket.broadcast.to(room).emit('stop_sharing', {
                    socketId: socket.id
                });
                screenSharingUser.socketId = '';
                screenSharingUser.isSharing = false;
            });
            
            socket.on('approve', function(data){
                console.log(data);
                socket.broadcast.to(room).emit('approve',data);
            });
            socket.on('disconnectSecondCamera', function () {
                secondary=false;
                socket.broadcast.to(room).emit('disconnectSecondCamera');
            });
            
        });
   
        
              
        //*************** chat message ****************//
        
        
        socket.on('join_chat_room', function (data) {
            if(!data.room_left){
              var chat_room = data.chat_room;
              var chat_connections = all_chat_rooms[chat_room] = all_chat_rooms[chat_room] || [];
              var exist = 0;            
              for (var i = 0, len = chat_connections.length; i < len; i++) {
                      var id = chat_connections[i].id;
                      if (id == socket.id) {
                          exist=1;
                      }                    
                  }

              if(exist == 0){
                socket.join(chat_room);
                socket.user_role=data.role;
                socket.user_id=data.user_id;
                chat_connections.push(socket);
//                console.log(all_chat_rooms);
                socket.broadcast.to(chat_room).emit('new_member', {socketId: socket.id,'user_role':data.role,'user_id':data.user_id,'room':chat_room});
              }
            }
            
        });
        
        socket.on('left_chat_room', function (data) {
                var chat_room = data.chat_room;
                var connections = all_chat_rooms[chat_room];
                for (var i = 0; i < connections.length; i++) {
                    var id = connections[i].id;

                    if (id === socket.id) {
                        connections.splice(i, 1);
                        i--;
                        socket.leave(chat_room);
//                        socket.broadcast.to(chat_room).emit('disconnect_chat_room', {
//                            socketId: socket.id
//                        });
                    }
                }
            });
        

        socket.on('send:request', function (data) {
            switch(data.callingEvent){              
                case 'send:message':
                case 'send:update-room-name-and-icon':
//                    console.log('send:in-room');
                    if(all_chat_rooms[data.params.chat_room]){
                        socket.broadcast.to(data.params.chat_room).emit('receive:request', data);
                    }
                    break;
                case 'send:message-app':
                    saveMessage(data.params,function(response){
                       socket.broadcast.to(data.params.chat_room).emit('receive:request', response);
                    })
                    break;
                case 'send:update-room-name-app':
                    updateRoomName(data.params,function(response){
                       socket.broadcast.to(data.params.chat_room).emit('receive:request', response);
                    })
                    break;

                case 'send:acknowledge-read-message':
                    updateReadStatus(data.params);
                    break;
                default:
//                    console.log('default');
                        socket.broadcast.emit('receive:request', data);
                    break;
            }
        });
        
        
        socket.on('join_room_login', function (param) {
          
            var options = {
                url: url + 'chat-room/list',
                method: 'GET',
//                body: JSON.stringify(message.data),
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    // 'Content-Length': message.data.length,
                    'access-token': param.access_token
                }
            };
            request(options, function (error, response, body) { 
                  var res = JSON.parse(body);
                  if(res.success == true)
                  {
                    var data = res.data;
                    
                    for (var i = 0; i < data.length; i++)
                    {
                      
                       var join_status = (data[i].join_status === 'left') ? true : false;

                        //check clinic or clinic admin or scheduer who accepted chat and another not show chat list (only accepted member show chat).
                        if (data[i].is_not_accepted_by_me != undefined && data[i].is_not_accepted_by_me) {
                            join_status = true;
                        }// please do not use else part
                        
                        if(!join_status)
                        {
                          //console.log("join_status",join_status);
                            var chat_room = 'room_'+data[i].id;
                            var chat_connections = all_chat_rooms[chat_room] = all_chat_rooms[chat_room] || [];
                            var exist = 0;            
                            for (var j = 0;  j < chat_connections.length; j++) {
                                    var id = chat_connections[j].id;
                                    if (id == socket.id) {
                                        exist=1;
                                    }                    
                                }
                            if(exist == 0){
                              socket.join(chat_room);
                              socket.user_role=param.role;
                              socket.user_id=param.user_id;
                              chat_connections.push(socket);
                              socket.broadcast.to(chat_room).emit('new_member', {socketId: socket.id,'user_role':param.role,'user_id':param.user_id,'room':chat_room});
                            }
                          }
                        
                    }
                  
                  }
            })
          
           
        });
          
        //*************** chat message ****************//


       


    });
    /**
     * call save message api
     * @param {type} data
     * @param {type} callback
     */
    function saveMessage(data, callback){
      var options = {
        url: url + 'chat-room/send-message',
        method: 'POST',
        body: JSON.stringify({room_id: data.room_id, message: data.message}),
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            // 'Content-Length': message.data.length,
            'access-token': data.access_token
        }
      };
      request(options, function (error, response, body) { 
            var res = JSON.parse(body);
            if(res.success == true)
            {
              var requestParam = {callingEvent:'',callbackEvent:'',params:''};
              requestParam.callingEvent = 'send:message-app';
              requestParam.callbackEvent = 'receive:message';
              requestParam.params = {chat_room: 'room_' + data.room_id, message: res.data};
              callback(requestParam);
            }
      })
    }
    
    function updateRoomName(data, callback){
      var options = {
        url: url + 'chat-room/update-room-name' + '/' +data.room_id,
        method: 'PUT',
        body: JSON.stringify({room_name: data.new_room_name}),
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            // 'Content-Length': message.data.length,
            'access-token': data.access_token
        }
      };
      request(options, function (error, response, body) { 
            var res = JSON.parse(body);
            if(res.success == true)
            {
              var requestParam = {callingEvent:'',callbackEvent:'',params:''};
              requestParam.callingEvent = 'send:update-room-name';
              requestParam.callbackEvent = 'receive:update-room-name-and-icon';
              requestParam.params = {chat_room: 'room_' + data.room_id, message: res.data,room_name:data.new_room_name};
              callback(requestParam);

            }
      })
    }
    function updateReadStatus(data){
      var options = {
        url: url + 'chat-room/update-un-read-count',
        method: 'GET',
        body: JSON.stringify({room_id:data.room_id}),
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            // 'Content-Length': message.data.length,
            'access-token': data.access_token
        }
      };
      request(options, function (error, response, body) { 
            var res = JSON.parse(body);
            if(res.success == true)
            {
              
            }
      })
    }

    function getSocket(room, id) {
        var connections = rooms[room];
        if (!connections) {
            return;
        }

        for(var i = 0; i < connections.length; i++) {
            var socket = connections[i];
            if (id === socket.id) {
                return socket;
            }
        }
    }
    
    
    
})();

