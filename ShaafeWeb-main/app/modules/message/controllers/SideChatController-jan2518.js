!function () {
    /**
     * @decsA this is side chat controller 
     */
    'use strict';

    function SideChatController($scope, $rootScope, $state, $stateParams, $timeout,$compile, $filter, appConstant, AdminService, Service, UtilityService, UtilityFactory) {

        console.log('called side chat');
        /**
         * @var $scope.acceptfieldForm - this property is used to store accept form fields 
         */
        $scope.acceptfieldForm = {main_doctor: '', reason: ''};
        /**
         * @var $scope.chatData - this property is used to store chat box data
         */
        $scope.chatData = {chatBoxTitle: '', chatMessages: '', chatRoomId: ''};
        
        /**
         * @var disabled ( it will true when clinc accept the chat request) 
         */
        $scope.disabledChat = true;
        /**
         * @var this variable is used to send callback event and param on chat function to emit event
         *      and when request is recieved from node server then  callbackEvent will be called from chat lib 
         */
        $scope.requestParam = {callingEvent: '', callbackEvent: '', params: ''};

        /**
         * @var
         */
        $scope.roomChatDetails = [];

         /**
         * @var chat decline 
         */
        $scope.isChatDecline = false;

        /**
         * @descR reason modal
         */
        $scope.openReasonModal = function () {
            angular.element("#reasonModal").modal('show');
        }

        /**
         * @param doctorId
         * @descA this function is used to create chat room to chat with doctor 
         */
        $scope.createChatRoom = function () {
            if ($scope.acceptForm.$valid) {
                Service.httpPost('/chat-room', $scope.acceptfieldForm, function (response) {
                    if (response.success) {
                        /**
                         * @callA send request on socket 
                         */
                        var requestParam = angular.copy($scope.requestParam);
                        requestParam.callingEvent = 'send:chat-request';
                        requestParam.callbackEvent = 'receive:chat-request';
                        requestParam.params = {clinicId:response.data.clinic.id, patientId:response.data.patient_id, doctorId: response.data.main_doctor.id};
                        $scope.chat.request(requestParam);

                        $scope.openMessagebox();
                        $scope.clearAcceptForm();
                        $scope.setChatData(response.data);
                    } else {

                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }

        /**
         * @param doctorId
         * @decsA this function is used to check chat room is exist or not 
         *       then call start chat function 
         */
        $scope.checkRoom = function (doctorId) {
            var payLoad = {main_doctor: doctorId};
            Service.httpGet('/chat-room/check-room', payLoad, function (response) {
                if (response.success) {
                    /**
                     * if room already exist
                     */
                    $scope.openMessagebox();
                    $scope.setChatData(response.data);

                } else {
                    /**
                     * if room not exist
                     */
                    if (response.errors.message === 'Chat not found.') {
                        $scope.acceptfieldForm.main_doctor = doctorId;
                        $scope.openReasonModal();
                    } else {

                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    }
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /**
         * @param roomId 
         * descA this function is used to fetch chat room details 
         */
        $scope.getRoomChatDetails = function (roomId) {
            var timezone = UtilityService.currentTimezone();
            if (roomId) {
                Service.httpGet('/chat-room/room-chat-details', {room_id: roomId, timezone: timezone}, function (response) {
                    if (response.success) {
                        $scope.roomChatDetails = response.data;
                    } else {

                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }

        /**
         * @param roomId 
         * descA this function is used to fetch chat room details 
         */
        $scope.getRoomDetails = function (roomId, callback) {
            var timezone = UtilityService.currentTimezone();
            if (roomId) {
                Service.httpGet('/chat-room', roomId, function (response) {
                    if (response.success) {
                        if(callback){
                            callback(response.data)
                        }
                    } else {

                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }




        /**
         * @descA this event is used to set chat data 
         */
        $scope.setChatData = function (data) {

            $scope.chatData.chatBoxTitle = data.main_doctor.title + '.' + ' ' + data.main_doctor.user_id.first_name + ' ' + data.main_doctor.user_id.last_name;
            $scope.seletedRoom = $scope.chatData.chatRoomId = data.id;
            $scope.roomChatDetails = [];
            $scope.disabledChat = (data.status === 'approved') ? false : true;
            $scope.isChatDecline = (data.status === 'decline') ? true : false;
            $scope.getRoomChatDetails(data.id)
            $scope.chat.joinChatRoom($scope.seletedRoom, $rootScope.user.id, $rootScope.user.user_role);
        }

        
        
        /**
         * @descriptionH  Function to use for send message in room by user 
         * @var $scope.seletedRoomDetails is content select room detail 
         * @returns {undefined}
         */
        $scope.sendMessage = function () {
            var roomId = $scope.chatData.chatRoomId;
            if ($scope.message.trim().length > 0 && roomId) {
                Service.httpPost('/chat-room/send-message', {room_id: roomId, message: $scope.message}, function (response) {
                    if (response.success) {
                        $scope.message = '';
                        $scope.appendMessage(response.data);
                        /**
                         *
                         */
                        var requestParam = angular.copy($scope.requestParam);
                        requestParam.callingEvent = 'send:message';
                        requestParam.callbackEvent = 'receive:message';
                        requestParam.params = {chat_room: 'room_' + roomId, message: response.data};
                        $scope.chat.request(requestParam);

                        
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };

        /**
         * @descA this event is used to call checkRoom to start chat 
         */
        $rootScope.$on("callStartChat", function (event, doctorId) {
            $scope.closeMessageBox();
            $scope.checkRoom(doctorId);
        });

        /**
         * @descR this function is used to open message box
         */
        $scope.openMessagebox = function () {
            angular.element("#messageCardboard").addClass('active');
            angular.element("#supportCardboard").removeClass('active');
            angular.element("#sideMessageList").mCustomScrollbar("update");
            $timeout(function () {
                angular.element("#sideMessageList").mCustomScrollbar("scrollTo", "bottom");
            }, 500);
            if (angular.element(window).width() < 767) {
                angular.element(window).resize(function () {
                    var checkHeight = angular.element('#messageCardboard .panel-heading').outerHeight(true) + angular.element('#messageCardboard .commentbox').outerHeight(true);
                    var window_height = angular.element(window).height();
                    angular.element("#messageCardboard #sideMessageList").css('height', window_height - checkHeight);
                }).resize();
            }
        };

        /**
         * @descR this function is used to minimize message box
         */
        $scope.minimizeBox = function () {
            if (angular.element(window).width() > 767) {
                angular.element("#messageCardboard").addClass('minimize');
            }
        };

        /**
         * @descR this function is used to show minimized message box
         */
        $scope.showMinimizeBox = function () {
            angular.element("#messageCardboard").removeClass('minimize');
            angular.element("#supportCardboard").removeClass('active');
        };

        /**
         * @descR this function is used to close minimized message box
         */
        $scope.closeMessageBox = function () {
            angular.element("#messageCardboard").removeClass('active');
            $timeout(function () {
                angular.element("#messageCardboard").removeClass('minimize');
            }, 500);
        };

        /**
         * @descA this function is used to clear acceptForm 
         */
        $scope.clearAcceptForm = function () {
            $scope.acceptfieldForm = {main_doctor: '', reason: ''};
            $scope.acceptForm.$setPristine();
            $scope.acceptForm.$setUntouched();
        }

        /**
         * @descH this function is used to redirect sidechat to message list
         */
        $scope.redirectToMessages = function (roomId) {
            $state.go('patient.message', {roomId: roomId});
        }

        /**
         * @descH func() will use for append latest message
         * @param {type} message
         * @returns letest message
         */
        $scope.appendMessage = function (data) {
            var msgTime = UtilityService.DatetimeToCurrentTimezone(data.created_at);
            var isClass = (data.from_id !== $rootScope.user.id) ? 'recieved' : 'sent';
            var html = '';
            if (data.message_type == 'normal') {
                html = '<li class="' + isClass + '"><div class="common"><div class="inner ng-binding"><div class="userimg"><img src="' + data.user.profile_picture + '" class="img-responsive img-circle"></div>' + data.message + '</div><p class="ng-binding">' + msgTime + '</p></div></li>';
            } else if (data.message_type == 'info') {
                html = '<li class="' + isClass + '"><div class="alert_adduser text-center">' + data.message + '</div></li>';
            }else if (data.message_type == 'media') {
                var fun = 'downloadMedia(' + data.id + ')';
                html = '<li class="' + isClass + '"><div class="common"><div class="inner ng-binding"><div class="userimg"><img src="' + data.user.profile_picture + '" class="img-responsive img-circle"></div><a href="javascript:void(0);" ng-click="' + fun + '">This is media chat</a></div><p class="ng-binding">' + msgTime + '</p></div></li>';

            }
            angular.element('#sideChatContainer').append($compile(html)($scope));
            $timeout(function () {
                angular.element("#sideMessageList").mCustomScrollbar("scrollTo", "bottom");
            }, 500);

            $timeout(function () {
                angular.element("#sideMessageList").mCustomScrollbar("scrollTo", "bottom");
            }, 500);
        };
        
        /**
         * @descH fun() will use for re request for room that one has declined by clinic
         * @returns request sent
         */
        $scope.reCreateChatRoom = function () {
            var roomId = $scope.chatData.chatRoomId;
            if (roomId) {
                Service.httpPost('/chat-room/re-request-for-room', {room_id: roomId}, function (response) {
                    if (response.success) {
                        $scope.getRoomDetails(roomId,function(data){
                            $scope.setChatData(data)
                        });
                        $timeout(function () {
                            $scope.isChatDecline = false;
                        }, 500);

                        /**
                         * @callA send request on socket 
                         */
                        var requestParam = angular.copy($scope.requestParam);
                        requestParam.callingEvent = 'send:rechat-request';
                        requestParam.callbackEvent = 'receive:rechat-request';
                        requestParam.params = {roomId: roomId, clinicId: response.data.clinic.id};
                        $scope.chat.request(requestParam);

                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };
        
        /**
         * @descH function will use to send media file  in a chat 
         * only one file at time will send 
         * @param {type} event
         * @returns {boolean}
         */
        $scope.sendMedia = function (event) {
            var roomId = $scope.chatData.chatRoomId;
            var files = event.target.files; //FileList object
            var file = files[0];
            if (file && $scope.validateMedia(file)) {
                Service.httpMultiPart('/chat-room/send-media', {image: file, room_id: roomId}, function (response) {
                    if (response.success) {
                        angular.element("input[type='file']").val(null);
                        //$scope.getChatRoomList();
                        $scope.appendMessage(response.data);

                        /** 
                         * @callA send request on socket
                         */
                        var requestParam = angular.copy($scope.requestParam);
                        requestParam.callingEvent = 'send:message';
                        requestParam.callbackEvent = 'receive:message';
                        requestParam.params = {chat_room: 'room_' + $scope.seletedRoom, message: response.data};
                        $scope.chat.request(requestParam);

                    } else {
                        UtilityService.showToast('error', ((response.errors.length) ? ((response.errors[0]['message']['message'] != undefined) ? response.errors[0]['message']['message'] : response.errors[0]['message']) : Message.getErrorMessage('api_error')));
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };

         /**
         * @descH fun() will use for validate a image or doc
         * @param {type} data
         * @returns {Boolean}
         */
        $scope.validateMedia = function (data) {
            if (data['type'] == 'image/x-png' || data['type'] == 'image/jpeg' || data['type'] == 'image/jpg' || data['type'] == 'application/pdf' || data['type'] == 'application/vnd.ms-excel' || data['type'] == 'text/plain' || data['type'] == 'application/vnd.openxmlformats-officedocument.wordprocessingml.document') {
                return true;
            }
            UtilityService.showToast('error', $filter('translate')("UPLOAD_ONLY_DOCX_CSV_PDF_OR_IMAGE"));
            return false;
        };
        
        $scope.downloadMedia = function (id) {
            Service.httpGet('/chat-room/download-media', {id: id}, function (response) {
                if (response.success) {
                    $timeout(function () {
                        $scope.download(response.data);
                    }, 500);

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        $scope.download = function (data) {
            var link = document.createElement('a');
            link.href = data.media_url;
            link.download = data.original_media;
            link.dispatchEvent(new MouseEvent('click'));
        }


         /*------------------------------Please write chat event only here----------------------------------*/
        /**
         * @descA this event recieve chat message
         */
        $scope.$on('receive:message-side-chat', function (event,data) {
            console.log('receive:message-side-chat- messageController')
            var roomId = $scope.chatData.chatRoomId;
            if (roomId === data.message.room_id) {
                $scope.appendMessage(data.message);
            }
        });
        /**
         * @descA this event is used to receive update-room-name
         */
        $scope.$on('receive:update-room-name-and-icon-side-chat', function (event,data) {
            var roomId = $scope.chatData.chatRoomId;
            if (roomId === data.message.room_id) {   
                $scope.appendMessage(data.message);
            }
        });

        /**
         * @descA this event is used to receive Accept Chat Request
         */
        $scope.$on('receive:accept-chat-request-side-chat', function (event,roomId) {
            console.log('receive:accept-chat-request-side-chat',roomId)
            if ($scope.chatData.chatRoomId === roomId) {
                $scope.getRoomDetails(roomId,function(data){
                    $scope.setChatData(data)
                });
            } 
        });

        /**
         * @descA this event is used to receive decline Chat Request
         */
        $scope.$on('receive:decline-chat-request-side-chat', function (event,roomId) {
            if ($scope.chatData.chatRoomId === roomId) {
                $scope.getRoomDetails(roomId,function(data){
                    $scope.setChatData(data)
                });
            }
        });
       
    }
    angular.module('careclixApp.Message').controller('SideChatController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout','$compile', '$filter', 'appConstant', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory', SideChatController]);
}();