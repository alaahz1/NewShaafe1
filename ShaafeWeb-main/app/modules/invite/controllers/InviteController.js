
!(function () {
    'use strict';

    function InviteController($scope, $rootScope, $state, $stateParams, $timeout, $window, $ngBootbox, appConstant, Service, UtilityService, SocketService, FabricService, $location, $translatePartialLoader) {
        $translatePartialLoader.addPart('invite');

        $scope.fontSize = 2;
        $scope.hasUndo = false;
        $scope.hasRedo = false;
        $scope.meetingCode = $stateParams.id;
        $scope.localVideoVoice = false;
        $scope.availableUsers = [];
        $scope.checkAudioMute = false;
        $scope.checkVideoMute = false;
        $scope.WhiteBoardVisible = false;
        $scope.showfullScreen = false;
        $scope.roomMembers = [];
        $scope.currentChatUser;
        $scope.message = "";
        $scope.currentChat = [];
        $scope.currentRoom;
        $scope.unreadCount = 0;
        $scope.waitingRooms = [];
        $scope.secondCameraDevice = [];
        $scope.deviceList = [];
        $scope.showSecondCamera = false;
        $scope.guestUserCam = false;
        $scope.isScreenSharing = false;
        $scope.appointmentId;
        $scope.toUser;
        $scope.isConnected = false;
        $scope.showSecondFullScreen;
        $scope.mainCount = 0;
        $scope.chatLoader = false;
        $scope.currentChatPage = 1;
        $scope.loadMoreShow = false;
        $scope.appointmentData;
        $scope.prortc;
        $scope.timezone = UtilityService.currentTimezone();
        $scope.patientId = "";
        $scope.doctorId = "";
        $scope.clinicId = "";
        $scope.isApproval = false;
        $scope.navbarOptions = [];
        $scope.toUserEmail = "";
        $scope.patientEmail = "";

        $scope.recieveMessage = recieveMessage;
        $scope.initializeUsersMedia = initializeUsersMedia;
        $scope.mutedVideo = mutedVideo;
        $scope.fullScreen = fullScreen;
        $scope.muteAudio = muteAudio;
        $scope.muteVideo = muteVideo;
        $scope.endCall = endCall;
        $scope.InviteeEndCall = InviteeEndCall;
        $scope.redirectEndCall = redirectEndCall;
        $scope.showWhiteBoard = showWhiteBoard;
        $scope.openChating = openChating;
        $scope.emit = emit;
        $scope.sendMessage = sendMessage;
        $scope.addSecondCamera = addSecondCamera;
        $scope.refreshDevices = refreshDevices;
        $scope.generateID = generateID;
        $scope.openWaitingRoomChating = openWaitingRoomChating
        $scope.closeChating = closeChating;
        $scope.switchCamera = switchCamera;
        $scope.shareScreen = shareScreen;
        $scope.isSwitchCamera = false;
        $scope.SecondFullScreen = SecondFullScreen;
        $scope.approval = approval;
        $scope.disconnectSecondCamera = disconnectSecondCamera;
        $scope.switchSecondCamera = switchSecondCamera;
        $scope.switchRemoteCamera = switchRemoteCamera;
        $scope.switchDoctorCamera = switchDoctorCamera;
        $scope.switchPatientCamera = switchPatientCamera;
        $scope.switchGuestCamera = switchGuestCamera;
        $scope.switchShareCameraScreen = switchShareCameraScreen;
        $scope.dischargeSummary = dischargeSummary;

        $scope.patientSocketId = '';
        $scope.doctorSocketId = '';
        $scope.guestSocketId = '';
        $scope.screensharetab = false;

        $scope.openMoreoption = function () {
            angular.element("#openMoreItem").toggleClass('active');
        }
        $scope.openwhiteboardMoreoption = function () {
            angular.element("#openwhiteboardMoreItem").toggleClass('active');
        }
        setTimeout(function () {
            angular.element(window).resize(function () {
                var chkwidth = $('#leftSection').width();
                canvas.setWidth(chkwidth);
            }).resize();
        }, 100);



        var localvideoElement = document.getElementById('local_video');
        var deviceList = document.querySelector('#deviceList');
        var otherVideo = document.getElementById("other_video");
        var remoteVideo = document.getElementById('remote_video');

        var date = UtilityService.currentDateTime();

        Service.httpGet('/guest-user/get-appointment', {code: $scope.meetingCode, email: $location.search().email}, function (response) {
            if (response.success) {
                $scope.appointmentData = response.data.appointment;
                $scope.appointmentId = response.data.appointment.id;

                $scope.toUser = response.data.doctor.user_id.id;
                $scope.toUserEmail = response.data.doctor.user_id.email;
                $scope.patientEmail = response.data.patient.user_id.email;
                $scope.roomMembers.push(response.data.doctor);
                $scope.doctorId = response.data.doctor.id;
                $scope.inviteeNumber = response.data.inviteeNumber;

                SocketService.call(function (stream) {

                    localvideoElement.srcObject = stream;
                    localvideoElement.muted = 'muted';
                    localvideoElement.play();
                    SocketService.connect(appConstant.socketUrl, $scope.meetingCode, 'guest', response.data.guestUser.id,{"invitee_number":$scope.inviteeNumber});
                });
                $scope.prortc = SocketService.prortc();
                //$scope.prortc.isSecondary=true;
            } else {
                UtilityService.showToast('error', Message.getErrorMessage('invalid_meeting'));
                // $scope.redirectEndCall();
            }
        }, function (error) {
            UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
        });



        //console.log($rootScope.myProfileDetail);
        $scope.webrtcTimeOut = $timeout(function () {
            Service.bootboxAlert('other_user_available_error');
            //$scope.redirectEndCall();
        }, 300000);

        /*-----------------Start webRTC Code------------------------- */

//        if($rootScope.user.user_role==='patient')
        $('body').addClass('webrtc-page');
        var chkwidth = $('#leftSection').width();


        $scope.refreshDevices();


        //console.log('$rootScope.user', $rootScope.user);

        function approval()
        {
            $scope.isApproval = !$scope.isApproval;
            $scope.prortc.approvalForSharing($scope.isApproval);
        }

        function disconnectSecondCamera()
        {
            $scope.showSecondCamera = false;
            $scope.prortc.disconnectSecondCamera();
            $scope.prortc.detachStream('other_video');
        }


        function refreshDevices()
        {
            $scope.deviceList = [];
            if (!$scope.showSecondCamera)
            {
                navigator.mediaDevices.enumerateDevices().then(function (deviceInfos) {

//                while (deviceList.firstChild) {
//                    deviceList.removeChild(deviceList.firstChild);
//                }
//                var option = document.createElement('option');
//                option.value = '';
//                option.text = 'Select Second Camera';
//                deviceList.appendChild(option);
                    for (var i = 0; i !== deviceInfos.length; ++i) {
                        var deviceInfo = deviceInfos[i];
//                    var option = document.createElement('option');
//                    option.value = deviceInfo.deviceId;
                        if (deviceInfo.kind === 'videoinput') {
//                        option.text = deviceInfo.label || 'Camera ' +
//                                (deviceList.length + 1);
//                        deviceList.appendChild(option);
                            $scope.deviceList.push({text: deviceInfo.label || 'Camera ' + ($scope.deviceList.length + 1), value: deviceInfo.deviceId});
                        }
                    }
                    if (!$scope.$$phase) {
                        $scope.$digest();
                    }
                    // angular.element("#deviceList").selectpicker('refresh');
                }).catch(function (err) {
                    //console.log(err);
                });
            }
            else
            {
                $scope.deviceList.push({text: 'stop', value: 'stop'});
                //console.log($scope.deviceList);
                if (!$scope.$$phase) {
                    $scope.$digest();
                }
            }
        }

        function addSecondCamera(value)
        {
            if (value != '') {
                if (value == 'stop')
                {
                    $scope.disconnectSecondCamera();
                    $scope.refreshDevices();
                }
                else
                {
                    $scope.prortc.createSecondaryStream({audio: false, video: {deviceId: {exact: value}}}, function (stream) {
                        $scope.showSecondCamera = true;
                        $scope.deviceList = [];
                        $scope.deviceList.push({text: 'stop', value: 'stop'});
                        var otherVideo = document.getElementById("other_video");                        
                        $timeout(function () {
                            otherVideo.srcObject = stream;
                            otherVideo.play();
                        }, 2000);                       
                        console.log($scope.deviceList);
                        if (!$scope.$$phase) {
                            $scope.$digest();
                        }

                    });
                }
            }
        }

        function shareScreen() {
            // if (window.isScreenShareExtensionInstalled) {
            if ($scope.prortc.isSwitching) {
                $scope.prortc.stopScreenSharing();
            } else {
                $scope.prortc.shareScreen();
            }
            // }
        }

        function openChating(user, room)
        {
            $("#memberChating").addClass("active");
            $scope.chatLoader = true;
            $scope.currentChatUser = user;
            $scope.currentRoom = room;
            $scope.currentChat = [];
            $scope.mainCount = $scope.mainCount - $scope.unreadCount;
            $scope.unreadCount = 0;
            $scope.appointmentId = $scope.appointmentData.id;

            Service.httpGet('/message/' + $scope.appointmentId + '/message-list?page=' + $scope.currentChatPage, {}, function (response) {
                //console.log(response);
                $scope.chatLoader = false;
                if (response.success)
                {
                    if ((response.data._meta.pageCount) && (response.data._meta.pageCount != $scope.currentChatPage))
                    {
                        $scope.currentChatPage = $scope.currentChatPage + 1;
                        $scope.loadMoreShow = true;
                    }
                    angular.forEach(response.data.items, function (value, index) {
                        //console.log(value);
                        var message = {from: value.message_recipients.from_user_id, time: value.created_at, message: value.message, type: 'chat'};
                        //console.log($rootScope.user.id);
                        //console.log(value.message_recipients[0].from_user_id);
                        if ($rootScope.user.id == value.message_recipients[0].from_user_id)
                        {
                            message.messageType = 'send';
                        }
                        else
                        {
                            message.messageType = 'recieve';
                        }
                        $scope.currentChat.push(message);
                    });
                    //console.log($scope.currentChat);
                    //console.log($scope.currentRoom);
                    $(".message-listing").mCustomScrollbar("update");
                    $timeout(function () {
                        $(".message-listing").mCustomScrollbar("scrollTo", "bottom");
                    }, 500);
                }
            }, function (error) {
                $scope.chatLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }




        $scope.prortc.on('localStream', function (stream) {

            localvideoElement.srcObject = stream;
            localvideoElement.muted = true;
            localvideoElement.play();
        });

        $scope.prortc.on('disconnected_peer', function (data) {
            $scope.showSecondCamera = false;
            $scope.isConnected = false;
            $scope.prortc.detachStream('other_video');
            $scope.prortc.detachStream('remote_video');
            $scope.prortc.detachStream('remote_video1');
            if (!$scope.$$phase) {
                $scope.$digest();
            }
        });

        $scope.prortc.on('switch_stream', function (data) {
            var stream = $scope.prortc.remoteStreams[data.socketId];
            $scope.prortc.attachStream(stream, 'remote_video');
            $scope.prortc.attachStream(stream, 'remote_video1');
        });

        $scope.prortc.on('checkSecondary', function (data) {
            console.log("checksecondary", data.secondary);
            if (data.secondary == true) {
                $scope.prortc.isSecondary = true;
                //$scope.prortc.isSecondaryStreamGot = false;
            }
        });

        $scope.prortc.on('chatMessage', function (data) {
            if ($scope.appointmentId == data.data.appointment_id && data.data.to_user_id == $rootScope.user.id)
            {
                recieveMessage(data);
            }
            else
            {
                $scope.mainCount++;
                if (data.room)
                {
                    $scope.unreadCount = $scope.unreadCount + 1;
                }
                else
                {
                    angular.forEach($scope.waitingRooms, function (value, index) {
                        console.log(value);
                        if (value.appointmentId == data.data.appointment_id)
                        {
                            value.count++;
                            return;
                        }
                    });
                }
                if (!$scope.$$phase) {
                    $scope.$digest();
                }
            }
        });


        $scope.prortc.on('setName', function (data) {
            //console.log('setName');
            setRemoteUserName(data);
        });

        $scope.prortc.on('remote_stream', function (stream, socketId) {
            console.log('remote_stream', $scope.prortc.socketUserRole);
//            console.log('stream',stream);
//            console.log("socket_id",socketId);
            $scope.isConnected = true;
            $scope.$digest();
            var videoElement = document.getElementById("remote_video");
            var videoElement1 = document.getElementById("remote_video1");
            var patientElement = document.getElementById("patient_video");
            var secondinviteElement = document.getElementById("secondInvite_video");
            videoElement.autoplay = true;
            videoElement1.autoplay = true;
            secondinviteElement.autoplay = true;
            patientElement.autoplay = true;

            for (var i = 0; i < $scope.prortc.socketUserRole.length; i++) {
                if ($scope.prortc.socketUserRole[i].id == socketId) {
                    if ($scope.prortc.socketUserRole[i].user_role == 'doctor') {
                        $scope.doctorSocketId = $scope.prortc.socketUserRole[i].id;
                        $scope.prortc.attachStream(stream, 'remote_video');
                        $scope.prortc.attachStream(stream, 'remote_video1');
                    } else if ($scope.prortc.socketUserRole[i].user_role == 'patient' || $scope.prortc.socketUserRole[i].user_role == 'nurse') {
                        $scope.patientSocketId = $scope.prortc.socketUserRole[i].id;
                        $scope.prortc.attachStream(stream, 'patient_video');
                    } else if ($scope.prortc.socketUserRole[i].user_role == 'guest') {
                        $scope.guestSocketId = $scope.prortc.socketUserRole[i].id;
                        Service.httpGet('/guest-user/guest-detail', {id: $scope.prortc.socketUserRole[i].user_id}, function (response) {
                            if (response.success) {
                                console.log(response);
                                $timeout(function () {
                                    $scope.guestUserCam = true;
                                }, 3000);
                                $scope.prortc.attachStream(stream, 'secondInvite_video');
                            }
                        })

                    }
                }
            }


            //$scope.prortc.attachStream(stream, 'remote_video');
            //$scope.prortc.attachStream(stream, 'remote_video1');
            $scope.$broadcast('timer-start');
            $timeout.cancel($scope.webrtcTimeOut);
        });

        $scope.prortc.on('secondary_remote_stream', function (stream, socketId) {
            //console.log('secondary_remote_stream new',socketId);
            var otherVideo = document.getElementById("other_video");
            $scope.prortc.secondaryStreams.push(stream);
            //console.log(stream);
            otherVideo.srcObject = stream;
            $timeout(function () {
              otherVideo.play();
            }, 5000);            
            $scope.showSecondCamera = true;
            if (!$scope.$$phase) {
                $scope.$digest();
            }
        });

        $scope.prortc.on('share_screen', function (stream, socketId) {
            
            $timeout(function () {
                localvideoElement.srcObject = stream;
                localvideoElement.play();
            }, 2000);
            
            $scope.isScreenSharing = true;
            if (!$scope.$$phase) {
                $scope.$digest();
            }
        });

        $scope.prortc.on('remote_stream_share', function (stream, socketId) {
            var videoElement = document.getElementById("remote_video");
            videoElement.autoplay = true;
            var shareScreenElement = document.getElementById("share_screen_video");
            shareScreenElement.autoplay = true;
            $timeout(function () {
                $scope.screensharetab = true;
            }, 3000);
            $scope.prortc.attachStream(stream, 'share_screen_video');
            $scope.prortc.attachStream(stream, 'remote_video');
            $scope.isScreenSharing = true;
            $scope.shareScreenSocketId = socketId;
            if (!$scope.$$phase) {
                $scope.$digest();
            }

            $timeout(function () {
                console.log("remote side");
                $scope.prortc.isSharingStreamGot = true;
            }, 10000);
        });

        $scope.prortc.on('switch_video', function (stream, socketId) {
            $timeout(function () {
                localvideoElement.srcObject = stream;
                localvideoElement.play();
            }, 2000);            
            $scope.isScreenSharing = false;
            if (!$scope.$$phase) {
                $scope.$digest();
            }
        });

        $scope.prortc.on('stop_sharing', function () {
            $scope.isScreenSharing = false;
            if (!$scope.$$phase) {
                $scope.$digest();
            }
        });

        $scope.prortc.on('approve', function (data) {
            $scope.isApproval = data;
            if (!$scope.$$phase) {
                $scope.$digest();
            }
        });

        $scope.prortc.on('disconnectSecondCamera', function (data) {
            // angular.element("#deviceList").attr('disabled', false);
            // angular.element("#deviceList").selectpicker('refresh');
            $scope.showSecondCamera = false;
            $scope.prortc.isSecondaryStreamGot = false;
            $scope.prortc.isSecondary = false;
            $scope.prortc.detachStream('other_video');
            $scope.$digest();
            if (!$scope.$$phase) {

            }
        });

        $scope.prortc.on('guest_exist', function (data) {
            $scope.redirectEndCall();
        });


        $scope.prortc.on('joinWaitingRoom', function (data) {
            //console.log(data[0]);
            var check = true;
            angular.forEach($scope.waitingRooms, function (value, index) {
                //console.log(value);
                if (value.appointment_id == data[0].appointment_id)
                {
                    check = false;
                }
            });
            if (check)
            {
                $scope.waitingRooms.push(data[0]);
                if (!$scope.$$phase) {
                    $scope.$digest();
                }
            }
        });



        $scope.prortc.on('joinRoom', function (data) {
            // //console.log('joinRoom whitebaord', data);
            // $scope.roomMembers = [];
            $scope.waitingRooms = [];
            //console.log(data.waitingList);
            angular.forEach(data.waitingList, function (value, index) {
                //console.log(value);
                $scope.waitingRooms.push(value);
                $scope.$apply();
            });
//                angular.forEach(data.userList, function(value, index) {
//                    //console.log(value.details.room);
//                    //console.log(index);
//                    if (value.details.room === $scope.meetingCode)
//                        $scope.roomMembers.push(value);
//                    $scope.$apply();
//                });
        });

        $scope.prortc.on('remoteStream', function (userID, stream) {
            $scope.availableUsers.push({userID: userID, userName: '', stream: stream});
            //console.log('available users', $scope.availableUsers);
            //console.log('remote stream event calling');
            //  $timeout.cancel($scope.webrtcTimeOut);
            $scope.isConnected = true;
            if (!$scope.$$phase) {
                $scope.$digest();
            }
            //console.log($scope.isConnected);
            $scope.initializeUsersMedia();
        });

        $scope.prortc.on('otherStream', function (userID, stream) {
            // $scope.availableUsers.push({userID: userID, userName: '', stream: stream});
            //console.log(stream);
            var otherVideo = document.getElementById("other_video");
            $timeout(function () {
                otherVideo.srcObject = stream;
                otherVideo.play();
            }, 2000);
            
            $scope.showSecondCamera = true;
            //console.log('other stream event calling');
        });

        $scope.prortc.on('removeStream', function (from) {
            //console.log('removestream event calling');
            // $scope.redirectEndCall();
        });

        $scope.prortc.on('endCall', function () {

            $ngBootbox.hideAll();
            Message.getAlertMessage('call_disconnected')
                    .then(function () {
                        $scope.redirectEndCall();
                    });
            // Service.bootboxAlert('other_user_disconnect');

        });

        $scope.prortc.on('draw', function (data) {
            //console.log('draw', data);
            canvas.loadFromJSON(data, function () {
                canvas.renderAll();
            });
        });

        $scope.prortc.on('showWhiteBoard', function (data) {
            $scope.WhiteBoardVisible = !$scope.WhiteBoardVisible;
            if (!$scope.$$phase) {
                $scope.$digest();
            }
        });

        $scope.prortc.on('media_device_error', function () {
            $ngBootbox.hideAll();
            $ngBootbox.alert('Media devices not found.')
                    .then(function () {
                        $scope.redirectEndCall();
                    });
        });

        $scope.prortc.on('webrtc_not_support', function (message) {
            $ngBootbox.hideAll();
            $ngBootbox.alert('webrtc is not yet supported in this browser.')
                    .then(function () {
                        $scope.redirectEndCall();
                    });
        });

        $scope.prortc.on('enableAdmitButon', function (data) {

            if ($rootScope.user.doctors && data.to == $rootScope.user.doctors[0].id)
            {
                //console.log(data);
                var check = true;
                angular.forEach($scope.waitingRooms, function (value, index) {
                    if (value.appointmentId == data.appId)
                    {
                        check = false;
                    }
                });
                if (check)
                {
                    $scope.waitingRooms.push({patient: data.fromUser, appointmentId: data.appId, count: 0});
                    if (!$scope.$$phase) {
                        $scope.$digest();
                    }
                }
            }
        });

        function openWaitingRoomChating(user, appointmentId)
        {
            $("#memberChating").addClass("active");
            $scope.currentRoom = '';
            $scope.appointmentId = appointmentId;
            $scope.chatLoader = !$scope.chatLoader;
            $scope.currentChat = [];
            $scope.currentChatUser = user;
            $scope.toUser = user.id;

            angular.forEach($scope.waitingRooms, function (value, index) {
                //console.log(value);
                if (value.appointmentId == appointmentId)
                {
                    $scope.mainCount = $scope.mainCount - value.count;
                    value.count = 0;
                    return;
                }
            });

            Service.httpGet('/message/' + appointmentId + '/message-list?page=' + $scope.currentChatPage, {}, function (response) {
                //console.log(response);
                $scope.chatLoader = !$scope.chatLoader;
                if (response.success)
                {
                    if ((response.data._meta.pageCount) && (response.data._meta.pageCount != $scope.currentChatPage))
                    {
                        $scope.currentChatPage = $scope.currentChatPage + 1;
                        $scope.loadMoreShow = true;
                    }
                    $scope.currentChat = [];
                    angular.forEach(response.data.items, function (value, index) {
                        //console.log(value);
                        var message = {from: value.message_recipients.from_user_id, time: value.created_at, message: value.message, type: 'chat'};
                        //console.log($rootScope.user.id);
                        //console.log(value.message_recipients[0].from_user_id);
                        if ($rootScope.user.id == value.message_recipients[0].from_user_id)
                        {
                            message.messageType = 'send';
                        }
                        else
                        {
                            message.messageType = 'recieve';
                        }
                        $scope.currentChat.push(message);
                    });
                    //console.log($scope.currentChat);
                    //console.log($scope.currentRoom);
                    $(".message-listing").mCustomScrollbar("update");
                    $timeout(function () {
                        $(".message-listing").mCustomScrollbar("scrollTo", "bottom");
                    }, 500);
                }
            }, function (error) {
                $scope.chatLoader = !$scope.chatLoader;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }

        function sendMessage()
        {

            if ($scope.message)
            {
                var time = moment.utc().format('YYYY-MM-DD HH:mm:ss');
                var data = {access_token: $rootScope.user.user_device.access_token, room: $scope.currentRoom, appointment_id: $scope.appointmentId, to_user_id: $scope.toUser, timezone: UtilityService.currentTimezone(), message: $scope.message};
                console.log(data);
                $scope.prortc.sendGroupMessage($rootScope.user.id, $scope.message, time, data);
                time = moment(new Date()).format('YYYY-MM-DD HH:mm:ss');
                $scope.currentChat.unshift({from: $rootScope.user.id, messageType: 'send', time: time, message: $scope.message, type: 'chat'});
                $scope.message = "";
                $(".message-listing").mCustomScrollbar("update");
                $timeout(function () {
                    $(".message-listing").mCustomScrollbar("scrollTo", "bottom");
                }, 500);
            }
        }

        function recieveMessage(message)
        {
            //console.log($(".chatsidebarlist").hasClass("active"));
            //console.log('unreadCounts', $scope.unreadCount);
            message.messageType = "recieve";
            message.time = moment().local(message.time).format('YYYY-MM-DD HH:mm:ss');
            $(".message-listing").mCustomScrollbar("update");
            $timeout(function () {
                $(".message-listing").mCustomScrollbar("scrollTo", "bottom");
            }, 500);
            $scope.currentChat.unshift(message);
            if (!$scope.$$phase) {
                $scope.$digest();
            }
            if (message.room === $scope.currentRoom)
            {
            }
            else
            {
            }
            console.log($("#memberList").hasClass("active"));
            if (!$("#memberList").hasClass("active"))
            {
                $scope.unreadCount = $scope.unreadCount + 1;
                $scope.mainCount = $scope.mainCount + 1;
                if (!$scope.$$phase) {
                    $scope.$digest();
                }
                console.log('mainCount', $scope.mainCount)
            }
        }

        function closeChating()
        {
            $("#memberChating").removeClass("active");
            $scope.currentChatPage = 1;
            $scope.currentRoom = '';
            $scope.appointmentId = '';
        }

        function emit()
        {
            $scope.prortc.draw(canvas.toJSON(), $scope.meetingCode);
            setTimeout(function () {
                angular.element(window).resize(function () {
                    var chkwidth = $('#leftSection').width();
                    canvas.setWidth(chkwidth);
                }).resize();
            }, 100);
        }

        function generateID() {
            var s4 = function () {
                return Math.floor(Math.random() * 0x10000).toString(16);
            }
            return s4() + s4() + "-" + s4() + "-" + s4() + "-" + s4() + "-" + s4() + s4() + s4();
        }

        function fullScreen()
        {
            if (!$scope.showfullScreen)
            {
                if ($scope.WhiteBoardVisible)
                    var elem = document.getElementById("remote_video1");
                else
                    var elem = document.getElementById("remote_video");
                if (elem.requestFullscreen) {
                    elem.requestFullscreen();
                } else if (elem.mozRequestFullScreen) {
                    elem.mozRequestFullScreen();
                } else if (elem.webkitRequestFullscreen) {
                    elem.webkitRequestFullscreen();
                }
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                } else if (document.msExitFullscreen) {
                    document.msExitFullscreen();
                } else if (document.mozCancelFullScreen) {
                    document.mozCancelFullScreen();
                } else if (document.webkitExitFullscreen) {
                    document.webkitExitFullscreen();
                }
            }
            $scope.showfullScreen = !$scope.showfullScreen;
        }

        function SecondFullScreen()
        {
            console.log($scope.showSecondFullScreen);
            if (!$scope.showSecondFullScreen)
            {
                console.log("inner");
                var elem = document.getElementById("other_video");
                if (elem.requestFullscreen) {
                    elem.requestFullscreen();
                } else if (elem.mozRequestFullScreen) {
                    elem.mozRequestFullScreen();
                } else if (elem.webkitRequestFullscreen) {
                    elem.webkitRequestFullscreen();
                }
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                } else if (document.msExitFullscreen) {
                    document.msExitFullscreen();
                } else if (document.mozCancelFullScreen) {
                    document.mozCancelFullScreen();
                } else if (document.webkitExitFullscreen) {
                    document.webkitExitFullscreen();
                }
            }
            $scope.showSecondFullScreen = !$scope.showSecondFullScreen;
        }

        function switchSecondCamera()
        {
          $timeout(function () {
              remoteVideo.srcObject = $scope.prortc.secondaryStreams[0];
          }, 2000);
        }

        function switchRemoteCamera()
        {
            console.log($scope.prortc.remoteStreams);
            console.log($scope.prortc.otherSocketId);
            $timeout(function () {
                remoteVideo.srcObject = $scope.prortc.remoteStreams[$scope.prortc.otherSocketId];
            }, 2000);
           
        }


        function switchCamera()
        {
            var otherVideo = document.getElementById("other_video");
            remoteVideo.pause();
            otherVideo.pause();
            var otherSocketId = $scope.prortc.otherSocketId;
            if (!$scope.isSwitchCamera) {                
                $timeout(function () {
                    remoteVideo.srcObject = $scope.prortc.secondaryStreams[0];
                    otherVideo.srcObject = $scope.prortc.remoteStreams[otherSocketId];
                }, 2000);               
            } else {                
                $timeout(function () {
                    remoteVideo.srcObject = $scope.prortc.remoteStreams[otherSocketId];
                    otherVideo.srcObject = $scope.prortc.secondaryStreams[0];
                }, 2000);                
            }
            remoteVideo.play();
            otherVideo.play();
            $scope.isSwitchCamera = !$scope.isSwitchCamera;
        }

        function switchDoctorCamera()
        {            
            $timeout(function () {
                remoteVideo.srcObject = $scope.prortc.remoteStreams[$scope.doctorSocketId];
            }, 2000);
        }

        function switchPatientCamera()
        {
          $timeout(function () {
              remoteVideo.srcObject = $scope.prortc.remoteStreams[$scope.patientSocketId];
          }, 2000);            
        }

        function switchGuestCamera()
        {
          $timeout(function () {
              remoteVideo.srcObject = $scope.prortc.remoteStreams[$scope.guestSocketId];
          }, 2000);            
        }

        function switchShareCameraScreen()
        {          
          $timeout(function () {
              remoteVideo.srcObject = $scope.prortc.screenStreams[0];
          }, 2000);            
        }

        function showWhiteBoard()
        {
            $scope.WhiteBoardVisible = !$scope.WhiteBoardVisible;
            $scope.prortc.showWhiteBoard($scope.meetingCode);
        }

        function initializeUsersMedia() {

            var videoElement, div, flexDiv, userMediaDiv, i = 0, j = 0;
            var userArr = $scope.availableUsers;
            //console.log(userArr);
            // //console.log('userArr',userArr[0]['stream'].getAudioTracks());
            for (i = 0; i < userArr.length; i++) {
                var element = document.getElementById(userArr[i]['userID']);
                var videoElement, div;
                var videoElement = document.getElementById('remote_video');
                var videoElement1 = document.getElementById('remote_video1');                
                videoElement.srcObject = userArr[i]['stream'];
                videoElement1.srcObject = userArr[i]['stream'];
                videoElement.play();
                videoElement1.play();
                $scope.$broadcast('timer-start');
            }
        }

        function endCall() {

            Service.bootboxConfirm('end_call', function (resonse) {
                if (resonse)
                {
                    Service.httpPost('/appointment/status-update', {appointment_id: $scope.appointmentId, status: 'completed'}, function (response) {
                        //console.log(response);
                        if (response.success)
                        {
                            $scope.prortc.endCall();
                            $scope.$broadcast('timer-stop');
                            $scope.redirectEndCall();
                        }
                    }, function (error) {
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    });
                }
            });

        }

        function InviteeEndCall() {
            Service.bootboxConfirm('end_call', function (resonse) {
                if (resonse)
                {
                    $scope.prortc.disconnectInviteeCamera();
                    $scope.prortc.detachStream('remote_video');
                    $scope.prortc.detachStream('remote_video1');
                    $scope.prortc.detachStream('patient_video');
                    $scope.prortc.detachStream('secondInvite_video');
                    $timeout(function(){
                        if($location.host()=='shaafe.com'){
                            $window.location.href = 'https://shaafe.com/';
                        }else{
                            $window.location.href = 'https://alshafe.codiantdev.com/';
                        }
                         
                    },2000);
                    
                }
            });
        }

        function muteAudio() {
            if ($scope.checkAudioMute)
            {
                $scope.prortc.unMuteAudio();
            }
            else
            {
                $scope.prortc.muteAudio();
            }
            $scope.checkAudioMute = !$scope.checkAudioMute;
        }

        function muteVideo() {
            if ($scope.checkVideoMute)
            {
                $scope.prortc.unMuteVideo();
            }
            else
            {
                $scope.prortc.muteVideo();
            }
            $scope.checkVideoMute = !$scope.checkVideoMute;
        }

        function redirectEndCall()
        {
            if ($rootScope.user)
            {
                if ($rootScope.user.user_role == "doctor")
                {
                    // $state.go('doctor.todaySchedule');
                    $window.location = appConstant.client_url + '/doctor/today-schedule';
                }
                else
                {
                    // $state.go('patient.appointment');
                    $window.location = appConstant.client_url + '/patient/appointment';
                }
            }
            else
            {
//                $state.go('root.login');
                $window.location = appConstant.client_url;
            }
            $('body').removeClass('webrtc-page');
        }

        function mutedVideo()
        {
            if ($scope.localVideoVoice)
                $("local_video").prop('muted', false);
            else
                $("local_video").prop('muted', true);
            $scope.localVideoVoice = !$scope.localVideoVoice;
        }


        function dischargeSummary() {
            $scope.noRecordFound = false;
            Service.httpGet('/appointment/clinic-discharge-summary?id=' + $scope.appointmentId, {}, function (response) {
                if (response.success)
                {
                    if (response.data != undefined) {
                        $scope.dischargeSummaryDetail = response.data;
                    }
                    $scope.noRecordFound = (response.data.length) ? false : true;
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }
//        $timeout(function() {
//           $scope.dischargeSummary(); 
//        }, 2000);

        $scope.sendDischargeSummery = function (summary_id) {

            Service.httpPost('/appointment/send-discharge-summary', {appointment_id: $scope.appointmentId, discharge_id: summary_id}, function (response) {
                if (response.success) {
                    $('#send_' + summary_id).removeClass('btn-info');
                    $('#send_' + summary_id).addClass('btn-success disabled');
                    $('#send_' + summary_id).text('SENT');
                    UtilityService.showToast('success', Message.getSuccessMessage('send_discharge_summary'));
                } else {
                    if (response.errors.message != undefined) {
                        UtilityService.showToast('error', ((response.errors.message) ? response.errors.message : Message.getErrorMessage('api_error')));
                    } else
                        UtilityService.showToast('error', ((response.errors[0].message) ? response.errors[0].message : Message.getErrorMessage('api_error')));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });

        }

        $scope.searchDischargeSummery = function () {
            $scope.noRecordFound = false;
            Service.httpGet('/appointment/search-discharge-summary', {appointment_id: $scope.appointmentId, search_name: $scope.searchByFileName}, function (response) {
                if (response.success)
                {
                    if (response.data != undefined) {
                        $scope.dischargeSummaryDetail = response.data;
                    }
                    $scope.noRecordFound = (response.data.length) ? false : true;
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }

        /*-----------------End webRTC Code------------------------- */

        var canvas = new fabric.Canvas('whiteboard')
                , stack = []
                , undoArray = [];

        canvas.setWidth(chkwidth);

        canvas.on("object:modified", function (e) {
            console.log('modified');
            var line = e.path;
        });

        canvas.on('object:rotating', function (e) {
            console.log('rotating');
            var line = e.path;
        });

        canvas.on("object:scaling", function (e) {
            console.log('scaling');
            var line = e.path;
        });

        canvas.on('path:created', function (e) {
            console.log('created');
            var line = e.path;
            $scope.emit();
        });




        /*
         *Function for line
         */
        $scope.line = function ()
        {
            FabricService.line(canvas);
            stack.push(canvas.toJSON());
            $scope.resetRangeSlider('hide');
            $scope.emit();
        };



        /*
         *Function for clear canvas
         */
        $scope.clear = function ()
        {
            canvas.isDrawingMode = false;
            FabricService.clear(canvas);
            $scope.resetRangeSlider('hide');
            $scope.emit();
        };

        /*
         *Function for circle
         */
        $scope.circle = function ()
        {
            FabricService.circle(canvas);
            stack.push(canvas.toJSON());
            $scope.resetRangeSlider('hide');
            $scope.emit();
        };

        /*
         *Function for drawing
         */
        $scope.drawing = function ()
        {
            FabricService.drawing($scope.fontSize, canvas);
            stack.push(canvas.toJSON());
            $scope.resetRangeSlider('show');
            $scope.emit();
        };

        /*
         *Function for rectengle
         */
        $scope.rectengle = function ()
        {
            FabricService.rect(canvas);
            stack.push(canvas.toJSON());
            $scope.resetRangeSlider('hide');
            $scope.emit();
        };

        /*
         *Function for text
         */
        $scope.text = function ()
        {
            $scope.textMessage = '';
            $scope.resetRangeSlider('hide');
            FabricService.addTextField(canvas);
            $scope.emit();
            // UtilityService.angularElementByID('addText').modal("show");
        };

        /*
         * Submit text 
         */
//        $scope.submitText = function() {
//            FabricService.addText($scope.textMessage, canvas);
//            stack.push(canvas.toJSON());
//            $scope.textMessage = '';
//            UtilityService.angularElementByID('addText').modal("hide");
//        };

        /*
         * Change drawing line width
         */
        $scope.changeDrawingWidth = function () {
            FabricService.drawingSize($scope.fontSize, canvas);
        };

        /*
         * Reset Range Slider
         */
        $scope.resetRangeSlider = function (isDiv) {
            $scope.fontSize = 2;
            $scope.changeDrawingWidth();
            if (isDiv === 'show') {
                UtilityService.angularElementByID('sliderDiv').show();
            } else {
                UtilityService.angularElementByID('sliderDiv').hide();
            }
        };



        /*
         * Set Image
         */
        UtilityService.angularElementByID('whiteboarImage').change(function (event) {
            var imageObj = event.target.files[0];
            if (imageObj.type === 'image/png' || imageObj.type === 'image/jpeg' || imageObj.type === 'image/jpg' || imageObj.type === 'image/gif') {

                Service.httpMultiPart('/appointment/white-board-image', {'imageFile': imageObj}, function (response) {
                    //console.log(response);
                    if (response.success) {
                        var imageUrl = appConstant.imageUrl + 'uploads/whiteboard/' + response.data;
                        FabricService.setImage(imageUrl, canvas);
                        stack.push(canvas.toJSON());
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            } else {
                UtilityService.showToast('error', Message.getErrorMessage('only_image_allowed'));
            }
        });

        canvas.on("object:modified", function (e) {
            stack.push(canvas.toJSON());
            $scope.emit();
        });

        canvas.on('object:added', function (e) {
            var path = e.target.get('type');
            if (path === 'path') {
                stack.push(canvas.toJSON());
                $scope.manageUndoRedo();

            }

        });

        $scope.manageUndoRedo = function ()
        {
            if (stack.length === 0)
                angular.element(document.querySelector('li.undo')).addClass('disable');
            else
                angular.element(document.querySelector('li.undo')).removeClass('disable');

            if (undoArray.length === 0)
                angular.element(document.querySelector('li.redo')).addClass('disable');
            else
                angular.element(document.querySelector('li.redo')).removeClass('disable');
        };

        $scope.undo = function ()
        {
            if (stack.length > 0) {
                $scope.hasUndo = true;
                undoArray.push(stack.pop());
                $scope.manageUndoRedo();
                canvas.clear();
                canvas.loadFromJSON(stack[stack.length - 1], function () {
                    canvas.renderAll();
                    $scope.hasUndo = false;
                });
                $scope.emit();
            }
            else
            {
                angular.element(document.querySelector('li.undo')).addClass('disable');
            }
        };

        $scope.redo = function ()
        {
            if (undoArray.length > 0) {
                $scope.hasRedo = true;
                stack.push(undoArray.pop());
                $scope.manageUndoRedo();
                canvas.clear();
                canvas.loadFromJSON(stack[stack.length - 1], function () {
                    canvas.renderAll();
                    $scope.hasRedo = false;
                });
                $scope.emit();
            }
            else
            {
                angular.element(document.querySelector('li.redo')).addClass('disable');
            }
        };

        $scope.enableUndo = function ()
        {
            stack.push(canvas.toJSON());
            angular.element(document.querySelector('li.undo')).removeClass('disable');
        };

        /*
         * Get invite email list
         */
//        $scope.getInviteEmailList = function () {
//            $scope.inviteEmailList = [];
//            // $scope.listLoader = true;
//            // $scope.noRecordFound = false;
//            Service.httpGet('/doctor-invite-email', {no_pagination: true}, function (response) {
//                if (response.success) {
//                    $scope.inviteEmailList = response.data.items;
//                } else {
//                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
//                }
//                // $scope.listLoader = false;
//            }, function (error) {
//                // $scope.listLoader = false;
//                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
//            });
//        };
        // $scope.getInviteEmailList();


        /*
         * Save invitee
         */
        $scope.inviteeForm = {username: '', email: '', invitee_id: '', appointment_id: ''};
        $scope.inviteFormCopy = angular.copy($scope.inviteeForm);
        $scope.isEmailExist = false;
        $scope.inviteEmailInvitee = function () {

            if ($scope.inviteeForm.email && $scope.inviteeForm.invitee_id.length == 2) {
                UtilityService.showToast('error', Message.getErrorMessage('invite_upto_two_person'));
                return false;
            }
            if ($scope.inviteeForm.email && !$scope.inviteeForm.username) {
                UtilityService.showToast('error', Message.getErrorMessage('invitee_name_required'));
                return false;
            }
            if ($scope.isEmailExist && $scope.inviteeForm.email) {
                angular.element("#emailExist").show();
                return false;
            }
            //$scope.selectInvitee = false;
            angular.element("#emailExist").hide();
            $scope.submitted = true;
            if ($scope.form.$valid) {
                $scope.inviteeBtn = true;
                $scope.inviteeForm.appointment_id = $scope.appointmentId;
                $scope.inviteeForm.meetingCode = $scope.meetingCode;
                Service.httpPost('/doctor-invite-email/save-invitee', $scope.inviteeForm, function (response) {
                    if (response.success) {
                        $scope.inviteeForm = $scope.inviteFormCopy;
                        $scope.resetForm();//Reset Form
                        $timeout(function () {
                            angular.element('#conference-modal').modal('hide');
                        }, 200);
                        UtilityService.showToast('success', Message.getSuccessMessage('create_emailinvite'));
                    } else {
                        if (response.errors.message) {
                            UtilityService.showToast('error', response.errors.message);
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }
                    $scope.inviteeBtn = false;
                }, function (error) {
                    $scope.inviteeBtn = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };
        /*
         * Reset Form
         */
        $scope.resetForm = function () {
            $scope.form.$setPristine();
            $scope.form.$setUntouched();
        };
        /*
         * Check invitee email exist or not 
         */
        //$scope.isEmailExist = false;
        $scope.checkEmailExist = function () {
            angular.element("#emailExist").hide();
            if (!$scope.inviteeForm.email) {
                return false;
            }
            Service.httpPost('/doctor-invite-email/check-email', {email: $scope.inviteeForm.email}, function (response) {
                if (response.success) {
                    $scope.isEmailExist = Boolean(response.data);
                    if ($scope.isEmailExist) {
                        angular.element("#emailExist").show();
                    } else {
                        angular.element("#emailExist").hide();
                        $scope.isEmailExist = false;
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.closeForm = function () {
            //$timeout(function () {
            $scope.inviteeForm.username = '';
            $scope.inviteeForm.email = '';
            $scope.inviteeForm.invitee_id = '';
            $scope.resetForm();
            angular.element("#emailExist").hide();
//            $scope.privilegeUrl =$sce.trustAsResourceUrl('_');
            //  }, 200);
        }
        function validateForm() {
            var validate = true;
            angular.element("#emailExist").hide();
            if ($scope.isEmailExist) {
                validate = false;
                angular.element("#emailExist").show();
            }
            $scope.inviteeBtn = false;
            return validate;
        }

    }
    angular.module('careclixApp.Invite').controller('InviteController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$window', '$ngBootbox', 'appConstant', 'Service', 'UtilityService', 'SocketService', 'FabricService', '$location', '$translatePartialLoader', InviteController]);
}());