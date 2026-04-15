!(function () {
    'use strict';

    function PatientWaitingRoomController($scope, $rootScope, $state, $stateParams, $timeout, $filter, $sce, appConstant, AdminService, Service, UtilityService, UtilityFactory, SocketService) {
        $scope.wrPdfList = [];
        $scope.wrDocsList = [];
        $scope.wrAudioList = [];
        $scope.wrVideoList = [];
        $scope.initiator = false;
        $scope.currentChatUser;
        $scope.currentChat = [];
        $scope.unreadCount = 0;
        $scope.meetingCode;
        $scope.appointmentId = $stateParams.code;
        $scope.toUser;
        $scope.chatLoader = false;
        $scope.loadMoreShow = false;

        $scope.recieveMessage = recieveMessage;
        $scope.sendMessage = sendMessage;
        $scope.prortc = SocketService.prortc();

        /* sidebar chat start */

        if (angular.element(window).width() < 1400) {
            angular.element("#patientWaitingRoom").removeClass('open-doctorchat-sidebar');
        }

        $scope.doctorChatSidebar = function () {
            setTimeout(function () {
                angular.element(window).resize(function () {
                    if (angular.element(window).width() > 1200) {
                        var checktoppad = angular.element('#topHeader .navbar-static-top').outerHeight(true);
                    }else{
                        var checktoppad = angular.element('#topHeader .navbar-static-top').outerHeight(true) + 50;
                    }
                    var checkheadheight = angular.element('#doctorChatsidebar .topheading').outerHeight(true) + angular.element('#doctorChatsidebar #commnentBox').outerHeight(true);
                    var window_height = angular.element(window).height();
                    angular.element("#doctorChatsidebar").css('height', window_height);
                    angular.element("#doctorChatsidebar #doctorsChatList").css('height', window_height - checkheadheight - checktoppad);
                    angular.element('#doctorChatsidebar').css('top', checktoppad + 'px');
                }).resize();
                angular.element("#doctorChatsidebar #doctorsChatList").mCustomScrollbar({
                    theme: "minimal-dark",
                    scrollbarPosition: "inside",
                });
            }, 50);
        }
        $scope.doctorChatSidebar();
        $scope.closedoctorChat = function () {
            angular.element("#patientWaitingRoom").toggleClass("open-doctorchat-sidebar");
            if (angular.element(window).width() < 1400) {
                angular.element("body").removeClass('open-left-menu');
            }
        }
        /* sidebar chat end */

        if (isNaN($stateParams.code) || isNaN($stateParams.id)) {
            $state.go('patient.appointment');
            return false;
        }

        Service.httpGet('/appointment/' + $stateParams.code, {expand: 'doctor'}, function (response) {
            if (response.success) {
                $scope.currentChatUser = response.data.doctor.user;
                $scope.toUser = response.data.doctor.user.id;
                $scope.meetingCode = response.data.code;

                Service.httpPost('/appointment/status-update', {appointment_id: $scope.appointmentId, status: 'entered'}, function (response) {                    
                    if(response.success){
                        $scope.prortc.sendNotification($rootScope.user.id, response.data.patient_user_id, '', 'entered_by_nurse_or_patient');
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });

                $scope.prortc.enableAdmitButon($rootScope.user, $stateParams.id, $stateParams.code);
                $scope.prortc.checkRoomAvailable({id: response.data.id, meetingCode: response.data.code, doctorId: response.data.doctor.id});
                $scope.currentChat = [];
                Service.httpGet('/message/' + $scope.appointmentId + '/message-list', {}, function (response) {
                    angular.forEach(response.data.items, function (value, index) {
                        var message = {from: value.message_recipients.from_user_id, time: value.created_at, message: value.message, type: 'chat'};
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
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            } else {
                UtilityService.showToast('error', Message.getErrorMessage('api_error'));
            }
        }, function (error) {
            UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
        });
        $scope.prortc.on('chatMessage', function (data) {

            if ($scope.appointmentId == data.data.appointment_id && data.data.to_user_id == $rootScope.user.id)
            {
                recieveMessage(data);
            }
            else
            {

                $scope.unreadCount++;
            }
        });

        $scope.prortc.on('check_room', function (data) {
            if (data.id == $stateParams.code && data.isEnteredWebrtc)
            {
                $state.go('calling', {id: $scope.meetingCode});
            }
        });

        function sendMessage()
        {
            if ($scope.message)
            {
                console.log('$scope.toUser', $scope.toUser);
                var time = moment.utc().format('YYYY-MM-DD HH:mm:ss');
                var data = {access_token: $rootScope.user.user_device.access_token, appointment_id: $scope.appointmentId, to_user_id: $scope.toUser, timezone: UtilityService.currentTimezone(), message: $scope.message};
                console.log(data);
                $scope.prortc.sendGroupMessage($rootScope.user.id, $scope.message, time, data);
                time = moment(new Date()).format('YYYY-MM-DD HH:mm:ss');
                $scope.currentChat.unshift({from: $rootScope.user.id, messageType: 'send', time: time, message: $scope.message, type: 'chat'});
                $scope.message = "";
                $("#doctorsChatList").mCustomScrollbar("update");
                $timeout(function () {
                    $("#doctorsChatList").mCustomScrollbar("scrollTo", "bottom");
                }, 500);
            }
        }


        function recieveMessage(message)
        {
            message.messageType = "recieve";
            message.time = moment().local(message.time).format('YYYY-MM-DD HH:mm:ss');
            $scope.currentChat.unshift(message);
            $scope.$digest();
            $("#doctorsChatList").mCustomScrollbar("update");
            $timeout(function () {
                $("#doctorsChatList").mCustomScrollbar("scrollTo", "bottom");
            }, 500);
        }

        /*
         * doctor list
         */
        $scope.getWaitingRoomList = function () {
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            Service.httpGet('/patient/waiting-room-settings', {doctor_id: $state.params.id, no_pagination: true}, function (response) {
                if (response.success) {
                    $scope.wrList = response.data.items;
                    if (response.data.items.length) {
                        var i = 0;
                        var playvideo = '';
                        angular.forEach(response.data.items, function (item) {
                            if (item.file_type == 'pdf') {
                                $scope.wrPdfList.push(item);
                            }
                            else if (item.file_type == 'doc' || item.file_type == 'docx') {
                                $scope.wrDocsList.push(item);
                            }
                            else if (item.file_type == 'mp3') {
                                $scope.wrAudioList.push({id: item.id, file_path: item.file_path, title: ((item.original_name) ? item.original_name : item.file_name), artist: 'careClix', url: item.file_path});
                            }
                            else if (item.file_type === 'Embed Url' || item.file_type === 'mp4' || item.file_type === 'avi') {
                                $scope.wrVideoList.push(item);
                                if (i == 0) {
                                    playvideo = item;
                                }
                                i = i + 1;
                            }
                        });
                        if ($scope.wrVideoList.length > 0) {
                            $scope.status = {
                                isCustomHeaderOpen: false,
                                isFirstOpen: true,
                                isFirstDisabled: false
                            };
                            if (playvideo.file_type == 'Embed Url') {
                                $scope.playVideo('embed_url', playvideo);                                
                            } else {
                                $scope.playVideo('normal_video', playvideo);
                            }
                        }
                    }
                    $scope.noRecordFound = (response.data.items.length) ? false : true;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
            }, function (error) {
                $scope.listLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        $scope.getWaitingRoomList();

        $scope.getVideoId = function (url) {
            var regExp = /^.*((youtu.be\/)|(v\/)|(\/u\/\w\/)|(embed\/)|(watch\?))\??v?=?([^#\&\?]*).*/;
            var match = url.match(regExp);
            return (match && match[7].length == 11) ? match[7] : false;
        };

        $scope.changeButton = function (id, type) {
            UtilityService.angularElementByID('play_' + id).toggle();
            UtilityService.angularElementByID('pause_' + id).toggle();
            angular.element('.seekLoad').removeClass('seekLoad');
            UtilityService.angularElementByID('seekLoad_' + id).addClass('seekLoad');
        };

        $scope.playVideo = function (is_video, videoObj) {
            $scope.showYoutubePlayer = false;
            $scope.showVedioPlayer = false;
            UtilityService.angularElementByID('showYoutubeVideoIframe').attr('src', '');
            UtilityService.angularElementByID('showVedios').attr('src', '');
            if (is_video === 'embed_url') {
                $scope.showYoutubePlayer = true;
                $scope.vidId = 'https://www.youtube.com/embed/' + videoObj.file_embeded_name + '?rel=0;&autoplay=1&mute=1';
                UtilityService.angularElementByID('showYoutubeVideoIframe').attr('src', $scope.vidId);
                UtilityService.angularElementByID('showYoutubeVideoIframe').click();
            }

            if (is_video === 'normal_video') {
                $scope.showVedioPlayer = true;
                UtilityService.angularElementByID('showVedios').attr('src', videoObj.file_path);
                UtilityService.angularElementByID('showYoutubeVideo').click();
            }
        };

//        $scope.checkMrnoPatient = function (patient_id){
//            Service.httpPost('/patient/check-mrno-patient', {}, function (response) {
//                console.log('checkMrnoPatient',response)
//            }, function (error) {
//                
//            });
//        }
//
//        if($rootScope.user && $rootScope.user.patients[0].id){
//            $scope.checkMrnoPatient($rootScope.user.patients[0].id);
//        }

        $scope.download = function (data) {
            console.log(data);
            var link = document.createElement('a');
            link.href = data.file_path;
            link.download = data.original_name;
            link.dispatchEvent(new MouseEvent('click'));
        }

    }

    angular.module('careclixApp.Patient').controller('PatientWaitingRoomController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', '$sce', 'appConstant', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory', 'SocketService', PatientWaitingRoomController]);
}());