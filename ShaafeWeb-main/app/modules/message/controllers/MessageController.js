!function () {
    'use strict';
    /**
     * @decsR this is side Message controller 
     *
     */
    function MessageController($scope, $rootScope, $state, $stateParams, $timeout, $compile, $filter, appConstant, AdminService, Service, UtilityService, UtilityFactory) {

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
         *
         */
        $scope.isChatEnd = false;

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
        $scope.selectedClinicName = 'ALL';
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
        /**
         * @var  this variable is used to store all doctors list who all are belongs to patient of selected room
         */
        $scope.patientClinicsDoctor = [];
        /**
         * @var this variable id used to store the value of selected doctor when you want to add any doctor
         */
        $scope.selectedPatientClinicDoctor = false;

        $scope.disableAttechmentIcon = false;

        $scope.declineBtnDisabled = false;
        /*
         * @var use to show loader when load more chat
         */
        $scope.loadMoreChatLoader = false;
        /**
         * @var use to show loader when fetch doctor grom belonging clinic 
         */
        $scope.patientClinicsDoctorLoader = false;

        $scope.roomImageLoader = false;
        

        if ($rootScope.userRole == 'doctor') {
            $scope.doctorClinics = $rootScope.user.doctor_clinics;
        }


        $scope.getSchedulerClinics = function () {

            Service.httpGet('/clinic-admin/get-scheduler-clinics', {}, function (response) {
                if (response.success) {
                    $scope.schedulerClinics = response.data;
                    $rootScope.scheduler_admin_clinics = response.data;

                    if ($scope.schedulerClinics.length > 0) {
                        // $scope.searchByClinic = $scope.schedulerClinics[0].id;
                        // $scope.selectedClinicName = $scope.schedulerClinics[0].clinic_name;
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
            if ($scope.searchByClinic != undefined && $scope.searchByClinic != '') {
                request.clinic_id = $scope.searchByClinic;
            }
            if ($scope.searchRoomString != undefined && $scope.searchRoomString != '') {
                request.search_string = $scope.searchRoomString;
            }

            Service.httpGet('/chat-room/list', request, function (response) {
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
        $scope.searchRoomsOnKeyup = function () {
            var str = $scope.searchRoomString.trim();
            if (str.length > 4 || str.length < 1)
                $scope.getChatRoomList();

        }
        $scope.searchRooms = function () {
            $scope.getChatRoomList();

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
            $scope.getRoomAndMember($scope.seletedRoom, function () {
                $scope.chat.joinChatRoom($scope.seletedRoom, $rootScope.user.id, $rootScope.user.user_role, $scope.selectedRoomLeftStatus);
            });
            $scope.getRoomChatDetails($scope.seletedRoom, function () {
                angular.element("#chatListing").mCustomScrollbar("scrollTo", "bottom", {
                    scrollInertia: 0,
                });
            });
            // $scope.checkRequestIsApproved($scope.seletedRoom);


        }




        /**
         * @param roomId 
         * descA this function is used to fetch chat room details 
         */
        $scope.getRoomChatDetails = function (roomId, callback) {

            angular.element('#messageContainer').html($compile('')($scope));
            angular.element('#sideChatContainer').html($compile('')($scope));
            var timezone = UtilityService.currentTimezone();
            if (roomId) {
                Service.httpGet('/chat-room/room-chat-details', {room_id: roomId, timezone: timezone}, function (response) {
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
         * @desc used to load more main chat
         */
        $scope.loadMoreMainChat = function () {
            $scope.loadMoreChat(function (data) {
                var firstMsg = angular.element("#messageContainer li:first-child").next();
                var preMessages = data.chat_messages.items
                if (preMessages.length > 0) {
                    preMessages.reverse();
                    angular.forEach(preMessages, function (obj, index) {
                        $scope.prependMessage(obj);

                    })
                    angular.element("#chatListing").mCustomScrollbar("scrollTo", firstMsg, {scrollInertia: 0, });

                }
            });
        }

        /**
         * @desc used to load more side chat
         */
        $scope.loadMoreSideChat = function () {
            $scope.loadMoreChat(function (data) {
                var firstMsg = angular.element("#sideChatContainer li:first-child").next();
                var preMessages = data.chat_messages.items
                if (preMessages.length > 0) {
                    preMessages.reverse();
                    angular.forEach(preMessages, function (obj, index) {
                        $scope.prependMessage(obj);

                    })
                    angular.element("#sideMessageList").mCustomScrollbar("scrollTo", firstMsg, {scrollInertia: 0, });


                }
            })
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
                $scope.loadMoreChatLoader = true;
                Service.httpGet('/chat-room/room-chat-details', {room_id: roomId, timezone: timezone, page: page}, function (response) {
                    if (response.success) {

                        if (callback) {
                            callback(response.data);
                        }
                        $scope.currentPage = response.data.chat_messages._meta.currentPage;
                    } else {

                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    }
                    $scope.loadMoreChatLoader = false;
                }, function (error) {
                    $scope.loadMoreChatLoader = false;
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
                        
                        $scope.disabledChat = (response.data.status === 'approved') ? false : true;
                        $scope.isChatDecline = (response.data.status === 'decline') ? true : false;
                        $scope.isChatEnd = (response.data.status === 'endchat') ? true : false;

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
                Service.httpGet('/chat-room/room-and-member', {room_id: roomId}, function (response) {
                    if (response.success) {

                        $scope.disabledChat = (response.data.chat_room.status === 'approved') ? false : true;
                        $scope.isChatDecline = (response.data.chat_room.status === 'decline') ? true : false;
                        $scope.isChatEnd = (response.data.chat_room.status === 'endchat') ? true : false;
                        if (response.data.chat_permission !== undefined && response.data.chat_permission == false) {
                            $scope.message = "The chat is accepted by " + response.data.accepted_by;
                            $scope.disabledChat = true;
                            $scope.seletedRoomDetails = response.data;
                            $scope.room_image = response.data.chat_room.room_image_url;
                            $scope.selectedRoomLeftStatus = true;

                            angular.element('#room-img-' + roomId).attr('src', $scope.room_image);
                            var tmp_room_name = $filter('titlecase')((response.data.chat_room.room_name || response.data.chat_room.reason));
                            angular.element('#room-name-' + roomId).html(tmp_room_name);
                        } else {
                            $scope.seletedRoomDetails = response.data;
                            $scope.room_image = response.data.chat_room.room_image_url;
                            if (response.data.status != undefined && response.data.status == 'left') {
                                $scope.disabledChat = true;
                                $scope.message = "You are no longer member of this group.";
//                            $scope.isChatDecline = true;
                                $scope.selectedRoomLeftStatus = true;

                                angular.element('#room-img-' + roomId).attr('src', $scope.room_image);
                                var tmp_room_name = $filter('titlecase')((response.data.chat_room.room_name || response.data.chat_room.reason));
                                angular.element('#room-name-' + roomId).html(tmp_room_name);

                            } else {
                                $scope.disabledChat = false;
                                $scope.selectedRoomLeftStatus = false;
                                $scope.message = '';
                            }
                            if (response.data.chat_room.status == 'pending' || response.data.chat_room.status == 'decline') {
                                $scope.disabledChat = true;
                                $scope.message = (response.data.chat_room.status == 'pending') ? 'Your request is still pending for approval' : '';
                            } else if (response.data.chat_room.status == 'endchat') {
                                $scope.disabledChat = true;
                                var msg = '';
                                msg = $rootScope.userRole === 'patient' ? 'Chat has been ended by Doctor.' : '';
                                $scope.message = msg;
                            }                            
                            if(response.data.chat_room.clinic){
                                if(!response.data.chat_room.clinic.allow_messaging){
                                    
                                    $scope.disabledChat = true;
                                }
                            }
                            if (callback) {
                                callback();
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
                        requestParam.params = response.data;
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
            if (roomId && $scope.roomName.length > 0) {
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
                        requestParam.params = {chat_room: 'room_' + roomId, message: response.data, room_name: $scope.roomName};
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
         * this function is not definde in scope because parent controller also has a method to fetch doctor 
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
                        Service.bootboxConfirm('already_room', function (res) {
                            if (res) {
                                $scope.chooseRoomChat(response.data.id);
                                $scope.closeNewMessageModal();
                            }
                        });
                    } else if ($rootScope.state == 'patient.home' || $rootScope.state == 'patient.doctorListing') {

                        $scope.disabledChat = (response.data.status === 'approved') ? false : true;
                        $scope.isChatDecline = (response.data.status === 'decline') ? true : false;
                        $scope.isChatEnd = (response.data.status === 'endchat') ? true : false;

                        $scope.openMessagebox();
                        $scope.setChatData(response.data);
                        $scope.message = (response.data.status == 'pending') ? $filter('translate')('REQUEST_PENDING_FOR_APPROVAL') : '';
                    }


                } else {
                    /**
                     * if room not exist
                     */
                    if (response.errors.message === 'Chat not found.' || response.errors.message ==='Söhbət tapılmadı' || response.errors.message ==='Чат не найден' || response.errors.message ==='Chat no encontrado' || response.errors.message ==='لم يتم العثور على الدردشة') {

                        $scope.acceptfieldForm.main_doctor = doctorId;
                        $scope.acceptfieldForm.patient_id = patientId;
                        $scope.closeNewMessageModal();
                        $scope.openReasonModal();
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage(response.errors.message));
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
                        requestParam.params = response.data;
                        // requestParam.params = {clinicId: response.data.clinic.id, patientId: response.data.patient_id, doctorId: response.data.main_doctor.id};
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
                            $scope.message = (response.data.status == 'pending') ? $filter('translate')('REQUEST_PENDING_FOR_APPROVAL') : '';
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
            $scope.getRoomChatDetails(data.id)
            $scope.chat.joinChatRoom($scope.seletedRoom, $rootScope.user.id, $rootScope.user.user_role, $scope.selectedRoomLeftStatus);
            $scope.chatData.room_status = data.status;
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
                $scope.declineBtnDisabled = true;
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
                        $scope.declineBtnDisabled = false;
                        var requestParam = angular.copy($scope.requestParam);
                        requestParam.callingEvent = 'send:decline-chat-request';
                        requestParam.callbackEvent = 'receive:decline-chat-request';
                        requestParam.params = response.data;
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
        $scope.toggled = function (open) {
            angular.element("#useraddedList").hide();
        };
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
                    if (angular.element(window).width() > 1400) {
                        var checkLeftHeight = angular.element('#topHeader').outerHeight(true) + angular.element('.message-container .head').outerHeight(true) + 147 + 45;
                        var window_height = angular.element(window).height();
                        angular.element("#mainMessageBox #userListing").css('height', window_height - checkLeftHeight);
                    } else if (angular.element(window).width() > 767) {
                        var checkLeftHeight = angular.element('#topHeader').outerHeight(true) + angular.element('.message-container .head').outerHeight(true) + 100 + 45;
                        var window_height = angular.element(window).height();
                        angular.element("#mainMessageBox #userListing").css('height', window_height - checkLeftHeight);
                    }
                    var checkRightHeight = angular.element('#topHeader').outerHeight(true) + angular.element('#mainMessageBox .rightsection .tophead').outerHeight(true) + angular.element('#mainMessageBox .rightsection .commentbox').outerHeight(true) + angular.element('.message-container .head').outerHeight(true) + 45;
                    angular.element("#mainMessageBox #chatListing").css('height', window_height - checkRightHeight);
                }).resize();
            }, 1000);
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
//                        if ($(window).scrollTop() > 5) {
//                            angular.element("#messageCardboard #sideMessageList").css('height', window_height + 55 - checkHeight);
//                        } else {
//                            angular.element("#messageCardboard #sideMessageList").css('height', window_height - checkHeight);
//                        }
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
            $scope.chatData.chatRoomId = '';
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

//             mobile event for send message 
//          var requestParam = angular.copy($scope.requestParam);
//          requestParam.callingEvent = 'send:message-app';
//          requestParam.callbackEvent = 'receive:message';
//          requestParam.params = {chat_room: 'room_' + $scope.seletedRoom, message: $scope.message,room_id:$scope.seletedRoom,access_token:$rootScope.user.user_device.access_token};
//          $scope.chat.request(requestParam);


            var message = '';
            message = $scope.message;
            $scope.message = '';
            if (message.length > 0 && $scope.seletedRoom) {

                Service.httpPost('/chat-room/send-message', {room_id: $scope.seletedRoom, message: message}, function (response) {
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
                $scope.roomImageLoader = true;
                Service.httpMultiPart('/chat-room/update-room-image', {image: file, room_id: $scope.seletedRoom}, function (response) {
                    if (response.success) {

                        angular.element("input[type='file']").val(null);
                        $scope.getChatRoomList(function () {
                            $scope.getRoomAndMember($scope.seletedRoom);
                        });
                        $scope.appendMessage(response.data);
                        $scope.roomImageLoader = false;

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

            if (data['size'] < 5000000) {
                if (data['type'] == 'image/x-png' || data['type'] == 'image/jpeg' || data['type'] == 'image/jpg' || data['type'] == 'image/png') {
                    return true;
                }
                UtilityService.showToast('error', Message.getErrorMessage('only_image_allowed'));
                return false;
            }
            UtilityService.showToast('error', 'Image should be less than 5 MB.');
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
                var chatDateLi = '<li class="chat-date text-center last-msg-date" id="chat-date-' + messageDate + '"><span>' + UtilityService.changeDateToFormate3(data.created_at) + '</span></li>';
                angular.element('#messageContainer').prepend($compile(chatDateLi)($scope));
            }

            var msgTime = UtilityService.DatetimeToCurrentTimezone(data.created_at);
            var isClass = (data.from_id !== $rootScope.user.id) ? 'recieved' : 'sent';
            var userName = $filter('titlecase')(data.user.first_name) + ' ' + $filter('titlecase')(data.user.last_name);
            if (data.user.user_role == 'clinic') {
                userName = $filter('titlecase')(data.user.first_name);
            }
            if (data.user.user_role == 'chat_guest') {
                userName = 'Guest';
            }
            var html = '';
            if (data.message_type == 'normal') {
                html = '<li class="' + isClass + '"><div class="common"><div class="inner"><div class="userimg"><img src="' + data.user.profile_picture + '" class="img-responsive img-circle"></div>' + UtilityService.filterMessage(data.message) + '</div><p><span class="username"><a href="javascript:void(0);" class="username" ng-click="viewUserProfile(' + data.from_id + ')"> ' + userName + '</a></span> <span class="time">' + msgTime + '</span></p></div></li>';
            } else if (data.message_type == 'info') {
                html = '<li class="' + isClass + '"><div class="alert-msg-info text-center">' + data.message + '</div></li>';
            } else if (data.message_type == 'media') {
                var fun = 'downloadMedia(' + data.id + ')';
                var mediaExtIndex = data.original_media.lastIndexOf('.');
                ;
                var mediaExt = data.original_media.substr(mediaExtIndex + 1);
                var src = '';
                if (mediaExt == 'txt') {
                    src = 'assets/images/media-text-icon.svg';
                } else if (mediaExt == 'pdf') {
                    src = 'assets/images/media-pdf-icon.svg';
                } else if (mediaExt == 'csv' || mediaExt == 'xlsx') {
                    src = 'assets/images/media-csv-icon.svg';
                } else if (mediaExt == 'jpg' || mediaExt == 'png' || mediaExt == 'jpeg') {
                    src = 'assets/images/media-image-icon.svg';
                } else if (mediaExt == 'doc' || mediaExt == 'docx') {
                    src = 'assets/images/media-doc-icon.svg';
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
                var chatDateLi = '<li class="side-chat-date text-center last-msg-date" id="side-chat-date-' + messageDate + '"><span>' + UtilityService.changeDateToFormate3(data.created_at) + '</span></li>';
                angular.element('#sideChatContainer').prepend($compile(chatDateLi)($scope));
            }

            var msgTime = UtilityService.DatetimeToCurrentTimezone(data.created_at);
            var isClass = (data.from_id !== $rootScope.user.id) ? 'recieved' : 'sent';
            var userName = $filter('titlecase')(data.user.first_name) + ' ' + $filter('titlecase')(data.user.last_name);
            if (data.user.user_role == 'clinic') {
                userName = $filter('titlecase')(data.user.first_name);
            }
            if (data.user.user_role == 'chat_guest') {
                userName = 'Guest';
            }
            var html = '';
            if (data.message_type == 'normal') {
                html = '<li class="' + isClass + '"><div class="common"><div class="inner"><div class="userimg"><img check-profile-image ng-src="' + data.user.profile_picture + '" class="img-responsive img-circle"></div>' + UtilityService.filterMessage(data.message) + '</div><p><a href="javascript:void(0);" class="username" ng-click="viewUserProfile(' + data.from_id + ')"> ' + userName + '</a><span class="time">' + msgTime + '</span></p></div></li>';
            } else if (data.message_type == 'info') {
                html = '<li class="' + isClass + '"><div class="alert-msg-info text-center">' + data.message + '</div></li>';
            } else if (data.message_type == 'media') {
                var fun = 'downloadMedia(' + data.id + ')';
                var mediaExtIndex = data.original_media.lastIndexOf('.');
                ;
                var mediaExt = data.original_media.substr(mediaExtIndex + 1);
                var src = '';
                if (mediaExt == 'txt') {
                    src = 'assets/images/media-text-icon.svg';
                } else if (mediaExt == 'pdf') {
                    src = 'assets/images/media-pdf-icon.svg';
                } else if (mediaExt == 'csv' || mediaExt == 'xlsx') {
                    src = 'assets/images/media-csv-icon.svg';
                } else if (mediaExt == 'jpg' || mediaExt == 'png' || mediaExt == 'jpeg') {
                    src = 'assets/images/media-image-icon.svg';
                } else if (mediaExt == 'doc' || mediaExt == 'docx') {
                    src = 'assets/images/media-doc-icon.svg';
                }
                html = '<li class="' + isClass + '"><div class="common sendmedia-files"><div class="inner"><div class="userimg"><img check-profile-image ng-src="' + data.user.profile_picture + '" class="img-responsive img-circle"></div><div class="mediafile"><a href="javascript:void(0);" ng-click="' + fun + '"><img src="' + src + '"> <span class="filename">' + data.original_media + ',</span><span class="filesize"><i class="icon fa fa-download"></i>' + data.media_size + '</span></a></div></div><p><span class="time">' + msgTime + '</span></p></div></li>';

            }
            angular.element('#side-chat-date-' + messageDate).after($compile(html)($scope));
        };



        $scope.appendMessage = function (data) {
            if ($rootScope.state == 'patient.message' || $rootScope.state == 'clinic.message' || $rootScope.state == 'doctor.message') {
                $scope.appendMainMessage(data)
            } else if ($rootScope.state == 'patient.home' || $rootScope.state == 'patient.doctorListing') {
                $scope.appendSideMessage(data);
            }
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
                var chatDateLi = '<li class="chat-date text-center last-msg-date" id="chat-date-' + messageDate + '"><span>' + UtilityService.changeDateToFormate3(data.created_at) + '</span></li>';
                angular.element('#messageContainer').append($compile(chatDateLi)($scope));
            }

            var msgTime = UtilityService.DatetimeToCurrentTimezone(data.created_at);
            var isClass = (data.from_id !== $rootScope.user.id) ? 'recieved' : 'sent';
            var html = '';
            var userName = $filter('titlecase')(data.user.first_name) + ' ' + $filter('titlecase')(data.user.last_name);
            if (data.user.user_role == 'clinic') {
                userName = $filter('titlecase')(data.user.first_name);
            }

            if (data.user.user_role == 'chat_guest') {
                userName = 'Guest';
            }

            if (data.message_type == 'normal') {
                if (data.user.user_role == 'clinic') {
                    html = '<li class="' + isClass + '"><div class="common"><div class="inner"><div class="userimg"><a href"javascript:void(0);" ng-click="viewUserProfile(' + data.from_id + ')"><img check-clinic-profile-image ng-src="' + data.user.profile_picture + '" class="img-responsive img-circle"></a></div>' + UtilityService.filterMessage(data.message) + '</div><p><span class="username"><a href="javascript:void(0);" class="username" ng-click="viewUserProfile(' + data.from_id + ')"> ' + userName + '</a></span> <span class="time">' + msgTime + '</span></p></div></li>';
                } else {
                    html = '<li class="' + isClass + '"><div class="common"><div class="inner"><div class="userimg"><a href"javascript:void(0);" ng-click="viewUserProfile(' + data.from_id + ')"><img check-profile-image ng-src="' + data.user.profile_picture + '" class="img-responsive img-circle"></a></div>' + UtilityService.filterMessage(data.message) + '</div><p><span class="username"><a href="javascript:void(0);" class="username" ng-click="viewUserProfile(' + data.from_id + ')"> ' + userName + '</a></span> <span class="time">' + msgTime + '</span></p></div></li>';
                }
            } else if (data.message_type == 'info') {
                html = '<li class="' + isClass + '"><div class="alert-msg-info text-center">' + data.message + '</div></li>';
            } else if (data.message_type == 'media') {
                var fun = 'downloadMedia(' + data.id + ')';
                if (!$rootScope.user.id && data.user.user_role == 'chat_guest') {
                    fun = 'downloadMediaInvitee(' + data.id + ')';
                }
//                var mediaExt = data.original_media.split('.')[1];
                var mediaExtIndex = data.original_media.lastIndexOf('.');
                ;
                var mediaExt = data.original_media.substr(mediaExtIndex + 1);
                var src = '';
                if (mediaExt == 'txt') {
                    src = 'assets/images/media-text-icon.svg';
                } else if (mediaExt == 'pdf') {
                    src = 'assets/images/media-pdf-icon.svg';
                } else if (mediaExt == 'csv' || mediaExt == 'xlsx') {
                    src = 'assets/images/media-csv-icon.svg';
                } else if (mediaExt == 'jpg' || mediaExt == 'png' || mediaExt == 'jpeg') {
                    src = 'assets/images/media-image-icon.svg';
                } else if (mediaExt == 'doc' || mediaExt == 'docx') {
                    src = 'assets/images/media-doc-icon.svg';
                }
                if (data.user.user_role == 'clinic') {
                    html = '<li class="' + isClass + '"><div class="common sendmedia-files"><div class="inner ng-binding"><div class="userimg"><a href="javascript:void(0);" ng-click="viewUserProfile(chatMessage.from_id)"><img  check-clinic-profile-image ng-src="' + data.user.profile_picture + '" class="img-responsive img-circle"></a></div><div class="mediafile"><a href="javascript:void(0);" ng-click="' + fun + '"><img src="' + src + '"> <span class="filename">' + data.original_media + ',</span><span class="filesize"><i class="icon fa fa-download"></i>' + data.media_size + '</span></a></div></div><p><span class="username">' + userName + '</span><span class="time">' + msgTime + '</span></p></div></li>';
                } else {
                    html = '<li class="' + isClass + '"><div class="common sendmedia-files"><div class="inner ng-binding"><div class="userimg"><a href="javascript:void(0);" ng-click="viewUserProfile(chatMessage.from_id)"><img  check-profile-image ng-src="' + data.user.profile_picture + '" class="img-responsive img-circle"></a></div><div class="mediafile"><a href="javascript:void(0);" ng-click="' + fun + '"><img src="' + src + '"> <span class="filename">' + data.original_media + ',</span><span class="filesize"><i class="icon fa fa-download"></i>' + data.media_size + '</span></a></div></div><p><span class="username">' + userName + '</span><span class="time">' + msgTime + '</span></p></div></li>';
                }
                html = '<li class="' + isClass + '"><div class="common sendmedia-files"><div class="inner ng-binding"><div class="userimg"><a href="javascript:void(0);" ng-click="viewUserProfile(chatMessage.from_id)"><img  check-profile-image ng-src="' + data.user.profile_picture + '" class="img-responsive img-circle"></a></div><div class="mediafile"><a href="javascript:void(0);" ng-click="' + fun + '"><img src="' + src + '"> <span class="filename">' + data.original_media + ',</span><span class="filesize"><i class="icon fa fa-download"></i>' + data.media_size + '</span></a></div></div><p><span class="username">' + userName + '</span><span class="time">' + msgTime + '</span></p></div></li>';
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
                var chatDateLi = '<li class="side-chat-date text-center last-msg-date" id="side-chat-date-' + messageDate + '"><span>' + UtilityService.changeDateToFormate3(data.created_at) + '</span></li>';
                angular.element('#sideChatContainer').append($compile(chatDateLi)($scope));
            }

            var msgTime = UtilityService.DatetimeToCurrentTimezone(data.created_at);
            var isClass = (data.from_id !== $rootScope.user.id) ? 'recieved' : 'sent';
            var userName = $filter('titlecase')(data.user.first_name) + ' ' + $filter('titlecase')(data.user.last_name);
            if (data.user.user_role == 'clinic') {
                userName = $filter('titlecase')(data.user.first_name);
            }
            if (data.user.user_role == 'chat_guest') {
                userName = 'Guest';
            }
            var html = '';
            if (data.message_type == 'normal') {
                if (data.user.user_role == 'clinic') {
                    html = '<li class="' + isClass + '"><div class="common"><div class="inner"><div class="userimg"><img check-clinic-profile-image ng-src="' + data.user.profile_picture + '" class="img-responsive img-circle"></div>' + UtilityService.filterMessage(data.message) + '</div><p><a href="javascript:void(0);" class="username" ng-click="viewUserProfile(' + data.from_id + ')"> ' + userName + '</a><span class="time">' + msgTime + '</span></p></div></li>';
                } else {
                    html = '<li class="' + isClass + '"><div class="common"><div class="inner"><div class="userimg"><img check-profile-image ng-src="' + data.user.profile_picture + '" class="img-responsive img-circle"></div>' + UtilityService.filterMessage(data.message) + '</div><p><a href="javascript:void(0);" class="username" ng-click="viewUserProfile(' + data.from_id + ')"> ' + userName + '</a><span class="time">' + msgTime + '</span></p></div></li>';
                }
            } else if (data.message_type == 'info') {
                html = '<li class="' + isClass + '"><div class="alert-msg-info text-center">' + data.message + '</div></li>';
            } else if (data.message_type == 'media') {
                var fun = 'downloadMedia(' + data.id + ')';

                if (!$rootScope.user.id && data.user.user_role == 'chat_guest') {
                    fun = 'downloadMediaInvitee(' + data.id + ')';
                }
                var mediaExtIndex = data.original_media.lastIndexOf('.');
                ;
                var mediaExt = data.original_media.substr(mediaExtIndex + 1);
                var src = '';
                if (mediaExt == 'txt') {
                    src = 'assets/images/media-text-icon.svg';
                } else if (mediaExt == 'pdf') {
                    src = 'assets/images/media-pdf-icon.svg';
                } else if (mediaExt == 'csv' || mediaExt == 'xlsx') {
                    src = 'assets/images/media-csv-icon.svg';
                } else if (mediaExt == 'jpg' || mediaExt == 'png' || mediaExt == 'jpeg') {
                    src = 'assets/images/media-image-icon.svg';
                } else if (mediaExt == 'doc' || mediaExt == 'docx') {
                    src = 'assets/images/media-doc-icon.svg';
                }
                if (data.user.user_role == 'clinic') {
                    html = '<li class="' + isClass + '"><div class="common sendmedia-files"><div class="inner"><div class="userimg"><img check-clinic-profile-image ng-src="' + data.user.profile_picture + '" class="img-responsive img-circle"></div><div class="mediafile"><a href="javascript:void(0);" ng-click="' + fun + '"><img src="' + src + '"> <span class="filename">' + data.original_media + ',</span><span class="filesize"><i class="icon fa fa-download"></i>' + data.media_size + '</span></a></div></div><p><span class="time">' + msgTime + '</span></p></div></li>';
                } else {
                    html = '<li class="' + isClass + '"><div class="common sendmedia-files"><div class="inner"><div class="userimg"><img check-profile-image ng-src="' + data.user.profile_picture + '" class="img-responsive img-circle"></div><div class="mediafile"><a href="javascript:void(0);" ng-click="' + fun + '"><img src="' + src + '"> <span class="filename">' + data.original_media + ',</span><span class="filesize"><i class="icon fa fa-download"></i>' + data.media_size + '</span></a></div></div><p><span class="time">' + msgTime + '</span></p></div></li>';
                }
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
            var foundRoom = $filter('filter')($scope.chatRoomList, {id: roomId}, true)[0];
            $scope.disabledChat = (foundRoom.status === 'approved') ? false : true;
            $scope.isChatDecline = (foundRoom.status === 'decline') ? true : false;
            $scope.isChatEnd = (foundRoom.status === 'endchat') ? true : false;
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
                        // requestParam.params = {roomId: roomId, clinicId: response.data.clinic.id};
                        requestParam.params = response.data;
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
                $scope.disableAttechmentIcon = true;
                Service.httpMultiPart('/chat-room/send-media', {media_name: file, room_id: $scope.seletedRoom}, function (response) {
                    $timeout(function () {
                        $(".mediaUploadLoader").remove();
                        angular.element("input[type='file']").val(null);
                    }, 1000);

                    if (response.success) {
                        $scope.getChatRoomList();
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
                    $scope.disableAttechmentIcon = false;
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
            if (data['size'] < 25000000 && data['size'] > 0) {
                switch (data['type']) {
                    case 'image/x-png':
                    case 'image/png':
                    case 'image/jpeg':
                    case 'image/jpg':
                    case 'application/pdf':
                    case 'application/vnd.ms-excel':
                    case 'text/plain':
                    case 'application/vnd.openxmlformats-officedocument.wordprocessingml.document':
                        var html = '<li class="sent mediaUploadLoader"><div class="common sendmedia-files"><div class="inner"><div class="mediafile"><div class="medialoader"><div class="rect1"></div><div class="rect2"></div><div class="rect3"></div><div class="rect4"></div><div class="rect5"></div></div></div></div></div></li>';
                        angular.element(".list-unstyled").append($compile(html)($scope));
                        return true;
                        break;
                }
                UtilityService.showToast('error', $filter('translate')("UPLOAD_ONLY_DOCX_CSV_PDF_OR_IMAGE"));
                return false;
            }
            UtilityService.showToast('error', 'Maximum file size allowed is 25 MB. ');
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
            $scope.selectedClinicName = 'ALL'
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
                            $scope.message = "You are no longer the member of this group.";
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
         * @descA function will use for user left room functionality to user
         * @returns {boolean}
         */
        $scope.endChat = function () {

            Service.bootboxConfirm('end_chat', function (response) {
                if (response) {
                    Service.httpPost('/chat-room/end-chat', {'room_id': $scope.seletedRoom}, function (response) {
                        if (response.success) {
                            $scope.getChatRoomList(function () {
                                if ($scope.chatRoomList.length > 0) {
                                    var roomId = $scope.chatRoomList[0].id;
                                    $scope.chooseRoomChat(roomId);
                                } else {
                                    $scope.disabledChat = true;
                                    $scope.roomName = "";
                                    $scope.seletedRoom = false;
                                    $scope.seletedRoomDetails = [];
                                    angular.element('#messageContainer').html('');
                                }
                            });

                            /** 
                             * @callA send request on socket
                             */
                            var requestParam = angular.copy($scope.requestParam);
                            requestParam.callingEvent = 'send:message';
                            requestParam.callbackEvent = 'receive:end-chat';
                            requestParam.params = {chat_room: 'room_' + $scope.seletedRoom, roomId: $scope.seletedRoom};
                            $scope.chat.request(requestParam);
                            $scope.chat.leftChatRoom($scope.seletedRoom);

                        } else {
                            UtilityService.showToast('error', ((response.errors.message) ? response.errors.message : Message.getErrorMessage('api_error')));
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
                            } else if ($rootScope.userRole == 'clinic' || $rootScope.userRole == 'scheduler' || $rootScope.userRole == 'clinic_admin') {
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
                    if (obj.status == 'join') {
                        memberString += (obj.user.user_role == 'clinic') ? obj.user.username : ((obj.user.user_role == 'chat_guest') ? 'Guest' : ((obj.user.first_name || obj.user.first_name) ? obj.user.first_name + ' ' + obj.user.last_name : obj.user.username));
                        if (index < (memberLength - 1)) {
                            memberString += ', ';
                        }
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
            if ($rootScope.userRole == 'clinic') {
                tmp_message = '<b>' + $filter('titlecase')($rootScope.user.clinics[0].clinic_name) + '</b>  is typing...';
            } else {
                tmp_message = '<b>' + $filter('titlecase')($rootScope.user.first_name + ' ' + $rootScope.user.last_name) + '</b>  is typing...';
            }

            var requestParam = angular.copy($scope.requestParam);
            requestParam.callingEvent = 'send:message';
            requestParam.callbackEvent = 'receive:typing-alert';
            requestParam.params = {chat_room: 'room_' + $scope.seletedRoom, roomId: $scope.seletedRoom, message: tmp_message};
            $scope.chat.request(requestParam);
        }

        $scope.inviteGuest = function (inviteeEmail) {
            if (inviteeEmail.trim() !== '') {
                angular.element('#inviteeEmail').attr('disabled', true);
                var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
                if (re.test(String(inviteeEmail).toLowerCase()))
                {
                    Service.httpPost('/chat-invitee', {'email': inviteeEmail, 'room_id': $scope.seletedRoom}, function (response) {
                        angular.element('#inviteeEmail').attr('disabled', false);
                        if (response.success) {
                            $scope.inviteeEmail = '';
                            angular.element('#inviteeEmail').val('');
                            angular.element('#AdduserDropdown').css('display', 'none');
                            angular.element('#openUserDropdown').removeClass('open');
                            UtilityService.showToast('success', 'Invitee request has been successfully sent.');
                        } else {
                            UtilityService.showToast('error', response.errors.message);
                        }
                    }, function (error) {
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    });

                } else {
                    angular.element('#inviteeEmail').attr('disabled', false);
                    UtilityService.showToast('error', 'Email is not valid');
                }
            }
            ;
        }

        $scope.cancelInvitation = function () {
            $scope.inviteeEmail = '';
            $scope.selectedPatientClinicDoctor = false;
        }
        /**
         * @descA this function is used to fetch clinic's doctor list of  selected chat's patient
         */
        $scope.getPatientClinicsDoctor = function (room_id, callback) {
            $scope.patientClinicsDoctorLoader = true;
            if (room_id) {
                var param = {
                    room_id: room_id,
                    expand: "user"
                };
                Service.httpGet('/doctor/get-doctor-patient-clinic', param, function (response) {
                    if (response.success) {
                        if (response.data.length > 0) {
                            $scope.patientClinicsDoctor = response.data;
                        } else {
                            $scope.patientClinicsDoctor = [];
                        }

                        if (callback) {
                            callback(response.data);
                        }
                    } else {
                        // UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.patientClinicsDoctorLoader = false;
                }, function (error) {
                    $scope.patientClinicsDoctorLoader = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }

        /**
         * @desc this funtion is used to filter PatientClinicsDoctor 
         */
        $scope.filterPatientClinicsDoctor = function () {
            $scope.filteredPatientClinicsDoctor = $scope.patientClinicsDoctor;
        }

        /**
         *  @descA Convert array to string
         */
        $scope.getSpecialityName = function (data) {
            var specialityName = '';
            if (data.length > 0) {
                angular.forEach(data, function (obj, index) {
                    if (obj.speciality_id) {
                        specialityName += obj.speciality_id.name + ', ';
                    }
                })
                return specialityName.replace(/,\s*$/, "");
            }

        };

        /**
         * @descA this function is used to sele
         */
        $scope.choosePatientClinicDoctor = function (doctor_id) {
            $scope.selectedPatientClinicDoctor = doctor_id;
        }

        /**
         * @desc add doctor to chat room
         */
        $scope.addDoctorIntoRoom = function (doctor_id, callback) {
            if (doctor_id) {
                Service.httpPost('/chat-room/add-doctor-into-room', {room_id: $scope.seletedRoom, doctor_id: doctor_id}, function (response) {
                    if (response.success) {
                        $scope.appendMessage(response.data.message);
                        $scope.closeAddDropdown();
                        $scope.getRoomAndMember($scope.seletedRoom);
                        /** 
                         * @callA send request on socket
                         */
                        var requestParam = angular.copy($scope.requestParam);
                        requestParam.callingEvent = 'added-doctor';
                        requestParam.callbackEvent = 'receive:added-doctor';
                        requestParam.params = {room: response.data.room, message: response.data.message, doctor_id: doctor_id};
                        $scope.chat.request(requestParam);

                        if (callback) {
                            callback(response.data);
                        }
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        }
        /**
         * @descH fun() will use to check allow leave permission to other doctor or patient ,Not for main doctor and not for patient
         * @returns {Boolean}
         */
        $scope.isLeavePermission = function () {

            if ($scope.seletedRoom) {
                var mainDoctor = $scope.seletedRoomDetails.chat_room.main_doctor.user_id.id;
                var patient = $scope.seletedRoomDetails.chat_room.patient.user_id.id;
                if (mainDoctor == $rootScope.user.id && $rootScope.userRole === 'doctor') {
                    return false;
                } else if (patient == $rootScope.user.id && $rootScope.userRole === 'patient') {
                    return false;
                } else {
                    return true;

                }
            } else {
                return false;
            }
        }


        /**
         * @descS fun() will use to check allow End Chat permission to main doctor
         * @returns {Boolean}
         */
        $scope.isEndChatPermission = function () {
            if ($scope.seletedRoom) {
                var mainDoctor = $scope.seletedRoomDetails.chat_room.main_doctor.user_id.id;
                if (mainDoctor == $rootScope.user.id && $rootScope.userRole === 'doctor') {
                    return true;
                }
            }
            return false;
        }

        $scope.acknowledgeReadMessage = function (roomId) {
            var requestParam = angular.copy($scope.requestParam);
            requestParam.callingEvent = 'send:acknowledge-read-message';
            requestParam.callbackEvent = 'receive:acknowledge-read-message';
            requestParam.params = {chat_room: 'room_' + roomId, room_id: roomId, access_token: $rootScope.user.user_device.access_token};
            $scope.chat.request(requestParam);
        }


        /*------------------------------Please write chat event only here----------------------------------*/
        /**
         * @descA these are the events, calling formbase controller  
         */
        $scope.$on('receive:chat-request', function (event, room) {

            var myUserId = $rootScope.user.id;
            var roomId, clinicUserId, clinicId, patientUserId, doctorUserId;
            var forMe = false;
            try {
                roomId = room.id;
                clinicId = room.clinic.id
                clinicUserId = room.clinic.user_id;
                patientUserId = room.patient.user_id.id;
                doctorUserId = room.main_doctor.user_id.id;
                if ($rootScope.userRole === 'clinic') {
                    forMe = (clinicUserId == myUserId) || false
                } else if ($rootScope.userRole === 'patient') {
                    forMe = (patientUserId == myUserId) || false;
                } else if ($rootScope.userRole === 'doctor') {
                    forMe = (doctorUserId == myUserId) || false;
                } else if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') {
                    var clinicList = $scope.schedulerClinics || [];
                    forMe = clinicList.find(function (clinic) {
                        return clinic.id == clinicId
                    })

                }
                /**
                 * if i have permision 
                 */
                if (forMe) {
                    // join room 
                    $scope.chat.joinChatRoom(roomId, $rootScope.user.id, $rootScope.user.user_role, false);

                    switch ($rootScope.state) {
                        case 'patient.message':
                        case 'doctor.message':
                        case 'clinic.message':
                            if ($scope.seletedRoom) {
                                $scope.getChatRoomList(function () {
                                    if ($scope.seletedRoom != roomId) {
                                        $rootScope.incrementUnreadStatusCount(roomId);
                                    }
                                })
                            } else {
                                /**
                                 * if no chat list available 
                                 */
                                $scope.getChatRoomList(function () {
                                    if ($scope.chatRoomList.length > 0) {
                                        var roomId = $scope.chatRoomList[0].id;
                                        $scope.chooseRoomChat(roomId);
                                    }
                                });
                            }
                            break;
                        case 'patient.home':
                        case 'patient.doctorListing':
                            if ($scope.seletedRoom) {
                                $scope.getChatRoomList(function () {
                                    if ($scope.seletedRoom != roomId) {
                                        $rootScope.incrementUnreadStatusCount(roomId);
                                    }
                                })
                            } else {
                                /**
                                 * if no chat list available 
                                 */
                                $scope.getChatRoomList(function () {
                                    if ($scope.chatRoomList.length > 0) {
                                        var roomId = $scope.chatRoomList[0].id;
                                        $scope.chooseRoomChat(roomId);
                                    }
                                });
                            }
                            break;
                    }
                }
            } catch (err) {
                console.table(err)
            }
        });

        /**
         * @descA this event receive rechat request
         */
        $scope.$on('receive:rechat-request', function (event, room) {

            var myUserId = $rootScope.user.id;
            var roomId, clinicUserId, clinicId, patientUserId, doctorId;
            var forMe = false;
            try {
                roomId = room.id;
                clinicId = room.clinic.id
                clinicUserId = room.clinic.user_id;
                patientUserId = room.patient.user_id.id;
                doctorId = room.main_doctor.id;
                if ($rootScope.userRole === 'clinic') {
                    forMe = (clinicUserId == myUserId) || false
                } else if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') {
                    var clinicList = $scope.schedulerClinics || [];
                    forMe = clinicList.find(function (clinic) {
                        return clinic.id == clinicId
                    })


                }
                /**
                 * if i have permision 
                 */
                if (forMe) {
                    switch ($rootScope.state) {
                        case 'clinic.message':
                            if ($scope.seletedRoom == roomId) {
                                $scope.getChatRoomList(function () {
                                    $scope.chooseRoomChat(roomId);
                                })
                            } else {
                                $rootScope.incrementUnreadStatusCount(roomId);
                                $scope.getChatRoomList();
                            }
                            break;
                    }
                }
            } catch (err) {
                console.table(err)
            }

        });

        /**
         * @descA this event receive chat message
         */
        $scope.$on('receive:message', function (event, data) {

            if ($rootScope.state == 'patient.message' || $rootScope.state == 'clinic.message' || $rootScope.state == 'doctor.message') {
                if ($scope.seletedRoom == data.message.room_id) {
                    $scope.acknowledgeReadMessage($scope.seletedRoom);
                    $scope.appendMessage(data.message);
                    if (data.is_left != undefined && data.is_left == true) {
                        $scope.getRoomAndMember($scope.seletedRoom);
                    }

                } else {
                    $rootScope.incrementUnreadStatusCount(data.message.room_id);
                }

                // $scope.getChatRoomList(); // to do : here need to take this li at top of the list

            } else if ($rootScope.state == 'patient.home' || $rootScope.state == 'patient.doctorListing') {
                var roomId = $scope.chatData.chatRoomId;
                if (roomId == data.message.room_id) {
                    $scope.acknowledgeReadMessage(roomId);
                    $scope.appendMessage(data.message);
                } else {
                    $rootScope.incrementUnreadStatusCount(data.message.room_id);
                }
            }
            /**
             * below condition is for play sound on new message for end user
             */
//            if (data.from_id !== $rootScope.user.id) {
//               $scope.notificationSound();
//            }

        });

        /**
         * @descA this event receive type alert
         */
        $scope.$on('receive:typing-alert', function (event, data) {

            if ($rootScope.state == 'patient.message' || $rootScope.state == 'clinic.message' || $rootScope.state == 'doctor.message') {
                if ($scope.seletedRoom == data.roomId) {
                    angular.element('.typing-alert').html(data.message)

                }
            } else if ($rootScope.state == 'patient.home' || $rootScope.state == 'patient.doctorListing') {
                var roomId = $scope.chatData.chatRoomId;
                if (roomId == data.roomId) {
                    angular.element('.typing-alert').html(data.message)
                }
            }

            $timeout(function () {
                angular.element('.typing-alert').html('');
            }, 2000);
        });


        /**
         * @descA this event receive end chat
         */
        $scope.$on('receive:end-chat', function (event, data) {
            var roomId = data.roomId;
            if ($rootScope.state == 'patient.message' || $rootScope.state == 'clinic.message') {
                if ($scope.seletedRoom == roomId) {
                    $scope.getChatRoomList(function () {
                        $scope.chooseRoomChat(roomId);
                    })
                } else {
                    $scope.getChatRoomList();
                }
            } else if ($rootScope.state == 'doctor.message') {
                $scope.getChatRoomList(function () {
                    if ($scope.chatRoomList.length > 0) {
                        var roomId = $scope.chatRoomList[0].id;
                        $scope.chooseRoomChat(roomId);
                    } else {
                        $scope.disabledChat = true;
                        $scope.roomName = "";
                        $scope.seletedRoom = false;
                        $scope.seletedRoomDetails = [];
                        angular.element('#messageContainer').html('');
                    }
                });
            } else if ($rootScope.state == 'patient.home' || $rootScope.state == 'patient.doctorListing') {
                if ($scope.chatData.chatRoomId == roomId) {
                    $scope.getRoomDetails(roomId, function (data) {
                        $scope.setChatData(data)
                    });
                }
            }
            $scope.chat.leftChatRoom(roomId);
        });

        /**
         * @descA this event is used to receive update-room-name-app
         */
        $scope.$on('receive:update-room-name-and-icon', function (event, data) {

            if ($rootScope.state == 'patient.message' || $rootScope.state == 'clinic.message' || $rootScope.state == 'doctor.message') {

                if ($scope.seletedRoom == data.message.room_id) {
                    $scope.acknowledgeReadMessage($scope.seletedRoom);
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
                if (roomId == data.message.room_id) {
                    $scope.acknowledgeReadMessage(roomId);
                    $scope.appendMessage(data.message);
                } else {
                    $rootScope.incrementUnreadStatusCount(data.message.room_id);
                }
            }


        });

        /**
         * @descA this event is used to receive Accept Chat Request
         */
        $scope.$on('receive:accept-chat-request', function (event, room) {
            var myUserId = $rootScope.user.id;
            var roomMembers, roomId, clinicUserId, clinicId;
            var forMe = false;
            try {
                roomId = room.id;
                clinicId = room.clinic.id
                clinicUserId = room.clinic.user_id;
                roomMembers = room.room_members || [];

                if ($rootScope.userRole === 'clinic') {
                    forMe = (clinicUserId == myUserId) || false
                    $scope.chat.leftChatRoom(roomId);
                } else if ($rootScope.userRole === 'patient' || $rootScope.userRole === 'doctor') {

                    forMe = roomMembers.find(function (member) {
                        return member.member_user_id == myUserId
                    })
                } else if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') {
                    var clinicList = $scope.schedulerClinics || [];
                    forMe = clinicList.find(function (clinic) {
                        return clinic.id == clinicId
                    })
                    $scope.chat.leftChatRoom(roomId);

                }

                /**
                 * if i am a member of room 
                 */
                if (forMe) {
                    switch ($rootScope.state) {
                        case 'patient.message':
                        case 'clinic.message':
                        case 'doctor.message':
                            if ($scope.seletedRoom == roomId) {
                                $scope.getChatRoomList(function () {
                                    $scope.chooseRoomChat(roomId);
                                })
                            } else {
                                $rootScope.incrementUnreadStatusCount(roomId);
                                $scope.getChatRoomList(function () {
                                    if ($rootScope.state == 'doctor.message') {
                                        $scope.chooseRoomChat(roomId);
                                    }
                                });
                            }
                            break;
                        case 'patient.home':
                        case 'patient.doctorListing':
                            if ($scope.chatData.chatRoomId == roomId) {
                                $scope.getRoomDetails(roomId, function (data) {
                                    $scope.setChatData(data)
                                    $scope.message = (room.status == 'pending') ? $filter('translate')('REQUEST_PENDING_FOR_APPROVAL') : '';

                                });
                            } else {
                                $rootScope.incrementUnreadStatusCount(roomId);
                            }
                            break;
                    }
                }
            } catch (err) {
                console.table(err)
            }

        });



        /**
         * @descA this event is used to receive decline Chat Request
         */
        $scope.$on('receive:decline-chat-request', function (event, room) {
            var myUserId = $rootScope.user.id;
            var roomMembers, roomId, patientUserId, clinicUserId, clinicId;
            var forMe = false;
            try {
                roomId = room.id;
                clinicId = room.clinic.id
                patientUserId = room.patient.user_id.id;
                clinicUserId = room.clinic.user_id;
                roomMembers = room.room_members || [];

                if ($rootScope.userRole === 'clinic') {
                    forMe = (clinicUserId == myUserId) || false
                } else if ($rootScope.userRole === 'patient') {

                    forMe = (patientUserId == myUserId) || false
                } else if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') {
                    var clinicList = $scope.schedulerClinics || [];
                    forMe = clinicList.find(function (clinic) {
                        return clinic.id == clinicId
                    })

                }


                /**
                 * if i have permision 
                 */
                if (forMe) {
                    switch ($rootScope.state) {
                        case 'clinic.message':
                        case 'patient.message':
                            if ($scope.seletedRoom == roomId) {
                                $scope.getChatRoomList(function () {
                                    $scope.chooseRoomChat(roomId);
                                })
                            } else {
                                $rootScope.incrementUnreadStatusCount(roomId);
                                $scope.getChatRoomList();
                            }
                            break;
                        case 'patient.home':
                        case 'patient.doctorListing':
                            if ($scope.chatData.chatRoomId == roomId) {
                                $scope.getRoomDetails(roomId, function (data) {
                                    $scope.setChatData(data)
                                });
                            } else {
                                $rootScope.incrementUnreadStatusCount(roomId);
                            }
                            break;
                    }
                }
            } catch (err) {
                console.table(err)
            }
        });


        /**
         * @descA this event is used to receive update-room-name
         */
        $scope.$on('receive:added-doctor', function (event, data) {
            var room = data.room;
            var message = data.message;
            var myUserId = $rootScope.user.id;
            var roomMembers, roomId;
            var forMe = false;
            try {
                roomId = room.id;
                roomMembers = room.room_members || [];
                forMe = roomMembers.find(function (member) {
                    return member.member_user_id == myUserId
                });
                /**
                 * if i have permision  
                 */
                if (forMe) {
                    switch ($rootScope.state) {
                        case 'patient.message':
                        case 'clinic.message':
                        case 'doctor.message':
                            if ($scope.seletedRoom == message.room_id) {
                                $scope.getChatRoomList(function () {
                                    $scope.getRoomAndMember(message.room_id);
                                })
                                $scope.appendMessage(message);
                            } else {
                                $rootScope.incrementUnreadStatusCount(message.room_id);
                                $scope.getChatRoomList(function () {
                                    if ($rootScope.state == 'doctor.message') {
                                        if (!$scope.seletedRoom && $scope.chatRoomList.length > 0) {
                                            var roomId = $scope.chatRoomList[0].id;
                                            $scope.chooseRoomChat(roomId);
                                        }
                                    }
                                });
                            }
                            if ($rootScope.userRole === 'doctor') {
                                $scope.chat.joinChatRoom(message.room_id, $rootScope.user.id, $rootScope.user.user_role, false);
                            }
                            break;
                        case 'patient.home':
                        case 'patient.doctorListing':
                            var roomId = $scope.chatData.chatRoomId;
                            if (roomId == message.room_id) {
                                $scope.appendMessage(message);
                            } else {
                                $rootScope.incrementUnreadStatusCount(message.room_id);
                            }
                            break;
                    }
                }
            } catch (err) {
                console.table(err)
            }

        });

    }
    angular.module('careclixApp.Message').controller('MessageController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$compile', '$filter', 'appConstant', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory', MessageController]);
}();