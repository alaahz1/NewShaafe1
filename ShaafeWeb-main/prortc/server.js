(function() {
    'use strict';
    var express = require('express');
    var https = require('https');
    var fs = require('fs');
    var request = require('request');
    var app = express();
    var roomList = [];
    var waitingRoomList = [];
    var userList = [];
    var messages = [];
    var lockedRooms = [];
    var waitingList = [];
    var url = "http://localhost:80/careclix/api/web/index.php/v1/";
    //  var url="https://careclix.codiant.com/api/web/index.php/v1/";
    app.use(express.static(__dirname + '/public'));
    /*var server = https.createServer({
     key: fs.readFileSync('D:\\xampp\\apache\\conf\\ssl.key\\server.key'),
     cert: fs.readFileSync('D:\\xampp\\apache\\conf\\ssl.crt\\server.crt')
     }, app).listen(3300);*/

    var server = https.createServer({
        key: fs.readFileSync('/etc/ssl/certs/prortc.key'),
        cert: fs.readFileSync('/etc/ssl/certs/prortc.com.chained.crt'),
        requestCert: true,
        rejectUnauthorized: false
    }, app).listen(3100);


    var server = app.listen(3300);
    var io = require('socket.io')(server);
    function removeUser(userId) {
        var length = userList.length;
        if (userId && length) {
            var start;
            for (start = 0; start < length; start++) {
                var object = userList[start];
                if (object.id === userId) {
                    userList.splice(start, 1);
                    console.log(userId + ' User removed from userlist');
                    break;
                }
            }
        }
    }

    function findClientsSocket(roomId, namespace) {
        var res = []
                // the default namespace is "/"
                , ns = io.of(namespace || "/");

        if (ns) {
            for (var id in ns.connected) {
                if (roomId) {
                    var index = ns.connected[id].rooms.indexOf(roomId);
                    if (index !== -1) {
                        res.push(ns.connected[id]);
                    }
                } else {
                    res.push(ns.connected[id]);
                }
            }
        }
        return res;
    }


    function ManageRoom(room, user, socketId)
    {
        var length = roomList.length;
        if (room && length) {
            var start;
            for (start = 0; start < length; start++) {

                //  console.log('room name', roomList[start]);
                // console.log('user list', roomList[start].users);

                if (roomList[start].room == room)
                {
                    console.log('roomList[start].room', roomList[start].room);
                    roomList[start].users.push(user);
                    roomList[start].idies.push(socketId);
                }
                else
                {
                    console.log('push in room list');
                    roomList.push({room: room, users: [user], idies: [socketId]});
                }
            }
        }
        else
        {
            console.log('push in room list');
            roomList.push({room: room, users: [user], idies: [socketId]});
        }
    }

    function ManageWaitingRoomList(message)
    {
        if (waitingRoomList.length)
        {
            var check = false;
            for (var i = 0; i < waitingRoomList.length; i++)
            {
                console.log('first loop', i, waitingRoomList[i]);
                if (waitingRoomList[i].doctor_id == message.to)
                {
                    var appIdCheck = false;
                    for (var j = 0; j < waitingRoomList[i].list.length; j++)
                    {
                        if (waitingRoomList[i].list[j].appointmentId == message.appId)
                        {
                            console.log("appIdCheck true");
                            if (Object.keys(waitingRoomList[i].list[j].patient).length === 0)
                            {
                                waitingRoomList[i].list[j].patient = message.fromUser;
                            }
                            appIdCheck = true
                        }
                    }
                    if (!appIdCheck)
                    {
                        waitingRoomList[i].list.push({appointmentId: message.appId, patient: message.fromUser});
                    }
                    check = true;
                }
            }
            if (!check)
            {
                waitingRoomList.push({doctor_id: message.to, list: [{appointmentId: message.appId, patient: message.fromUser}]});
            }
        }
        else
        {
            waitingRoomList.push({doctor_id: message.to, list: [{appointmentId: message.appId, patient: message.fromUser}]});
        }
    }

    function search(nameKey, myArray) {
      
        for (var i = 0; i < myArray.length; i++) {
            if (myArray[i].room === nameKey) {
                return myArray[i];
            }
        }
        return {users: []};

    }

    function removeDuplicateSocket(id, list) {
        for (var i = 0; i < list.length; i++) {
            // console.log('list[i]', list[i]);
            if (list[i].conn.id == id) {
                list[i].leave();
            }
        }
    }

    function searchDoctor(id, list) {
        for (var i = 0; i < list.length; i++) {
           
            if (list[i].doctor_id == id) {
                return list[i].list;
            }
        }
    }

    function searchAppointment(id, list) {
        
        if (list)
        {
            for(var i = 0; i < list.length; i++) {
                if (list[i].appointmentId == id) {
                    return true;
                }
            }
        }
        else
        {
            return false;
        }
    }

    function removeUserFromRoomList(nameKey) {
       
        if(roomList)
        {
            for (var i = 0; i < roomList.length; i++) {
                if (roomList[i].idies.length) {
                    console.log('idies', roomList[i].idies);
                    for (var j = 0; j < roomList[i].idies.length; j++)
                    {
                        console.log(roomList[i].idies[j]);
                        console.log(nameKey);
                        if (roomList[i].idies[j] == nameKey)
                        {
                            roomList[i].idies.splice(j, 1);
                            roomList[i].users.splice(j, 1);
                            console.log(roomList[i].idies);
                            return;
                        }
                    }
                }
            }
        }
    }

    function removeAppointmentFromWaitingList(appId) {
        if (waitingRoomList)
        {
            for (var i = 0; i < waitingRoomList.length; i++) {
                if (waitingRoomList[i].list.length) {
                    console.log('waiting room[i] list', waitingRoomList[i].list);
                    for (var j = 0; j < waitingRoomList[i].list.length; j++)
                    {
                        
                        console.log('appId', appId);
                        if (waitingRoomList[i].list[j].appointmentId == appId)
                        {
                            waitingRoomList[i].list.splice(j, 1);
                            console.log('after remove', waitingRoomList[i].list);
                            return;
                        }
                    }
                }
            }
        }
    }

    io.on('connection', function(socket) {

        var clients = findClientsSocket();
        // console.log(clients);
        for(var i = 0; i < clients.length; i++)
        {
            //  console.log(clients[i].conn.id);
            removeDuplicateSocket(clients[i].conn.id, clients);
        }
      //  console.log("clients");
        for(var i = 0; i < clients.length; i++)
        {
        //    console.log(clients[i].conn.id);
        }

        //console.log('clients', io.sockets.clients());

        function log() {
            var array = ["Server Log: "];
            for (var i = 0; i < arguments.length; i++) {
                array.push(arguments[i]);
            }
            socket.emit('log', array);
        }

        socket.on('message', function(message) {
            console.log(message);
            //    log('Got message: ', message);
            if (message.type === 'chat') {
                messages.push(message.message);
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
                request(options, function(error, response, body) {
                    console.log('chat error', error);

                });
            }
            else
            {
//                switch (message.type)
//                {
//                    case 'enableAdmitButon':
//                        io.emit('message', message);
//                        break;
//                }

                if(message.type === 'enableAdmitButon')
                {
                    ManageWaitingRoomList(message);
                    io.emit('message', message);
                    var result = searchDoctor(message.to, waitingRoomList);
                    io.emit('joinWaitingRoom', result);
                }
                if (message.type === 'bye')
                {
                    console.log('message.from', message.from);
                    removeUserFromRoomList(message.from);
                }
            }
            // console.log(socket.room);
            if(!socket.room)
            {
                io.emit('message', message);
            }
            else
            {
                if (message.room == "")
                {
                    console.log("room blank");
                    io.emit('message', message);
                }
                else
                {

                }
                socket.broadcast.to(socket.room).emit('message', message);
            }

           

        });
        socket.on('endCall', function(data) {
            
            socket.to(data.room).emit('endCall', data)
        });

        socket.on('draw', function(data) {
            socket.to(data.room).emit('showWhiteBoard', data);
        });

        socket.on('draw', function(data) {
            
            socket.to(data.room).emit('draw', data.command)
        });
        socket.on('undo', function(data) {
            socket.to(data.room).emit('undo', data.command)
        });
        socket.on('redo', function(data) {
            socket.to(data.room).emit('redo', data.command)
        });
        socket.on('typing', function(message) {
            console.log("typing", message);
            log('typing message: ', message);
            if (message.type === 'typing') {
                socket.broadcast.to(socket.room).emit('groupTyping', message);
            }
        });
        socket.on('checkRoom', function(meetings, doctorId) {

            console.log('checkRoom');
            var enableMeetings = [];
            waitingList = searchDoctor(doctorId, waitingRoomList);
            console.log('checkroom doctor id', doctorId);
            if (meetings.length)
            {
                meetings.forEach(function(value, index) {

                    console.log('value.meetingCode', value.meetingCode);
                    var result = searchAppointment(value.id, waitingList);
                    if (result)
                    {
                        enableMeetings.push(value.id);
                    }

//                var result = search(value.meetingCode, roomList);
//                console.log('meeting result',result);
//                if(result.users.length)
//                    enableMeetings.push(value.id);

//                console.log('meeting name', value.meetingCode);
//                var numClients = io.sockets.adapter.rooms[value.meetingCode] !== undefined ? Object.keys(io.sockets.adapter.rooms[value.meetingCode]).length : 0;
//                console.log('meeting clients', numClients);
//
//                if (numClients !== 0)
//                    enableMeetings.push(value.id);
                    if (meetings.length === (index + 1))
                    {
                        console.log(enableMeetings);
                       
                        io.emit('checkRoom', enableMeetings);
                        // io.sockets.in(socket.room).emit('checkRoom', enableMeetings);
                    }
                });
            }
        });


        socket.on('setName', function(data) {
            console.log('setName', data);
            userList.forEach(function(value, index) {
                if (value.id == data.userId)
                {
                    userList[index].details.userName = data.userName;
                    console.log("set name called in loop on server.");
                    socket.broadcast.to(socket.room).emit('setName', data);
                    return false;
                }
            });
        });
        socket.on('startCall', function(message) {
            console.log("start call.");
//            console.log(message);
//            console.log(socket.room);
            socket.broadcast.to(socket.room).emit('startCall', message);
        });
        socket.on('create_join', function(message) {

            if (lockedRooms.indexOf(message.room) !== -1) {
                socket.emit('room.lock', {room: message.room});
                console.log('Attempted to join locked room.');
                return false;
            }

            var room = message.room;
            socket.room = room;
            var userId = message.from;
            socket.userId = userId;
            // socket.userId=socket.id;
            // console.log('other', message);
            var socketNamespace = io.of('/' + userId);
            socketNamespace.on('connection', function(socket) {
                socket.on('message', function(message) {
                    //  console.log('namespace msg =>', message);
                    socket.broadcast.emit('message', message);
                });
                socket.on('typing', function(message) {
                    console.log("private typing");
                    log('typing message: ', message);
                    if (message.type === 'typing') {
                        socket.broadcast.emit('typing', message);
                    }
                });
            });
            var numClients = io.sockets.adapter.rooms[room] !== undefined ? Object.keys(io.sockets.adapter.rooms[room]).length : 0;
            // log('Room ' + room + ' has ' + numClients + ' client(s)');
            //  log('Request to create or join room', room);
             
            var user = {id: userId, details: message, user: message.user};
            ManageRoom(room, user, socket.id);
            var result = search(room, roomList);

            console.log('roomList', roomList);
           

            if (message.user.user_role == 'patient')
            {
                console.log("start remove from waiting room");
               // console.log(message);
                removeAppointmentFromWaitingList(message.appointmentId);
            }


            if (numClients === 0) {
                socket.join(room);
                messages = [];
                userList = [];
                 socket.emit('room.created', room);
            } else {
                socket.in(room).emit('join', room);
                socket.join(room);
                //   console.log('room.joined called');
               //   socket.broadcast.emit('room.joined', {room: room, from: userId, waitingList: waitingList, userList: (result.users) ? result.users : []});
               io.sockets.in(room).emit('room.joined', {room: room, from: userId, waitingList: waitingList, userList: (result.users) ? result.users : []});
            }
             console.log('Room ' + room + ' has ' + ( io.sockets.adapter.rooms[room] !== undefined ? Object.keys(io.sockets.adapter.rooms[room]).length : 0 )+ ' client(s)');
           // console.log('message.user.doctors', message.user.doctors);
            if (message.user.doctors)
            {
                console.log('doctor id', message.user.doctors[0].id);
                waitingList = searchDoctor(message.user.doctors[0].id, waitingRoomList);
                console.log('waitingRoomList', waitingRoomList);                
            }
            
         
            userList.push(user);
            // socket.emit('room.joined', {room: room, from: userId, userList: (result.users) ? result.users : []});
            socket.emit('room.users', {room: room, userList: userList});
            socket.broadcast.emit('room.users', {room: room, userList: userList});
        });
        socket.on('bye', function(message) {
            console.log(socket.userId + ' leave room');
            socket.broadcast.emit('room.bye', message);
            socket.leave();
            removeUser(socket.userId || '');
            removeUserFromRoomList(socket.id);
        });
        socket.on('disconnect', function() {
            console.log('disconnect socket.id', socket.id);
            // socket.to(socket.room).emit('bye', '');
            removeUserFromRoomList(socket.id);
            socket.leave();
            removeUser(socket.userId || '');
        });
        socket.on('room_lock', function(message) {
            if (lockedRooms.indexOf(message.room) === -1) {
                lockedRooms.push(message.room);
                console.log('room locked', message.room);
            }
            else {
                console.log('Attempted to lock room which is already locked.');
            }
        });
        socket.on('room_unlock', function(message) {
            if (lockedRooms.indexOf(message.room) != -1) {
                var position = lockedRooms.indexOf(message.room);
                lockedRooms.splice(position, 1);
                console.log('room unlocked', message.room);
            }
            else {
                console.log('Attempted to unlock room which is already unlocked.');
            }
        });
    });
})();

