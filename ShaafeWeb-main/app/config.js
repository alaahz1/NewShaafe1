(function() {
    'use strict';

    angular.module('careclixApp').config(['$stateProvider', '$urlRouterProvider', '$locationProvider', '$httpProvider', 'KeepaliveProvider', 'IdleProvider', '$translateProvider', '$translatePartialLoaderProvider', config]);

    function config($stateProvider, $urlRouterProvider, $locationProvider, $httpProvider, KeepaliveProvider, IdleProvider, $translateProvider, $translatePartialLoaderProvider) {

        var getCookie = function(name) {
            var reg = '(?:(?:^|.*;\\s*)' + name + '\\s*\\=\\s*([^;]*).*$)|^.*$';
            return document.cookie.replace(new RegExp(reg), "$1");

        };
        var langKey = getCookie('language') || 'en';
        $translatePartialLoaderProvider.addPart('common');
        $translateProvider.useLoader('$translatePartialLoader', {
            urlTemplate: 'modules/{part}/lang/{lang}.txt',
        });

        $translateProvider.preferredLanguage(langKey);
        $translateProvider.fallbackLanguage('en');
        $translateProvider.useSanitizeValueStrategy(null);





        IdleProvider.idle(600); // sit idle for 1 minute
        IdleProvider.timeout(5); // wait for 5 seconds
        KeepaliveProvider.interval(10);

        $locationProvider.html5Mode({ enabled: true, requireBase: true });
        $httpProvider.defaults.cache = false;

        //        if ((navigator.userAgent.indexOf("MSIE") != -1) || (!!document.documentMode == true)) //IF IE > 10
        //            {
        //                
        if (!$httpProvider.defaults.headers.get) {
            $httpProvider.defaults.headers.get = {};
        }
        // disable IE ajax request caching
        $httpProvider.defaults.headers.get['If-Modified-Since'] = '0';
        $httpProvider.defaults.headers.get['Cache-Control'] = 'no-cache';
        $httpProvider.defaults.headers.get['Pragma'] = 'no-cache';
        console.log("no-cache");
        //            }
        $urlRouterProvider.otherwise('/');
        //$urlRouterProvider.when('', '/');
         $stateProvider.state('root', {
            url: '/',
            views: {
                'header': {
                    templateUrl: 'modules/frontend/includes/header.html'
                },
                'contents': {
                    templateUrl: 'modules/frontend/views/home.html',
                    controller: 'FrontendController'
                },
                'footer': {
                    templateUrl: 'modules/frontend/includes/footer.html'
                }
            },
            params: {
                source: null
            },
            data: {
                isAuthenticate: false,
                role: []
            }
        });
        $stateProvider.state('auth', {
            url: '/?source',
            views: {
                'header': {
                    templateUrl: 'modules/auth/views/includes/header-inner.html'
                },
                'contents': {
                    templateUrl: 'modules/auth/views/login.html',
                    controller: 'AuthController'
                },
                'footer': {
                    templateUrl: 'modules/common/views/includes/footer.html'
                }
            },
            params: {
                source: null
            },
            data: {
                isAuthenticate: false,
                role: []
            }
        });
        $stateProvider.state('admin', {
            url: '/admin',
            views: {
                'header': {
                    templateUrl: 'modules/common/views/includes/header.html'
                },
                'left-menu': {
                    templateUrl: 'modules/common/views/includes/left-menu.html'
                },
                'contents': {
                    templateUrl: 'modules/admin/views/dashboard.html'
                }
            },
            data: {
                isAuthenticate: true,
                role: ['admin']
            }
        });

        $stateProvider.state('clinic', {
            url: '/clinic',
            views: {
                'header': {
                    templateUrl: 'modules/common/views/includes/header.html'
                },
                'left-menu': {
                    templateUrl: 'modules/common/views/includes/left-menu.html'
                },
                'contents': {
                    templateUrl: 'modules/clinic/views/dashboard.html'
                }
            },
            data: {
                isAuthenticate: true,
                role: ['clinic']
            }
        });

        $stateProvider.state('doctor', {
            url: '/doctor',
            views: {
                'header': {
                    templateUrl: 'modules/common/views/includes/header.html'
                },
                'left-menu': {
                    templateUrl: 'modules/common/views/includes/left-menu.html'
                },
                'contents': {
                    templateUrl: 'modules/doctor/views/today-schedule.html'
                }
            },
            data: {
                isAuthenticate: true,
                role: 'doctor'
            }
        });
        $stateProvider.state('patient', {
            url: '/patient',
            views: {
                'header': {
                    templateUrl: 'modules/common/views/includes/header.html'
                },
                'left-menu': {
                    templateUrl: 'modules/common/views/includes/left-menu.html'
                },
                'contents': {
                    templateUrl: 'modules/patient/views/appointment.html'
                }
            },
            data: {
                isAuthenticate: true,
                role: 'patient'
            }
        });
        $stateProvider.state('nurse', {
            url: '/nurse',
            views: {
                'header': {
                    templateUrl: 'modules/common/views/includes/header.html'
                },
                'left-menu': {
                    templateUrl: 'modules/common/views/includes/left-menu.html'
                },
                'contents': {
                    templateUrl: 'modules/nurse/views/home.html'
                }
            },
            data: {
                isAuthenticate: true,
                role: 'nurse'
            }
        });

        $stateProvider.state('calling', {
            url: '/call/:id',
            views: {
                'header': {
                    templateUrl: 'modules/common/views/includes/header.html'
                },
                'left-menu': {
                    templateUrl: 'modules/common/views/includes/left-menu.html'
                },
                'contents@': {
                    templateUrl: 'modules/whiteboard/views/whiteboard.html',
                    controller: 'WhiteBoardController'
                }
            },
            data: {
                isAuthenticate: false,
                role: []
            }
        });

        $stateProvider.state('goldenpay', {
            url: '/goldenpay',
            views: {
                'header': {
                    templateUrl: 'modules/common/views/includes/header.html'
                },
                'left-menu': {
                    templateUrl: 'modules/common/views/includes/left-menu.html'
                },
                'contents': {
                    templateUrl: 'modules/golden-pay/views/ok.html',
                    controller: 'GoldenPayController'
                },
                'footer': {
                    templateUrl: 'modules/common/views/includes/footer.html'
                }
            },
            data: {
                isAuthenticate: false,
                role: []
            }
        });

        $stateProvider.state('invite', {
            url: '/invite/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/invite/views/invite.html',
                    controller: 'InviteController'
                },
                'footer': {
                    templateUrl: 'modules/common/views/includes/footer.html'
                }
            },
            data: {
                isAuthenticate: false,
                role: []
            }
        });

        $stateProvider.state('externallinks', {
            url: '/externallinks',
            views: {
                'header': {
                    templateUrl: 'modules/auth/views/includes/header-inner.html'
                },
                'contents@': {
                    templateUrl: 'modules/external-links/views/links.html',
                    controller: 'ExternalLinksController'
                },
                'footer': {
                    templateUrl: 'modules/common/views/includes/footer.html'
                }
            },
            data: {
                isAuthenticate: false,
                role: []
            }
        });

        $stateProvider.state('patient-auth', {
            url: '/patient-auth',
            views: {
                'contents@': {
                    templateUrl: 'modules/ptauth/views/patientLogin.html',
                    controller: 'patientLoginController'
                }
            },
            data: {
                isAuthenticate: false,
                role: []
            }
        });

        $stateProvider.state('unAuthorized', {
            url: '/unauthorized',
            views: {
                'contents@': {
                    templateUrl: 'modules/common/views/unAuthorized.html'
                }
            },
            data: {
                isAuthenticate: false,
                role: []
            }
        });
        $stateProvider.state('mobPrivacyPolicy', {
            url: '/app-privacy-policy',
            views: {
                'contents@': {
                    templateUrl: 'modules/common/views/app-privacy-policy.html',
                    controller: 'FrontendController' 
                }
            },
            data: {
                isAuthenticate: false,
                role: []
            }
        });
        $stateProvider.state('mobTermsAndConditions', {
            url: '/app-terms-and-conditions',
            views: {
                'contents@': {
                    templateUrl: 'modules/common/views/app-terms-condition.html',
                    controller: 'FrontendController' 
                }
            },
            data: {
                isAuthenticate: false,
                role: []
            }
        });

        $stateProvider.state('chat-invite', {
            url: '/chat-invite/:id',
            views: {
                'contents@': {
                    templateUrl: 'modules/chat-invite/views/chat-invite.html',
                    controller: 'ChatInviteController'
                },
                'footer': {
                    templateUrl: 'modules/common/views/includes/footer.html'
                }
            },
            data: {
                isAuthenticate: false,
                role: []
            }
        });

        $stateProvider.state('app-link', {
            url: '/app-link/:clinic_id',
            views: {
                'contents@': {
                    templateUrl: 'modules/app-link/views/app-link.html',
                    controller: 'AppLinkController'
                }
            },
            data: {
                isAuthenticate: false,
                role: []
            }
        });
        $stateProvider.state('frontend', {
            url: '/',
            views: {
                'header': {
                    templateUrl: 'modules/frontend/includes/header.html'
                },
                'contents': {
                    templateUrl: 'modules/frontend/views/home.html',
                    controller: 'FrontendController'
                },
                'footer': {
                    templateUrl: 'modules/frontend/includes/footer.html'
                }
            },
            params: {
                source: null
            },
            data: {
                isAuthenticate: false,
                role: []
            }
        });

    }


    angular.module('careclixApp').run(stateRun);
    stateRun.$inject = ['$rootScope', '$state', '$document', '$window', 'UtilityService', 'appConstant', 'Idle', '$log', 'Keepalive', '$translate', '$timeout', 'UtilityFactory', '$locale'];

    function stateRun($rootScope, $state, $document, $window, UtilityService, appConstant, Idle, $log, Keepalive, $translate, $timeout, UtilityFactory, $locale) {
        $rootScope.previousState;
        $rootScope.currentState;

        $rootScope.$on('$stateChangeSuccess', function(ev, to, toParams, from, fromParams) {
            if (from.name === 'calling') {
                window.location = appConstant.client_url + "/" + $rootScope.user.user_role + to.url;
            }
        });

        $rootScope.$on('$translatePartialLoaderStructureChanged', function() {
            $translate.refresh();
        });

        var lang = UtilityService.getCookie('language') || 'en';
        var localLang = UtilityFactory.datePickerLocals(lang);
        angular.copy(localLang, $locale);

        if (UtilityService.getCookie('language')) {
            var langKey = UtilityService.getCookie('language');
            $timeout(function() {
                $rootScope.selectedLanguage = langKey;
            }, 500);
        } else {
            $timeout(function() {
                $rootScope.selectedLanguage = $translate.use();
            }, 500);
        }

        $rootScope.$on('$stateChangeStart', function(event, toState) {
            $rootScope.currentStateName = toState.name;
            console.log("toState.name ",toState.name);
            if ((toState.name === 'auth.adminLogin' || toState.name === 'root' || toState.name === 'admin' || toState.name === 'auth.login' || toState.name === 'root.patientSignup' || toState.name === 'root.forgotPassword') && UtilityService.checkUserLogin()) {
                event.preventDefault();
                if ($rootScope.userRole === 'admin') {
                    $state.go('admin.dashboard');
                } else if ($rootScope.userRole === 'patient') {
                    $state.go('patient.appointment');
                } else if ($rootScope.userRole === 'doctor') {
                    $state.go('doctor.todaySchedule');
                } else if ($rootScope.userRole === 'clinic') {
                    $state.go('clinic.dashboard');
                } else if ($rootScope.userRole === 'scheduler') {
                    $state.go('clinic.todaySchedule');
                } else if ($rootScope.userRole === 'clinic_admin') {
                    $state.go('clinic.todaySchedule');
                } else if ($rootScope.userRole === 'nurse') {
                    $state.go('nurse.home');
                }
            }

            if (toState.data.isAuthenticate && UtilityService.checkUserLogin()) {
                var data = UtilityService.getLocalStorage('userInfo');
                if (data.role !== toState.data.role) {
                    // event.preventDefault();
                    if (data.role === 'admin') {
                        $state.go('admin.dashboard');
                    }
                }

                if (toState.data.role.indexOf($rootScope.userRole) === -1) {
                    if ($rootScope.userRole === 'clinic') {
                        event.preventDefault();
                        $state.go('clinic.dashboard');
                    }
                    if ($rootScope.userRole === 'doctor') {
                        event.preventDefault();
                        $state.go('doctor.todaySchedule');
                    }
                    if ($rootScope.userRole === 'patient') {
                        event.preventDefault();
                        $state.go('patient.appointment');
                    }
                    if ($rootScope.userRole === 'admin') {
                        event.preventDefault();
                        $state.go('admin.dashboard');
                    }
                }
            }
           
            if (toState.data.isAuthenticate && !UtilityService.checkUserLogin()) {
                event.preventDefault();
                if (toState.data.role.indexOf('admin') !== -1) {
                    $state.go('auth.adminLogin');
                } else {
                    $state.go('root');
                }
            }
        });

        $rootScope.$on('$stateChangeSuccess', function(ev, to, toParams, from, fromParams) {
            $rootScope.previousState = from.name;
            $rootScope.currentState = to.name;
        });

        $rootScope.$on('unauthorized', function(toState) {
            UtilityService.removeLocalStorage('userInfo');
            var clinicUrl = UtilityService.getLocalStorage('clinicUrl');
            if (clinicUrl.search('source')) {
                // $state.go('root',{source: ($rootScope.source?$rootScope.source:'') });
                $window.location.href = clinicUrl;
            } else {
                $state.go('root');
            }
        });

    }

    var base_url = 'http://15.184.24.114/';
    // angular.module('careclixApp').constant('appConstant', {
    //     pagination: 10,
    //     socketUrl: 'http://localhost:3100',
    //     client_url: base_url,
    //     apiUrl: base_url + '/api/web/index.php/v1',
    //     imageUrl: base_url + '/api/web/',

    // });
    // 

 angular.module('careclixApp').constant('appConstant', {
        pagination: 10,
        socketUrl: 'https://socket.shaafe.com',  
        client_url: window.location.protocol + "//" + window.location.host + ((window.location.host == "localhost") ? "/alshafe" : ""),
        apiUrl: window.location.protocol + "//" + window.location.host + ((window.location.host == "localhost") ? "/alshafe" : "") + '/api/web/index.php/v1',
        /*local host */
        imageUrl: window.location.protocol + "//" + window.location.host + ((window.location.host == "alshafe") ? "/shaafe/" : "") + '/api/web/',
        /*local host */
    });

