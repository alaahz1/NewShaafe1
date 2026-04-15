'use strict';

/** @constructor */
function EventEmitter() {
    this.events = {};
}

var eventPrototype = EventEmitter.prototype;

/**
 * Add event
 * @param {String} event
 * @param {Mixed} fn
 * @returns {Object}
 */
eventPrototype.on = function(event, fn) {
    if (typeof fn !== 'function') {
        console.log('Listener should be a function');
        return;
    }
    this.events[event] = fn;
    return this;
}

/**
 * Get all events
 * @return {Object} all events list
 */
eventPrototype._getEvents = function() {
    return this._events;
}

/**
 * Trigger event
 * @param {String} event
 * @returns {Object}
 */
eventPrototype.emit = function(event) {
    var events = this.events,
        args = [].slice.call(arguments, 1);
    if (!events.hasOwnProperty(event)) {
        // console.log(this, 'Event not found!');
        return;
    }
    events[event].apply(this, args);
    return this;
}

/**
 * Remove event
 * @param {String} event
 * @returns {Object}
 */
eventPrototype.off = function(event) {
    var events = this._getEvents();
    if (!events.hasOwnProperty(event)) {
        // console.log(this, 'Event not found!');
        return;
    }
    delete events[event];
    return this;
}

/** @constructor */
function CodiantWebrtc(options) {
    //    if (!options.roomId) {
    //        throw new Error('roomId options is required');
    //        return false;
    //    }
    if (!options.socketUrl) {
        throw new Error('socketUrl options is required');
        return false;
    }
    //    if (!options.iceServers) {
    //        throw new Error('iceServers options is required');
    //        return false;
    //    }
    if (!options.userId) {
        throw new Error('userId options is required');
        return false;
    }

    this.roomId = options.roomId;
    this.userId = options.userId;
    this.appointmentId = options.appointmentId;
    // this.secondUserId = options.userId + "_second";
    this.userName = options.userName || '';
    this.user = options.user || {};
    this.socketUrl = options.socketUrl;
    this.iceServers = {
        "iceServers": [{ "urls": ["stun:prortc.com:3478"], "username": "", "credential": "" }, {
            "urls": ["turn:45.55.131.122:3478"],
            "username": "navalp",
            "credential": "codiant2016"
        }]
    };
    this.isConnected = false;
    this.type = 'audio';
    this.offerPeerConnections = {};
    this.answerPeerConnections = {};
    this.secondaryPeerConnection = null;
    this.offerChannels = {};
    this.userIds = [];
    this.localStream = null;
    this.previousStream = null;
    this.debug = true;
    this.isChannelReady = false;
    this.initiator = options.initiator || false;
    this.channel = null;
    this.is_switching = false;
    this.mediaRecorder = {};
    this.recordedBlobs = {};
    this.remoteStreams = {};
    this.otherStreams = {}
    this.event = new EventEmitter();
    this.isRoomLocked = false;
    this.isSecondDeviceConnected = false;
    this.secondLocalStream = null;
    this.setSdpForOtherCamera = false;
    this.isSelfChannelCreated = false;
    this.previousNewParticipant;
    this.previousOffer;

    _initChannel(this);

}

/**
 * Check media devices
 * @private
 * @param {Object} self
 * @param {Object} constraints
 * @returns {undefined}
 */
var _handleUserMedia = function(self, constraints, screen) {
    console.log('_handleUserMedia');
    getUserMedia(constraints, function(stream) {

        self._gotUserMediaForInvite(self, stream);
        if (screen) {
            stream.getVideoTracks()[0].onended = function() {
                self.stopSharing();
            }
        }
    }, function(error) {
        console.log(error);
        if (self.debug) {
            self.event.emit('media_device_error', error);
            this.channel.emit('endCall', { from: this.userId, room: this.roomId, isInitiator: this.initiator });
            //  console.log(error);
        }
    });
}

/**
 * Set tracks enabled/disabled
 * @private
 * @param {Array} tracks
 * @param {Boolean} enabled
 * @returns {undefined}
 */
var _setTrackEnabled = function(tracks, enabled) {
    for (var i = 0; i < tracks.length; i++) {
        tracks[i].enabled = enabled;
    }
}


/*
 * Get media constraints 
 * @private
 * @param {String} callType
 * @returns {Object}
 */
var _getUserMediaConstraints = function(callType) {
    switch (callType) {
        case 'audio':
            return { audio: true, video: false };
        case 'video':
            return { audio: true, video: true };
    }
}

var _setSecondCameraConstraints = function(cameraDevice) {
    return { audio: false, video: { deviceId: { exact: cameraDevice } } };
}

/*
 * Get sdp constraints 
 * @private
 * @param {String} mediaType
 * @returns {Object}
 */
var _getSdpConstraints = function() {
    if (navigator.mozGetUserMedia) {
        return {
            offerToReceiveAudio: true,
            offerToReceiveVideo: true
        };
    } else {
        return {
            optional: [{
                DtlsSrtpKeyAgreement: false
            }],
            mandatory: {
                OfferToReceiveAudio: true,
                OfferToReceiveVideo: true
            }
        };
    }
}

