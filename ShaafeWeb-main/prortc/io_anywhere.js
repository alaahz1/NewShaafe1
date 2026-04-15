(function () {
    'use strict';
    var https = require('https');
    var fs = require('fs');
    var express = require('express');
    var app = express();
    var request = require('request');

//    var url = "http://localhost:80/careclix/api/web/index.php/v1/";
    var url = "https://anywhere.careclix.com/api/web/index.php/v1/";

    app.use(express.static(__dirname + '/public'));

//    var server = app.listen(3100);



    var server = https.createServer({
        key: fs.readFileSync('/etc/nginx/ssl/anywhere.key'),
        cert: fs.readFileSync('/etc/nginx/ssl/anywhere.chained.crt'),
        requestCert: true,
        rejectUnauthorized: false,
passphrase:'anywhere'
    }, app).listen(3100);

    var io = require('socket.io')(server);

    var rooms = {};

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
          //  console.log(message);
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
                request(options, function (error, response, body){
                  //  console.log('chat error', error);
                });
            }
            socket.broadcast.emit('public_message', message);
        });
        socket.on('join_room', function (data) {
            // console.log('join room.', data);
            var room = data.room;
            var connections = rooms[room] = rooms[room] || [];

            socket.join(room);
            socket.broadcast.to(room).emit('new_peer', {socketId: socket.id});

            connections.push(socket);

            var connectionsId = [];
            for (var i = 0, len = connections.length; i < len; i++) {
                var id = connections[i].id;

                if (id !== socket.id) {
                    connectionsId.push(id);
                }
            }
            socket.emit('get_peers', {connections: connectionsId, socketId: socket.id});


            socket.on('disconnect', function () {
                var connections = rooms[room];
                for (var i = 0; i < connections.length; i++) {
                    var id = connections[i].id;

                    if (id === socket.id) {
                        connections.splice(i, 1);
                        i--;
                        socket.leave(room);
                        socket.broadcast.to(room).emit('remove_peer', {
                            socketId: socket.id
                        });
                    }
                }
            });

            socket.on('enable_secondary_camera', function () {
                socket.broadcast.to(room).emit('enable_secondary_camera', {
                    socketId: socket.id
                });
            });
            
            socket.on('share_screen', function () {		
                socket.broadcast.to(room).emit('share_screen', {		
                    socketId: socket.id		
                });		
            });		
            socket.on('stop_sharing', function () {		
                socket.broadcast.to(room).emit('stop_sharing', {		
                    socketId: socket.id		
                });		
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
               
                if (client){
                    if(data.type === 'chat') {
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
                        request(options, function (error, response, body){
                         //   console.log('chat error', error);
                        });
                    }
                  //  console.log(room);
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
                //  console.log('send offer.', data);
                if (client) {
                    client.emit('receive_offer', {
                        sdp: data.sdp,
                        socketId: socket.id,
                        isSecondary: data.isSecondary
                    });
                }
            });

            socket.on('send_answer', function (data) {
                var client = getSocket(room, data.socketId);
                //    console.log('send answer.', data);
                if (client) {
                    client.emit('receive_answer', {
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
              //  console.log(data);
                socket.broadcast.to(room).emit('showWhiteBoard', data);
            });

            socket.on('draw', function (data) {
              //  console.log(data);
             //   console.log(room);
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
            });

            socket.on('stop_sharing', function () {
                socket.broadcast.to(room).emit('stop_sharing', {
                    socketId: socket.id
                });
            });
            
            socket.on('approve', function(data){		
               // console.log(data);		
                socket.broadcast.to(room).emit('approve',data);		
            });	
            
            socket.on('disconnectSecondCamera', function () {		
                socket.broadcast.to(room).emit('disconnectSecondCamera');		
            });		
            
        });
    });


    function getSocket(room, id) {
        var connections = rooms[room];
        if(!connections){
            return;
        }

        for (var i = 0; i < connections.length; i++) {
            var socket = connections[i];
            if (id === socket.id) {
                return socket;
            }
        }
    }
})();

