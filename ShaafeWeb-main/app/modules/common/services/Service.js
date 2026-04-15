(function() {
    'use strict';

    function Service($http, $ngBootbox, $filter, appConstant) {
        /*
         * HTTP POST request
         */
        this.httpPost = function(path, data, success, error) {
            path = appConstant.apiUrl + path;
            return $http.post(path, data).success(success).error(error);
        };
        /*
         * HTTP PUT request
         */
        this.httpPut = function(path, id, data, success, error) {
            path = appConstant.apiUrl + path + '/' + id;
            return $http.put(path, data).success(success).error(error);
        };

        /*
         * HTTP GET request
         */
        this.httpGet = function(path, data, success, error) {
            var queryString = ''
                , count = 0
                , objectLength = (typeof (data) === 'object') ? Object.keys(data).length : 0;

            path = appConstant.apiUrl + path;
            if (typeof (data) === 'object') {
                for (var key in data) {
                    if (data && data[key]) {
                        queryString += (count === 0) ? '?' + key + '=' + data[key] : key + '=' + data[key] + (objectLength !== count) ? '&' + key + '=' + data[key] : '';
                    }
                    count++;
                }
                path = path + '' + queryString;
            } else {
                path = path + '/' + data;
            }


            return $http.get(path, data).success(success).error(error);
        };
        /*
         * HTTP GET request
         */
        this.httpDelete = function(path, id, success, error) {
            path = appConstant.apiUrl + path;
            path = path + '/' + id;
            return $http.delete(path, id).success(success).error(error);
        };

        /*
         * HTTP POST multipart request
         */
        this.httpMultiPart = function(path, data, success, error) {
            path = appConstant.apiUrl + path;
            var imageObj = new FormData();
            for (var key in data) {
                if (typeof data[key] !== 'function') {
                    var postData = (data[key] === undefined || data[key] === null) ? "" : data[key];
                    imageObj.append(key, postData);
                }
            }
            return $http.post(path, imageObj, {
                transformRequest: angular.identity,
                headers: {'Content-Type': undefined}
            }).success(success).error(error);
        };
        /*
         * HTTP POST multipart request
         */
        this.createDoctor = function(path, data, success, error) {
            path = appConstant.apiUrl + path;
            var imageObj = new FormData();
            for (var key in data) {
                var count = 0;
                if (typeof data[key] !== 'function') {
                    imageObj.append(key, ((data[key] === undefined || data[key] === null) ? "" : data[key]));
                    if (key === 'license_detail' && data[key].length) {
                        imageObj.append("license_detail[]", []);
                        data[key].forEach(function(license) {
                            license['expiration_date'] = $filter('date')(license['expiration_date'], "yyyy-MM-dd");
                            imageObj.append("license_detail[" + count + "][country_id]", license['license_country_id']);
                            imageObj.append("license_detail[" + count + "][state_id]", license['license_state_id']);
                            imageObj.append("license_detail[" + count + "][expiration_date]", license['expiration_date']);
                            imageObj.append("license_detail[" + count + "][medical_license_number]", license['medical_license_number']);
                            imageObj.append("license_detail[" + count + "][medical_license_city]", license['medical_license_city']);
                            count++;
                        });
                    }
                }
            }
            return $http.post(path, imageObj, {
                transformRequest: angular.identity,
                headers: {'Content-Type': undefined}
            }).success(success).error(error);
        };

        this.stripeCallback = function(data,publicKey, callback) {
          window.Stripe.setPublishableKey(publicKey);
            Stripe.card.createToken({
                number: data.card_number,
                cvc: data.card_cvv_number,
                exp_month: data.card_month,
                exp_year: data.card_year,
                name: data.card_name
//                address_line1: "test",
//                address_line2: "test",
//                address_zip: "test",
//                address_city: "test",
//                address_country: "test",
            }, function(code, result) {
                if (result.error) {
                     callback(result.error);
                } else {
                    callback(null,result);
                }
            });
        };

        this.bootboxConfirm = function(messageKey, callback) {
            $ngBootbox.hideAll();
            $ngBootbox.customDialog(
                {
                    message: Message.getAlertMessage(messageKey),
                    className: 'test-class',
                    buttons: {
                        warning: {label: $filter('translate')('NO'), className: "btn btn-info", callback: function() {
                                callback(false);
                            }},
                        success: {label: $filter('translate')('YES'), className: "btn btn-success", callback: function() {
                                callback(true);
                            }
                        }
                    }
                }
            );
        };

        this.bootboxConfirmCustomMsg = function(messageKey, callback) {
            $ngBootbox.hideAll();
            $ngBootbox.customDialog(
                {
                    message: Message.getAlertMessage(messageKey),
                    className: 'test-class',
                    buttons: {
                        warning: {label: $filter('translate')('NO'), className: "btn btn-info", callback: function() {
                                callback(false);
                            }},
                        success: {label: $filter('translate')('YES'), className: "btn btn-success", callback: function() {
                                callback(true);
                            }
                        }
                    }
                }
            );
        };

        this.bootboxAlert = function(messageKey) {
            $ngBootbox.hideAll();
            $ngBootbox.alert(Message.getValidationMessage(messageKey))
                .then(function() {
                  
                });
        };
    }

    angular.module('careclixApp').service('Service', ['$http', '$ngBootbox', '$filter', 'appConstant', Service]);
})();