var _getSdpConstraintsForOther = function() {
    if (navigator.mozGetUserMedia) {
        return {
            offerToReceiveAudio: true,
            offerToReceiveVideo: true
        };
    } else {
        return {
            optional: [{
                DtlsSrtpKeyAgreement: false
            }],
            mandatory: {
                OfferToReceiveAudio: true,
                OfferToReceiveVideo: true
            }
        };
    }
}


var _getSdpConstraintsForCamera = function() {
    if (navigator.mozGetUserMedia) {
        return {
            offerToReceiveAudio: true,
            offerToReceiveVideo: true
        };
    } else {
        return {
            optional: [{
                DtlsSrtpKeyAgreement: true
            }],
            mandatory: {
                OfferToReceiveAudio: true,
                OfferToReceiveVideo: true
            }
        };
    }
}




/*
 * Get screen sharing  constraints 
 * @private
 * @param {String} vendorType
 * @returns {Object}
 */
var _getScreenSharingConstraints = function(vendorType) {
    switch (vendorType) {
        case 'firefox':
            return {
                audio: true,
                video: {
                    mozMediaSource: "screen",
                    mediaSource: "screen"
                }
            };
        case 'chrome':
            return {
                "audio": false,
                "video": {
                    "mandatory": {
                        "chromeMediaSource": "screen",
                        "maxWidth": 1920,
                        "maxHeight": 1080
                    },
                    "optional": []
                }
            };
    }
}

/**
 * Create peer connection
 * @private
 * @param {Object} self
 * @returns {Object} RtcPeerConection
 */

var _createPeerConnection = function(self, channel, to, is_switching, is_offer) {
    var peerConnection;
    if (!is_switching) {
        if (self.isSecondDeviceConnected) {
            peerConnection = new RTCPeerConnection(self.iceServers, { "optional": [{ "googIPv6": true }] })
        } else {
            peerConnection = new RTCPeerConnection(self.iceServers, { "optional": [{ "googIPv6": true }] });
        }
    } else {
        if (is_offer) {
            peerConnection = (self.offerPeerConnections[to]) ? self.offerPeerConnections[to] : new RTCPeerConnection(self.iceServers, { "optional": [{ "googIPv6": true }] });
            console.log('is_offer condition', peerConnection);
        } else {
            if (self.isSecondDeviceConnected)
                peerConnection = new RTCPeerConnection(self.iceServers, { "optional": [{ "googIPv6": true }] });
            else
                peerConnection = (self.answerPeerConnections[to]) ? self.answerPeerConnections[to] : new RTCPeerConnection(self.iceServers, { "optional": [{ "googIPv6": true }] });
        }
    }
    peerConnection.onicecandidate = function(event) {
        if (is_switching) {
            return;
        }
        self._gotLocalIceCandidate(self, event, channel, to);
    };
    peerConnection.onaddstream = function(event) {

        if (self.isSecondDeviceConnected) {
            self.otherStreams[to] = [];
            self.otherStreams[to].push(event.stream);
        }
        self.remoteStreams[to] = [];
        self.remoteStreams[to].push(event.stream);
        self._onAddStream(self, event, to);
    };
    // console.log('before return', peerConnection);
    return peerConnection;
}

var _setSDPBandwidth = function(sdp) {
    sdp = sdp.replace(/b=AS([^\r\n]+\r\n)/g, '');
    sdp = sdp.replace(/a=mid:audio\r\n/g, 'a=mid:audio\r\nb=AS:50\r\n');
    sdp = sdp.replace(/a=mid:video\r\n/g, 'a=mid:video\r\nb=AS:100\r\n');
    return sdp;
}

/**
 * Create  channel
 * @private
 * @param {Object} self
 * @param {String} channel
 * @returns {undefined}
 */
var _openSignalingChannel = function(self, channel) {
    var namespace = self.socketUrl + '/' + channel;

    if (self.debug) {
        console.log('channel created ' + namespace);
    }
    var socket = io.connect(namespace, { 'forceNew': true });
    if (channel === self.userId) {
        self.isSelfChannelCreated = true;
    }
    socket.on('error', function(error) {
        if (self.debug) {
            console.log(error);
        }
    });
    socket.on('disconnect', function() {
        console.log('disconnect');
        if (self.debug) {
            console.log(channel + ' Channel disconnected');
        }
    });
    return socket;
}

/**
 * Create my private channel
 * @private
 * 
 * @param {Object} self
 * @returns {undefined}
 */
