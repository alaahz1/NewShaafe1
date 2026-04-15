!(function () {
    'use strict';

    function WaitingRoomController($scope, $rootScope, $state, $stateParams, $timeout, $filter,appConstant, AdminService, Service, UtilityService, UtilityFactory,$translatePartialLoader) {
        
        $translatePartialLoader.addPart('waiting-room');
        $scope.file = [];
        $scope.wrList = [];
        $scope.currentPage = 1;
        $scope.searchUserName = '';
        $scope.vidId = '';
        $scope.loaderBrs = false;
        
        function handleFileSelect(evt){
            evt.stopPropagation();
            evt.preventDefault();
            $scope.file = evt.dataTransfer.files; // FileList object.
            if ($scope.validateFile() && !$scope.loaderBrs) {
                $scope.uploadPdf($scope.file, 'drag');
            }
        }

        function handleDragOver(evt) {
            evt.stopPropagation();
            evt.preventDefault();
            evt.dataTransfer.dropEffect = 'copy'; // Explicitly show this is a copy.
        }

        // Setup the dnd listeners.
        var dropZone = document.getElementById('drop_zone');
        dropZone.addEventListener('dragover', handleDragOver, false);
        dropZone.addEventListener('drop', handleFileSelect, false);

        /*
         * Upload Pdf
         */
        $scope.uploadPdf = function (element, isType) {
            var url = '/doctor/upload-waiting-room-file';
            if($rootScope.userRole==='clinic'){
                url = '/clinic/upload-waiting-room-file';
            }
            $scope.file = (isType === 'drag') ? element : element.files;
            if ($scope.validateFile()) {
                $scope.loaderBrs = true;
                $scope.saveButton = true;
                var name = $scope.file[0]['name'];
                var type = name.substring(name.lastIndexOf(".") + 1);
                Service.httpMultiPart(url, {file_name: $scope.file[0], file_type: type}, function (response) {
                    if (response.success) {
                        document.getElementById('list').innerHTML = '';
                        $scope.getWaitingRoomList();
                        UtilityService.showToast('success', Message.getSuccessMessage('upload_pdf'));
                    } else {
                        UtilityService.showToast('error', ((response.errors.length) ? response.errors[0]['message'] : Message.getErrorMessage('api_error')));
                    }
                    $scope.loaderBrs = false;
                    $scope.saveButton = false;
                }, function (error) {
                    $scope.loaderBrs = false;
                    $scope.saveButton = false; 
                      UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        };

        $scope.validateFile = function () {
            
            var types = ['application/pdf','application/x-unknown', 'video/mp4','video/avi', 'video/x-msvideo', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'audio/mpeg', 'audio/mp3'];
            var type = $scope.file[0]['type'];
            if (types.indexOf(type) === -1) {
                //if ($scope.file[0]['type'] !== 'application/pdf') {
                $scope.file = [];
                UtilityService.showToast('error', Message.getErrorMessage('waiting_upload_files'));
                return false;
            }
           // document.getElementById('list').innerHTML = $scope.file[0]['name'];
            return true;
        };

        /*
         * doctor list
         */
        $scope.getWaitingRoomList = function (page) {
            var url = '/doctor/waiting-room-settings';
            if($rootScope.userRole==='clinic'){
                url = '/clinic/waiting-room-settings';
            }
            $scope.listLoader = true;
            $scope.noRecordFound = false;
            $scope.currentPage = (!page) ? $scope.currentPage : page;
            $scope.selectedPageSize = ($scope.selectedPageSize) ? $scope.selectedPageSize : 10;
            Service.httpGet(url, {page: $scope.currentPage, page_size: $scope.selectedPageSize, search: $scope.searchUserName, clinic_id: $scope.clinic_id}, function (response) {
                if (response.success) {
                    $scope.wrList = response.data.items;
                    $scope.noRecordFound = (response.data.items.length) ? false : true;
                    $scope.pagination = UtilityService.pagination(response.data._meta);
                    $scope.selectedPageSize = $scope.pagination.numPerPage;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.listLoader = false;
            }, function (error) {
                $scope.listLoader = false;
                  UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };


        /*
         * Delete file
         */
        $scope.deleteWaitingRoomFile = function (index, id) {
            var url = '/doctor/delete-waiting-room-file';
            if($rootScope.userRole==='clinic'){
                url = '/clinic/delete-waiting-room-file';
            }
            Service.bootboxConfirm('waiting_file_delete', function (response) {
                if (response) {
                    Service.httpDelete(url, id, function (response) {
                        if (response.success) {
                            $scope.getWaitingRoomList($scope.currentPage);
                            UtilityService.showToast('success', Message.getSuccessMessage('waiting_file_delete'));
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }, function (error) {
                         UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    });
                }

            });
        };

        /*
         * Upload Pdf
         */
        $scope.saveEmbedUrl = function () {
            if(!$scope.embed_url) {
                UtilityService.showToast('error',Message.getErrorMessage('please_enter_url'));
                return false ;
            }
          //  if ($scope.urlForm.$valid) {
          
           var route = '/doctor/save-embed-url';
            if($rootScope.userRole==='clinic'){
                route = '/clinic/save-embed-url';
            }
                
            if ($scope.validateUrl()) {
                $scope.loader = true;
                $scope.saveButton = true;
                var url = $scope.embed_url;
                Service.httpPost(route, {url: url}, function (response) {
                    if (response.success) {
                        $scope.embed_url = '';
                        $scope.urlForm.$setPristine();
                        $scope.urlForm.$setUntouched();
                         $scope.getWaitingRoomList();
                        UtilityService.showToast('success', Message.getSuccessMessage('url_save'));
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.loader = false;
                    $scope.saveButton = false;
                }, function (error) {
                    $scope.loader = false;
                    $scope.saveButton = false;
                    UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                });
            }
        //  }
        };

        $scope.validateUrl = function () {    
            var url = $scope.embed_url;
            var egex = /^(?:https?:\/\/)?(?:m\.|www\.)?(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=))((\w|-){11})(?:\S+)?$/;
          //  if (!url || url.indexOf('?v=') === -1) {
//          if(!url){
//              return false ;
//          }
            if(!url.match(egex)){
                UtilityService.showToast('error', Message.getErrorMessage('invalid_embed_url'));
                return false;
            }
            return true;
        };
        
        $scope.showYoutubeVideo = function (vidId) {
             
            $scope.showYoutubePlayer = true;  
            $scope.vidId = 'https://www.youtube.com/embed/'+vidId+'?autoplay=1';
            $('#showYoutubeVideoIframe').attr('src',$scope.vidId);
            $('#myModalLabel').text('Youtube Video');
            $scope.showAudioPlayer = false;  
            $('#showYoutubeVideo').click();
        };
         $scope.stopVideo = function () {
            $('#showYoutubeVideoIframe').attr('src','');
            $('#showAudios').attr('src','');
            $('#showVedios').attr('src','');
            $scope.showAudioPlayer = false;
            $scope.showYoutubePlayer = false;
            $scope.showVedioPlayer = false;
         };
         
         $scope.showAudio = function (file) {
            $scope.showAudioPlayer = true;  
            $('#showAudios').attr('src',file);
            $('#myModalLabel').text('Playing Audio');
            $('#showYoutubeVideo').click();
         };
         
         $scope.showNormalVedio = function (file) {
            console.log(file);
            $scope.showVedioPlayer = true;  
            $('#showVedios').attr('src',file);
            $('#myModalLabel').text('Playing Video');
            $('#showYoutubeVideo').click();
         };
        
        if ($state.current.name === 'doctor.waitingRoom' || $state.current.name === 'clinic.waitingRoom') {  
            $scope.getWaitingRoomList();
            $rootScope.me();
        }
        
        $scope.download = function (data) {  
            var link = document.createElement('a');
            link.download = data.original_name;
            link.href = data.file_path;
            link.dispatchEvent(new MouseEvent('click'));
        }
        
        
        
    }
    angular.module('careclixApp.Doctor').controller('WaitingRoomController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter','appConstant', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory', '$translatePartialLoader', WaitingRoomController]);
}());