!(function() {
    'use strict';
    angular.module('careclixApp').filter('html', ['$sce', function($sce) {
            return function(text) {
                return $sce.trustAsHtml(text);
            };
        }]).filter('timeconvert', function() {
            return function(timeString) {
                if(timeString){
                    var H = +timeString.substr(0, 2);
                    var h = H % 12 || 12;
                    var ampm = H < 12 ? " AM" : " PM";
                    timeString = h + timeString.substr(2, 3) + ampm;
                }
                return timeString;
            };

        }).filter('datefilter', ['$filter', function($filter) {
            return function(date) {
                return moment(date).format('DD MMMM YYYY');

            };
        }]).filter('listdatefilter', ['$filter', function($filter) {
            return function(date) {
              return moment(date).format('MM/DD/YYYY');

            };
        }]).filter('listdatetimefilter', ['$filter', function($filter) {
            return function(date) {
                return moment(date).format('MM/DD/YYYY HH:mm');

            };
        }]).filter('listdatetimefilterAm', ['$filter', function($filter) {
            return function(date) {
                return moment(date).format('MM/DD/YYYY h:mm A');

            };
        }]).filter('reverse', function() {
            return function(items) {
                return items.slice().reverse();
            };
        }).filter('capitalize', function() {
            return function(input) {
                return (!!input) ? input.charAt(0).toUpperCase() + input.substr(1) : '';
            }
        }).filter('capitalize2', function() {
            return function(input, all) {
                var reg = (all) ? /([^\W_]+[^\s-]*) */g : /([^\W_]+[^\s-]*)/;
                return (!!input) ? input.replace(reg, function(txt) {
                    return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
                }) : '';
            };
        }).filter('titlecase', function() {
            return function(input) {
                var smallWords = /^(a|an|and|as|at|but|by|en|for|if|in|nor|of|on|or|per|the|to|vs?\.?|via)$/i;
                if(input){
                    input = input.toLowerCase();
                    return input.replace(/[A-Za-z0-9\u00C0-\u00FF]+[^\s-]*/g, function(match, index, title) {
                        if (index > 0 && index + match.length !== title.length &&
                            match.search(smallWords) > -1 && title.charAt(index - 2) !== ":" &&
                            (title.charAt(index + match.length) !== '-' || title.charAt(index - 1) === '-') &&
                            title.charAt(index - 1).search(/[^\s-]/) < 0) {
                            return match.toLowerCase();
                        }

                        if (match.substr(1).search(/[A-Z]|\../) > -1) {
                            return match;
                        }

                        return match.charAt(0).toUpperCase() + match.substr(1);
                    });
                }else{
                    return '';
                }
            }
        }).filter('phoneformat', function() { // to convert the phone number into 999-999-9999 format
            return function(tel) {
                if (!tel) {
                    return '';
                }
                var value = tel.toString().trim().replace(/^\+/, '');

                if (value.match(/[^0-9]/)) {
                    return tel;
                }
                var firstThree, number;

                switch (value.length) {
                    case 1:
                    case 2:
                    case 3:
                        firstThree = value;
                        break;

                    default:
                        firstThree = value.slice(0, 3); // 999
                        number = value.slice(3);
                }

                if (number.length > 3) {
                    number = number.slice(0, 3) + '-' + number.slice(3, 7); // again divide into 999-9999
                } else {
                    number = number;
                }
                return (firstThree + "-" + number).trim();
            };
        })
        .filter('propsFilter', function() {
            return function(items, props) {
                var out = [];

                if (angular.isArray(items)) {
                    var keys = Object.keys(props);

                    items.forEach(function(item) {
                        var itemMatches = false;

                        for (var i = 0; i < keys.length; i++) {
                            var prop = keys[i];
                            var text = props[prop].toLowerCase();
                            if (item[prop].toString().toLowerCase().indexOf(text) !== -1) {
                                itemMatches = true;
                                break;
                            }
                        }

                        if (itemMatches) {
                            out.push(item);
                        }
                    });
                } else {
                    // Let the output be the input untouched
                    out = items;
                }

                return out;
            };
        })
        .filter('titleCaseFilter', function() {
            return function(str) {
                return (!!str) ? str.replace(/\w\S*/g, function(txt){return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();}) : '';
            }
        })
        .filter('ccCurrency', function() {
            return function(item,clinic_id) {
                if(clinic_id === 'OMK' || clinic_id==='Rose123'){
                    return '<img src="assets/images/AZ.png" class="currencyLogo" height="15" width="17" style="margin-top:-5px;">' + item;
               }else{
                    return "SAR" + item;
                }
            }
        })
        .filter("htmlSafe", ['$sce', function($sce) {
                return function(htmlCode){
                    return $sce.trustAsHtml(htmlCode);
                };
            }
        ])
        .filter("roundValue", ['$sce', function($sce) {
                return function(input){
                    return Math.round(input);
                };
            }
        ])
                .filter('trusted', ['$sce', function ($sce) {
            return $sce.trustAsResourceUrl;
         }]);
        



})();