var _createMyChannel = function(self) {
    var myChannel = _openSignalingChannel(self, self.userId);
    console.log('myChannel', myChannel);
    myChannel.on('message', function(message) {
        if (self.debug) {}
        //  console.log('mychannel Message', message);
        if (message.destination === self.userId) {
            if (message.type === 'offer') {
                console.log("reach my channel offer", message);
                if (!self.previousOffer) {
                    self.previousOffer = message.from;
                } else if (self.previousOffer === message.from) {
                    return true;
                }
                self.createAnswer(myChannel, message);
            } else if (message.type === 'candidate') {
                var candidate = new RTCIceCandidate({
                    sdpMLineIndex: message.candidate.label,
                    candidate: message.candidate.candidate
                });
                if (!self.isSecondDeviceConnected) {
                    if (self.answerPeerConnections[message.from]) {
                        self.answerPeerConnections[message.from].addIceCandidate(candidate, function(success) {}, function(error) {
                            if (self.debug) {
                                console.log(error);
                            }
                        });
                    }
                } else {
                    console.log('mychannel secondary candidate', message);
                    self.secondaryPeerConnection.addIceCandidate(candidate, function(success) {}, function(error) {
                        if (self.debug) {
                            console.log(error);
                        }
                    });
                }
            } else if (message.type === 'chat') {
                self.event.emit('chatMessage', message);
            }
        }
    });

    myChannel.on('typing', function(message) {
        if (message.destination === self.userId) {
            if (message.type === 'typing') {
                self.event.emit('typingMessage', message);
            }
        }
    });






}

/**
 * Remove userid
 * @private
 * @param {Object} self
 * @param {String} userid
 * @returns {undefined}
 */
function _removeUser(self, userId) {
    var length = self.userIds.length;
    if (userId && length) {
        var start;
        for (start = 0; start < length; start++) {
            var id = self.userIds[start];
            if (id === userId) {
                self.userIds.splice(start, 1);
                if (self.debug) {
                    //   console.log(userId + ' User removed from userIds');
                }
                break;
            }
        }
    }
}

/**
 * Initialize deafult channel
 * @private
 * @param {Object} self
 * @returns {undefined}
 */