//    angular.module('careclixApp').constant('appConstant', {
//        pagination: 10,
//        socketUrl: 'https://socket.shaafe.com',  
//        client_url: window.location.protocol + "//" + window.location.host + ((window.location.host == "localhost") ? "/alshafe" : ""),
//        apiUrl: window.location.protocol + "//" + window.location.host + ((window.location.host == "localhost") ? "/alshafe" : "") + '/api/web/index.php/v1',
//        /*local host */
//        imageUrl: window.location.protocol + "//" + window.location.host + ((window.location.host == "alshafe") ? "/careclix/" : "") + '/api/web/',
       /*local host */
//    });


    //      angular.module('careclixApp').constant('appConstant', {
    //         pagination: 10,
    //         socketUrl: 'https://signaling.careclix.com/',
    //         client_url: window.location.protocol + "//" + window.location.host + ((window.location.host == "localhost") ? "/careclixnew" : ""),
    //         apiUrl: window.location.protocol + "//" + window.location.host + ((window.location.host == "localhost") ? "/careclixnew" : "") + '/api/web/index.php/v1', /*local host */
    //         imageUrl: window.location.protocol + "//" + window.location.host + ((window.location.host == "localhost") ? "/careclixnew/" : "") + 'api/web/', /*local host */
    //     });
})();