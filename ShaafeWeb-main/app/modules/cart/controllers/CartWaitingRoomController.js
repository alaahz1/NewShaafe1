!(function () {
    'use strict';

    function CartWaitingRoomController($scope, $rootScope, $state, $stateParams, $timeout, $filter, $sce, appConstant, AdminService, Service, UtilityService, UtilityFactory, SocketService) {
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

        $scope.prortc = SocketService.prortc();

        /* sidebar chat start */

        if (angular.element(window).width() < 1400) {
            angular.element("#patientWaitingRoom").removeClass('open-doctorchat-sidebar');
        }



        /* sidebar chat end */

        if (isNaN($stateParams.code) || isNaN($stateParams.id)) {
            $state.go('patient.appointment');
            return false;
        }

        $scope.getAppointmentDetails = function(){
            Service.httpGet('/appointment/' + $stateParams.code, {expand: 'doctor,patient'}, function (response) {
                if (response.success) {
                    $scope.meetingCode = response.data.code;
                    $scope.updateEnteredBy($stateParams.code,response.data.patient.user.id);
                    if (response.data.doctor.id) {
                        $scope.prortc.checkRoomAvailable({id: response.data.id, meetingCode: response.data.code, doctorId: response.data.doctor.id});
                    }

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }
        /**
         * update enter by when someone enter into the appointment
         */
        $scope.updateEnteredBy = function (appId, patientId) {
            console.log("patient ",patientId);
            Service.httpGet('/cart-appointment/cart-entered-by', {id: appId}, function (response) {
                if (response.success) {
                    $scope.prortc.sendNotification($rootScope.user.id, patientId, {"appointment_id":appId}, 'entered_by_nurse_or_patient');
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }



        $scope.prortc.on('check_room', function (data) {
            if (data.id == $stateParams.code)
            {
                $state.go('calling', {id: $scope.meetingCode});
            }
        });



        /*
         * doctor list
         */

        $scope.getWaitingRoomList = function () {
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            Service.httpGet('/patient/cart-waiting-room-settings', {clinic_id: $stateParams.id, no_pagination: true}, function (response) {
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

//        $scope.updateWaitingRoomTime = function(appId){
//            Service.httpPost('/patient/save-waiting-room-time', {clinic_id:$stateParams.id , no_pagination: true}, function (response) {
//                if (response.success) {
//                } 
//                
//            }, function (error) {
//                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
//            });
//        }

        $scope.download = function (data) {
            console.log(data);
            var link = document.createElement('a');
            link.href = data.file_path;
            link.download = data.original_name;
            link.dispatchEvent(new MouseEvent('click'));
        }

        $scope.checkUrgentCareExpire = function(callback){
            Service.httpGet('/cart/check-uc-expire',  {appointment_id: $stateParams.code}, function (response) {
                if (response.success) {
                        
                    callback();
                } else {
                    UtilityService.showToast('error', response.errors.message);
                    setTimeout(function() {
                        $state.go('patient.appointment');
                    }, 100);
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }


        $scope.checkUrgentCareExpire(function(){
            $scope.getAppointmentDetails();
            $scope.getWaitingRoomList();
        });



    }

    angular.module('careclixApp.Cart').controller('CartWaitingRoomController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', '$sce', 'appConstant', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory', 'SocketService', CartWaitingRoomController]);
}());