var _initChannel = function(self) {

    if (!self.channel) {
        var channel = _openSignalingChannel(self, '');
        self.channel = channel;
        console.log('channel', channel);

    } else {
        var channel = self.channel
    }

    console.log(self.roomId);
    if (self.roomId) {
        //        if (self.isSecondDeviceConnected)
        //            channel.emit('create_join', {room: self.roomId, from: self.secondUserId, userName: self.userName, user: self.user});
        //        else
        console.log('create_join');
        channel.emit('create_join', { room: self.roomId, appointmentId: self.appointmentId, from: self.userId, userName: self.userName, user: self.user });
    }

    channel.on('room.created', function(room) {
        if (self.isSelfChannelCreated) {
            return true;
        }
        if (self.debug) {
            console.log('Room created ' + room);
        }
        _createMyChannel(self);
        //  self.initiator = true;
    });
    channel.on('room.join', function() {
        if (self.debug) {
            console.log('User send request to join room');
        }
    });
    channel.once('room.joined', function(data) {
        if (self.debug) {
            console.log('User joined to ' + data.room);
        }



        self.event.emit('joinRoom', data);
        self.isChannelReady = true;
        if (data.from === self.userId) {
            console.log('join room webrtc.js', data);
            _createMyChannel(self);
        }
        console.log('data.userList', data.userList);
        data.userList.forEach(function(user, index) {
            //  console.log(user);

            var otherUserId = user.id;
            if (!self.offerChannels[otherUserId]) {

                if (user.user.user_role != self.user.user_role && otherUserId !== self.userId) {

                    self.offerChannels[otherUserId] = _openSignalingChannel(self, otherUserId);
                    console.log('creating offer channel ', self.offerChannels, '  ==id===', otherUserId, ' ===self object==', self);
                    self.offerChannels[otherUserId].on('message', function(msg) {
                        if (msg.destination === self.userId && msg.type === 'chat') {
                            self.event.emit('chatMessage', msg);
                        }
                    });
                }
            }

        });
        //console.log('self.offerChannels', self.offerChannels);
    });
    channel.on('room.bye', function(data) {
        if (self.debug) {
            console.log('User left room ' + data.from);
        }
        _removeUser(self, data.from);
        self.hangupCall(data.from);
    });
    channel.on('endCall', function(data) {
        if (self.debug) {
            console.log('End Call ');
        }
        // channel.emit('bye', {from: self.userId});
        self.disconnectCall();
        self.event.emit('endCall', data);
    });

    channel.on('draw', function(data) {
        self.event.emit('draw', data);
    });

    channel.on('checkRoom', function(data) {
        console.log('webrtc event on checkroom', data);
        self.event.emit('checkRoom', data);
    });


    channel.on('message', function(message) {

        console.log('main channel message', message);
        switch (message.type) {
            case 'newParticipant':
                var otherUserId = message.from;
                if (!self.previousNewParticipant) {
                    self.previousNewParticipant = message.from;
                } else if (self.previousNewParticipant === message.from) {
                    break;
                }
                if (!self.isSecondDeviceConnected) {
                    self.offerChannels[otherUserId] = _openSignalingChannel(self, otherUserId);

                    self.offerChannels[otherUserId].on('message', function(msg) {
                        //  console.log('msg', msg);
                        if (msg.destination === self.userId) {
                            if (msg.type === 'answer') {
                                if (self.debug) {}
                                //  console.log('from id answer', msg);
                                if (!self.isSecondDeviceConnected) {
                                    // console.log(self.offerPeerConnections[msg.from].signalingState);
                                    self.offerPeerConnections[msg.from].setRemoteDescription(
                                        new RTCSessionDescription(msg.sessionDescription),
                                        function() {},
                                        function(error) {
                                            if (self.debug) {
                                                console.log(error);
                                            }
                                        }
                                    );
                                } else {
                                    self.secondaryPeerConnection.setRemoteDescription(
                                        new RTCSessionDescription(msg.sessionDescription),
                                        function() {},
                                        function(error) {
                                            if (self.debug) {
                                                console.log(error);
                                            }
                                        }
                                    );
                                }
                            } else if (msg.type === 'candidate') {
                                var candidate = new RTCIceCandidate({
                                    sdpMLineIndex: msg.candidate.label,
                                    candidate: msg.candidate.candidate
                                });
                                if (self.debug) {
                                    //  console.log('Got ice candidate from ' + msg.from);
                                }


                                //   console.log(self.offerPeerConnections);
                                if (!self.isSecondDeviceConnected) {
                                    self.offerPeerConnections[message.from].addIceCandidate(candidate, function(success) {}, function(error) {
                                        if (self.debug) {
                                            console.log(error);
                                        }
                                    });
                                } else {
                                    self.secondaryPeerConnection.addIceCandidate(candidate, function(success) {}, function(error) {
                                        if (self.debug) {
                                            console.log(error);
                                        }
                                    });
                                }
                            } else if (msg.destination === self.userId && msg.type === 'chat') {
                                self.event.emit('chatMessage', msg);
                            }
                        }
                    });
                }
                if (!message.userRole)
                    self.createOffer(message.from);
                else if (message.userRole === self.user.user_role) {
                    console.log('sending offer');
                    self.createOffer(message.from);
                }
                break;
            case 'bye':
                if (self.debug) {}

                break;
            case 'chat':
                self.event.emit('chatMessage', message);
                break;
            case 'draw':
                self.event.emit('draw', message);
                break;
            case 'enableAdmitButon':
                self.event.emit('enableAdmitButon', message);
                break;

            case 'add_doctor':
                self.event.emit('add_doctor', message);
                break;

            case 'add_patient':
                self.event.emit('add_patient', message);
                break;

            case 'book_appointment':
                self.event.emit('book_appointment', message);
                break;

            case 'cancel_appointment':
                self.event.emit('cancel_appointment', message);
                break;

            case 'reschedule_appointment':
                self.event.emit('reschedule_appointment', message);
                break;

            case 'accept_appointment':
                self.event.emit('accept_appointment', message);
                break;

            case 'add_rating_review':
                self.event.emit('add_rating_review', message);
                break;

            case 'delete_doctor_schedule':
                self.event.emit('delete_doctor_schedule', message);
                break;

            case 'enableSecondCamera':
                self.isSecondDeviceConnected = true;
                break;
            case 'showWhiteBoard':
                self.event.emit('showWhiteBoard', message);
                break;


            case 'start_call':
                self.event.emit('start_call', message);
                break;
        }
    });

    channel.on('groupTyping', function(message) {
        //  console.log('recieve group typing', message);
        if (message.type === 'typing') {
            self.event.emit('groupTypingMessage', message);
        }
    });

    channel.on('joinWaitingRoom', function(data) {
        console.log(data);
        console.log("joinWaitingRoom");
        self.event.emit('joinWaitingRoom', data);
        //  console.log('recieve group typing', message);

    });


    channel.on('setName', function(data) {
        //    console.log('webrtc setName', data)
        self.event.emit('setName', data);
    });
    window.onbeforeunload = function(event) {
        alert(1);
        channel.emit('message', { type: 'bye', from: self.userId, roomId: self.roomId });
        channel.emit('bye', { from: self.userId });
        return null;
    }

}




/**
 * Place video call
 * @returns {undefined}
 */
CodiantWebrtc.prototype.secondCameraCall = function(meetingCode, cameraDevice) {
    // console.log('device', cameraDevice);
    this.isSecondDeviceConnected = true;
    this.channel.emit('message', { from: this.userId, type: 'enableSecondCamera' });
    _initChannel(this);
    var constraints = _setSecondCameraConstraints(cameraDevice);
    if (self.debug) {
        //  console.log('Media constraints ' + constraints);
    }
    this.type = 'video';
    _handleUserMedia(this, constraints);
}



/**
 * Place video call
 * @returns {undefined}
 */
