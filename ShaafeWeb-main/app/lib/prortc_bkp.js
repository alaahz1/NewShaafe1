var PeerConnection = window.RTCPeerConnection || window.webkitRTCPeerConnection;
var URL = window.URL || window.webkitURL || window.msURL || window.oURL;
var getUserMedia = navigator.getUserMedia || navigator.webkitGetUserMedia || navigator.mozGetUserMedia || navigator.msGetUserMedia;

(function() {
    'use strict';

    var prortc;
    if ('undefined' === typeof module) {
        prortc = this.prortc = {};
    } else {
        prortc = module.exports = {};
    }

    prortc.socket = null;
    prortc.selfSocketId = null;
    prortc.iceServers = {
        "iceServers": [{
                "urls": ["turn:52.45.162.37:80"],
                "username": "careclix",
                "credential": "server@2017"
            }]};
    prortc.peerConnections = {};
    prortc.secondaryPeerConnections = {};
    prortc.sockets = [];
    prortc.streams = [];
    prortc.screenStreams = [];
    prortc.secondaryStreams = [];
    prortc.numStreams = 0;
    prortc.initializedStreams = 0;
    prortc.numSecondaryStreams = 0;
    prortc.initializedSecondaryStreams = 0;
    prortc._events = {};
    prortc.isSecondary = false;
    prortc.isSecondaryStreamGot = false;
    prortc.userType;
    prortc.isSecondDeviceConnected = false;
    prortc.remoteStreams = {};
    prortc.isSwitching = false;
    prortc.isStopSwitching = false;
    prortc.otherSocketId;
    prortc.socketUserRole = [];
    prortc.guestUser = [];
    

    prortc.on = function(eventName, callback) {
        prortc._events[eventName] = prortc._events[eventName] || [];
        prortc._events[eventName].push(callback);
    };

    prortc.emit = function(eventName) {
        var events = prortc._events[eventName];
        var args = Array.prototype.slice.call(arguments, 1);
        if (!events) {
            return;
        }
        for (var i = 0, len = events.length; i < len; i++) {
            events[i].apply(null, args);
        }
    };

    prortc.joinRoom = function(server, room,user_role,guestId) {
        console.log('room', room);
        prortc.socket.emit('join_room', {"room": room,"user_role":user_role,"guest_id":guestId});

        prortc.socket.on('room_message', function(data) {
            prortc.emit('room_message', data);
        });
        prortc.socket.on('get_peers', function(data) {
            
//            if(data.secondary == true){
//                prortc.isSecondary = true;
//            }         
            var socketIds = [];
            for (var i = 0; i < data.connections.length; i++) {
                socketIds.push(data.connections[i].id);
                if(data.connections[i].user_role == 'guest'){
                    if(prortc.guestUser.indexOf(data.connections[i].user_id) == -1)
                    {  
                        if(data.connections[i].user_id != undefined){
                            prortc.guestUser.push(data.connections[i].user_id);
                        }
                    }                    
                }
            }
            
            prortc.sockets = socketIds;
            prortc.socketUserRole = data.connections;
            prortc.selfSocketId = data.socketId;
            console.log("get_peers",data);
            
            //prortc.emit('checkSecondary', data);
            prortc.emit('connections', prortc.sockets);
        });

        prortc.socket.on('ice_candidate', function(data) {
            var candidate = new RTCIceCandidate(data);
            if (!prortc.isSecondary) {
                if (!prortc.isSwitching && !prortc.isStopSwitching) {
                    console.log('ice');
                    prortc.peerConnections[data.socketId].addIceCandidate(candidate);
                    prortc.emit('ice_candidate', candidate);
                }
            } else {
                console.log('secondary ice');
                if (prortc.isSecondary && !prortc.isSecondaryStreamGot) {
                    prortc.secondaryPeerConnections[data.socketId].addIceCandidate(candidate);
                    prortc.emit('secondary_ice_candidate', candidate);
                } else {
                    prortc.peerConnections[data.socketId].addIceCandidate(candidate);
                    prortc.emit('ice_candidate', candidate);
                }
            }
                
        });

        prortc.socket.on('new_peer', function(data) {
            prortc.sockets.push(data.socketId);
            console.log('new peers',data);
            prortc.socketUserRole.push({"id":data.socketId,"user_role":data.user_role,"user_id":data.user_id});
            if(prortc.guestUser.indexOf(data.user_id) == -1)
            {  
                if(data.user_id != undefined){
                    prortc.guestUser.push(data.user_id);
                }
            }
            var pc = prortc.createPeerConnection(data.socketId);
            if (prortc.isSecondary && !prortc.isSecondaryStreamGot) {
                for (var i = 0; i < prortc.secondaryStreams.length; i++) {
                    var stream = prortc.secondaryStreams[i];
                    pc.addStream(stream);
                }
            } else {
                for (var i = 0; i < prortc.streams.length; i++) {
                    var stream = prortc.streams[i];
                    pc.addStream(stream);
                }
            }
        });

        prortc.socket.on('remove_peer', function(data) {
            var index = prortc.sockets.indexOf(data.socketId);
            if (index > -1)
            {
                prortc.sockets.splice(index, 1);
            }
            delete prortc.peerConnections[data.socketId];
            if (prortc.isSecondary && prortc.isSecondaryStreamGot) {
                console.log("seconddary peer connection delete");
                delete prortc.secondaryPeerConnections[data.socketId];
            }
            prortc.isSecondary = false;
            prortc.isSecondaryStreamGot = false;
            prortc.secondaryStreams = [];
            var role = ''; var user_id='';
            for (var i = 0, len = prortc.socketUserRole.length; i < len; i++) {
                if(prortc.socketUserRole[i].id == data.socketId){
                    if(prortc.socketUserRole[i].user_role == 'guest'){
                        role = 'guest';
                        user_id= prortc.socketUserRole[i].user_id;
                    } 
                }
            }
            data["user_role"] = role;
            data["user_id"] = user_id;
            prortc.emit('disconnected_peer', data);
        });

        prortc.socket.on('receive_offer', function(data) {
            console.log('receive offer');
            prortc.receiveOffer(data.socketId, data.sdp);
            prortc.emit('receive_offer', data);
        });
        
        prortc.socket.on('receive_offer_invitee', function(data) {
            prortc.receiveOfferInvitee(data.socketId, data.sdp);
//            prortc.emit('receive_offer', data);
        });

        prortc.socket.on('receive_answer', function(data) {
            console.log('receive answer');
            prortc.receiveAnswer(data.socketId, data.sdp);
            prortc.emit('receive_answer', data);
        });
        
        prortc.socket.on('receive_answer_invitee', function(data) {
            console.log('receive answer invitee');
            prortc.receiveAnswerInvitee(data.socketId, data.sdp);
            prortc.emit('receive_answer', data);
        });
        
        prortc.socket.on('stop_sharing', function(data) {
            console.log('stop_sharing');
            prortc.emit('switch_stream', data);
        });

        prortc.socket.on('enable_secondary_camera', function(data) {
            if(!prortc.isSecondary){
                prortc.socketUserRole.push({"id":data.socketId,"user_role":data.user_role});
                prortc.isSecondary = true;
            }
        });

        prortc.socket.on('share_screen', function(data) {
            prortc.isSwitching = true;
        });

        prortc.socket.on('stop_sharing', function(data) {
            prortc.isSwitching = false;
            prortc.isStopSwitching = true;
        });

        prortc.socket.on('draw', function(data) {
            prortc.emit('draw', data);
        });

        prortc.socket.on('undo', function(data) {
            prortc.emit('undo', data);
        });

        prortc.socket.on('redo', function(data) {
            prortc.emit('redo', data);
        });

        prortc.socket.on('chat', function(data) {
            console.log('emitchat');
            prortc.emit('chatMessage', data);
        });

        prortc.socket.on('showWhiteBoard', function(data) {
            prortc.emit('showWhiteBoard', data);
        });

        prortc.socket.on('endCall', function(data) {
            prortc.emit('endCall', data);
        });

        prortc.socket.on('approve', function(data) {
            prortc.emit('approve', data);
        });

        prortc.socket.on('disconnectSecondCamera', function(data) {
            prortc.emit('disconnectSecondCamera', data);
        });
        
        prortc.socket.on('guest_exist', function(data) {
            prortc.emit('guest_exist', data);
        });
        
        

        prortc.emit('connect');
    }

    prortc.connect = function(server) {

        prortc.socket = io.connect(server);

        prortc.socket.on('error', function(error) {
            console.log('socket connection error ', error);

        });
        prortc.socket.on('disconnect', function() {
            console.log('socket disconnect');
        });

        prortc.socket.on('check_room', function(data) {
            prortc.emit('check_room', data);
        });

        prortc.on('public_message', function(message) {
            console.log(message);
            prortc.socket.emit('public_message', message);
        });
        prortc.socket.on('public_message', function(message) {
            switch (message.type) {
                case 'chat':
                    console.log('chat');
                    prortc.emit('chatMessage', message);
                    break;
                case 'draw':
                    prortc.emit('draw', message);
                    break;
                case 'enableAdmitButon':
                    prortc.emit('enableAdmitButon', message);
                    break;

                case 'add_doctor':
                    prortc.emit('add_doctor', message);
                    break;

                case 'add_patient':
                    prortc.emit('add_patient', message);
                    break;

                case 'book_appointment':
                    prortc.emit('book_appointment', message);
                    break;

                case 'cancel_appointment':
                    prortc.emit('cancel_appointment', message);
                    break;

                case 'reschedule_appointment':
                    prortc.emit('reschedule_appointment', message);
                    break;

                case 'accept_appointment':
                    prortc.emit('accept_appointment', message);
                    break;

                case 'add_rating_review':
                    prortc.emit('add_rating_review', message);
                    break;

                case 'delete_doctor_schedule':
                    prortc.emit('delete_doctor_schedule', message);
                    break;

                case 'enableSecondCamera':
                    prortc.isSecondDeviceConnected = true;
                    break;
//                    case 'showWhiteBoard':
//                        prortc.emit('showWhiteBoard', message);
//                        break;
                case 'start_call':
                    prortc.emit('start_call', message);
                    break;
            }
        });

    };


    prortc.sendOffers = function() {
        for (var i = 0, len = prortc.sockets.length; i < len; i++) {
            var socketId = prortc.sockets[i];
            prortc.sendOffer(socketId);
        }
    };

    prortc.onClose = function(data) {
        prortc.on('close_stream', function() {
            prortc.emit('close_stream', data);
        });
    };

    prortc.createPeerConnections = function() {
        for (var i = 0; i < prortc.sockets.length; i++) {
            prortc.createPeerConnection(prortc.sockets[i]);
        }
    };

    prortc.createPeerConnection = function(id,type) {
        var config = {"optional": [{"googIPv6": true}]};
        var pc;
        
        if(type == 'invitee'){
            console.log("sec invitee");
            pc = prortc.secondaryPeerConnections[id] = new PeerConnection(prortc.iceServers, config);
           
        }else{
            if (prortc.isSecondary && !prortc.isSecondaryStreamGot) {
                pc = prortc.secondaryPeerConnections[id] = new PeerConnection(prortc.iceServers, config);
            } else {
                if (!prortc.isSwitching && !prortc.isStopSwitching) {
                    pc = prortc.peerConnections[id] = new PeerConnection(prortc.iceServers, config);
                } else {
                    pc = prortc.peerConnections[id];
                }
            }
        }
        pc.onicecandidate = function(event) {
            if (event.candidate) {
                prortc.socket.emit("ice_candidate", {
                    "label": event.candidate.label,
                    "candidate": event.candidate.candidate,
                    "socketId": id,
                    "isSecondary": prortc.isSecondary
                });
            }
            prortc.emit('ice candidate', event.candidate);
        };

        pc.onopen = function() {
            prortc.emit('peer connection opened');
        };

        pc.onaddstream = function(event) {    
            console.log("onaddstream",id);
            if (prortc.isSecondary && !prortc.isSecondaryStreamGot) {
                prortc.isSecondaryStreamGot = true;
                prortc.emit('secondary_remote_stream', event.stream, id);
            } else {
                if (!prortc.isSwitching) {
                    prortc.remoteStreams[id] = event.stream;
                }
                prortc.otherSocketId = id;
                prortc.emit('remote_stream', event.stream, id);
                                
            }
        };
        return pc;
    };

    prortc.secondary_call_invitee = function(socketId) {        
        prortc.emit('secondary_call_invitee',socketId);
    };

    prortc.sendOffer = function(socketId) {
        var pc;
        if (prortc.isSecondary && !prortc.isSecondaryStreamGot) {
            pc = prortc.secondaryPeerConnections[socketId];
        } else {
            pc = prortc.peerConnections[socketId];
        }
        console.log('sending offer');
        pc.createOffer(function(session_description) {
        pc.setLocalDescription(session_description);
        console.log(session_description);
        prortc.socket.emit("send_offer", {
            "socketId": socketId,
            "sdp": session_description,
            "isSecondary": prortc.isSecondary
        });
        }, function(error) {
            console.log('offer error', error);
        }, {
            optional: [{
                    DtlsSrtpKeyAgreement: true
                }],
            mandatory: {
                OfferToReceiveAudio: true,
                OfferToReceiveVideo: true
            }
        });
    };
    
    prortc.sendOfferInvitee = function(socketId) {
        var pc;
        pc = prortc.secondaryPeerConnections[socketId];
        console.log('sending offer invitee');
        pc.createOffer(function(session_description) {
            pc.setLocalDescription(session_description);            
            prortc.socket.emit("send_offer_invitee", {
                "socketId": socketId,
                "sdp": session_description,
                "isSecondary": prortc.isSecondary
            });
        }, function(error) {
            console.log('offer error', error);
        }, {
            optional: [{
                    DtlsSrtpKeyAgreement: true
                }],
            mandatory: {
                OfferToReceiveAudio: true,
                OfferToReceiveVideo: true
            }
        });
    };


    prortc.receiveOffer = function(socketId, sdp) {
        var pc;
        if (prortc.isSecondary && !prortc.isSecondaryStreamGot) {
            prortc.createPeerConnections();
            prortc.addSecondaryStreams();
            pc = prortc.secondaryPeerConnections[socketId];
        } else {
            pc = prortc.peerConnections[socketId];
        }
        pc.setRemoteDescription(new RTCSessionDescription(sdp));
        prortc.sendAnswer(socketId);
    };
    
    prortc.receiveOfferInvitee = function(socketId, sdp) {
            var pc;
//            prortc.createPeerConnections();
//            prortc.addSecondaryStreams();
//            pc = prortc.secondaryPeerConnections[socketId];
       
        pc = prortc.createPeerConnection(socketId,'invitee');
//        prortc.addSecondaryStreamsInvitee(socketId);
//        pc = prortc.secondaryPeerConnections[socketId];
        console.log("receive-offer-invitee");
        prortc.isSecondary=true;
        pc.setRemoteDescription(new RTCSessionDescription(sdp));
        //prortc.sendAnswer(socketId);
    };


    prortc.sendAnswer = function(socketId) {
        var pc;
        if (prortc.isSecondary && !prortc.isSecondaryStreamGot) {
            pc = prortc.secondaryPeerConnections[socketId];
        } else {
            pc = prortc.peerConnections[socketId];
        }

        pc.createAnswer(function(session_description) {
            pc.setLocalDescription(session_description);
            console.log('sending answer');
            console.log("send_answer", {
                "socketId": socketId,
                "sdp": session_description,
                "isSecondary": prortc.isSecondary
            });
            prortc.socket.emit("send_answer", {
                "socketId": socketId,
                "sdp": session_description,
                "isSecondary": prortc.isSecondary
            }
            );
            var offer = pc.remoteDescription;
        }, function(error) {
            console.log('answer error', error);
        }, {
            optional: [{
                    DtlsSrtpKeyAgreement: true
                }],
            mandatory: {
                OfferToReceiveAudio: true,
                OfferToReceiveVideo: true
            }
        });
    };
    
    prortc.sendAnswerInvitee = function(socketId) {
        var pc;
        pc = prortc.secondaryPeerConnections[socketId];       
        pc.createAnswer(function(session_description) {
            pc.setLocalDescription(session_description);
             console.log("send_answer_invitee", {
                "socketId": socketId,
                "sdp": session_description,
                "isSecondary": prortc.isSecondary
            });
            prortc.socket.emit("send_answer_invitee", {
                "socketId": socketId,
                "sdp": session_description,
                "isSecondary": prortc.isSecondary
            }
            );
           
        }, function(error) {
            console.log('answer error', error);
        }, {
            optional: [{
                    DtlsSrtpKeyAgreement: true
                }],
            mandatory: {
                OfferToReceiveAudio: true,
                OfferToReceiveVideo: true
            }
        });
    };


    prortc.receiveAnswer = function(socketId, sdp) {
        var pc;
        if (prortc.isSecondary && !prortc.isSecondaryStreamGot) {
            pc = prortc.secondaryPeerConnections[socketId];
        } else {
            pc = prortc.peerConnections[socketId];
        }
        pc.setRemoteDescription(new RTCSessionDescription(sdp));
    };
    
    prortc.receiveAnswerInvitee = function(socketId, sdp) {
        var pc;
        pc = prortc.secondaryPeerConnections[socketId];
        pc.setRemoteDescription(new RTCSessionDescription(sdp));
    };


    prortc.createStream = function(opt, onSuccess, onFail) {
        var options;
        onSuccess = onSuccess ||
                function() {
                };
        onFail = onFail ||
                function() {
                };

        options = {
            video: !!opt.video,
            audio: !!opt.audio
        };
        
        if (getUserMedia) {
            prortc.numStreams++;
            getUserMedia.call(navigator, options, function(stream) {
                prortc.streams.push(stream);
                prortc.initializedStreams++;
                onSuccess(stream);
                if (prortc.initializedStreams === prortc.numStreams) {
                    console.log('ready')
                    setTimeout(function() {
                        prortc.emit('ready');
                    }, 1000)
                }
            }, function(error) {
                // alert("Could not connect stream.");
                // onFail();
                console.log(error);
                prortc.emit('media_device_error', error);
            });
        } else {
            // alert('webrtc is not yet supported in this browser.');
            prortc.emit('webrtc_not_support');
        }
    };

    prortc.createSecondaryStream = function(options, onSuccess, onFail) {
        onSuccess = onSuccess ||
                function() {
                };
        onFail = onFail ||
                function() {
                };

        if (getUserMedia) {
            prortc.numSecondaryStreams++;
            getUserMedia.call(navigator, options, function(stream) {
                prortc.secondaryStreams.push(stream);
                prortc.initializedSecondaryStreams++;
                onSuccess(stream);
                if (prortc.initializedSecondaryStreams === prortc.numSecondaryStreams) {
                    console.log('secondary_call')
                    setTimeout(function() {
                        prortc.emit('secondary_call');
                    }, 1000)
                }
            }, function(error) {
//                alert("Could not connect stream.");
//                onFail();
                prortc.emit('media_device_error', error);
            });
        } else {
            // alert('webrtc is not yet supported in this browser.');
            prortc.emit('webrtc_not_support');
        }
    };

    prortc.stopScreenSharing = function() {
        prortc.screenStreams[0].getTracks().forEach(function(track) {
            track.stop();
        });

    }

    prortc.shareScreen = function(onSuccess, onFail) {
        onSuccess = onSuccess ||
                function() {
                };
        onFail = onFail ||
                function() {
                };

        if (getUserMedia) {
            window.addEventListener("message", getScreenStream);
            window.postMessage({type: "getStreamId"}, "*");

        } else {
            prortc.emit('webrtc_not_support');
        }
    };
    function getScreenStream(message) {
        var constaints = {
            mandatory: {
                chromeMediaSource: "desktop",
                maxWidth: 1200,
                maxHeight: 700
            },
            optional: [{
                    googTemporalLayeredScreencast: true
                }]
        };
        var data = message.data;
        switch (data.status) {
            case "stream":
                constaints.mandatory.chromeMediaSourceId = data.streamId;

                getUserMedia.call(navigator, {
                    audio: false,
                    video: constaints
                }, function(stream) {
                    prortc.screenStreams.push(stream);
                    prortc.isSwitching = true;
                    prortc.emit('share_screen', stream);
                    stream.getVideoTracks()[0].onended = function() {
                        prortc.stopSharing();
                    };
                }, function(error) {
                    console.log(error);
                    // prortc.emit('media_device_error', error);
                });

        }        
    }

    prortc.addStreams = function() {
        if (prortc.isSwitching) {
            for (var i = 0; i < prortc.screenStreams.length; i++) {
                var stream = prortc.screenStreams[i];
                for (var connection in prortc.peerConnections) {
                    prortc.peerConnections[connection].addStream(stream);
                }
            }
        } else {

            for (var i = 0; i < prortc.streams.length; i++) {
                var stream = prortc.streams[i];
                for (var connection in prortc.peerConnections) {
                    prortc.peerConnections[connection].addStream(stream);
                }
            }
        }
    };

    prortc.addSecondaryStreams = function() {
        for (var i = 0; i < prortc.secondaryStreams.length; i++) {
            var stream = prortc.secondaryStreams[i];
            for (var connection in prortc.secondaryPeerConnections) {
                prortc.secondaryPeerConnections[connection].addStream(stream);
            }
        }
    };
    
    prortc.addSecondaryStreamsInvitee = function(id) {
            console.log("stream",prortc.secondaryStreams);
            var stream = prortc.secondaryStreams[0];
            console.log("stream",stream);
            prortc.secondaryPeerConnections[id].addStream(stream);
        
    };

    prortc.attachStream = function(stream, domId) {
        var element = document.getElementById(domId);
        if (navigator.mozGetUserMedia) {
            element.mozSrcObject = stream;
        } else {
            element.src = URL.createObjectURL(stream);
        }
    };

    prortc.detachStream = function(domId) {
        var element = document.getElementById(domId);
        if (navigator.mozGetUserMedia) {
            element.mozSrcObject = '';
        } else {
            element.src = '';
        }
    };

    prortc.sendNotification = function(selfUserId, to, data, notificationType) {
        prortc.emit('public_message', {from: selfUserId, to: to, data: data, type: notificationType})
    }

    prortc.enableAdmitButon = function(selfUser, to, AppointmentId) {
        prortc.emit('public_message', {from: selfUser.id, fromUser: selfUser, to: to, appId: AppointmentId, type: 'enableAdmitButon'});
    }

    prortc.admit = function(selfUserId, AppointmentId, appCode) {
        prortc.emit('public_message', {from: selfUserId, appId: AppointmentId, code: appCode, type: 'start_call'});
    }

    prortc.sendGroupMessage = function(selfUserId, message, time, data) {
       
        if (data.room)
        {
            prortc.socket.emit('chat', {socketId: prortc.selfSocketId, from: selfUserId, room: data.room, time: time, message: message, type: 'chat', data: data});
        }
        else
        {
            prortc.socket.emit('public_message', {socketId: prortc.selfSocketId, from: selfUserId, room: "", time: time, message: message, type: 'chat', data: data});
        }
    }

    prortc.showWhiteBoard = function(room) {

        prortc.socket.emit('showWhiteBoard', {room: room});
    }

    prortc.draw = function(command, room) {

        prortc.socket.emit('draw', {command: command, room: room});
    }

    prortc.muteVideo = function() {
        var tracks = prortc.streams[0].getVideoTracks();
        prortc.setTrackEnabled(tracks, false);
    }

    prortc.unMuteVideo = function() {
        var tracks = prortc.streams[0].getVideoTracks();
        prortc.setTrackEnabled(tracks, true);
    }

    prortc.setTrackEnabled = function(tracks, enabled) {
        for (var i = 0; i < tracks.length; i++) {
            tracks[i].enabled = enabled;
        }
    }

    prortc.muteAudio = function() {
        var tracks = prortc.streams[0].getAudioTracks();
        prortc.setTrackEnabled(tracks, false);
    }

    /**
     *UnMute audio
     */
    prortc.unMuteAudio = function() {
        var tracks = prortc.streams[0].getAudioTracks();
        prortc.setTrackEnabled(tracks, true);
    }

    prortc.switchCamera = function() {
        console.log(prortc.streams);
        var stream = prortc.streams[0];
        prortc.streams[0] = prortc.secondaryStreams[0];
        console.log(prortc.secondaryStreams);
        prortc.secondaryStreams[0] = stream;
    }


    prortc.endCall = function() {
        prortc.socket.emit('endCall', {});
    }

    prortc.approvalForSharing = function(value) {
        prortc.socket.emit('approve', value);
    }

    prortc.disconnectSecondCamera = function() {
        prortc.isSecondary = false;
        prortc.isSecondaryStreamGot = false;
        prortc.secondaryStreams = [];
        prortc.secondaryPeerConnections = [];
        prortc.socket.emit('disconnectSecondCamera');
    }

    prortc.on('ready', function() {
        prortc.createPeerConnections();
        prortc.addStreams();
        prortc.sendOffers();
    });

    prortc.on('secondary_call', function() {
        prortc.isSecondary = true;
        prortc.isSecondaryStreamGot = false;
        prortc.createPeerConnections();
        prortc.addSecondaryStreams();
        prortc.sendOffers();
        prortc.socket.emit('enable_secondary_camera');
    });
    
    prortc.on('secondary_call_invitee', function(id) {
        console.log('invitee calling',id);
        prortc.createPeerConnection(id,'invitee');        
        prortc.addSecondaryStreamsInvitee(id);
        prortc.sendOfferInvitee(id);
//        prortc.socket.emit('enable_secondary_camera');
    });

    prortc.on('share_screen', function() {
        prortc.createPeerConnections();
        prortc.addStreams();
        prortc.sendOffers();
        prortc.socket.emit('share_screen');
    });


    prortc.stopSharing = function() {
        prortc.isSwitching = false;
        prortc.isStopSwitching = true;
        prortc.screenStreams = [];
        prortc.secondaryStreams = [];
        prortc.secondaryPeerConnections = {};
        window.removeEventListener("message", getScreenStream);
        prortc.emit('stop_sharing');
        prortc.emit('switch_video', prortc.streams[0]);
        prortc.socket.emit('stop_sharing', {"socketId": prortc.selfSocketId});
    }

    prortc.checkRoomAvailable = function(data) {
        console.log("checkRoomAvailable");
        prortc.socket.emit('check_room', data);
    }


}).call(this);

