!(function() {
    'use strict';
    angular.module('careclixApp').directive('menuOpen', function () {
        return {
            restrict: 'A',
            link: function (scope, element, attrs) {
                element.on('click', function () {
                    angular.element("#navbarSupportedContent").toggleClass('show');
                });
                angular.element("#navbarSupportedContent a.nav-link").bind('click', function(event) {
                    if (angular.element(window).width() < 767) {
                        angular.element("#navbarSupportedContent").removeClass('show');
                    }
                });
            }
        }
    }).directive('scrollTo', function () {
        return {
            restrict: 'A',
            link: function (scope, element, attrs) {
                element.on('click', function () {    
                    var target = $(attrs.scrollTo);
                    angular.element("#scrollspy ul li a:not(.btn)").removeClass('active');
                    angular.element(this).addClass('active');
                    if (target.length > 0) {
                        $('html, body').animate({
                            scrollTop: target.offset().top - 67 
                        });
                    }
                });
            }
        }
    }).directive('leftMenu', function() {
            return {
                restrict: 'E',
                replace: true,
                templateUrl: 'modules/common/views/left-menu.html'

            };
        }).directive('leftMenu', ['$window', function($window) {
            return {
                restrict: 'A',
                replace: true,
                link: function(scope, elem, attrs) {
                    if (angular.element(window).width() > 767 && angular.element(window).width() < 1199) {
                        angular.element(window).resize(function() {
                            var checkfullHeight = angular.element('#topHeader').outerHeight(true) + angular.element('#leftMenu .toplogo.admin').outerHeight(true);
                            var window_height = angular.element(window).height();
                            angular.element("#leftMenu").css('height', window_height - checkfullHeight + 55);
                        }).resize();
                    }
                }
            };
        }]).directive('measurementHeight', ['$window', function($window) {
            return {
                restrict: 'A',
                replace: true,
                link: function(scope, elem, attrs) {
                    angular.element("#measurementHeight").mCustomScrollbar({
                        theme: "minimal-dark",
                        scrollbarPosition: "inside",
                    });
                }
            };
        }]).directive('supportmessageList', ['$window', function($window) {
            return {
                restrict: 'A',
                replace: true,
                link: function(scope, elem, attrs) {
                    angular.element("#supportMessageList").mCustomScrollbar({
                        theme: "minimal-dark",
                        scrollbarPosition: "inside",
                    });
                }
            };
        }]).directive('messagePage', ['$window', function($window) {
            return {
                restrict: 'A',
                replace: true,
                link: function(scope, elem, attrs) {
                    angular.element("#chatListing").mCustomScrollbar({
                        theme: "minimal-dark",
                        scrollbarPosition: "inside",
                    });
                    if (angular.element(window).width() > 767) {
                        angular.element("#userListing").mCustomScrollbar({
                            theme: "minimal-dark",
                            scrollbarPosition: "inside",
                        });
                    }
                }
            };
        }])
        .directive('openCollapse', ['$window', function($window) {
            return {
                restrict: 'A',
                replace: true,
                link: function(scope, elem, attrs) {
                    elem.click(function() {
                        angular.element(this).next().toggleClass('in');
                        angular.element(this).parent().toggleClass('active');
                    });
                }
            };
        }])
        .directive('addUser', ['$window', function($window) {
            return {
                restrict: 'A',
                replace: true,
                link: function(scope, elem, attrs) {
                    angular.element('#AdduserDropdown').on('click', function(event) {
                        event.stopPropagation();
                    });
                    elem.click(function() {
                        angular.element("#AdduserDropdown").toggle();
                        angular.element("#useraddedList").hide();
                        angular.element("#addUserList").mCustomScrollbar({
                            theme: "minimal-dark",
                            scrollbarPosition: "inside",
                        });
                    });
                }
            };
        }])
        .directive('leftMenu', ['$window', '$timeout', function($window, $timeout) {
            return {
                restrict: 'C',
                //replace: true,
                link: function(scope, elem, attrs) {
                    $timeout(function() {
                        angular.element(window).resize(function() {
                            var checkmenuHeight = angular.element('#leftMenu .toplogo').outerHeight(true);
                            var window_height = angular.element(window).height();
                            angular.element("#leftMenu #menuLink").css('height', window_height - checkmenuHeight);
                        }).resize();
                        angular.element("#leftMenu #menuLink  ul li a.nav-link").bind('click', function(event) {
                            if (angular.element(window).width() < 1199) {
                                if (!angular.element(this).hasClass('dropdown-toggle'))
                                    angular.element("body").removeClass('open-left-menu');
                            }
                        });
                    }, 2000);
                }
            };
        }])
        .directive('closePatientlistdesktop', ['$window', function($window) {
            return {
                restrict: 'A',
                replace: true,
                link: function(scope, elem, attrs) {
                    elem.click(function() {
                        angular.element("#DoctorTodaySchedule").toggleClass('open-patientlist-sidebar');
                        if (angular.element(window).width() < 1400) {
                            angular.element("body").removeClass('open-left-menu');
                        }
                    });
                }
            };
        }])
        .directive('openWaitingroomchat', ['$window', function($window) {
            return {
                restrict: 'A',
                replace: true,
                link: function(scope, elem, attrs) {
                    elem.click(function() {
                        angular.element("#patientWaitingRoom").toggleClass('open-doctorchat-sidebar');
                        if (angular.element(window).width() < 1199) {
                            angular.element("body").removeClass('open-left-menu');
                        }
                    });
                }
            };
        }])
        .directive('forgetChoose', ['$window', '$timeout', function($window, $timeout) {
            return {
                restrict: 'A',
                link: function(scope, elem, attrs) {
                    angular.element('#email').click(function() {
                        angular.element('#emailDiv').show();
                        angular.element('#phoneDiv').hide();
                    });
                    angular.element('#phone').click(function() {
                        angular.element('#emailDiv').hide();
                        angular.element('#phoneDiv').show();
                    });
                }
            };
        }])
        .directive('patientlistSidebar', ['$window', '$timeout', function($window, $timeout) {
            return {
                restrict: 'C',
                //replace: true,
                link: function(scope, elem, attrs) {
                    $timeout(function() {
                        var patientlist = angular.element('#patientlist-sidebar header').outerHeight(true) + angular.element('.navbar-default').outerHeight(true);
                        angular.element(window).resize(function() {
                            var window_height = angular.element(window).height();
                            angular.element("#patientlist-sidebar .panel-body").css('height', window_height - patientlist);
                            angular.element("#patientlist-sidebar .panel-body").mCustomScrollbar({
                                theme: "minimal-dark",
                                scrollbarPosition: "inside",
                            });
                        }).resize();
                        elem.click(function() {
                            angular.element("#patientlist-sidebar #close").removeClass('active');
                        });
                    }, 1000);
                }
            };
        }])
        .directive('webrtcOpenchat', ['$window', function($window) {
            return {
                restrict: 'A',
                replace: true,
                link: function(scope, elem, attrs) {
                    elem.click(function() {
                        angular.element("#memberList").toggleClass('active');
                        angular.element("#webrtcPage").toggleClass('open-webrtc-sidebar');
                        angular.element("#memberChating").removeClass('active');
                        angular.element(this).toggleClass('active');
//                        if (angular.element(window).width() < 1599) {
//                            angular.element("body").removeClass('open-left-menu');
//                        }
                    });
                    if (angular.element(window).width() < 1599) {
                        angular.element("#webrtcOpenchating a").removeClass('active');
                    }
                }
            };
        }])
        .directive('body-content', ['$window', '$timeout', function($window, $timeout) {
            return {
                restrict: 'C',
                //replace: true,
                link: function(scope, elem, attrs) {
                    setTimeout(function() {
                        angular.element(window).resize(function() {
                            var window_height = angular.element(window).height();
                            angular.element(".maincontent").css('height', window_height);
                        }).resize();
                    }, 100);
                }
            };
        }])
        .directive('upcominappoinmentPopup', ['$window', '$timeout', function($window, $timeout) {
            return {
                restrict: 'C',
                replace: true,
                link: function(scope, elem, attrs) {
                    angular.element(".upcominappoinment-popup .modal-body").mCustomScrollbar({
                        theme: "minimal-dark",
                        axis: "y",
                        autohide: "false"
                    });
                }
            };
        }])
        .directive('doctorLogo', ['$window', '$timeout', function($window, $timeout) {
            return {
                restrict: 'A',
                replace: true,
                link: function(scope, elem, attrs) {
                    angular.element(".multiplelogo").mCustomScrollbar({
                        theme: "minimal-dark",
                        axis: "y",
                        autoHideScrollbar: "false"
                    });
                }
            };
        }])
        .directive('dischargeHeight', ['$window', '$timeout', function($window, $timeout) {
            return {
                restrict: 'A',
                replace: true,
                link: function(scope, elem, attrs) {
                    angular.element(window).resize(function() {
                        var modalheader = angular.element('.discharge-modal .modal-header').outerHeight(true) + angular.element('.discharge-modal-body .tophead').outerHeight(true);
                        var window_height = angular.element(window).height();
                        angular.element(".discharge-modal-body #CntHeight").css('max-height', window_height - modalheader);
                    }).resize();
                }
            };
        }])
        .directive('dischargeHeight', ['$window', '$timeout', function($window, $timeout) {
            return {
                restrict: 'A',
                replace: true,
                link: function(scope, elem, attrs) {
                    angular.element("#CntHeight").mCustomScrollbar({
                        theme: "minimal-dark",
                        axis: "y",
                        autohide: "false"
                    });
                }
            };
        }])
        .directive('mainContent', ['$window', '$timeout', function($window, $timeout) {
            return {
                restrict: 'C',
                //replace: true,
                link: function(scope, elem, attrs) {
                    setTimeout(function() {
                        angular.element(window).resize(function() {
                            if (angular.element('#topHeader').length) {
                                var chk_account_height = angular.element('#topHeader').outerHeight(true) + angular.element('#footer').outerHeight(true);
                            } else {
                                var chk_account_height = angular.element('#footer').outerHeight(true);
                            }
                            var window_height = angular.element(window).height();
                            angular.element("main.main-content").css('min-height', window_height - chk_account_height);
                            if ($(window).width() < 767) {
                                angular.element("main.main-content").css('min-height', window_height - chk_account_height);
                            }
                        }).resize();
                    }, 300);
                }
            };
        }])
        .directive('noticDrop', ['$window', '$timeout', function($window, $timeout) {
            return {
                restrict: 'C',
                //replace: true,
                link: function(scope, elem, attrs) {
                    setTimeout(function() {
                        angular.element(".notic-drop ul").mCustomScrollbar({
                            theme: "minimal-dark",
                            axis: "y",
                            autohide: "false"
                        });
                    }, 100);
                }
            };
        }])
        .directive('slot', ['$window', '$timeout', function($window, $timeout) {
            return {
                restrict: 'C',
                //replace: true,
                link: function(scope, elem, attrs) {
                    setTimeout(function() {
                        angular.element(".slot").mCustomScrollbar({
                            theme: "dark",
                            scrollbarPosition: "outside",
                            axis: "y"
                        });
                    }, 100);
                }
            };
        }])
        .directive('doctorprofileSlot', ['$window', '$timeout', function($window, $timeout) {
            return {
                restrict: 'C',
                //replace: true,
                link: function(scope, elem, attrs) {
                    setTimeout(function() {
                        angular.element(".doctorprofile-slot").mCustomScrollbar({
                            theme: "dark-thick",
                            //scrollbarPosition: "outside",
                            axis: "y"
                        });
                    }, 500);
                }
            };
        }])
        .directive('selectpicker', ['$parse', '$timeout', function($parse, $timeout) {
            return {
                restrict: 'A',
                require: '?ngModel',
                priority: 10,
                compile: function(tElement, tAttrs, transclude) {
                    tElement.selectpicker($parse(tAttrs.selectpicker)());
                    tElement.selectpicker('refresh');
                    return function(scope, element, attrs, ngModel) {
                        if (!ngModel)
                            return;

                        scope.$watch(attrs.ngModel, function(newVal, oldVal) {
                            scope.$evalAsync(function() {
                                if (!attrs.ngOptions || /track by/.test(attrs.ngOptions))
                                    element.val(newVal);
                                element.selectpicker('refresh');
                            });
                        });
                        ngModel.$render = function() {
                            scope.$evalAsync(function() {
                                element.selectpicker('refresh');
                            });
                        };
                    };
                }

            };
        }])
        .directive('mobileSelect', ['$timeout', function($timeout) {
            return {
                restrict: 'A',
                link: function(scope, element, attributes) {
                    $timeout(function() {
                        if (/Android|webOS|iPhone|iPad|iPod|BlackBerry/i.test(navigator.userAgent)) {
                            $('.selectpicker').selectpicker('mobile');
                        }
                    }, 1000);
                }
            };
        }])
        .directive('yesButton', ['$window', '$document', function($window, $document) {
            return {
                restrict: 'C',
                replace: true,
                link: function(scope, elem, attrs) {
                    elem.click(function() {
                        angular.element('#myModal').modal('hide');
                        angular.element('body').removeClass('modal-open');
                        angular.element('body').css('padding-right', '0px');
                        angular.element('.modal-backdrop').remove();
                    });
                }
            };
        }])
        .directive('daySlider', ['$window', '$document', '$timeout','$rootScope', function($window, $document, $timeout,$rootScope) {
            
            return {
                restrict: 'C',
                replace: true,
                link: function(scope, elem, attrs) {


                    //console.log(d);
                    function initializeSlider() {
                        var monthyear = scope.monthYearData.monthYear;
                        if (monthyear === moment().format('MMMM YYYY')) {
                            var d = moment().format('DD');
                            if (d < 3) {
                                var currentDate = d - 1;
                            } else {
                                var currentDate = d - 3;
                            }
                        } else {
                            currentDate = 0;
                        }
                        $('#day-slider').owlCarousel({
                            dots: false,
                            loop: false,
                            margin: 5,
                            nav: true,
                            rtl: ($rootScope.selectedLanguage =='ar') ? true : false,
                            navRewind: false,
                            startPosition: currentDate,
                            responsive: {
                                0: {
                                    items: 3
                                },
                                992: {
                                    items: 4
                                },
                                1200: {
                                    items: 5
                                }
                            }
                        });
                    }
                    $timeout(function() {
                        initializeSlider();
                    }, 1000);

                    scope.$watch(function() {
                            return scope.monthYearData;
                        },
                        function(newVal, oldVal) {
                            $('.owl-item').remove();
                            var owl = $('#day-slider');
                            owl.owlCarousel();
                            owl.trigger('destroy.owl.carousel');
                            owl.trigger('refresh.owl.carousel');
                            $timeout(function() {
                                initializeSlider();
                            }, 1000);

                        });
                }
            };
        }])
            .directive('toggleLeftmenu', ['$window', '$timeout', function($window, $timeout) {
            return {
                restrict: 'A',
                replace: true,
                link: function(scope, elem, attrs) {
                    var removeClass = true;
                    if (angular.element(window).width() > 1199) {
                        angular.element("body").addClass('open-left-menu');
                    }
                    if (angular.element(window).width() < 1399) {
                        angular.element("#DoctorTodaySchedule").removeClass('open-patientlist-sidebar');
                    }
                    if (angular.element(window).width() < 1599) {
                        angular.element("#webrtcPage").removeClass('open-webrtc-sidebar');
                        angular.element("#memberList").removeClass('active');
                        angular.element("#memberChating").removeClass('active');
                    }
                    angular.element("#menuLink").mCustomScrollbar({
                        theme: "minimal-dark",
                        scrollbarPosition: "inside",
                    });

                    elem.click(function() {                       

                        angular.element("body").toggleClass('open-left-menu');
                        if (angular.element(window).width() < 1399) {
                            angular.element("#DoctorTodaySchedule").removeClass('open-patientlist-sidebar');
                            angular.element("#patientWaitingRoom").removeClass("open-doctorchat-sidebar");
                        }
                        if (angular.element(window).width() < 1599) {
                            angular.element("#webrtcPage").removeClass('open-webrtc-sidebar');
                            angular.element("#memberChating").removeClass('active');
                            angular.element("#memberList").removeClass('active');
                            angular.element("#webrtcOpenchating a").removeClass('active');
                        }
                        angular.element(document).on('touchmove', function(e) {
                            if (!$(e.target)('body.open-left-menu')[0]) {
                                e.preventDefault();
                            }
                        });
                        removeClass = false;
                    });
                }
            };
        }])
        .directive('ngCompare', function() {
            var compareEl;
            return {
                require: 'ngModel',
                link: function(scope, currentEl, attrs, ctrl) {
                    var comparefield = document.getElementsByName(attrs.ngCompare)[0]; //getting first element
                    compareEl = angular.element(comparefield);

                    //current field key up
                    currentEl.on('keyup', function() {
                        if (compareEl.val() !== "") {
                            var isMatch = currentEl.val() === compareEl.val();
                            ctrl.$setValidity('compare', isMatch);
                            scope.$digest();
                        }
                    });

                    //Element to compare field key up
                    compareEl.on('keyup', function() {
                        if (currentEl.val() !== "") {
                            var isMatch = currentEl.val() === compareEl.val();
                            ctrl.$setValidity('compare', isMatch);
                            scope.$digest();
                        }
                    });
                }
            };
        }).directive('validFile', function() {
            return {
                require: 'ngModel',
                link: function(scope, el, attrs, ngModel) {
                    ngModel.$render = function() {
                        // ngModel.$setViewValue(el.val());
                        var tmp_name = el.val()
                        if (tmp_name != '') {
                            ngModel.$setViewValue(el[0].files[0].name);
                        } else {
                            ngModel.$setViewValue(tmp_name);
                        }
                    };
                    el.bind('change', function() {
                        scope.$apply(function() {
                            ngModel.$render();
                        });
                    });
                }
            };
        }).directive('fileModel', ['$parse', function($parse) {
            return {
                restrict: 'A',
                link: function(scope, element, attrs) {
                    var model = $parse(attrs.fileModel);
                    var modelSetter = model.assign;
                    element.bind('change', function() {
                        scope.$apply(function() {
                            modelSetter(scope, element[0].files[0]);
                        });
                    });
                }
            };
        }]).directive('onlyDigitsType', function() {
            return {
                require: 'ngModel',
                restrict: 'A',
                link: function(scope, element, attr, ctrl) {

                    function inputValue(val) {
                        if (val) {
                            var digits = val.replace(/[^0-9]/g, '');

                            if (digits !== val) {
                                ctrl.$setViewValue(digits);
                                ctrl.$render();
                            }
                            return digits;
                            //return parseInt(digits, 11);
                        }
                        return '';
                    }

                    ctrl.$parsers.push(inputValue);

                }
            };
        }).directive('importFile', ['$parse', function($parse) {
            return {
                restrict: 'A',
                link: function(scope, element, attrs) {
                    var model = $parse(attrs.importFile);
                    var modelSetter = model.assign;

                    element.bind('change', function() {
                        scope.$apply(function() {
                            modelSetter(scope, element[0].files[0]);
                            scope.uploadCsv();
                        });
                    });
                }
            };
        }]).directive('importResource', ['$parse', function($parse) {
            return {
                restrict: 'A',
                link: function(scope, element, attrs) {
                    var model = $parse(attrs.importResource);
                    var modelSetter = model.assign;

                    element.bind('change', function() {
                        scope.$apply(function() {
                            modelSetter(scope, element[0].files[0]);
                            scope.uploadResourceId();
                        });
                    });
                }
            };
        }]).directive('importWellnetFile', ['$parse', function($parse) {
            return {
                restrict: 'A',
                link: function(scope, element, attrs) {
                    var model = $parse(attrs.importWellnetFile);
                    var modelSetter = model.assign;

                    element.bind('change', function() {
                        scope.$apply(function() {
                            modelSetter(scope, element[0].files[0]);
                            scope.uploadWellnetCsv();
                        });
                    });
                }
            };
        }]).directive('googleMap', function() {
            return {
                restrict: 'A',
                link: function(scope, element, attrs) {
                    scope.$watch('mapData', function(newValue, oldValue) {
                        var lat = scope.mapData.lat;
                        var long = scope.mapData.long;
                        var myCenter = new google.maps.LatLng(((lat) ? lat : '36.2456967'), ((long) ? long : '-113.7266248'));

                        function initialize() {
                            var mapProp = {
                                center: myCenter,
                                zoom: 5,
                                mapTypeId: google.maps.MapTypeId.ROADMAP
                            };

                            var map = new google.maps.Map(document.getElementById("googleMap"), mapProp);

                            var marker = new google.maps.Marker({
                                position: myCenter
                            });

                            if (lat && long) {
                                marker.setMap(map);
                            }
                        }
                        setTimeout(function() {
                            initialize();
                            google.maps.event.addDomListener(window, 'load', initialize);
                        }, 500);

                    });


                }
            };

        })
        .directive('stepOne', function() {
            return {
                restrict: 'E',
                templateUrl: 'modules/patient/views/appointment-form-one.html'

            };
        }).directive('stepTwo', function() {
            return {
                restrict: 'E',
                templateUrl: 'modules/patient/views/appointment-form-two.html'

            };
        }).directive('stepThree', function() {
            return {
                restrict: 'E',
                templateUrl: 'modules/patient/views/appointment-form-three.html'

            };
        }).directive('stepFour', function() {
            return {
                restrict: 'E',
                templateUrl: 'modules/patient/views/appointment-form-four.html'

            };
        }).directive('stepFive', function() {
            return {
                restrict: 'E',
                templateUrl: 'modules/patient/views/appointment-form-five.html'

            };
        }).directive("reviewRating", function() {
            return {
                restrict: "E",
                templateUrl: "modules/review-rating/views/review-form.html"
            };
        }).directive("patientSupport", function() {
            return {
                restrict: "E",
                templateUrl: "modules/common/views/includes/support.html"
            };
        }).directive('disallowSpaces', function() {
            return {
                restrict: 'A',
                link: function($scope, $element) {
                    $element.bind('keydown', function(e) {
                        if (e.which === 32) {
                            return false;
                        }
                    });
                }
            };
        }).directive('emrMenu', function() {
            return {
                restrict: 'E',
                templateUrl: 'modules/common/views/includes/emr-menu.html'

            };
        }).directive('myEnter', function() {
            return function(scope, element, attrs) {
                element.bind("keydown keypress", function(event) {
                    if (event.which === 13) {
                        scope.$apply(function() {
                            scope.$eval(attrs.myEnter);
                        });

                        event.preventDefault();
                    }
                });
            };
        }).directive('fileSize', ['$timeout', 'UtilityService',
            function($timeout, UtilityService) {
                return {
                    restrict: 'A',
                    link: function(scope, element, attrs) {
                        element.bind('change', function(e) {
                            var ext = this.files[0].type;
                            ext = ext.split("/");
                            if (ext[1] && /^(imagejpg|png|jpeg|gif|JPG|PNG|JPEG|GIF)$/.test(ext[1])) {
                                var img = new Image();
                                img.onload = function() {
                                    if (this.width < 150 || this.height < 150) {
                                        $timeout(function() {
                                            if (scope.doctorForm) {
                                                scope.doctorForm.user_pic = '';
                                                scope.user_pic = '';
                                            }
                                            if (scope.patientForm) {
                                                scope.patientForm.user_pic = '';
                                                scope.profile_picture = '';
                                            }
                                            if (scope.clinicForm) {
                                                scope.clinicForm.clinic_logo = '';
                                                scope.clinic_logo = '';
                                            }

                                            angular.element("#" + element[0].id).val('');
                                            UtilityService.showToast('error', 'image size should be greater than 150x150');
                                        }, 1000);
                                    }
                                };

                                img.src = URL.createObjectURL(this.files[0]);
                            }
                        });
                    }
                };
            }
        ]).directive('checkImage', function() {
            return {
                link: function(scope, element, attrs) {
                    element.bind('error', function() {
                        element.attr('src', 'assets/images/logo.png'); // set default image
                    });
                }
            }
        }).directive('checkProfileImage', function() {
            return {
                link: function(scope, element, attrs) {
                    element.bind('error', function() {
                        element.attr('src', 'api/web/images/defaultUser.jpg'); // set default image
                    });
                }
            }
        }).directive('checkClinicProfileImage', function() {
            return {
                link: function(scope, element, attrs) {
                    element.bind('error', function() {
                        element.attr('src', 'api/web/images/logo.png'); // set default image
                    });
                }
            }
        }).directive('checkRoomImage', function() {
            return {
                link: function(scope, element, attrs) {
                    element.bind('error', function() {
                        element.attr('src', 'api/web/images/group-icon.jpg'); // set default image
                    });
                }
            }
        }).directive('selectCountryCode', ['$timeout', '$filter','UtilityFactory', function($timeout,$filter ,UtilityFactory) {
            return {
                restrict: 'E',
                scope: {
                    myModel: '=',
                    myId: '@',
                    myRequired: '=',
                    mySelected: '=',
                },
                template: '<select selectpicker class="form-control selectpicker" mobile-select data-size="8" data-style="btn-ttc" data-ng-model="myModel" ng-attr-name="{{myId}}" ng-attr-id="{{myId}}" ng-required="myRequired" ></select>',
                link: function(scope, element, attr) {
                    var countryCodes = UtilityFactory.countryCode();
                    countryCodes = $filter('orderBy')(countryCodes);
                    var option = '';
                    if (scope.mySelected) {
                        scope.myModel = scope.mySelected;
                    } else {
                        scope.myModel = 'us';
                    }

                    angular.forEach(countryCodes, function(countryCode) {
                        option += '<option value="' + countryCode[1] + '" data-country-code="' + countryCode[2] + '" data-country-name="' + countryCode[0] + ' ">' + countryCode[1].toUpperCase() + ' (+' + countryCode[2] + ')' + '</option>';
                    });
                    element.find('select').html(option);
                }
            }
        }]).directive('selectCountryPlaceontop', ['$timeout','$filter', function($timeout,$filter) {
            return {
                restrict: 'E',
                scope: {
                    country: '=',
                    updateFn: "&",
                    myModel: '=',
                    myId: '=',
                    myRequired: '=',
                    myDisabled: '=',
                },
                template: '<select selectpicker class="form-control selectpicker" mobile-select data-size="5" data-style="btn-ttc" data-ng-model="myModel" ng-disabled="myDisabled" ng-required="myRequired" ng-change="updateFn({countrySelectId:myModel})" ng-attr-name="{{myId}}" ng-attr-id="{{myId}}" ><option value=""> Select Country</option></select>',
                link: function(scope, element, attr) {
                    scope.$watch('country', function(newValue, oldValue, scope) {
                        if (newValue) {
                            var option = '<option value=""> '+ $filter('translate')('SELECT_COUNTRY') +'</option>';
                            angular.forEach(scope.country, function(filter2) {
                                option += '<option value="' + filter2.country_id + '">' + filter2.country_name + '</option>';
                            });
                            element.find('select').html(option);
                            $timeout(function() {
                                angular.element('.selectpicker').selectpicker();
                                angular.element('.selectpicker').selectpicker('refresh');
                            }, 1000);
                        }
                    });
                    scope.$watch('myModel', function(newValue, oldValue, scope) {
                        if (newValue) {
                            scope.selectCountry(newValue)
                        }
                    });
                    scope.selectCountry = function(countrySelectId) {
                        // console.log('select country',countrySelectId);
                        $timeout(function() {
                            var option2 = '<option value=""> '+ $filter('translate')('SELECT_COUNTRY') +'</option>';
                            var selected = scope.country.find(function(selected1) {
                                return selected1.country_id == countrySelectId;
                            });
                            option2 += '<option value="' + selected.country_id + '" selected >' + selected.country_name + '</option>';
                            angular.forEach(scope.country, function(filter1) {
                                if (filter1.country_id != countrySelectId) {
                                    option2 += '<option value="' + filter1.country_id + '">' + filter1.country_name + '</option>';
                                }
                            });
                            element.find('select').html(option2);
                            $timeout(function() {
                                angular.element('.selectpicker').selectpicker();
                                angular.element('.selectpicker').selectpicker('refresh');
                            }, 1000);
                        }, 1000);
                    }
                }
            }
        }]).directive('selectCountryPlaceontop3', ['$timeout','$filter', function($timeout,$filter) {
            return {
                restrict: 'E',
                scope: {
                    country: '=',
                    updateFn: "&",
                    myModel: '=',
                    myId: '=',
                    myRequired: '=',
                },
                template: '<select selectpicker class="form-control selectpicker" mobile-select data-size="5" data-style="btn-ttc" data-ng-model="myModel" ng-required="myRequired" ng-change="updateFn({countrySelectId:myModel})" ng-attr-name="{{myId}}" ng-attr-id="{{myId}}" ><option value=""> Select Country</option></select>',
                link: function(scope, element, attr) {
                    scope.$watch('country', function(newValue, oldValue, scope) {
                        if (newValue) {
                            var option = '<option value="">'+ $filter('translate')('SELECT_COUNTRY') +'</option>';
                            angular.forEach(scope.country, function(filter2) {
                                option += '<option value="' + filter2.country_id + '">' + filter2.country_name + '</option>';
                            });
                            element.find('select').html(option);
                            $timeout(function() {
                                angular.element('.selectpicker').selectpicker();
                                angular.element('.selectpicker').selectpicker('refresh');
                            }, 1000);
                        }
                    });
                    scope.$watch('myModel', function(newValue, oldValue, scope) {
                        if (newValue) {
                            scope.selectCountry(newValue)
                        }
                    });
                    scope.selectCountry = function(countrySelectId) {
                        // console.log('select country',countrySelectId);
                        $timeout(function() {
                            var option2 = '<option value="">'+ $filter('translate')('SELECT_COUNTRY') +' </option>';
                            var selected = scope.country.find(function(selected1) {
                                return selected1.country_id == countrySelectId;
                            });
                            option2 += '<option value="' + selected.country_id + '" selected >' + selected.country_name + '</option>';
                            angular.forEach(scope.country, function(filter1) {
                                if (filter1.country_id != countrySelectId) {
                                    option2 += '<option value="' + filter1.country_id + '">' + filter1.country_name + '</option>';
                                }
                            });
                            element.find('select').html(option2);
                            $timeout(function() {
                                angular.element('.selectpicker').selectpicker();
                                angular.element('.selectpicker').selectpicker('refresh');
                            }, 1000);
                        }, 2000);
                    }
                }
            }
        }]).directive('selectClinic', ['$timeout','$filter', function($timeout,$filter) {
            return {
                restrict: 'E',
                scope: {
                    clinicList: '=',
                    myModel: '=',
                    myId: '=',
                    myRequired: '='
                },
                template: '<select selectpicker class="form-control selectpicker" mobile-select data-size="5" data-style="btn-ttc" data-ng-model="myModel" ng-required="myRequired"  ng-attr-name="{{myId}}" ng-attr-id="{{myId}}" ><option value=""> Select Clinic</option></select>',
                link: function(scope, element, attr) {
                    scope.$watch('clinicList', function(newValue, oldValue, scope) {

                        if (newValue) {
                            var option = '<option value=""> '+ $filter('translate')('SELECT_CLINIC') +'</option>';

                            angular.forEach(scope.clinicList, function(filter2) {

                                option += '<option  value="' + filter2.clinic.id + '">' + filter2.clinic.clinic_name + '</option>';
                            });
                            element.find('select').html(option);
                        }
                        $timeout(function() {
                            angular.element('.selectpicker').selectpicker();
                            angular.element('.selectpicker').selectpicker('refresh');
                        }, 1000);
                    });
                }
            }
        }]).directive('selectDuration', ['$timeout','$filter', function($timeout,$filter) {
            return {
                restrict: 'E',
                scope: {
                    duration: '=',
                    updateFn: "&",
                    myModel: '=',
                    myId: '=',
                    myRequired: '='
                },
                template: '<select selectpicker class="form-control selectpicker" mobile-select data-size="5" data-style="btn-ttc" data-ng-model="myModel" ng-required="myRequired" ng-change="updateFn()" ng-attr-name="{{myId}}" ng-attr-id="{{myId}}" ><option value=""> Select Duration</option></select>',
                link: function(scope, element, attr) {
                    scope.$watch('duration', function(newValue, oldValue, scope) {
                        console.log(scope.durationList);
                        if (newValue) {
                            var option = '<option value=""> ' + $filter('translate')('SELECT_DURATION') + ' </option>';

                            angular.forEach(scope.duration, function(filter2) {
                                option += '<option  value="' + filter2.id + '">' + filter2.label +' '+ $filter('translate')('MINUTES') + '</option>';
                            });
                            element.find('select').html(option);
                        }
                        $timeout(function() {
                            angular.element('.selectpicker').selectpicker();
                            angular.element('.selectpicker').selectpicker('refresh');
                        }, 1000);
                    });
                }
            }
        }]).directive('selectStartTime', ['$timeout','$filter', function($timeout,$filter) {
            return {
                restrict: 'E',
                scope: {
                    starttime: '=',
                    myModel: '=',
                    myId: '=',
                    myRequired: '='
                },
                template: '<select selectpicker class="form-control selectpicker" mobile-select data-size="5" data-style="btn-ttc" data-ng-model="myModel" ng-required="myRequired" ng-attr-name="{{myId}}" ng-attr-id="{{myId}}" ></select>',
                link: function(scope, element, attr) {
                    scope.$watch('starttime', function(newValue, oldValue, scope) {

                        if (newValue) {
                            var option = '<option value=""> ' + $filter('translate')('SELECT_START_TIME')  + ' </option>';

                            angular.forEach(scope.starttime, function(filter2) {
                                option += '<option  value="' + filter2.id + '">' + filter2.label + '</option>';
                            });
                            element.find('select').html(option);
                        }
                        $timeout(function() {
                            angular.element('.selectpicker').selectpicker();
                            angular.element('.selectpicker').selectpicker('refresh');
                        }, 1000);
                    });
                }
            }
        }]).directive('selectEndTime', ['$timeout','$filter', function($timeout,$filter) {
            return {
                restrict: 'E',
                scope: {
                    endtime: '=',
                    myModel: '=',
                    myId: '=',
                    myRequired: '='
                },
                template: '<select selectpicker class="form-control selectpicker" mobile-select data-size="5" data-style="btn-ttc" data-ng-model="myModel" ng-required="myRequired" ng-attr-name="{{myId}}" ng-attr-id="{{myId}}" ><option value=""> Select End Time</option></select>',
                link: function(scope, element, attr) {
                    scope.$watch('endtime', function(newValue, oldValue, scope) {

                        if (newValue) {
                            var option = '<option value=""> ' + $filter('translate')('SELECT_END_TIME') + ' </option>';

                            angular.forEach(scope.endtime, function(filter2) {
                                option += '<option  value="' + filter2.id + '">' + filter2.label + '</option>';
                            });
                            element.find('select').html(option);
                        }
                        $timeout(function() {
                            angular.element('.selectpicker').selectpicker();
                            angular.element('.selectpicker').selectpicker('refresh');
                        }, 1000);
                    });
                }
            }
        }]).directive('selectCsvHeader', ['$timeout','$filter', function($timeout,$filter) {
            return {
                restrict: 'E',
                scope: {
                    headers: '=',
                    myModel: '=',
                    myId: '=',
                    myRequired: '='
                },
                template: '<select mobile-select data-style="btn-ttc" data-container="body" data-size="5" class="form-control select-picker selectpicker" ng-model="myModel" ng-required="myRequired"  ng-attr-name="{{myId}}" ng-attr-id="{{myId}}"></select>',
                link: function(scope, element, attr) {
                    scope.$watch('headers', function(newValue, oldValue, scope) {

                        if (newValue) {
                            var option = '<option value=""> ' + $filter('translate')('PLEASE_SELECT') + '</option>';

                            angular.forEach(scope.headers, function(header) {
                                option += '<option  value="' + header + '">' + header + '</option>';
                            });
                            element.find('select').html(option);
                        }
                        element.find('select').selectpicker();
                        element.find('select').selectpicker('refresh');

                    });
                }
            }
        }]).directive('clinicLogoUl', ['$compile', '$timeout', function($compile, $timeout) {
            return {
                restrict: 'E',
                scope: {
                    clinics: '=',
                },
                template: '<ul class="logoswrap list-inline"> </ul>',
                link: function(scope, element, attr) {
                    scope.$watch('clinics', function(newValue, oldValue, scope) {
                        if (newValue) {
                            var htm = '';
                            angular.forEach(scope.clinics, function(clinic, index) {
                                htm += '<li class="doctor-logos alllogo" id="clinicLogo_' + index + '"  clinic-id="' + clinic['id'] + '" onclick="showDiv(this)">';
                                htm += '<img check-clinic-profile-image class="img-responsive" src="' + clinic['logo'] + '">';
                                htm += '</li>';
                            });

                            $timeout(function() {
                                element.find('ul').html($compile(htm)(scope));
                            }, 1000)
                        }
                    });

                }
            }
        }]).directive('selectTimeSlot', ['$timeout','$filter', function($timeout,$filter) {
            return {
                restrict: 'E',
                scope: {
                    starttime: '=',
                    myModel: '=',
                    updateFn: "&",
                    myId: '=',
                    myRequired: '=',
                    myName: '=',

                },
                template: '<select selectpicker class="form-control input-lg selectpicker" mobile-select data-size="5" data-style="btn-ttc btn-lg" data-ng-model="myModel" ng-required="myRequired" ng-attr-name="{{myName}}" ng-attr-id="{{myId}}" ng-change="updateFn()" ></select>',
                link: function(scope, element, attr) {
                    scope.$watch('starttime', function(newValue, oldValue, scope) {

                        if (newValue) {
                            var option = '<option value=""> ' + $filter('translate')('SELECT_START_TIME') + ' </option>';

                            angular.forEach(scope.starttime, function(obj) {
                                option += '<option  value="' + obj.slot + '"  data-sch-id="'+ obj.doctor_schedule_id +'" data-sch-duration="'+ obj.duration +'" >' + $filter('timeconvert')(obj.slot) + '</option>';
                            });
                            element.find('select').html(option);
                        }
                        $timeout(function() {
                            angular.element('.selectpicker').selectpicker();
                            angular.element('.selectpicker').selectpicker('refresh');
                        }, 1000);
                    });
                }
            }
        }]).directive('cartStepOne', function() {
            return {
                restrict: 'E',
                templateUrl: 'modules/cart/views/book-appointment-first-step.html'

            };
        }).directive('cartStepTwo', function() {
            return {
                restrict: 'E',
                templateUrl: 'modules/cart/views/book-appointment-second-step.html'

            };
        }).directive('cartStepThree', function() {
            return {
                restrict: 'E',
                templateUrl: 'modules/cart/views/book-appointment-third-step.html'

            };
        }).directive('cartStepFour', function() {
            return {
                restrict: 'E',
                templateUrl: 'modules/cart/views/book-appointment-four-step.html'

            };
        });
})();