CodiantWebrtc.prototype.placeVideoCall = function(meetingCode, options) {

    this.roomId = options.roomId;
    this.iceServers = options.iceServers;
    this.appointmentId = options.appointmentId;
    console.log('self user id ', this.userId);
    _initChannel(this);

    //this.channel.emit('startCall', {meetingCode: meetingCode, type: 'startCall'});
    var constraints = _getUserMediaConstraints('video');
    if (self.debug) {
        //  console.log('Media constraints ' + constraints);
    }
    this.type = 'video';
    _handleUserMedia(this, constraints);
}


/**
 * Start Text Chat
 * @returns {undefined}
 */
//CodiantWebrtc.prototype.startTextChat = function(roomId) {
//    console.log("starttextchat");
//    this.roomId = roomId;
//    _initChannel(this);
//}



/**
 * Place audio call
 * @returns {undefined}
 */
CodiantWebrtc.prototype.placeAudioCall = function() {
    _initChannel(this);
    this.type = 'audio';
    var constraints = _getUserMediaConstraints('audio');
    _handleUserMedia(this, constraints);
    if (self.debug) {
        // console.log('Media constraints ' + constraints);
    }
}

/**
 * Send message to group
 * @returns {undefined}
 */
CodiantWebrtc.prototype.sendGroupMessage = function(message, time, data) {
    if (data.room) {
        this.channel.emit('message', { from: this.userId, room: this.roomId, time: time, message: message, type: 'chat', data: data });
    } else {
        console.log({ from: this.userId, time: time, message: message, type: 'chat' });
        this.channel.emit('message', { from: this.userId, room: "", time: time, message: message, type: 'chat', data: data });
    }
}


/**
 * enable doctor admit button
 * @returns {undefined}
 */
CodiantWebrtc.prototype.enableAdmitButon = function(to, AppointmentId) {

    console.log('user', this.user);

    this.channel.emit('message', { from: this.userId, fromUser: this.user, to: to, appId: AppointmentId, type: 'enableAdmitButon' });
}


/**
 * send site notification
 * @returns {undefined}
 */
CodiantWebrtc.prototype.sendNotification = function(to, data, notificationType) {

    this.channel.emit('message', { from: this.userId, to: to, data: data, type: notificationType });
}




CodiantWebrtc.prototype.showWhiteBoard = function(room) {

    this.channel.emit('message', { from: this.userId, type: 'showWhiteBoard' });
    this.channel.emit('showWhiteBoard', { room: room });
}



/*
 * Check Room Available
 * @param {type} Meetings array
 * @param {type} appCode
 * @returns {undefined}
 */


CodiantWebrtc.prototype.checkRoomAvailable = function(meetings, doctorId) {
    this.channel.emit('checkRoom', meetings, doctorId);
}


/*
 * 
 * @param {type} command
 * @param {type} room
 * @returns {undefined}
 */
CodiantWebrtc.prototype.admit = function(AppointmentId, appCode) {
    this.channel.emit('message', { from: this.userId, appId: AppointmentId, code: appCode, type: 'start_call' });
}



/**
 * draw on whiteboard
 * @returns {undefined}
 */
CodiantWebrtc.prototype.draw = function(command, room) {

    this.channel.emit('draw', { command: command, room: room });
}






/**
 * Send message to user
 * @returns {undefined}
 */
CodiantWebrtc.prototype.sendPrivateMessage = function(userId, message) {
    this.offerChannels[userId].emit('message', {
        from: this.userId,
        destination: userId,
        message: message,
        type: 'chat'
    });
}

CodiantWebrtc.prototype.sendPrivateTypingMessage = function(userId) {
    this.offerChannels[userId].emit('typing', {
        from: this.userId,
        destination: userId,
        type: 'typing'
    });
}

CodiantWebrtc.prototype.sendGroupTypingMessage = function() {
    this.channel.emit('typing', {
        from: this.userId,
        type: 'typing'
    });
}

CodiantWebrtc.prototype.setName = function() {
    console.log("setName called from webrtc.")
    this.channel.emit('setName', {
        userId: this.userId,
        userName: this.userName
    });
}



/**
 * Get user media success callback
 * @returns {undefined}
 */
CodiantWebrtc.prototype._gotUserMediaForInvite = function(self, stream) {
    if (self.debug) {
        //   console.log("_gotUserMediaForInvite  =>" + self.type);
    }

    self.previousStream = stream;
    console.log(self.isSecondDeviceConnected);
    if (!self.isSecondDeviceConnected) {
        self.localStream = stream;

        self.event.emit('localStream', stream);
    } else {
        self.secondLocalStream = stream;
    }

    if (self.is_switching) {
        Object.keys(self.offerPeerConnections).forEach(function(item) {

            self.createOffer(item);
        });
    } else {
        if (this.isSecondDeviceConnected) {
            self.channel.emit('message', { type: 'newParticipant', from: self.userIds[0], userRole: self.user.user_role });
        } else {
            console.log('newParticipant condition', self.channel);
            self.channel.emit('message', { type: 'newParticipant', from: self.userId });
        }
    }
}

