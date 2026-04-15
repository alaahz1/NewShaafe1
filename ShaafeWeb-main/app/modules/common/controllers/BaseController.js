!(function () {
    'user strict';

    angular.module('careclixApp').controller('BaseController', ['$scope', '$location', '$rootScope', '$window', '$state', '$filter', '$timeout', '$stateParams', '$sce', 'UtilityService', 'UtilityFactory', 'SocketService', 'Service', 'appConstant', 'Idle', 'ChatService', '$translate', '$ngBootbox',
        function baseController($scope, $location, $rootScope, $window, $state, $filter, $timeout, $stateParams, $sce, UtilityService, UtilityFactory, SocketService, Service, appConstant, Idle, ChatService, $translate, $ngBootbox) {

            $rootScope.hostDomain = $location.host();
            /**
             * check code variable in query string 
             */
             var queryStringCode = $location.search().code;
             if(queryStringCode && queryStringCode!=''){
                window.location = 'omronapp://'+queryStringCode;
             }

             


            $scope.languageList = UtilityFactory.siteLanguages();

            $rootScope.state = $state.current.name;
            $scope.CurrentDate = new Date();
            $rootScope.user = UtilityService.getLocalStorage('userInfo');
            //console.log('$rootScope.user', $rootScope.user);

            $rootScope.baseUrl = appConstant.apiUrl;
            $rootScope.sortBy = 'first_name';
            $rootScope.userRole = UtilityService.getUserRole();
            $scope.generateID = generateID;
            $scope.initiator = false;
            $scope.currentPage = 1;
            $scope.myId;
            $scope.enableAppointments = [];
            $scope.dashboardNotification = [];
            $scope.notificationCount = 0;

            $rootScope.currentYear = moment().format('YYYY');
            // $scope.webrtc;
            $scope.prortc;
            $scope.checkInterval = null;
            // $rootScope.is_stripe = '';

            /**
             * @var cartListpage , cartTotalPage ,loadingCart,slectedCart,slectedCart 
             * use to get patient list
             */

            $scope.cartListpage = 1;
            $scope.cartTotalPage = 0;
            $scope.loadingCart = false;
            $scope.slectedCart = [];
            $scope.selectedCart = {};
            $scope.showCartError = false;
            
            $rootScope.clinicBookingPermissionObj = {'normal':1,'urgentcare':1,'both':1};

            /**
             * @descH funtion will use to get which type of an appoint booking selected by patient 
             * @return redirect to listing according to type 
             */
            $scope.bookTypeAppointment = function () {
                $("input[name='bookingType']:checked").each(function () {
                    if ($(this).attr('value') == 'cartbooking') {
                        if ($scope.selectedCart.selected !== undefined) {
                            $scope.bookNewAppointment($scope.selectedCart.selected.id);
                        } else {
                            $scope.showCartError = true;
                            return false;
                        }
                    } else {
                        $state.go('patient.doctorListing');
                    }
                    setTimeout(function () {
                        angular.element('#patientAppointmentWithModal').modal('hide');
                        angular.element('body').removeClass('modal-open');
                        angular.element('body').css('padding-right', '0px');
                        angular.element('.modal-backdrop').remove();
                    }, 500);
                });

            },
                    /* 
                     * logos condition according to clinic 
                     */
                    $rootScope.$on('$stateChangeSuccess',
                            function (event, toState, toParams, fromState, fromParams) {
                                $state.current = toState;
                                $rootScope.state = $state.current.name;
                                //console.log($state.current.name);
                            }
                    );        

            $rootScope.logo = 'logo.png';
            $rootScope.source = $location.search().source;
            $rootScope.headTitle = 'TITLE';
            if($rootScope.hostDomain == 'anywhere.doctortouch.com'){
                $rootScope.source = 'doctortouch';                
            }

            if($rootScope.hostDomain == 'members.idahc.com'){
                $rootScope.source = 'IDA';                
            }

            $rootScope.appleTouchIcon = 'assets/images/apple-touch-icon.png';
            $rootScope.favicon32 = 'assets/images/favicon-32x32.png';
            $rootScope.favicon16 = 'assets/images/favicon-16x16.png';
            $rootScope.manifest = 'assets/images/manifest.json';
            $rootScope.safariPinnedtab = 'assets/images/safari-pinned-tab.svg';

            if($rootScope.source != '' && $rootScope.source != undefined){
                $rootScope.headTitle = "TITLE_"+$rootScope.source.toUpperCase();
                $rootScope.appleTouchIcon = 'assets/images/'+$rootScope.source+'/apple-touch-icon.png';
                $rootScope.favicon32 = 'assets/images/'+$rootScope.source+'/favicon-32x32.png';
                $rootScope.favicon16 = 'assets/images/'+$rootScope.source+'/favicon-16x16.png';
                $rootScope.manifest = 'assets/images/'+$rootScope.source+'/manifest.json';
                $rootScope.safariPinnedtab = 'assets/images/'+$rootScope.source+'/safari-pinned-tab.svg';

                $rootScope.logo = $rootScope.source + '.png';
                $rootScope.logoCustom = $rootScope.source + '-login.png';
            }

            /* Resize whiteboard function*/
            $scope.toggleLeftMenu = function () {
                setTimeout(function () {
                    angular.element(window).resize(function () {
                        var chkwidth = $('#webrtcPage #leftSection').width();
                        // canvas.setWidth(chkwidth);
                    }).resize();
                }, 500);
            },
                    /* End Resize whiteboard function*/

                    /*support box */
                    $scope.openSupportbox = function () {
                        angular.element("#supportCardboard").toggleClass('active');
                        angular.element("#supportMessageList").mCustomScrollbar("update");
                        $timeout(function () {
                            angular.element("#supportMessageList").mCustomScrollbar("scrollTo", "bottom");
                        }, 500);
                        if (angular.element('#messageCardboard').hasClass('minimize')) {
                            angular.element('#messageCardboard').addClass('active');
                        } else {
                            angular.element('#messageCardboard').removeClass('active');
                        }
                        if (angular.element(window).width() < 767) {
                            angular.element(window).resize(function () {
                                var checkHeight = angular.element('#supportCardboard .panel-heading').outerHeight(true) + angular.element('#supportCardboard .sendmsg').outerHeight(true);
                                var window_height = angular.element(window).height();
                                angular.element("#supportCardboard #supportMessageList").css('height', window_height - checkHeight);
                            }).resize();
                        }
                    };
            $scope.closeSupportBox = function () {
                angular.element("#supportCardboard").removeClass('active');
            };


            /*mobile ipad patient list*/
            $scope.openPatientList = function () {
                angular.element("#DoctorTodaySchedule").addClass('open-patientlist-sidebar');
            };
            /* on mobile device*/
            $scope.closeNav = function () {
                angular.element("body").removeClass('open-left-menu');
            };
            $scope.openTranslator = function () {
                angular.element("#google_translate_element").toggle('fast');
            };
            /*mobile ipad patient list end*/




            /*   
             * Auto logout after sitting idle for some time (10 minutes has been set)
             */

            $scope.events = [];

            $scope.$on('IdleStart', function () {
                // the user appears to have gone idle
                //console.log('idle');
            });

            $scope.$on('IdleWarn', function (e, countdown) {
                // follows after the IdleStart event, but includes a countdown until the user is considered timed out
                // the countdown arg is the number of seconds remaining until then.
                // you can change the title or display a warning dialog from here.
                // you can let them resume their session by calling Idle.watch()
                //console.log('warn');
                //console.log(countdown);
            });

            $scope.$on('IdleTimeout', function () {
                // the user has timed out (meaning idleDuration + timeout has passed without any activity)
                // this is where you'd log them
                if ($rootScope.state != 'calling') {
                    $scope.logout();
                    UtilityService.showToast('error', 'Your session has expired');
                }
            });

            $scope.$on('IdleEnd', function () {
                //console.log('comeback');
                // the user has come back from AFK and is doing stuff. if you are warning them, you can use this to hide the dialog
            });

            $scope.$on('Keepalive', function () {
                // do something to keep the user's session alive
            });



            /***************** End ***************************/

            $scope.activeTab = function (tab) {
                return  UtilityService.activeTab(tab);
            };
            $scope.myId = $scope.generateID();
            var options = {
                // roomId: 'careclix',
                userName: $rootScope.user.username,
                initiator: $scope.initiator,
                userId: $scope.myId,
                socketUrl: appConstant.socketUrl,
                user: $rootScope.user
            }
            // $scope.webrtc= new CodiantWebrtc(options);

            SocketService.connect(appConstant.socketUrl, '');
            $scope.prortc = SocketService.prortc();
            //console.log($scope.prortc);


            $scope.prortc.on('chatMessage', function (data) {
            });
            $scope.prortc.on('setName', function (data) {
                setRemoteUserName(data);
            });

            $scope.prortc.on('startCall', function (data) {
                //alert('start call');
            });

            //dashboard notification start

            $scope.prortc.on('add_doctor', function (data) {
                if (data.to == $rootScope.user.id)
                {
                    $scope.notificationCount++;
                    $scope.$digest();
                }
                //console.log(data);
            });


            $scope.prortc.on('add_patient', function (data) {
                //console.log(data);
                if (data.to == $rootScope.user.id)
                {
                    $scope.notificationCount++;
                    $scope.$digest();
                }
            });


            $scope.prortc.on('book_appointment', function (data) {
                //console.log(data);
                if (data.to == $rootScope.user.id)
                {
                    $scope.notificationCount++;
                    $scope.$digest();
                    $scope.notificationSound();
                    //console.log("count" + $scope.notificationCount);
                    $scope.$broadcast('bookappointment');
                }

                if ($rootScope.user.user_role === 'nurse') {
                    $scope.$broadcast('bookappointment',data);
                }

            });


            $scope.prortc.on('cart_book_appointment', function (data) {
                if (($rootScope.user.user_role == 'doctor' && $scope.setOnline) || ($rootScope.user.user_role == 'scheduler' || $rootScope.user.user_role == 'clinic_admin' || $rootScope.user.user_role == 'clinic')) {
                    try {
                        var clinic, sechedule, doctorClinic;

                        var doctor_clinic = $rootScope.user.doctor_clinics;
                        if ($rootScope.user.user_role == 'scheduler' || $rootScope.user.user_role == 'clinic_admin') {
                            var sechedular_clinic = $scope.schedulerClinicsListBase;
                            var sechedule = sechedular_clinic.find(function (obj) {
                                return obj.id == data.data.clinic_id;
                            });
                        }
                        if ($rootScope.user.user_role == 'doctor') {
                            var doctorClinic = doctor_clinic.find(function (obj) {
                                return obj.id == data.data.clinic_id;
                            });

                            if (data.data.cart_id) {
                                Service.httpGet('/cart/check-doctor-in-cart', {cart_id: data.data.cart_id}, function (response) {
                                    if (response.success) {
                                        if (!response.data) {
                                            doctorClinic = '';
                                        }
                                    } else {
                                        doctorClinic = '';
                                    }
                                }, function (error) {

                                });
                            }
                        }
                        if ($rootScope.user.user_role === 'clinic') {
                            var clinic = '';
                            if (data.data.clinic_id === $rootScope.user.clinics[0].id) {
                                clinic = $rootScope.user.clinics[0].id;
                            }
                        }
                        $timeout(function () {
                            if (doctorClinic || clinic || sechedule) {
                                console.log("broadcast");
                                $scope.$digest();
                                $scope.$broadcast('bookappointment');
                                $rootScope.$emit('reset-cart-header', '');
                                $timeout(function () {
                                    if(parseInt($rootScope.totalCartAppointmentCount) < 10){
                                        $rootScope.totalCartAppointmentCount++;
                                    }
                                }, 500);
                            }
                        }, 8000);

                    } catch (err) {
                        console.log("error", err);
                    }
                }else if($rootScope.user.user_role == 'nurse'){
                    $scope.$broadcast('cart_book_appointment',data);
                }
            });

            $scope.prortc.on('cancel_appointment', function (data) {
                if (data.to == $rootScope.user.id)
                {
                    $scope.notificationCount++;
                    $scope.$digest();
                    $scope.$broadcast('bookappointment');
                    if ($rootScope.userRole === 'patient') {
                        $scope.$broadcast('acceptappointment');
                    }
                }

                if ($rootScope.user.user_role === 'nurse') {
                    $scope.$broadcast('cancel_appointment',data);
                }


            });
            $scope.prortc.on('reschedule_appointment', function (data) {
                if (data.to == $rootScope.user.id)
                {

                    $scope.notificationCount++;
                    $scope.$digest();
                    $scope.$broadcast('bookappointment');
                }
                if ($rootScope.userRole === 'nurse') {
                    $scope.$broadcast('bookappointment',data);
                }
                
            });
            $scope.prortc.on('accept_appointment', function (data) {
                // console.log(data);
                $scope.$digest();
                if (data.to == $rootScope.user.id)
                {
                    $scope.notificationCount++;
                    $scope.$broadcast('acceptappointment');
                }

                if ($rootScope.userRole === 'nurse') {
                    $scope.$broadcast('acceptappointment',data);
                }

            });
            $scope.prortc.on('add_rating_review', function (data) {
                //console.log(data);
                if (data.to == $rootScope.user.id)
                {
                    $scope.notificationCount++;
                    $scope.$digest();
                }
            });
            $scope.prortc.on('delete_doctor_schedule', function (data) {
                //console.log(data);
                if (data.to == $rootScope.user.id)
                {
                    $scope.notificationCount++;
                    $scope.$digest();
                }
            });
            $scope.prortc.on('enter_appointment', function (data) {
                //console.log(data);
                if (data.to == $rootScope.user.id)
                {
                    $scope.notificationCount++;
                    $scope.$digest();
                }
            });

            //dashboard notification end
            $scope.prortc.on('enableAdmitButon', function (data) {

                if ($rootScope.user.doctors && data.to == $rootScope.user.doctors[0].id)
                {
                    $scope.notificationSound();
                    //console.log(data.appId);
                    $scope.enableAppointments.push(data.appId);
                    $("#admit_btn_" + data.appId).removeClass('link-disable');
                }
            });

            $scope.prortc.on('start_call', function (data) {
                if ($stateParams.code && $stateParams.code == data.appId)
                {
                    $state.go('calling', {id: data.code});
                }
            });

            $scope.prortc.on('joinRoom', function (data) {
                //console.log(data);
            });


            $scope.prortc.on('media_device_error', function (message) {
                Service.bootboxAlert('media_device_error');
            });


            $scope.prortc.on('checkRoom', function (data) {

                //console.log('checkRoom base_controller', data);
                data.forEach(function (value, index) {
                    $("#admit_btn_" + value).removeClass('link-disable');
                });
            });

            $scope.prortc.on('doctor_online', function (data) {

                //console.log('doctor_online', data);

            });
            
            $scope.prortc.on('entered_by_nurse_or_patient', function (data) {
                $scope.$digest();                
                // console.log("data user",$rootScope.user.id);
                // console.log("data ",data);
                if (data.to == $rootScope.user.id)
                {
                    $scope.$broadcast('acceptappointment');
                }

                if ($rootScope.userRole === 'nurse') {
                    $scope.$broadcast('acceptappointment',data);
                }

            });

            $scope.showPagination = UtilityFactory.showPagination();
            $timeout(function () {
                angular.element('.selectpicker').selectpicker();
                angular.element('.selectpicker').selectpicker('refresh');
            }, 1000);
            /* User logout */
            $rootScope.logout = function (data) {
                if (UtilityService.checkUserLogin()) {
                    $scope.logOutBtn = true;
                    // @var clinicUrl use for redirect user to url which is associate with user
                    var clinicUrl = UtilityService.getLocalStorage('clinicUrl');
                    Service.httpGet('/login/logout', {}, function (response) {
                        if (response.success) {

                            angular.element("body").removeClass("open-left-menu");
                            var userRole = UtilityService.getLocalStorage('userInfo');
                            UtilityService.removeLocalStorage('userInfo');
                            UtilityService.removeLocalStorage('appointmentTempData');
                            UtilityService.removeLocalStorage('clinicUrl');
                            if (clinicUrl.search('source')) {
                                $window.location.href = clinicUrl;
                            } else {
                                if (userRole.user_role === 'admin') {
                                    $state.go('auth.adminLogin');
                                } else if (userRole.user_role === 'clinic') {
                                    $state.go('root');
                                } else if (userRole.user_role === 'doctor') {
                                    $state.go('root');
                                } else {
                                    $state.go('root');
                                }
                            }
                            $scope.notificationCount = 0;
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                        $scope.privilegeLoader = false;
                        $scope.logOutBtn = false;
                    }, function (error) {
                        $scope.logOutBtn = false;
                        $scope.privilegeLoader = false;
                        //UtilityService.showToast('error', error);
                    });

                } else {
                    $location.path("/admin");
                }
            };

            /*
             * Get dahsboard notifications 
             */
            $scope.getDashboardNotification = function (page) {
                $scope.listLoader = true;
                $scope.noRecordFound = false;
                $scope.currentPage = (!page) ? $scope.currentPage : page;
                $scope.selectedPageSize = ($scope.selectedPageSize) ? $scope.selectedPageSize : 10;
                Service.httpGet('/notification', {page: $scope.currentPage, page_size: $scope.selectedPageSize, user_id: $rootScope.user.id, timezone: UtilityService.currentTimezone()}, function (response) {
                    if (response.success) {
                        $scope.pagination = UtilityService.pagination(response.data._meta);
                        // $scope.notificationCount = $scope.pagination.totalItems;
                        $scope.dashboardNotification = response.data.items;
                        $scope.noRecordFound = ($scope.dashboardNotification.length) ? false : true;
                    }
                    $scope.listLoader = false;
                }, function (error) {
                    $scope.listLoader = false;
                });
            };
            /*
             * Get all uread notifications count
             */
            $scope.ureadNotifications = function () {
                Service.httpGet('/notification/all-unread-notifications', {user_id: $rootScope.user.id}, function (response) {
                    if (response.success) {
                        if (response.data > 0) {
                            $scope.notificationCount = response.data;
                            $scope.newNotification = response.data;
                            //console.log($scope.notificationCount);
                        } else {
                            $scope.notificationCount = 0;
                            $scope.newNotification = 0;
                        }
                    }
                }, function (error) {
                    // UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                });
            };
            if ($rootScope.user.id) {
                $scope.getDashboardNotification();
                $scope.ureadNotifications();
            }
            /*
             * Change notification status
             */
            $scope.changeNotificationStatus = function () {
                $scope.notificationCount = '';
                Service.httpGet('/notification/change-notification-status', {user_id: $rootScope.user.id}, function (response) {
                    if (response.success) {
                        $scope.notificationCount = 0;
//                        angular.element('.unread-count-span').addClass('count');
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                });
            };

            /*
             * Delete notification
             */
            $scope.deleteNotification = function (index, id) {
                Service.bootboxConfirm('notification_delete', function (response) {
                    if (response) {
                        Service.httpDelete('/notification', id, function (response) {
                            if (response.success) {
                                $scope.getDashboardNotification($scope.currentPage);
                                UtilityService.showToast('success', Message.getSuccessMessage('deleted_notification'));
                            } else {
                                UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                            }
                        }, function (error) {
                            UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                        });
                    }
                });
            };


            function generateID() {
                var s4 = function () {
                    return Math.floor(Math.random() * 0x10000).toString(16);
                }
                return s4() + s4() + "-" + s4() + "-" + s4() + "-" + s4() + "-" + s4() + s4() + s4();
            }

            $scope.dateFormate = function (date) {
                if (date) {
                    //$scope.date = moment(date).format('DD-MM-YYYY');
                    $scope.date = moment(date).format('MM/DD/YYYY');
                } else {
                    $scope.date = '-';
                }
                return $scope.date;
            };

            $scope.openCalendar = function (index) {
                $scope.opend[index] = true;
            };

            $scope.open1 = function () {
                $scope.popup1.opened = true;
            };
            $scope.open2 = function () {
                $scope.popup2.opened = true;
            };



            $scope.formats = ['dd-MMMM-yyyy', 'dd-MMMM-yyyy', 'yyyy/MM/dd', 'dd.MM.yyyy', 'MM/dd/yyyy', 'shortDate'];
            $scope.format = $scope.formats[4];

            $scope.popup1 = {
                opened: false
            };
            $scope.popup2 = {
                opened: false
            };
            $scope.dateOptions = {
                changeYear: true,
                changeMonth: true,
                yearRange: '1900:-0',
                dateFormat: "dd-mm-yy",
                minDate: new Date(),
                maxDate: 'today',
                showWeeks: false
            };
            $scope.dobDateOptions = {
                changeYear: true,
                changeMonth: true,
                yearRange: '1900:-0',
                //dateFormat: "dd-mm-yy",
                maxDate: new Date(),
                showWeeks: false,
                //minDate: new Date('2000-01-01')
                //initDate : moment('2000/01/01')
                //initDate : new Date('2000/01/01')
            };

            $scope.pageNotFound = function () {
                $state.go('admin.pageNotFound');
            };

            $scope.$watch(function () {
                return UtilityService.getLocalStorage('userInfo');
            },
                    function (newVal, oldVal) {
                        $rootScope.user = UtilityService.getLocalStorage('userInfo');
                        if ($rootScope.user) {
                            $rootScope.me();
                        }
                    });

            $scope.$watch(function () {
                return UtilityService.getUserRole();
            },
                    function (newVal, oldVal) {
                        $rootScope.userRole = UtilityService.getUserRole();
                    });
            $scope.$watch(function () {
                return $state.current.name;
            },
                    function (newVal, oldVal) {
                        $rootScope.state = $state.current.name;
                    });

            $scope.config = {
                autoHideScrollbar: true,
                theme: 'light',
                advanced: {
                    updateOnContentResize: true
                },
                setHeight: 500,
                scrollInertia: 0
            };

            $rootScope.me = function () {
                Service.httpGet('/account/me', {}, function (response) {
                    if (response.success) {
                        $rootScope.myProfileDetail = response.data;
                        if ($rootScope.myProfileDetail.user_role == 'clinic_admin' || $rootScope.myProfileDetail.user_role == 'clinic') {
                            $rootScope.user.clinics[0].logo = $rootScope.myProfileDetail.clinics[0].logo;
                        }
                        $scope.setStatus(response.data);
                    }
                }, function (error) {
                });
            };


            $scope.showPrivilegeDetail = function (type, clinic_id) {

                $scope.errorEmr = false;
                $scope.e_prescribeErr = false;
                $scope.privilegeUrl = $sce.trustAsResourceUrl('_');
                if (type == 'CC_Home') {
                    $('#title').text("CC Home");
                    var url = 'https://home.careclix.com/en/user/login';
                    $scope.privilegeUrl = $sce.trustAsResourceUrl(url);

                }


                /*if (type == 'EMR') {
                 $('#title').text("EMR");
                 Service.httpPost('/clinic/get-emr-link', {'clinicId': clinic_id}, function (response) {
                 if (response.success == true) {
                 var url = response.data;
                 $scope.privilegeUrl = $sce.trustAsResourceUrl(url);
                 
                 } else {
                 $scope.errorEmr = true;
                 }
                 }, function (error) {
                 $scope.errorEmr = true;
                 });
                 }
                 
                 if (type == 'E-Prescribe') {                  
                 $('#title').text("e-Prescribe");
                 Service.httpPost('/clinic/get-e-priscribe-link', {'clinicId': clinic_id}, function (response) {
                 if (response.success == true) {
                 var url = response.data;
                 $scope.privilegeUrl = $sce.trustAsResourceUrl(url);
                 
                 } else {
                 $scope.e_prescribeErr = true;
                 }
                 }, function (error) {
                 $scope.e_prescribeErr = true;
                 });
                 }*/


                $('#iframModal').modal('show');
            }

            $scope.showRXNewWindow = function (patient_id, callback) {
                var width = window.innerWidth * 0.66;
                var height = width * window.innerHeight / window.innerWidth;
                if (patient_id) {

                    Service.httpGet('/doctor/get-new-rx-url', {'patient_id': patient_id}, function (response) {
                        if (response.success == true) {
                            var url = response.data;
                            if (callback != undefined) {
                                callback();
                            }
                            window.open(url, 'newwindow', 'width=' + width + ', height=' + height + ', top=' + ((window.innerHeight - height) / 2) + ', left=' + ((window.innerWidth - width) / 2));
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('rx_url_not_found'));
                            $scope.errorEmr = true;
                        }

                    }, function (error) {
                        UtilityService.showToast('error', Message.getErrorMessage('rx_url_not_found'));
                        $scope.errorEmr = true;
                    });
                }

            }


            $scope.showPrivilegeDetailNewWindow = function (type, param_id) {
                var width = window.innerWidth * 0.66;
                var height = width * window.innerHeight / window.innerWidth;

                $scope.errorEmr = false;
                $scope.e_prescribeErr = false;



                if (type == 'EMR') {
                    $('#title').text("EMR");
                    Service.httpPost('/clinic/get-emr-link', {'clinicId': param_id}, function (response) {
                        if (response.success == true) {
                            var url = response.data;

                            window.open(url, 'newwindow', 'width=' + width + ', height=' + height + ', top=' + ((window.innerHeight - height) / 2) + ', left=' + ((window.innerWidth - width) / 2));
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('emr_not_found'));
                            $scope.errorEmr = true;
                        }
                    }, function (error) {
                        UtilityService.showToast('error', Message.getErrorMessage('emr_not_found'));
                        $scope.errorEmr = true;
                    });
                }

                if (type == 'E-Prescribe') {
                    $('#title').text("e-Prescribe");
                    Service.httpPost('/clinic/get-e-priscribe-link', {'clinicId': param_id}, function (response) {
                        if (response.success == true) {
                            var url = response.data;
                            window.open(url, 'newwindow', 'width=' + width + ', height=' + height + ', top=' + ((window.innerHeight - height) / 2) + ', left=' + ((window.innerWidth - width) / 2));
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('e_prescribe_not_found'));
                            $scope.e_prescribeErr = true;
                        }
                    }, function (error) {
                        UtilityService.showToast('error', Message.getErrorMessage('e_prescribe_not_found'));
                        $scope.e_prescribeErr = true;
                    });
                }


                if (type == 'EMR-WEBRTC') {
                    $('#title').text("EMR");
                    Service.httpGet('/appointment/get-patient-appoint-enc-details', {appointment_id: param_id}, function (response) {
                        if (response.success) {
                            var url = response.data;
                            window.open(url, 'newwindow', 'width=' + width + ', height=' + height + ', top=' + ((window.innerHeight - height) / 2) + ', left=' + ((window.innerWidth - width) / 2));

                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('encounter_not_found'));
                        }
                    }, function (error) {
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    });

                }




            }

            $scope.setOnlineStatus = function (type) {
                var status = 0;
                if (type) {
                    status = 1;
                }
                Service.httpPost('/doctor/update-online-status', {'status': status}, function (response) {
                    if (response.success == true) {
                        $scope.prortc.sendNotification($rootScope.user.id, '', {"status": status}, 'doctor_online');
                        if (status == 1) {
                            UtilityService.showToast('success', Message.getSuccessMessage('update_online_status'));
                        } else {
                            UtilityService.showToast('success', Message.getSuccessMessage('update_offline_status'));
                        }
                    }
                }, function (error) {

                });
            }

            $scope.setStatus = function (data) {
                //console.log("doctor");
                if (data.user_role == "doctor") {
                    var doctorDtl = data.doctors;
                    if (doctorDtl[0].is_online == 1) {
                        $scope.setOnline = true;
                    } else {
                        $scope.setOnline = false;
                    }
                }
            } 

            /**
             * Get Doctor's clinic e priscribe
             */
            $scope.getDoctorCLinicEPriscribe = function (doctor_id) {
                Service.httpPost('/doctor/get-doctor-clinic-e-priscribe', {'doctorId': doctor_id}, function (response) {
                    if (response.success == true) {
                        $scope.cLinicEPriscribeList = response.data;

                    } else {
                        $scope.cLinicEPriscribeList = [];
                    }
                }, function (error) {

                });
            }

            if ($rootScope.user.user_role === "doctor") {
                $scope.getDoctorCLinicEPriscribe($rootScope.user.doctors[0].id)
            }

            $rootScope.$on("CallGetDoctorCLinicEPriscribe", function () {
                if ($scope.cLinicEPriscribeList == undefined) {
                    $scope.getDoctorCLinicEPriscribe($rootScope.user.doctors[0].id)
                }
            });

            /**
             * Get Doctor's clinic e priscribe
             */
            $scope.getDoctorToolsClinic = function (doctor_id) {
                Service.httpGet('/doctor-tools/get-doctor-tools-clinic', {'doctorId': doctor_id}, function (response) {
                    if (response.success == true) {
                        $scope.doctorToolsClinic = response.data;
                        if (screen.width < 1200) {
                            $timeout(function () {
                                angular.element('#doctortoolMenu li.dropdown .submenu').on('click', function (event) {
                                    event.preventDefault();
                                    event.stopPropagation();
                                    angular.element('#doctortoolMenu li.dropdown').removeClass('open');
                                    angular.element("#commonmenu #doctortoolMainLink").addClass('open');
                                    angular.element(this).parent().toggleClass('open');
                                });
                            }, 1000);
                        }
                    } else {
                        $scope.doctorToolsClinic = [];
                    }
                }, function (error) {

                });
            }

            if ($rootScope.user.user_role === "doctor") {
                $scope.getDoctorToolsClinic($rootScope.user.doctors[0].id)
            }

            $rootScope.$on("CallGetDoctorToolsClinic", function () {
                if ($scope.doctorToolsClinic == undefined) {
                    $scope.getDoctorToolsClinic($rootScope.user.doctors[0].id)
                }
            });

            /**
             * Get Doctor's clinic cc home
             */
            $scope.getDoctorCLinicCcHome = function (doctor_id) {
                Service.httpPost('/doctor/get-doctor-clinic-cc-home', {'doctorId': doctor_id}, function (response) {
                    if (response.success == true) {
                        $scope.cLinicCcHomeList = response.data;

                    } else {
                        $scope.cLinicCcHomeList = [];
                    }
                }, function (error) {

                });
            }

            if ($rootScope.user.user_role === "doctor") {
                $scope.getDoctorCLinicCcHome($rootScope.user.doctors[0].id)
            }

            $rootScope.$on("CallGetDoctorCLinicCcHome", function () {
                if ($scope.cLinicEPriscribeList == undefined) {
                    $scope.getDoctorCLinicCcHome($rootScope.user.doctors[0].id)
                }
            });

            /**
             * @descA $scope.chat - this variable is used to hold socket connection for chat module
             */
            $scope.chat = ChatService.connect(appConstant.socketUrl);
            /**
             * @var 
             */
            $scope.chatUnreadRooms = {};
            /**
             * @var 
             */
            $scope.schedulerClinicsListBase = [];
            $scope.clinicDetailSidebar = {};

            /**
             * @descA this event recieve chat request and call
             */
            $scope.chat.on('receive:request:on:base', function (data) {
                $scope.$broadcast(data.callbackEvent, data.params);

                switch (true) {
                    case ((data.callbackEvent === 'receive:message' ||
                            data.callbackEvent === 'receive:added-doctor' ||
                            data.callbackEvent === 'receive:update-room-name-and-icon') &&
                            $rootScope.state !== 'patient.message' &&
                            $rootScope.state !== 'clinic.message' &&
                            $rootScope.state !== 'doctor.message' &&
                            $rootScope.state !== 'patient.home' &&
                            $rootScope.state !== 'patient.doctorListing') :
                        $rootScope.incrementUnreadStatusCount(data.params.message.room_id);
                        break;
                    case ((data.callbackEvent === 'receive:chat-request' ||
                            data.callbackEvent === 'receive:accept-chat-request' ||
                            data.callbackEvent === 'receive:decline-chat-request' ||
                            data.callbackEvent === 'receive:rechat-request') &&
                            $rootScope.state !== 'patient.message' &&
                            $rootScope.state !== 'clinic.message' &&
                            $rootScope.state !== 'doctor.message') :
                        var room = data.params;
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
                                if (data.callbackEvent != 'receive:chat-request') {
                                    forMe = (doctorUserId == myUserId) || false;
                                }
                            } else if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') {
                                var clinicList = $scope.schedulerClinicsListBase || [];
                                forMe = clinicList.find(function (clinic) {
                                    return clinic.id == clinicId
                                })

                            }
                            /**
                             * if i have permision 
                             */
                            if (forMe) {
                                $rootScope.incrementUnreadStatusCount(roomId);
                            }
                        } catch (err) {
                            console.table(err)
                        }
                        break;


                }

            });

            $rootScope.setZeroUnreadStatusCount = function (roomId) {
                $scope.chatUnreadRooms['room_' + roomId] = 0;
                angular.element('#badge-room-' + roomId).addClass('hidden');

                var unreadCount = UtilityService.calculateUreadMsgRoomCount($scope.chatUnreadRooms);
                var showUnreadCount = (unreadCount > 0) ? unreadCount : '';
                angular.element('.unread-count-span').html(showUnreadCount);
                if (unreadCount > 0) {
                    angular.element('.unread-count-span').addClass('count');
                    angular.element('.unread-count-span').addClass(' newmsg');
                } else {
                    angular.element('.unread-count-span').removeClass('count');
                    angular.element('.unread-count-span').removeClass('newmsg');
                }
            }

            $rootScope.incrementUnreadStatusCount = function (roomId) {
                var roomCount = $scope.chatUnreadRooms['room_' + roomId] = ($scope.chatUnreadRooms['room_' + roomId]) ? $scope.chatUnreadRooms['room_' + roomId] + 1 : 1;
                angular.element('#badge-room-' + roomId).html(roomCount).removeClass('hidden');

                var unreadCount = UtilityService.calculateUreadMsgRoomCount($scope.chatUnreadRooms);
                var showUnreadCount = (unreadCount > 0) ? unreadCount : '';
                angular.element('.unread-count-span').html(showUnreadCount);
                if (unreadCount > 0) {
                    angular.element('.unread-count-span').addClass('count');
                    angular.element('.unread-count-span').addClass('newmsg');
                } else {
                    angular.element('.unread-count-span').removeClass('newmsg');
                    angular.element('.unread-count-span').removeClass('count');
                }
            }

            $rootScope.getUnreadCount = function (callback) {
                Service.httpGet('/chat-room/unread-count', {}, function (response) {
                    if (response.success == true) {
                        $scope.chatUnreadRooms = UtilityService.initializeRoomCount(response.data);
                        var unreadCount = UtilityService.calculateUreadMsgRoomCount($scope.chatUnreadRooms);
                        var showUnreadCount = (unreadCount > 0) ? unreadCount : '';
                        if (showUnreadCount != '' && parseInt(showUnreadCount) > 0) {
                            // console.log("showUnreadCount__ ", showUnreadCount)
                            angular.element('.unread-count-span').addClass('count');
                            angular.element('.unread-count-span').addClass('newmsg');
                        } else {
                            angular.element('.unread-count-span').removeClass('newmsg');
                            angular.element('.unread-count-span').removeClass('count');
                        }
                        angular.element('.unread-count-span').html(showUnreadCount);
                        // fetch clinic list fo scheduler and clinic_admin
                        $scope.fetchSchedulerClinicList();

                        if (callback) {
                            callback(response.data);
                        }

                    } else {
                        angular.element('.unread-count-span').html('');
                        angular.element('.unread-count-span').removeClass('count');
                    }
                }, function (error) {

                });
            }
            if ($rootScope.user && $rootScope.user.user_role !== "admin") {
                $rootScope.getUnreadCount();
            }

            $scope.fetchSchedulerClinicList = function () {
                $scope.schedulerClinicsListBase = [];
                $scope.clinicDetailSidebar = {};
                if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') {
                    Service.httpGet('/clinic-admin/get-scheduler-clinics', {}, function (response) {
                        if (response.success) {
                            $scope.schedulerClinicsListBase = response.data;
                            $scope.showSideClinicDetails();
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }

                    }, function (error) {
                        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                    });
                }
            }

            /**
             * @descA this function is used to show clinic details in side bar 
             */
            $scope.showSideClinicDetails = function (id) {
                if (id) {
                    angular.forEach($scope.schedulerClinicsListBase, function (clinic) {
                        if (clinic['id'] === +id) {
                            $scope.clinicDetailSidebar = clinic
                        }
                    })
                } else {
                    if ($scope.schedulerClinicsListBase.length > 0) {
                        $scope.clinicDetailSidebar = $scope.schedulerClinicsListBase[0];
                    }
                }
            }

            $rootScope.createSocketRoom = function () {
                // console.log("chat statr");
                $scope.chat.joinRoomLogin($rootScope.user.id, $rootScope.user.user_role, $rootScope.user.user_device.access_token);
                // Service.httpGet('/chat-room/list', {}, function (response) {
                //     if (response.success) {
                //         angular.forEach(response.data, function (room, index) {
                //             var join_status = (room.join_status === 'left') ? true : false;

                //             //check clinic or clinic admin or scheduer who accepted chat and another not show chat list (only accepted member show chat).
                //             if (room.is_not_accepted_by_me != undefined && room.is_not_accepted_by_me) {
                //                 join_status = true;
                //             }// please do not use else part

                //             $scope.chat.joinChatRoom(room.id, $rootScope.user.id, $rootScope.user.user_role, join_status);
                //         })
                //     }
                // }, function (error) {

                // });
            }
            if ($rootScope.user && $rootScope.user.user_role !== "admin") {
                $rootScope.createSocketRoom();
            }


            /**
             * @var this variable is used to store patient's clinic_id
             */
            $scope.patientsClinicId = '';
            /**
             * @desc this function is used to set patientsClinicId
             */
            $rootScope.findPatientClinicId = function () {
                if ($rootScope.user && $rootScope.user.user_role === "patient") {
                    $scope.patientsClinicId = $rootScope.user.patients[0].clinic_id.clinic_id;
                }
            }
            $rootScope.findPatientClinicId();

            /**
             * @desH fun() will to play sound at the time of new message and new notification
             * @returns {}
             */
            $scope.notificationSound = function () {
                // console.log("audio");
                var audio = new Audio('assets/audio/noti.mp3');
                audio.play();
            };



            /*
             * setinterval function call every 1 minute to check if start time is after 15 minute or not 
             * if yes then enter appointment button will appear for patient otherwise it will disabled 
             */
            $scope.checkAppointmentTimeBase = function (data) {
                $scope.requestEnableAppnt = [];
                clearInterval($scope.checkInterval);
                $scope.checkInterval = setInterval(function () {
                    // var dataArr = data.filter(function (data) {
                    //     var diff = Math.abs(UtilityService.convertDateToObject(data.start_time) - UtilityService.currentDateObject());
                    //     var minutes = Math.floor((diff / 1000) / 60);
                    //     return minutes >= 0 && minutes <= 15;
                    // });
                    // angular.forEach(dataArr, function (data) {
                    //     if ((data.status === 'accept' || data.status === 'entered') && data.mode != 'clinic') {
                    //         if ($scope.requestEnableAppnt.indexOf(data.id) == -1) {
                    //             if (data.mode !== 'phone') {
                    //                 UtilityService.angularElementByID('enter_button_' + data.id).removeClass('link-disable');
                    //                 UtilityService.angularElementByID('enter_button_' + data.id).text('Enter Appointment');
                    //             }
                    //         }
                    //     }
                    //     ;

                    // });
                    // This filter will check is current date time is between start date and end date 
                    var enabledArr = data.filter(function (data) {
                        if ((data.status === 'accept' || data.status === 'entered') && data.mode != 'clinic') {
                            var diff = Math.abs(UtilityService.convertDateToObject(data.start_time) - UtilityService.currentDateObject());
                            var minutes = Math.floor((diff / 1000) / 60);
                            if (UtilityService.currentDateObject() > UtilityService.convertDateToObject(data.start_time)) {
                                if (UtilityService.currentDateObjectMinusHours(2) <= UtilityService.convertDateToObject(data.end_time)) {
                                    return true;
                                } else {
                                    UtilityService.angularElementByID('enter_button_' + data.id).addClass('link-disable');
                                    return false;
                                }
                            } else {
                                if (minutes >= 0 && minutes <= 15 && UtilityService.currentDateObject() <= UtilityService.convertDateToObject(data.end_time)) {
                                    return true;
                                } else {
                                    UtilityService.angularElementByID('enter_button_' + data.id).addClass('link-disable');
                                    // UtilityService.angularElementByID('enter_button_' + data.id).text('Enter Appointment');
                                    return false;
                                }
                            }
                        }
                    });
                    angular.forEach(enabledArr, function (mydata) {
                        if (mydata.mode !== 'phone') {
                            UtilityService.angularElementByID('enter_button_' + mydata.id).removeClass('link-disable');
                            UtilityService.angularElementByID('enter_button_' + mydata.id).text($filter('translate')('ENTER_APPOINTMENT'));
                        }
                    });
                }, 5000);
            };
            /**
             * Change language 
             */
            var getLanguage = UtilityService.getCookie("language");
            console.log(getLanguage);
            if(getLanguage ==='ar'){
                angular.element('body').addClass('language-ar');
            }else{
                angular.element('body').addClass('language-' + getLanguage);
            }
            

            $scope.changeLanguage = function (langKey) {
                if ($state.current.name === 'calling') {
                    $ngBootbox.hideAll();
                    $ngBootbox.alert($filter('translate')('LANGUAGE_NOT_UPDATE'))
                            .then(function () {
                                return false;
                            });
                    return false;
                }
                $rootScope.selectedLanguage = langKey;
                $translate.use(langKey);

                if ($rootScope.user) {
                    Service.httpPost('/account/change-language', {'language': langKey}, function (response) {
                        if (response.success == false) {
//                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }

                    }, function (error) {
//                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    });
                }  
                UtilityService.setCookie('language', langKey); 
                // var getLanguage = UtilityService.getCookie("language");                
                // angular.forEach($scope.languageList, function (value, key) {     
                //     angular.element('body').removeClass('language-'+value.abbreviation);
                // });                
                // angular.element('body').addClass('language-'+langKey);               
                // $timeout(function () {
                //     angular.element('.selectpicker').selectpicker();
                //     angular.element('.selectpicker').selectpicker('refresh');
                // }, 100);
                // $scope.$broadcast("callChangeCalendarLocale", {lang: langKey});

                $timeout(function () {
                    location.reload();
                }, 10);

            };

            /*
             * Get all patients list
             */
            $scope.getClinicCarts = function ($select, $event) {
                if ($select.open) {
                    var apiUrl = '/cart';
                    var searchKeyword = '';
                    if (!$event) {
                        $scope.cartListpage = 1;
                        $scope.slectedCart = [];
                    } else {
                        $event.stopPropagation();
                        $event.preventDefault();
                        $scope.cartListpage++;
                    }

                    if ($select) {
                        searchKeyword = $select.search;
                    }

                    var param =
                            {
                                page: $scope.cartListpage,
                                page_size: 30,
                                search: searchKeyword,
                            }
                    $scope.loadingCart = true;

                    Service.httpGet(apiUrl, param, function (response) {
                        if (response.success) {
                            if (response.data.items.length > 0) {
                                $scope.slectedCart = $scope.slectedCart.concat(response.data.items);
                                $scope.cartTotalPage = response.data._meta.pageCount;
                            }
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                        $scope.loadingCart = false;
                    }, function (error) {
                        UtilityService.showToast('error', error);
                    });
                }
            };

            $scope.bookNewAppointment = function (cartId) {
                Service.httpGet('/cart/check-is-any-doctor-online', {cart_id: cartId}, function (response) {
                    if (response.success) {
                        if (response.data) {
                            if ($rootScope.userRole === 'patient') {
                                $state.go('patient.bookCartAppointment', {id: cartId});
                            } else if ($rootScope.userRole === 'nurse') {
                                $state.go('nurse.bookCartAppointment', {id: cartId, patient: $stateParams.id});
                            }
                        } else {
                            UtilityService.showToast('error', 'No doctor available online at this moment.Please try after sometime.');
                        }
                    } else {
                        UtilityService.showToast('error', response.errors.message);
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                });
            };


            $scope.changeBookingType = function (type) {
                if (type === 'cartbooking') {
                    angular.element('#cartListDiv').show();
                } else {
                    angular.element('#cartListDiv').hide();
                }
            }

            $scope.chkClinicBookingType = function (type) {
                Service.httpGet('/patient/appointment-permission', {}, function (response) {
                    if (response.success) {
                        $rootScope.clinicBookingPermissionObj.normal = response.data.normal;
                        $rootScope.clinicBookingPermissionObj.urgentcare = response.data.urgentcare;
                        $rootScope.clinicBookingPermissionObj.both = response.data.both;
                        if (response.data.normal && !response.data.urgentcare) {
                            if($rootScope.userrole=='patient'){
                                $state.go('patient.doctorListing');
                            }else{
                                angular.element('#'+type).modal('show');
                            }
                        } else {
                            angular.element('#'+type).modal('show');
                        }
                    } else {
                        UtilityService.showToast('error', response.errors.message);
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }); 
            }

            $scope.getPreferredPharmacy = function () {
                $scope.$broadcast("CallGetPreferredPharmacy", {});
            }

            $scope.remoteLogout = function (user_id) {
                // console.log(user_id);
                Service.httpGet('/login/remote-logout', {user_id: user_id}, function (response) {
                    if (response.success) {
                        UtilityService.showToast('success', $filter('translate')('USER_LOGOUT_SUCCESSFULLY'));
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                });
            }

            $scope.unblockUser = function (user_id) {
                Service.httpGet('/account/unblock-user', {user_id: user_id}, function (response) {
                    if (response.success) {
                        UtilityService.showToast('success', $filter('translate')('USER_UNBLOCKED_SUCCESSFULLY'));
                        angular.element('#unblock_user').hide();
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                });
            }
            $scope.myprevention = function () {
                Service.httpGet('/patient/myprevention', {}, function (response) {
                    if (response.success) {
                        if (response.data.status) {
                            window.open(response.data.url, 'newwindow');
                        } else {
                            UtilityService.showToast('error', 'Link not found!');
                        }
                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                }, function (error) {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                });
            }

            $scope.redirectTolink = function(link){
                var rg = RegExp('^(?:f|ht)tps?://');
                if (!rg.test(link)){
                    link = "http://" + link;
                }
                window.open(link, 'newwindow');
            }




        }]);

})();
