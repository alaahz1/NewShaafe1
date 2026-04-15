
!(function () {
    'use strict';

    function ChatInviteController($scope, $rootScope, $state, $stateParams, $timeout, $window, $ngBootbox, appConstant, Service, UtilityService, SocketService, FabricService, $location, $compile, $filter) {

        /**
         * @var
         */
        $scope.roomName = "";
        /**
         * @var $scope.chatRoomList - it hold chat room list  
         */
        $scope.chatRoomList = [];
        /**
         * @var use to store recent Room or selected Rooms
         */
        $scope.seletedRoom = false;
        /**
         * @var use to store room details
         */
        $scope.seletedRoomDetails = [];

        /**
         * @var use to store chat details
         */
        $scope.roomChatDetails = [];

        /**
         * @var use to store doctorList
         */
        $scope.doctorList = [];
        /**
         * @var use to store patient List
         */
        $scope.patientList = [];
        /**
         * @var $scope.acceptfieldForm - this property is used to store accept form fields 
         */
        $scope.acceptfieldForm = {main_doctor: '', patient_id: '', reason: ''};
        /*
         * @var selected 
         */
        $scope.selected = {doctor: '', patient: ''};
        /**
         * @var 
         */
        $scope.searchRoomString = '';
        /**
         * @var 
         */
        $scope.searchByClinic = '';
        /**
         * @var loader
         */
        $scope.loader = {chatMessage: false}
        /**
         * @var decline Form fields
         */
        $scope.declinefieldForm = {room_id: '', reason: ''};
        /**
         * @var room image
         */
        $scope.room_image
        /**
         * @var disabled ( it will true when clinc accept the chat request) 
         */
        $scope.disabledChat = true;
        /**
         * @var chat decline 
         */
        $scope.isChatDecline = false;
        /**
         * @var this variable is used to send callback event and param on chat function to emit event
         *      and when request is received from node server then  callbackEvent will be called from chat lib 
         */
        $scope.requestParam = {callingEvent: '', callbackEvent: '', params: ''};
        /**
         * @var $scope.chatData - this property is used to store chat box data
         */
        $scope.chatData = {chatBoxTitle: '', chatMessages: '', chatRoomId: ''};
        /**
         * @var 
         */
        $scope.selectedClinicName = 'All';
        /**
         * @var doctorClinics containt the accociated clincs detail
         */
        $scope.doctorClinics = [];
        /**
         * @var doctorClinics containt the accociated clincs detail
         */
        $scope.scheduler_admin_clinics = [];

        /**
         * @var this variable is used to assign  function which call some one typing event 
         */
        $scope.typeTimer;
        /**
         * @var this variable is used to hold function calling for given ms
         */
        $scope.typingInterval = 1000;
        /**
         * @var currentPage
         */
        $scope.currentPage = 1;
        /**
         * @var pageCount
         */
        $scope.pageCount;

        /**
         * @var this variable is used to get invitee email
         */
        $scope.inviteeEmail = '';

        /**
         * @var
         */
        $scope.selectedRoomLeftStatus = false;

        $scope.inviteCode = $stateParams.id;

        $scope.inviteeUserId = '';

        $scope.roomMemberListDtl = [];

        //scheduler_admin_clinics
        if ($rootScope.userRole == 'doctor') {
            $scope.doctorClinics = $rootScope.user.doctor_clinics;
        }


        $scope.getSchedulerClinics = function () {

            Service.httpGet('/clinic-admin/get-scheduler-clinics', {}, function (response) {
                if (response.success) {
                    $scope.schedulerClinics = response.data;
                    $rootScope.scheduler_admin_clinics = response.data;

                    if ($scope.schedulerClinics.length > 0) {
                        $scope.searchByClinic = $scope.schedulerClinics[0].id;
                        $scope.selectedClinicName = $scope.schedulerClinics[0].clinic_name;
                        $scope.getChatRoomList();
                    }

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }

            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };




        /**
         * @descA this event is used to call checkRoom to start chat 
         */
        $scope.$on("callStartChat", function (event, doctorId) {
            $scope.closeMessageBox();
            $scope.checkRoom(doctorId);
        });

        /**
         * @descA this function is used to this function is used to get chat room list
         * @param  stateCalledCallback - this is callback function 
         *         it is used to call chooseRoomChat when chat room list is loaded 
         */
        $scope.getChatRoomList = function (stateCalledCallback) {
            var request = {};
            request.user_id = $scope.inviteeUserId;
            request.room_id = $scope.seletedRoom;


            Service.httpGet('/chat-room/list-for-invitee', request, function (response) {
                if (response.success) {
                    $scope.chatRoomList = response.data;
                    /**
                     * called this callback function when it is passed to 
                     */
                    if (stateCalledCallback) {
                        stateCalledCallback()
                    }
                } else {

                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }
        /**
         * @descA this function is used to search list
         */
        $scope.searchRooms = function () {
            var str = $scope.searchRoomString.trim();
            if (str.length > 4 || str.length < 1) {
                $scope.getChatRoomList();
            }
        }

        /**
         * @descA this statement is used to call $scope.getChatRoomList()
         *      when 
         */
        if ($rootScope.state == 'patient.message' || $rootScope.state == 'clinic.message' || $rootScope.state == 'doctor.message') {
            if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') {
                $scope.getSchedulerClinics();
            } else {
                $scope.getChatRoomList(function () {
                    /**
                     * @descA call this callback function is used to call chooseRoomChat when state called to 
                     */

                    if ($scope.chatRoomList.length > 0) {
                        var roomId = $scope.chatRoomList[0].id;
                        if ($stateParams.roomId) {
                            roomId = $stateParams.roomId
                        }
                        $scope.chooseRoomChat(roomId);
                    }
                });
            }
        }

        /**
         * @param roomId
         * @descA this function is used to this function is used to get chat room list
         */
        $scope.chooseRoomChat = function (roomId) {
            $scope.closeName()
            $scope.seletedRoom = roomId;
            $scope.roomChatDetails = [];
            $scope.getRoomAndMember($scope.seletedRoom);

            $scope.getRoomChatDetails($scope.seletedRoom, function () {
                angular.element("#chatListing").mCustomScrollbar("scrollTo", "bottom", {
                    scrollInertia: 0,
                });
            });
//            $scope.checkRequestIsApproved($scope.seletedRoom);

        }

        /**
         * @param roomId 
         * descA this function is used to fetch chat room details 
         */
        $scope.getRoomChatDetails = function (roomId, callback) {

//            angular.element('#messageContainer').html($compile('')($scope));
//            angular.element('#sideChatContainer').html($compile('')($scope));
            var timezone = UtilityService.currentTimezone();
//                console.log('mesg_call_'+roomId);
            if (roomId) {
                Service.httpGet('/chat-room/room-chat-details-for-invitee', {room_id: roomId, 'user_id': $scope.inviteeUserId, timezone: timezone}, function (response) {
                    if (response.success) {
                        $scope.roomChatDetails = response.data;
                        $scope.pageCount = response.data.chat_messages._meta.pageCount;
                        $scope.currentPage = 1;
                        $rootScope.setZeroUnreadStatusCount(roomId);

                        var messages = response.data.chat_messages.items
                        if (messages.length > 0) {
                            // messages.reverse();
                            angular.forEach(messages, function (obj, index) {
                                $scope.appendMessage(obj);
                            })
                            $scope.currentPage = response.data.chat_messages._meta.currentPage;
                        }


                        if (callback) {
                            callback();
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
         * @param roomId 
         * descA this function is used to fetch chat room details 
         */
        $scope.loadMoreChat = function (callback) {
            var roomId = $scope.seletedRoom;
            var page = $scope.currentPage + 1;
            var pageCount = $scope.pageCount;
            var timezone = UtilityService.currentTimezone();
            if (roomId && page <= pageCount) {
                Service.httpGet('/chat-room/room-chat-details', {room_id: roomId, timezone: timezone, page: page}, function (response) {
                    if (response.success) {
                        var preMessages = response.data.chat_messages.items
                        if (preMessages.length > 0) {
                            preMessages.reverse();
                            angular.forEach(preMessages, function (obj, index) {
                                $scope.prependMessage(obj);
                            })
                            $scope.currentPage = response.data.chat_messages._meta.currentPage;
                        }
                        if (callback) {
                            callback();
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
         * @param roomId 
         * descA this function is used to fetch chat room details 
         */
        $scope.getRoomDetails = function (roomId, callback) {
            var timezone = UtilityService.currentTimezone();
            if (roomId) {
                Service.httpGet('/chat-room', roomId, function (response) {
                    if (response.success) {
                        if (callback) {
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
         * @param roomId 
         * descA this function is used to fetch chat room details 
         */
        $scope.getRoomAndMember = function (roomId, callback) {
            if (roomId) {
                Service.httpGet('/chat-room/room-and-member-invitee', {room_id: roomId, invitee_User_Id: $scope.inviteeUserId}, function (response) {
                    if (response.success) {
                        $scope.seletedRoomDetails = response.data;
                        $scope.room_image = response.data.chat_room.room_image_url;
                        if (response.data.status != undefined && response.data.status == 'left') {
                            $scope.disabledChat = true;
                            $scope.message = "You are no longer member of this group.";
//                            $scope.isChatDecline = true;
                            $scope.selectedRoomLeftStatus = true;
                        } else {
                            $scope.disabledChat = false;
                            $scope.selectedRoomLeftStatus = false;
                            $scope.message = '';
                        }
                        if (response.data.chat_room.status == 'pending' || response.data.chat_room.status == 'decline') {
                            $scope.disabledChat = true;
                        }
                        if (callback) {
                            callback();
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
         * @descA this function is used to accept chat request 
         * @param roomId
         */
        $scope.acceptChatRequest = function (roomId) {
            if (roomId) {
                Service.httpPost('/chat-room/accept-chat-request', {room_id: roomId}, function (response) {
                    if (response.success) {
                        $scope.getChatRoomList(function () {
                            $scope.chooseRoomChat(roomId);
                        })
                        /**
                         * @callA send request on socket
                         */
                        var requestParam = angular.copy($scope.requestParam);
                        requestParam.callingEvent = 'send:accept-chat-request';
                        requestParam.callbackEvent = 'receive:accept-chat-request';
                        requestParam.params = roomId;
                        $scope.chat.request(requestParam);
                    } else {

                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }

        /**
         * @descA this function is used to update room name
         * @param roomId 
         */
        $scope.updateRoomName = function (roomId) {
            if (roomId) {
                Service.httpPut('/chat-room/update-room-name', roomId, {room_name: $scope.roomName}, function (response) {
                    if (response.success) {
                        $scope.getChatRoomList(function () {
                            $scope.getRoomAndMember(roomId);
                        })
                        $scope.appendMessage(response.data);
                        /**
                         * @callA send request on socket
                         */
                        var requestParam = angular.copy($scope.requestParam);
                        requestParam.callingEvent = 'send:update-room-name-and-icon';
                        requestParam.callbackEvent = 'receive:update-room-name-and-icon';
                        requestParam.params = {chat_room: 'room_' + roomId, message: response.data};
                        $scope.chat.request(requestParam);

                    } else {

                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }

        }

        /**
         * @descA this functin is used to get doctor list 
         */
        var getDoctorsChat = function () {
            var param = {
                expand: "user"
            };

            Service.httpGet('/doctor', param, function (response) {
                if (response.success) {
                    if (response.data.items) {
                        $scope.doctorList = response.data.items;
                        /**
                         * refresh selectpicker 
                         */
                        $timeout(function () {
                            $('.selectpicker').selectpicker('refresh');
                        }, 1);
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }

            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /**
         * @descA this functin is used to get patient list 
         */
        $scope.getPatients = function (param) {

            Service.httpGet('/patient/get-patient-chat', param, function (response) {
                if (response.success) {
                    if (response.data.items) {
                        $scope.patientList = response.data.items;
                        /**
                         * refresh selectpicker 
                         */
                        $timeout(function () {
                            $('.selectpicker').selectpicker('refresh');
                        }, 1);
                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }

            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /**
         * @param doctorId
         * @decsA this function is used to check chat room is exist or not 
         *       then call start chat function 
         */
        $scope.checkRoom = function (doctorId, patientId) {
            var payLoad, url = '/chat-room/check-room';
            if ($rootScope.userRole === 'patient') {
                payLoad = {main_doctor: doctorId};
            } else if ($rootScope.userRole === 'clinic') {
                payLoad = {main_doctor: doctorId, patient_id: patientId};
            }
            Service.httpGet(url, payLoad, function (response) {
                if (response.success) {
                    /**
                     * if room already exist
                     */
                    if ($rootScope.state == 'patient.message' || $rootScope.state == 'clinic.message' || $rootScope.state == 'doctor.message') {

                        $scope.chooseRoomChat(response.data.id);
                        $scope.closeNewMessageModal();

                    } else if ($rootScope.state == 'patient.home' || $rootScope.state == 'patient.doctorListing') {

                        $scope.openMessagebox();
                        $scope.setChatData(response.data);
                    }


                } else {
                    /**
                     * if room not exist
                     */
                    if (response.errors.message === 'Chat not found.') {

                        $scope.acceptfieldForm.main_doctor = doctorId;
                        $scope.acceptfieldForm.patient_id = patientId;
                        $scope.closeNewMessageModal();
                        $scope.openReasonModal();
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    }
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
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
                        // requestParam.params = response.data.clinic.id;
                        requestParam.params = {clinicId: response.data.clinic.id, patientId: response.data.patient_id, doctorId: response.data.main_doctor.id};
                        $scope.chat.request(requestParam);

                        /**
                         * descA 
                         */
                        $scope.clearAcceptForm();
                        if ($rootScope.state == 'patient.message' || $rootScope.state == 'clinic.message' || $rootScope.state == 'doctor.message') {

                            $scope.getChatRoomList(function () {
                                $scope.chooseRoomChat(response.data.id)
                            });
                        } else if ($rootScope.state == 'patient.home' || $rootScope.state == 'patient.doctorListing') {

                            $scope.openMessagebox();
                            $scope.setChatData(response.data);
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
         * @descA this function is used to clear acceptForm 
         */
        $scope.clearAcceptForm = function () {
            $scope.selected.doctor = '';
            $scope.selected.patient = '';
            $scope.acceptfieldForm = {main_doctor: '', patient_id: '', reason: ''};
            $scope.acceptForm.$setPristine();
            $scope.acceptForm.$setUntouched();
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
            $scope.chat.joinChatRoom($scope.seletedRoom, $rootScope.user.id, $rootScope.user.user_role, $scope.selectedRoomLeftStatus);
        }


        /**
         * @descA reason modal
         */
        $scope.openReasonModal = function () {
            angular.element("#reasonModal").modal('show');
        }

        /**
         * @descA decline No
         */
        $scope.declineNo = function () {
            angular.element("#declineModal").modal('hide');
            $scope.declinefieldForm = {room_id: '', reason: ''};
            $scope.declineForm.$setPristine();
            $scope.declineForm.$setUntouched();
        }

        /**
         * @descA decline Yes
         */
        $scope.declineYes = function () {
            if ($scope.seletedRoom) {
                $scope.declinefieldForm.room_id = $scope.seletedRoom;

                Service.httpPost('/chat-room/decline-chat-request', $scope.declinefieldForm, function (response) {
                    if (response.success) {
                        // $scope.chooseRoomChat(roomId);
                        $scope.getChatRoomList(function () {
                            if ($scope.chatRoomList.length > 0) {
                                // $scope.chooseRoomChat($scope.chatRoomList[0].id)
                                $scope.chooseRoomChat($scope.seletedRoom)
                            }
                        });
                        /**
                         * @desc close modal 
                         */
                        $scope.declineNo();
                        /**
                         * @callA send request on socket
                         */
                        var requestParam = angular.copy($scope.requestParam);
                        requestParam.callingEvent = 'send:decline-chat-request';
                        requestParam.callbackEvent = 'receive:decline-chat-request';
                        requestParam.params = $scope.seletedRoom;
                        $scope.chat.request(requestParam);

                    } else {

                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }

        /*--------------------------------------*/
        $scope.openNewMessageModal = function () {
            getDoctorsChat();
            if ($rootScope.userRole == 'clinic') {
                var param = {
                    clinic_id: $rootScope.user.clinics[0].id,
                    expand: 'user'
                };
                $scope.getPatients(param);
            }
            angular.element("#newMessageModal").modal('show');
        };
        $scope.closeNewMessageModal = function () {
            $scope.selected.doctor = '';
            $scope.selected.patient = '';
            angular.element("#newMessageModal").modal('hide');
        };

        $scope.getEditBox = function () {
            angular.element("#editName").hide();
            angular.element("#groupText").hide();
            angular.element("#updateName").show();
            angular.element("#closeDiv").show();
        };
        $scope.getGroupName = function () {
            angular.element("#editName").show();
            angular.element("#groupText").show();
            angular.element("#updateName").hide();
            angular.element("#closeDiv").hide();
        };
        /**
         * @descR this function is used to show edit box of update room name 
         */
        $scope.editName = function () {
            $scope.roomName = ($scope.seletedRoomDetails.chat_room.room_name || $scope.seletedRoomDetails.chat_room.reason) || '';
            $scope.oldRoomName = ($scope.seletedRoomDetails.chat_room.room_name || $scope.seletedRoomDetails.chat_room.reason) || '';
            $scope.getEditBox();
        };

        $scope.confirmName = function () {
            if ($scope.oldRoomName !== $scope.roomName) {
                $scope.updateRoomName($scope.seletedRoom);
            }
            $scope.getGroupName();
        };
        /**
         * @descR this function is used to close edit box of update room name 
         */
        $scope.closeName = function () {
            $scope.getGroupName();
        };
        $scope.showList = function () {
            angular.element("#useraddedList").toggle('fast');
        };
        $scope.closeAddDropdown = function () {
            angular.element("#openUserDropdown").removeClass('open');
            angular.element("#AdduserDropdown").hide();
        };

        $scope.getMessagePage = function () {
            $timeout(function () {
                angular.element(window).resize(function () {
                    var checkLeftHeight = angular.element('#footer').outerHeight(true) + angular.element('#mainMessageBox .leftsection .topbox').outerHeight(true);
                    var checkRightHeight = angular.element('#footer').outerHeight(true) + angular.element('#mainMessageBox .rightsection .tophead').outerHeight(true) + angular.element('#mainMessageBox .rightsection .commentbox').outerHeight(true);
                    var window_height = angular.element(window).height();
                    angular.element("#mainMessageBox #userListing").css('height', window_height - checkLeftHeight - 90);
                    angular.element("#mainMessageBox #chatListing").css('height', window_height - checkRightHeight - 90);
                }).resize();
            }, 500);
        };
        $scope.getChatHeightMobile = function () {
            $timeout(function () {
                angular.element(window).resize(function () {
                    var checkRightHeight = angular.element('#mainMessageBox #rightSection .tophead').outerHeight(true) + angular.element('#mainMessageBox #rightSection .commentbox').outerHeight(true);
                    var window_height = angular.element(window).height();
                    angular.element("#mainMessageBox #chatListing").css('height', window_height - checkRightHeight);
                }).resize();
            }, 500);
        };

        if (angular.element(window).width() > 767) {
            $scope.getMessagePage();
        }
        angular.element("#chatListing").mCustomScrollbar("update");
        $timeout(function () {
            angular.element("#chatListing").mCustomScrollbar("scrollTo", "bottom");
        }, 500);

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
                $timeout(function () {
                    angular.element(window).resize(function () {
                        var checkHeight = angular.element('#messageCardboard .panel-heading').outerHeight(true) + angular.element('#messageCardboard .commentbox').outerHeight(true);
                        var window_height = angular.element(window).height();
                        angular.element("#messageCardboard #sideMessageList").css('height', window_height - checkHeight);
                    }).resize();
                }, 200);
            }
        };
        $scope.fullScreen = function () {
            angular.element("#mainMessageBox #rightSection").toggleClass('chatexpanded');
            $scope.getChatHeightMobile();
        }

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
         * @descH this function is used to redirect sidechat to message list
         */
        $scope.redirectToMessages = function (roomId) {
            $state.go('patient.message', {roomId: roomId});
        }






        /**
         * @descriptionH  Function to use for send message in room by user 
         * @var $scope.seletedRoomDetails is content select room detail 
         * @returns {undefined}
         */
        $scope.sendMessage = function () {
            var message = '';
            message = $scope.message;
            $scope.message = '';
            if (message.length > 0 && $scope.seletedRoom) {

                Service.httpPost('/chat-room/send-message-invitee', {room_id: $scope.seletedRoom, message: message, invitee_user_id: $scope.inviteeUserId}, function (response) {
                    if (response.success) {
                        $scope.message = '';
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
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }

        $scope.changeRoomIcon = function (event) {
            var files = event.target.files; //FileList object
            var file = files[0];
            if ($scope.validateFile(file)) {
                Service.httpMultiPart('/chat-room/update-room-image', {image: file, room_id: $scope.seletedRoom}, function (response) {
                    if (response.success) {
                        angular.element("input[type='file']").val(null);
                        $scope.getChatRoomList(function () {
                            $scope.getRoomAndMember($scope.seletedRoom);
                        });
                        $scope.appendMessage(response.data);

                        /**
                         * @callA send request on socket
                         */
                        var requestParam = angular.copy($scope.requestParam);
                        requestParam.callingEvent = 'send:update-room-name-and-icon';
                        requestParam.callbackEvent = 'receive:update-room-name-and-icon';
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
         * @descH fun() will use for validate a image
         * @param {type} data
         * @returns {Boolean}
         */
        $scope.validateFile = function (data) {
            if (data['type'] == 'image/x-png' || data['type'] == 'image/jpeg' || data['type'] == 'image/jpg') {
                return true;
            }
            UtilityService.showToast('error', Message.getErrorMessage('only_image_allowed'));
            return false;
        };

        $scope.prependMessage = function (data) {
            if ($rootScope.state == 'patient.message' || $rootScope.state == 'clinic.message' || $rootScope.state == 'doctor.message') {
                $scope.prependMainMessage(data)
            } else if ($rootScope.state == 'patient.home' || $rootScope.state == 'patient.doctorListing') {
                $scope.prependSideMessage(data);
            }
        }

        /**
         * @descA func() will use for prepend latest message
         * @param {type} message
         */
        $scope.prependMainMessage = function (data) {
            var messageDate = UtilityService.changeDateToFormate2(data.created_at);
            /**
             * check element is exist or not if not then apeend it 
             */
            if (!(angular.element('#chat-date-' + messageDate).length)) {
                var chatDateLi = '<li class="chat-date" id="chat-date-' + messageDate + '">' + UtilityService.changeDateToFormate3(data.created_at) + '</li>';
                angular.element('#messageContainer').prepend($compile(chatDateLi)($scope));
            }

            var msgTime = UtilityService.DatetimeToCurrentTimezone(data.created_at);
            var isClass = (data.from_id !== $rootScope.user.id) ? 'recieved' : 'sent';
            var html = '';
            var userName = data.user.first_name + ' ' + data.user.last_name;
            if (data.user.user_role == 'clinic') {
                userName = '';
            }
            if (data.message_type == 'normal') {
                html = '<li class="' + isClass + '"><div class="common"><div class="inner"><div class="userimg"><img src="' + data.user.profile_picture + '" class="img-responsive img-circle"></div>' + UtilityService.filterMessage(data.message) + '</div><p><span class="username"><a href="javascript:void(0);" class="username" ng-click="viewUserProfile(' + data.from_id + ')"> ' + userName + '</a></span> <span class="time">' + msgTime + '</span></p></div></li>';
            } else if (data.message_type == 'info') {
                html = '<li class="' + isClass + '"><div class="alert_adduser text-center">' + data.message + '</div></li>';
            } else if (data.message_type == 'media') {
                var fun = 'downloadMedia(' + data.id + ')';
                var mediaExtIndex = data.original_media.lastIndexOf('.');;
                var mediaExt = data.original_media.substr(mediaExtIndex+1);
                var src = '';
                if (mediaExt == 'txt') {
                    src = 'assets/images/media-text-icon.png';
                } else if (mediaExt == 'pdf') {
                    src = 'assets/images/media-pdf-icon.png';
                } else if (mediaExt == 'csv' || mediaExt == 'xlsx') {
                    src = 'assets/images/media-csv-icon.png';
                }
                else if (mediaExt == 'jpg' || mediaExt == 'png' || mediaExt == 'jpeg') {
                    src = 'assets/images/media-image-icon.png';
                }
                else if (mediaExt == 'doc' || mediaExt == 'docx') {
                    src = 'assets/images/media-doc-icon.png';
                }

                html = '<li class="' + isClass + '"><div class="common sendmedia-files"><div class="inner ng-binding"><div class="userimg"><a href="javascript:void(0);" ng-click="viewUserProfile(chatMessage.from_id)"><img src="' + data.user.profile_picture + '" class="img-responsive img-circle"></a></div><div class="mediafile"><a href="javascript:void(0);" ng-click="' + fun + '"><img src="' + src + '"> <span class="filename">' + data.original_media + ',</span><span class="filesize"><i class="icon fa fa-download"></i>' + data.media_size + '</span></a></div></div><p><span class="username">' + userName + '</span><span class="time">' + msgTime + '</span></p></div></li>';
            }
            angular.element('#chat-date-' + messageDate).after($compile(html)($scope));
        };

        /**
         * @descA func() will use for prepend latest message
         * @param {type} message
         */
        $scope.prependSideMessage = function (data) {
            var messageDate = UtilityService.changeDateToFormate2(data.created_at);
            /**
             * check element is exist or not if not then apeend it 
             */
            if (!(angular.element('#side-chat-date-' + messageDate).length)) {
                var chatDateLi = '<li class="side-chat-date" id="side-chat-date-' + messageDate + '">' + UtilityService.changeDateToFormate3(data.created_at) + '</li>';
                angular.element('#sideChatContainer').prepend($compile(chatDateLi)($scope));
            }

            var msgTime = UtilityService.DatetimeToCurrentTimezone(data.created_at);
            var isClass = (data.from_id !== $rootScope.user.id) ? 'recieved' : 'sent';
            var userName = data.user.first_name + ' ' + data.user.last_name;
            if (data.user.user_role == 'clinic') {
                userName = '';
            }
            var html = '';
            if (data.message_type == 'normal') {
                html = '<li class="' + isClass + '"><div class="common"><div class="inner"><div class="userimg"><img src="' + data.user.profile_picture + '" class="img-responsive img-circle"></div>' + UtilityService.filterMessage(data.message) + '</div><p><a href="javascript:void(0);" class="username" ng-click="viewUserProfile(' + data.from_id + ')"> ' + userName + '</a></p><p class="ng-binding">' + msgTime + '</p></div></li>';
            } else if (data.message_type == 'info') {
                html = '<li class="' + isClass + '"><div class="alert_adduser text-center">' + data.message + '</div></li>';
            } else if (data.message_type == 'media') {
                var fun = 'downloadMedia(' + data.id + ')';
                var mediaExtIndex = data.original_media.lastIndexOf('.');;
                var mediaExt = data.original_media.substr(mediaExtIndex+1);
                var src = '';
                if (mediaExt == 'txt') {
                    src = 'assets/images/media-text-icon.png';
                } else if (mediaExt == 'pdf') {
                    src = 'assets/images/media-pdf-icon.png';
                } else if (mediaExt == 'csv' || mediaExt == 'xlsx') {
                    src = 'assets/images/media-csv-icon.png';
                }
                else if (mediaExt == 'jpg' || mediaExt == 'png' || mediaExt == 'jpeg') {
                    src = 'assets/images/media-image-icon.png';
                }
                else if (mediaExt == 'doc' || mediaExt == 'docx') {
                    src = 'assets/images/media-doc-icon.png';
                }
                html = '<li class="' + isClass + '"><div class="common sendmedia-files"><div class="inner"><div class="userimg"><img src="' + data.user.profile_picture + '" class="img-responsive img-circle"></div><div class="mediafile"><a href="javascript:void(0);" ng-click="' + fun + '"><img src="' + src + '"> <span class="filename">' + data.original_media + ',</span><span class="filesize"><i class="icon fa fa-download"></i>' + data.media_size + '</span></a></div></div><p><span class="time">' + msgTime + '</span></p></div></li>';

            }
            angular.element('#side-chat-date-' + messageDate).after($compile(html)($scope));
        };



        $scope.appendMessage = function (data) {
            $scope.appendMainMessage(data)
        }

        /**
         * @descH func() will use for append latest message
         * @param {type} message
         * @returns letest message
         */
        $scope.appendMainMessage = function (data) {

            var messageDate = UtilityService.changeDateToFormate2(data.created_at);

            /**
             * check element is exist or not if not then apeend it 
             */
            if (!(angular.element('#chat-date-' + messageDate).length)) {
                var chatDateLi = '<li class="chat-date" id="chat-date-' + messageDate + '">' + UtilityService.changeDateToFormate3(data.created_at) + '</li>';
                angular.element('#messageContainer').append($compile(chatDateLi)($scope));
            }

            var msgTime = UtilityService.DatetimeToCurrentTimezone(data.created_at);
            var isClass = (data.from_id !== $rootScope.user.id) ? 'recieved' : 'sent';

            var html = '';
            var userName = data.user.first_name + ' ' + data.user.last_name;
            if (data.user.user_role == 'clinic') {
                userName = data.user.first_name;
            }
            if (data.user.user_role == 'chat_guest') {
                isClass = 'sent';
                userName = 'Guest';
            }
            if (data.message_type == 'normal') {
                html = '<li class="' + isClass + '"><div class="common"><div class="inner"><div class="userimg"><img src="' + data.user.profile_picture + '" class="img-responsive img-circle"></div>' + UtilityService.filterMessage(data.message) + '</div><p><span class="username"><a href="javascript:void(0);" style="cursor: auto !important;" class="username"> ' + userName + '</a></span> <span class="time">' + msgTime + '</span></p></div></li>';
            } else if (data.message_type == 'info') {
                html = '<li class="' + isClass + '"><div class="alert_adduser text-center">' + data.message + '</div></li>';
            } else if (data.message_type == 'media') {
                var fun = 'downloadMedia(' + data.id + ')';
                if (!$rootScope.user.id) {
                    fun = 'downloadMediaInvitee(' + data.id + ')';
                }
                var mediaExtIndex = data.original_media.lastIndexOf('.');;
                var mediaExt = data.original_media.substr(mediaExtIndex+1);
                var src = '';
                if (mediaExt == 'txt') {
                    src = 'assets/images/media-text-icon.png';
                } else if (mediaExt == 'pdf') {
                    src = 'assets/images/media-pdf-icon.png';
                } else if (mediaExt == 'csv' || mediaExt == 'xlsx') {
                    src = 'assets/images/media-csv-icon.png';
                }
                else if (mediaExt == 'jpg' || mediaExt == 'png' || mediaExt == 'jpeg') {
                    src = 'assets/images/media-image-icon.png';
                }
                else if (mediaExt == 'doc' || mediaExt == 'docx') {
                    src = 'assets/images/media-doc-icon.png';
                }

                html = '<li class="' + isClass + '"><div class="common sendmedia-files"><div class="inner ng-binding"><div class="userimg"><a href="javascript:void(0);" ng-click="viewUserProfile(chatMessage.from_id)"><img src="' + data.user.profile_picture + '" class="img-responsive img-circle"></a></div><div class="mediafile"><a href="javascript:void(0);" ng-click="' + fun + '"><img src="' + src + '"> <span class="filename">' + data.original_media + ',</span><span class="filesize"><i class="icon fa fa-download"></i>' + data.media_size + '</span></a></div></div><p><span class="username">' + userName + '</span><span class="time">' + msgTime + '</span></p></div></li>';
            }
            angular.element('#messageContainer li:last-child').after($compile(html)($scope));
            $timeout(function () {
                angular.element("#chatListing").mCustomScrollbar("scrollTo", "bottom");
            }, 500);
        };

        /**
         * @descH func() will use for append latest message
         * @param {type} message
         * @returns letest message
         */
        $scope.appendSideMessage = function (data) {
            var messageDate = UtilityService.changeDateToFormate2(data.created_at);
            /**
             * check element is exist or not if not then apeend it 
             */
            if (!(angular.element('#side-chat-date-' + messageDate).length)) {
                var chatDateLi = '<li class="side-chat-date" id="side-chat-date-' + messageDate + '">' + UtilityService.changeDateToFormate3(data.created_at) + '</li>';
                angular.element('#sideChatContainer').append($compile(chatDateLi)($scope));
            }

            var msgTime = UtilityService.DatetimeToCurrentTimezone(data.created_at);
            var isClass = (data.from_id !== $rootScope.user.id) ? 'recieved' : 'sent';
            var userName = data.user.first_name + ' ' + data.user.last_name;
            if (data.user.user_role == 'clinic') {
                userName = '';
            }
            var html = '';
            if (data.message_type == 'normal') {
                html = '<li class="' + isClass + '"><div class="common"><div class="inner"><div class="userimg"><img src="' + data.user.profile_picture + '" class="img-responsive img-circle"></div>' + UtilityService.filterMessage(data.message) + '</div><p><a href="javascript:void(0);" class="username" ng-click="viewUserProfile(' + data.from_id + ')"> ' + userName + '</a></p><p class="ng-binding">' + msgTime + '</p></div></li>';
            } else if (data.message_type == 'info') {
                html = '<li class="' + isClass + '"><div class="alert_adduser text-center">' + data.message + '</div></li>';
            } else if (data.message_type == 'media') {
                var fun = 'downloadMedia(' + data.id + ')';
                var mediaExt = data.original_media.split('.')[1];
                var src = '';
                if (mediaExt == 'txt') {
                    src = 'assets/images/media-text-icon.png';
                } else if (mediaExt == 'pdf') {
                    src = 'assets/images/media-pdf-icon.png';
                } else if (mediaExt == 'csv' || mediaExt == 'xlsx') {
                    src = 'assets/images/media-csv-icon.png';
                }
                else if (mediaExt == 'jpg' || mediaExt == 'png' || mediaExt == 'jpeg') {
                    src = 'assets/images/media-image-icon.png';
                }
                else if (mediaExt == 'doc' || mediaExt == 'docx') {
                    src = 'assets/images/media-doc-icon.png';
                }
                html = '<li class="' + isClass + '"><div class="common sendmedia-files"><div class="inner"><div class="userimg"><img src="' + data.user.profile_picture + '" class="img-responsive img-circle"></div><div class="mediafile"><a href="javascript:void(0);" ng-click="' + fun + '"><img src="' + src + '"> <span class="filename">' + data.original_media + ',</span><span class="filesize"><i class="icon fa fa-download"></i>' + data.media_size + '</span></a></div></div><p><span class="time">' + msgTime + '</span></p></div></li>';

            }
            angular.element('#sideChatContainer li:last-child').after($compile(html)($scope));

            $timeout(function () {
                angular.element("#sideMessageList").mCustomScrollbar("scrollTo", "bottom");
            }, 500);
        };



        /**
         * @descH fun() will use for check whether a request is approved or not
         * @param {type} roomId
         * @returns $scope.disabledChat {boolean} 
         */
        $scope.checkRequestIsApproved = function (roomId) {

//            var foundRoom = $filter('filter')($scope.chatRoomList, {id: roomId}, true)[0];
//            $scope.disabledChat = (foundRoom.status === 'approved') ? false : true;
//            $scope.isChatDecline = (foundRoom.status === 'decline') ? true : false;
//            console.log(foundRoom.status);
        }
        /**
         * @descH fun() will use for re request for room that one has declined by clinic
         * @returns request sent
         */
        $scope.reCreateChatRoom = function () {
            var roomId = $scope.seletedRoom

            if (roomId) {
                Service.httpPost('/chat-room/re-request-for-room', {room_id: roomId}, function (response) {
                    if (response.success) {
                        $scope.message = '';
                        if ($rootScope.state == 'patient.message' || $rootScope.state == 'clinic.message' || $rootScope.state == 'doctor.message') {
                            $scope.getChatRoomList(function () {
                                $scope.chooseRoomChat(roomId);
                            })
                        } else if ($rootScope.state == 'patient.home' || $rootScope.state == 'patient.doctorListing') {
                            $scope.getRoomDetails(roomId, function (data) {
                                $scope.setChatData(data)
                            });
                        }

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
            var files = event.target.files; //FileList object
            var file = files[0];
            if (file && $scope.validateMedia(file)) {
                Service.httpMultiPart('/chat-room/send-media-invitee', {image: file, room_id: $scope.seletedRoom, 'invitee_user_id': $scope.inviteeUserId}, function (response) {
                    $timeout(function () {
                        $(".mediaUploadLoader").remove();
                    }, 1000);

                    if (response.success) {
                        angular.element("input[type='file']").val(null);
//                        $scope.getChatRoomList();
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
                var html = '<li class="sent mediaUploadLoader"><div class="common sendmedia-files"><div class="inner"><div class="mediafile"><div class="medialoader"><div class="rect1"></div><div class="rect2"></div><div class="rect3"></div><div class="rect4"></div><div class="rect5"></div></div></div></div></div></li>';
                angular.element(".list-unstyled").append($compile(html)($scope));
                return true;
            }
            UtilityService.showToast('error', 'Upload only docx, csv, pdf or image');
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
        $scope.downloadMediaInvitee = function (id) {
            console.log("called");
            Service.httpGet('/chat-room/download-media-invitee', {id: id}, function (response) {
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
        /**
         * Function will use for get all rooms by clinic
         * @param {type} clinicId
         * @returns rooms 
         */
        $scope.roomsByClinic = function (clinicId, clinicName) {
            $scope.selectedClinicName = 'All'
            if (clinicId != '') {
                $scope.searchByClinic = clinicId;

            } else {
                $scope.searchByClinic = '';
            }
            if (clinicName !== '') {
                $scope.selectedClinicName = clinicName;
            }
            $scope.getChatRoomList();
        }
        /**
         * @desc function will use for user left room functionality to user
         * @returns {boolean}
         */
        $scope.confirmLeftRoom = function () {
            Service.bootboxConfirm('left_room', function (response) {
                if (response) {
                    Service.httpPost('/chat-room/left-room', {'room_id': $scope.seletedRoom}, function (response) {
                        if (response.success) {
                            $scope.disabledChat = true;
                            $scope.message = "You may no longer the member of this group.";
                            $scope.appendMainMessage(response.data);
                            /** 
                             * @callA send request on socket
                             */
                            var requestParam = angular.copy($scope.requestParam);
                            requestParam.callingEvent = 'send:message';
                            requestParam.callbackEvent = 'receive:message';
                            requestParam.params = {chat_room: 'room_' + $scope.seletedRoom, message: response.data, is_left: true};
                            $scope.chat.request(requestParam);
                            $scope.chat.leftChatRoom($scope.seletedRoom);



                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }, function (error) {
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    });
                }

            });
        };
        /**
         * descH function will use for redirect to user profile 
         * descH This fun() will use to get user id  
         * @param {type} userId
         * @returns user detail
         */
        $scope.viewUserProfile = function (userId) {
            var url = '';
            if (userId) {
                Service.httpGet('/chat-room/get-user-id', {id: userId}, function (response) {
                    if (response.success) {
                        if (response.data.user_role == 'doctor') {
                            if ($rootScope.userRole == 'doctor') {
                                $timeout(function () {
                                    url = $state.href('doctor.doctorProfile', {id: response.data.user_id});
                                    window.open(url, '_blank');
                                }, 500);
                            } else if ($rootScope.userRole == 'patient') {
                                $timeout(function () {
                                    url = $state.href('patient.doctor', {id: response.data.user_id});
                                    window.open(url, '_blank');
                                }, 500);
                            }
                            else if ($rootScope.userRole == 'clinic' || $rootScope.userRole == 'scheduler' || $rootScope.userRole == 'clinic_admin') {
                                $timeout(function () {
                                    url = $state.href('clinic.doctorProfile', {id: response.data.user_id});
                                    window.open(url, '_blank');

                                }, 500);
                            }
                        } else if (response.data.user_role == 'patient') {
                            if ($rootScope.userRole == 'doctor') {
                                $timeout(function () {
                                    url = $state.href('doctor.patientProfile', {id: response.data.user_id});
                                    window.open(url, '_blank');
                                }, 500);
                            } else if ($rootScope.userRole == 'patient') {
                                $timeout(function () {
                                    url = $state.href('patient.patientProfile');
                                    window.open(url, '_blank');
                                }, 500);
                            } else if ($rootScope.userRole == 'clinic' || $rootScope.userRole == 'scheduler' || $rootScope.userRole == 'clinic_admin') {
                                $timeout(function () {
                                    url = $state.href('clinic.patientProfile', {id: response.data.user_id});
                                    window.open(url, '_blank');
                                }, 500);
                            }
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
         * @descA this function is used to create room member list
         */
        $scope.roomMemberList = function (roomMembers) {
            var memberString = '';
            var memberLength = roomMembers.length;
            if (memberLength > 0) {
                angular.forEach(roomMembers, function (obj, index) {
                    memberString += (obj.user.user_role == 'clinic') ? obj.user.username : (obj.user.user_role == 'chat_guest') ? 'Guest' : obj.user.first_name + ' ' + obj.user.last_name;
                    if (index < (memberLength - 1)) {
                        memberString += ', ';
                    }
                })
            }
            return memberString;
        }

        /**
         * @descA these key function are written for someOne is typing event
         */

        $scope.keyup = function (event) {
            switch (true) {
                case event.keyCode >= 48 && event.keyCode <= 57:
                case event.keyCode >= 96 && event.keyCode <= 105:
                case event.keyCode >= 65 && event.keyCode <= 90:
                    sendTypingRequest();
                    break;

            }
            // $timeout.cancel($scope.typeTimer);
            // $scope.typeTimer = $timeout(function () {
            //     sendTypingRequest();
            // }, $scope.typingInterval);
        };

        $scope.keydown = function (event) {
            // $timeout.cancel($scope.typeTimer);
        };

        /**
         * descA this funtion can be called from this controller only
         */
        var sendTypingRequest = function () {
            var tmp_message = '<b>Someone</b> is typing...';
            if ($scope.inviteeUserId) {
                tmp_message = '<b>' + $filter('titlecase')('Guest') + '</b>  is typing...';
            }

            var requestParam = angular.copy($scope.requestParam);
            requestParam.callingEvent = 'send:message';
            requestParam.callbackEvent = 'receive:typing-alert';
            requestParam.params = {chat_room: 'room_' + $scope.seletedRoom, roomId: $scope.seletedRoom, message: tmp_message};
            $scope.chat.request(requestParam);
        }

        Service.httpGet('/chat-invitee/check-guest-user', {invitee_key: $scope.inviteCode, email: $location.search().email}, function (response) {
            if (response.success) {
                if (response.data.room != undefined) {
                    var roomId = response.data.room.id;
                    var inviteeId = response.data.user.id;
                    $scope.seletedRoom = roomId;
                    $scope.inviteeUserId = inviteeId;
                    $scope.chat.joinChatRoom(roomId, inviteeId, response.data.user.user_role, false);
                    $scope.chatRoomList[0] = response.data.room;
                    $scope.roomMemberListDtl = response.data.room_members;
                    $scope.chooseRoomChat(roomId);
                } else {
                    UtilityService.showToast('error', response.errors.message);
                }
            } else {
                UtilityService.showToast('error', response.errors.message);
                // $scope.redirectEndCall();
            }
        }, function (error) {
            UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
        });


        /*------------------------------Please write chat event only here----------------------------------*/
        /**
         * @descA these are the events, calling formbase controller  
         */
        $scope.$on('receive:chat-request', function (event, data) {
            if ($rootScope.userRole === 'clinic') {
                if ($rootScope.user.clinics[0].id === data.clinicId) {
                    if ($scope.seletedRoom) {
                        $scope.getChatRoomList()
                    } else {
                        /**
                         * if no chat list available 
                         */
                        $scope.getChatRoomList(function () {
                            var roomId = $scope.chatRoomList[0].id;
                            if ($scope.chatRoomList.length > 0) {
                                $scope.chooseRoomChat(roomId);
                            }
                        });
                    }
                }
            } else if ($rootScope.userRole === 'patient') {
                if ($rootScope.user.patients[0].id === data.patientId) {
                    if ($scope.seletedRoom) {
                        $scope.getChatRoomList()
                    } else {
                        /**
                         * if no chat list available 
                         */
                        $scope.getChatRoomList(function () {
                            var roomId = $scope.chatRoomList[0].id;
                            if ($scope.chatRoomList.length > 0) {
                                $scope.chooseRoomChat(roomId);
                            }
                        });
                    }
                }
            }
        });

        /**
         * @descA this event receive rechat request
         */
        $scope.$on('receive:rechat-request', function (event, data) {

            if ($rootScope.state == 'patient.message' || $rootScope.state == 'clinic.message' || $rootScope.state == 'doctor.message') {
                $rootScope.$emit('rechat-request-message', data);
            }

            if ($rootScope.userRole === 'clinic') {
                if ($rootScope.user.clinics[0].id === data.clinicId) {
                    if ($scope.seletedRoom === data.roomId) {
                        $scope.getChatRoomList(function () {
                            $scope.chooseRoomChat(data.roomId);
                        })
                    } else {
                        $scope.getChatRoomList();
                    }
                }
            }
        });

        /**
         * @descA this event receive chat message
         */
        $scope.$on('receive:message', function (event, data) {
            if ($scope.seletedRoom === data.message.room_id) {
                $scope.appendMessage(data.message);
                if (data.is_left != undefined && data.is_left == true) {
                    $scope.getRoomAndMember($scope.seletedRoom);
                }

            } else {
                $rootScope.incrementUnreadStatusCount(data.message.room_id);
            }

            // $scope.getChatRoomList(); // to do : here need to take this li at top of the list



        });

        /**
         * @descA this event receive type alert
         */
        $scope.$on('receive:typing-alert', function (event, data) {

            if ($rootScope.state == 'patient.message' || $rootScope.state == 'clinic.message' || $rootScope.state == 'doctor.message') {
                if ($scope.seletedRoom === data.roomId) {
                    angular.element('.typing-alert').html(data.message)

                }
            } else if ($rootScope.state == 'patient.home' || $rootScope.state == 'patient.doctorListing') {
                var roomId = $scope.chatData.chatRoomId;
                if (roomId === data.roomId) {
                    angular.element('.typing-alert').html(data.message)
                }
            }

            $timeout(function () {
                angular.element('.typing-alert').html('');
            }, 2000);
        });

        /**
         * @descA this event is used to receive update-room-name
         */
        $scope.$on('receive:update-room-name-and-icon', function (event, data) {

            if ($rootScope.state == 'patient.message' || $rootScope.state == 'clinic.message' || $rootScope.state == 'doctor.message') {

                if ($scope.seletedRoom === data.message.room_id) {
                    $scope.getChatRoomList(function () {
                        $scope.getRoomAndMember(data.message.room_id);
                    })
                    $scope.appendMessage(data.message);
                } else {
                    $rootScope.incrementUnreadStatusCount(data.message.room_id);
                    $scope.getChatRoomList();
                }
            } else if ($rootScope.state == 'patient.home' || $rootScope.state == 'patient.doctorListing') {
                var roomId = $scope.chatData.chatRoomId;
                if (roomId === data.message.room_id) {
                    $scope.appendMessage(data.message);
                } else {
                    $rootScope.incrementUnreadStatusCount(data.message.room_id);
                }
            }


        });

        /**
         * @descA this event is used to receive Accept Chat Request
         */
        $scope.$on('receive:accept-chat-request', function (event, roomId) {
            if ($rootScope.state == 'patient.message' || $rootScope.state == 'clinic.message' || $rootScope.state == 'doctor.message') {
                if ($scope.seletedRoom === roomId) {
                    $scope.getChatRoomList(function () {
                        $scope.chooseRoomChat(roomId);
                    })
                } else {
                    $scope.getChatRoomList();
                }
            } else if ($rootScope.state == 'patient.home' || $rootScope.state == 'patient.doctorListing') {
                console.log('receive:accept-chat-request-side-chat', roomId)
                if ($scope.chatData.chatRoomId === roomId) {
                    $scope.getRoomDetails(roomId, function (data) {
                        $scope.setChatData(data)
                    });
                }
            }
        });



        /**
         * @descA this event is used to receive decline Chat Request
         */
        $scope.$on('receive:decline-chat-request', function (event, roomId) {
            if ($rootScope.state == 'patient.message' || $rootScope.state == 'clinic.message' || $rootScope.state == 'doctor.message') {
                if ($scope.seletedRoom === roomId) {
                    $scope.getChatRoomList(function () {
                        $scope.chooseRoomChat(roomId);
                    })
                } else {
                    $scope.getChatRoomList();
                }
            } else if ($rootScope.state == 'patient.home' || $rootScope.state == 'patient.doctorListing') {
                if ($scope.chatData.chatRoomId === roomId) {
                    $scope.getRoomDetails(roomId, function (data) {
                        $scope.setChatData(data)
                    });
                }
            }
        });

    }
    angular.module('careclixApp.ChatInvite').controller('ChatInviteController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$window', '$ngBootbox', 'appConstant', 'Service', 'UtilityService', 'SocketService', 'FabricService', '$location', '$compile', '$filter', ChatInviteController]);
}());