/**
 * Create offer
 * @returns {undefined}
 */
CodiantWebrtc.prototype.createOffer = function(to) {
    var self = this;
    if (!this.isSecondDeviceConnected)
        var sdpConstraints = _getSdpConstraints(this.type);
    else {
        if (!this.setSdpForOtherCamera)
            var sdpConstraints = _getSdpConstraintsForOther(this.type);
        else
            var sdpConstraints = _getSdpConstraintsForCamera(this.type);
    }
    console.log('offer channel', this.offerChannels);
    var channel = this.offerChannels[to];
    if (this.isSecondDeviceConnected && self.user.user_role === 'patient' && self.userIds[0] === to) {

    }

    var tracks = self.localStream.getVideoTracks();
    _setTrackEnabled(tracks, true);
    if (self.isSecondDeviceConnected) {
        self.secondaryPeerConnection = _createPeerConnection(self, channel, to, self.is_switching, true);
        if (self.previousStream) {
            self.secondaryPeerConnection.removeStream(self.previousStream);
        }
        console.log(self.secondLocalStream);
        self.secondaryPeerConnection.addStream(self.secondLocalStream);
        self.secondaryPeerConnection.createOffer(function(sessionDescription) {
            self.secondaryPeerConnection.setLocalDescription(sessionDescription);
            if (self.debug) {}
            sessionDescription.sdp = _setSDPBandwidth(sessionDescription.sdp);

            channel.emit('message', {
                sessionDescription: sessionDescription,
                type: 'offer',
                from: self.userId,
                destination: to,
                switching: self.is_switching
            });

        }, function(error) {
            if (self.debug) {
                console.log(error);
            }
        }, sdpConstraints);
    } else {
        self.offerPeerConnections[to] = _createPeerConnection(self, channel, to, self.is_switching, true);


        if (self.previousStream) {
            self.offerPeerConnections[to].removeStream(self.previousStream);
        }
        self.offerPeerConnections[to].addStream(self.localStream);
        self.offerPeerConnections[to].createOffer(function(sessionDescription) {
            self.offerPeerConnections[to].setLocalDescription(sessionDescription);

            sessionDescription.sdp = _setSDPBandwidth(sessionDescription.sdp);

            if (!self.isSecondDeviceConnected) {
                channel.emit('message', {
                    sessionDescription: sessionDescription,
                    type: 'offer',
                    from: self.userId,
                    destination: to,
                    switching: self.is_switching
                });
            } else {
                channel.emit('message', {
                    sessionDescription: sessionDescription,
                    type: 'offer',
                    from: self.userId,
                    destination: to,
                    switching: self.is_switching
                });
            }
        }, function(error) {
            if (self.debug) {
                console.log(error);
            }
        }, sdpConstraints);
    }
}

/**
 * Create answer for offerer
 * @returns {undefined}
 */
CodiantWebrtc.prototype.createAnswer = function(channel, message) {
    var self = this;
    console.log("Create answer");
    if (self.isSecondDeviceConnected)
        var sdpConstraints = _getSdpConstraintsForCamera(this.type);
    else
        var sdpConstraints = _getSdpConstraints(this.type);
    if (self.isSecondDeviceConnected) {
        self.secondaryPeerConnection = _createPeerConnection(self, channel, message.from, message.switching, false);
        self.secondaryPeerConnection.setRemoteDescription(
            new RTCSessionDescription(message.sessionDescription),
            function() {},
            function(error) {
                if (self.debug) {
                    console.log(error);
                }
            }
        );
        if (self.previousStream) {
            self.secondaryPeerConnection.removeStream(self.previousStream);
        }
        self.secondaryPeerConnection.addStream(self.localStream);
        self.secondaryPeerConnection.createAnswer(function(sessionDescription) {
            self.secondaryPeerConnection.setLocalDescription(sessionDescription);
            if (self.debug) {
                //  console.log('Sending answer to channel ' + message.from);
            }
            sessionDescription.sdp = _setSDPBandwidth(sessionDescription.sdp);


            channel.emit('message', {
                sessionDescription: sessionDescription,
                type: 'answer',
                from: self.userId,
                destination: self.userIds[0]
            });

        }, function(error) {
            if (self.debug) {
                console.log(error);
            }
        }, sdpConstraints);
    } else {
        self.answerPeerConnections[message.from] = _createPeerConnection(self, channel, message.from, message.switching, false);
        console.log('answer peer connection', self.answerPeerConnections);

        self.answerPeerConnections[message.from].setRemoteDescription(
            new RTCSessionDescription(message.sessionDescription),
            function() {},
            function(error) {
                if (self.debug) {
                    console.log(error);
                }
            }
        );
        if (self.previousStream) {
            self.answerPeerConnections[message.from].removeStream(self.previousStream);
        }
        self.answerPeerConnections[message.from].addStream(self.localStream);
        self.answerPeerConnections[message.from].createAnswer(function(sessionDescription) {
            self.answerPeerConnections[message.from].setLocalDescription(sessionDescription);
            if (self.debug) {
                //  console.log('Sending answer to channel ' + message.from);
            }
            sessionDescription.sdp = _setSDPBandwidth(sessionDescription.sdp);


            if (self.isSecondDeviceConnected) {
                channel.emit('message', {
                    sessionDescription: sessionDescription,
                    type: 'answer',
                    from: self.userId,
                    destination: self.userIds[0]
                });
            } else {
                channel.emit('message', {
                    sessionDescription: sessionDescription,
                    type: 'answer',
                    from: self.userId,
                    destination: message.from
                });
            }

        }, function(error) {
            if (self.debug) {
                console.log(error);
            }
        }, sdpConstraints);
    }
}

/**
 * Handle onicecandidate event
 * @param {Object} self
 * @param {Object} event
 * @returns {undefined}
 */
CodiantWebrtc.prototype._gotLocalIceCandidate = function(self, event, channel, to) {
    if (self.is_switching) {
        return;
    }

    if (event.candidate) {

        if (self.debug) {
            //  console.log("Local ICE " + event.candidate.sdpMid + " candidate: " + event.candidate.candidate);
        }

        var candidate = {
            candidate: event.candidate.candidate,
            sdpMid: event.candidate.sdpMid,
            sdpMLineIndex: event.candidate.sdpMLineIndex
        };

        if (self.debug) {
            //  console.log('ice candidate from ' + self.userId);
        }
        channel.emit('message', { candidate: candidate, type: 'candidate', from: self.userId, destination: to });
    } else {
        if (self.debug) {
            //   console.log('Ended ice candidate');
        }
    }
}

/**
 * Handle onaddstream event
 * @param {Object} self
 * @param {Object} event
 * @returns {undefined}
 */
CodiantWebrtc.prototype._onAddStream = function(self, event, to) {
    if (self.debug) {
        // console.log('Remote stream added');
    }
    self.userIds.push(to);

    if (self.isSecondDeviceConnected)
        self.event.emit('otherStream', to, event.stream);
    else
        self.event.emit('remoteStream', to, event.stream);
}

/**
 *Mute audio
 */
CodiantWebrtc.prototype.muteAudio = function() {
    var tracks = this.localStream.getAudioTracks();
    _setTrackEnabled(tracks, false);
}

/**
 *UnMute audio
 */
CodiantWebrtc.prototype.unMuteAudio = function() {
    var tracks = this.localStream.getAudioTracks();
    _setTrackEnabled(tracks, true);
}

/**
 *Mute video
 */
CodiantWebrtc.prototype.muteVideo = function() {
    var tracks = this.localStream.getVideoTracks();
    // console.log('tracks', tracks);
    _setTrackEnabled(tracks, false);
}

/**
 *UnMute video
 */
CodiantWebrtc.prototype.unMuteVideo = function() {
    var tracks = this.localStream.getVideoTracks();
    _setTrackEnabled(tracks, true);
}

/**
 *Stop call
 */
CodiantWebrtc.prototype.stopCall = function() {
    this.localStream.getAudioTracks()[0].stop();
    this.localStream.getVideoTracks()[0].stop();
}






/**
 * Hangup call
 * @returns {undefined}
 */
CodiantWebrtc.prototype.hangupCall = function(from) {
    if (Object.keys(this.offerPeerConnections).length && this.offerPeerConnections[from]) {
        this.offerPeerConnections[from].close();
        this.offerPeerConnections[from] = null;
        delete this.offerPeerConnections[from];
        if (this.debug) {
            //  console.log('offerer', Object.keys(this.offerPeerConnections));
            //  console.log('Removed ' + from + 'user offer peer connection');
        }
    }
    if (Object.keys(this.answerPeerConnections).length && this.answerPeerConnections[from]) {
        this.answerPeerConnections[from].close();
        this.answerPeerConnections[from] = null;
        delete this.answerPeerConnections[from];
        if (this.debug) {
            //  console.log('Removed ' + from + 'user answer peer connection');
            //  console.log('answerer', Object.keys(this.answerPeerConnections));
        }
    }
    if (Object.keys(this.offerChannels).length && this.offerChannels[from]) {
        this.offerChannels[from].disconnect();
        delete this.offerChannels[from];
        if (this.debug) {
            //   console.log('Removed ' + from + 'user answer peer connection');
            //   console.log('answerer', Object.keys(this.answerPeerConnections));
        }
    }
    this.event.emit('removeStream', from);
    this.channel.emit('endCall', { from: this.userId, room: this.roomId, isInitiator: this.initiator });
}

/**
 * Diconnect all peers
 * @returns {undefined}
 */
CodiantWebrtc.prototype.disconnectCall = function() {
    if (this.offerPeerConnections.length) {
        this.offerPeerConnections.forEach(function(offerPeer) {
            offerPeer.close();
            offerPeer = null;
        });
    }
    if (this.answerPeerConnections.length) {
        this.answerPeerConnections.forEach(function(answerPeer) {
            answerPeer.close();
            answerPeer = null;
        });
    }
}


CodiantWebrtc.prototype.startCall = function() {

}

/**
 * End call
 * @returns {undefined}
 */
CodiantWebrtc.prototype.endCall = function() {

    this.channel.emit('endCall', { from: this.userId, room: this.roomId, isInitiator: this.initiator });
    this.channel.emit('bye', { from: this.userId });
    this.disconnectCall();
    this.event.emit('endCall');
    this.channel.disconnect();

}

/**
 * Start screen sharing
 * @returns {undefined}
 */
CodiantWebrtc.prototype.startScreenSharing = function() {
    _initChannel(this);
    this.type = 'video';
    var constraints = _getScreenSharingConstraints(webrtcDetectedBrowser || 'firefox');
    _handleUserMedia(this, constraints, true);
    if (self.debug) {
        //   console.log('Media Constraints >' + constraints);
    }
    _createMyChannel(this);
    this.is_switching = true;
}

CodiantWebrtc.prototype.resumeScreenSharing = function() {

}

/**
 * Stop screen sharing
 * @returns {undefined}
 */
CodiantWebrtc.prototype.stopSharing = function() {
    this.placeVideoCall();
    this.is_switching = true;
}

/**
 * Start audio/video recording
 * @param {String} userId
 * @returns {undefined}
 */
CodiantWebrtc.prototype.startRecording = function(userId) {
    var options = { mimeType: 'video/webm', bitsPerSecond: 100000 },
        self = this,
        stream = this.remoteStreams[userId][0];
    self.recordedBlobs[userId] = [];
    try {

        this.mediaRecorder[userId] = new MediaRecorder(stream, options);
    } catch (e0) {
        if (self.debug) {
            console.log('Unable to create MediaRecorder with options Object: ', e0);
        }
        try {
            options = { mimeType: 'video/webm,codecs=vp9', bitsPerSecond: 100000 };
            this.mediaRecorder[userId] = new MediaRecorder(stream, options);
        } catch (e1) {
            if (self.debug) {
                console.log('Unable to create MediaRecorder with options Object: ', e1);
            }
            try {
                options = 'video/vp8'; // Chrome 47
                this.mediaRecorder[userId] = new MediaRecorder(stream, options);
            } catch (e2) {
                console.log('MediaRecorder is not supported by this browser.\n\n' +
                    'Try Firefox 29 or later, or Chrome 47 or later, with Enable experimental Web Platform features enabled from chrome://flags.');
                if (self.debug) {
                    console.log('Exception while creating MediaRecorder:', e2);
                }
                return;
            }
        }
    }
    this.mediaRecorder[userId].ondataavailable = function(event) {
        if (event.data && event.data.size > 0) {
            self.recordedBlobs[userId].push(event.data);
        }
    };
    this.mediaRecorder[userId].start(10000);
    if (self.debug) {
        console.log('MediaRecorder started for user ' + userId);
    }
}

/**
 * Pause audio/video recording
 * @param {String} userId
 * @returns {undefined}
 */
CodiantWebrtc.prototype.pauseRecording = function(userId) {
    this.mediaRecorder[userId].pause();
    if (self.debug) {
        console.log('MediaRecorder paused for ' + userId);
    }
}

/**
 * Resume audio/video recording
 * @param {String} userId
 * @returns {undefined}
 */
CodiantWebrtc.prototype.resumeRecording = function(userId) {
    this.mediaRecorder[userId].resume();
    if (self.debug) {
        console.log('MediaRecorder resume for ' + userId);
    }
}

/**
 * Stop audio/video recording
 * @param {String} userId
 * @returns {undefined}
 */
CodiantWebrtc.prototype.stopRecording = function(userId) {
    this.mediaRecorder[userId].stop();
    if (self.debug) {
        console.log('MediaRecorder stopped for ' + userId);
    }
}

/**
 * Download recorded audio/video
 * @param {String} userId
 * @returns {undefined}
 */
CodiantWebrtc.prototype.downloadRecording = function(userId) {
    //debugLog(this, 'Recorded blobs', this.recordedBlobs[userId]);
    var blob = new Blob(this.recordedBlobs[userId], { type: 'video/webm' });
    var url = window.URL.createObjectURL(blob);
    var a = document.createElement('a');
    a.style.display = 'none';
    a.href = url;
    a.download = userId + 'recording.webm';
    document.body.appendChild(a);
    a.click();
    setTimeout(function() {
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
    }, 100);
}

/**
 * Lock room
 */
CodiantWebrtc.prototype.lockRoom = function() {
    if (!this.isRoomLocked) {
        this.channel.emit('room_lock', { room: this.roomId });
        this.isRoomLocked = true;
    }
}

/**
 * Unlock room
 */
CodiantWebrtc.prototype.unlockRoom = function() {
    if (this.isRoomLocked) {
        this.channel.emit('room_unlock', { room: this.roomId });
        this.isRoomLocked = false;
    }
}